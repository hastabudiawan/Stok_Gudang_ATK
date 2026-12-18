<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">Stock Opname (Hitung Fisik)</h2></x-slot>
    <div class="mx-auto max-w-xl py-8 sm:px-6 lg:px-8">
        <p class="mb-4 text-sm text-gray-600">Hitung barang di rak, masukkan jumlahnya. Jika berbeda dengan catatan sistem, selisihnya dicatat otomatis sebagai penyesuaian.</p>
        <form method="POST" action="{{ route('opname.store') }}" x-data="{ sending: false }"
              @submit="if (sending) { $event.preventDefault() } else { sending = true }"
              class="space-y-4 rounded-lg bg-white p-6 shadow">
            @csrf
            <input type="hidden" name="idempotency_key" value="{{ old('idempotency_key', $key) }}">
            <div>
                <x-input-label for="item_id" value="Barang" />
                <select id="item_id" name="item_id" required class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                    <option value="">— pilih barang —</option>
                    @foreach ($items as $item)
                        <option value="{{ $item->id }}" @selected(old('item_id') == $item->id)>{{ $item->code }} — {{ $item->name }} (sistem: {{ $item->current_stock }} {{ $item->unit }})</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('item_id')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="physical_count" value="Jumlah hasil hitung fisik" />
                <x-text-input id="physical_count" name="physical_count" type="number" min="0" class="mt-1 block w-full" :value="old('physical_count')" required />
                <x-input-error :messages="$errors->get('physical_count')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="note" value="Keterangan (boleh kosong)" />
                <x-text-input id="note" name="note" type="text" class="mt-1 block w-full" :value="old('note')" />
            </div>
            <button :disabled="sending" class="rounded-md bg-gray-800 px-4 py-2 text-white disabled:opacity-50">Simpan hasil hitung</button>
        </form>
    </div>
</x-app-layout>