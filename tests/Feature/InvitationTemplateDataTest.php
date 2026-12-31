<?php

namespace Tests\Feature;

use App\Models\Couple;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\Gift;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\Music;
use App\Models\Story;
use App\View\InvitationDemoData;
use App\View\InvitationTemplateData;
use App\View\InvitationTemplateResolver;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Js;
use Tests\TestCase;

class InvitationTemplateDataTest extends TestCase
{
    private function invitation(): Invitation
    {
        $invitation = new Invitation(['slug' => 'contoh']);
        $invitation->setRelation('couple', null)->setRelation('theme', null);
        foreach (['events', 'stories', 'galleries', 'gifts', 'musics', 'settings'] as $relation) {
            $invitation->setRelation($relation, new Collection);
        }

        return $invitation;
    }

    public function test_elegant_white_renders_its_own_layout_and_optional_music(): void
    {
        $this->withoutVite();
        $view = app(InvitationTemplateResolver::class)->resolve('elegant-white', allowLegacy: false);
        $this->assertSame('templates.elegant-white.index', $view);
        $invitation = $this->invitation();
        $html = view($view, InvitationTemplateData::make($invitation, null))->render();
        $this->assertStringContainsString('<title>Undangan Pernikahan</title>', $html);
        $this->assertStringContainsString('<strong>Tamu Undangan</strong>', $html);
        $this->assertStringNotContainsString('<time', $html);
        $this->assertStringNotContainsString('class="letter-portrait"', $html);
        $this->assertStringNotContainsString('class="letter-hero-photo"', $html);
        $this->assertMatchesRegularExpression('/id="hero-title">\s*Undangan Pernikahan\s*<\/h1>/', $html);
        $this->assertStringNotContainsString('<audio', $html);
        $this->assertStringNotContainsString('themes/minang-premium/', $html);
        foreach (['css/style.css', 'js/script.js', 'ornaments/blossom.svg'] as $file) {
            $path = 'themes/elegant-white/'.$file;
            $this->assertSame(1, substr_count($html, asset($path).'?v='.hash_file('xxh3', public_path($path))));
        }

        $invitation->title = 'Ali & Ayu <contoh>';
        $invitation->musics->push(new Music(['file_path' => 'https://example.test/song.mp3']));
        $data = InvitationTemplateData::make($invitation, new Guest(['name' => "Ma'ruf"]));
        $html = view($view, $data)->render();
        $this->assertStringContainsString('<title>Ali &amp; Ayu &lt;contoh&gt;</title>', $html);
        $this->assertStringContainsString('withMusic('.Js::from($data['invitationConfig']).')', $html);
        $this->assertSame(1, substr_count($html, '<audio '));
        $this->assertStringContainsString('preload="none"', $html);
        $this->assertStringContainsString('src="https://example.test/song.mp3"', $html);
        $this->assertSame(1, substr_count($html, '@click="changePlayback()"'));
        $this->assertStringContainsString(":aria-label=\"musicPlaying ? 'Jeda musik' : 'Putar musik'\"", $html);
        $this->assertStringNotContainsString('autoplay', $html);

        $data['sections']['music'] = false;
        $this->assertStringNotContainsString('<audio', view($view, $data)->render());
    }

    public function test_elegant_white_has_one_decorative_layer_and_pause_control_in_each_mode(): void
    {
        $this->withoutVite();
        $invitation = $this->invitation();
        $invitation->id = 12345;
        $public = InvitationTemplateData::make($invitation, null);
        foreach ([
            InvitationDemoData::make('elegant-white'),
            ['mode' => 'preview'] + $public,
            InvitationTemplateData::make($invitation, new Guest(['name' => 'Simulasi'])),
            $public,
        ] as $data) {
            $html = view('templates.elegant-white.index', $data)->render();
            $this->assertSame(1, substr_count($html, 'class="letter-breeze" aria-hidden="true"'));
            $this->assertSame(1, substr_count($html, 'class="letter-motion"'));
            $this->assertSame(1, substr_count($html, 'class="letter-envelope" x-ref="envelope" aria-hidden="true"'));
            foreach (['back', 'paper', 'front', 'flap'] as $part) {
                $this->assertSame(1, substr_count($html, 'class="letter-envelope-'.$part.'"'));
            }
            $this->assertStringNotContainsString('themes/minang-premium/', $html);
        }
    }

