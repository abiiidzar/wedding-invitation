<footer class="relative py-16 px-6 section-maroon overflow-hidden text-center">
    <svg viewBox="0 0 800 260" class="absolute bottom-0 w-full text-[#D4AF37]/8 max-h-24" xmlns="http://www.w3.org/2000/svg"><g fill="currentColor"><rect x="80" y="170" width="640" height="90" rx="2"></rect><path d="M80,170 Q200,100 400,75 Q600,100 720,170 Z"></path></g></svg>

    @php $particles = range(0, 17); @endphp
    <div class="absolute inset-0 pointer-events-none overflow-hidden">
        @foreach($particles as $i)
        <div class="absolute rounded-full" style="width: {{ 2 + ($i % 3) }}px; height: {{ 2 + ($i % 3) }}px; left: {{ ($i * 5.7 + 3) % 100 }}%; bottom: 0; background: radial-gradient(circle, #F0D060, #D4AF37); animation: particle-float {{ 4 + ($i * 0.5) % 4 }}s {{ ($i * 0.4) % 4 }}s infinite ease-in-out;"></div>
        @endforeach
    </div>

    <div class="relative z-10">
        <svg width="48" height="48" viewBox="0 0 100 100" class="text-[#D4AF37] mx-auto mb-4"><g transform="translate(50,50)"><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(0)"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(45)"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(90)"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(135)"></rect><circle r="13" fill="currentColor"></circle></g></svg>
        <p class="text-[#D4AF37]/60 text-[9px] tracking-[6px] uppercase font-poppins mb-2">Terima Kasih</p>
        <h2 class="font-great-vibes text-5xl md:text-7xl gold-text mb-2">{{ $invitation->couple?->groom_nickname ?? 'Mempelai Pria' }} & {{ $invitation->couple?->bride_nickname ?? 'Mempelai Wanita' }}</h2>
        @if($mainEvent)
            <p class="text-white/40 text-xs font-poppins mb-6">{{ $mainEvent->date->format('d F Y') }} · {{ $mainEvent->location }}</p>
        @endif
        <div class="flex items-center gap-3 my-5 w-full max-w-xs mx-auto">
            <div class="flex-1 h-px" style="background: linear-gradient(to right, transparent, #D4AF37);"></div>
            <svg width="20" height="20" viewBox="0 0 100 100" class="text-[#D4AF37] shrink-0"><g transform="translate(50,50)"><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(45)"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(90)"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(135)"></rect><circle r="13" fill="currentColor"></circle></g></svg>
            <div class="flex-1 h-px" style="background: linear-gradient(to left, transparent, #D4AF37);"></div>
        </div>
        <p class="text-white/30 text-xs font-poppins mt-4 mb-6">Mohon doa restu agar kami menjadi keluarga yang sakinah, mawaddah, warahmah.</p>
        <button @click="scrollTop()" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full border border-[#D4AF37]/30 text-[#D4AF37]/60 text-xs font-poppins tracking-wider hover:bg-[#D4AF37]/10 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
            Kembali ke Atas
        </button>
    </div>
</footer>
