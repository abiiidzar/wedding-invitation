<section id="home" class="relative min-h-svh flex items-center justify-center overflow-hidden">
    <!-- Background Image -->
    <div class="absolute inset-0">
        <img src="{{ $invitation->couple->cover_image ? asset('storage/' . $invitation->couple->cover_image) : 'https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=1920&h=1080&fit=crop&auto=format' }}" alt="Wedding backdrop" class="w-full h-full object-cover scale-105" style="animation: float-gentle 20s ease-in-out infinite;">
        <div class="absolute inset-0" style="background: linear-gradient(180deg, rgba(0,0,0,0.75) 0%, rgba(8,4,0,0.6) 40%, rgba(0,0,0,1) 100%);"></div>
    </div>

    <!-- Rumah Gadang SVG (Inline) -->
    <svg viewBox="0 0 800 260" class="absolute bottom-0 w-full text-[#D4AF37]/8 max-h-40" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMax meet">
        <g fill="currentColor">
            <rect x="80" y="170" width="640" height="90" rx="2" />
            <path d="M80,170 Q200,100 400,75 Q600,100 720,170 Z" />
            <!-- ... (sisanya path Rumah Gadang) ... -->
        </g>
    </svg>

    <!-- Content -->
    <div class="relative z-10 text-center px-6 w-full max-w-md mx-auto" style="animation: fadeUp 1.2s ease forwards;">
        <p class="text-white/40 text-[9px] tracking-[5px] uppercase font-poppins mb-5">Assalamu'alaikum Warahmatullahi Wabarakatuh</p>

        <p class="text-white/50 text-[10px] tracking-[5px] uppercase font-poppins mb-1">The Wedding Of</p>
        <h1 class="font-great-vibes text-6xl md:text-8xl leading-none mb-1 gold-text">
            {{ $invitation->couple->groom_nickname }}
        </h1>
        <p class="text-[#D4AF37]/60 text-xl font-poppins mb-1">&</p>
        <h1 class="font-great-vibes text-6xl md:text-8xl leading-none mb-6 gold-text">
            {{ $invitation->couple->bride_nickname }}
        </h1>

        <!-- Guest Card -->
        <div class="glass-card rounded-2xl p-5 mb-7 text-left">
            <p class="text-white/35 text-[9px] tracking-[4px] uppercase font-poppins mb-1">Kepada Yth.</p>
            <p class="text-[#D4AF37] font-playfair text-lg leading-snug mb-3" x-text="guestName"></p>
            <p class="text-white/45 text-xs font-poppins leading-relaxed">
                Dengan memohon rahmat dan ridha Allah SWT, kami mengundang Bapak/Ibu/Saudara/i untuk hadir memberikan doa restu.
            </p>
        </div>

        <!-- Open Button -->
        <button @click="openInvitation()" class="group relative px-10 py-3.5 rounded-full font-poppins text-xs tracking-[4px] uppercase font-semibold overflow-hidden transition-all duration-500" style="background: linear-gradient(135deg, #D4AF37 0%, #F0D060 50%, #A8881A 100%); box-shadow: 0 0 40px rgba(212,175,55,0.35);">
            <span class="relative z-10 text-black">Buka Undangan</span>
        </button>
    </div>
</section>
