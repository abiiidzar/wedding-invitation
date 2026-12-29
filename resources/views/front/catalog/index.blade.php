@extends('front.catalog.layout')
@section('title', 'Katalog desain')
@section('head')
    <link rel="stylesheet" href="{{ asset('catalog/colors.css') }}">
    <script defer src="{{ asset('catalog/colors.js') }}"></script>
@endsection
@section('content')
    <h1>Pilih desain undangan</h1>
    @if (($failure ?? null) === 503)
        <p>Katalog belum bisa dimuat.</p>
        <a href="{{ request()->fullUrl() }}">Coba lagi</a>
    @elseif (isset($failure))
        <p>Tema ini tidak lagi tersedia.</p>
        <a href="{{ route('catalog.index') }}">Kembali ke katalog</a>
    @elseif ($empty)
        <p>Belum ada desain yang tersedia.</p>
    @else
        <form class="filters" role="search" action="{{ route('catalog.index') }}">
            <label>Cari nama atau kode
                <input type="search" name="q" maxlength="100" value="{{ $filters['q'] ?? '' }}" placeholder="Minang">
            </label>
            @if ($categories->isNotEmpty())
                <label>Kategori
                    <select name="category">
                        <option value="">Semua</option>
                        @foreach ($categories as $category)
                            <option @selected(($filters['category'] ?? null) === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                </label>
            @endif
            <button>Cari</button>
        </form>
        <div class="results">
            {{ $designs->count() }} desain
            @if ($filters)<a href="{{ route('catalog.index') }}">Hapus filter</a>@endif
        </div>
        <div class="gallery">
            @forelse ($designs as $design)
                @php
                    $query = $filters + $design['variantQuery'];
                    $variant = $query['variant'] ?? array_key_first($design['colors']);
                    $demo = route('demo.show', ['slugTema' => $design['slug']] + $query);
                @endphp
                <article id="tema-{{ $design['slug'] }}" tabindex="-1">
                    <a class="cover" href="{{ $demo }}" aria-label="Lihat demo {{ $design['name'] }}">
                        @include('front.catalog.image')
                    </a>
                    <h2>{{ $design['name'] }}</h2>
                    <p class="meta">Kode: {{ $design['slug'] }} @if ($design['category']) / {{ $design['category'] }} @endif</p>
                    @include('front.catalog.colors', ['slug' => $design['slug'], 'colors' => $design['colors']])
                    @if (array_filter($design['prices']))
                        @foreach (config('catalog.services') as $key => [$label])
                            <div class="price">{{ $label }} <strong>{{ $design['prices'][$key] ?? 'Harga belum tersedia' }}</strong></div>
                        @endforeach
                    @else
                        <p>Harga belum tersedia</p>
                    @endif
                    <div class="actions">
                        <a class="button secondary" href="{{ $demo }}">Lihat Demo</a>
                        <a class="button" href="{{ route('catalog.services', ['slug' => $design['slug']] + $query) }}">Pilih Layanan</a>
                    </div>
                </article>
            @empty
                <p>Tidak ada desain yang cocok. Coba nama lain atau hapus filter.</p>
            @endforelse
        </div>
    @endif
@endsection
