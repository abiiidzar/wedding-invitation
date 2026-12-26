<footer class="letter-part letter-closing">
    <div class="letter-flourish" aria-hidden="true">
        <img src="{{ $sprig }}" alt="" width="60" height="38">
    </div>
    <h2>Terima kasih</h2>
    <p>Kehadiran dan doa restu Anda sangat berarti bagi kami.</p>
    @if ($groom !== '' && $bride !== '')
        <p class="letter-signature">{{ $groom }} &amp; {{ $bride }}</p>
    @endif
    <nav aria-label="Navigasi undangan">
        <a class="letter-link" href="#hero"><x-front.icon name="house" width="20" height="20" /> Kembali ke atas</a>
        @foreach (['events' => ['calendar', 'Acara'], 'rsvp' => ['mail', 'RSVP'], 'wishes' => ['message', 'Buku tamu']] as $id => [$icon, $label])
            @if ($sections[$id])
                <a class="letter-link" href="#{{ $id }}"><x-front.icon :name="$icon" width="20" height="20" /> {{ $label }}</a>
            @endif
        @endforeach
    </nav>
</footer>
