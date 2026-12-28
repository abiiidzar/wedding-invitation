@props(['title', 'description'])

<div {{ $attributes->class(['rounded-2xl border border-dashed border-[#D4AF37]/25 px-5 py-10 text-center']) }}>
    <h2 class="font-playfair text-xl text-white">{{ $title }}</h2>
    <p class="mx-auto mt-2 max-w-prose text-sm leading-6 text-white/65">{{ $description }}</p>
    @if(isset($slot) && trim((string) $slot) !== '')<div class="mt-5">{{ $slot }}</div>@endif
</div>
