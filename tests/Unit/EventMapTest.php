<?php

namespace Tests\Unit;

use App\Models\Event;
use App\View\EventMap;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class EventMapTest extends TestCase
{
    public function test_google_links_preserve_the_destination_and_build_a_canonical_embed(): void
    {
        $url = 'https://www.google.com/maps/search/?api=1&query=-0.95%2C100.35';
        $map = EventMap::make(new Event(['maps_url' => $url]));
        $this->assertSame($url, $map['url']);
        $this->assertSame('https://www.google.com/maps?q=-0.95%2C100.35&output=embed', $map['embed']);
        Http::assertNothingSent();
    }

    public function test_short_links_wait_for_a_click_and_never_use_the_saved_address(): void
    {
        Http::preventStrayRequests();
        foreach (['https://maps.app.goo.gl/synthetic', 'https://goo.gl/maps/synthetic'] as $url) {
            $map = EventMap::make(new Event(['maps_url' => $url, 'location' => 'Aula', 'location_detail' => 'Jalan Uji 1']));
            $this->assertSame($url, $map['url']);
            parse_str(parse_url($map['embed'], PHP_URL_QUERY), $query);
            $this->assertSame($url, $query['url']);
            $this->assertArrayHasKey('signature', $query);
            $this->assertStringNotContainsString('Aula', $map['embed']);
            $this->assertStringNotContainsString('Jalan', $map['embed']);
        }
        Http::assertNothingSent();
    }

    public function test_embed_links_are_normalized_and_stale_embed_fields_cannot_override_the_saved_link(): void
    {
        $event = new Event(['maps_url' => 'https://www.google.com/maps/embed?pb=!1m2!2m1&guest=secret']);
        $map = EventMap::make($event);
        $this->assertSame('https://www.google.com/maps/embed?pb=%211m2%212m1', $map['embed']);
        $event->maps_url = 'https://www.google.com/maps?q=-0.9,100.3';
        foreach (['https://www.google.com/maps/embed?pb=old', '<iframe src="https://www.google.com/maps/embed?pb=x"></iframe>', 'https://evil.test/maps/embed?pb=x'] as $embed) {
            $event->maps_embed = $embed;
            $this->assertSame('https://www.google.com/maps?q=-0.9%2C100.3&output=embed', EventMap::make($event)['embed']);
        }
    }

    public function test_place_pin_is_used_instead_of_camera_coordinates_or_event_address(): void
    {
        $map = EventMap::make(new Event([
            'maps_url' => 'https://www.google.com/maps/place/Synthetic/@-6.1,106.1,12z/data=!4m2!3m1!3d-0.95!4d100.35',
            'location' => 'Different venue', 'location_detail' => 'Different address',
        ]));
        $this->assertSame('https://www.google.com/maps?q=-0.95%2C100.35&output=embed', $map['embed']);
        $map = EventMap::make(new Event(['maps_url' => 'https://www.google.com/maps/search/?api=1&query=Label&query_place_id=ChIJSynthetic']));
        $this->assertSame('https://www.google.com/maps?q=place_id%3AChIJSynthetic&output=embed', $map['embed']);
        $map = EventMap::make(new Event(['maps_url' => 'https://www.google.com/maps?cid=12345678901234567890']));
        $this->assertSame('https://www.google.com/maps?cid=12345678901234567890&output=embed', $map['embed']);
        $map = EventMap::make(new Event(['maps_url' => 'https://www.google.com/maps/place/Label/data=!4m2!3m1!1s0x123:0xffffffffffffffff?entry=gps']));
        $this->assertSame('https://www.google.com/maps?cid=18446744073709551615&output=embed', $map['embed']);
    }

    public function test_invalid_destinations_do_not_render_links_or_embeds(): void
    {
        foreach ([null, '', 'javascript:alert(1)', 'http://www.google.com/maps?q=test',
            'https://www.google.com.evil.test/maps?q=test', 'https://evil.test/maps',
            'https://www.google.com/url?q=https://evil.test', 'https://google.com@evil.test/maps',
            'https://evil@www.google.com/maps', 'https://www.google.com:443/maps',
            'https://goo.gl/redirect', 'https://www.google.com/maps\\@evil.test/'] as $url) {
            $this->assertSame(['url' => null, 'embed' => null], EventMap::make(new Event([
                'maps_url' => $url, 'location' => 'Alamat tetap ada', 'maps_embed' => 'https://www.google.com/maps/embed?pb=x',
            ])), (string) $url);
        }
    }
}
