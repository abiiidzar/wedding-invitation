<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvitationAccessTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;
    private User $admin;
    private Invitation $first;
    private Invitation $second;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->customer = User::factory()->create(['role' => 'customer']);
        $this->admin = User::factory()->create();
        $theme = Theme::create(['name' => 'Uji', 'slug' => 'elegant-white', 'is_active' => true]);
        $this->first = $this->customer->invitations()->create(['title' => 'Undangan Satu', 'theme_id' => $theme->id]);
        $this->second = $this->customer->invitations()->create(['title' => 'Undangan Dua', 'theme_id' => $theme->id]);
        $this->first->update(['managed_by' => $this->admin->id]);
    }

    public function test_assignment_is_per_invitation_and_does_not_transfer_ownership(): void
    {
        $this->actingAs($this->admin);
        $this->get('/admin/invitations')->assertOk()->assertSee('Undangan Satu')->assertDontSee('Undangan Dua');
        $this->get(route('admin.invitations.show', $this->first))->assertOk();
        $this->get(route('admin.invitations.show', $this->second))->assertForbidden();
        $this->delete(route('admin.invitations.destroy', $this->first))->assertForbidden();
        $this->get(route('invitations.preview', $this->first))->assertOk();
        $this->get(route('invitations.preview', $this->second))->assertForbidden();
        $next = User::factory()->create();
        $this->first->update(['managed_by' => $next->id]);
        $this->get(route('invitations.preview', $this->first))->assertForbidden();
        $this->actingAs($next)->get(route('invitations.preview', $this->first))->assertOk();
        $this->assertSame($this->customer->id, $this->first->fresh()->user_id);
        $this->first->update(['user_id' => User::factory()->create(['role' => 'customer'])->id]);
        $this->assertNull($this->first->fresh()->managed_by);
        $this->get(route('invitations.preview', $this->first))->assertForbidden();
    }

    public function test_only_active_owners_and_authorized_staff_can_preview(): void
    {
        $preview = route('invitations.preview', $this->first);
        $this->get($preview)->assertRedirect(route('login'));
        $this->actingAs($this->customer)->get($preview)->assertOk()->assertSee('Kembali ke dashboard')->assertDontSee('Kembali ke editor');
        $this->get(route('invitations.preview', $this->second))->assertOk();
        $this->get('/admin/invitations')->assertForbidden();
        $this->put(route('admin.invitations.update', $this->first), ['title' => 'Ubah'])->assertForbidden();
        $this->post('/admin/customers/activation')->assertForbidden();
        foreach (['customer', 'admin', 'editor'] as $role) {
            $this->actingAs(User::factory()->create(compact('role')))->get($preview)->assertForbidden();
            $this->get('/dashboard')->assertOk()->assertDontSee('Undangan Satu');
        }
        $this->actingAs(User::factory()->create(['role' => 'super_admin']))->get($preview)->assertOk();
        $this->get(route('admin.invitations.show', $this->second))->assertOk();
        foreach ([$this->customer, $this->admin, User::factory()->create(['role' => 'super_admin'])] as $user) {
            $user->update(['is_active' => false]);
            $this->actingAs($user)->get($preview)->assertRedirect(route('login'));
            $this->assertGuest();
            $this->actingAs($user)->get('/dashboard')->assertRedirect(route('login'));
        }
    }

    public function test_statistics_and_guest_writes_are_scoped_to_source_and_destination(): void
    {
        $guest = $this->first->guests()->create(['name' => 'Tamu Satu']);
        $other = $this->second->guests()->create(['name' => 'Tamu Dua']);
        $this->actingAs($this->customer)->get('/dashboard')->assertOk()->assertSee(route('invitations.preview', $this->first))
            ->assertDontSee(route('admin.invitations.index'))->assertViewHas('stats', fn ($s) => $s['total_guests'] === 2);
        $this->actingAs($this->admin)->get('/dashboard')->assertOk()->assertDontSee('Undangan Dua')
            ->assertViewHas('stats', fn ($s) => $s['total_invitations'] === 1 && $s['total_guests'] === 1);
        $this->get('/admin/guests')->assertOk()->assertSee('Tamu Satu')->assertDontSee('Tamu Dua');
        $data = ['name' => 'Tamu Baru', 'category' => 'teman', 'invitation_id' => $this->second->id];
        $this->post('/admin/guests', $data)->assertForbidden();
        $this->put(route('admin.guests.update', $guest), $data)->assertForbidden();
        $this->delete(route('admin.guests.destroy', $other))->assertForbidden();
        $this->assertSame($this->first->id, $guest->fresh()->invitation_id);
        $this->assertDatabaseCount('guests', 2);
        $data['invitation_id'] = $this->first->id;
        $this->post('/admin/guests', $data)->assertRedirect(route('admin.guests.index'));
        $this->assertDatabaseHas('guests', $data);
    }

    public function test_nested_records_must_belong_to_the_selected_invitation(): void
    {
        $children = [
            'events' => $this->second->events()->create(['type' => 'akad', 'name' => 'Uji', 'date' => '2027-05-01', 'time_start' => '08:00:00', 'location' => 'Padang']),
            'stories' => $this->second->stories()->create(['title' => 'Uji', 'description' => 'Cerita', 'date' => '2026-01-01']),
            'galleries' => $this->second->galleries()->create(['type' => 'photo', 'file_path' => 'uji.jpg']),
            'gifts' => $this->second->gifts()->create(['bank_name' => 'Uji', 'account_number' => '000', 'account_holder' => 'Demo']),
            'musics' => $this->second->musics()->create(['title' => 'Uji', 'file_path' => 'uji.mp3']),
        ];
        $this->actingAs($this->admin);
        foreach ($children as $relation => $child) {
            $this->delete(route("admin.invitations.$relation.destroy", [$this->first, $child]))->assertNotFound();
            $this->assertTrue($this->second->{$relation}()->whereKey($child)->exists());
        }
        $this->delete(route('admin.themes.destroy', $this->first->theme_id))->assertStatus(409);
        $this->assertDatabaseCount('invitations', 2);
    }
}
