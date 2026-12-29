<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Theme;
use App\Models\User;
use App\Notifications\CustomerActivation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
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

    public function test_order_form_returns_to_new_customer_without_creating_an_order_or_activating_access(): void
    {
        $form = route('admin.invitations.create');
        $newCustomer = route('admin.customers.create', ['from_order' => 1]);
        $this->actingAs($this->admin)->get($form)->assertOk()->assertSee($newCustomer);
        $this->get($newCustomer)->assertOk()->assertSee('name="from_order" value="1"', false);
        $this->post(route('admin.customers.store'), [
            'from_order' => '1', 'name' => 'Laras', 'email' => 'laras@example.test',
        ])->assertRedirect($form);

        $customer = User::whereEmail('laras@example.test')->sole();
        $this->assertFalse($customer->is_active);
        $this->assertDatabaseCount('invitations', 0);
        $this->get($form)->assertOk()->assertSee($newCustomer)
            ->assertSee('value="'.$customer->id.'" selected>Laras', false)
            ->assertDontSee($this->customer->email);
    }

    public function test_order_form_uses_service_catalog_prices_not_a_theme_base_price(): void
    {
        config(['catalog.themes.elegant-white.self_service' => '125000', 'catalog.themes.elegant-white.full_service' => '0']);
        $this->assertSame(['self_service' => 'Rp125.000', 'full_service' => null], Theme::sole()->catalogPrices());
        $this->actingAs($this->admin)->get(route('admin.invitations.create'))->assertOk()
            ->assertSee('Rp125.000')->assertSee('Harga belum ditetapkan')->assertDontSee('name="price"', false);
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

    public function test_package_and_payment_are_checked_per_order_before_access(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'super_admin']));
        $theme = Theme::sole();
        $theme->update(['is_premium' => true]);
        $data = $this->data + ['user_id' => $this->customer->id, 'is_active' => 1];
        $url = route('admin.invitations.store');
        $this->post($url, $data + ['design_package' => 'free', 'is_paid' => 1])->assertSessionHasErrors('design_package');
        $this->post($url, $data + ['design_package' => 'premium'])->assertSessionHasNoErrors();
        $order = Invitation::sole();
        $this->assertFalse($order->readyForAccess());
        $this->put($url.'/'.$order->id, $this->data + ['is_paid' => 1])->assertSessionHasNoErrors();
        $this->assertTrue($order->refresh()->readyForAccess());
        $theme->update(['is_active' => false]);
        $this->assertFalse($order->refresh()->readyForAccess());
    }

    public function test_initial_color_is_scoped_to_theme_package_and_creation_only(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'super_admin']));
        $url = route('admin.invitations.store');
        $this->get($url.'/create')->assertOk()->assertSee('Warna awal undangan')->assertSee('white-sage');
        $data = ['user_id' => $this->customer->id, 'service_type' => 'self_service'] + $this->data;
        $this->post($url, ['color_variant' => 'navy-gold', 'design_package' => 'premium'] + $data)->assertSessionHasErrors('color_variant');
        $this->post($url, ['color_variant' => 'white-sage'] + $data)->assertSessionHasErrors('color_variant');
        $this->assertDatabaseCount('invitations', 0);
        $this->post($url, ['color_variant' => 'white-sage', 'design_package' => 'premium'] + $data)->assertSessionHasNoErrors();
        $order = Invitation::sole();
        $this->assertSame('white-sage', $order->colorVariant());
        $this->put($url.'/'.$order->id, ['color_variant' => 'cream-brown'] + $this->data)->assertSessionHasErrors('color_variant');
        $this->assertSame('white-sage', $order->fresh()->colorVariant());
    }

    public function test_both_services_reach_distribution_and_keep_data_after_an_admin_design_change(): void
    {
        Notification::fake();
        $this->customer->update(['is_active' => true]);
        $premium = Theme::create(['name' => 'Minang', 'slug' => 'minang-premium', 'is_premium' => true]);
        $this->withSession(['pending_customers' => [$this->admin->id => [$this->customer->id => $this->customer->email]]]);
        foreach (['self_service', 'full_service'] as $service) {
            $full = $service === 'full_service';
            $data = ['service_type' => $service, 'title' => 'Acara '.$service, 'is_paid' => 1, 'is_active' => 1] + $this->data;
            $variant = $full ? 'white-sage' : 'ivory-champagne';
            $this->actingAs($this->admin)->post(route('admin.invitations.store'), $data + ['user_id' => $this->customer->id, 'color_variant' => $variant])
                ->assertSessionHasNoErrors();
            $order = $this->customer->invitations()->where('service_type', $service)->sole();
            $this->post(route('admin.invitations.access', $order))->assertSessionHas('success');
            $mail = Notification::sent($this->customer, CustomerActivation::class)->last()->toMail($this->customer);
            $this->assertSame(route('workspace.show', $order), $mail->actionUrl);
            $this->actingAs($this->customer)->get($mail->actionUrl)->assertOk();
            $notes = route('workspace.service-notes', $order);
            $materials = ['kind' => 'materials', 'revision' => $order->revision(), 'note' => 'Foto dikirim melalui WhatsApp'];
            if ($full) {
                $this->post($notes, $materials)->assertSessionHasNoErrors();
                $this->post($notes, ['kind' => 'approval', 'confirmed' => '1'] + $materials)->assertForbidden();
                $this->actingAs($this->admin)->get($mail->actionUrl)->assertSee($materials['note']);
            } else {
                $this->post($notes, $materials)->assertForbidden();
            }
            $publisher = $full ? $this->admin : $this->customer;
            $this->assertSame($variant, $order->colorVariant());
            $this->actingAs($publisher)->put(route(($full ? 'admin.' : '').'invitations.couple.update', $order), [
                'groom_name' => 'Arga', 'bride_name' => 'Laras',
            ])->assertSessionHas('success');
            $this->actingAs($this->customer)->post(route('workspace.guests.store', $order), ['name' => 'Dina', 'phone' => '081200000100'])
                ->assertSessionHasNoErrors();
            $guest = $order->guests()->sole();
            $link = $guest->link;
            $publish = route('invitations.publish', $order);
            $approve = route('invitations.approve', $order);
            $revision = $order->revision();
            if ($full) {
                $this->post($approve, compact('revision'))->assertSessionHas('success');
            }
            $this->actingAs($publisher)->post($publish)->assertSessionHas('success');
            $share = route('workspace.guests.share', $order);
            $this->actingAs($this->customer)->get($share)->assertSee($link)->assertSee(rawurlencode($link));
            $this->get($link.'?variant=white-silver')->assertOk()->assertSee('Arga')
                ->assertSee('data-variant="'.($full ? 'white-sage' : 'ivory-champagne').'"', false);
            $order->rsvps()->create(['guest_id' => $guest->id, 'attendance' => 'hadir', 'guest_count' => 1]);
            $order->wishes()->create(['guest_id' => $guest->id, 'guest_name' => 'Dina', 'message' => 'Selamat']);
            $snapshot = fn () => collect(['couple', 'guests', 'rsvps', 'wishes', 'visitorLogs'])
                ->map(fn ($relation) => $order->$relation()->get()->map->getRawOriginal()->all())->all();
            $before = $snapshot();
            $update = route('admin.invitations.update', $order);
            $change = ['theme_id' => $premium->id] + $data;
            $this->put($update, $change)->assertForbidden();
            $this->actingAs($this->admin)->put($update, $change)->assertSessionHasErrors('design_package');
            $this->put($update, $change + ['design_package' => 'premium'])->assertSessionHasNoErrors();
            $this->assertSame($premium->id, $order->refresh()->theme_id);
            $this->assertNull(\App\Models\Setting::getValue($order->id, 'color_variant'));
            $this->assertSame('maroon-gold', $order->colorVariant());
            $this->assertNull($order->published_at);
            $this->get($link)->assertNotFound();
            if ($full) {
                $this->post($publish)->assertForbidden();
                $this->actingAs($this->customer)->post($approve, compact('revision'))->assertStatus(409);
                $this->post($approve, ['revision' => $order->revision()])->assertSessionHas('success');
            }
            $this->actingAs($publisher)->post($publish)->assertSessionHas('success');
            $this->assertSame($before, $snapshot());
            $this->assertSame($link, $guest->fresh()->link);
            $this->actingAs($this->customer)->get($share)->assertSee(rawurlencode($link));
            $this->get($link)->assertOk()->assertViewIs('templates.minang-premium.index')->assertSee('Laras');
        }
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
