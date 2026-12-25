<section id="events" class="relative py-20 px-6 bg-black">
    <div class="max-w-3xl mx-auto text-center">
        <p class="text-[#D4AF37] text-xs tracking-[5px] uppercase mb-2">Rangkaian Acara</p>
        <h2 class="text-3xl md:text-4xl text-white mb-12" style="font-family: 'Cormorant Garamond', serif;">Hari Pernikahan</h2>

        <div class="flex flex-col md:flex-row gap-6">
            @foreach($invitation->events as $event)
            <div class="glass-card rounded-2xl p-8 flex-1 border border-[#D4AF37]/10 text-left">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-full bg-[#D4AF37]/10 flex items-center justify-center text-[#D4AF37]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="text-xl text-[#D4AF37]" style="font-family: 'Cormorant Garamond', serif;">{{ $event->name }}</h3>
                </div>
                <p class="text-white/60 text-sm mb-1">{{ $event->date->format('l, d F Y') }}</p>
                <p class="text-white/60 text-sm mb-4">{{ $event->time_start->format('H:i') }} - {{ $event->time_end ? $event->time_end->format('H:i') : 'Selesai' }}</p>
                <p class="text-white/80 text-sm font-medium">{{ $event->location }}</p>
                @if($event->maps_url)
                <a href="{{ $event->maps_url }}" target="_blank" class="inline-block mt-4 text-xs text-[#D4AF37] border border-[#D4AF37]/30 px-4 py-1.5 rounded-full hover:bg-[#D4AF37]/10">Lihat Peta</a>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>
