
@props(['value', 'label'])

<div class="flex flex-col items-center">
    <div class="glass-card rounded-xl w-16 h-16 md:w-20 md:h-20 flex items-center justify-center mb-1.5" style="box-shadow: 0 0 20px rgba(212,175,55,0.15);">
        <!-- Kita gunakan x-text agar Alpine mengisi angkanya secara realtime -->
        <span class="font-playfair text-2xl md:text-3xl font-bold gold-text" x-text="String({{ $value }}).padStart(2, '0')"></span>
    </div>
    <span class="text-white/50 text-[9px] tracking-[2px] uppercase font-poppins">{{ $label }}</span>
</div>
