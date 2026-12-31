@extends('front.catalog.layout')
@section('title', 'Pilih layanan')
@section('content')
    <a href="{{ route('catalog.index', $filters) }}#tema-{{ $design['slug'] }}">Kembali ke katalog</a>
    <h1>Pilih layanan</h1>
    <div class="chosen">
        <div class="cover">@include('front.catalog.image')</div>
        <div>
            <h2>{{ $design['name'] }}</h2>Kode: {{ $design['slug'] }}
            @if($color)
                <div>Warna: <strong>{{ $color }}</strong></div>
                <a href="{{ route('demo.show', [$design['slug']] + $filters) }}">Lihat demo dan ubah warna</a>
            @endif
        </div>
    </div>
    <form action="{{ route('catalog.services', $design['slug']) }}#ringkasan" method="get">
        @foreach ($filters as $key => $value)
            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
        @endforeach
        <fieldset>
            <legend>Siapa yang mengerjakan undangan?</legend>
            <div class="choices">
                @foreach ($services as $key => [$label, $description])
                    <label class="option">
                        <input type="radio" required name="service_type" value="{{ $key }}" @checked($selected === $key)>
                        <span><strong>{{ $label }}</strong>{{ $description }}
                            @if($key === 'self_service' && $variant !== array_key_first($design['colors']))
                                Warna {{ $color }} memerlukan paket Premium.
                            @endif
                            <b>{{ $design['prices'][$key] ?? 'Harga belum tersedia' }}</b></span>
                    </label>
                @endforeach
            </div>
        </fieldset>
        <p>Keduanya memungkinkan Anda mengelola tamu, membagikan undangan, serta melihat RSVP dan ucapan. Konfirmasikan kuota dan jatah revisi dengan admin.</p>
        <button>Lihat ringkasan</button>
    </form>
    @if ($draft)
        <section id="ringkasan" tabindex="-1" data-service="{{ $selected }}">
            <h2>Ringkasan pilihan</h2>
            <p>{{ $design['name'] }} ({{ $design['slug'] }}) / {{ $services[$selected][0] }} / {{ $design['prices'][$selected] ?? 'Harga belum tersedia' }}</p>
            <label>Draf pesan<textarea readonly rows="5">{{ $draft }}</textarea></label>
            @if ($order)
                <p>Draf akan terbuka di WhatsApp. Tekan Kirim di sana, lalu tunggu konfirmasi pesanan dan pembayaran dari admin.</p>
                <a class="button" href="{{ $order }}">Kirim ke WhatsApp Admin</a>
            @else
                <p>Pemesanan lewat WhatsApp belum tersedia. Anda bisa menyalin draf pertanyaan ini.</p>
                <button type="button" hidden>Salin draf</button>
                <span role="status"></span>
            @endif
        </section>
    @endif
@endsection
