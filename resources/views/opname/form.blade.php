<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Stock Opname</h1>
        <p class="mt-1 text-sm text-slate-400">Hitung barang di rak, lalu masukkan jumlahnya. Selisih dengan catatan sistem dicatat otomatis sebagai penyesuaian.</p>
    </x-slot>

    <x-card class="max-w-xl">
        <form method="POST" action="{{ route('opname.store') }}"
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
                        <option value="{{ $item->id }}" @selected(old('item_id') == $item->id)>{{ $item->code }} — {{ $item->name }} (sistem: {{ $item->current_stock }} {{ $item->unit }})</option>
                    @endforeach
                </x-select-input>
                <x-input-error :messages="$errors->get('item_id')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="physical_count" value="Jumlah hasil hitung fisik" />
                <x-text-input id="physical_count" name="physical_count" type="number" min="0" class="mt-1" :value="old('physical_count')" required />
                <x-input-error :messages="$errors->get('physical_count')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="note" value="Keterangan (boleh kosong)" />
                <x-text-input id="note" name="note" type="text" class="mt-1" :value="old('note')" />
            </div>

            <x-primary-button x-bind:disabled="sending">
                <span x-show="!sending">Simpan hasil hitung</span>
                <span x-show="sending" x-cloak>Menyimpan…</span>
            </x-primary-button>
        </form>
    </x-card>
</x-app-layout>
