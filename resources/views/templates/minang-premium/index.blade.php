<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $invitation->couple->groom_nickname }} & {{ $invitation->couple->bride_nickname }} Wedding</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Fonts Premium -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- WAJIB: Load Tailwind CSS & Alpine JS dari Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @php
        $themeAsset = static function (string $file): string {
            $path = 'themes/minang-premium/'.$file;
            return asset($path).'?v='.hash_file('xxh3', public_path($path));
        };
    @endphp
    <link rel="stylesheet" href="{{ $themeAsset('css/style.css') }}">
</head>
<body class="bg-black text-white" style="font-family: 'Poppins', sans-serif;"
      x-data="invitationApp({
          slug: '{{ $invitation->slug }}',
          token: '{{ $guest?->token }}',
          guestName: '{{ $guest?->name ?? 'Tamu Undangan' }}',
          targetDate: '{{ $invitation->couple->wedding_date ? $invitation->couple->wedding_date->format('Y-m-d\T08:00:00') : now()->addDays(30)->format('Y-m-d\T08:00:00') }}'
      })">

    <!-- Loading Screen -->
    <div x-show="!splashDone" x-transition.opacity class="fixed inset-0 z-[200] bg-black flex items-center justify-center">
        <div class="text-center">
            <div class="w-16 h-16 border-2 border-[#D4AF37]/30 border-t-[#D4AF37] rounded-full animate-spin mx-auto mb-4"></div>
            <p class="text-[#D4AF37] text-xs tracking-[4px] uppercase">Loading...</p>
        </div>
    </div>

    <!-- Cover Section -->
    <div x-show="!invitationOpen">
        @include('templates.minang-premium.sections.cover')
    </div>

    <!-- Main Content -->
    <div x-show="invitationOpen" x-transition.opacity.duration.1000ms>
        @include('templates.minang-premium.sections.hero')
        @include('templates.minang-premium.sections.couple-profile')
        @include('templates.minang-premium.sections.love-story')
        @include('templates.minang-premium.sections.event-info')
        @include('templates.minang-premium.sections.countdown')
        @include('templates.minang-premium.sections.gallery-masonry')
        @include('templates.minang-premium.sections.wedding-gift')
        @include('templates.minang-premium.sections.rsvp-form')
        @include('templates.minang-premium.sections.wish-board')
        @include('templates.minang-premium.sections.footer')
    </div>

    <!-- Floating Navigation -->
    @include('templates.minang-premium.sections.navigation')

    <!-- Audio Element (Jika ada musik) -->
    @if($invitation->musics->isNotEmpty())
    <audio x-ref="audio" loop src="{{ $invitation->musics->first()->file_url }}"></audio>
    @endif

    <!-- Script Khusus Template Ini -->
    <script src="{{ $themeAsset('js/script.js') }}"></script>
    <script>
        // Alpine App Logic
        function invitationApp(config) {
            return {
                splashDone: false,
                invitationOpen: false,
                activeSection: 'home',
                slug: config.slug,
                token: config.token,
                guestName: config.guestName,
                targetDate: new Date(config.targetDate).getTime(),

                init() {
                    setTimeout(() => { this.splashDone = true; }, 1500);
                    window.addEventListener('scroll', () => {
                        const sections = ['home', 'couple', 'timeline', 'events', 'gallery', 'gift', 'rsvp', 'wishes'];
                        for (let i = sections.length - 1; i >= 0; i--) {
                            const el = document.getElementById(sections[i]);
                            if (el && el.getBoundingClientRect().top <= window.innerHeight * 0.5) {
                                this.activeSection = sections[i];
                                break;
                            }
                        }
                    }, { passive: true });
                },
                openInvitation() {
                    this.invitationOpen = true;
                    setTimeout(() => {
                        document.getElementById('hero')?.scrollIntoView({ behavior: 'smooth' });
                        if (this.$refs.audio) this.$refs.audio.play();
                    }, 100);
                },
                scrollToSection(id) {
                    const el = document.getElementById(id);
                    if (el) {
                        const y = el.getBoundingClientRect().top + window.scrollY - 80;
                        window.scrollTo({ top: y, behavior: 'smooth' });
                    }
                }
            }
        }

        // Fungsi Countdown
        function countdown(targetDate) {
            return {
                days: 0, hours: 0, minutes: 0, seconds: 0,
                init() {
                    const tick = () => {
                        const diff = targetDate - Date.now();
                        if (diff <= 0) { this.days = 0; this.hours = 0; this.minutes = 0; this.seconds = 0; return; }
                        this.days = Math.floor(diff / 86400000);
                        this.hours = Math.floor((diff % 86400000) / 3600000);
                        this.minutes = Math.floor((diff % 3600000) / 60000);
                        this.seconds = Math.floor((diff % 60000) / 1000);
                    };
                    tick();
                    setInterval(tick, 1000);
                }
            }
        }

        // Fungsi Form RSVP
        function rsvpForm() {
            return {
                submitted: false,
                form: { attend: 'hadir', count: '1', message: '' },
                async submit() {
                    const token = document.querySelector('meta[name="csrf-token"]').content;
                    const response = await fetch(`/invitation/${this.slug}/${this.token}/rsvp`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
                        body: JSON.stringify({ attendance: this.form.attend, guest_count: this.form.count, message: this.form.message })
                    });
                    if (response.ok) this.submitted = true;
                }
            }
        }

        // Fungsi Ucapan & Doa
        function wishBoard() {
            return {
                wishes: [],
                newMsg: '',
                async init() {
                    const response = await fetch(`/invitation/${this.slug}/${this.token}/wishes`);
                    this.wishes = await response.json();
                    this.wishes.forEach(w => w.liked = false);
                },
                async submitWish() {
                    if (!this.newMsg.trim()) return;
                    const token = document.querySelector('meta[name="csrf-token"]').content;
                    const response = await fetch(`/invitation/${this.slug}/${this.token}/wishes`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
                        body: JSON.stringify({ message: this.newMsg })
                    });
                    if (response.ok) {
                        const newWish = await response.json();
                        this.wishes.unshift({...newWish.wish, liked: false});
                        this.newMsg = '';
                    }
                }
            }
        }
                // Script untuk Animasi Reveal saat Scroll
        document.addEventListener('DOMContentLoaded', () => {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                    }
                });
            }, { threshold: 0.15 });

            // Pilih semua section yang ada di dalam main content
            document.querySelectorAll('section').forEach(section => {
                section.classList.add('reveal');
                observer.observe(section);
            });
        });
    </script>
</body>
</html>
