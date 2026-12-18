<?php

namespace App\Services;

use App\Enums\TransactionKind;
use App\Enums\TransactionType;
use App\Exceptions\StockException;
use App\Models\Item;
use App\Models\StockTransaction;
use App\Models\User;
use Carbon\Carbon;
use Closure;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

class StockService
{
    /**
     * Catat barang masuk / keluar biasa.
     *
     * @return array{0: StockTransaction, 1: bool} [transaksi, baru_dibuat?]
     *         baru_dibuat = false berarti permintaan ini duplikat (kunci sama), tidak ada yang ditulis ulang.
     */
    public function record(
        User $user,
        int $itemId,
        TransactionType $type,
        int $quantity,
        string $date,
        ?string $party,
        ?string $note,
        string $key,
    ): array {
        return $this->guarded($itemId, $key, fn (Item $item) => $this->append($item, [
            'user_id' => $user->id,
            'idempotency_key' => $key,
            'type' => $type,
            'kind' => TransactionKind::Regular,
            'quantity' => $quantity,
            'transaction_date' => $date,
            'party' => $party,
            'note' => $note,
        ]));
    }

    /**
     * Koreksi = transaksi baru yang MEMBALIK transaksi lama. Transaksi lama tidak disentuh.
     */
    public function correct(User $user, int $transactionId, string $reason, string $key): array
    {
        $original = StockTransaction::findOrFail($transactionId); // kolom yang dipakai bersifat immutable

        return $this->guarded($original->item_id, $key, function (Item $item) use ($user, $original, $reason, $key) {
            if ($original->kind !== TransactionKind::Regular) {
                throw new StockException('Hanya transaksi biasa yang bisa dikoreksi. Untuk koreksi lain, buat transaksi baru atau stock opname.');
            }
            if (StockTransaction::where('corrects_id', $original->id)->exists()) {
                throw new StockException('Transaksi ini sudah pernah dikoreksi.');
            }

            return $this->append($item, [
                'user_id' => $user->id,
                'idempotency_key' => $key,
                'type' => $original->type->opposite(),
                'kind' => TransactionKind::Correction,
                'quantity' => $original->quantity,
                'transaction_date' => now()->toDateString(), // hari ini, bukan tanggal asal
                'party' => $original->party,
                'note' => "Koreksi transaksi #{$original->id}: {$reason}",
                'corrects_id' => $original->id,
            ]);
        });
    }

    /**
     * Stock opname: petugas memasukkan hasil hitung fisik, sistem membuat transaksi sebesar selisihnya.
     * Jika tidak ada selisih, tidak ada transaksi (hasil: [null, true]).
     */
    public function opname(User $user, int $itemId, int $physicalCount, ?string $note, string $key): array
    {
        return $this->guarded($itemId, $key, function (Item $item) use ($user, $physicalCount, $note, $key) {
            $diff = $physicalCount - $item->current_stock; // saldo terkunci & terbaru

            if ($diff === 0) {
                return null;
            }

            return $this->append($item, [
                'user_id' => $user->id,
                'idempotency_key' => $key,
                'type' => $diff > 0 ? TransactionType::In : TransactionType::Out,
                'kind' => TransactionKind::Opname,
                'quantity' => abs($diff),
                'transaction_date' => now()->toDateString(),
                'party' => 'Stock opname',
                'note' => trim("Hitung fisik: {$physicalCount}, saldo sistem: {$item->current_stock}. " . $note),
            ]);
        });
    }

    // ------------------------------------------------------------------
    // Internal
    // ------------------------------------------------------------------

    /**
     * Pembungkus keamanan untuk SEMUA operasi tulis:
     *  1. buka transaksi DB
     *  2. KUNCI baris barang (petugas lain yang menyentuh barang ini menunggu)
     *  3. cek apakah kunci idempotensi sudah pernah dipakai, jika ya kembalikan hasil lama
     *  4. jalankan operasi
     */
    private function guarded(int $itemId, string $key, Closure $work): array
    {
        try {
            return DB::transaction(function () use ($itemId, $key, $work) {
                // URUTAN PENTING: kunci dulu, baru baca apa pun.
                $item = Item::whereKey($itemId)->lockForUpdate()->firstOrFail();

                if ($existing = StockTransaction::where('idempotency_key', $key)->first()) {
                    return [$existing, false];
                }

                return [$work($item), true];
            });
        } catch (UniqueConstraintViolationException) {
            // Jaring pengaman terakhir: unique index menolak kunci kembar yang lolos.
            return [StockTransaction::where('idempotency_key', $key)->firstOrFail(), false];
        }
    }

    /** Tulis ke ledger + update cache saldo. Hanya dipanggil dari dalam guarded(). */
    private function append(Item $item, array $attributes): StockTransaction
    {
        $type = $attributes['type'];
        $delta = $type->sign() * $attributes['quantity'];

        $this->assertNeverNegative($item, Carbon::parse($attributes['transaction_date'])->toDateString(), $delta);

        $transaction = StockTransaction::create($attributes + ['item_id' => $item->id]);

        $item->current_stock += $delta;
        $item->save();

        return $transaction;
    }

    /**
     * Pastikan saldo barang TIDAK PERNAH minus di tanggal mana pun setelah transaksi ini ditambahkan.
     * Ini sekaligus menangani transaksi bertanggal mundur (masalah lanjutan #1).
     *
     * Cara kerja: saldo sebelum tanggal transaksi + net per hari sesudahnya, dijalankan berurutan.
     */
    private function assertNeverNegative(Item $item, string $date, int $delta): void
    {
        $signed = "CASE WHEN type = 'in' THEN quantity ELSE -quantity END";

        $running = (int) StockTransaction::where('item_id', $item->id)
            ->where('transaction_date', '<', $date)
            ->sum(DB::raw($signed));

        $daily = StockTransaction::where('item_id', $item->id)
            ->where('transaction_date', '>=', $date)
            ->selectRaw("transaction_date, SUM($signed) AS net")
            ->groupBy('transaction_date')
            ->pluck('net', 'transaction_date')
            ->map(fn ($net) => (int) $net)
            ->all();

        $daily[$date] = ($daily[$date] ?? 0) + $delta; // sisipkan transaksi baru
        ksort($daily);

        foreach ($daily as $day => $net) {
            $running += $net;

            if ($running < 0) {
                $shortage = abs($running);
                $tanggal = Carbon::parse($day)->translatedFormat('d F Y');

                throw new StockException(
                    "Stok {$item->name} tidak cukup. Saldo saat ini {$item->current_stock} {$item->unit}; "
                    . "transaksi ini membuat saldo kurang {$shortage} {$item->unit} pada {$tanggal}."
                );
            }
        }
    }
}