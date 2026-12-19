<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Beranda</h1>
        <p class="mt-1 text-sm text-slate-400">{{ now()->translatedFormat('l, d F Y') }}</p>
    </x-slot>

    <x-flash />

    {{-- Ringkasan --}}
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Total barang" :value="$itemCount" icon="package" icon-bg="#4d6bfe" caption="barang aktif" />
        <x-stat-card label="Di bawah minimum" :value="$lowCount" icon="alert" icon-bg="#f4b740" caption="segera dibeli" />
        <x-stat-card label="Stok habis" :value="$emptyCount" icon="x-circle" icon-bg="#f43f5e" caption="perlu restok" />
        <x-stat-card label="Transaksi bulan ini" :value="$thisCount" icon="arrows" icon-bg="#2dd9c4"
                     :trend="$trend" :trend-value="$trendValue" caption="dari periode sama bulan lalu" />
    </div>

    {{-- Grafik + daftar perlu dibeli --}}
    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <x-card title="Pergerakan Stok" class="xl:col-span-2">
            <x-slot name="action"><span class="text-sm text-slate-400">6 bulan terakhir</span></x-slot>

            <div class="h-80">
                <canvas data-stock-chart="{{ json_encode($chart) }}"></canvas>
            </div>

            <div class="mt-3 flex items-center justify-center gap-8">
                <span class="flex items-center gap-2 text-sm font-medium text-slate-600 dark:text-slate-300">
                    <span class="h-3 w-3 rounded-full bg-brand-blue"></span> Masuk
                </span>
                <span class="flex items-center gap-2 text-sm font-medium text-slate-600 dark:text-slate-300">
                    <span class="h-3 w-3 rounded-full bg-brand-coral"></span> Keluar
                </span>
            </div>
        </x-card>

        <x-card title="Perlu Dibeli">
            <x-slot name="action">
                <a href="{{ route('items.index', ['menipis' => 1]) }}" class="text-sm text-brand-blue hover:underline">Lihat semua</a>
            </x-slot>

            @forelse ($lowItems as $item)
                <a href="{{ route('items.show', $item) }}" class="flex items-center gap-3 border-b border-slate-100 py-3 last:border-0 dark:border-white/5">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 text-sm font-semibold text-slate-600 dark:bg-white/5 dark:text-slate-300">
                        {{ mb_strtoupper(mb_substr($item->name, 0, 1)) }}
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-sm font-medium text-slate-700 dark:text-slate-200">{{ $item->name }}</span>
                        <span class="block text-xs text-slate-400">Stok {{ $item->current_stock }} / min {{ $item->min_stock }} {{ $item->unit }}</span>
                    </span>
                    <x-stock-badge :item="$item" />
                </a>
            @empty
                <p class="py-8 text-center text-sm text-slate-400">Semua barang di atas stok minimum.</p>
            @endforelse
        </x-card>
    </div>

    {{-- Transaksi terakhir --}}
    <x-card title="Transaksi Terakhir" class="mt-6">
        <x-slot name="action">
            <div class="flex gap-2">
                <a href="{{ route('in.create') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-500 px-3 py-2 text-sm font-semibold text-white hover:bg-emerald-600">
                    <x-icon name="arrow-in" class="h-4 w-4" /> Masuk
                </a>
                <a href="{{ route('out.create') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-rose-500 px-3 py-2 text-sm font-semibold text-white hover:bg-rose-600">
                    <x-icon name="arrow-out" class="h-4 w-4" /> Keluar
                </a>
            </div>
        </x-slot>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[720px] border-collapse text-left text-sm">
                <thead>
                    <tr class="bg-slate-50 text-slate-400 dark:bg-white/5">
                        <th class="rounded-l-xl px-4 py-3 font-medium">Barang</th>
                        <th class="px-4 py-3 font-medium">Tanggal</th>
                        <th class="px-4 py-3 text-right font-medium">Jumlah</th>
                        <th class="px-4 py-3 font-medium">Supplier / Tujuan</th>
                        <th class="px-4 py-3 font-medium">Dicatat oleh</th>
                        <th class="rounded-r-xl px-4 py-3 font-medium">Jenis</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($latest as $t)
                    <tr class="border-b border-slate-100 last:border-0 dark:border-white/5">
                        <td class="px-4 py-4">
                            <div class="flex items-center gap-3 font-medium text-slate-700 dark:text-slate-200">
                                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-sm font-semibold dark:bg-white/5">{{ mb_strtoupper(mb_substr($t->item->name, 0, 1)) }}</span>
                                {{ $t->item->name }}
                            </div>
                        </td>
                        <td class="px-4 py-4 text-slate-500 dark:text-slate-400">{{ $t->transaction_date->format('d/m/Y') }}</td>
                        <td class="px-4 py-4 text-right font-medium text-slate-700 dark:text-slate-200">{{ $t->type->value === 'in' ? '+' : '−' }}{{ $t->quantity }} {{ $t->item->unit }}</td>
                        <td class="px-4 py-4 text-slate-500 dark:text-slate-400">{{ $t->party }}</td>
                        <td class="px-4 py-4 text-slate-500 dark:text-slate-400">{{ $t->user->name }}</td>
                        <td class="px-4 py-4">
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $t->type->value === 'in' ? 'bg-emerald-400/15 text-emerald-500' : 'bg-rose-400/15 text-rose-500' }}">
                                {{ $t->type->label() }}{{ $t->kind->value !== 'regular' ? ' · ' . $t->kind->label() : '' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-slate-400">Belum ada transaksi. Mulai dengan mencatat barang masuk.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
</x-app-layout>
