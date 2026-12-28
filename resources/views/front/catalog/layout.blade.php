<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Undangan Pernikahan</title>
    <x-ui-theme />
    <link rel="stylesheet" href="{{ asset('catalog/style.css') }}">
    @yield('head')
    <script defer src="{{ asset('catalog/catalog.js') }}"></script>
</head>
<body>
    <header id="beranda">
        <a class="identity" href="{{ route('home') }}" aria-label="Undangan Pernikahan, beranda">
            <x-envelope />
            Undangan Pernikahan
        </a>
        @yield('navigation')
        <x-theme-toggle />
        @auth
            <a href="{{ route('dashboard') }}">Dashboard</a>
        @else
            <a href="{{ route('login') }}">Masuk</a>
        @endauth
    </header>
    <main>@yield('content')</main>
    @yield('footer')
</body>
</html>
