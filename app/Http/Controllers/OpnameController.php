<?php

namespace App\Http\Controllers;

use App\Exceptions\StockException;
use App\Models\Item;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class OpnameController extends Controller
{
    public function create()
    {
        return view('opname.form', [
            'key' => (string) Str::uuid(),
            'items' => Item::where('is_active', true)->orderBy('code')->get(),
        ]);
    }

    public function store(Request $request, StockService $stock): RedirectResponse
    {
        $data = $request->validate([
            'item_id' => ['required', Rule::exists('items', 'id')->where('is_active', true)],
            'physical_count' => ['required', 'integer', 'min:0'],
            'note' => ['nullable', 'string', 'max:300'],
            'idempotency_key' => ['required', 'uuid'],
        ], [], ['item_id' => 'barang', 'physical_count' => 'jumlah hasil hitung', 'note' => 'keterangan']);

        try {
            [$transaction, $created] = $stock->opname(
                $request->user(), (int) $data['item_id'], (int) $data['physical_count'], $data['note'] ?? null, $data['idempotency_key']
            );
        } catch (StockException $e) {
            return back()->withInput()->withErrors(['physical_count' => $e->getMessage()]);
        }

        $message = match (true) {
            $transaction === null => 'Hasil hitung sama dengan saldo sistem. Tidak ada penyesuaian.',
            $created => "Penyesuaian dicatat: {$transaction->type->label()} {$transaction->quantity}.",
            default => 'Stock opname ini sudah tercatat sebelumnya.',
        };

        return redirect()->route('items.show', (int) $data['item_id'])->with('status', $message);
    }
}