    public function test_elegant_white_cover_personalizes_names_date_and_visible_photos(): void
    {
        $this->withoutVite();
        $invitation = $this->invitation();
        $invitation->setRelation('couple', new Couple([
            'groom_name' => 'Nama Lengkap', 'groom_nickname' => 'Éko', 'bride_name' => 'Ayu',
            'cover_image' => 'covers/pair.jpg',
        ]));
        $invitation->events->push(new Event(['date' => '2027-01-01']), new Event(['date' => '2027-12-12', 'is_main' => true]));
        $photo = ['is_visible' => true, 'type' => 'photo', 'is_cover' => true];
        $invitation->galleries->push(
            new Gallery(['file_path' => 'hidden.jpg', 'is_visible' => false] + $photo),
            new Gallery(['file_path' => 'video.mp4', 'type' => 'video'] + $photo),
            new Gallery(['file_path' => ' '] + $photo),
            new Gallery(['file_path' => 'gallery.jpg'] + $photo),
        );
        $data = InvitationTemplateData::make($invitation, new Guest(['name' => 'Keluarga <Ali> & Ayu']));
        $render = fn (array $data) => view('templates.elegant-white.index', $data)->render();
        $html = $render($data);
        $this->assertStringContainsString('É &amp; A', $html);
        $this->assertStringContainsString('Éko <span>&amp;</span> Ayu', $html);
        $this->assertStringContainsString('Keluarga &lt;Ali&gt; &amp; Ayu', $html);
        $this->assertStringContainsString('datetime="2027-12-12">Minggu, 12 Desember 2027', $html);
        $this->assertStringContainsString('data-icon="mail"', $html);
        $this->assertStringContainsString('images/sprig.svg?v=', $html);
        $this->assertStringContainsString(asset('storage/covers/pair.jpg'), $html);
        $invitation->couple->cover_image = 'https://example.test/pair.jpg?a=1&b=2';
        $this->assertStringContainsString('src="https://example.test/pair.jpg?a=1&amp;b=2"', $render($data));
        $invitation->couple->cover_image = null;
        $this->assertStringContainsString(asset('storage/gallery.jpg'), $render($data));
        $data['sections']['gallery'] = false;
        $html = $render($data);
        $this->assertStringNotContainsString('class="letter-portrait"', $html);
        $this->assertStringNotContainsString('class="letter-hero-photo"', $html);
    }

    public function test_elegant_white_hero_keeps_the_main_summary_when_details_are_disabled(): void
    {
        $this->withoutVite();
        $invitation = $this->invitation();
        $invitation->setRelation('couple', new Couple(['groom_nickname' => 'Ali', 'bride_name' => 'Ayu']));
        $invitation->events->push(new Event(['date' => '2027-01-01', 'location' => 'Jakarta']),
            new Event(['date' => '2027-12-12', 'location' => 'Gedung A & B', 'is_main' => true]));
        $invitation->galleries->push(new Gallery([
            'file_path' => 'pair.jpg', 'type' => 'photo', 'is_visible' => true, 'is_cover' => true,
        ]));
        $data = InvitationTemplateData::make($invitation, new Guest(['name' => 'Simulasi']));
        $render = fn (array $data) => view('templates.elegant-white.index', $data)->render();
        $html = $render($data);
        $this->assertSame(1, substr_count($html, 'id="hero"'));
        $this->assertMatchesRegularExpression('/id="hero-title">\s*Ali <span>&amp;<\/span> Ayu.*Minggu, 12 Desember 2027.*Gedung A &amp; B.*Detail Acara.*RSVP.*letter-hero-photo.*pair.jpg/s', $html);
        $this->assertStringNotContainsString('Jakarta', substr($html, 0, strpos($html, '<section id="events"')));
        $data['sections']['events'] = false;
        $html = $render($data);
        $this->assertStringContainsString('Gedung A &amp; B', $html);
        $this->assertStringContainsString('12 Desember 2027', $html);
        $this->assertStringNotContainsString('href="#events"', $html);
        $this->assertStringContainsString('href="#rsvp"', $html);
        $data['sections']['rsvp'] = false;
        $this->assertStringNotContainsString('href="#rsvp"', $render($data));
    }

