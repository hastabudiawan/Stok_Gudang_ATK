@props(['label', 'value', 'icon', 'iconBg' => '#4d6bfe', 'caption' => null, 'trend' => null, 'trendValue' => null])
<div class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-card dark:border-white/5 dark:bg-panel-dark">
    <div class="mb-6 flex items-start justify-between">
        <span class="text-sm text-slate-400">{{ $label }}</span>
        <span class="flex h-11 w-11 items-center justify-center rounded-xl text-white" style="background-color: {{ $iconBg }}">
            <x-icon :name="$icon" class="h-5 w-5" />
        </span>
    </div>
    <div class="mb-3 text-3xl font-bold text-slate-900 dark:text-white">{{ $value }}</div>
    <div class="flex items-center gap-1.5 text-sm">
        @if ($trend)
            <span class="flex items-center gap-1 font-semibold {{ $trend === 'up' ? 'text-emerald-500' : 'text-rose-500' }}">
                <x-icon :name="$trend === 'up' ? 'trending-up' : 'trending-down'" class="h-4 w-4" />
                {{ $trendValue }}
            </span>
        @endif
        <span class="text-slate-400">{{ $caption }}</span>
    </div>
</div>
