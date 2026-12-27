<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="referrer" content="no-referrer">
    <title>@yield('title')</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-[#080508] text-white px-5 py-12">
    <main class="max-w-md mx-auto space-y-5">
        <h1 class="font-playfair text-3xl">@yield('title')</h1>
        @if(session('status')) <p role="status">{{ session('status') }}</p> @endif
        @foreach($errors->all() as $message) <p role="alert" class="text-red-300">{{ $message }}</p> @endforeach
        @yield('form')
        <a class="inline-block py-3 text-[#D4AF37] underline" href="{{ route('login') }}">Kembali ke halaman masuk</a>
    </main>
</body>
</html>
