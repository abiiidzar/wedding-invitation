<section id="hero" tabindex="-1" aria-label="Ringkasan undangan" class="relative min-h-screen flex items-center justify-center py-20 bg-flow-1">
    <div class="songket-curtain" aria-hidden="true" @animationcancel="$el.parentElement.classList.remove('opening')">
        <div></div>
        <div></div>
    </div>
    <div class="absolute inset-0 songket-backdrop">
        @if($coverImage)
            <img src="{{ $coverImage }}" alt="" class="w-full h-full object-cover">
        @endif
        <div class="absolute inset-0 hero-shade"></div>
    </div>

    <div class="hero-details relative z-10 text-center px-6 w-full max-w-xl mx-auto">
        @if($couple)
            <h2 class="font-great-vibes gold-text mb-6">{{ $groomNickname }} &amp; {{ $brideNickname }}</h2>
        @endif
        <div class="glass-card rounded-2xl px-6 py-4 mb-8 mx-auto max-w-sm">
            <p class="text-sm mb-1 leading-relaxed italic font-playfair gold-text">
                @if(filled($couple?->quote))
                    {{ $couple->quote }}
                @else
                    "Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan untukmu pasangan hidup dari jenismu sendiri."
                @endif
            </p>
            @if(blank($couple?->quote))
                <p class="text-white/30 text-[9px] tracking-[3px] font-poppins">QS. Ar-Rum: 21</p>
            @endif
        </div>

        @if($sections['heroCountdown'])
        <p class="text-white/40 text-[9px] tracking-[5px] uppercase font-poppins mb-3">Menuju Hari Bahagia</p>

        <!-- Countdown -->
        <div class="hero-countdown flex justify-center gap-3 md:gap-5 mb-6">
            <x-front.countdown-box value="days" label="Hari" />
            <div class="text-[#D4AF37] text-2xl self-center mb-4 font-playfair">:</div>
            <x-front.countdown-box value="hours" label="Jam" />
            <div class="text-[#D4AF37] text-2xl self-center mb-4 font-playfair">:</div>
            <x-front.countdown-box value="minutes" label="Menit" />
            <div class="text-[#D4AF37] text-2xl self-center mb-4 font-playfair">:</div>
            <x-front.countdown-box value="seconds" label="Detik" />
        </div>

        @endif
        @if($mainEvent)
        <div class="flex justify-center mb-3">
            <svg viewBox="0 0 400 40" class="w-full max-w-xs" xmlns="http://www.w3.org/2000/svg">
                <line x1="0" y1="20" x2="155" y2="20" stroke="#D4AF37" stroke-width="0.8" stroke-opacity="0.5"></line>
                <g transform="translate(200,20)" fill="#D4AF37">
                    <ellipse cx="0" cy="-8" rx="2.5" ry="5" transform="rotate(0)"></ellipse>
                    <ellipse cx="0" cy="-8" rx="2.5" ry="5" transform="rotate(60)"></ellipse>
                    <ellipse cx="0" cy="-8" rx="2.5" ry="5" transform="rotate(120)"></ellipse>
                    <ellipse cx="0" cy="-8" rx="2.5" ry="5" transform="rotate(180)"></ellipse>
                    <ellipse cx="0" cy="-8" rx="2.5" ry="5" transform="rotate(240)"></ellipse>
                    <ellipse cx="0" cy="-8" rx="2.5" ry="5" transform="rotate(300)"></ellipse>
                    <circle r="3.5"></circle>
                </g>
                <line x1="245" y1="20" x2="400" y2="20" stroke="#D4AF37" stroke-width="0.8" stroke-opacity="0.5"></line>
            </svg>
        </div>

        <p class="font-playfair text-xl text-[#D4AF37] mb-0.5">{{ $mainEvent->date->format('l, d F Y') }}</p>
        <p class="text-white/40 text-xs font-poppins tracking-wider">{{ $mainEvent->location }}</p>
        @endif
    </div>
</section>
