<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\CustomerActivation;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class CustomerActivationTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = ['password' => 'new-password', 'password_confirmation' => 'new-password'];

    private function readyOrder(User $customer, ?User $admin = null): \App\Models\Invitation
    {
        return $customer->invitations()->create([
            'theme_id' => \App\Models\Theme::create(['name' => 'Elegant White', 'slug' => 'elegant-white'])->id,
            'title' => 'Pesanan uji', 'service_type' => 'self_service', 'managed_by' => $admin?->id,
            'is_active' => true, 'is_paid' => true, 'max_guests' => 10,
        ]);
    }

    public function test_access_is_order_scoped_and_payment_is_rechecked_at_activation(): void
    {
        Notification::fake();
        $admin = User::factory()->create();
        $customer = User::factory()->unverified()->create(['role' => 'customer', 'is_active' => false]);
        $order = $this->readyOrder($customer, $admin);
        $url = route('admin.invitations.access', $order);
        $this->actingAs(User::factory()->create())->post($url)->assertForbidden();
        $order->update(['is_paid' => false]);
        $this->actingAs($admin)->post($url)->assertSessionHasErrors('access');
        Notification::assertNothingSent();
        $order->update(['is_paid' => true]);
        $this->post($url)->assertSessionHas('success');
        $link = Notification::sent($customer, CustomerActivation::class)->first()->toMail($customer)->actionUrl;
        $this->post('/logout');
        $order->update(['is_paid' => false]);
        $this->post($link, self::PASSWORD)->assertRedirect(route('login'));
        $this->assertFalse($customer->fresh()->isActive());
    }

    public function test_deactivation_blocks_existing_reset_links_and_login(): void
    {
        Notification::fake();
        $customer = User::factory()->create(['role' => 'customer']);
        $email = $customer->email;
        $this->post('/forgot-password', compact('email'));
        $token = Notification::sent($customer, ResetPassword::class)->first()->token;
        $customer->update(['is_active' => false]);
        $this->post('/reset-password', compact('email', 'token') + self::PASSWORD)->assertSessionHasErrors('email');
        $this->assertSame($customer->password, $customer->fresh()->password);
        $this->post('/login', ['email' => $email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_manual_activation_then_login_and_recovery(): void
    {
        Notification::fake();
        $email = 'new@example.test';
        $this->actingAs(User::factory()->create())->post('/admin/customers', ['name' => 'Uji', 'email' => $email]);
        $customer = User::whereEmail($email)->firstOrFail();
        $this->post('/admin/customers/activation', ['activation_email' => $email])->assertSessionHasErrors('activation_email');
        $this->readyOrder($customer, auth()->user());
        Notification::assertNothingSent();
        $this->post('/admin/customers/activation', ['activation_email' => $email])->assertSessionHas('success');
        $link = Notification::sent($customer, CustomerActivation::class)->first()->toMail($customer)->actionUrl;
        $this->post('/logout');
        $this->post('/forgot-password', compact('email'))->assertSessionHas('status');
        Notification::assertNotSentTo($customer, ResetPassword::class);
        $this->get($link)->assertOk()->assertSee('Aktifkan akun');
        $this->post($link, ['password' => 'a'])->assertSessionHasErrors('password');
        $this->assertFalse($customer->fresh()->isActive());
        $this->post($link, self::PASSWORD)->assertRedirect(route('login'));
        $this->assertGuest();
        $this->assertNotNull($customer->fresh()->email_verified_at);
        $this->post($link, ['password' => 'another-password', 'password_confirmation' => 'another-password']);
        $this->post('/login', compact('email') + self::PASSWORD)->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($customer);
        $this->post('/logout');
        $this->post('/forgot-password', compact('email'));
        $token = Notification::sent($customer, ResetPassword::class)->first()->token;
        $this->get('/reset-password/'.$token)->assertSee('Simpan kata sandi');
        $data = compact('email', 'token') + ['password' => 'recovered', 'password_confirmation' => 'recovered'];
        $this->post('/reset-password', $data)->assertRedirect(route('login'));
        $this->assertTrue(Hash::check('recovered', $customer->fresh()->password));
        $this->post('/reset-password', $data)->assertSessionHasErrors('email');
    }

    public function test_scope_replacement_expiration_and_suspended_accounts(): void
    {
        Notification::fake();
        $customer = User::factory()->unverified()->create(['role' => 'customer', 'is_active' => false]);
        $data = ['activation_email' => $customer->email];
        $this->readyOrder($customer);
        $this->actingAs(User::factory()->create())->post('/admin/customers/activation', $data)->assertSessionHasErrors('activation_email');
        Notification::assertNothingSent();
        $this->actingAs(User::factory()->create(['role' => 'super_admin']));
        foreach ([1, 2] as $i) {
            $this->post('/admin/customers/activation', $data)->assertSessionHas('success');
            $links[$i] = Notification::sent($customer, CustomerActivation::class)->last()->toMail($customer)->actionUrl;
        }
        $this->post('/logout');
        $this->post($links[1], self::PASSWORD)->assertRedirect(route('login'));
        $this->post($links[2].'&extra=1', self::PASSWORD)->assertForbidden();
        $this->travel(61)->minutes();
        $this->post($links[2], self::PASSWORD)->assertForbidden();
        $this->assertFalse($customer->fresh()->isActive());
        $customer->forceFill(['email_verified_at' => now()])->save();
        $this->actingAs(User::factory()->create(['role' => 'super_admin']))->post('/admin/customers/activation', $data)->assertSessionHasErrors('activation_email');
    }
}
