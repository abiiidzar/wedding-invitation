<button type="button" x-show="invitationOpen" style="display: none" @click="toggleMusic()"
        class="music-toggle" :aria-label="musicPlaying ? 'Jeda musik' : 'Putar musik'"
        :title="musicPlaying ? 'Jeda musik' : 'Putar musik'">
    <svg aria-hidden="true" width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
        <path x-show="musicPlaying" d="M6 4h4v16H6zm8 0h4v16h-4z"/>
        <path x-show="!musicPlaying" d="M6 3l14 9-14 9z"/>
    </svg>
</button>
