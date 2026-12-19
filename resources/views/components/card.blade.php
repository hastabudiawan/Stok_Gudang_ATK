@props(['title' => null])
<div {{ $attributes->merge(['class' => 'min-w-0 rounded-2xl border border-slate-200/70 bg-white p-4 shadow-card dark:border-white/5 dark:bg-panel-dark sm:p-6']) }}>
    @if ($title || isset($action))
        <div class="mb-4 flex items-center justify-between gap-3">
            <h3 class="text-xl font-bold text-slate-900 dark:text-white sm:text-2xl">{{ $title }}</h3>
            {{ $action ?? '' }}
        </div>
    @endif
    {{ $slot }}
</div>