    public function test_elegant_white_only_renders_the_couples_quote_as_text_after_the_hero(): void
    {
        $this->withoutVite();
        $invitation = $this->invitation();
        $render = fn () => view('templates.elegant-white.index', InvitationTemplateData::make($invitation, null))->render();

        foreach ([null, new Couple, new Couple(['quote' => " \n\t "])] as $couple) {
            $invitation->setRelation('couple', $couple);
            $html = $render();
            $this->assertStringNotContainsString('id="quote"', $html);
            $this->assertStringNotContainsString('<blockquote', $html);
        }

        $quote = "Kita & perjalanan ini.\n\n<em>Selamanya</em> \u{1F90D}\n".str_repeat('Bersama', 100);
        $invitation->couple->quote = $quote;
        $html = $render();
        $this->assertSame(1, substr_count($html, '<blockquote'));
        $this->assertStringContainsString('<blockquote dir="auto">'.e($quote).'</blockquote>', $html);
        $this->assertMatchesRegularExpression('/id="hero".*id="quote".*images\/sprig\.svg\?v=/s', $html);
    }

    public function test_elegant_white_profiles_use_full_names_and_only_supplied_photos_and_parents(): void
    {
        $this->withoutVite();
        $invitation = $this->invitation();
        $render = fn () => view('templates.elegant-white.index', InvitationTemplateData::make($invitation, null))->render();
        $this->assertStringNotContainsString('id="couple"', $render());
        $couple = new Couple(['quote' => 'Bersama', 'groom_name' => ' ']);
        $invitation->setRelation('couple', $couple);
        $this->assertStringNotContainsString('id="couple"', $render());

        $couple->fill(['groom_nickname' => 'Ali', 'groom_photo' => ' ', 'groom_parents' => ' ']);
        $html = $render();
        $this->assertStringContainsString('dir="auto">Ali</h2>', $html);
        $this->assertStringNotContainsString('id="bride-name"', $html);
        $this->assertStringNotContainsString('Putra dari', $html);
        $this->assertStringNotContainsString('unsplash.com', $html);
        $this->assertStringNotContainsString('alt="Foto ', $html);

        $couple->fill([
            'groom_name' => 'Ali <Akbar>', 'groom_photo' => 'couples/ali.jpg',
            'groom_parents' => 'Bapak A & Ibu B', 'bride_name' => 'Ayu Putri', 'bride_nickname' => 'Ayu',
            'bride_photo' => 'https://example.test/ayu.jpg?a=1&b=2',
        ]);
        $html = $render();
        $this->assertMatchesRegularExpression('/id="quote".*id="couple".*Ali &lt;Akbar&gt;<\/h2>.*Putra dari.*Bapak A &amp; Ibu B.*Ayu Putri<\/h2>/s', $html);
        $this->assertStringContainsString('src="'.asset('storage/couples/ali.jpg').'"', $html);
        $this->assertStringContainsString('src="https://example.test/ayu.jpg?a=1&amp;b=2"', $html);
        $this->assertStringNotContainsString('Putri dari', $html);
        $couple->bride_photo = null;
        $couple->bride_parents = 'Ibu C';
        $html = $render();
        $this->assertStringContainsString('Putri dari', $html);
        $this->assertSame(1, substr_count($html, 'alt="Foto '));
        $this->assertStringNotContainsString('unsplash.com', $html);

        $invitation->settings->push(new \App\Models\Setting(['key' => 'show_couple', 'value' => false]));
        $html = $render();
        $this->assertStringNotContainsString('id="couple"', $html);
        $this->assertStringContainsString('id="quote"', $html);
        $this->assertStringContainsString('Ali <span>&amp;</span> Ayu', $html);
    }

