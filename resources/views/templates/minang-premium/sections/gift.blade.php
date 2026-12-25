<section id="gift" class="relative py-20 px-6 bg-[#0a0800]">
    <div class="max-w-2xl mx-auto text-center">
        <p class="text-[#D4AF37] text-xs tracking-[5px] uppercase mb-2">Hadiah</p>
        <h2 class="text-3xl md:text-4xl text-white mb-12" style="font-family: 'Cormorant Garamond', serif;">Kirim Hadiah</h2>

        <div class="space-y-4">
            @foreach($invitation->gifts as $gift)
            <div class="glass-card rounded-xl p-6 border border-[#D4AF37]/10 text-left flex items-center justify-between" x-data="{ copied: false }">
                <div>
                    <p class="text-[#D4AF37] text-sm font-bold mb-1">{{ $gift->bank_name }}</p>
                    <p class="text-white text-xl tracking-widest mb-1">{{ $gift->account_number }}</p>
                    <p class="text-white/40 text-xs">a/n {{ $gift->account_holder }}</p>
                </div>
                <button @click="navigator.clipboard.writeText('{{ $gift->account_number }}'); copied = true; setTimeout(() => copied = false, 2000);" class="px-4 py-2 bg-[#D4AF37]/10 text-[#D4AF37] text-xs rounded-lg border border-[#D4AF37]/20 hover:bg-[#D4AF37]/20 transition-colors" x-text="copied ? 'Tersalin' : 'Salin'"></button>
            </div>
            @endforeach
        </div>
    </div>
</section>
