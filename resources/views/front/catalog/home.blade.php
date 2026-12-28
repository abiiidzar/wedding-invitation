@extends('front.catalog.layout')
@section('title', 'Undangan Pernikahan Digital')
@section('head')
    <meta name="description" content="Lihat demo undangan pernikahan digital, pilih desain, lalu buat sendiri atau serahkan pengerjaannya kepada admin.">
    <link rel="stylesheet" href="{{ asset('catalog/home.css') }}">
@endsection
@section('navigation')
    <nav aria-label="Navigasi utama">
        <a href="{{ route('catalog.index') }}">Katalog</a>
        <a href="#layanan">Layanan</a>
        <a href="#cara-pesan">Cara pesan</a>
        <a href="#faq">FAQ</a>
    </nav>
@endsection
@section('content')
    <div class="intro">
        <div>
            <h1>Undangan digital untuk <em>hari bahagia Anda.</em></h1>
            <p>Pilih desain pernikahan yang Anda sukai. Isi sendiri cerita dan detail acara, atau serahkan pengerjaannya kepada kami.</p>
            <div class="links">
                <a class="button" href="{{ route('catalog.index') }}">Lihat katalog</a>
                @if ($featured = $designs?->first())
                    <a href="{{ route('demo.show', $featured['slug']) }}">Lihat demo {{ $featured['name'] }}</a>
                @endif
            </div>
        </div>
        @if ($featured)
            <div class="stationery" aria-hidden="true">
                <svg viewBox="0 0 460 420" fill="none" stroke="#957855" stroke-width="1.4">
                    <path fill="#efe4d2" d="M32 156 180 22Q192 11 204 22L395 150V375H32Z"/>
                    <path d="m32 156 181 129 182-135M32 375l151-111m212 111L245 262"/>
                    <g id="sprig">
                        <path d="M24 403Q102 336 22 213M56 361Q6 351 8 299Q51 313 56 361ZM54 310Q12 300 10 255Q48 269 54 310ZM60 339Q100 319 91 267Q55 297 60 339ZM43 252Q31 208 57 175Q76 214 43 252Z"/>
                    </g>
                    <use href="#sprig" transform="rotate(180 230 210)"/>
                </svg>
                <div class="cover">@include('front.catalog.image', ['design' => $featured])</div>
            </div>
        @endif
    </div>

    <section id="koleksi">
        <div class="results">
            <h2>Koleksi undangan</h2>
            <a href="{{ route('catalog.index') }}">Semua desain</a>
        </div>
        @if ($designs === null)
            <p>Koleksi belum dapat dimuat. Coba buka katalog beberapa saat lagi.</p>
        @elseif ($designs->isEmpty())
            <p>Belum ada desain yang tersedia. Silakan cek kembali nanti.</p>
        @else
            <div class="samples">
                @foreach ($designs as $design)
                    <article>
                        <a class="cover" href="{{ route('demo.show', $design['slug']) }}" aria-label="Lihat demo {{ $design['name'] }}">
                            @include('front.catalog.image')
                        </a>
                        <div>
                            <h3>{{ $design['name'] }}</h3>
                            @if ($design['category'])<p class="meta">{{ $design['category'] }}</p>@endif
                            <a href="{{ route('demo.show', $design['slug']) }}">Lihat demo</a>
                            <a class="button secondary" href="{{ route('catalog.services', $design['slug']) }}">Pilih layanan</a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <section id="layanan">
        <h2>Siapa yang menyiapkan undangan?</h2>
        <div class="choices">
            @foreach (config('catalog.services') as [$label, $description])
                <div><h3>{{ $label }}</h3><p>{{ $description }}</p></div>
            @endforeach
        </div>
        <div class="features">
            <h3>Untuk Anda dan tamu</h3>
            <p>Bagikan tautan pribadi untuk setiap tamu. Pantau konfirmasi kehadiran (RSVP) dan baca ucapan di dashboard. Tampilkan lokasi acara, galeri foto dan musik sesuai paket yang dipilih.</p>
        </div>
    </section>

    <section class="guide" id="cara-pesan">
        <h2>Cara memesan</h2>
        <ol>
            <li>Buka demo di katalog dan pilih desain.</li>
            <li>Pilih layanan, lalu periksa harga dan rincian pesanan.</li>
            <li>Konfirmasikan pesanan dan pembayaran dengan admin melalui WhatsApp.</li>
            <li>Setelah akses diberikan, masuk untuk mengisi atau meninjau undangan sebelum terbit.</li>
        </ol>
    </section>
    <section class="guide" id="faq">
        <h2>Pertanyaan umum</h2>
        <div>
            <details>
                <summary>Apakah saya perlu akun untuk melihat demo?</summary>
                <p>Tidak. Anda bisa mencoba desain dengan data contoh sebelum memesan.</p>
            </details>
            <details>
                <summary>Di mana saya bisa melihat harga?</summary>
                <p>Harga di katalog mengikuti desain dan layanan. Jika harga belum tersedia, tanyakan kepada admin sebelum membayar.</p>
            </details>
            <details>
                <summary>Apakah saya bisa mengganti desain setelah memesan?</summary>
                <p>Hubungi admin untuk meminta perubahan. Hanya admin yang berwenang yang dapat mengganti desain pesanan.</p>
            </details>
            <details>
                <summary>Apakah tamu harus masuk ke dashboard?</summary>
                <p>Tidak. Tamu cukup membuka tautan undangan yang Anda bagikan setelah undangan terbit.</p>
            </details>
        </div>
    </section>
    <section class="closing">
        @if ($contact)
            <h2>Masih ragu memilih layanan?</h2>
            <a class="button" href="{{ $contact }}">Konsultasi lewat WhatsApp</a>
        @else
            <h2>Temukan desain untuk pernikahan Anda</h2>
            <a class="button" href="{{ route('catalog.index') }}">Jelajahi katalog</a>
        @endif
    </section>
@endsection
@section('footer')
    <footer>Undangan Pernikahan <a href="#beranda">Kembali ke atas</a></footer>
@endsection
