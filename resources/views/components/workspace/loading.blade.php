@props(['message' => 'Memproses permintaan...'])

<div {{ $attributes->class(['inline-flex min-h-11 items-center gap-3 text-sm text-white/75']) }} role="status" aria-live="polite">
    <svg class="h-5 w-5 animate-spin text-[#D4AF37]" aria-hidden="true" viewBox="0 0 24 24" fill="none">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-90" d="M4 12a8 8 0 0 1 8-8" stroke="currentColor" stroke-width="4" stroke-linecap="round"></path>
    </svg>
    <span>{{ $message }}</span>
</div>
