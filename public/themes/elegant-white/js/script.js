document.addEventListener('alpine:init', () => {
    window.Alpine.data('letterInvitation', () => ({
        opened: false,
        shortcuts: [],
        pending: false,
        failed: false,

        openInvitation() {
            if (this.opened) return;
            this.opened = true;
            this.$nextTick(() => {
                this.shortcuts = ['events', 'rsvp'].filter(id =>
                    this.$refs.content.querySelector(`#${id}`)?.getClientRects().length
                );
                this.$refs.content.focus({ preventScroll: true });
                this.$refs.content.scrollIntoView({ block: 'start', behavior: 'instant' });
            });
            if (this.$refs.audio?.paused) this.changePlayback();
        },

        async changePlayback() {
            if (this.pending) return;

            const starting = this.$refs.audio.paused;
            this.pending = true;
            this.failed = false;
            try {
                await this.toggleMusic();
                this.failed = starting && this.$refs.audio.paused;
            } finally {
                this.pending = false;
            }
        },
    }));
}, { once: true });