    public function test_elegant_white_countdown_requires_a_couple_and_a_complete_enabled_schedule(): void
    {
        $this->withoutVite();
        $invitation = $this->invitation();
        $render = fn () => view('templates.elegant-white.index', InvitationTemplateData::make($invitation, null))->render();
        $event = new Event(['date' => '2027-12-12', 'is_main' => true, 'timezone' => 'Asia/Makassar']);
        $invitation->events->push(new Event(['date' => '2027-12-01', 'time_start' => '09:00:00']), $event);
        $invitation->setRelation('couple', new Couple(['groom_name' => 'Ali', 'bride_name' => 'Ayu']));
        $this->assertStringNotContainsString('id="countdown"', $render());

        $event->time_start = '10:15:00';
        $html = $render();
        $this->assertStringContainsString('2027-12-12T10:15:00+08:00', $html);
        $this->assertSame(1, substr_count($html, 'x-data="countdown(targetDate)"'));
        $this->assertLessThan(strpos($html, 'id="countdown"'), strpos($html, 'id="couple"'));
        $this->assertStringContainsString('role="timer"', $html);

        $invitation->setRelation('couple', null);
        $this->assertStringNotContainsString('id="countdown"', $render());
        $invitation->setRelation('couple', new Couple(['groom_name' => 'Ali']));
        $invitation->settings->push(new \App\Models\Setting(['key' => 'show_countdown', 'value' => false]));
        $html = $render();
        $this->assertStringNotContainsString('id="countdown"', $html);
        $this->assertStringContainsString('12 Desember 2027', $html);
    }

    public function test_elegant_white_events_render_the_schedule_maps_and_calendar_per_event(): void
    {
        $this->withoutVite();
        $invitation = $this->invitation();
        $render = fn () => view('templates.elegant-white.index', InvitationTemplateData::make($invitation, null))->render();
        $this->assertStringNotContainsString('id="events"', $render());

        $invitation->events->push(
            new Event(['name' => 'Akad <Nikah>', 'date' => '2027-12-12', 'time_start' => '08:30:00', 'time_end' => '10:00:00',
                'timezone' => 'Asia/Jakarta', 'location' => 'Gedung & Taman', 'location_detail' => 'Jalan Mawar 8',
                'maps_url' => 'https://www.google.com/maps?q=Gedung%20Taman&hl=id']),
            new Event(['name' => 'Resepsi', 'type' => 'resepsi', 'date' => '2027-12-13', 'time_start' => '18:00:00',
                'location' => 'Aula Barat']),
        );
        $html = $render();
        $events = substr($html, strpos($html, '<section id="events"'));
        foreach (['Rangkaian Acara', 'Akad &lt;Nikah&gt;', '12 Desember 2027', '08:30', '10:00', 'Gedung &amp; Taman',
            'Jalan Mawar 8', 'Resepsi', '13 Desember 2027'] as $text) {
            $this->assertStringContainsString($text, $events);
        }
        $this->assertLessThan(strpos($events, 'Resepsi'), strpos($events, 'Akad &lt;Nikah&gt;'));
        $this->assertStringContainsString('href="https://www.google.com/maps?q=Gedung%20Taman&amp;hl=id"', $html);
        $this->assertSame(2, substr_count($html, 'https://calendar.google.com/calendar/render?'));
        $this->assertSame(2, substr_count($html, 'data:text/calendar;charset=utf-8;base64,'));
        $this->assertSame(1, substr_count($html, 'Durasi kalender: 1 jam (perkiraan).'));
        $this->assertStringContainsString('aria-controls="event-calendar-0"', $html);
        $this->assertStringContainsString(':aria-expanded="calendarOpen"', $html);

        $invitation->settings->push(new \App\Models\Setting(['key' => 'show_events', 'value' => false]));
        $html = $render();
        $this->assertStringNotContainsString('id="events"', $html);
        $this->assertStringContainsString('Gedung &amp; Taman', $html);
        $this->assertStringContainsString('12 Desember 2027', $html);
    }

