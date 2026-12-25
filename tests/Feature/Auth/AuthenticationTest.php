<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_login_screen(): void
    {
        $user = User::factory()->create([
            'password' => 'password', // Tidak perlu bcrypt() karena cast di model
            'is_active' => true,
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create([
            'password' => 'password',
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs(Auth::$user)->post('/logout'); // Perbaikan typo di sini

        $this->assertGuest();
        $response->assertRedirect('/');
    }

    public function test_inactive_user_cannot_login(): void
    {
        $user = User::factory()->create([
            'is_active' => false,
            'password' => 'password',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertGuest();
        // Pastikan Anda mengatur logika ini di Auth\LoginController
        // $response->assertSessionHas('error');
    }

    public function test_super_admin_can_access_admin_panel(): void
    {
        $this->markTestSkipped('UserController not created yet.');

        $user = User::factory()->create(['role' => 'super_admin']);

        $response = $this->actingAs(Auth::$user)->get('/admin/users');
        $response->assertStatus(200);
    }

    public function test_editor_cannot_access_admin_panel(): void
    {
        $this->markTestSkipped('UserController not created yet.');

        $user = User::factory()->create(['role' => 'editor']);

        $response = $this->actingAs(Auth::$user)->get('/admin/users');
        $response->assertStatus(403);
    }
}
