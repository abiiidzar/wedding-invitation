@extends('layouts.admin')
@section('title', 'Tambah User')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="font-playfair text-2xl text-white">Tambah User Baru</h2>
            <p class="text-white/40 text-sm mt-1">Buat akun untuk pengantin atau vendor.</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="text-sm text-white/50 hover:text-white">Kembali</a>
    </div>

    <div class="glass-card rounded-2xl p-6 md:p-8">
        @if ($errors->any())
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 text-sm rounded-xl p-4 mb-6">
                {{ implode(' ', $errors->all()) }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="name" class="block text-white/50 text-xs tracking-[2px] uppercase mb-2">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50 transition-colors">
                </div>
                <div>
                    <label for="email" class="block text-white/50 text-xs tracking-[2px] uppercase mb-2">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50 transition-colors">
                </div>
                <div>
                    <label for="phone" class="block text-white/50 text-xs tracking-[2px] uppercase mb-2">No. Telepon</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50 transition-colors">
                </div>
                <div>
                    <label for="role" class="block text-white/50 text-xs tracking-[2px] uppercase mb-2">Role</label>
                    <select id="role" name="role" required class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50 transition-colors">
                        <option value="admin" class="bg-[#080508]" @selected(old('role') == 'admin')">Admin (Vendor)</option>
                        <option value="editor" class="bg-[#080508]" @selected(old('role') == 'editor')">Editor</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label for="password" class="block text-white/50 text-xs tracking-[2px] uppercase mb-2">Password</label>
                    <input type="password" id="password" name="password" required class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50 transition-colors">
                </div>
                <div class="md:col-span-2">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" class="sr-only" @checked(old('is_active', true))>
                        <span class="w-5 h-5 rounded border border-[#D4AF37]/30 bg-white/5 flex items-center justify-center mr-3">
                            <svg class="w-3 h-3 text-[#D4AF37] hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </span>
                        <span class="text-white/70 text-sm">Aktifkan Akun</span>
                    </label>
                </div>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="px-6 py-2.5 rounded-xl font-poppins font-semibold text-sm tracking-wider transition-all duration-300 hover:opacity-90" style="background: linear-gradient(135deg, #D4AF37, #A8881A); color: #000;">
                    Simpan User
                </button>
            </div>
        </form>
    </div>
</div>
<script>
    document.querySelectorAll('label.flex input[type="checkbox"]').forEach(checkbox => {
        const checkSvg = checkbox.nextElementSibling.querySelector('svg');
        if (checkbox.checked) checkSvg.classList.remove('hidden');
        checkbox.addEventListener('change', () => {
            if (checkbox.checked) checkSvg.classList.remove('hidden');
            else checkSvg.classList.add('hidden');
        });
    });
</script>
@endsection
