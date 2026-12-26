<?php

namespace Tests\Feature;

use App\View\InvitationDemoData;
use App\View\InvitationTemplateResolver;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class InvitationDemoDataTest extends TestCase
{
    public function test_demo_is_fresh_and_consistent_without_a_guest(): void
    {
        $this->travelTo(now('Asia/Jakarta')->setDate(2030, 12, 31));
        $data = InvitationDemoData::make();
        $this->assertSame('demo', $data['mode']);
        $this->assertFalse($data['isPublic']);
        $this->assertNull($data['guest']);
        $this->assertNull($data['invitationConfig']['token']);
        $this->assertSame('Tamu Undangan', $data['invitationConfig']['guestName']);
        $this->assertSame('2031-04-05T09:00:00+07:00', $data['invitationConfig']['targetDate']);
        $this->assertSame([-1, -2], $data['invitation']->events->modelKeys());
        $this->assertFalse($data['invitation']->exists);
        $this->assertEmpty($data['giftsWithQr']);
        $this->assertFalse($data['sections']['music']);
        $second = InvitationDemoData::make();
        $this->assertSame($data['invitation']->toArray(), $second['invitation']->toArray());
        $data['invitation']->couple->groom_name = 'Perubahan lokal';
        $this->assertSame('Arga Pradana', $second['invitation']->couple->groom_name);
    }

    public function test_both_templates_render_the_same_demo_without_queries(): void
    {
        $this->withoutVite();
        DB::enableQueryLog();
        foreach (['minang-premium', 'elegant-white'] as $slug) {
            $view = app(InvitationTemplateResolver::class)->resolve($slug, allowLegacy: false);
            $html = view($view, InvitationDemoData::make())->render();
            foreach (['Arga Pradana', 'Laras Wulandari', 'Akad Nikah', 'Resepsi', 'Satu meja di tepi danau',
                'DEMO-XXXX', 'Tamu Undangan', "themes/$slug/css/style.css"] as $text) {
                $this->assertStringContainsString($text, $html);
            }
            foreach (['demo/danau.svg', 'demo/cincin.svg'] as $image) {
                $this->assertFileExists(public_path($image));
                $this->assertStringContainsString(asset($image), $html);
            }
            $this->assertStringNotContainsString('<audio', $html);
        }
        $this->assertSame([], DB::getQueryLog());
    }
}
