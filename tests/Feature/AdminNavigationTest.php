<?php

namespace Tests\Feature;

use App\Models\Theme;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminNavigationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_global_lists_keep_old_links_and_offer_scoped_shortcuts(): void
    {
        $admin = User::factory()->create();
        $theme = Theme::create(['name' => 'Minang Premium', 'slug' => 'minang-premium']);
        $order = $admin->invitations()->create(['title' => 'Pasangan uji', 'theme_id' => $theme->id]);
        $guest = $order->guests()->create(['name' => 'Tamu uji']);
        $this->actingAs($admin)->get('/admin/invitations')->assertOk()
            ->assertSee(route('workspace.show', $order))->assertSee(route('admin.invitations.show', $order))
            ->assertSee(route('admin.invitations.edit', $order))->assertSee(route('admin.users.index'))
            ->assertDontSee(route('admin.admins.index'));
        $this->get('/admin/guests?invitation_id='.$order->id)->assertOk()
            ->assertSee(route('workspace.guests.index', $order))->assertSee(route('admin.guests.edit', $guest));
        $this->get(route('admin.guests.show', $guest))->assertOk()->assertSee($guest->link);
        foreach (['themes' => $theme, 'guests' => $guest, 'invitations' => $order] as $name => $record) {
            $this->get(route("admin.$name.create"))->assertOk();
            $this->get(route("admin.$name.edit", $record))->assertOk();
        }
        $this->get('/admin/themes')->assertOk()->assertSee(route('admin.themes.show', $theme));
        $this->get(route('admin.themes.show', $theme))->assertOk()->assertSee($theme->name);
    }

    public function test_staff_and_user_forms_keep_their_own_routes_and_permissions(): void
    {
        $admin = User::factory()->create();
        $super = User::factory()->create(['role' => 'super_admin']);
        $customer = User::factory()->create(['role' => 'customer']);
        $this->actingAs($admin)->get('/admin/admins')->assertForbidden();
        foreach (['users' => $admin, 'admins' => $super] as $name => $actor) {
            $base = '/admin/'.$name;
            $this->actingAs($actor)->get($base)->assertOk()->assertSee($admin->name)->assertDontSee($customer->email);
            $this->get($base.'/'.$admin->id)->assertOk()->assertSee($admin->email);
            $this->get($base.'/'.$customer->id)->assertNotFound();
            $this->get($base.'/'.$admin->id.'/edit')->assertOk()->assertSee(route("admin.$name.update", $admin));
            $form = $this->get($base.'/create')->assertOk()->assertSee(route("admin.$name.store"));
            if ($name === 'users') {
                $form->assertSee('name="phone"', false)->assertDontSee('value="super_admin"', false);
            } else {
                $form->assertDontSee('name="phone"', false)->assertSee('value="super_admin"', false);
            }
            $this->followingRedirects()->from($base.'/create')->post($base, ['role' => 'editor', 'is_active' => '0'])
                ->assertOk()->assertSee('role="alert"', false)->assertSee('value="editor" selected', false)
                ->assertDontSee('name="is_active" value="1" checked', false);
        }
        foreach ([$customer, User::factory()->create(['role' => 'editor'])] as $actor) {
            $this->actingAs($actor)->get('/dashboard')->assertOk()->assertDontSee(route('admin.users.index'));
            $this->get('/admin/users')->assertForbidden();
        }
    }
}
