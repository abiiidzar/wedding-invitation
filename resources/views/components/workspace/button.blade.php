@props(['href' => null, 'type' => 'submit', 'variant' => 'primary', 'disabled' => false])

@php
    $base = 'inline-flex min-h-11 items-center justify-center px-5 py-2.5 text-sm font-semibold transition-colors disabled:cursor-not-allowed';
    $variants = [
        'primary' => 'panel-primary',
        'secondary' => 'panel-secondary',
        'danger' => 'panel-danger',
    ];
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->class([$base, $variants[$variant] ?? $variants['primary']]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" @disabled($disabled) {{ $attributes->class([$base, $variants[$variant] ?? $variants['primary']]) }}>{{ $slot }}</button>
@endif
