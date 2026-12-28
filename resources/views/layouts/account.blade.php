<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="referrer" content="no-referrer">
    <title>@yield('title') | Undangan Pernikahan</title>
    <x-ui-theme />
    <link rel="stylesheet" href="{{ asset('catalog/style.css') }}">
    <link rel="stylesheet" href="{{ asset('catalog/account.css') }}">
</head>
<body>
    <header>
        <a class="identity" href="{{ route('home') }}"><x-envelope /> Undangan Pernikahan</a>
        <x-theme-toggle />
        <a href="{{ route('catalog.index') }}">Katalog</a>
    </header>
    <main>
        <div class="account-intro">
            <h1>@yield('heading', View::getSection('title'))</h1>
            @yield('intro')
        </div>
        <div class="account-form">
            @if(session('status'))
                <p role="status">{{ session('status') === 'verification-link-sent' ? 'Tautan verifikasi baru sudah dikirim ke email Anda.' : session('status') }}</p>
            @endif
            @if(session('error'))<p role="alert">{{ session('error') }}</p>@endif
            @foreach($errors->all() as $message)<p role="alert">{{ $message }}</p>@endforeach
            @yield('form')
            @guest
                @unless(request()->routeIs('login'))
                    <a href="{{ route('login') }}">Kembali ke halaman masuk</a>
                @endunless
            @endguest
        </div>
    </main>
</body>
</html>