    public function test_saved_pin_takes_priority_and_is_only_rendered_inside_the_map_toggle(): void
    {
        $this->withoutVite();
        $invitation = $this->invitation();
        $invitation->events->push(new Event(['name' => 'Akad', 'date' => '2028-01-01', 'time_start' => '10:00',
            'location' => 'Aula', 'latitude' => -0.95, 'longitude' => 100.35, 'maps_url' => 'https://maps.app.goo.gl/old']));
        foreach (['minang-premium', 'elegant-white'] as $slug) {
            $html = view("templates.$slug.index", InvitationTemplateData::make($invitation, null))->render();
            $this->assertStringContainsString('href="https://www.google.com/maps?q=-0.950000,100.350000"', $html);
            $this->assertSame(1, substr_count($html, 'x-data="eventPin('));
            $this->assertMatchesRegularExpression('~<template x-if="mapOpen">\s*<div x-data="eventPin\([^"<>]*\[-0\.95,100\.35\][^"<>]*, false\)"~', $html);
            $this->assertStringNotContainsString('Jika peta tidak tampil', $html);
        }
    }

    public function test_both_templates_only_create_map_frames_after_the_event_control_is_clicked(): void
    {
        $this->withoutVite();
        $invitation = $this->invitation();
        $invitation->id = 12345;
        foreach ([
            ['name' => 'Akad', 'maps_url' => 'https://maps.app.goo.gl/synthetic', 'location' => 'Aula Timur'],
            ['name' => 'Resepsi', 'maps_url' => 'https://www.google.com/maps?q=-0.9,100.3', 'location' => 'Aula Barat'],
            ['name' => 'URL tidak valid', 'maps_url' => 'javascript:alert(1)', 'location' => 'Alamat tetap terlihat'],
            ['name' => 'Tanpa peta', 'maps_url' => null, 'location' => 'Halaman Rumah'],
        ] as $event) {
            $invitation->events->push(new Event($event + ['date' => '2027-12-12', 'time_start' => '08:00',
                'location_detail' => 'Jalan Uji', 'maps_embed' => '<iframe src="https://evil.test"></iframe>']));
        }
        foreach (['minang-premium', 'elegant-white'] as $slug) {
            foreach (['demo', 'preview', 'guest', 'public'] as $mode) {
                $data = InvitationTemplateData::make($invitation, $mode === 'guest' ? new Guest(['name' => 'Simulasi']) : null);
                $html = view("templates.$slug.index", ['mode' => $mode] + $data)->render();
                $dom = new \DOMDocument;
                @$dom->loadHTML('<?xml encoding="utf-8" ?>'.$html);
                $xpath = new \DOMXPath($dom);
                $this->assertSame(2, $xpath->query('//section[@id="events"]//a[normalize-space(.)="Buka Google Maps"]')->length);
                $this->assertSame(2, $xpath->query('//section[@id="events"]//template[@x-if="mapOpen"]/iframe')->length);
                $this->assertSame(0, $xpath->query('//section[@id="events"]//iframe[not(ancestor::template)]')->length);
                $this->assertSame(2, substr_count($html, 'x-data="{ mapOpen: false }"'));
                $this->assertSame(1, substr_count($html, 'aria-controls="'.($slug === 'elegant-white' ? 'letter' : 'minang').'-map-0"'));
                $this->assertStringNotContainsString('Pratinjau berdasarkan nama tempat dan alamat.', $html);
                $this->assertStringContainsString('Alamat tetap terlihat', $html);
                $this->assertStringNotContainsString('src="https://evil.test', $html);
                $this->assertStringNotContainsString('href="javascript:', $html);
                foreach ($xpath->query('//section[@id="events"]//iframe') as $frame) {
                    $src = $frame->getAttribute('src');
                    if (str_starts_with($src, '/maps/embed?')) {
                        parse_str(parse_url($src, PHP_URL_QUERY), $query);
                        $this->assertSame('https://maps.app.goo.gl/synthetic', $query['url']);
                        $this->assertArrayHasKey('signature', $query);
                    } else {
                        $this->assertSame('https://www.google.com/maps?q=-0.9%2C100.3&output=embed', $src);
                    }
                    $this->assertNotSame('', $frame->getAttribute('title'));
                    $this->assertSame('no-referrer', $frame->getAttribute('referrerpolicy'));
                }
            }
        }
    }

