<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">Beranda</h2></x-slot>

    <div class="mx-auto max-w-5xl space-y-6 py-8 sm:px-6 lg:px-8">
        <x-flash />

        <div class="rounded-lg bg-white p-6 shadow">
            <h3 class="mb-3 font-semibold">Perlu dibeli ({{ $lowItems->count() }} barang)</h3>
            @forelse ($lowItems as $item)
                <div class="flex items-center justify-between border-b py-2 last:border-0">
                    <a href="{{ route('items.show', $item) }}" class="hover:underline">{{ $item->code }} — {{ $item->name }}</a>
                    <div class="flex items-center gap-3 text-sm">
                        <span>Stok {{ $item->current_stock }} / min {{ $item->min_stock }} {{ $item->unit }}</span>
                        <x-stock-badge :item="$item" />
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-500">Semua barang di atas stok minimum.</p>
            @endforelse
        </div>

        <div class="flex gap-3">
            <a href="{{ route('in.create') }}" class="rounded-md bg-green-600 px-4 py-2 text-white">+ Barang Masuk</a>
            <a href="{{ route('out.create') }}" class="rounded-md bg-red-600 px-4 py-2 text-white">− Barang Keluar</a>
        </div>

        <div class="rounded-lg bg-white p-6 shadow">
            <h3 class="mb-3 font-semibold">10 transaksi terakhir</h3>
            <table class="w-full text-sm">
                <thead class="text-left text-gray-500"><tr><th>Tanggal</th><th>Barang</th><th>Jenis</th><th class="text-right">Jumlah</th><th>Dicatat oleh</th></tr></thead>
                <tbody>
                @foreach ($latest as $t)
                    <tr class="border-t">
                        <td>{{ $t->transaction_date->format('d/m/Y') }}</td>
                        <td>{{ $t->item->name }}</td>
                        <td>{{ $t->type->label() }} ({{ $t->kind->label() }})</td>
                        <td class="text-right">{{ $t->quantity }}</td>
                        <td>{{ $t->user->name }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>