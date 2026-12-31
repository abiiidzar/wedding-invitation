<section id="events" class="relative py-20 px-6 section-maroon overflow-hidden">
    <div class="max-w-3xl mx-auto">
        <div class="text-center mb-12">
            <p class="text-[#D4AF37]/60 text-[10px] tracking-[6px] uppercase font-poppins mb-2">Rangkaian Acara</p>
            <h2 class="font-playfair text-3xl md:text-4xl text-white">Hari Pernikahan</h2>
            <div class="flex items-center gap-3 my-5 w-full max-w-xs mx-auto">
                <div class="flex-1 h-px" style="background: linear-gradient(to right, transparent, #D4AF37);"></div>
                <svg width="20" height="20" viewBox="0 0 100 100" class="text-[#D4AF37] shrink-0"><g transform="translate(50,50)"><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(45)"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(90)"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(135)"></rect><circle r="13" fill="currentColor"></circle></g></svg>
                <div class="flex-1 h-px" style="background: linear-gradient(to left, transparent, #D4AF37);"></div>
            </div>
        </div>

        <div class="flex flex-col md:flex-row gap-6">
            @foreach($invitation->events as $event)
            @php $map = \App\View\EventMap::make($event); @endphp
            <div class="glass-card rounded-3xl p-7 flex-1 min-w-0 hover:scale-[1.02] transition-all duration-500" style="box-shadow: 0 0 30px rgba(212,175,55,0.08);">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-xl shrink-0" style="background: linear-gradient(135deg, #D4AF37, #A8881A);">
                        <x-front.icon :name="$event->type === 'akad' ? 'rings' : 'flower'" class="w-6 h-6 text-black" />
                    </div>
                    <div>
                        <p class="text-[#D4AF37]/60 text-[9px] tracking-[3px] uppercase font-poppins">Acara</p>
                        <h3 class="font-playfair text-xl text-white">{{ $event->name }}</h3>
                    </div>
                </div>
                <div class="space-y-3 mb-6">
                    <div class="flex items-start gap-3">
                        <svg class="w-4 h-4 text-[#D4AF37] mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"></path></svg>
                        <div>
                            <p class="text-white/70 text-sm font-poppins">{{ $event->date->format('l, d F Y') }}</p>
                            <p class="text-[#D4AF37] text-sm font-poppins">{{ $event->time_start->format('H:i') }} - {{ $event->time_end ? $event->time_end->format('H:i') : 'Selesai' }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <svg class="w-4 h-4 text-[#D4AF37] mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"></path></svg>
                        <div>
                            <p class="text-white/70 text-sm font-poppins font-medium">{{ $event->location }}</p>
                            @if(filled($event->location_detail))
                                <p class="text-white/40 text-xs font-poppins">{{ $event->location_detail }}</p>
                            @endif
                        </div>
                    </div>
                </div>
                @php $calendar = \App\View\EventCalendar::make($event); @endphp
                @if($mode === 'demo' && $map['url'])
                    <p class="text-sm text-white/80 mb-3">Peta demo menampilkan wilayah Padang, bukan lokasi acara sebenarnya.</p>
                @endif
                <div x-data="{ calendarOpen: false }" @keydown.escape="if (calendarOpen) { calendarOpen = false; $refs.toggle.focus() }" @click.outside="calendarOpen = false" class="flex flex-wrap gap-2">
                    @if($map['url'])
                        <a href="{{ $map['url'] }}" target="_blank" rel="noopener noreferrer" class="minang-map-link">
                            <x-front.icon name="pin" width="18" height="18" /> Buka Google Maps
                        </a>
                    @endif
                    <button type="button" x-ref="toggle" @click="calendarOpen = !calendarOpen" :aria-expanded="calendarOpen"
                        aria-controls="calendar-{{ $loop->index }}" aria-label="Kalender {{ $event->name }}"
                        class="flex-1 py-2.5 rounded-xl text-center text-xs font-poppins tracking-wider border border-[#D4AF37]/30 text-[#D4AF37] hover:bg-[#D4AF37]/10 transition-colors">Kalender</button>
                    <div id="calendar-{{ $loop->index }}" hidden :hidden="!calendarOpen" class="w-full text-sm font-poppins">
                        @if($calendar['estimated'])
                            <p class="my-2 text-xs text-white/80">Durasi kalender: 1 jam (perkiraan).</p>
                        @endif
                        <a href="{{ $calendar['google'] }}" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 text-[#D4AF37] hover:underline">
                            <x-front.icon name="calendar" class="w-4 h-4" /> Google Calendar
                        </a>
                        <a href="{{ $calendar['ics'] }}" download="acara-{{ $event->id }}.ics" class="flex items-center text-white/80 hover:underline">Unduh kalender (.ics)</a>
                    </div>
                </div>
                @if($map['embed'] || isset($map['point']))
                    <div class="minang-map" x-data="{ mapOpen: false }">
                        <button type="button" @click="mapOpen = !mapOpen" :aria-expanded="mapOpen"
                                aria-controls="minang-map-{{ $loop->index }}"
                                x-text="mapOpen ? 'Tutup peta' : 'Lihat peta di undangan'">Lihat peta di undangan</button>
                        <div id="minang-map-{{ $loop->index }}" hidden :hidden="!mapOpen">
                            <template x-if="mapOpen">
                                @isset($map['point'])
                                <x-front.event-pin :point="$map['point']" />
                                @else
                                <iframe src="{{ $map['embed'] }}" title="Peta {{ $event->name ?: 'Acara' }} - {{ $event->location }}"
                                        loading="lazy" referrerpolicy="no-referrer" allowfullscreen></iframe>
                                @endisset
                            </template>
                        </div>
                    </div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>
