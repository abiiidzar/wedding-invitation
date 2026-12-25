<nav x-show="invitationOpen" x-transition.opacity class="fixed bottom-6 left-1/2 -translate-x-1/2 z-50 flex items-center gap-1 p-2 rounded-full glass-card border border-[#D4AF37]/20">
    @php $items = ['id' => 'home', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6']; @endphp
    <!-- Contoh icon SVG minimal -->
    <button @click="scrollToSection('home')" class="p-3 rounded-full transition-all" :class="activeSection === 'home' ? 'bg-[#D4AF37] text-black' : 'text-white/50 hover:text-[#D4AF37]'">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
    </button>
    <button @click="scrollToSection('couple')" class="p-3 rounded-full transition-all" :class="activeSection === 'couple' ? 'bg-[#D4AF37] text-black' : 'text-white/50 hover:text-[#D4AF37]'">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
    </button>
    <button @click="scrollToSection('events')" class="p-3 rounded-full transition-all" :class="activeSection === 'events' ? 'bg-[#D4AF37] text-black' : 'text-white/50 hover:text-[#D4AF37]'">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
    </button>
    <button @click="scrollToSection('gallery')" class="p-3 rounded-full transition-all" :class="activeSection === 'gallery' ? 'bg-[#D4AF37] text-black' : 'text-white/50 hover:text-[#D4AF37]'">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
    </button>
    <button @click="scrollToSection('home')" class="p-3 rounded-full transition-all" :class="activeSection === 'home' ? 'bg-[#D4AF37] text-black' : 'text-white/50 hover:text-[#D4AF37]'">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
    </button>
    <button @click="scrollToSection('couple')" class="p-3 rounded-full transition-all" :class="activeSection === 'couple' ? 'bg-[#D4AF37] text-black' : 'text-white/50 hover:text-[#D4AF37]'">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
    </button>
    <button @click="scrollToSection('events')" class="p-3 rounded-full transition-all" :class="activeSection === 'events' ? 'bg-[#D4AF37] text-black' : 'text-white/50 hover:text-[#D4AF37]'">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
    </button>
    <button @click="scrollToSection('gallery')" class="p-3 rounded-full transition-all" :class="activeSection === 'gallery' ? 'bg-[#D4AF37] text-black' : 'text-white/50 hover:text-[#D4AF37]'">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
    </button>
</nav>
