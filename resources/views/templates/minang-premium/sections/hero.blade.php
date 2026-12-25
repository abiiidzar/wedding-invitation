<section id="hero" class="relative min-h-screen flex items-center justify-center py-20 bg-flow-1" x-data="countdown(targetDate)">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=1920&h=1080&fit=crop&auto=format" alt="Hero" class="w-full h-full object-cover">
        <div class="absolute inset-0" style="background: linear-gradient(180deg, rgba(0,0,0,0.6) 0%, rgba(8,4,0,0.75) 60%, rgba(0,0,0,0.9) 100%);"></div>
    </div>

    <div class="relative z-10 text-center px-6 w-full max-w-xl mx-auto">
        <div class="glass-card rounded-2xl px-6 py-4 mb-8 mx-auto max-w-sm">
            <p class="text-sm mb-1 leading-relaxed italic font-playfair" style="color: var(--color-primary); opacity: 0.8;">
                "Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan untukmu pasangan hidup dari jenismu sendiri."
            </p>
            <p class="text-white/30 text-[9px] tracking-[3px] font-poppins">QS. Ar-Rum: 21</p>
        </div>

        <p class="text-white/40 text-[9px] tracking-[5px] uppercase font-poppins mb-3">Menuju Hari Bahagia</p>

        <!-- Countdown -->
        <div class="flex justify-center gap-3 md:gap-5 mb-6">
            <x-front.countdown-box value="days" label="Hari" />
            <div class="text-[#D4AF37] text-2xl self-center mb-4 font-playfair">:</div>
            <x-front.countdown-box value="hours" label="Jam" />
            <div class="text-[#D4AF37] text-2xl self-center mb-4 font-playfair">:</div>
            <x-front.countdown-box value="minutes" label="Menit" />
            <div class="text-[#D4AF37] text-2xl self-center mb-4 font-playfair">:</div>
            <x-front.countdown-box value="seconds" label="Detik" />
        </div>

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

        <p class="font-playfair text-xl text-[#D4AF37] mb-0.5">{{ $invitation->events->first()->date->format('l, d F Y') }}</p>
        <p class="text-white/40 text-xs font-poppins tracking-wider">Padang, Sumatera Barat</p>
    </div>
</section>

<script>
    function countdown(targetDate) {
        return {
            days: 0, hours: 0, minutes: 0, seconds: 0,
            init() {
                const tick = () => {
                    const diff = targetDate - Date.now();
                    if (diff <= 0) { this.days = 0; this.hours = 0; this.minutes = 0; this.seconds = 0; return; }
                    this.days = Math.floor(diff / 86400000);
                    this.hours = Math.floor((diff % 86400000) / 3600000);
                    this.minutes = Math.floor((diff % 3600000) / 60000);
                    this.seconds = Math.floor((diff % 60000) / 1000);
                };
                tick();
                setInterval(tick, 1000);
            }
        }
    }
</script>
