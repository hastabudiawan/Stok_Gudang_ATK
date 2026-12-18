<?php

namespace Database\Seeders;

use App\Enums\TransactionType;
use App\Models\Item;
use App\Models\User;
use App\Services\StockService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Password di-hash otomatis oleh cast 'hashed' pada model User.
        $owner = User::create(['name' => 'Pak Hendra', 'email' => 'owner@tokoatk.test', 'password' => 'password', 'role' => 'owner']);
        $petugas = collect([1, 2, 3])->map(fn ($i) => User::create([
            'name' => "Petugas {$i}", 'email' => "petugas{$i}@tokoatk.test", 'password' => 'password', 'role' => 'petugas',
        ]));

        // kode => [nama, satuan, minimum, masuk awal, keluar bulan lalu, keluar bulan ini]
        $catalog = [
            'PEN-001' => ['Pulpen Hitam', 'pcs', 24, 100, 30, 20],
            'PEN-002' => ['Pulpen Biru', 'pcs', 24, 80, 30, 40],   // berakhir di bawah minimum
            'BKU-001' => ['Buku Tulis 38 Lembar', 'pcs', 20, 60, 15, 10],
            'KRT-001' => ['Kertas HVS A4 70gr', 'rim', 10, 30, 12, 14], // di bawah minimum
            'STP-001' => ['Staples No.10', 'box', 5, 20, 5, 5],
            'ISI-001' => ['Isi Staples', 'box', 5, 20, 8, 12],      // habis
            'LKB-001' => ['Lakban Bening', 'roll', 10, 40, 10, 10],
            'PNH-001' => ['Penghapus', 'pcs', 12, 50, 10, 10],
            'MAP-001' => ['Map Plastik', 'pcs', 30, 120, 40, 30],
            'SPD-001' => ['Spidol Whiteboard', 'pcs', 12, 36, 6, 6],
        ];

        $stock = app(StockService::class);
        $lastMonth = now()->subMonthNoOverflow()->startOfMonth();

        foreach ($catalog as $code => [$name, $unit, $min, $in, $outPrev, $outNow]) {
            $item = Item::create(['code' => $code, 'name' => $name, 'unit' => $unit, 'min_stock' => $min]);
            $user = $petugas->random();

            $stock->record($user, $item->id, TransactionType::In, $in, $lastMonth->toDateString(), 'CV Sinar Abadi', 'Stok awal (seeder)', (string) Str::uuid());
            $stock->record($user, $item->id, TransactionType::Out, $outPrev, $lastMonth->copy()->addDays(14)->toDateString(), 'Penjualan toko', null, (string) Str::uuid());
            $stock->record($user, $item->id, TransactionType::Out, $outNow, now()->startOfMonth()->toDateString(), 'Penjualan toko', null, (string) Str::uuid());
        }
    }
}