<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Undangan Pernikahan</title>
    <link rel="stylesheet" href="{{ asset('catalog/style.css') }}">
    <script defer src="{{ asset('catalog/catalog.js') }}"></script>
</head>
<body>
    <header>
        <a class="identity" href="{{ route('catalog.index') }}">
            <svg aria-hidden="true" width="28" height="28" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round">
                <path d="M2 11 14 2l12 9v14H2zM2 11l12 8 12-8M2 25l9-8m15 8-9-8"/>
            </svg>
            Undangan Pernikahan
        </a>
        @auth
            <a href="{{ route('dashboard') }}">Dashboard</a>
        @else
            <a href="{{ route('login') }}">Masuk</a>
        @endauth
    </header>
    <main>@yield('content')</main>
</body>
</html>
