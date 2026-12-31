<footer class="relative py-16 px-6 section-maroon overflow-hidden text-center">
    <svg class="gadang" aria-hidden="true" viewBox="0 0 360 94" fill="currentColor">
        <path d="M2 4Q54 56 98 12Q130 57 180 1Q230 57 262 12Q306 56 358 4L326 50H34Z"/>
        <path fill-rule="evenodd" d="M40 53H320L314 86H46ZM58 59V77H76V59ZM96 59V77H114V59ZM134 59V77H152V59ZM170 59V86H190V59ZM208 59V77H226V59ZM246 59V77H264V59ZM284 59V77H302V59Z"/>
        <path d="M43 89H317V93H43Z"/>
    </svg>

    <div class="relative z-10">
        <svg width="48" height="48" viewBox="0 0 100 100" class="text-[#D4AF37] mx-auto mb-4"><g transform="translate(50,50)"><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(0)"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(45)"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(90)"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(135)"></rect><circle r="13" fill="currentColor"></circle></g></svg>
        <p class="text-[#D4AF37]/60 text-[9px] tracking-[6px] uppercase font-poppins mb-2">Terima Kasih</p>
        <h2 class="font-great-vibes gold-text mb-2">{{ $groomNickname }} & {{ $brideNickname }}</h2>
        @if($mainEvent)
            <p class="text-white/40 text-xs font-poppins mb-6">{{ $mainEvent->date->format('d F Y') }} · {{ $mainEvent->location }}</p>
        @endif
        <div class="flex items-center gap-3 my-5 w-full max-w-xs mx-auto">
            <div class="flex-1 h-px" style="background: linear-gradient(to right, transparent, #D4AF37);"></div>
            <svg width="20" height="20" viewBox="0 0 100 100" class="text-[#D4AF37] shrink-0"><g transform="translate(50,50)"><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(45)"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(90)"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(135)"></rect><circle r="13" fill="currentColor"></circle></g></svg>
            <div class="flex-1 h-px" style="background: linear-gradient(to left, transparent, #D4AF37);"></div>
        </div>
        <p class="text-white/30 text-xs font-poppins mt-4 mb-6">Mohon doa restu agar kami menjadi keluarga yang sakinah, mawaddah, warahmah.</p>
        <button type="button" @click="scrollToSection('home')" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full border border-[#D4AF37]/30 text-[#D4AF37]/60 text-xs font-poppins tracking-wider hover:bg-[#D4AF37]/10 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
            Kembali ke Atas
        </button>
        <button type="button" class="motion-toggle block mx-auto text-sm underline" @click="effectsPaused = !effectsPaused"
                x-text="effectsPaused ? 'Lanjutkan animasi' : 'Jeda animasi'"></button>
    </div>
</footer>
