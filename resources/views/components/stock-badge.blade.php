@props(['item'])
@php
    $styles = ['habis' => 'bg-red-100 text-red-700', 'menipis' => 'bg-yellow-100 text-yellow-800', 'aman' => 'bg-green-100 text-green-700'];
    $labels = ['habis' => 'Habis', 'menipis' => 'Di bawah minimum', 'aman' => 'Aman'];
@endphp
<span class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium {{ $styles[$item->status] }}">{{ $labels[$item->status] }}</span>