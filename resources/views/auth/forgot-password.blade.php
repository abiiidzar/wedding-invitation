@extends('layouts.account')
@section('title', 'Lupa kata sandi')
@section('form')
    <p>Masukkan email akun aktif untuk menerima tautan pemulihan. Jika belum mengaktifkan akun, hubungi admin.</p>
    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
        <label for="email" class="block">Email</label>
        <input type="email" id="email" name="email" autocomplete="email" required class="w-full bg-white/5 border border-white/40 rounded-xl px-4 py-3 focus:border-[#D4AF37]">
        <button class="rounded-xl bg-[#D4AF37] px-5 py-3 font-semibold text-black">Kirim tautan pemulihan</button>
    </form>
@endsection
