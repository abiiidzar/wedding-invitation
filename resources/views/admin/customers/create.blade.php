@extends('layouts.admin')
@section('title', 'Tambah Pelanggan')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <h1 class="font-playfair text-2xl text-white">Tambah pelanggan</h1>
        <p class="mt-2 text-sm text-white/70">Gunakan email pelanggan setelah pesanan dikonfirmasi. Satu akun dapat digunakan untuk beberapa undangan.</p>
    </div>
    <form method="POST" action="{{ route('admin.customers.store') }}" class="glass-card rounded-2xl p-6 md:p-8 space-y-6">
        @csrf
        @if(request()->boolean('from_order') || old('from_order') === '1')
            <input type="hidden" name="from_order" value="1">
            <p class="text-sm">Setelah akun dibuat, Anda akan kembali ke formulir pesanan dengan pelanggan ini terpilih.</p>
        @endif
        @foreach (['name' => ['Nama lengkap', 'text', 255], 'email' => ['Email', 'email', 255], 'phone' => ['Nomor telepon (opsional)', 'tel', 20]] as $field => [$label, $type, $max])
            <div>
                <label for="{{ $field }}" class="block text-sm text-white mb-2">{{ $label }}</label>
                <input type="{{ $type }}" id="{{ $field }}" name="{{ $field }}" maxlength="{{ $max }}"
                    value="{{ is_string(old($field)) ? old($field) : '' }}" @required($field !== 'phone') autocomplete="off"
                    @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror
                    class="w-full bg-white/5 border border-white/40 rounded-xl px-4 py-3 text-white focus:border-[#D4AF37]">
                @error($field)
                    <p id="{{ $field }}-error" role="alert" class="mt-2 text-sm text-red-300">{{ $message }}</p>
                @enderror
            </div>
        @endforeach
        <p class="text-sm text-white/70">Akun belum bisa digunakan untuk masuk. Menyimpan akun tidak mengirim email atau membuat undangan.</p>
        <x-workspace.button>Buat akun pelanggan</x-workspace.button>
    </form>
    <form method="POST" action="{{ route('admin.customers.activation') }}" class="space-y-3">
        @csrf
        <h2 class="font-playfair text-xl">Kirim tautan aktivasi</h2>
        <p class="text-sm text-white/70">Kirim setelah pesanan siap. Tautan baru menggantikan tautan sebelumnya. Untuk akun dari sesi lain, hubungi super admin.</p>
        <label for="activation_email" class="block text-sm">Email pelanggan</label>
        <input type="email" required id="activation_email" name="activation_email" maxlength="255"
            value="{{ session('activation_email') ?? (is_string(old('activation_email')) ? old('activation_email') : '') }}"
            class="w-full bg-white/5 border border-white/40 rounded-xl px-4 py-3 focus:border-[#D4AF37]">
        @error('activation_email') <p role="alert" class="text-sm text-red-300">{{ $message }}</p> @enderror
        <x-workspace.button variant="secondary">Kirim tautan aktivasi</x-workspace.button>
    </form>
</div>
@endsection
