<!DOCTYPE html>
<html lang="id" data-variant="{{ $previewVariant ?? $invitation->colorVariant() ?? 'ivory-champagne' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $title = filled($invitation->title) ? $invitation->title : 'Undangan Pernikahan';
        $couple = $invitation->couple;
        $isPreview = in_array($mode, ['demo', 'preview'], true);
        $groom = trim(filled($couple?->groom_nickname) ? $couple->groom_nickname : ($couple?->groom_name ?? ''));
        $bride = trim(filled($couple?->bride_nickname) ? $couple->bride_nickname : ($couple?->bride_name ?? ''));
        $eventDate = $mainEvent?->date?->copy()->locale('id');
        $photos = $sections['gallery'] ? $invitation->galleries->filter(fn ($photo) =>
            $photo->is_visible && $photo->type === 'photo' && filled($photo->file_path)) : collect();
        $coverImage = $couple?->cover_image;
        if (filled($coverImage)) {
            if (! Str::startsWith($coverImage, ['https://', 'http://'])) {
                $coverImage = $couple->cover_image_url;
            }
        } else {
            $coverImage = $photos->firstWhere('is_cover', true)?->file_url;
        }
        $themeAsset = static function (string $file): string {
            $path = 'themes/elegant-white/'.$file;
            return asset($path).'?v='.hash_file('xxh3', public_path($path));
        };
        $sprig = $themeAsset('images/sprig.svg');
    @endphp
    <title>{{ $title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600&amp;display=swap">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('front.invitation.theme-variables')
    <link rel="stylesheet" href="{{ $themeAsset('css/style.css') }}">
</head>
<body class="elegant-white" x-data="withMusic(@js($invitationConfig))">
    @includeWhen(isset($demoSlug), 'front.catalog.colors', ['slug' => $demoSlug ?? null, 'colors' => $demoColors ?? [], 'variant' => $previewVariant ?? null])
    <div x-data="letterInvitation">
        @include('templates.elegant-white.sections.cover')
        <main class="wedding-letter" id="letter-content" x-ref="content" tabindex="-1" hidden :hidden="!opened">
            @include('templates.elegant-white.sections.hero')
            @includeWhen($isPreview, 'front.invitation.preview-actions')
            @includeWhen($sections['music'], 'templates.elegant-white.sections.music-player')
            @includeWhen(filled($couple?->quote), 'templates.elegant-white.sections.quote')
            @includeWhen($sections['couple'] && ($groom !== '' || $bride !== ''), 'templates.elegant-white.sections.couple-profile')
            @includeWhen($sections['countdown'] && $invitationConfig['targetDate'], 'templates.elegant-white.sections.countdown')
            @includeWhen($sections['events'], 'templates.elegant-white.sections.events')
            @includeWhen($sections['timeline'], 'templates.elegant-white.sections.love-story')
            @includeWhen($photos->isNotEmpty(), 'templates.elegant-white.sections.gallery')
            @includeWhen($sections['gift'], 'templates.elegant-white.sections.wedding-gift')
            @if ($isPreview)
                @include('front.invitation.preview-responses', ['partClass' => 'letter-part', 'headingClass' => ''])
            @else
                @includeWhen($sections['rsvp'], 'templates.elegant-white.sections.rsvp-form')
                @includeWhen($sections['wishes'], 'templates.elegant-white.sections.wish-board')
            @endif
            @include('templates.elegant-white.sections.footer')
        </main>
    </div>
    <script src="{{ $themeAsset('js/script.js') }}"></script>
</body>
</html>
