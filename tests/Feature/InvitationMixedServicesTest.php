<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvitationMixedServicesTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;
    private Invitation $self;
    private Invitation $full;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->owner = User::factory()->create(['role' => 'customer']);
        $this->self = $this->order('self_service', 'minang-premium', 'Arif');
        $this->full = $this->order('full_service', 'elegant-white', 'Bagas');
    }

    private function order(string $service, string $slug, string $name): Invitation
    {
        $theme = Theme::create(['name' => $slug, 'slug' => $slug, 'is_active' => true]);
        $order = $this->owner->invitations()->create([
            'title' => 'Pesanan '.$slug, 'theme_id' => $theme->id, 'service_type' => $service,
            'managed_by' => User::factory()->create()->id, 'max_guests' => 1,
            'is_active' => true, 'is_paid' => true,
        ]);
        $order->couple()->create(['groom_name' => $name.' Simulasi', 'bride_name' => 'Laras']);
        $order->guests()->create(['name' => 'Tamu '.$name]);

        return $order->refresh();
    }

    private function snapshot(Invitation $order): array
    {
        $fresh = $order->fresh(['couple', 'guests', 'settings']);

        return [$fresh->toArray(), route('invitations.preview', $fresh), $fresh->guests->sole()->link];
    }

    public function test_one_dashboard_shows_distinct_actions_and_private_previews_without_guest_activity(): void
    {
        $before = [$this->snapshot($this->self), $this->snapshot($this->full)];
        $dashboard = $this->actingAs($this->owner)->get('/dashboard')->assertOk()
            ->assertSee(route('invitations.publish', $this->self))->assertDontSee(route('invitations.approve', $this->self))
            ->assertSee(route('invitations.approve', $this->full))->assertDontSee(route('invitations.publish', $this->full));

        foreach ([[$this->self, $this->full], [$this->full, $this->self]] as [$order, $other]) {
            $url = route('invitations.preview', $order);
            $dashboard->assertSee($url);
            $response = $this->get($url)->assertOk()->assertViewIs('templates.'.$order->theme->slug.'.index')
                ->assertViewHas('mode', 'preview')->assertSee($order->couple->groom_name)
                ->assertDontSee($other->couple->groom_name)->assertDontSee($order->guests->sole()->token)
                ->assertDontSee($other->guests->sole()->token);
            $this->assertTrue($response->headers->hasCacheControlDirective('private'));
            $this->assertTrue($response->headers->hasCacheControlDirective('no-store'));
        }

        $this->assertSame($before, [$this->snapshot($this->self), $this->snapshot($this->full)]);
        foreach (['visitor_logs', 'rsvps', 'wishes'] as $table) {
            $this->assertDatabaseCount($table, 0);
        }
    }

    public function test_only_the_assigned_manager_can_change_each_theme_and_terms(): void
    {
        $outsider = User::factory()->create(['role' => 'customer']);
        foreach ([[$this->self, $this->full], [$this->full, $this->self]] as [$order, $other]) {
            $preview = route('invitations.preview', $order);
            $update = route('admin.invitations.update', $order);
            $data = ['title' => $order->title, 'theme_id' => $other->theme_id,
                'service_type' => $other->service_type, 'max_guests' => 3, 'is_active' => 1, 'is_paid' => 1];
            $before = $this->snapshot($order);
            $this->actingAs($this->owner)->put($update, $data)->assertForbidden();
            $this->actingAs($outsider)->get($preview)->assertForbidden();
            $this->actingAs($other->manager)->get($preview)->assertForbidden();
            $this->put($update, $data)->assertForbidden();
            $this->assertSame($before, $this->snapshot($order));
            $this->actingAs($order->manager)->get($preview)->assertOk();
        }

        $untouched = $this->snapshot($this->self);
        $link = $this->full->guests->sole()->link;
        $this->actingAs($this->full->manager)->put(route('admin.invitations.update', $this->full), [
            'title' => $this->full->title, 'theme_id' => $this->self->theme_id, 'max_guests' => 3,
            'service_type' => 'full_service', 'is_active' => 1, 'is_paid' => 1,
        ])->assertSessionHas('success');
        $this->assertEquals(3, $this->full->refresh()->max_guests);
        $this->assertSame($link, $this->full->guests->sole()->link);
        $this->actingAs($this->owner)->get(route('invitations.preview', $this->full))
            ->assertOk()->assertViewIs('templates.minang-premium.index')->assertSee('Bagas Simulasi');
        $this->assertSame($untouched, $this->snapshot($this->self));
    }

    public function test_content_approval_and_publication_are_independent_in_both_directions(): void
    {
        $publishSelf = route('invitations.publish', $this->self);
        $publishFull = route('invitations.publish', $this->full);
        $approve = route('invitations.approve', $this->full);
        $content = ['groom_name' => 'Revisi', 'bride_name' => 'Laras'];
        $this->actingAs($this->owner)->put(route('invitations.couple.update', $this->full), $content)->assertForbidden();
        $this->post($publishFull)->assertForbidden();
        $this->post($publishSelf)->assertSessionHas('success');
        $this->assertNotNull($this->self->fresh()->published_at);
        $published = $this->snapshot($this->self);
        $this->assertNull($this->full->fresh()->published_at);
        $this->actingAs($this->full->manager)->post($publishFull)->assertForbidden();
        $revision = $this->full->revision();
        $this->actingAs($this->owner)->post($approve, compact('revision'))->assertSessionHas('success');
        $this->actingAs($this->self->manager)->post($publishFull)->assertForbidden();
        $this->actingAs($this->full->manager)->put(route('admin.invitations.couple.update', $this->full), $content)
            ->assertSessionHas('success');
        $this->post($publishFull)->assertForbidden();
        $this->actingAs($this->owner)->post($approve, compact('revision'))->assertStatus(409);
        $this->post($approve, ['revision' => $this->full->revision()])->assertSessionHas('success');
        $this->actingAs($this->full->manager)->post($publishFull)->assertSessionHas('success');
        $this->assertNotNull($this->full->fresh()->published_at);
        $this->assertSame($published, $this->snapshot($this->self));

        $approved = $this->snapshot($this->full);
        $this->actingAs($this->owner)->put(route('invitations.couple.update', $this->self), $content + [
            'theme_id' => $this->full->theme_id, 'service_type' => 'full_service', 'max_guests' => 50,
        ])->assertSessionHas('success');
        $this->assertNull($this->self->fresh()->published_at);
        $this->assertSame('Revisi', $this->self->fresh()->couple->groom_name);
        $this->assertSame($this->self->only('theme_id', 'service_type', 'max_guests'),
            $this->self->fresh()->only('theme_id', 'service_type', 'max_guests'));
        $this->assertTrue($this->full->hasOwnerApproval());
        $this->assertSame($approved, $this->snapshot($this->full));
    }

    public function test_limits_on_one_order_do_not_block_the_other(): void
    {
        $this->actingAs($this->owner);
        foreach ([['is_paid' => false], ['is_active' => false], ['expired_at' => now()->subDay()], ['max_guests' => 0]] as $limit) {
            $this->self->update($limit + ['is_paid' => true, 'is_active' => true, 'expired_at' => null]);
            $this->post(route('invitations.publish', $this->self))->assertForbidden();
            $this->get(route('invitations.preview', $this->self))->assertOk();
            $this->post(route('invitations.approve', $this->full), ['revision' => $this->full->revision()])
                ->assertSessionHas('success');
        }
        $this->actingAs($this->full->manager)->post(route('invitations.publish', $this->full))->assertSessionHas('success');
        $this->assertNull($this->self->fresh()->published_at);
        $this->assertNotNull($this->full->fresh()->published_at);
    }
}
