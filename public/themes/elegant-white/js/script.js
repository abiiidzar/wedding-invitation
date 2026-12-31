document.addEventListener('alpine:init', () => {
    window.Alpine.data('letterInvitation', () => {
        let observer, pickerObserver;
        return {
            paused: false,
            pageHidden: document.hidden,
            opened: false,
            opening: false,
            shortcuts: [],
            pending: false,
            failed: false,

            init() {
                const picker = document.querySelector('body > [data-color-picker]');
                if (picker) {
                    const resize = () => this.$el.style.setProperty('--picker-height', `${picker.offsetHeight}px`);
                    resize();
                    if (window.ResizeObserver) {
                        pickerObserver = new ResizeObserver(resize);
                        pickerObserver.observe(picker);
                    }
                }
                if (!window.IntersectionObserver) return;
                const backgrounds = '.letter-cover, .letter-hero, .letter-closing';
                observer = new IntersectionObserver(entries => {
                    for (const { target, isIntersecting } of entries) {
                        if (target.matches(backgrounds)) {
                            target.classList.toggle('in-paper-view', isIntersecting);
                        } else if (isIntersecting) {
                            observer.unobserve(target);
                            this.animateOnce(target, 'letter-enter');
                        }
                    }
                });
                this.$el.querySelectorAll([
                    backgrounds, '.letter-quote', '.letter-profile', '.letter-countdown', '.letter-events > h2',
                    '.letter-event', '.letter-stories > h2', '.letter-story-copy', '.letter-prints figure',
                    '.letter-part > h2', '.letter-signature', '.letter-closing .letter-flourish',
                ].join(',')).forEach(el => observer.observe(el));
            },

            destroy() {
                observer?.disconnect();
                pickerObserver?.disconnect();
            },

            animateOnce(el, name) {
                if (this.paused || this.pageHidden || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                el.classList.add(name);
            },

            finishMotion({ target, animationName }) {
                if (animationName === 'letter-unfold') this.revealInvitation();
                if (['letter-rise', 'letter-line'].includes(animationName)) target.classList.remove('letter-enter');
            },

            openInvitation() {
                if (this.opened || this.opening) return;
                if (this.$refs.audio?.paused) this.changePlayback();
                if (this.paused || this.pageHidden || matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    this.revealInvitation();
                    return;
                }
                this.opening = true;
                this.$nextTick(() => {
                    const style = getComputedStyle(this.$refs.envelope);
                    if (style.display === 'none' || !style.animationName.includes('letter-unfold')) this.revealInvitation();
                });
            },

            revealInvitation() {
                if (this.opened) return;
                this.opening = false;
                this.opened = true;
                this.$nextTick(() => {
                    const content = this.$refs.content;
                    this.shortcuts = ['events', 'rsvp'].filter(id =>
                        content.querySelector(`#${id}`)?.getClientRects().length
                    );
                    content.focus({ preventScroll: true });
                    content.scrollIntoView({ block: 'start', behavior: 'instant' });
                });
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
        };
    });
}, { once: true });
