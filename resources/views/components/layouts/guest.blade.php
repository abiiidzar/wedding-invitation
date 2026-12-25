@props(['invitation' => null, 'guest' => null])

@php
    $theme = $invitation?->theme;
    $groomNickname = $invitation?->couple?->groom_nickname ?? 'Mempelai Pria';
    $brideNickname = $invitation?->couple?->bride_nickname ?? 'Mempelai Wanita';
    $slug = $invitation?->slug ?? '';
    $targetDate = $invitation?->couple?->wedding_date
        ? $invitation->couple->wedding_date->format('Y-m-d\T08:00:00')
        : now()->addDays(30)->format('Y-m-d\T08:00:00');
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $groomNickname }} & {{ $brideNickname }} Wedding</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#080508] text-white" style="font-family: 'Poppins', sans-serif;">

    <div x-data="invitationApp({
        slug: '{{ $slug }}',
        token: '{{ $guest?->token }}',
        guestName: '{{ $guest?->name ?? 'Tamu Undangan' }}',
        targetDate: '{{ $targetDate }}'
     })"
     style="
        --color-primary: {{ $theme?->primary_color ?? '#D4AF37' }};
        --color-secondary: {{ $theme?->secondary_color ?? '#A8881A' }};
        --color-accent: {{ $theme?->accent_color ?? '#F0D060' }};
        --color-bg: {{ $theme?->background_color ?? '#080508' }};
     ">

        <!-- Splash Screen -->
        <div x-show="!splashDone" x-transition.opacity.duration.700ms class="fixed inset-0 z-[200]">
            <x-front.splash :invitation="$invitation" />
        </div>

        <!-- Opening Cover -->
        <div x-show="!invitationOpen">
            <x-front.cover :invitation="$invitation" :guest="$guest" />
        </div>

        <!-- Main Content -->
        <div x-show="invitationOpen" x-transition.opacity.duration.1000ms class="transition-opacity duration-1000">
            {{ $slot }}
        </div>

        <!-- Floating Elements -->
        <x-front.scroll-progress />
        <x-front.floating-petals />
        <x-front.floating-nav />
        <x-front.music-player :invitation="$invitation" />
        <x-front.floating-whatsapp :invitation="$invitation" />

        <!-- Audio Element -->
        @if($invitation?->musics?->isNotEmpty())
        <audio x-ref="audio" loop autoplay preload="auto" playsinline src="{{ $invitation->musics->first()->file_url }}"></audio>
        @endif
    </div>

    <script>
        function invitationApp(config) {
            return {
                splashDone: false,
                invitationOpen: false,
                musicPlaying: false,
                activeSection: 'home',
                scrollProgress: 0,
                slug: config.slug,
                token: config.token,
                guestName: config.guestName,

                // Parse date dengan aman
                targetDate: (() => {
                    try {
                        let dateStr = config.targetDate;
                        if (dateStr && dateStr.includes('T') === false) {
                           dateStr = dateStr.replace(' ', 'T');
                        }
                        let parsedDate = new Date(dateStr).getTime();
                        return isNaN(parsedDate) ? new Date(new Date().setDate(new Date().getDate() + 30)).getTime() : parsedDate;
                    } catch (e) {
                        return new Date(new Date().setDate(new Date().getDate() + 30)).getTime();
                    }
                })(),

                init() {
                    setTimeout(() => { this.splashDone = true; }, 2600);
                    window.addEventListener('scroll', () => {
                        const el = document.documentElement;
                        const scrolled = el.scrollTop;
                        const total = el.scrollHeight - el.clientHeight;
                        this.scrollProgress = total > 0 ? (scrolled / total) * 100 : 0;

                        const sections = ['home', 'couple', 'timeline', 'events', 'gallery', 'gift', 'rsvp', 'wishes'];
                        for (let i = sections.length - 1; i >= 0; i--) {
                            const sec = document.getElementById(sections[i]);
                            if (sec && sec.getBoundingClientRect().top <= window.innerHeight * 0.5) {
                                this.activeSection = sections[i];
                                break;
                            }
                        }
                    }, { passive: true });
                },

                openInvitation() {
                    this.invitationOpen = true;
                    setTimeout(() => {
                        this.playMusic();
                        document.getElementById('hero')?.scrollIntoView({ behavior: 'smooth' });
                    }, 120);
                },

                scrollToSection(sectionId) {
                    const section = document.getElementById(sectionId);
                    if (!section) return;

                    this.activeSection = sectionId;
                    section.scrollIntoView({ behavior: 'smooth', block: 'start' });
                },

                toggleMusic() {
                    if (!this.$refs.audio) return;

                    if (this.$refs.audio.paused) {
                        this.playMusic();
                    } else {
                        this.pauseMusic();
                    }
                },

                pauseMusic() {
                    this.musicPlaying = false;
                    this.$refs.audio?.pause();
                },

                playMusic() {
                    if (!this.$refs.audio) return;

                    const audio = this.$refs.audio;
                    audio.volume = 0.6;
                    this.musicPlaying = true;
                    audio.play().catch(() => {
                        this.musicPlaying = false;
                    });
                },

                scrollTop() {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            }
        }
    </script>
</body>
</html>
