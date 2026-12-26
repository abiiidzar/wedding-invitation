<div class="letter-music">
    @include('front.invitation.audio', ['publicPlayer' => false])
    <button type="button" hidden :hidden="false" @click="changePlayback()" :disabled="pending"
            x-text="musicPlaying ? 'Jeda musik' : 'Putar musik'">Putar musik</button>
    <p role="status" hidden :hidden="!failed">Musik tidak dapat diputar. Coba lagi.</p>
</div>
