<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">Rekap Stok Bulanan</h2></x-slot>
    <div class="mx-auto max-w-5xl py-8 sm:px-6 lg:px-8">
        <form method="GET" class="mb-4 flex items-center gap-3">
            <label for="bulan" class="text-sm">Bulan</label>
            <input type="month" id="bulan" name="bulan" value="{{ $month }}" class="rounded-md border-gray-300 text-sm">
            <button class="rounded-md bg-gray-800 px-3 py-2 text-sm text-white">Tampilkan</button>
            <button type="button" onclick="window.print()" class="rounded-md border px-3 py-2 text-sm">Cetak</button>
        </form>

        <div class="overflow-x-auto rounded-lg bg-white shadow">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-left text-gray-500">
                    <tr><th class="p-3">Kode</th><th>Nama</th><th class="text-right">Saldo awal</th><th class="text-right">Masuk</th><th class="text-right">Keluar</th><th class="p-3 text-right">Saldo akhir</th></tr>
                </thead>
                <tbody>
                @foreach ($rows as $r)
                    <tr class="border-t">
                        <td class="p-3">{{ $r->code }}</td>
                        <td>{{ $r->name }} <span class="text-gray-400">({{ $r->unit }})</span></td>
                        <td class="text-right">{{ $r->opening }}</td>
                        <td class="text-right text-green-700">+{{ $r->total_in }}</td>
                        <td class="text-right text-red-700">−{{ $r->total_out }}</td>
                        <td class="p-3 text-right font-semibold">{{ $r->closing }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>