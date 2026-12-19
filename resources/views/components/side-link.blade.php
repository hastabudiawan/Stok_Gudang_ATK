@props(['href', 'icon', 'active' => false, 'badge' => 0])
{{-- Baris menu sidebar: penanda biru di kiri + pil biru untuk menu aktif (sama seperti desain React) --}}
<a href="{{ $href }}" @click="sidebar = false" class="relative block px-4">
    @if ($active)
        <span class="absolute left-0 top-1/2 h-6 w-1 -translate-y-1/2 rounded-r-full bg-brand-blue"></span>
    @endif
    <span class="flex items-center gap-3 rounded-xl px-4 py-3 text-[15px] font-medium transition-colors {{ $active ? 'bg-brand-blue text-white shadow-sm shadow-brand-blue/30' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-white/5' }}">
        <x-icon :name="$icon" class="h-5 w-5 shrink-0" />
        <span class="flex-1">{{ $slot }}</span>
        @if ($badge)
            <span class="rounded-full bg-rose-500 px-1.5 py-0.5 text-[10px] font-semibold text-white">{{ $badge }}</span>
        @endif
    </span>
</a>
