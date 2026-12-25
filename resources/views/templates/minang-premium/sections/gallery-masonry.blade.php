<section id="gallery" class="relative py-20 px-6 section-maroon overflow-hidden" x-data="{ lightbox: null }">
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-12">
            <p class="text-[#D4AF37]/60 text-[10px] tracking-[6px] uppercase font-poppins mb-2">Galeri</p>
            <h2 class="font-playfair text-3xl md:text-4xl text-white">Momen Indah Kita</h2>
            <div class="flex items-center gap-3 my-5 w-full max-w-xs mx-auto">
                <div class="flex-1 h-px" style="background: linear-gradient(to right, transparent, #D4AF37);"></div>
                <svg width="20" height="20" viewBox="0 0 100 100" class="text-[#D4AF37] shrink-0"><g transform="translate(50,50)"><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(45)"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(90)"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(135)"></rect><circle r="13" fill="currentColor"></circle></g></svg>
                <div class="flex-1 h-px" style="background: linear-gradient(to left, transparent, #D4AF37);"></div>
            </div>
        </div>

        <div class="columns-2 md:columns-3 gap-3 space-y-3">
            @foreach($invitation->galleries as $photo)
            <div class="break-inside-avoid cursor-pointer group relative overflow-hidden rounded-xl" @click="lightbox = '{{ asset('storage/' . $photo->file_path) }}'">
                    <img src="{{ $photo->file_url }}" alt="{{ $photo->caption }}" class="w-full object-cover transition-transform duration-700 group-hover:scale-110" onerror="this.src='https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=600&h=750&fit=crop&auto=format'; this.onerror=null;">
                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/30 transition-colors duration-300 flex items-center justify-center">
                    <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Lightbox Modal -->
    <div x-show="lightbox" x-transition.opacity class="fixed inset-0 z-[150] bg-black/95 flex items-center justify-center p-4 cursor-pointer" @click="lightbox = null" style="display: none;">
        <img :src="lightbox" alt="Gallery" class="max-w-full max-h-full rounded-2xl object-contain shadow-2xl">
        <button class="absolute top-6 right-6 text-white/60 hover:text-white transition-colors">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>
</section>
