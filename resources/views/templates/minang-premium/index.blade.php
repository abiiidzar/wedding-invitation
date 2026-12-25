<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $couple = $invitation->couple;
        $groomNickname = filled($couple?->groom_nickname) ? $couple->groom_nickname : ($couple?->groom_name ?? 'Mempelai Pria');
        $brideNickname = filled($couple?->bride_nickname) ? $couple->bride_nickname : ($couple?->bride_name ?? 'Mempelai Wanita');
        $photos = $invitation->galleries->where('is_visible', true)->where('type', 'photo')
            ->filter(fn ($photo) => filled($photo->file_path));
        $sections['gallery'] = $sections['gallery'] && $photos->isNotEmpty();
        $coverImage = $couple?->cover_image;
        if (filled($coverImage)) {
            $coverImage = Str::startsWith($coverImage, ['https://', 'http://']) ? $coverImage : $couple->cover_image_url;
        } else {
            $coverImage = $sections['gallery'] ? $photos->firstWhere('is_cover', true)?->file_url : null;
        }
    @endphp
    <title>{{ filled($invitation->title) ? $invitation->title : "$groomNickname & $brideNickname Wedding" }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Fonts Premium -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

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
      x-data="withMusic(invitationApp(@js($invitationConfig)))">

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
    <div x-show="invitationOpen" x-transition.opacity.duration.1000ms @if($sections['heroCountdown']) x-data="countdown(targetDate)" @endif>
        @include('templates.minang-premium.sections.hero')
        @includeWhen($sections['couple'], 'templates.minang-premium.sections.couple-profile')
        @includeWhen($sections['timeline'], 'templates.minang-premium.sections.love-story')
        @includeWhen($sections['events'], 'templates.minang-premium.sections.event-info')
        @includeWhen($sections['countdown'], 'templates.minang-premium.sections.countdown')
        @includeWhen($sections['gallery'], 'templates.minang-premium.sections.gallery-masonry')
        @includeWhen($sections['gift'], 'templates.minang-premium.sections.wedding-gift')
        @includeWhen($sections['rsvp'], 'templates.minang-premium.sections.rsvp-form')
        @includeWhen($sections['wishes'], 'templates.minang-premium.sections.wish-board')
        @include('templates.minang-premium.sections.footer')
    </div>

    <!-- Floating Navigation -->
    @include('templates.minang-premium.sections.navigation')

    <!-- Audio Element (Jika ada musik) -->
    @if($sections['music'])
    <audio x-ref="audio" x-init="initMusic($el)" loop preload="none" src="{{ $invitation->musics->first()->file_url }}"></audio>
    @endif

    <!-- Script Khusus Template Ini -->
    <script src="{{ $themeAsset('js/script.js') }}"></script>
</body>
</html>
