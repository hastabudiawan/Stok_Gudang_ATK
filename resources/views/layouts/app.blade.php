<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Stok Gudang ATK') }}</title>

    {{-- Terapkan tema gelap SEBELUM halaman tampil agar tidak berkedip --}}
    <script>
        try { if (localStorage.getItem('theme') === 'dark') document.documentElement.classList.add('dark'); } catch (e) {}
    </script>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-700 antialiased dark:bg-page-dark dark:text-slate-300"
      x-data="{ sidebar: false }" @keydown.escape.window="sidebar = false">

<div class="flex min-h-screen">

    {{-- Latar gelap saat sidebar terbuka di HP --}}
    <div x-show="sidebar" x-cloak x-transition.opacity @click="sidebar = false" class="fixed inset-0 z-40 bg-black/40 lg:hidden"></div>

    {{-- ============ SIDEBAR ============ --}}
    <aside :class="sidebar ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-50 flex h-screen w-[280px] shrink-0 flex-col overflow-y-auto border-r border-slate-200 bg-white py-8 transition-transform duration-200 dark:border-white/5 dark:bg-nav-dark lg:sticky lg:top-0 lg:z-auto lg:translate-x-0">

        <div class="mb-10 flex items-center justify-between px-6">
            <a href="{{ route('dashboard') }}" class="text-2xl font-extrabold">
                <span class="text-brand-blue">Stok</span><span class="text-slate-900 dark:text-white">Gudang</span>
            </a>
            <button type="button" @click="sidebar = false" aria-label="Tutup menu"
                    class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 dark:hover:bg-white/5 lg:hidden">
                <x-icon name="x" />
            </button>
        </div>

        <nav class="flex flex-col gap-1">
            <x-side-link :href="route('dashboard')" icon="dashboard" :active="request()->routeIs('dashboard')">Beranda</x-side-link>
            <x-side-link :href="route('items.index')" icon="package" :active="request()->routeIs('items.*')" :badge="$navLowCount ?? 0">Barang</x-side-link>
        </nav>

        <div class="mx-6 my-6 border-t border-slate-200 dark:border-white/5"></div>

        <p class="mb-3 px-6 text-xs font-semibold tracking-wider text-slate-400 dark:text-slate-500">TRANSAKSI</p>
        <nav class="flex flex-col gap-1">
            <x-side-link :href="route('in.create')" icon="arrow-in" :active="request()->routeIs('in.*')">Barang Masuk</x-side-link>
            <x-side-link :href="route('out.create')" icon="arrow-out" :active="request()->routeIs('out.*')">Barang Keluar</x-side-link>
            <x-side-link :href="route('opname.create')" icon="clipboard" :active="request()->routeIs('opname.*')">Stock Opname</x-side-link>
        </nav>

        <div class="mx-6 my-6 border-t border-slate-200 dark:border-white/5"></div>

        <p class="mb-3 px-6 text-xs font-semibold tracking-wider text-slate-400 dark:text-slate-500">LAPORAN</p>
        <nav class="flex flex-col gap-1">
            <x-side-link :href="route('recap.index')" icon="chart" :active="request()->routeIs('recap.*')">Rekap Bulanan</x-side-link>
        </nav>

        <div class="mx-6 mt-auto border-t border-slate-200 pt-4 dark:border-white/5">
            <nav class="-mx-6 flex flex-col gap-1">
                <x-side-link :href="route('profile.edit')" icon="user" :active="request()->routeIs('profile.*')">Profil</x-side-link>
                <form method="POST" action="{{ route('logout') }}" class="px-4">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left text-[15px] font-medium text-rose-500 transition-colors hover:bg-rose-50 dark:hover:bg-white/5">
                        <x-icon name="logout" class="h-5 w-5 shrink-0" /> Keluar
                    </button>
                </form>
            </nav>
        </div>
    </aside>

    {{-- ============ KONTEN ============ --}}
    <div class="flex min-w-0 flex-1 flex-col">

        <header class="sticky top-0 z-30 flex flex-wrap items-center gap-3 border-b border-slate-200 bg-white px-4 py-4 dark:border-white/5 dark:bg-page-dark sm:flex-nowrap sm:gap-4 sm:px-6">
            <button type="button" @click="sidebar = true" aria-label="Buka menu"
                    class="order-1 flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-500 dark:bg-white/5 dark:text-slate-300 lg:hidden">
                <x-icon name="menu" />
            </button>

            {{-- Pencarian barang (kirim ke daftar barang) --}}
            <form method="GET" action="{{ route('items.index') }}" class="order-3 w-full basis-full sm:order-2 sm:w-auto sm:flex-1 sm:basis-auto sm:max-w-sm">
                <label class="flex min-w-0 items-center gap-2 rounded-full bg-slate-100 px-4 py-2.5 text-slate-400 dark:bg-white/5">
                    <x-icon name="search" class="h-[18px] w-[18px] shrink-0" />
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari kode atau nama barang"
                           class="w-full min-w-0 border-0 bg-transparent p-0 text-sm text-slate-700 placeholder:text-slate-400 focus:ring-0 dark:text-slate-200">
                </label>
            </form>

            <div class="order-2 ml-auto flex shrink-0 items-center gap-2 sm:order-3 sm:gap-3">

                {{-- Ganti tema terang/gelap --}}
                <div x-data="{ dark: document.documentElement.classList.contains('dark') }">
                    <button type="button" aria-label="Ganti tema"
                            @click="dark = !dark; document.documentElement.classList.toggle('dark', dark); try { localStorage.setItem('theme', dark ? 'dark' : 'light') } catch (e) {}; window.dispatchEvent(new Event('theme-changed'))"
                            class="flex h-10 w-10 items-center justify-center rounded-full text-slate-500 transition-colors hover:bg-slate-200 dark:text-slate-300 dark:hover:bg-white/10">
                        <x-icon name="sun" class="h-[18px] w-[18px]" x-show="dark" x-cloak />
                        <x-icon name="moon" class="h-[18px] w-[18px]" x-show="!dark" />
                    </button>
                </div>

                {{-- Notifikasi = barang yang perlu dibeli --}}
                <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                    <button type="button" @click="open = !open" aria-label="Notifikasi stok"
                            class="relative flex h-10 w-10 items-center justify-center rounded-full text-slate-500 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-white/10">
                        <x-icon name="bell" class="h-[18px] w-[18px]" />
                        @if (($navLowCount ?? 0) > 0)
                            <span class="absolute -right-0.5 -top-0.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-semibold text-white">{{ $navLowCount }}</span>
                        @endif
                    </button>
                    <div x-show="open" x-cloak x-transition
                         class="absolute right-0 top-full z-50 mt-2 w-72 rounded-2xl border border-slate-200 bg-white p-2 shadow-xl dark:border-white/10 dark:bg-panel-dark">
                        <p class="px-3 py-2 text-sm font-semibold text-slate-800 dark:text-white">Perlu dibeli</p>
                        @forelse (($navLow ?? collect()) as $low)
                            <a href="{{ route('items.show', $low) }}" class="flex items-start gap-3 rounded-xl px-3 py-2.5 hover:bg-slate-50 dark:hover:bg-white/5">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-white {{ $low->status === 'habis' ? 'bg-rose-500' : 'bg-amber-400' }}">
                                    <x-icon :name="$low->status === 'habis' ? 'x-circle' : 'alert'" class="h-4 w-4" />
                                </span>
                                <span>
                                    <span class="block text-sm font-semibold text-slate-800 dark:text-white">{{ $low->name }}</span>
                                    <span class="block text-xs text-slate-400">Stok {{ $low->current_stock }} / min {{ $low->min_stock }} {{ $low->unit }}</span>
                                </span>
                            </a>
                        @empty
                            <p class="px-3 py-3 text-sm text-slate-400">Semua stok aman.</p>
                        @endforelse
                        <a href="{{ route('items.index', ['menipis' => 1]) }}" class="mt-1 block rounded-xl py-2 text-center text-xs text-slate-400 hover:bg-slate-50 dark:hover:bg-white/5">Lihat semua</a>
                    </div>
                </div>

                {{-- Profil --}}
                <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                    <button type="button" @click="open = !open" class="flex items-center gap-3 pl-2">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-brand-blue to-brand-purple text-sm font-bold text-white">
                            {{ \Illuminate\Support\Str::upper(mb_substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <span class="hidden text-left leading-tight md:block">
                            <span class="block text-sm font-semibold text-slate-800 dark:text-white">{{ auth()->user()->name }}</span>
                            <span class="block text-xs text-slate-400">{{ auth()->user()->isOwner() ? 'Pemilik' : 'Petugas' }}</span>
                        </span>
                        <x-icon name="chevron-down" class="hidden h-4 w-4 text-slate-400 md:block" />
                    </button>
                    <div x-show="open" x-cloak x-transition
                         class="absolute right-0 top-full z-50 mt-2 w-56 rounded-2xl border border-slate-200 bg-white p-2 shadow-xl dark:border-white/10 dark:bg-panel-dark">
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-slate-600 hover:bg-slate-50 dark:text-slate-300 dark:hover:bg-white/5">
                            <x-icon name="user" class="h-4 w-4" /> Kelola akun
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm text-rose-500 hover:bg-slate-50 dark:hover:bg-white/5">
                                <x-icon name="logout" class="h-4 w-4" /> Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            <div class="mx-auto w-full max-w-7xl">
                @isset($header)
                    <div class="mb-6">{{ $header }}</div>
                @endisset
                {{ $slot }}
            </div>
        </main>
    </div>
</div>
</body>
</html>
