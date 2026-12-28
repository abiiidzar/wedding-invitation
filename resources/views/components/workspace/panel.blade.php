@props(['title' => null, 'description' => null])

<section {{ $attributes->class(['rounded-2xl border border-[#D4AF37]/15 bg-[#120D11]']) }}>
    @if($title || $description || isset($actions))
        <header class="flex flex-col gap-3 border-b border-[#D4AF37]/10 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div>
                @if($title)<h2 class="font-playfair text-lg text-white">{{ $title }}</h2>@endif
                @if($description)<p class="mt-1 text-sm text-white/65">{{ $description }}</p>@endif
            </div>
            @isset($actions)<div class="shrink-0">{{ $actions }}</div>@endisset
        </header>
    @endif
    <div class="p-5 sm:p-6">{{ $slot }}</div>
</section>
