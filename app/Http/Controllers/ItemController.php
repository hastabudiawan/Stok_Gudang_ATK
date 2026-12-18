<?php

namespace App\Http\Controllers;

use App\Http\Requests\ItemRequest;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $items = Item::query()
            ->when($request->string('q')->toString(), fn($q, $s) => $q->where(
                fn($w) => $w->where('code', 'like', "%{$s}%")->orWhere('name', 'like', "%{$s}%")
            ))
            ->when($request->boolean('menipis'), fn($q) => $q->belowMinimum())
            ->orderBy('code')
            ->paginate(25)
            ->withQueryString();

        return view('items.index', compact('items'));
    }

    public function create()
    {
        return view('items.form', ['item' => new Item(['min_stock' => 0, 'is_active' => true])]);
    }

    public function store(ItemRequest $request)
    {
        $item = Item::create($request->safe()->except('is_active') + ['is_active' => true]);

        return redirect()->route('items.show', $item)->with('status', 'Barang ditambahkan. Catat barang masuk untuk mengisi stoknya.');
    }

    public function edit(Item $item)
    {
        return view('items.form', compact('item'));
    }

    public function update(ItemRequest $request, Item $item)
    {
        $item->update($request->safe()->except('is_active') + ['is_active' => $request->boolean('is_active')]);

        return redirect()->route('items.show', $item)->with('status', 'Barang diperbarui.');
    }

    public function show(Item $item)
    {
        $transactions = $item->transactions()
            ->with(['user', 'correction', 'corrects'])
            ->orderByDesc('transaction_date')->orderByDesc('id')
            ->paginate(30);

        return view('items.show', compact('item', 'transactions'));
    }
}
