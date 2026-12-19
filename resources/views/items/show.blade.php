<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-bold text-slate-900 dark:text-white">{{ $item->name }}</h1>
                    <x-stock-badge :item="$item" />
                </div>
                <p class="mt-1 text-sm text-slate-400">Kode {{ $item->code }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('in.create', ['barang' => $item->id]) }}" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-600">
                    <x-icon name="arrow-in" class="h-4 w-4" /> Barang masuk
                </a>
                <a href="{{ route('out.create', ['barang' => $item->id]) }}" class="inline-flex items-center gap-1.5 rounded-xl bg-rose-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-rose-600">
                    <x-icon name="arrow-out" class="h-4 w-4" /> Barang keluar
                </a>
            </div>
        </div>
    </x-slot>

    <x-flash />
    @error('correction')
        <div class="mb-4 rounded-xl bg-rose-400/15 px-4 py-3 text-sm font-medium text-rose-500">{{ $message }}</div>
    @enderror

    <div class="grid gap-4 sm:grid-cols-3">
        <x-stat-card label="Saldo saat ini" :value="$item->current_stock . ' ' . $item->unit" icon="package" icon-bg="#4d6bfe" caption="stok di gudang" />
        <x-stat-card label="Stok minimum" :value="$item->min_stock . ' ' . $item->unit" icon="alert" icon-bg="#f4b740" caption="batas untuk beli lagi" />
        <x-stat-card label="Jumlah transaksi" :value="$transactions->total()" icon="arrows" icon-bg="#2dd9c4" caption="tercatat sejak awal" />
    </div>

    <x-card title="Riwayat Transaksi" class="mt-6">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] border-collapse text-left text-sm">
                <thead>
                    <tr class="bg-slate-50 text-slate-400 dark:bg-white/5">
                        <th class="rounded-l-xl px-4 py-3 font-medium">Tanggal</th>
                        <th class="px-4 py-3 font-medium">Jenis</th>
                        <th class="px-4 py-3 text-right font-medium">Jumlah</th>
                        <th class="px-4 py-3 font-medium">Supplier / Tujuan</th>
                        <th class="px-4 py-3 font-medium">Keterangan</th>
                        <th class="px-4 py-3 font-medium">Dicatat oleh</th>
                        <th class="px-4 py-3 font-medium">Waktu catat</th>
                        <th class="rounded-r-xl px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($transactions as $t)
                    <tr class="border-b border-slate-100 align-top last:border-0 dark:border-white/5">
                        <td class="px-4 py-4 text-slate-500 dark:text-slate-400">{{ $t->transaction_date->format('d/m/Y') }}</td>
                        <td class="px-4 py-4">
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $t->type->value === 'in' ? 'bg-emerald-400/15 text-emerald-500' : 'bg-rose-400/15 text-rose-500' }}">
                                {{ $t->type->label() }}{{ $t->kind->value !== 'regular' ? ' · ' . $t->kind->label() : '' }}
                            </span>
                        </td>
                        <td class="px-4 py-4 text-right font-semibold text-slate-800 dark:text-white">{{ $t->type->value === 'in' ? '+' : '−' }}{{ $t->quantity }}</td>
                        <td class="px-4 py-4 text-slate-500 dark:text-slate-400">{{ $t->party }}</td>
                        <td class="max-w-xs px-4 py-4 text-slate-500 dark:text-slate-400">{{ $t->note }}</td>
                        <td class="px-4 py-4 text-slate-500 dark:text-slate-400">{{ $t->user->name }}</td>
                        <td class="whitespace-nowrap px-4 py-4 text-slate-500 dark:text-slate-400">{{ $t->created_at->timezone(config('app.timezone'))->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-4">
                            @if ($t->correction)
                                <span class="text-xs text-slate-400">Sudah dikoreksi (#{{ $t->correction->id }})</span>
                            @elseif ($t->corrects_id)
                                <span class="text-xs text-slate-400">Mengoreksi #{{ $t->corrects_id }}</span>
                            @elseif ($t->kind->value === 'regular')
                                <details>
                                    <summary class="cursor-pointer text-xs font-medium text-brand-blue">Salah input?</summary>
                                    <form method="POST" action="{{ route('corrections.store', $t) }}" class="mt-2 space-y-2"
                                          x-data="{ sending: false }" @submit="if (sending) { $event.preventDefault() } else { sending = true }">
                                        @csrf
                                        <input type="hidden" name="idempotency_key" value="{{ \Illuminate\Support\Str::uuid() }}">
                                        <x-text-input type="text" name="reason" required maxlength="200" placeholder="Alasan koreksi" class="w-48 !py-1.5 text-xs" />
                                        <button type="submit" x-bind:disabled="sending" class="rounded-lg bg-slate-800 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-700 disabled:opacity-50 dark:bg-white/10">
                                            Batalkan transaksi ini
                                        </button>
                                    </form>
                                </details>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-4 py-10 text-center text-slate-400">Belum ada transaksi untuk barang ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $transactions->links() }}</div>
    </x-card>
</x-app-layout>
