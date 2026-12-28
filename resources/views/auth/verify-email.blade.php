@extends('layouts.account')
@section('title', 'Verifikasi email')
@section('intro')
    <p>Buka tautan yang kami kirim ke email Anda untuk memverifikasi akun.</p>
@endsection
@section('form')
    <p>Belum menerima email? Periksa folder spam atau minta tautan baru.</p>
    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit">Kirim ulang email verifikasi</button>
    </form>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="secondary">Keluar</button>
    </form>
@endsection
