@php($isIn = $type->value === 'in')
<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">{{ $isIn ? 'Catat Barang Masuk' : 'Catat Barang Keluar' }}</h2></x-slot>

    <div class="mx-auto max-w-xl py-8 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route($isIn ? 'in.store' : 'out.store') }}"
              x-data="{ sending: false }"
              @submit="if (sending) { $event.preventDefault() } else { sending = true }"
              class="space-y-4 rounded-lg bg-white p-6 shadow">
            @csrf
            <input type="hidden" name="idempotency_key" value="{{ old('idempotency_key', $key) }}">

            <div>
                <x-input-label for="item_id" value="Barang" />
                <select id="item_id" name="item_id" required class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                    <option value="">— pilih barang —</option>
                    @foreach ($items as $item)
                        <option value="{{ $item->id }}" @selected(old('item_id', request('barang')) == $item->id)>
                            {{ $item->code }} — {{ $item->name }} (stok {{ $item->current_stock }} {{ $item->unit }})
                        </option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('item_id')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="quantity" value="Jumlah" />
                <x-text-input id="quantity" name="quantity" type="number" min="1" step="1" class="mt-1 block w-full" :value="old('quantity')" required />
                <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="transaction_date" value="Tanggal" />
                <x-text-input id="transaction_date" name="transaction_date" type="date" max="{{ now()->toDateString() }}" class="mt-1 block w-full" :value="old('transaction_date', now()->toDateString())" required />
                <x-input-error :messages="$errors->get('transaction_date')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="party" :value="$isIn ? 'Nama supplier' : 'Tujuan'" />
                <x-text-input id="party" name="party" type="text" class="mt-1 block w-full" :value="old('party')" required />
                <x-input-error :messages="$errors->get('party')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="note" value="Keterangan (boleh kosong)" />
                <x-text-input id="note" name="note" type="text" class="mt-1 block w-full" :value="old('note')" />
            </div>

            <button type="submit" :disabled="sending" class="rounded-md bg-gray-800 px-4 py-2 text-white disabled:opacity-50">
                <span x-show="!sending">Simpan</span><span x-show="sending" x-cloak>Menyimpan…</span>
            </button>
        </form>
    </div>
</x-app-layout>