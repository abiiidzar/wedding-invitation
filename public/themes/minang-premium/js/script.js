(function () {
    'use strict';

    // The cover (#home) is hidden once the floating navigation is visible.
    const sectionTarget = id => document.getElementById(id === 'home' ? 'hero' : id);
    const sections = ['home', 'couple', 'timeline', 'events', 'gallery', 'gift', 'rsvp', 'wishes'];

    window.invitationApp = function (config) {
        return {
            splashDone: false,
            invitationOpen: false,
            activeSection: 'home',
            slug: config.slug,
            token: config.token,
            guestName: config.guestName,
            targetDate: config.targetDate,

            init() {
                setTimeout(() => { this.splashDone = true; }, 1500);
            },
            openInvitation() {
                if (this.invitationOpen) return;
                this.invitationOpen = true;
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
                setTimeout(() => {
                    sectionTarget('home')?.scrollIntoView({ behavior: 'smooth' });
                    this.playMusic();
                }, 100);
            },
            scrollToSection(id) {
                const el = sectionTarget(id);
                if (el) {
                    const y = el.getBoundingClientRect().top + window.scrollY - 80;
                    window.scrollTo({ top: y, behavior: 'smooth' });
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

        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                observer.unobserve(entry.target);
                entry.target.classList.add('is-visible');
                entry.target.dispatchEvent(new Event('reveal'));
            });
        }, { threshold: 0.15 });

        document.querySelectorAll('section').forEach(section => {
            section.classList.add('reveal');
            observer.observe(section);
        });
    });
})();
