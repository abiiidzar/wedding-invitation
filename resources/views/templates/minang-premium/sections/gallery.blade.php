<section id="gallery" class="relative py-20 px-6 bg-black">
    <div class="max-w-4xl mx-auto text-center">
        <p class="text-[#D4AF37] text-xs tracking-[5px] uppercase mb-2">Galeri</p>
        <h2 class="text-3xl md:text-4xl text-white mb-12" style="font-family: 'Cormorant Garamond', serif;">Momen Indah Kita</h2>

        <div class="grid grid-cols-2 md:grid-cols-3 gap-3" x-data="{ lightbox: null }">
            @foreach($invitation->galleries as $photo)
            <div class="relative overflow-hidden rounded-xl group cursor-pointer border border-[#D4AF37]/10" @click="lightbox = '{{ $photo->file_url }}'">
                <img src="{{ $photo->file_url }}" class="w-full h-48 object-cover transition-transform duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity"></div>
            </div>
            @endforeach
        </div>

        <!-- Lightbox Modal -->
        <div x-show="lightbox" x-transition.opacity class="fixed inset-0 z-[100] bg-black/95 flex items-center justify-center p-4 cursor-pointer" @click="lightbox = null" style="display: none;">
            <img :src="lightbox" class="max-w-full max-h-full rounded-lg shadow-2xl">
        </div>
    </div>
</section>
