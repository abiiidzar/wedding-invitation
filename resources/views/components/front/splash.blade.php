@props(['invitation'])

<div class="fixed inset-0 z-[200] flex flex-col items-center justify-center transition-opacity duration-700" style="background: radial-gradient(ellipse at center, #1a0d00 0%, #080508 60%, #000 100%);">

    <!-- Particles Emas -->
    @php $particles = range(0, 17); @endphp
    <div class="absolute inset-0 pointer-events-none overflow-hidden">
        @foreach($particles as $i)
            <div class="absolute rounded-full" style="width: {{ 2 + ($i % 3) }}px; height: {{ 2 + ($i % 3) }}px; left: {{ ($i * 5.7 + 3) % 100 }}%; bottom: 0; background: radial-gradient(circle, #F0D060, #D4AF37); animation: particle-float {{ 4 + ($i * 0.5) % 4 }}s {{ ($i * 0.4) % 4 }}s infinite ease-in-out;"></div>
        @endforeach
    </div>

    <!-- Pola Geometris -->
    <div class="absolute inset-0 opacity-5" style="background-image: url(&quot;data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23D4AF37' fill-opacity='1'%3E%3Cpath d='M40 0l5 15h15l-12 9 5 15-13-9-13 9 5-15-12-9h15z'/%3E%3C/g%3E%3C/svg%3E&quot;); background-size: 80px 80px;"></div>

    <!-- Animasi Cincin & Bintang -->
    <div class="relative mb-8">
        <div class="w-24 h-24 rounded-full border border-[#D4AF37]/30 flex items-center justify-center" style="animation: pulse-ring 2s ease-out infinite;"></div>
        <div class="absolute w-24 h-24 rounded-full border border-[#D4AF37]/20" style="animation: pulse-ring 2s ease-out 0.5s infinite;"></div>
        <div class="absolute inset-0 flex items-center justify-center">
            <svg width="64" height="64" viewBox="0 0 100 100" class="text-[#D4AF37]" style="animation: spin-slow 12s linear infinite;">
                <g transform="translate(50,50)">
                    <rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(0)"></rect>
                    <rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(45)"></rect>
                    <rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(90)"></rect>
                    <rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(135)"></rect>
                    <circle r="13" fill="currentColor"></circle>
                </g>
            </svg>
        </div>
    </div>

    <div class="text-center relative z-10" style="animation: fadeUp 1s ease forwards;">
        <p class="text-[#D4AF37]/70 text-[10px] tracking-[6px] uppercase font-poppins mb-3">The Wedding Of</p>

        <!-- Nama Pengantin Dinamis -->
        <h1 class="font-great-vibes text-5xl md:text-7xl gold-shimmer leading-none mb-2">
            {{ $invitation->couple?->groom_nickname ?? 'Mempelai Pria' }} & {{ $invitation->couple?->bride_nickname ?? 'Mempelai Wanita' }}
        </h1>

        <!-- Tanggal Dinamis -->
        <p class="text-[#D4AF37]/50 text-[10px] tracking-[8px] uppercase font-poppins">
            @if($invitation->couple?->wedding_date)
                {{ $invitation->couple->wedding_date->format('d F Y') }}
            @endif
        </p>
    </div>
</div>
