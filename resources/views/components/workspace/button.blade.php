@props(['href' => null, 'type' => 'submit', 'variant' => 'primary', 'disabled' => false])

@php
    $base = 'inline-flex min-h-11 items-center justify-center rounded-xl px-5 py-2.5 text-sm font-semibold transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#D4AF37] disabled:cursor-not-allowed disabled:opacity-50';
    $variants = [
        'primary' => 'bg-[#D4AF37] text-[#160F06] hover:bg-[#E9C85A]',
        'secondary' => 'border border-[#D4AF37]/30 text-[#F3D878] hover:bg-[#D4AF37]/10',
        'danger' => 'border border-rose-300/30 text-rose-200 hover:bg-rose-400/10',
    ];
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->class([$base, $variants[$variant] ?? $variants['primary']]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" @disabled($disabled) {{ $attributes->class([$base, $variants[$variant] ?? $variants['primary']]) }}>{{ $slot }}</button>
@endif
