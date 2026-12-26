<section id="hero" class="letter-hero" aria-labelledby="hero-title">
    <h1 id="hero-title">
        @if ($groom !== '' && $bride !== '')
            {{ $groom }} <span>&amp;</span> {{ $bride }}
        @else
            {{ $title }}
        @endif
    </h1>
    <div class="letter-flourish" aria-hidden="true">
        <img src="{{ $sprig }}" alt="" width="76" height="48">
    </div>
    @if ($eventDate)
        <time datetime="{{ $eventDate->toDateString() }}">{{ $eventDate->translatedFormat('l, j F Y') }}</time>
    @endif
    @if (filled($mainEvent?->location))
        <p>{{ $mainEvent->location }}</p>
    @endif
    <div class="letter-shortcuts">
        @foreach (['events' => 'Detail Acara', 'rsvp' => 'RSVP'] as $id => $label)
            @if ($sections[$id])
                <template x-if="shortcuts.includes('{{ $id }}')">
                    <a href="#{{ $id }}">{{ $label }}</a>
                </template>
            @endif
        @endforeach
    </div>
    @if (filled($coverImage))
        <img class="letter-hero-photo" src="{{ $coverImage }}" alt="" loading="lazy" decoding="async"
             x-init="if ($el.complete && !$el.naturalWidth) $el.remove()" x-on:error="$el.remove()">
    @endif
</section>
