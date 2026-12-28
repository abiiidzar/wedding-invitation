@extends('layouts.account')
@section('title', ($activation ?? false) ? 'Aktifkan akun' : 'Atur ulang kata sandi')
@section('form')
    <form method="POST" action="{{ ($activation ?? false) ? $request->fullUrl() : route('password.store') }}">
        @csrf
        @unless($activation ?? false)
            <input type="hidden" name="token" value="{{ $request->route('token') }}">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" autocomplete="username" required value="{{ $request->string('email') }}">
        @endunless
        @foreach(['password' => 'Kata sandi baru', 'password_confirmation' => 'Ulangi kata sandi'] as $field => $label)
            <label for="{{ $field }}">{{ $label }}</label>
            <input type="password" id="{{ $field }}" name="{{ $field }}" required autocomplete="new-password">
        @endforeach
        <button>{{ ($activation ?? false) ? 'Aktifkan akun' : 'Simpan kata sandi' }}</button>
    </form>
@endsection
