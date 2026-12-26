export function withMusic(app, volume) {
    return {
        ...app,
        musicPlaying: false,

        initMusic(audio) {
            const start = Number(audio.dataset?.start);
            if (audio.dataset?.volume !== undefined) {
                audio.volume = Number(audio.dataset.volume) / 100;
                audio.muted = Number(audio.dataset.volume) === 0;
            }
            if (start > 0) {
                // Native looping always returns to zero, not the selected intro point.
                audio.loop = false;
                const seek = () => { audio.currentTime = start < audio.duration ? start : 0; };
                if (audio.readyState >= 1) seek();
                else audio.addEventListener('loadedmetadata', seek, { once: true });
                audio.addEventListener('ended', () => {
                    seek();
                    this.playMusic();
                });
            }
            if (audio.dataset?.autoplay) audio.autoplay = true;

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
                if (volume !== undefined && audio.dataset?.volume === undefined) audio.volume = volume;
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
