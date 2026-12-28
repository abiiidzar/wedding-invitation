@extends('layouts.account')
@section('title', 'Konfirmasi kata sandi')
@section('intro')
    <p>Masukkan kembali kata sandi akun Anda sebelum melanjutkan.</p>
@endsection
@section('form')
    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf
        <label for="password">Kata sandi</label>
        <input id="password" type="password" name="password" required autocomplete="current-password">
        <button type="submit">Konfirmasi</button>
    </form>
@endsection
