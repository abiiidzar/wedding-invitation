@props(['label', 'tone' => 'neutral'])

@php
    $tones = [
        'neutral' => 'border-white/20 bg-white/5 text-white/80',
        'success' => 'border-emerald-400/30 bg-emerald-400/10 text-emerald-200',
        'warning' => 'border-amber-300/30 bg-amber-300/10 text-amber-100',
        'danger' => 'border-rose-300/30 bg-rose-300/10 text-rose-200',
    ];
@endphp

<span class="inline-flex min-h-7 items-center rounded-full border px-3 py-1 text-xs font-medium {{ $tones[$tone] ?? $tones['neutral'] }}">
    {{ $label }}
</span>
