@props(['sections' => []])
<nav x-show="invitationOpen" x-transition.opacity class="fixed bottom-4 left-1/2 -translate-x-1/2 z-[90] px-3 py-2 rounded-full flex items-center gap-0.5" style="background: rgba(10,8,0,0.9); backdrop-filter: blur(16px); border: 1px solid rgba(255,255,255,0.12); box-shadow: 0 8px 32px rgba(0,0,0,0.5);">
    @php
        $items = [
            'home' => ['house', 'Beranda'],
            'couple' => ['heart', 'Mempelai'],
            'timeline' => ['book', 'Kisah Cinta'],
            'events' => ['calendar', 'Acara'],
            'gallery' => ['image', 'Galeri'],
            'gift' => ['gift', 'Amplop Digital'],
            'rsvp' => ['mail', 'Konfirmasi Kehadiran'],
            'wishes' => ['message', 'Ucapan dan Doa'],
        ];
    @endphp
    @foreach($items as $id => [$icon, $label])
        @continue(!($sections[$id] ?? true))
        <button type="button" aria-label="{{ $label }}" @click="scrollToSection('{{ $id }}')"
            class="w-8 h-8 rounded-full flex items-center justify-center transition duration-300"
            :class="activeSection === '{{ $id }}' ? 'scale-110 text-black' : 'text-white/70 hover:text-white'"
            :style="activeSection === '{{ $id }}' ? 'background: linear-gradient(135deg, var(--color-primary), var(--color-secondary))' : ''">
            <x-front.icon :name="$icon" class="w-4 h-4" />
        </button>
    @endforeach
</nav>
