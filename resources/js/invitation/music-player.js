export function withMusic(app, volume) {
    return {
        ...app,
        musicPlaying: false,

        initMusic(audio) {
            // Autoplay may have started before Alpine attached the listeners.
            const sync = () => {
                this.musicPlaying = !audio.paused && !audio.ended && !audio.error;
            };
            for (const event of ['playing', 'pause', 'ended', 'error']) {
                audio.addEventListener(event, sync);
            }
            sync();
        },

        async playMusic() {
            const audio = this.$refs.audio;
            if (!audio) return;

            try {
                if (volume !== undefined) audio.volume = volume;
                await audio.play();
            } catch {
                // A rejected play request may already have been superseded by a retry.
                if (audio.paused || audio.error) this.musicPlaying = false;
            }
        },

        pauseMusic() {
            this.$refs.audio?.pause();
        },

        toggleMusic() {
            return this.$refs.audio?.paused ? this.playMusic() : this.pauseMusic();
        },
    };
}
