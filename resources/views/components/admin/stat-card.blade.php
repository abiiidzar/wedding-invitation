@props(['title', 'value', 'icon'])

<div class="glass-card rounded-2xl p-6 hover:border-[#D4AF37]/30 transition-colors">
    <div class="flex items-center justify-between mb-4">
        <div class="w-12 h-12 rounded-xl flex items-center justify-center" style="background: linear-gradient(135deg, #D4AF37, #A8881A);">
            {!! $icon !!}
        </div>
    </div>
    <p class="text-white/40 text-xs uppercase tracking-wider mb-1">{{ $title }}</p>
    <h3 class="font-playfair text-3xl font-bold gold-text">{{ $value }}</h3>
</div>
