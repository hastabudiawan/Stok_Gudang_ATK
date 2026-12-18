<?php

namespace App\Http\Controllers;

use App\Exceptions\StockException;
use App\Models\StockTransaction;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CorrectionController extends Controller
{
    public function store(Request $request, StockTransaction $transaction, StockService $stock): RedirectResponse
    {
        $data = $request->validate([
            'reason' => ['required', 'string', 'max:200'],
            'idempotency_key' => ['required', 'uuid'],
        ], [], ['reason' => 'alasan koreksi']);

        try {
            [, $created] = $stock->correct($request->user(), $transaction->id, $data['reason'], $data['idempotency_key']);
        } catch (StockException $e) {
            return back()->withErrors(['correction' => $e->getMessage()]);
        }

        return redirect()->route('items.show', $transaction->item_id)->with(
            'status',
            $created ? 'Koreksi dicatat. Silakan input transaksi yang benar.' : 'Koreksi ini sudah tercatat sebelumnya.'
        );
    }
}