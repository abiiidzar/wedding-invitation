@extends('layouts.account')
@section('title', 'Lupa kata sandi')
@section('intro')
    <p>Masukkan email akun aktif untuk menerima tautan pemulihan. Jika belum mengaktifkan akun, hubungi admin.</p>
@endsection
@section('form')
    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <label for="email">Email</label>
        <input type="email" id="email" name="email" autocomplete="email" value="{{ old('email') }}" required>
        <button>Kirim tautan pemulihan</button>
    </form>
@endsection