    public function test_elegant_white_stories_render_optional_dates_locations_and_customer_photos(): void
    {
        $this->withoutVite();
        $invitation = $this->invitation();
        $render = fn () => view('templates.elegant-white.index', InvitationTemplateData::make($invitation, null))->render();
        $this->assertStringNotContainsString('id="timeline"', $render());

        $invitation->events->push(new Event(['date' => '2027-12-12']));
        $invitation->stories->push(
            new Story(['title' => 'Awal <Pertemuan>', 'description' => "Kami bertemu & berbincang.\nMenjadi dekat.",
                'date' => '2022-05-01', 'location' => 'Padang & Bukittinggi', 'photo' => 'stories/awal.jpg']),
            new Story(['title' => 'Satu langkah', 'description' => 'Kami memilih berjalan bersama.',
                'date' => null, 'location' => null, 'photo' => 'https://example.test/lamaran.jpg?a=1&b=2']),
            new Story(['title' => 'Tanpa foto', 'description' => null]),
        );
        $html = $render();
        $this->assertMatchesRegularExpression('/id="events".*id="timeline"/s', $html);
        $stories = substr($html, strpos($html, '<section id="timeline"'));
        foreach (['Cerita Kami', 'Awal &lt;Pertemuan&gt;', 'Mei 2022', 'Padang &amp; Bukittinggi',
            "Kami bertemu &amp; berbincang.\nMenjadi dekat.", 'Satu langkah', 'Kami memilih berjalan bersama.', 'Tanpa foto'] as $text) {
            $this->assertStringContainsString($text, $stories);
        }
        $this->assertStringNotContainsString('images.unsplash.com', $stories);
        $this->assertStringContainsString('src="'.asset('storage/stories/awal.jpg').'"', $stories);
        $this->assertStringContainsString('src="https://example.test/lamaran.jpg?a=1&amp;b=2"', $stories);
        $this->assertSame(2, substr_count($stories, 'loading="lazy"'));
        $this->assertSame(1, substr_count($stories, '<time '));

        $invitation->settings->push(new \App\Models\Setting(['key' => 'show_timeline', 'value' => false]));
        $this->assertStringNotContainsString('id="timeline"', $render());
    }

    public function test_elegant_white_album_filters_photos_and_respects_settings(): void
    {
        $this->withoutVite();
        $i = $this->invitation();
        $render = fn () => view('templates.elegant-white.index', InvitationTemplateData::make($i, null))->render();
        $i->galleries->push(new Gallery(['file_path' => 'hidden.jpg', 'type' => 'photo', 'is_visible' => false]),
            new Gallery(['file_path' => 'video.mp4', 'type' => 'video', 'is_visible' => true]),
            new Gallery(['file_path' => ' ', 'type' => 'photo', 'is_visible' => true]));
        $this->assertStringNotContainsString('id="gallery"', $render());
        $i->galleries->push(new Gallery(['file_path' => 'album.jpg', 'type' => 'photo', 'is_visible' => true, 'caption' => 'A & B']));
        $html = $render();
        $this->assertSame(1, substr_count($html, '<figure>'));
        $this->assertStringContainsString('<figcaption>A &amp; B</figcaption>', $html);
        $this->assertStringContainsString(asset('storage/album.jpg'), $html);
        $i->settings->push(new \App\Models\Setting(['key' => 'show_gallery', 'value' => false]));
        $this->assertStringNotContainsString('album.jpg', $render());
    }

    public function test_elegant_white_guest_forms_respect_token_status_and_independent_settings(): void
    {
        $this->withoutVite();
        $i = $this->invitation();
        $render = fn ($guest) => view('templates.elegant-white.index', InvitationTemplateData::make($i, $guest))->render();
        $this->assertStringNotContainsString('<form', $render(null));
        $guest = new Guest(['name' => 'Ali & Ayu']);
        $guest->token = 'sample';
        $html = $render($guest);
        $this->assertStringContainsString('rsvpForm(false)', $html);
        $this->assertStringContainsString('5 orang', $html);
        $this->assertStringContainsString('wishBoard(slug, token)', $html);
        $this->assertStringContainsString('Ucapan dari Ali &amp; Ayu', $html);
        $guest->status = 'rsvped';
        $i->settings->push(new \App\Models\Setting(['key' => 'allow_wishes', 'value' => false]));
        $html = $render($guest);
        $this->assertStringContainsString('rsvpForm(true)', $html);
        $this->assertStringNotContainsString('id="wishes"', $html);
        $i->settings->pop();
        $i->settings->push(new \App\Models\Setting(['key' => 'allow_rsvp', 'value' => false]));
        $html = $render($guest);
        $this->assertStringNotContainsString('id="rsvp"', $html);
        $this->assertStringNotContainsString('href="#rsvp"', $html);
        $this->assertStringContainsString('id="wishes"', $html);
    }

