<!-- Dari maroon gelap kembali ke hitam -->
<section id="couple" class="relative py-20 px-6 bg-flow-2 overflow-hidden">        <div class="max-w-5xl mx-auto text-center">
        <p class="text-[#D4AF37] text-xs tracking-[5px] uppercase mb-2">Mempelai</p>
        <h2 class="text-3xl md:text-4xl text-white mb-12" style="font-family: 'Cormorant Garamond', serif;">Pengantin Kami</h2>

        <div class="grid md:grid-cols-2 gap-12 items-center">
            <!-- Groom -->
            <div class="glass-card rounded-2xl p-8 border border-[#D4AF37]/10">
                <div class="relative mx-auto w-40 h-40 mb-6">
                    <div class="absolute inset-0 rounded-full border border-[#D4AF37]/30 animate-pulse"></div>
                    <img src="{{ $invitation->couple->groom_photo_url }}" alt="Mempelai Pria" class="w-full h-full rounded-full object-cover border-2 border-[#D4AF37]/20">
                </div>
                <h3 class="text-3xl text-[#D4AF37] mb-2" style="font-family: 'Cormorant Garamond', serif;">{{ $invitation->couple->groom_name }}</h3>
                <p class="text-white/40 text-xs uppercase tracking-wider mb-3">Putra dari</p>
                <p class="text-white/70 text-sm">{{ $invitation->couple->groom_parents }}</p>
            </div>

            <!-- Bride -->
            <div class="glass-card rounded-2xl p-8 border border-[#D4AF37]/10">
                <div class="relative mx-auto w-40 h-40 mb-6">
                    <div class="absolute inset-0 rounded-full border border-[#D4AF37]/30 animate-pulse"></div>
                    <img src="{{ $invitation->couple->bride_photo_url }}" alt="Mempelai Wanita" class="w-full h-full rounded-full object-cover border-2 border-[#D4AF37]/20">
                </div>
                <h3 class="text-3xl text-[#D4AF37] mb-2" style="font-family: 'Cormorant Garamond', serif;">{{ $invitation->couple->bride_name }}</h3>
                <p class="text-white/40 text-xs uppercase tracking-wider mb-3">Putri dari</p>
                <p class="text-white/70 text-sm">{{ $invitation->couple->bride_parents }}</p>
            </div>
        </div>
    </div>
</section>
