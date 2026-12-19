@props(['item'])
@php
    $styles = ['habis' => 'bg-rose-400/15 text-rose-500', 'menipis' => 'bg-amber-400/15 text-amber-500', 'aman' => 'bg-emerald-400/15 text-emerald-500'];
    $labels = ['habis' => 'Habis', 'menipis' => 'Di bawah minimum', 'aman' => 'Aman'];
@endphp
<span class="inline-flex whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold {{ $styles[$item->status] }}">{{ $labels[$item->status] }}</span>