    public function test_elegant_white_closing_uses_the_couple_and_active_destinations(): void
    {
        $this->withoutVite();
        $i = $this->invitation();
        $footer = fn () => strstr(view('templates.elegant-white.index', InvitationTemplateData::make($i, null))->render(), '<footer');
        $html = $footer();
        $this->assertStringContainsString('href="#hero"', $html);
        $this->assertStringNotContainsString('letter-signature', $html);
        $this->assertStringNotContainsString('href="#events"', $html);
        $i->setRelation('couple', new Couple(['groom_name' => 'Ali', 'bride_name' => 'Ayu']));
        $i->settings->push(new \App\Models\Setting(['key' => 'allow_wishes', 'value' => false]));
        $html = $footer();
        $this->assertStringContainsString('Ali &amp; Ayu', $html);
        $this->assertStringNotContainsString('href="#wishes"', $html);
    }

    public function test_both_views_render_without_optional_data_or_a_fake_countdown(): void
    {
        $this->withoutVite();
        $data = InvitationTemplateData::make($this->invitation(), null);
        $this->assertSame('public', $data['mode']);
        $this->assertNull($data['invitationConfig']['targetDate']);
        $this->assertSame('Tamu Undangan', $data['invitationConfig']['guestName']);

        foreach (['templates.minang-premium.index', 'front.invitation.show'] as $view) {
            $html = view($view, $data)->render();
            $this->assertStringNotContainsString('x-data="countdown(targetDate)"', $html);
            $this->assertStringNotContainsString('String(seconds).padStart', $html);
            $this->assertStringNotContainsString('id="gift"', $html);
            $this->assertStringNotContainsString('id="gallery"', $html);
            $this->assertStringNotContainsString('<audio', $html);
            $this->assertStringNotContainsString('@click="toggleMusic()"', $html);
        }
    }

    public function test_invitation_views_show_only_complete_active_gifts_and_their_configured_qr_images(): void
    {
        $this->withoutVite();
        $invitation = $this->invitation();
        $account = ['bank_name' => 'Bank Satu', 'account_number' => '001234', 'account_holder' => 'Ali & Ayu', 'is_active' => true];
        $invitation->gifts->push(
            new Gift(['is_active' => false, 'account_number' => '998877', 'qr_image' => 'hidden.png'] + $account),
            new Gift(['account_number' => '  '] + $account),
            new Gift(['bank_name' => ''] + $account),
            new Gift(['account_holder' => null] + $account),
        );
        $views = ['templates.minang-premium.index', 'front.invitation.show', 'templates.elegant-white.index'];
        foreach ($views as $view) {
            $html = view($view, InvitationTemplateData::make($invitation, null))->render();
            $this->assertStringNotContainsString('id="gift"', $html);
        }

        $invitation->gifts->push(new Gift($account), new Gift([
            'bank_name' => 'Bank Dua', 'account_number' => '005678', 'account_holder' => 'Ayu', 'qr_image' => 'gifts/ayu.png',
        ] + $account));
        foreach ($views as $view) {
            $guest = $view === 'front.invitation.show' ? null : new Guest(['name' => 'Simulasi']);
            $html = view($view, InvitationTemplateData::make($invitation, $guest))->render();
            $this->assertSame(2, substr_count($html, 'Transfer Bank'));
            $this->assertSame(2, substr_count($html, 'x-data="copyAccount()"'));
            $this->assertSame(2, substr_count($html, 'x-ref="accountNumber"'));
            $this->assertSame(2, substr_count($html, '@click="copyNumber($refs.accountNumber.textContent)"'));
            $this->assertSame(2, substr_count($html, ':hidden="!copyFailed"'));
            $this->assertStringNotContainsString('navigator.clipboard.writeText', $html);
            $this->assertMatchesRegularExpression('/Bank Satu.*001234.*Ali &amp; Ayu.*Bank Dua.*005678/s', $html);
            $this->assertStringNotContainsString('998877', $html);
            $this->assertStringNotContainsString('hidden.png', $html);
            $this->assertStringNotContainsString('QR_code_for_mobile_English_Wikipedia', $html);
            $this->assertSame(1, substr_count($html, 'alt="Kode QR '));
            $this->assertStringContainsString('src="'.asset('storage/gifts/ayu.png').'" alt="Kode QR Ayu"', $html);
        }
        $this->assertCount(6, $invitation->gifts);
    }

