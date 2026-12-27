<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvitationOrderTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $customer;
    private array $data;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->admin = User::factory()->create();
        $this->customer = User::factory()->create(['role' => 'customer', 'is_active' => false]);
        $theme = Theme::create(['name' => 'Uji', 'slug' => 'elegant-white', 'is_active' => true]);
        $this->data = ['title' => 'Uji', 'theme_id' => $theme->id, 'service_type' => 'full_service', 'max_guests' => 10];
    }

    public function test_admin_can_only_order_for_scoped_customers_and_cannot_assign_or_publish(): void
    {
        $url = route('admin.invitations.store');
        $data = $this->data + ['user_id' => $this->customer->id];
        $this->actingAs($this->admin)->get($url.'/create')->assertDontSee($this->customer->email);
        $this->post($url, $data)->assertSessionHasErrors('user_id');
        $this->withSession(['pending_customers' => [$this->admin->id => [$this->customer->id => $this->customer->email]]]);
        $this->get($url.'/create')->assertOk()->assertSee($this->customer->email)->assertSee('Buat Sendiri')->assertDontSee('name="managed_by"', false);
        $this->post($url, $data + ['managed_by' => $this->admin->id, 'published_at' => now()])->assertSessionHasErrors(['managed_by', 'published_at']);
        $this->post($url, ['service_type' => 'invalid'] + $data)->assertSessionHasErrors('service_type');
        $this->post($url, $data + ['is_active' => 1])->assertSessionHasNoErrors();
        $order = Invitation::sole();
        $this->assertSame($this->admin->id, $order->managed_by);
        $this->assertSame($this->customer->id, $order->user_id);
        $this->assertFalse($order->is_paid);
        $this->assertNull($order->published_at);
        $this->flushSession();
        $this->actingAs($this->admin)->get($url.'/create')->assertSee($this->customer->email);
        $this->put($url.'/'.$order->id, $data)->assertSessionHasErrors('user_id');
        $this->put($url.'/'.$order->id, $this->data + ['managed_by' => null])->assertSessionHasErrors('managed_by');
        $this->put($url.'/'.$order->id, ['is_paid' => 1, 'expired_at' => '2030-01-02T12:30', 'service_type' => 'self_service'] + $this->data)->assertSessionHasNoErrors();
        $this->assertSame('self_service', $order->refresh()->service_type);
        $this->assertTrue($order->is_paid);
        $this->assertSame('2030-01-02 12:30:00', $order->expired_at->toDateTimeString());
    }

    public function test_only_super_admin_reassigns_and_other_roles_cannot_change_terms(): void
    {
        $url = route('admin.invitations.store');
        $data = $this->data + ['user_id' => $this->customer->id, 'managed_by' => $this->admin->id];
        $super = User::factory()->create(['role' => 'super_admin']);
        $this->actingAs($super)->post($url, ['user_id' => $super->id, 'managed_by' => $this->customer->id] + $data)
            ->assertSessionHasErrors(['user_id', 'managed_by']);
        $this->post($url, $data)->assertSessionHasNoErrors();
        $order = Invitation::sole();
        $next = User::factory()->create();
        $this->put($url.'/'.$order->id, $this->data + ['managed_by' => $next->id])->assertSessionHasNoErrors();
        $this->customer->update(['is_active' => true]);
        foreach ([$this->admin, $this->customer, User::factory()->create(['role' => 'editor'])] as $user) {
            $this->actingAs($user)->put($url.'/'.$order->id, ['is_paid' => 1] + $this->data)->assertForbidden();
            if (! $user->isAdmin()) {
                $this->post($url, $data)->assertForbidden();
            }
        }
        $this->assertSame($next->id, $order->refresh()->managed_by);
        $this->assertFalse($order->is_paid);
    }
}
