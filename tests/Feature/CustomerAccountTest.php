<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CustomerAccountTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->assertTrue(app()->environment('testing'));
        $this->assertSame('sqlite', DB::getDefaultConnection());
        $this->assertSame(':memory:', DB::connection()->getDatabaseName());
        config(['telescope.storage.database.connection' => 'sqlite']);
        $this->artisan('migrate')->assertSuccessful();
        $this->withoutVite();
    }

    public function test_admins_create_only_inactive_customers_without_an_invitation(): void
    {
        foreach (['admin', 'super_admin'] as $role) {
            $this->actingAs(User::factory()->create(compact('role')));
            $this->get('/admin/customers/create')->assertOk()->assertSee('Buat akun pelanggan');
            $this->post('/admin/customers', [
                'name' => 'Pelanggan Uji', 'email' => "$role@EXAMPLE.TEST", 'phone' => '081234',
                'role' => 'super_admin', 'is_active' => true, 'password' => 'not-the-password',
            ])->assertRedirect(route('admin.customers.create'))->assertSessionHas('success');
            $customer = User::whereEmail("$role@example.test")->sole();
            $this->assertTrue($customer->isCustomer());
            $this->assertFalse($customer->isActive());
            $this->assertFalse($customer->isEditor());
            $this->assertSame('Pelanggan', $customer->role_label);
            $this->assertSame('081234', $customer->phone);
            $this->assertTrue(Hash::isHashed($customer->password));
            $this->assertFalse(Hash::check('not-the-password', $customer->password));
            $this->get('/admin/users')->assertOk()->assertDontSee($customer->email);
            foreach ($role === 'admin' ? ['users'] : ['users', 'admins'] as $group) {
                $url = "/admin/$group/{$customer->id}";
                $this->get("$url/edit")->assertNotFound();
                $this->put($url, ['role' => 'admin'])->assertNotFound();
                $this->delete($url)->assertNotFound();
            }
        }
        $this->assertDatabaseCount('invitations', 0);
        $this->assertDatabaseCount('users', 4);
    }

    public function test_only_active_admins_can_use_the_form_and_submit(): void
    {
        $this->get('/admin/customers/create')->assertRedirect(route('login'));
        $this->post('/admin/customers')->assertRedirect(route('login'));
        foreach (['editor', 'customer'] as $role) {
            $this->actingAs(User::factory()->create(compact('role')));
            $this->get('/admin/customers/create')->assertForbidden();
            $this->post('/admin/customers')->assertForbidden();
        }
        $this->actingAs(User::factory()->create(['role' => 'admin', 'is_active' => false]));
        $this->post('/admin/customers')->assertRedirect(route('login'));
        $this->assertDatabaseCount('users', 3);
    }

    public function test_validation_rejects_invalid_fields_and_existing_accounts(): void
    {
        $admin = User::factory()->create(['email' => 'staff@example.test']);
        $this->actingAs($admin)->post('/admin/customers', ['email' => [], 'phone' => str_repeat('1', 21)])
            ->assertSessionHasErrors(['name', 'email', 'phone']);
        $this->post('/admin/customers', ['name' => 'Uji', 'email' => 'STAFF@example.test'])->assertSessionHasErrors('email');
        $this->assertDatabaseCount('users', 1);
        $this->assertSame('admin', $admin->fresh()->role);
    }

    public function test_role_migration_preserves_staff_and_refuses_lossy_rollback(): void
    {
        $migration = require database_path('migrations/2026_12_27_000002_add_customer_role_to_users.php');
        $migration->down();
        foreach (['super_admin', 'admin', 'editor'] as $role) {
            User::factory()->create(compact('role'));
        }
        $before = DB::table('users')->orderBy('id')->get()->all();
        $migration->up();
        $this->assertEquals($before, DB::table('users')->orderBy('id')->get()->all());
        User::factory()->create(['role' => 'customer']);
        $this->expectExceptionMessage('Rollback dibatalkan');
        $migration->down();
    }
}
