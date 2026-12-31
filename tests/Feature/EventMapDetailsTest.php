<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class EventMapDetailsTest extends TestCase
{
    use RefreshDatabase;

    private Invitation $order;
    private User $owner;
    private User $admin;
    private string $endpoint;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Cache::flush();
        Http::preventStrayRequests();
        $this->owner = User::factory()->create(['role' => 'customer']);
        $this->admin = User::factory()->create(['role' => 'admin']);
        $theme = Theme::create(['name' => 'Simulasi', 'slug' => 'elegant-white', 'is_active' => true]);
        $this->order = $this->owner->invitations()->create([
            'theme_id' => $theme->id, 'title' => 'Simulasi', 'service_type' => 'self_service',
            'managed_by' => $this->admin->id, 'is_paid' => true, 'is_active' => true, 'max_guests' => 20,
            'published_at' => now(),
        ]);
        $this->endpoint = route('workspace.map-details', $this->order);
        $this->actingAs($this->owner);
    }

    public function test_short_link_reads_explicit_details_without_saving_or_unpublishing_the_invitation(): void
    {
        $url = 'https://maps.app.goo.gl/details';
        $target = 'https://www.google.com/maps/place/Aula+Uji/data=!3d-1!4d101';
        Http::fake([
            $url => Http::response('', 302, ['Location' => $target]),
            $target => $this->page(['@context' => 'https://schema.org', '@type' => 'EventVenue',
                'name' => 'Aula Uji', 'address' => ['@type' => 'PostalAddress',
                    'streetAddress' => 'Jalan Uji 1', 'addressLocality' => 'Padang',
                    'addressRegion' => 'Sumatera Barat', 'postalCode' => '25000', 'addressCountry' => 'ID']]),
        ]);
        $before = $this->order->fresh()->getAttributes();
        $this->postJson($this->endpoint, compact('url'))->assertOk()->assertExactJson([
            'location' => 'Aula Uji', 'location_detail' => 'Jalan Uji 1, Padang, Sumatera Barat, 25000, ID',
        ])->assertHeader('Cache-Control', 'no-store, private');
        $this->postJson($this->endpoint, compact('url'))->assertOk();
        Http::assertSentCount(2);
        $this->assertSame($before, $this->order->fresh()->getAttributes());
        $this->assertDatabaseCount('events', 0);
        $this->assertDatabaseCount('settings', 0);
    }

    public function test_available_place_name_is_returned_without_inventing_an_address_when_fetch_fails(): void
    {
        $url = 'https://www.google.com/maps/place/Gedung+Uji+%26+Taman/@-1,101,14z';
        Http::fake([$url => Http::failedConnection()]);
        $this->postJson($this->endpoint, compact('url'))->assertOk()->assertExactJson([
            'location' => 'Gedung Uji & Taman', 'location_detail' => null,
        ]);
    }

    public function test_queries_coordinates_and_ambiguous_results_are_not_guessed_as_a_name_or_address(): void
    {
        foreach (['https://www.google.com/maps?q=-1,101', 'https://www.google.com/maps?q=Aula',
            'https://www.google.com/maps/place/-1,101'] as $url) {
            Http::fake([$url => $this->page([
                ['name' => 'Tempat A', 'address' => 'Alamat A'],
                ['name' => 'Tempat B', 'address' => 'Alamat B'],
            ])]);
            $this->postJson($this->endpoint, compact('url'))->assertOk()->assertExactJson([
                'location' => null, 'location_detail' => null,
            ]);
        }
    }

    public function test_only_bounded_structured_metadata_is_read_and_returned_as_plain_text(): void
    {
        $url = 'https://www.google.com/maps/place/Aula';
        Http::fake([$url => $this->page(['@graph' => [
            ['name' => '<b>Aula</b>', 'address' => "Jalan Uji\nPadang"],
        ]])]);
        $this->postJson($this->endpoint, compact('url'))->assertOk()->assertExactJson([
            'location' => 'Aula', 'location_detail' => 'Jalan Uji Padang',
        ]);
        foreach (['oversize', 'malformed', 'not-html'] as $case) {
            $url = 'https://www.google.com/maps/place/'.$case;
            $body = match ($case) {
                'oversize' => str_repeat(' ', 262145).'<script type="application/ld+json">{"name":"Wrong","address":"Wrong"}</script>',
                'malformed' => '<script type="application/ld+json">{"name":</script>',
                default => '{"name":"Wrong","address":"Wrong"}',
            };
            Http::fake([$url => Http::response($body, 200, ['Content-Type' => $case === 'not-html' ? 'application/json' : 'text/html'])]);
            $this->postJson($this->endpoint, compact('url'))->assertOk()->assertExactJson([
                'location' => $case, 'location_detail' => null,
            ]);
        }
    }

    public function test_incomplete_candidates_still_make_metadata_ambiguous_and_cannot_replace_the_linked_place(): void
    {
        $url = 'https://www.google.com/maps/place/Venue+A';
        Http::fake([$url => $this->page([
            ['@type' => 'Place', 'name' => 'Venue A'],
            ['@type' => 'Place', 'name' => 'Venue B', 'address' => 'Alamat B'],
        ])]);
        $this->postJson($this->endpoint, compact('url'))->assertOk()->assertExactJson([
            'location' => 'Venue A', 'location_detail' => null,
        ]);
    }

    public function test_metadata_for_another_place_cannot_override_the_place_named_in_the_link(): void
    {
        $url = 'https://www.google.com/maps/place/Venue+A';
        Http::fake([$url => $this->page(['@type' => 'Place', 'name' => 'Venue B', 'address' => 'Alamat B'])]);
        $this->postJson($this->endpoint, compact('url'))->assertOk()->assertExactJson([
            'location' => 'Venue A', 'location_detail' => null,
        ]);
    }

    public function test_unambiguous_name_only_metadata_is_kept_when_a_cid_link_has_no_place_label(): void
    {
        $url = 'https://www.google.com/maps?cid=12345';
        Http::fake([$url => $this->page(['@type' => 'Place', 'name' => 'Venue A'])]);
        $this->postJson($this->endpoint, compact('url'))->assertOk()->assertExactJson([
            'location' => 'Venue A', 'location_detail' => null,
        ]);
    }

    public function test_address_only_place_does_not_take_the_website_name(): void
    {
        $url = 'https://www.google.com/maps?cid=789';
        Http::fake([$url => $this->page(['@graph' => [
            ['@type' => 'WebSite', 'name' => 'Google Maps'],
            ['@type' => 'Place', 'address' => 'Jalan Uji 2'],
        ]])]);
        $this->postJson($this->endpoint, compact('url'))->assertOk()->assertExactJson([
            'location' => null, 'location_detail' => 'Jalan Uji 2',
        ]);
    }

    public function test_unapproved_urls_and_redirects_cannot_trigger_arbitrary_outbound_requests(): void
    {
        foreach (['https://127.0.0.1/maps', 'https://google.com.evil.test/maps', 'https://google.com/url?q=test',
            'https://user@www.google.com/maps', 'https://www.google.com:443/maps'] as $url) {
            $this->postJson($this->endpoint, compact('url'))->assertOk()->assertExactJson([
                'location' => null, 'location_detail' => null,
            ]);
        }
        Http::assertNothingSent();
        $url = 'https://maps.app.goo.gl/blocked';
        Http::fake([$url => Http::response('', 302, ['Location' => 'https://127.0.0.1/maps'])]);
        $this->postJson($this->endpoint, compact('url'))->assertOk()->assertJson(['location' => null, 'location_detail' => null]);
        Http::assertSentCount(1);
        $this->postJson($this->endpoint, ['url' => ['invalid']])->assertUnprocessable();
        $this->postJson($this->endpoint, ['url' => 'javascript:alert(1)'])->assertUnprocessable();
        $this->postJson($this->endpoint, ['url' => 'https://www.google.com/maps?q='.str_repeat('x', 4096)])->assertUnprocessable();
    }

    public function test_lookup_obeys_editor_permissions_and_does_not_grant_full_service_customers_edit_access(): void
    {
        $url = 'https://www.google.com/maps/place/Aula';
        Http::fake([$url => Http::response('', 200)]);
        $this->actingAs(User::factory()->create(['role' => 'customer']))
            ->postJson($this->endpoint, compact('url'))->assertForbidden();
        $this->actingAs($this->admin)->postJson($this->endpoint, compact('url'))->assertForbidden();
        $this->order->update(['service_type' => 'full_service']);
        $this->actingAs($this->owner)->postJson($this->endpoint, compact('url'))->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 'admin']))->postJson($this->endpoint, compact('url'))->assertForbidden();
        Http::assertNothingSent();
        $this->actingAs($this->admin)->postJson($this->endpoint, compact('url'))->assertOk();
        $this->get(route('admin.invitations.show', $this->order))->assertOk()
            ->assertSee('eventMapLookup(', false)->assertSee('Nama tempat')->assertSee('Baca ulang tautan');
        $this->order->update(['is_paid' => false]);
        $this->postJson($this->endpoint, compact('url'))->assertForbidden();
        $this->app['auth']->forgetGuards();
        $this->postJson($this->endpoint, compact('url'))->assertUnauthorized();
    }

    public function test_lookup_rate_limit_prevents_repeated_outbound_work(): void
    {
        $url = 'https://maps.app.goo.gl/missing';
        Http::fake([$url => Http::response('', 404)]);
        for ($attempt = 0; $attempt < 20; $attempt++) {
            $this->postJson($this->endpoint, compact('url'))->assertOk();
        }
        $this->postJson($this->endpoint, compact('url'))->assertStatus(429)->assertHeader('Retry-After');
        Http::assertSentCount(1);
    }

    private function page(array $data)
    {
        return Http::response('<script type="application/ld+json">'.json_encode($data).'</script>', 200, ['Content-Type' => 'text/html; charset=UTF-8']);
    }
}
