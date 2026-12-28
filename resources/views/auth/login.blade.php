@extends('layouts.account')
@section('title', 'Masuk')
@section('heading')Masuk ke <em>ruang kerja</em>@endsection
@section('intro')
    <p>Kelola undangan, bagikan tautan pribadi, dan lihat siapa saja yang akan hadir.
        <br> superadmin@wedding.com
        <br> admin@wedding.com
    </p>
@endsection
@section('form')
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
        <label for="password">password</label>
        <input id="password" type="password" name="password" autocomplete="current-password" required>
        <div class="preferences">
            <label><input type="checkbox" name="remember" @checked(old('remember'))> Ingat saya</label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}">Lupa kata sandi?</a>
            @endif
        </div>
        <button type="submit">Masuk ke Dashboard</button>
    </form>
@endsection
