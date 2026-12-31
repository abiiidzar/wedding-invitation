(function () {
    'use strict';

    // The cover (#home) is hidden once the floating navigation is visible.
    const sectionTarget = id => document.getElementById(id === 'home' ? 'hero' : id);
    const sections = ['home', 'couple', 'timeline', 'events', 'gallery', 'gift', 'rsvp', 'wishes'];
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');

    window.invitationApp = function (config) {
        return {
            splashDone: false,
            effectsPaused: false,
            pageHidden: document.hidden,
            invitationOpen: false,
            activeSection: 'home',
            slug: config.slug,
            token: config.token,
            guestName: config.guestName,
            targetDate: config.targetDate,

            init() {
                if (reduced.matches) this.splashDone = true;
                else setTimeout(() => { this.splashDone = true; }, 1500);
            },
            openInvitation() {
                if (this.invitationOpen) return;
                this.invitationOpen = true;
                this.playMusic();
                const hero = sectionTarget('home');
                if (!reduced.matches && !this.effectsPaused && !document.hidden) {
                    hero.classList.add('opening');
                    setTimeout(() => hero.classList.remove('opening'), 1700);
                }
                this.$nextTick(() => {
                    window.scrollTo({ top: 0, behavior: 'instant' });
                    hero.focus({ preventScroll: true });
                });
                window.addEventListener('scroll', () => {
                    const middle = window.innerHeight / 2;
                    for (let i = sections.length - 1; i >= 0; i--) {
                        const el = sectionTarget(sections[i]);
                        if (el && el.getBoundingClientRect().top <= middle) {
                            this.activeSection = sections[i];
                            break;
                        }
                    }
                }, { passive: true });
            },
            scrollToSection(id) {
                const el = sectionTarget(id);
                if (el) {
                    const y = el.getBoundingClientRect().top + window.scrollY - 80;
                    window.scrollTo({ top: y, behavior: reduced.matches || this.effectsPaused ? 'instant' : 'smooth' });
                }
            },
        };
    };

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.songket-backdrop img, [data-photo-frame] img, #timeline img').forEach(image => {
            const discard = () => {
                const gallery = image.closest('#gallery');
                (image.closest('[data-photo-frame]') ?? image).remove();
                if (gallery && !gallery.querySelector('[data-photo-frame]')) {
                    gallery.remove();
                    document.querySelector('nav [data-section="gallery"]')?.remove();
                }
            };

            // Cached failures can precede DOMContentLoaded.
            if (image.complete) {
                if (!image.naturalWidth) discard();
            } else {
                image.addEventListener('error', discard, { once: true });
            }
        });

        if (!window.IntersectionObserver) return;
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.target.matches('.gold-shimmer')) {
                    entry.target.classList.toggle('in-frame', entry.isIntersecting);
                    return;
                }
                if (!entry.isIntersecting) return;
                observer.unobserve(entry.target);
                if (reduced.matches || document.body.classList.contains('effects-paused')) return;
                const el = entry.target;
                const finish = () => {
                    el.classList.remove('entering');
                    el.removeEventListener('animationend', finish);
                    el.removeEventListener('animationcancel', finish);
                };
                el.classList.add('entering');
                el.addEventListener('animationend', finish);
                el.addEventListener('animationcancel', finish);
            });
        });

        document.querySelectorAll(`.gold-shimmer, #couple .glass-card, #timeline .glass-card,
            #events .glass-card, .event-countdown > div, #gallery [data-photo-frame],
            :is(#gift, #rsvp, #wishes) h2, footer .gadang`).forEach(el => observer.observe(el));
    });
})();
