<section id="timeline" class="relative py-20 px-6 section-dark overflow-hidden" x-data="{ inView: false }" x-init="() => { const obs = new IntersectionObserver(([e]) => { if(e.isIntersecting) inView = true }, {threshold: 0.15}); obs.observe($el); }">
    <div class="max-w-2xl mx-auto transition-all duration-1000" :class="inView ? 'opacity-100' : 'opacity-0'">
        <div class="text-center mb-12">
            <p class="text-[#D4AF37]/60 text-[10px] tracking-[6px] uppercase font-poppins mb-2">Perjalanan Cinta</p>
            <h2 class="font-playfair text-3xl md:text-4xl text-white">Kisah Kita</h2>
            <div class="flex items-center gap-3 my-5 w-full max-w-xs mx-auto">
                <div class="flex-1 h-px" style="background: linear-gradient(to right, transparent, #D4AF37);"></div>
                <svg width="20" height="20" viewBox="0 0 100 100" class="text-[#D4AF37] shrink-0"><g transform="translate(50,50)"><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(45)"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(90)"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(135)"></rect><circle r="13" fill="currentColor"></circle></g></svg>
                <div class="flex-1 h-px" style="background: linear-gradient(to left, transparent, #D4AF37);"></div>
            </div>
        </div>

        <div class="relative">
            <div class="absolute left-1/2 top-0 bottom-0 w-px -translate-x-1/2" style="background: linear-gradient(to bottom, transparent, #D4AF37 10%, #D4AF37 90%, transparent);"></div>

            @foreach($invitation->stories as $i => $item)
            <div class="relative flex gap-6 mb-12 {{ $i % 2 === 0 ? 'flex-row' : 'flex-row-reverse' }} items-center">
                <div class="glass-card rounded-2xl p-5 flex-1 hover:scale-[1.02] transition-all duration-500" :class="inView ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" style="transition-delay: {{ $i * 150 }}ms;">
                    <img src="{{ $item->photo_url }}" alt="{{ $item->title }}" class="w-full h-36 object-cover rounded-xl mb-4" onerror="this.src='https://images.unsplash.com/photo-1516589178581-6cd7833ae3b2?w=400&h=280&fit=crop&auto=format'; this.onerror=null;">
                    <p class="text-[#D4AF37] text-[9px] tracking-[3px] uppercase font-poppins mb-0.5">{{ $item->date->format('F Y') }}</p>
                    <p class="text-white/30 text-[9px] font-poppins mb-2 flex items-center gap-1">
                        <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"></path></svg>
                        {{ $item->location }}
                    </p>
                    <h4 class="font-playfair text-lg text-white mb-2">{{ $item->title }}</h4>
                    <p class="text-white/50 text-xs font-poppins leading-relaxed">{{ $item->description }}</p>
                </div>
                <div class="absolute left-1/2 -translate-x-1/2 flex flex-col items-center z-10">
                    <div class="w-4 h-4 rounded-full border-2 border-[#D4AF37] bg-[#0a0800]" style="box-shadow: 0 0 12px rgba(212,175,55,0.5);"></div>
                </div>
                <div class="flex-1"></div>
            </div>
            @endforeach
        </div>
    </div>
</section>
