@php
    $coverImage = $invitation?->couple?->cover_image
        ? asset('storage/' . $invitation->couple->cover_image)
        : 'https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=1920&h=1080&fit=crop&auto=format';
    $groomNickname = $invitation?->couple?->groom_nickname ?? 'Mempelai Pria';
    $brideNickname = $invitation?->couple?->bride_nickname ?? 'Mempelai Wanita';
@endphp

<section id="home" class="relative min-h-svh flex items-center justify-center overflow-hidden">
    <!-- Cinematic Background -->
    <div class="absolute inset-0">
        <img src="{{ $coverImage }}" alt="Wedding backdrop" class="w-full h-full object-cover scale-105" style="animation: float-gentle 20s ease-in-out infinite;">
        <div class="absolute inset-0" style="background: linear-gradient(180deg, rgba(0,0,0,0.75) 0%, rgba(8,4,0,0.6) 40%, rgba(0,0,0,1) 100%);"></div>
    </div>

    <!-- Songket Pattern Overlay -->
    <div class="absolute inset-0 opacity-[0.04]" style="background-image: url(&quot;data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23D4AF37'%3E%3Cpath d='M30 0l3 9h9l-7.5 5.5L37 24l-7-5-7 5 2.5-9.5L18 9h9z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E&quot;);"></div>

    <!-- Rumah Gadang Silhouette -->
    <svg viewBox="0 0 800 260" class="absolute bottom-0 w-full text-black/40 max-h-40" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMax meet">
        <g fill="currentColor">
            <rect x="80" y="170" width="640" height="90" rx="2" />
            <path d="M80,170 Q200,100 400,75 Q600,100 720,170 Z" />
            <path d="M130,140 Q280,80 400,60 Q520,80 670,140 Z" opacity="0.85" />
            <path d="M80,170 L55,95 Q68,45 100,130 Z" />
            <path d="M200,110 L178,42 Q200,8 218,102 Z" />
            <path d="M370,68 L400,-15 L430,68 Z" />
            <path d="M582,102 Q600,8 622,42 L600,110 Z" />
            <path d="M700,130 Q732,45 745,95 L720,170 Z" />
            <rect x="140" y="170" width="9" height="90" rx="1" opacity="0.6" />
            <rect x="220" y="170" width="9" height="90" rx="1" opacity="0.6" />
            <rect x="300" y="170" width="9" height="90" rx="1" opacity="0.6" />
            <rect x="500" y="170" width="9" height="90" rx="1" opacity="0.6" />
            <rect x="580" y="170" width="9" height="90" rx="1" opacity="0.6" />
            <rect x="660" y="170" width="9" height="90" rx="1" opacity="0.6" />
            <path d="M360,260 L360,205 Q400,185 440,205 L440,260 Z" opacity="0.45" />
            <rect x="155" y="192" width="48" height="36" rx="3" opacity="0.38" />
            <rect x="597" y="192" width="48" height="36" rx="3" opacity="0.38" />
        </g>
    </svg>

    <!-- Content -->
    <div class="relative z-10 text-center px-6 w-full max-w-md mx-auto" style="animation: fadeUp 1.2s ease forwards;">
        <p class="text-[#D4AF37]/70 text-xl mb-1 font-poppins" style="font-family: 'Scheherazade New', serif;">بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيم</p>
        <p class="text-white/40 text-[9px] tracking-[5px] uppercase font-poppins mb-5">Assalamu'alaikum Warahmatullahi Wabarakatuh</p>

        <p class="text-white/50 text-[10px] tracking-[5px] uppercase font-poppins mb-1">The Wedding Of</p>
        <h1 class="font-great-vibes text-6xl md:text-8xl leading-none mb-1 gold-text">{{ $groomNickname }}</h1>
        <p class="text-[#D4AF37]/60 text-xl font-poppins mb-1">&</p>
        <h1 class="font-great-vibes text-6xl md:text-8xl leading-none mb-6 gold-text">{{ $brideNickname }}</h1>

        <div class="flex items-center gap-3 my-5 w-full">
            <div class="flex-1 h-px" style="background: linear-gradient(to right, transparent, #D4AF37);"></div>
            <svg width="20" height="20" viewBox="0 0 100 100" class="text-[#D4AF37] shrink-0"><g transform="translate(50,50)"><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(0)"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(45)"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(90)"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(135)"></rect><circle r="13" fill="currentColor"></circle></g></svg>
            <div class="flex-1 h-px" style="background: linear-gradient(to left, transparent, #D4AF37);"></div>
        </div>

        <!-- Guest Card -->
        <div class="glass-card rounded-2xl p-5 mb-7 text-left">
            <p class="text-white/35 text-[9px] tracking-[4px] uppercase font-poppins mb-1">Kepada Yth.</p>
            <p class="text-[#D4AF37] font-playfair text-lg leading-snug mb-3" x-text="guestName"></p>
            <p class="text-white/45 text-xs font-poppins leading-relaxed">Dengan memohon rahmat dan ridha Allah SWT, kami mengundang Bapak/Ibu/Saudara/i untuk hadir memberikan doa restu.</p>
        </div>

        <!-- Open Button -->
        <button @click="openInvitation()" class="group relative px-10 py-3.5 rounded-full font-poppins text-xs tracking-[4px] uppercase font-semibold overflow-hidden transition-all duration-500"
            style="background: linear-gradient(135deg, #D4AF37 0%, #F0D060 50%, #A8881A 100%); box-shadow: 0 0 40px rgba(212,175,55,0.35);">
            <span class="relative z-10 text-black">Buka Undangan</span>
            <div class="absolute inset-0 bg-white/25 -translate-x-full group-hover:translate-x-0 transition-transform duration-500 skew-x-12"></div>
        </button>

        <div class="mt-10 flex flex-col items-center gap-1.5">
            <div class="w-[1px] h-6 bg-gradient-to-b from-[#D4AF37]/60 to-transparent" style="animation: scroll-dot 1.8s ease-in-out infinite;"></div>
            <p class="text-white/20 text-[8px] tracking-[4px] uppercase font-poppins">Scroll</p>
        </div>
    </div>
</section>
