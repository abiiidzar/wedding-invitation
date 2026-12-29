<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Setting;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvitationWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function invitation(User $owner, string $service, User $manager): Invitation
    {
        $theme = Theme::firstOrCreate(
            ['slug' => 'elegant-white'], ['name' => 'Elegant White', 'is_active' => true]
        );

        return $owner->invitations()->create([
            'title' => ucfirst($service).' '.$owner->id,
            'theme_id' => $theme->id,
            'service_type' => $service,
            'managed_by' => $manager->id,
            'is_active' => true,
            'is_paid' => true,
            'max_guests' => 20,
        ]);
    }

    public function test_colors_are_scoped_to_the_order_and_preview_does_not_publish_or_save(): void
    {
        $owner = User::factory()->create(['role' => 'customer']);
        $manager = User::factory()->create();
        $other = $this->invitation($owner, 'self_service', $manager);
        $this->actingAs($owner);
        foreach ([
            'elegant-white' => ['ivory-champagne', 'white-silver', 'cream-brown', 'white-sage'],
            'minang-premium' => ['maroon-gold', 'emerald-gold', 'navy-gold', 'black-gold'],
        ] as $slug => $variants) {
            $order = $this->invitation($owner, 'self_service', $manager);
            $theme = Theme::firstOrCreate(['slug' => $slug], ['name' => $slug, 'is_active' => true]);
            $theme->update(['primary_color' => '#123456', 'font_family' => 'Invalid; color: pink']);
            $order->update(['theme_id' => $theme->id]);
            Setting::setValue($order->id, 'design_package', 'premium', 'order');
            $url = route('workspace.color', $order);
            $preview = route('invitations.preview', $order);
            $editor = route('workspace.editor', $order).'?section=colors';
            $this->get($editor)->assertOk()->assertSee('Warna undangan')->assertSee($url);
            $this->assertSame($variants, array_keys($order->colorOptions()));
            $this->assertSame($variants[0], $order->colorVariant());
            $invalid = $slug === 'elegant-white' ? 'navy-gold' : 'white-sage';
            $this->from($editor)->put($url, ['variant' => $invalid, 'theme_id' => $theme->id])
                ->assertSessionHasErrors(['variant', 'theme_id']);
            $this->get($preview.'?variant='.$invalid)->assertSee('data-variant="'.$variants[0].'"', false)
                ->assertSee('--primary-color: #123456;', false)->assertDontSee('Invalid; color: pink');
            foreach ($variants as $variant) {
                $before = $order->fresh()->colorVariant();
                $this->get($preview.'?variant='.$variant)->assertOk()->assertSee('data-variant="'.$variant.'"', false);
                $this->assertSame($before, $order->fresh()->colorVariant());
                $this->from($editor)->put($url, compact('variant'))->assertRedirect($editor)->assertSessionHas('success');
                $this->get($preview)->assertSee('data-variant="'.$variant.'"', false);
            }
            Setting::setValue($order->id, 'color_variant', $invalid, 'design');
            $this->assertSame($variants[0], $order->fresh()->colorVariant());
        }
        $this->assertNull(Setting::getValue($other->id, 'color_variant'));
    }

    public function test_only_an_authorized_manager_can_recolor_assisted_orders_and_only_changes_reset_approval(): void
    {
        $owner = User::factory()->create(['role' => 'customer']);
        $manager = User::factory()->create();
        $order = $this->invitation($owner, 'full_service', $manager);
        $order->update(['published_at' => now()]);
        $revision = $order->revision();
        Setting::setValue($order->id, 'publication_approval', ['owner' => $owner->id, 'revision' => $revision]);
        $url = route('workspace.color', $order);
        $color = ['variant' => 'white-sage'];
        $this->actingAs(User::factory()->create())->put($url, $color)->assertForbidden();
        $this->actingAs($owner)->put($url, $color)->assertForbidden();
        $this->get(route('invitations.preview', $order).'?variant=white-sage')->assertSee('data-variant="ivory-champagne"', false);
        $this->actingAs($manager)->put($url, ['variant' => 'ivory-champagne'])->assertSessionHas('success');
        $this->assertNotNull($order->refresh()->published_at);
        $this->assertTrue($order->hasOwnerApproval());
        $this->put($url, $color)->assertSessionHas('success');
        $this->assertNull($order->refresh()->published_at);
        $this->assertFalse($order->hasOwnerApproval());
        $this->assertNotSame($revision, $order->revision());
        $revision = $order->revision();
        $order->update(['published_at' => now()]);
        $this->put($url, $color)->assertSessionHas('success');
        $this->assertSame($revision, $order->revision());
        $this->assertNotNull($order->refresh()->published_at);
        $this->actingAs(User::factory()->create(['role' => 'super_admin']))->put($url, ['variant' => 'white-silver'])->assertSessionHas('success');
        $this->assertSame('white-silver', $order->fresh()->colorVariant());
    }

    public function test_self_service_requires_premium_owner_and_valid_order_and_resets_on_downgrade(): void
    {
        $owner = User::factory()->create(['role' => 'customer']);
        $manager = User::factory()->create();
        $order = $this->invitation($owner, 'self_service', $manager);
        $url = route('workspace.color', $order);
        $color = ['variant' => 'cream-brown'];
        $this->actingAs($owner)->get(route('workspace.editor', $order))->assertOk()->assertDontSee($url);
        $this->put($url, $color)->assertForbidden();
        Setting::setValue($order->id, 'design_package', 'premium', 'order');
        $this->actingAs($manager)->put($url, $color)->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 'customer']))->put($url, $color)->assertForbidden();
        $this->actingAs($owner);
        foreach (['is_paid' => false, 'is_active' => false, 'expired_at' => now()->subDay(), 'max_guests' => 0] as $field => $value) {
            $previous = $order->$field;
            $order->update([$field => $value]);
            $this->put($url, $color)->assertForbidden();
            $order->update([$field => $previous]);
        }
        $this->put($url, $color)->assertSessionHas('success');
        $order->update(['published_at' => now()]);
        $this->actingAs($manager)->put(route('admin.invitations.update', $order), [
            'title' => $order->title, 'theme_id' => $order->theme_id, 'design_package' => 'free',
        ])->assertSessionHasNoErrors();
        $this->assertNull($order->refresh()->published_at);
        $this->assertNull(Setting::getValue($order->id, 'color_variant'));
        $this->assertSame('ivory-champagne', $order->colorVariant());
    }

    public function test_assisted_decisions_require_assigned_admin_and_current_customer_confirmation(): void
    {
        $owner = User::factory()->create(['role' => 'customer', 'is_active' => false]);
        $manager = User::factory()->create();
        $order = $this->invitation($owner, 'full_service', $manager);
        $url = route('workspace.service-notes', $order);
        $data = ['revision' => $order->revision(), 'kind' => 'approval', 'note' => 'Setuju melalui WhatsApp'];
        $this->actingAs(User::factory()->create())->post($url, $data)->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 'super_admin']))->post($url, $data)->assertForbidden();
        $this->actingAs($manager)->post($url, $data)->assertSessionHasErrors('confirmed');
        $data['confirmed'] = '1';
        $this->post($url, $data)->assertSessionHasNoErrors();
        $this->assertTrue($order->hasOwnerApproval());
        $this->post($url, ['kind' => 'revision', 'note' => 'Ubah jadwal'] + $data)->assertSessionHasNoErrors();
        $this->assertFalse($order->hasOwnerApproval());
        $this->post($url, $data)->assertStatus(409);
        $this->get(route('workspace.show', $order))->assertOk()->assertSee('Ubah jadwal')->assertSee($data['note']);
        $this->assertStringNotContainsString('WhatsApp', $order->settings()->where('group', 'service_notes')->first()->getRawOriginal('value'));
        $this->post($url, ['revision' => $order->revision()] + $data)->assertSessionHasNoErrors();
        $this->post(route('invitations.publish', $order))->assertSessionHas('success');
        $this->post($url, $data)->assertForbidden();
        $this->assertFalse($owner->fresh()->isActive());
    }

    public function test_dashboard_lists_all_owned_invitations_with_individual_workspace_links(): void
    {
        $this->freezeTime();
        $owner = User::factory()->create(['role' => 'customer']);
        $manager = User::factory()->create();
        $other = User::factory()->create(['role' => 'customer']);
        $orders = [];
        for ($i = 0; $i < 13; $i++) {
            $orders[] = $this->invitation($owner, $i % 2 ? 'full_service' : 'self_service', $manager);
        }
        $outside = $this->invitation($other, 'self_service', $manager);

        $firstPage = $this->actingAs($owner)->get(route('dashboard'))->assertOk()
            ->assertSee('Undangan Anda')->assertSee('themes/elegant-white/preview.webp')
            ->assertViewHas('stats', fn ($stats) => $stats['workspace_invitations']->pluck('id')->all()
                === array_reverse(array_column(array_slice($orders, 1), 'id')))
            ->assertDontSee('href="'.route('workspace.show', $orders[0]).'"', false)->assertDontSee($outside->title);
        $firstPage->assertSee('Buat Sendiri')->assertSee('Terima Beres');
        $firstPage->assertSee('Publikasi')->assertSee('Pembayaran');
        $this->get(route('dashboard', ['workspace_page' => 2]))->assertOk()
            ->assertSee('href="'.route('workspace.show', $orders[0]).'"', false)->assertDontSee($outside->title);
    }

    public function test_editor_keeps_legacy_dashboard_without_workspace_or_preview_links(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);
        $theme = Theme::create(['name' => 'Uji', 'slug' => 'uji']);
        $legacy = $editor->invitations()->create(['title' => 'Arsip editor', 'theme_id' => $theme->id]);
        $this->actingAs($editor)->get(route('dashboard'))->assertOk()->assertSee('Arsip editor')
            ->assertSee('Undangan Terbaru')->assertDontSee('Undangan Anda')
            ->assertDontSee(route('workspace.show', $legacy))->assertDontSee(route('invitations.preview', $legacy));
        $this->get(route('workspace.show', $legacy))->assertForbidden();
    }

    public function test_overview_progress_contact_and_shared_tools_follow_selected_order(): void
    {
        $owner = User::factory()->create(['role' => 'customer']);
        $manager = User::factory()->create(['phone' => '628000000001']);
        $self = $this->invitation($owner, 'self_service', $manager);
        $full = $this->invitation($owner, 'full_service', $manager);
        config(['catalog.whatsapp' => 'invalid']);
        foreach ([$self, $full] as $order) {
            $this->actingAs($owner)->get(route('workspace.show', $order))->assertOk()
                ->assertSee(route('workspace.guests.index', $order))->assertSee(route('workspace.guests.share', $order))
                ->assertSee(route('workspace.responses', $order))->assertSee(route('invitations.preview', $order))
                ->assertSee('percakapan saat pemesanan')->assertDontSee('wa.me/')->assertDontSee($manager->phone);
        }
        $url = route('workspace.show', $self);
        $this->get($url)->assertSee('0 dari 3 bagian terisi')->assertSee(route('workspace.editor', $self))
            ->assertSee(route('invitations.publish', $self))->assertDontSee('Minta revisi');
        $self->couple()->create(['groom_name' => 'Raka', 'bride_name' => 'Rani']);
        $self->events()->create(['name' => 'Akad', 'date' => '2030-01-01', 'time_start' => '10:00', 'location' => 'Aula']);
        config(['catalog.whatsapp' => '628000000002']);
        $this->get($url)->assertOk()->assertSee('3 dari 3 bagian terisi')->assertSee('https://wa.me/628000000002');
        $this->get(route('workspace.show', $full))->assertSee('Minta revisi')->assertSee(route('invitations.approve', $full))
            ->assertDontSee(route('workspace.editor', $full))->assertDontSee('Kelengkapan data utama');
        $self->update(['is_paid' => false]);
        $this->get($url)->assertSee('Menunggu konfirmasi pembayaran')->assertDontSee('belum dipetakan')
            ->assertDontSee(route('invitations.publish', $self))->assertDontSee(route('workspace.editor', $self));
    }

    public function test_revision_request_revokes_approval_and_rejects_stale_or_unauthorized_changes(): void
    {
        $owner = User::factory()->create(['role' => 'customer']);
        $manager = User::factory()->create();
        $order = $this->invitation($owner, 'full_service', $manager);
        $self = $this->invitation($owner, 'self_service', $manager);
        $url = route('workspace.revision', $order);
        $approve = route('invitations.approve', $order);
        $data = ['note' => '<b>Perbaiki nama</b>', 'revision' => $order->revision()];
        $this->actingAs($manager)->post($url, $data)->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 'customer']))->post($url, $data)->assertForbidden();
        $this->actingAs($owner)->post(route('workspace.revision', $self), $data)->assertForbidden();
        $this->post($approve, $data)->assertSessionHas('success');
        $this->post($url, ['note' => ' '] + $data)->assertSessionHasErrors('note');
        $this->assertTrue($order->hasOwnerApproval());
        $this->post($url, $data)->assertRedirect(route('workspace.show', $order));
        $this->assertFalse($order->hasOwnerApproval());
        $this->assertNotSame($data['revision'], $order->revision());
        $this->assertNull(Setting::getValue($self->id, 'revision_request'));
        $this->assertStringNotContainsString('Perbaiki nama', Setting::getValue($order->id, 'revision_request')['note']);
        $this->post($url, $data)->assertStatus(409);
        $this->post($approve, $data)->assertStatus(409);
        $this->get(route('workspace.show', $self))->assertDontSee('Perbaiki nama');
        $this->actingAs($manager)->get(route('workspace.show', $order))->assertSee($data['note'])->assertDontSee($data['note'], false);
        $this->post(route('invitations.publish', $order))->assertForbidden();
        $data['revision'] = $order->revision();
        $this->actingAs($owner)->post($approve, $data)->assertSessionHas('success');
        $this->actingAs($manager)->get(route('workspace.show', $order))->assertSee(route('invitations.publish', $order));
        $this->post(route('invitations.publish', $order))->assertSessionHas('success');
        $this->actingAs($owner)->post($url, $data)->assertForbidden();
        $this->assertNotNull($order->fresh()->published_at);
    }

    public function test_revision_respects_order_limits_and_full_quota_is_not_over_quota(): void
    {
        $owner = User::factory()->create(['role' => 'customer']);
        $order = $this->invitation($owner, 'full_service', User::factory()->create());
        $url = route('workspace.revision', $order);
        $data = ['revision' => $order->revision(), 'note' => 'Ubah jadwal'];
        $this->actingAs($owner);
        foreach ([['is_paid' => false], ['is_active' => false], ['expired_at' => now()->subDay()]] as $limit) {
            $order->update($limit + ['is_paid' => true, 'is_active' => true, 'expired_at' => null]);
            $this->get(route('workspace.show', $order))->assertOk()->assertDontSee($url);
            $this->post($url, $data)->assertForbidden();
        }
        $order->update(['expired_at' => null, 'max_guests' => 1]);
        $order->guests()->create(['name' => 'Tamu A']);
        $this->get(route('workspace.show', $order))->assertSee('Kuota penuh')->assertSee($url);
        $order->guests()->create(['name' => 'Tamu B']);
        $this->get(route('workspace.show', $order))->assertSee('Kuota tamu terlampaui')->assertDontSee($url);
        $this->post($url, $data)->assertForbidden();
        $this->assertSame($data['revision'], $order->revision());
        $this->assertNull(Setting::getValue($order->id, 'revision_request'));
    }

    public function test_workspace_access_is_isolated_by_owner_and_assigned_admin(): void
    {
        $owner = User::factory()->create(['role' => 'customer']);
        $other = User::factory()->create(['role' => 'customer']);
        $manager = User::factory()->create();
        $otherAdmin = User::factory()->create();
        $order = $this->invitation($owner, 'full_service', $manager);
        $legacyTheme = Theme::firstOrCreate(
            ['slug' => 'minang-premium'], ['name' => 'Minang Premium', 'is_active' => true]
        );
        $ownedLegacyOrder = $otherAdmin->invitations()->create([
            'title' => 'Undangan staf lama', 'theme_id' => $legacyTheme->id, 'max_guests' => 20,
        ]);
        $url = route('workspace.show', $order);

        $this->actingAs($owner)->get($url)->assertOk()->assertViewIs('workspace.show')
            ->assertSee('Terima Beres')->assertSee('Template terkunci');
        $this->actingAs($manager)->get($url)->assertOk();
        $this->actingAs($other)->get($url)->assertForbidden();
        $this->assertDatabaseHas('invitations', ['id' => $ownedLegacyOrder->id, 'user_id' => $otherAdmin->id]);
        $this->actingAs($otherAdmin)->get($url)->assertForbidden();
    }

    public function test_editor_uses_existing_content_routes_and_service_permissions(): void
    {
        $owner = User::factory()->create(['role' => 'customer']);
        $manager = User::factory()->create();
        $otherAdmin = User::factory()->create();
        $self = $this->invitation($owner, 'self_service', $manager);
        $full = $this->invitation($owner, 'full_service', $manager);

        $this->actingAs($owner)->get(route('workspace.editor', $self))->assertOk()
            ->assertViewIs('admin.invitations.show')->assertSee(route('invitations.couple.update', $self), false)
            ->assertDontSee(route('admin.invitations.update', $self), false);
        $this->get(route('workspace.editor', $full))->assertForbidden();
        $this->actingAs($manager)->get(route('workspace.editor', $full))->assertOk()
            ->assertSee(route('admin.invitations.couple.update', $full), false);
        $this->get(route('workspace.editor', $self))->assertForbidden();
        $this->actingAs($otherAdmin)->get(route('workspace.editor', $full))->assertForbidden();
    }
}
