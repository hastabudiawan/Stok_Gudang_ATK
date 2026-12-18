<?php

namespace App\Http\Controllers;

use App\Enums\TransactionType;
use App\Exceptions\StockException;
use App\Http\Requests\StoreTransactionRequest;
use App\Models\Item;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    public function create(string $type)
    {
        return view('transactions.form', [
            'type' => TransactionType::from($type),
            // Kunci dibuat saat form DITAMPILKAN, bukan saat disimpan.
            // Semua klik/kirim ulang dari form yang sama membawa kunci yang sama.
            'key' => (string) Str::uuid(),
            'items' => Item::where('is_active', true)->orderBy('code')->get(),
        ]);
    }

    public function store(StoreTransactionRequest $request, string $type, StockService $stock): RedirectResponse
    {
        try {
            [$transaction, $created] = $stock->record(
                user: $request->user(),
                itemId: $request->integer('item_id'),
                type: TransactionType::from($type),
                quantity: $request->integer('quantity'),
                date: $request->date('transaction_date')->toDateString(),
                party: $request->input('party'),
                note: $request->input('note'),
                key: $request->input('idempotency_key'),
            );
        } catch (StockException $e) {
            return back()->withInput()->withErrors(['quantity' => $e->getMessage()]);
        }

        return redirect()->route('items.show', $transaction->item_id)->with(
            'status',
            $created
                ? 'Transaksi berhasil disimpan.'
                : 'Transaksi ini sudah tersimpan sebelumnya, tidak dicatat dua kali. Jika ini transaksi baru, buka formulir lagi.'
        );
    }
}