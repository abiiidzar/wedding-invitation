@if($invitation->couple?->cover_video)
<section class="relative py-20 px-6 bg-black">
    <div class="max-w-3xl mx-auto text-center">
        <p class="text-[#D4AF37] text-xs tracking-[5px] uppercase mb-2">Prewedding</p>
        <h2 class="text-3xl md:text-4xl text-white mb-12" style="font-family: 'Cormorant Garamond', serif;">Our Video</h2>
        <div class="relative aspect-w-16 aspect-h-9 rounded-xl overflow-hidden border border-[#D4AF37]/20 shadow-2xl">
            <video controls class="w-full h-full object-cover">
                <source src="{{ asset('storage/' . $invitation->couple->cover_video) }}" type="video/mp4">
                Browser Anda tidak mendukung tag video.
            </video>
        </div>
    </div>
</section>
@endif
