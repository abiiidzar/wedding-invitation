<?php

namespace Tests\Feature;

use App\Models\Event;
use App\View\EventMap;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EventMapTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        Http::preventStrayRequests();
    }

    public function test_short_link_follows_the_saved_destination_only_when_the_frame_is_requested(): void
    {
        $short = 'https://maps.app.goo.gl/synthetic';
        Http::fake([$short => Http::response('', 302, [
            'Location' => 'https://www.google.com/maps/place/Pin/@-6,106,12z/data=!3d-0.95!4d100.35',
        ])]);
        $map = EventMap::make(new Event(['maps_url' => $short, 'location' => 'Not the pin']));
        Http::assertNothingSent();
        $this->get($map['embed'])->assertRedirect('https://www.google.com/maps?q=-0.95%2C100.35&output=embed');
        $this->get($map['embed'])->assertRedirect('https://www.google.com/maps?q=-0.95%2C100.35&output=embed');
        Http::assertSentCount(1);
    }

    public function test_relative_redirects_are_supported_without_using_short_link_query_parameters(): void
    {
        $short = 'https://goo.gl/maps/synthetic?q=Wrong';
        Http::fake([
            $short => Http::response('', 301, ['Location' => '/maps/next']),
            'https://goo.gl/maps/next' => Http::response('', 302, ['Location' => 'https://www.google.com/maps?q=-1,101']),
        ]);
        $this->get($this->signed($short))->assertRedirect('https://www.google.com/maps?q=-1%2C101&output=embed');
        Http::assertSentCount(2);
    }

    public function test_unsigned_or_tampered_requests_cannot_make_outbound_requests(): void
    {
        $this->get('/maps/embed?url=https://maps.app.goo.gl/synthetic')->assertForbidden();
        $this->get($this->signed('https://maps.app.goo.gl/synthetic').'changed')->assertForbidden();
        Http::assertNothingSent();
    }

    public function test_redirects_cannot_leave_the_approved_https_maps_hosts(): void
    {
        foreach (['http://www.google.com/maps?q=Pin', 'https://127.0.0.1/maps?q=Pin',
            'https://www.google.com.evil.test/maps?q=Pin', 'https://www.google.com/url?q=Pin',
            'https://user@www.google.com/maps?q=Pin', 'https://www.google.com:443/maps?q=Pin',
            '//www.google.com:443/maps?q=Pin', 'https://www.google.com/maps\\@evil.test/'] as $index => $target) {
            $short = 'https://maps.app.goo.gl/blocked'.$index;
            Http::fake([$short => Http::response('', 302, ['Location' => $target])]);
            $this->get($this->signed($short))->assertStatus(422)->assertSee('Buka Google Maps');
            Http::assertSentCount(1);
        }
    }

    public function test_unresolvable_or_timed_out_links_show_failure_instead_of_a_different_location(): void
    {
        foreach (['missing' => Http::response('', 404), 'timeout' => Http::failedConnection(),
            'camera' => Http::response('', 302, ['Location' => 'https://www.google.com/maps/place/Label/@-6,106,12z'])] as $key => $response) {
            $short = 'https://maps.app.goo.gl/'.$key;
            Http::fake([$short => $response, 'https://www.google.com/maps/place/Label/*' => Http::response('', 200)]);
            $this->get($this->signed($short))->assertStatus(422)->assertSee('tautan tersimpan');
            $this->get($this->signed($short))->assertStatus(422);
            Http::assertSentCount($key === 'camera' ? 2 : 1);
        }
    }

    public function test_redirect_loops_and_long_chains_are_bounded(): void
    {
        Http::fake([
            'https://maps.app.goo.gl/loop' => Http::response('', 302, ['Location' => '/loop']),
            'https://maps.app.goo.gl/hop*' => fn ($request) => Http::response('', 302, [
                'Location' => '/hop'.((int) substr($request->url(), strrpos($request->url(), 'hop') + 3) + 1),
            ]),
        ]);
        $this->get($this->signed('https://maps.app.goo.gl/loop'))->assertStatus(422);
        $this->get($this->signed('https://maps.app.goo.gl/hop0'))->assertStatus(422);
        Http::assertSentCount(5);
    }

    public function test_route_waypoints_are_not_mistaken_for_the_event_pin(): void
    {
        $url = 'https://www.google.com/maps/dir/Start/End/data=!3d-1!4d101!3d-2!4d102';
        Http::fake([$url => Http::response('', 200)]);
        $this->get($this->signed($url))->assertStatus(422);
        Http::assertSentCount(1);
    }

    public function test_map_resolution_is_rate_limited_even_for_valid_signed_links(): void
    {
        $url = $this->signed('https://www.google.com/maps?q=-1,101');
        for ($request = 0; $request < 30; $request++) {
            $this->get($url)->assertRedirect();
        }
        $this->get($url)->assertStatus(429)->assertHeader('Retry-After');
        Http::assertNothingSent();
    }

    private function signed(string $url): string
    {
        return URL::signedRoute('maps.embed', ['url' => $url], absolute: false);
    }
}
