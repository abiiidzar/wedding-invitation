@extends('layouts.admin')
@section('title', 'Pengaturan Profil')
@section('content')
    <div class="max-w-4xl mx-auto space-y-6">

        <div class="flex items-center gap-4 mb-6">
            <span aria-hidden="true" class="relative grid h-20 w-20 shrink-0 place-items-center overflow-hidden rounded-full border text-2xl">
                {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                @if(auth()->user()->avatar)
                    <img src="{{ auth()->user()->avatar_url }}" alt="" onerror="this.hidden=true" class="absolute inset-0 h-full w-full object-cover">
                @endif
            </span>
            <div>
                <h2 class="font-playfair text-2xl text-white">{{ auth()->user()->name }}</h2>
                <p class="text-white/40 text-sm">{{ auth()->user()->email }}</p>
            </div>
        </div>

        @if (session('status') == 'profile-updated')
            <div class="bg-green-500/10 border border-green-500/30 text-green-400 text-sm rounded-xl p-4">
                Profil berhasil diperbarui.
            </div>
        @endif

        <div class="glass-card rounded-2xl p-6 md:p-8">
            <h3 class="font-playfair text-xl text-white mb-6">Informasi Dasar</h3>

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('patch')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="name" class="block text-white/50 text-xs tracking-[2px] uppercase mb-2">Nama Lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name', auth()->user()->name) }}" required class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50 transition-colors">
                        @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="email" class="block text-white/50 text-xs tracking-[2px] uppercase mb-2">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', auth()->user()->email) }}" required class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50 transition-colors">
                        @error('email') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="phone" class="block text-white/50 text-xs tracking-[2px] uppercase mb-2">No. Telepon</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', auth()->user()->phone) }}" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50 transition-colors">
                        @error('phone') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="panel-primary px-6 py-2.5">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        <div class="glass-card rounded-2xl p-6 md:p-8">
            <h3 class="font-playfair text-xl text-white mb-6">Keamanan (Password)</h3>

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('patch')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="md:col-span-2">
                        <label for="password" class="block text-white/50 text-xs tracking-[2px] uppercase mb-2">Password Baru</label>
                        <input type="password" id="password" name="password" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50 transition-colors" placeholder="Kosongkan jika tidak ingin mengubah">
                        @error('password') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="password_confirmation" class="block text-white/50 text-xs tracking-[2px] uppercase mb-2">Konfirmasi Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50 transition-colors">
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="px-6 py-2.5 rounded-xl font-poppins font-semibold text-sm tracking-wider transition-all duration-300 hover:opacity-90 border border-[#D4AF37]/30 text-[#D4AF37] hover:bg-[#D4AF37]/10">
                        Update Password
                    </button>
                </div>
            </form>
        </div>

        <div class="glass-card rounded-2xl p-6 md:p-8 border border-red-500/10">
            <h3 class="font-playfair text-xl text-red-400 mb-6">Hapus Akun</h3>
            <p class="text-white/50 text-sm mb-6">Setelah akun dihapus, semua data terkait akan dihilangkan permanen. Tindakan ini tidak dapat dibatalkan.</p>

            <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun ini?');">
                @csrf
                @method('delete')
                <div class="flex items-center gap-4">
                    <input type="password" name="password" placeholder="Masukkan password Anda" required class="flex-1 bg-white/5 border border-red-500/20 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-red-500/50 transition-colors">
                    <button type="submit" class="px-6 py-3 rounded-xl font-poppins font-semibold text-sm transition-all duration-300 bg-red-500/20 text-red-400 hover:bg-red-500/30">
                        Hapus Permanen
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
