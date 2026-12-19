@php($isIn = $type->value === 'in')
<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">{{ $isIn ? 'Catat Barang Masuk' : 'Catat Barang Keluar' }}</h1>
        <p class="mt-1 text-sm text-slate-400">{{ $isIn ? 'Barang datang dari supplier.' : 'Barang keluar dari gudang.' }}</p>
    </x-slot>

    <x-card class="max-w-xl">
        <form method="POST" action="{{ route($isIn ? 'in.store' : 'out.store') }}"
              x-data="{ sending: false }"
              @submit="if (sending) { $event.preventDefault() } else { sending = true }"
              class="space-y-5">
            @csrf
            <input type="hidden" name="idempotency_key" value="{{ old('idempotency_key', $key) }}">

            <div>
                <x-input-label for="item_id" value="Barang" />
                <x-select-input id="item_id" name="item_id" required class="mt-1">
                    <option value="">— pilih barang —</option>
                    @foreach ($items as $item)
                        <option value="{{ $item->id }}" @selected(old('item_id', request('barang')) == $item->id)>
                            {{ $item->code }} — {{ $item->name }} (stok {{ $item->current_stock }} {{ $item->unit }})
                        </option>
                    @endforeach
                </x-select-input>
                <x-input-error :messages="$errors->get('item_id')" class="mt-2" />
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <x-input-label for="quantity" value="Jumlah" />
                    <x-text-input id="quantity" name="quantity" type="number" min="1" step="1" class="mt-1" :value="old('quantity')" required />
                    <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="transaction_date" value="Tanggal" />
                    <x-text-input id="transaction_date" name="transaction_date" type="date" max="{{ now()->toDateString() }}" class="mt-1" :value="old('transaction_date', now()->toDateString())" required />
                    <x-input-error :messages="$errors->get('transaction_date')" class="mt-2" />
                </div>
            </div>

            <div>
                <x-input-label for="party" :value="$isIn ? 'Nama supplier' : 'Tujuan'" />
                <x-text-input id="party" name="party" type="text" class="mt-1" :value="old('party')" required />
                <x-input-error :messages="$errors->get('party')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="note" value="Keterangan (boleh kosong)" />
                <x-text-input id="note" name="note" type="text" class="mt-1" :value="old('note')" />
            </div>

            <x-primary-button x-bind:disabled="sending">
                <span x-show="!sending">Simpan</span>
                <span x-show="sending" x-cloak>Menyimpan…</span>
            </x-primary-button>
        </form>
    </x-card>
</x-app-layout>
