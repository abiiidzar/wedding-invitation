<section id="couple" class="relative py-20 px-6 section-maroon overflow-hidden">
    <div class="relative z-10 max-w-4xl mx-auto">
        <div class="text-center mb-12">
            <p class="text-[#D4AF37]/60 text-[10px] tracking-[6px] uppercase font-poppins mb-2">Mempelai</p>
            <h2 class="font-playfair text-3xl md:text-4xl text-white mb-1">Pengantin Kami</h2>
            <div class="flex items-center gap-3 my-5 w-full max-w-xs mx-auto">
                <div class="flex-1 h-px" style="background: linear-gradient(to right, transparent, #D4AF37);"></div>
                <svg width="20" height="20" viewBox="0 0 100 100" class="text-[#D4AF37] shrink-0"><g transform="translate(50,50)"><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(45)"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(90)"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(135)"></rect><circle r="13" fill="currentColor"></circle></g></svg>
                <div class="flex-1 h-px" style="background: linear-gradient(to left, transparent, #D4AF37);"></div>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-8">
            <!-- Groom -->
            <div class="glass-card rounded-3xl p-8 text-center hover:scale-[1.02] transition-transform duration-500" style="animation: glow-pulse 3s ease-in-out infinite;">
                @if(filled($couple->groom_photo))
                <div data-photo-frame class="relative mx-auto w-36 h-36 mb-6">
                    <div class="absolute inset-0 rounded-full border-2 border-[#D4AF37]/40 animate-ping" style="animation-duration: 3s;"></div>
                    <img src="{{ $couple->groom_photo_url }}" alt="{{ $couple->groom_name }}" loading="lazy" decoding="async" class="w-full h-full rounded-full object-cover">
                </div>
                @endif
                <p class="text-[#D4AF37]/60 text-[9px] tracking-[4px] uppercase font-poppins mb-1">Mempelai Pria</p>
                <h3 class="font-great-vibes text-4xl gold-text mb-1">{{ $invitation->couple->groom_name }}</h3>
                @if(filled($couple->groom_parents))
                    <p class="text-white/40 text-xs font-poppins mb-4">Putra dari</p>
                    <p class="text-white/70 text-sm font-poppins">{{ $couple->groom_parents }}</p>
                @endif
            </div>

            <!-- Bride -->
            <div class="glass-card rounded-3xl p-8 text-center hover:scale-[1.02] transition-transform duration-500" style="animation: glow-pulse 3s ease-in-out 1.5s infinite;">
                @if(filled($couple->bride_photo))
                <div data-photo-frame class="relative mx-auto w-36 h-36 mb-6">
                    <div class="absolute inset-0 rounded-full border-2 border-[#D4AF37]/40 animate-ping" style="animation-duration: 3s; animation-delay: 1s;"></div>
                    <img src="{{ $couple->bride_photo_url }}" alt="{{ $couple->bride_name }}" loading="lazy" decoding="async" class="w-full h-full rounded-full object-cover">
                </div>
                @endif
                <p class="text-[#D4AF37]/60 text-[9px] tracking-[4px] uppercase font-poppins mb-1">Mempelai Wanita</p>
                <h3 class="font-great-vibes text-4xl gold-text mb-1">{{ $invitation->couple->bride_name }}</h3>
                @if(filled($couple->bride_parents))
                    <p class="text-white/40 text-xs font-poppins mb-4">Putri dari</p>
                    <p class="text-white/70 text-sm font-poppins">{{ $couple->bride_parents }}</p>
                @endif
            </div>
        </div>
    </div>
</section>
