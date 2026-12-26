@php
    $initial = static fn (string $name) => mb_strtoupper(Str::match('/^\X/u', $name));
@endphp
<header class="letter-cover" :hidden="opened" aria-labelledby="cover-title">
    <div class="letter-fold">
        @if (filled($coverImage))
            <img class="letter-portrait" src="{{ $coverImage }}" alt="" fetchpriority="high"
                 x-init="if ($el.complete && !$el.naturalWidth) $el.remove()" x-on:error="$el.remove()">
        @endif
        <div class="letter-face">
            <div class="letter-mark" aria-hidden="true">
                <img src="{{ $sprig }}" alt="" width="76" height="48">
                @if ($groom !== '' && $bride !== '')
                    <span>{{ $initial($groom) }} &amp; {{ $initial($bride) }}</span>
                @endif
                <img src="{{ $sprig }}" alt="" width="76" height="48">
            </div>
            <h1 id="cover-title">
                @if ($groom !== '' && $bride !== '')
                    {{ $groom }} <span>&amp;</span> {{ $bride }}
                @else
                    {{ $title }}
                @endif
            </h1>
            @if ($eventDate)
                <time datetime="{{ $eventDate->toDateString() }}">{{ $eventDate->translatedFormat('l, j F Y') }}</time>
            @endif
            <p class="letter-recipient">Kepada Yth.<strong>{{ $invitationConfig['guestName'] }}</strong></p>
            <button type="button" class="letter-open" aria-controls="letter-content" @click="openInvitation()">
                <x-front.icon name="mail" width="20" height="20" />
                Buka Undangan
            </button>
            @if ($isPreview)
                <p class="mt-4 text-sm">{{ $mode === 'demo' ? 'Demo undangan' : 'Pratinjau pribadi' }}</p>
            @endif
        </div>
    </div>
</header>
