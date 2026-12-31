<div class="letter-music">
    @include('front.invitation.audio', ['publicPlayer' => false])
    <button type="button" hidden :hidden="false" @click="changePlayback()" :disabled="pending"
            :aria-label="musicPlaying ? 'Jeda musik' : 'Putar musik'"
            :title="musicPlaying ? 'Jeda musik' : 'Putar musik'">
        <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
            <path x-show="musicPlaying" d="M6 4h4v16H6zm8 0h4v16h-4z"/>
            <path x-show="!musicPlaying" d="M6 3l14 9-14 9z"/>
        </svg>
    </button>
    <p role="status" hidden :hidden="!failed">Musik tidak dapat diputar. Coba lagi.</p>
</div>
