<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold">Daftar Barang</h2>
            @if (auth()->user()->isOwner())
                <a href="{{ route('items.create') }}" class="rounded-md bg-gray-800 px-3 py-2 text-sm text-white">+ Barang baru</a>
            @endif
        </div>
    </x-slot>

    <div class="mx-auto max-w-5xl py-8 sm:px-6 lg:px-8">
        <x-flash />
        <form method="GET" class="mb-4 flex flex-wrap items-center gap-3">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode atau nama barang" class="rounded-md border-gray-300 text-sm">
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="menipis" value="1" @checked(request()->boolean('menipis'))> Hanya yang di bawah minimum</label>
            <button class="rounded-md bg-gray-800 px-3 py-2 text-sm text-white">Cari</button>
        </form>

        <div class="overflow-x-auto rounded-lg bg-white shadow">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-left text-gray-500">
                    <tr><th class="p-3">Kode</th><th>Nama</th><th class="text-right">Stok</th><th class="text-right">Minimum</th><th class="p-3">Status</th><th></th></tr>
                </thead>
                <tbody>
                @foreach ($items as $item)
                    <tr class="border-t {{ $item->is_active ? '' : 'opacity-50' }}">
                        <td class="p-3">{{ $item->code }}</td>
                        <td>{{ $item->name }} @unless($item->is_active)<em>(nonaktif)</em>@endunless</td>
                        <td class="text-right font-medium">{{ $item->current_stock }} {{ $item->unit }}</td>
                        <td class="text-right">{{ $item->min_stock }}</td>
                        <td class="p-3"><x-stock-badge :item="$item" /></td>
                        <td class="p-3 text-right">
                            <a href="{{ route('items.show', $item) }}" class="text-indigo-600 hover:underline">Riwayat</a>
                            @if (auth()->user()->isOwner())
                                · <a href="{{ route('items.edit', $item) }}" class="text-indigo-600 hover:underline">Ubah</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $items->links() }}</div>
    </div>
</x-app-layout>