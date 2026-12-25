@extends('layouts.admin')
@section('title', 'Buat Tema Baru')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="font-playfair text-2xl text-white">Buat Tema Baru</h2>
            <p class="text-white/40 text-sm mt-1">Atur kombinasi warna dan font untuk undangan.</p>
        </div>
        <a href="{{ route('admin.themes.index') }}" class="text-sm text-white/50 hover:text-white">Kembali</a>
    </div>

    <div class="glass-card rounded-2xl p-6 md:p-8">
        @if ($errors->any())
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 text-sm rounded-xl p-4 mb-6">
                {{ implode(' ', $errors->all()) }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.themes.store') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="md:col-span-2">
                    <label for="name" class="block text-white/50 text-xs tracking-[2px] uppercase mb-2">Nama Tema</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50 transition-colors" placeholder="Contoh: Minangkabau Emas">
                </div>

                <!-- Color Pickers -->
                <div>
                    <label for="primary_color" class="block text-white/50 text-xs tracking-[2px] uppercase mb-2">Warna Utama (Primary)</label>
                    <div class="flex items-center gap-3 bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5">
                        <input type="color" id="primary_color" name="primary_color" value="{{ old('primary_color', '#D4AF37') }}" class="w-8 h-8 rounded cursor-pointer bg-transparent border-none">
                        <input type="text" id="primary_text" value="{{ old('primary_color', '#D4AF37') }}" class="bg-transparent text-white text-sm focus:outline-none w-full" oninput="document.getElementById('primary_color').value = this.value">
                    </div>
                </div>

                <div>
                    <label for="secondary_color" class="block text-white/50 text-xs tracking-[2px] uppercase mb-2">Warna Sekunder (Secondary)</label>
                    <div class="flex items-center gap-3 bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5">
                        <input type="color" id="secondary_color" name="secondary_color" value="{{ old('secondary_color', '#800000') }}" class="w-8 h-8 rounded cursor-pointer bg-transparent border-none">
                        <input type="text" id="secondary_text" value="{{ old('secondary_color', '#800000') }}" class="bg-transparent text-white text-sm focus:outline-none w-full" oninput="document.getElementById('secondary_color').value = this.value">
                    </div>
                </div>

                <div>
                    <label for="accent_color" class="block text-white/50 text-xs tracking-[2px] uppercase mb-2">Warna Aksen (Accent)</label>
                    <div class="flex items-center gap-3 bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5">
                        <input type="color" id="accent_color" name="accent_color" value="{{ old('accent_color', '#F5E6CC') }}" class="w-8 h-8 rounded cursor-pointer bg-transparent border-none">
                        <input type="text" id="accent_text" value="{{ old('accent_color', '#F5E6CC') }}" class="bg-transparent text-white text-sm focus:outline-none w-full" oninput="document.getElementById('accent_color').value = this.value">
                    </div>
                </div>

                <div>
                    <label for="font_family" class="block text-white/50 text-xs tracking-[2px] uppercase mb-2">Font Family</label>
                    <input type="text" id="font_family" name="font_family" value="{{ old('font_family', 'Playfair Display, serif') }}" required class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50 transition-colors">
                </div>

                <!-- Checkboxes -->
                <div class="md:col-span-2 flex items-center gap-8 pt-2">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="is_premium" value="1" class="sr-only" @checked(old('is_premium', false))>
                        <span class="w-5 h-5 rounded border border-[#D4AF37]/30 bg-white/5 flex items-center justify-center mr-3">
                            <svg class="w-3 h-3 text-[#D4AF37] hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </span>
                        <span class="text-white/70 text-sm">Tema Premium (Berbayar)</span>
                    </label>

                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" class="sr-only" @checked(old('is_active', true))>
                        <span class="w-5 h-5 rounded border border-[#D4AF37]/30 bg-white/5 flex items-center justify-center mr-3">
                            <svg class="w-3 h-3 text-[#D4AF37] hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </span>
                        <span class="text-white/70 text-sm">Aktifkan Tema</span>
                    </label>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-6 py-2.5 rounded-xl font-poppins font-semibold text-sm tracking-wider transition-all duration-300 hover:opacity-90" style="background: linear-gradient(135deg, #D4AF37, #A8881A); color: #000;">
                    Simpan Tema
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Sinkronisasi Color Picker dan Input Text
    ['primary', 'secondary', 'accent'].forEach(color => {
        const colorInput = document.getElementById(`${color}_color`);
        const textInput = document.getElementById(`${color}_text`);

        colorInput.addEventListener('input', () => {
            textInput.value = colorInput.value;
        });
    });

    // Custom Checkbox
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
