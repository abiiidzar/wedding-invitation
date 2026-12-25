<?php

namespace Tests\Feature;

use App\Models\Couple;
use App\Models\Event;
use App\Models\Gift;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\Music;
use App\View\InvitationTemplateData;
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

    public function test_both_views_show_only_complete_active_gifts_and_their_configured_qr_images(): void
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
        $views = ['templates.minang-premium.index', 'front.invitation.show'];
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
            $this->assertSame($public, str_contains($html, '@click="toggleMusic()"'));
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
