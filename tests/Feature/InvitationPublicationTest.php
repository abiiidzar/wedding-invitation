<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvitationPublicationTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;
    private User $admin;
    private Invitation $order;
    private string $publish;
    private string $approve;
    private array $gift = ['bank_name' => 'Uji', 'account_number' => '000', 'account_holder' => 'Demo'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->owner = User::factory()->create(['role' => 'customer']);
        $this->admin = User::factory()->create();
        $theme = Theme::create(['name' => 'Uji', 'slug' => 'elegant-white', 'is_active' => true]);
        $this->order = $this->owner->invitations()->create(['theme_id' => $theme->id, 'title' => 'Uji',
            'service_type' => 'self_service', 'managed_by' => $this->admin->id, 'max_guests' => 1,
            'is_paid' => true, 'is_active' => true]);
        $this->publish = route('invitations.publish', $this->order);
        $this->approve = route('invitations.approve', $this->order);
    }

    public function test_self_service_only_owner_can_edit_and_publish_and_drafts_are_private(): void
    {
        $guest = $this->order->guests()->create(['name' => 'Tamu']);
        $url = route('invitations.gifts.store', $this->order);
        $this->get($guest->link)->assertNotFound();
        $this->get('/invitation/'.$this->order->slug.'/public')->assertNotFound();
        $this->postJson($guest->link.'/rsvp', ['attendance' => 'hadir', 'guest_count' => 1])->assertNotFound();
        $this->getJson($guest->link.'/wishes')->assertNotFound();
        $this->assertSame('unopened', $guest->fresh()->status);
        $this->actingAs($this->admin)->get(route('admin.invitations.show', $this->order))->assertOk()->assertDontSee('Data Mempelai');
        $this->post(route('admin.invitations.gifts.store', $this->order), $this->gift)->assertForbidden();
        $this->post($this->publish)->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 'customer']))->post($url, $this->gift)->assertForbidden();
        $this->post($this->publish)->assertForbidden();
        $this->actingAs($this->owner)->get('/dashboard')->assertOk()->assertSee('Terbitkan undangan');
        $this->post($this->approve)->assertForbidden();
        $this->post($url, $this->gift)->assertSessionHas('success');
        $this->assertSame(1, $this->order->gifts()->count());
        $this->post($this->publish)->assertSessionHas('success');
        $this->get($guest->link)->assertOk();
        $this->getJson($guest->link.'/wishes')->assertOk();
        $this->order->update(['expired_at' => now()->subMinute()]);
        $this->get($guest->link)->assertNotFound();
        $this->get(route('invitations.preview', $this->order))->assertOk();
    }

    public function test_full_service_needs_owner_approval_of_current_revision(): void
    {
        $this->order->update(['service_type' => 'full_service']);
        $edit = route('admin.invitations.gifts.store', $this->order);
        $revision = $this->order->revision();
        $this->actingAs($this->admin)->post($this->publish, ['approved' => true])->assertForbidden();
        $this->post($this->approve, compact('revision'))->assertForbidden();
        $this->actingAs($this->owner)->post(route('invitations.gifts.store', $this->order), $this->gift)->assertForbidden();
        $this->post($this->publish)->assertForbidden();
        $this->get('/dashboard')->assertOk()->assertSee('Setujui untuk diterbitkan admin');
        $this->post($this->approve, compact('revision'))->assertSessionHas('success');
        $this->actingAs($this->admin)->post($this->publish)->assertSessionHas('success');
        $this->assertNotNull($this->order->fresh()->published_at);
        $this->post($edit, [])->assertSessionHasErrors('bank_name');
        $this->assertTrue($this->order->hasOwnerApproval());
        $this->post($edit, $this->gift)->assertSessionHas('success');
        $this->assertNull($this->order->fresh()->published_at);
        $this->assertFalse($this->order->hasOwnerApproval());
        $this->post($this->publish)->assertForbidden();
        $this->actingAs($this->owner)->post($this->approve, compact('revision'))->assertStatus(409);
        $this->post($this->approve, ['revision' => $this->order->revision()])->assertSessionHas('success');
        $this->actingAs($this->admin)->put(route('admin.invitations.update', $this->order), [
            'title' => 'Revisi', 'theme_id' => $this->order->theme_id,
        ])->assertSessionHasNoErrors();
        $this->assertFalse($this->order->hasOwnerApproval());
    }

    public function test_payment_active_period_and_capacity_gate_writes(): void
    {
        $this->actingAs($this->owner);
        foreach ([['is_paid' => false], ['is_active' => false], ['expired_at' => now()->subDay()], ['service_type' => null]] as $change) {
            $this->order->update($change + ['is_paid' => true, 'is_active' => true, 'expired_at' => null]);
            $this->post(route('invitations.gifts.store', $this->order), $this->gift)->assertForbidden();
            $this->post($this->publish)->assertForbidden();
        }
        $this->order->update(['service_type' => 'self_service']);
        $data = ['invitation_id' => $this->order->id, 'category' => 'teman', 'name' => 'Uji'];
        $this->actingAs($this->admin)->post('/admin/guests', $data)->assertSessionHasNoErrors();
        $this->post('/admin/guests', $data)->assertSessionHasErrors('invitation_id');
        $this->assertDatabaseCount('guests', 1);
        $this->order->guests()->create(['name' => 'Data lama']);
        $this->actingAs($this->owner)->post($this->publish)->assertForbidden();
        $this->assertDatabaseCount('gifts', 0);
    }
}
