<section id="countdown" class="letter-countdown" aria-labelledby="countdown-title"
         x-data="countdown(targetDate)" hidden :hidden="!(days || hours || minutes || seconds)">
    <h2 id="countdown-title">Menuju hari pernikahan</h2>
    <div role="timer" aria-labelledby="countdown-title">
        @foreach (['days' => 'Hari', 'hours' => 'Jam', 'minutes' => 'Menit', 'seconds' => 'Detik'] as $unit => $label)
            <span><span x-text="String({{ $unit }}).padStart(2, '0')"></span> {{ $label }}</span>
        @endforeach
    </div>
</section>
