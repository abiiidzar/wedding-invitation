<section id="timeline" class="relative py-20 px-6 bg-fade-dark">
        <div class="max-w-2xl mx-auto text-center">
        <p class="text-[#D4AF37] text-xs tracking-[5px] uppercase mb-2">Perjalanan Cinta</p>
        <h2 class="text-3xl md:text-4xl text-white mb-12" style="font-family: 'Cormorant Garamond', serif;">Kisah Kita</h2>

        <div class="relative">
            <div class="absolute left-1/2 top-0 bottom-0 w-px bg-[#D4AF37]/20 -translate-x-1/2"></div>

            @foreach($invitation->stories as $i => $item)
            <div class="relative flex gap-6 mb-12 {{ $i % 2 === 0 ? 'flex-row' : 'flex-row-reverse' }} items-center">
                <div class="glass-card rounded-xl p-5 flex-1 text-left border border-[#D4AF37]/10">
                    <img src="{{ $item->photo_url }}" class="w-full h-32 object-cover rounded-lg mb-3" onerror="this.src='https://via.placeholder.com/400x200'">
                    <p class="text-[#D4AF37] text-[10px] uppercase tracking-wider mb-1">{{ $item->date?->format('F Y') }}</p>
                    <h4 class="text-xl text-white mb-2" style="font-family: 'Cormorant Garamond', serif;">{{ $item->title }}</h4>
                    <p class="text-white/50 text-xs">{{ $item->description }}</p>
                </div>
                <div class="absolute left-1/2 -translate-x-1/2 w-4 h-4 rounded-full bg-[#D4AF37] border-4 border-black"></div>
            </div>
            @endforeach
        </div>
    </div>
</section>
