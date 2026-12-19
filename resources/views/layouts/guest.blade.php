<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Stok Gudang ATK') }}</title>
    <script>
        try { if (localStorage.getItem('theme') === 'dark') document.documentElement.classList.add('dark'); } catch (e) {}
    </script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans text-slate-700 antialiased dark:bg-page-dark dark:text-slate-300">
    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-10">
        <a href="/" class="mb-8 text-4xl font-extrabold">
            <span class="text-brand-blue">Stok</span><span class="text-slate-900 dark:text-white">Gudang</span>
        </a>
        <div class="w-full max-w-md rounded-2xl border border-slate-200/70 bg-white p-8 shadow-card dark:border-white/5 dark:bg-panel-dark">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
