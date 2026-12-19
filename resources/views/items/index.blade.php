<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Daftar Barang</h1>
            @if (auth()->user()->isOwner())
                <a href="{{ route('items.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-brand-blue px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-brand-blue/30 hover:bg-brand-blue/90">
                    <x-icon name="plus" class="h-4 w-4" /> Barang baru
                </a>
            @endif
        </div>
    </x-slot>

    <x-flash />

    <x-card>
        <form method="GET" class="mb-5 flex flex-wrap items-center gap-3">
            <x-text-input type="text" name="q" :value="request('q')" placeholder="Cari kode atau nama barang" class="max-w-xs" />
            <label class="flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400">
                <input type="checkbox" name="menipis" value="1" @checked(request()->boolean('menipis'))
                       class="rounded border-slate-300 text-brand-blue focus:ring-brand-blue dark:border-white/20 dark:bg-white/5">
                Hanya yang di bawah minimum
            </label>
            <x-primary-button>Cari</x-primary-button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[680px] border-collapse text-left text-sm">
                <thead>
                    <tr class="bg-slate-50 text-slate-400 dark:bg-white/5">
                        <th class="rounded-l-xl px-4 py-3 font-medium">Barang</th>
                        <th class="px-4 py-3 text-right font-medium">Stok</th>
                        <th class="px-4 py-3 text-right font-medium">Minimum</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="rounded-r-xl px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($items as $item)
                    <tr class="border-b border-slate-100 last:border-0 dark:border-white/5 {{ $item->is_active ? '' : 'opacity-50' }}">
                        <td class="px-4 py-4">
                            <div class="flex items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 text-sm font-semibold text-slate-600 dark:bg-white/5 dark:text-slate-300">{{ mb_strtoupper(mb_substr($item->name, 0, 1)) }}</span>
                                <div>
                                    <p class="font-medium text-slate-700 dark:text-slate-200">{{ $item->name }} @unless ($item->is_active)<em class="text-xs text-slate-400">(nonaktif)</em>@endunless</p>
                                    <p class="text-xs text-slate-400">{{ $item->code }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-4 text-right font-semibold text-slate-800 dark:text-white">{{ $item->current_stock }} <span class="font-normal text-slate-400">{{ $item->unit }}</span></td>
                        <td class="px-4 py-4 text-right text-slate-500 dark:text-slate-400">{{ $item->min_stock }}</td>
                        <td class="px-4 py-4"><x-stock-badge :item="$item" /></td>
                        <td class="px-4 py-4 text-right">
                            <a href="{{ route('items.show', $item) }}" class="font-medium text-brand-blue hover:underline">Riwayat</a>
                            @if (auth()->user()->isOwner())
                                <span class="mx-1 text-slate-300">|</span>
                                <a href="{{ route('items.edit', $item) }}" class="font-medium text-brand-blue hover:underline">Ubah</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-slate-400">Barang tidak ditemukan. Coba kata kunci lain.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $items->links() }}</div>
    </x-card>
</x-app-layout>
