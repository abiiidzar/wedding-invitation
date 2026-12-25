<button type="button" @click="toggleMusic()" class="fixed top-4 right-4 z-[90] w-11 h-11 rounded-full flex items-center justify-center transition-all duration-300" :style="musicPlaying ?
'background: linear-gradient(135deg, var(--color-primary), var(--color-secondary)); box-shadow: 0 0 20px rgba(212,175,55,0.4);' :
 'background: rgba(10,8,0,0.8); border: 1px solid rgba(255,255,255,0.15);'" aria-label="Toggle music">
    <svg x-show="musicPlaying" class="w-4 h-4 text-black" fill="currentColor" viewBox="0 0 24 24">
        <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"></path>

    </svg>
    <svg x-show="!musicPlaying" class="w-4 h-4" style="color: var(--color-primary)" fill="currentColor" viewBox="0 0 24 24">
<path d="M9 9h2v6H9V9zm4 0h2v6h-2V9zM12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"></path>
    </svg>
</button>
