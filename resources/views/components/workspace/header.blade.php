@props(['invitation', 'backUrl'])

<header class="flex flex-col gap-4 border-b border-[#D4AF37]/15 pb-5 sm:flex-row sm:items-end sm:justify-between">
    <div class="min-w-0 [overflow-wrap:anywhere]">
        @if($invitation->couple?->groom_name && $invitation->couple?->bride_name)
            <p class="text-sm text-white/70">{{ $invitation->couple->groom_name }} &amp; {{ $invitation->couple->bride_name }}</p>
        @endif
        <h1 class="mt-1 break-words font-playfair text-2xl text-white">{{ $invitation->title }}</h1>
        <p class="mt-1 text-sm text-white/60">
            {{ $invitation->service_type === 'self_service' ? 'Buat Sendiri' : ($invitation->service_type === 'full_service' ? 'Terima Beres' : 'Layanan belum dipetakan') }}
            <span aria-hidden="true">|</span>
            {{ $invitation->theme?->name ?? 'Template tidak tersedia' }}
        </p>
    </div>
    <a href="{{ $backUrl }}" class="inline-flex min-h-11 shrink-0 items-center justify-center rounded-xl border border-[#D4AF37]/25 px-4 py-2 text-sm text-white hover:bg-white/5 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#D4AF37]">
        Pilih undangan lain
    </a>
</header>
