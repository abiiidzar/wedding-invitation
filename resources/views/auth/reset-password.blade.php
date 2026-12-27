@extends('layouts.account')
@section('title', ($activation ?? false) ? 'Aktifkan akun' : 'Atur ulang kata sandi')
@section('form')
    <form method="POST" action="{{ ($activation ?? false) ? $request->fullUrl() : route('password.store') }}" class="space-y-4">
        @csrf
        @unless($activation ?? false)
            <input type="hidden" name="token" value="{{ $request->route('token') }}">
            <label for="email" class="block">Email</label>
            <input type="email" id="email" name="email" autocomplete="username" required value="{{ $request->string('email') }}"
                class="w-full bg-white/5 border border-white/40 rounded-xl px-4 py-3 focus:border-[#D4AF37]">
        @endunless
        @foreach(['password' => 'Kata sandi baru', 'password_confirmation' => 'Ulangi kata sandi'] as $field => $label)
            <label for="{{ $field }}" class="block">{{ $label }}</label>
            <input type="password" id="{{ $field }}" name="{{ $field }}" required autocomplete="new-password"
                class="w-full bg-white/5 border border-white/40 rounded-xl px-4 py-3 focus:border-[#D4AF37]">
        @endforeach
        <button class="rounded-xl bg-[#D4AF37] px-5 py-3 font-semibold text-black">{{ ($activation ?? false) ? 'Aktifkan akun' : 'Simpan kata sandi' }}</button>
    </form>
@endsection
