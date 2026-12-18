<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">{{ $item->exists ? 'Ubah Barang' : 'Barang Baru' }}</h2></x-slot>
    <div class="mx-auto max-w-xl py-8 sm:px-6 lg:px-8">
        <form method="POST" action="{{ $item->exists ? route('items.update', $item) : route('items.store') }}" class="space-y-4 rounded-lg bg-white p-6 shadow">
            @csrf
            @if ($item->exists) @method('PUT') @endif

            @foreach ([['code','Kode barang','text'],['name','Nama barang','text'],['unit','Satuan (pcs, box, rim, ...)','text'],['min_stock','Stok minimum','number']] as [$field,$label,$type])
                <div>
                    <x-input-label :for="$field" :value="$label" />
                    <x-text-input :id="$field" :name="$field" :type="$type" class="mt-1 block w-full" :value="old($field, $item->{$field})" required />
                    <x-input-error :messages="$errors->get($field)" class="mt-2" />
                </div>
            @endforeach

            @if ($item->exists)
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active))> Barang masih dijual / dipakai
                </label>
            @else
                <p class="text-sm text-gray-500">Stok awal diisi lewat menu <strong>Barang Masuk</strong> agar tercatat riwayatnya.</p>
            @endif

            <x-primary-button>Simpan</x-primary-button>
        </form>
    </div>
</x-app-layout>