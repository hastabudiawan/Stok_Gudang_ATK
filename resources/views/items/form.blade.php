<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">{{ $item->exists ? 'Ubah Barang' : 'Barang Baru' }}</h1>
    </x-slot>

    <x-card class="max-w-xl">
        <form method="POST" action="{{ $item->exists ? route('items.update', $item) : route('items.store') }}" class="space-y-5">
            @csrf
            @if ($item->exists) @method('PUT') @endif

            @foreach ([['code', 'Kode barang', 'text'], ['name', 'Nama barang', 'text'], ['unit', 'Satuan (pcs, box, rim, ...)', 'text'], ['min_stock', 'Stok minimum', 'number']] as [$field, $label, $type])
                <div>
                    <x-input-label :for="$field" :value="$label" />
                    <x-text-input :id="$field" :name="$field" :type="$type" class="mt-1" :value="old($field, $item->{$field})" required />
                    <x-input-error :messages="$errors->get($field)" class="mt-2" />
                </div>
            @endforeach

            @if ($item->exists)
                <label class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active))
                           class="rounded border-slate-300 text-brand-blue focus:ring-brand-blue dark:border-white/20 dark:bg-white/5">
                    Barang masih dijual atau dipakai
                </label>
            @else
                <p class="text-sm text-slate-400">Stok awal diisi lewat menu <strong>Barang Masuk</strong> supaya tercatat riwayatnya.</p>
            @endif

            <div class="flex items-center gap-3">
                <x-primary-button>Simpan barang</x-primary-button>
                <a href="{{ route('items.index') }}" class="text-sm text-slate-400 hover:underline">Batal</a>
            </div>
        </form>
    </x-card>
</x-app-layout>