    public function test_music_is_shared_but_each_view_keeps_its_playback_policy(): void
    {
        $this->withoutVite();
        $invitation = $this->invitation();
        $invitation->musics->push(new Music(['file_path' => 'https://example.test/first.mp3']),
            new Music(['file_path' => 'music/second.mp3']));

        foreach (['templates.minang-premium.index', 'front.invitation.show'] as $view) {
            $public = $view === 'front.invitation.show';
            $data = InvitationTemplateData::make($invitation, $public ? null : new Guest(['name' => 'Simulasi']));
            $html = view($view, $data)->render();
            $this->assertStringContainsString('x-data="withMusic(invitationApp(', $html);
            if ($public) {
                $this->assertStringContainsString('this.playMusic();', $html);
            } else {
                $this->assertStringContainsString('themes/minang-premium/js/script.js?v=', $html);
                $this->assertStringContainsString('this.playMusic();', file_get_contents(public_path('themes/minang-premium/js/script.js')));
            }
            $this->assertSame(1, substr_count($html, '<audio '));
            $this->assertStringContainsString('x-ref="audio" x-init="initMusic($el)" loop', $html);
            $this->assertStringContainsString('src="https://example.test/first.mp3"', $html);
            $this->assertStringNotContainsString('second.mp3', $html);
            $this->assertSame($public, str_contains($html, 'loop autoplay'));
            $this->assertSame(1, substr_count($html, '@click="toggleMusic()"'));
            if (! $public) {
                $this->assertStringContainsString(":aria-label=\"musicPlaying ? 'Jeda musik' : 'Putar musik'\"", $html);
                $this->assertStringContainsString('@click="effectsPaused = !effectsPaused"', $html);
            }
        }
    }

    public function test_both_views_use_the_main_event_and_its_local_start_time(): void
    {
        $this->withoutVite();
        $invitation = $this->invitation();
        $invitation->setRelation('couple', new Couple(['groom_nickname' => 'Ali', 'bride_nickname' => 'Ayu']));
        $first = new Event(['date' => '2027-05-01', 'time_start' => '08:00:00', 'location' => 'Jakarta']);
        $invitation->events->push($first);
        $this->assertSame($first, InvitationTemplateData::make($invitation, null)['mainEvent']);
        $invitation->events->push(new Event([
            'date' => '2027-05-02', 'time_start' => '10:15:00', 'timezone' => 'Asia/Makassar',
            'location' => 'Denpasar', 'is_main' => true, 'type' => 'resepsi',
        ]));
        $guest = new Guest(['name' => "Ma'ruf"]);
        $data = InvitationTemplateData::make($invitation, $guest);
        $this->assertSame('guest', $data['mode']);
        $this->assertSame("Ma'ruf", $data['invitationConfig']['guestName']);
        $this->assertSame('2027-05-02T10:15:00+08:00', $data['invitationConfig']['targetDate']);

        foreach (['templates.minang-premium.index', 'front.invitation.show'] as $view) {
            $html = view($view, $data)->render();
            $this->assertStringContainsString('02 May 2027 · Denpasar', $html);
            $this->assertStringContainsString('2027-05-02T10:15:00+08:00', $html);
            $this->assertSame(1, substr_count($html, 'x-data="countdown(targetDate)"'));
            $this->assertStringNotContainsString('function countdown(', $html);
            foreach (['days', 'hours', 'minutes', 'seconds'] as $unit) {
                $this->assertSame(2, substr_count($html, "String($unit).padStart(2, '0')"));
            }
            $this->assertStringContainsString('invitationApp('.Js::from($data['invitationConfig']).')', $html);
        }
    }
}
