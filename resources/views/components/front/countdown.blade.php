<section class="relative py-24 overflow-hidden section-dark" x-data="countdown(targetDate)">
    <svg viewBox="0 0 800 260" class="absolute bottom-0 w-full text-[#D4AF37]/5" xmlns="http://www.w3.org/2000/svg"><g fill="currentColor"><rect x="80" y="170" width="640" height="90" rx="2"></rect><path d="M80,170 Q200,100 400,75 Q600,100 720,170 Z"></path></g></svg>

    @php $particles = range(0, 17); @endphp
    <div class="absolute inset-0 pointer-events-none overflow-hidden">
        @foreach($particles as $i)
        <div class="absolute rounded-full" style="width: {{ 2 + ($i % 3) }}px; height: {{ 2 + ($i % 3) }}px; left: {{ ($i * 5.7 + 3) % 100 }}%; bottom: 0; background: radial-gradient(circle, #F0D060, #D4AF37); animation: particle-float {{ 4 + ($i * 0.5) % 4 }}s {{ ($i * 0.4) % 4 }}s infinite ease-in-out;"></div>
        @endforeach
    </div>

    <div class="relative z-10 text-center px-6">
        <div class="flex justify-center mb-4">
            <svg width="48" height="48" viewBox="0 0 100 100" class="text-[#D4AF37]"><g transform="translate(50,50)"><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(0)"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(45)"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(90)"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(135)"></rect><circle r="13" fill="currentColor"></circle></g></svg>
        </div>
        <p class="text-[#D4AF37]/60 text-[10px] tracking-[8px] uppercase font-poppins mb-2">Menghitung Hari</p>
        <h2 class="font-great-vibes text-5xl md:text-7xl gold-shimmer mb-6">{{ $invitation->couple->groom_nickname }} & {{ $invitation->couple->bride_nickname }}</h2>

        <div class="flex justify-center gap-4 md:gap-8">
            <div class="text-center">
                <p class="font-playfair text-4xl md:text-6xl font-bold" style="color: var(--color-primary);" x-text="String(days).padStart(2, '0')"></p>
                <p class="text-white/30 text-[9px] tracking-[3px] uppercase font-poppins mt-1">Hari</p>
            </div>
            <div class="text-center">
                <p class="font-playfair text-4xl md:text-6xl font-bold" style="color: var(--color-primary);" x-text="String(hours).padStart(2, '0')"></p>
                <p class="text-white/30 text-[9px] tracking-[3px] uppercase font-poppins mt-1">Jam</p>
            </div>
            <div class="text-center">
                <p class="font-playfair text-4xl md:text-6xl font-bold" style="color: var(--color-primary);" x-text="String(minutes).padStart(2, '0')"></p>
                <p class="text-white/30 text-[9px] tracking-[3px] uppercase font-poppins mt-1">Menit</p>
            </div>
            <div class="text-center">
                <p class="font-playfair text-4xl md:text-6xl font-bold" style="color: var(--color-primary);" x-text="String(seconds).padStart(2, '0')"></p>
                <p class="text-white/30 text-[9px] tracking-[3px] uppercase font-poppins mt-1">Detik</p>
            </div>
        </div>
        <p class="text-white/40 text-sm font-playfair italic mt-6">"Semoga Allah meridhai setiap langkah kita bersama."</p>
    </div>
</section>
