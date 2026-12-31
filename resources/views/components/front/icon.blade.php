@props(['name'])
@php
    $path = match ($name) {
        'rings' => 'M14 14a6 6 0 1 1-12 0 6 6 0 1 1 12 0ZM22 14a6 6 0 1 1-12 0 6 6 0 1 1 12 0ZM12 2v2M7 3l1 2M17 3l-1 2',
        'flower' => 'M12 3C9 6 8 9 12 15C16 9 15 6 12 3ZM10 10Q7 7 3 7Q3 17 12 20Q21 17 21 7Q17 7 14 10M12 15v5M2 14q1 6 10 6q9 0 10-6',
        'bank' => 'M2 9l10-6 10 6H2ZM5 12v6m5-6v6m4-6v6m5-6v6M2 21h20',
        'check' => 'M4 12l5 5L20 6',
        'x' => 'M5 5l14 14M5 19L19 5',
        'house' => 'M3 10l9-8 9 8v11h-6v-7H9v7H3Z',
        'heart' => 'M12 21 3.5 12C-2 5 7 0 12 6C17 0 26 5 20.5 12Z',
        'book' => 'M12 6Q8 3 2 4v15q6-1 10 2q4-3 10-2V4q-6-1-10 2v15',
        'calendar' => 'M5 5h14q2 0 2 2v12q0 2-2 2H5q-2 0-2-2V7q0-2 2-2ZM7 3v4m10-4v4M3 10h18M8 15h2',
        'image' => 'M3 3h18v18H3ZM3 17l5-5 4 4 5-6 4 5M10 8a1.5 1.5 0 1 1-3 0 1.5 1.5 0 1 1 3 0Z',
        'gift' => 'M2 8h20v4H2ZM4 12v9h16v-9M12 8v13M12 8C1 8 6-4 12 8C18-4 23 8 12 8Z',
        'mail' => 'M2 5h20v14H2ZM2 6l10 7 10-7',
        'pin' => 'M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0ZM15 10a3 3 0 1 1-6 0 3 3 0 1 1 6 0Z',
        'message' => 'M5 4h14q3 0 3 3v8q0 3-3 3h-9l-6 4v-4q-2 0-2-3V7q0-3 3-3ZM7 9h10M7 13h6',
    };
@endphp
<svg {{ $attributes }} data-icon="{{ $name }}" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
    <path d="{{ $path }}" />
</svg>
