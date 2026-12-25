<nav x-show="invitationOpen" x-transition.opacity class="fixed bottom-4 left-1/2 -translate-x-1/2 z-[90] px-3 py-2 rounded-full flex items-center gap-0.5" style="background: rgba(10,8,0,0.9); backdrop-filter: blur(16px); border: 1px solid rgba(255,255,255,0.12); box-shadow: 0 8px 32px rgba(0,0,0,0.5);">
    @php $items = [['id' => 'home', 'icon' => '🏠'], ['id' => 'couple', 'icon' => '💑'], ['id' => 'timeline', 'icon' => '📖'], ['id' => 'events', 'icon' => '🕌'], ['id' => 'gallery', 'icon' => '📷'], ['id' => 'gift', 'icon' => '🎁'], ['id' => 'rsvp', 'icon' => '✉️'], ['id' => 'wishes', 'icon' => '💌']]; @endphp
    @foreach($items as $item)
    <button @click="scrollToSection('{{ $item['id'] }}')" class="w-8 h-8 rounded-full flex items-center justify-center text-sm transition-all duration-300" :class="activeSection === '{{ $item['id'] }}' ? 'scale-110' : 'opacity-50 hover:opacity-80'" :style="activeSection === '{{ $item['id'] }}' ? 'background: linear-gradient(135deg, var(--color-primary), var(--color-secondary))' : ''">
        {{ $item['icon'] }}
    </button>
    @endforeach
</nav>
