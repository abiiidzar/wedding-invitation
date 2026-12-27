@extends('layouts.admin')
@section('title', 'Buat Undangan Baru')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="font-playfair text-2xl text-white">Buat Undangan</h2>
            <p class="text-white/70 text-sm mt-1">Pilih pelanggan dan layanan sesuai pesanan. Undangan disimpan sebagai draf.</p>
        </div>
        <a href="{{ route('admin.invitations.index') }}" class="text-sm text-white/50 hover:text-white">Kembali</a>
    </div>

    <div class="glass-card rounded-2xl p-6 md:p-8">
        @if ($errors->any())
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 text-sm rounded-xl p-4 mb-6">
                Mohon perbaiki kesalahan berikut: <br>
                {{ implode(' ', $errors->all()) }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.invitations.store') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="md:col-span-2">
                    <label for="title" class="block text-white/50 text-xs tracking-[2px] uppercase mb-2">Judul Undangan</label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" required autofocus class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50 transition-colors" placeholder="Contoh: Andri & Putri Wedding">
                </div>

                <div>
                    <label for="theme_id" class="block text-white/50 text-xs tracking-[2px] uppercase mb-2">Tema Undangan</label>
                    <select id="theme_id" name="theme_id" required class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50 transition-colors">
                        @include('admin.invitations.theme-options')
                    </select>
                </div>

                <div>
                    <label for="max_guests" class="block text-white/50 text-xs tracking-[2px] uppercase mb-2">Kapasitas Tamu</label>
                    <input type="number" id="max_guests" name="max_guests" min="1" value="{{ old('max_guests') }}" required class="w-full bg-white/5 border border-white/40 rounded-xl px-4 py-3 text-white text-sm focus:border-[#D4AF37]">
                </div>

                <div class="md:col-span-2">
                    <label for="user_id" class="block text-white/80 text-sm mb-2">Pelanggan pemilik undangan</label>
                    <select id="user_id" name="user_id" required class="w-full bg-white/5 border border-white/40 rounded-xl px-4 py-3 text-white text-sm focus:border-[#D4AF37]">
                        <option value="" class="bg-[#080508]">Pilih pelanggan</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" class="bg-[#080508]" @selected(old('user_id') == $user->id)>{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                    @if($users->isEmpty())
                        <p class="mt-2 text-sm text-white/80">Belum ada pelanggan yang dapat dipilih. <a class="underline" href="{{ route('admin.customers.create') }}">Tambah pelanggan</a> atau hubungi super admin.</p>
                    @endif
                </div>
                @include('admin.invitations.order-fields')

                <div class="md:col-span-2">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" class="sr-only" @checked(old('is_active', true))>
                        <span class="w-5 h-5 rounded border border-[#D4AF37]/30 bg-white/5 flex items-center justify-center mr-3">
                            <svg class="w-3 h-3 text-[#D4AF37] hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </span>
                        <span class="text-white/70 text-sm">Aktifkan pesanan (tidak langsung terbit)</span>
                    </label>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-6 py-2.5 rounded-xl font-poppins font-semibold text-sm tracking-wider transition-all duration-300 hover:opacity-90" style="background: linear-gradient(135deg, #D4AF37, #A8881A); color: #000;">
                    Simpan & Lanjutkan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Custom checkbox script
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
