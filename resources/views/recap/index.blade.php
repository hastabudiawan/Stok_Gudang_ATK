<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Rekap Stok Bulanan</h1>
        <p class="mt-1 text-sm text-slate-400">Saldo awal bulan selalu sama dengan saldo akhir bulan sebelumnya.</p>
    </x-slot>

    <x-card>
        <form method="GET" class="mb-5 flex flex-wrap items-center gap-3">
            <label for="bulan" class="text-sm text-slate-500 dark:text-slate-400">Bulan</label>
            <x-text-input id="bulan" type="month" name="bulan" :value="$month" class="max-w-[12rem]" />
            <x-primary-button>Tampilkan</x-primary-button>
            <button type="button" onclick="window.print()" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50 dark:border-white/10 dark:text-slate-300 dark:hover:bg-white/5">Cetak</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] border-collapse text-left text-sm">
                <thead>
                    <tr class="bg-slate-50 text-slate-400 dark:bg-white/5">
                        <th class="rounded-l-xl px-4 py-3 font-medium">Barang</th>
                        <th class="px-4 py-3 text-right font-medium">Saldo awal</th>
                        <th class="px-4 py-3 text-right font-medium">Masuk</th>
                        <th class="px-4 py-3 text-right font-medium">Keluar</th>
                        <th class="rounded-r-xl px-4 py-3 text-right font-medium">Saldo akhir</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($rows as $r)
                    <tr class="border-b border-slate-100 last:border-0 dark:border-white/5">
                        <td class="px-4 py-4">
                            <p class="font-medium text-slate-700 dark:text-slate-200">{{ $r->name }} <span class="font-normal text-slate-400">({{ $r->unit }})</span></p>
                            <p class="text-xs text-slate-400">{{ $r->code }}</p>
                        </td>
                        <td class="px-4 py-4 text-right text-slate-500 dark:text-slate-400">{{ $r->opening }}</td>
                        <td class="px-4 py-4 text-right font-medium text-emerald-500">+{{ $r->total_in }}</td>
                        <td class="px-4 py-4 text-right font-medium text-rose-500">−{{ $r->total_out }}</td>
                        <td class="px-4 py-4 text-right font-bold text-slate-900 dark:text-white">{{ $r->closing }}</td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-slate-200 text-slate-500 dark:border-white/10 dark:text-slate-400">
                        <td class="px-4 py-3 font-semibold">Total semua barang</td>
                        <td class="px-4 py-3 text-right">{{ $rows->sum('opening') }}</td>
                        <td class="px-4 py-3 text-right text-emerald-500">+{{ $rows->sum('total_in') }}</td>
                        <td class="px-4 py-3 text-right text-rose-500">−{{ $rows->sum('total_out') }}</td>
                        <td class="px-4 py-3 text-right font-semibold text-slate-900 dark:text-white">{{ $rows->sum('closing') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </x-card>
</x-app-layout>
