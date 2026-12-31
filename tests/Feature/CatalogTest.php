<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->assertTrue(app()->environment('testing'));
        $this->assertSame('sqlite', DB::getDefaultConnection());
        $this->assertSame(':memory:', DB::connection()->getDatabaseName());
        config(['telescope.storage.database.connection' => 'sqlite', 'catalog.whatsapp' => null]);
        $this->artisan('migrate')->assertSuccessful();
        $this->withoutVite();
        foreach (['minang-premium' => 'Minang Premium', 'elegant-white' => 'Elegant White'] as $slug => $name) {
            Theme::create(compact('slug', 'name') + ['order' => $slug === 'minang-premium' ? 1 : 2, 'price' => 123]);
            config(["catalog.themes.$slug.self_service" => null, "catalog.themes.$slug.full_service" => null]);
        }
    }

    public function test_admin_can_price_each_service_without_changing_existing_orders(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $minang = Theme::whereSlug('minang-premium')->firstOrFail();
        $white = Theme::whereSlug('elegant-white')->firstOrFail();
        $minang->update(['settings' => ['other' => 'preserved']]);
        $order = $admin->invitations()->create(['title' => 'Pesanan lama', 'theme_id' => $minang->id]);
        $before = $order->fresh()->getAttributes();
        config(['catalog.themes.minang-premium.self_service' => 50000]);
        $this->actingAs($admin)->get('/admin/prices')->assertOk()->assertSee('Rp50.000')
            ->assertSee('Minang Premium')->assertSee('Elegant White');
        $prices = [
            $minang->id => ['self_service' => '125000', 'full_service' => '250000'],
            $white->id => ['self_service' => '99000', 'full_service' => '199000'],
        ];
        $this->put('/admin/prices', compact('prices'))->assertRedirect('/admin/prices')->assertSessionHasNoErrors();
        $this->get('/admin/prices')->assertOk()->assertSee('value="125000"', false);
        $this->get('/katalog')->assertOk()->assertSeeInOrder(['Rp125.000', 'Rp250.000', 'Rp99.000', 'Rp199.000']);
        $this->get('/katalog/elegant-white/layanan?service_type=full_service')->assertSee('Harga: Rp199.000');
        $this->get('/admin/invitations/create')->assertOk()->assertSee('Rp125.000');
        $prices[$minang->id]['self_service'] = '';
        $prices[$white->id]['full_service'] = '';
        $this->actingAs(User::factory()->create(['role' => 'super_admin']))->put('/admin/prices', compact('prices'))
            ->assertSessionHasNoErrors()->assertRedirect('/admin/prices');
        $this->assertSame(['self_service' => 'Rp50.000', 'full_service' => 'Rp250.000'], $minang->fresh()->catalogPrices());
        $this->assertNull($white->fresh()->catalogPrices()['full_service']);
        $this->assertSame('preserved', $minang->fresh()->settings['other']);
        $this->assertSame($before, $order->fresh()->getAttributes());
    }

    public function test_catalog_price_changes_require_admin_access_and_valid_complete_input(): void
    {
        $this->get('/admin/prices')->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create(['role' => 'customer']))->get('/admin/prices')->assertForbidden();
        $this->put('/admin/prices')->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $prices = Theme::all()->mapWithKeys(fn ($theme) => [$theme->id => ['self_service' => '100', 'full_service' => null]])->all();
        $id = array_key_last($prices);
        foreach (['0', '-1', '1.5', '1e5', '1000000000000', ['123']] as $bad) {
            $prices[$id]['full_service'] = $bad;
            $this->put('/admin/prices', compact('prices'))->assertSessionHasErrors("prices.$id.full_service");
        }
        unset($prices[$id]['full_service']);
        $this->put('/admin/prices', compact('prices'))->assertSessionHasErrors("prices.$id.full_service");
        $this->assertSame(0, Theme::whereNotNull('settings')->count());
    }

    public function test_home_connects_public_demos_services_and_account_without_creating_orders(): void
    {
        Theme::create(['slug' => 'classic-white', 'name' => 'Unsupported', 'order' => 0]);
        $this->get('/')->assertOk()->assertViewIs('front.catalog.home')
            ->assertSee(route('login'))->assertSee(route('catalog.index'))->assertDontSee('Unsupported')
            ->assertSee(route('demo.show', 'minang-premium'))->assertSee(route('demo.show', 'elegant-white'))
            ->assertSee(route('catalog.services', 'minang-premium'))->assertSee(route('catalog.services', 'elegant-white'))
            ->assertSee('Buat Sendiri')->assertSee('Terima Beres')->assertDontSee('wa.me/');
        $this->get('/katalog')->assertSee('href="'.route('home').'"', false);
        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('invitations', 0);
        config(['catalog.whatsapp' => '12025550123']);
        $this->actingAs(User::factory()->create())->get('/')->assertOk()
            ->assertSee(route('dashboard'))->assertDontSee(route('login'))->assertSee('https://wa.me/12025550123');
    }

    public function test_home_omits_inactive_demos_and_invalid_contact(): void
    {
        config(['catalog.whatsapp' => '+123']);
        Theme::where('slug', 'minang-premium')->update(['is_active' => false]);
        $this->get('/')->assertOk()->assertDontSee('minang-premium')->assertSee('elegant-white')->assertDontSee('wa.me/');
        Theme::query()->update(['is_active' => false]);
        $this->get('/')->assertOk()->assertSee('Belum ada desain')->assertDontSee('/demo/')->assertSee(route('login'));
    }

    public function test_gallery_filters_only_available_designs(): void
    {
        foreach (['minangkabau-emas', 'classic-white'] as $slug) {
            Theme::create(['slug' => $slug, 'name' => $slug]);
            $this->get("/katalog/$slug/layanan")->assertNotFound()->assertSee('Kembali ke katalog');
        }
        $this->get('/katalog')->assertOk()->assertSeeInOrder(['minang-premium/preview.webp', 'elegant-white/preview.webp'])
            ->assertDontSee('minangkabau-emas')->assertDontSee('classic-white')->assertSee('Harga belum tersedia')
            ->assertDontSee('Gratis')->assertDontSee('Rp123')->assertSee('Masuk');
        $this->get('/katalog?q=ELEGANT-w&category=Botani')->assertOk()->assertSee('Elegant White')->assertDontSee('Minang Premium')
            ->assertSee(route('demo.show', ['elegant-white', 'q' => 'ELEGANT-w', 'category' => 'Botani']));
        $this->get('/katalog?q=ang%20PRE')->assertSee('Minang Premium')->assertDontSee('Elegant White');
        $this->get('/katalog?q=minang&category=Botani')->assertSee('Tidak ada desain')->assertSee('Hapus filter');
        Theme::query()->update(['is_active' => false]);
        $this->get('/katalog')->assertSee('Belum ada desain')->assertDontSee('Lihat Demo');
    }

    public function test_palette_survives_demo_service_selection_and_whatsapp_without_creating_an_order(): void
    {
        config(['catalog.whatsapp' => '12025550123']);
        foreach (config('invitation-colors') as $slug => $colors) {
            foreach ($colors as $variant => [$label]) {
                $suffix = $variant === array_key_first($colors) ? '' : '-'.$variant;
                $image = "themes/$slug/preview$suffix.webp";
                $this->assertFileExists(public_path($image));
                $query = ['q' => $slug, 'variant' => $variant];
                $demo = route('demo.show', [$slug] + $query);
                $this->get(route('catalog.index', $query))->assertOk()->assertSee($demo)
                    ->assertSee(route('catalog.services', [$slug] + $query))->assertSee($label)
                    ->assertSee('<img src="'.asset($image).'"', false);
                $preview = $this->get($demo)->assertOk()->assertSee('data-variant="'.$variant.'"', false)
                    ->assertSee(route('catalog.index', $query).'#tema-'.$slug);
                foreach (['self_service', 'full_service'] as $service) {
                    config(["catalog.themes.$slug.$service" => 45000]);
                    $url = route('catalog.services', [$slug, 'service_type' => $service] + $query);
                    $preview->assertSee($url);
                    $page = $this->get($url)->assertOk()->assertSee('Warna: '.$label)->assertSee($demo);
                    $page->assertSee('href="'.e($page->viewData('order')).'">Kirim ke WhatsApp Admin</a>', false);
                    $redirect = $this->get($page->viewData('order'))->assertRedirect();
                    $this->assertStringContainsString(rawurlencode("\nWarna: $label\n"), $redirect->headers->get('Location'));
                }
            }
        }
        foreach (['/demo/minang-premium', '/katalog/minang-premium/layanan', '/katalog/minang-premium/pesan'] as $path) {
            $this->get($path.'?variant=white-sage')->assertNotFound();
            $this->get($path.'?variant[]=navy-gold')->assertNotFound();
        }
        $this->assertDatabaseCount('invitations', 0);
        $this->assertDatabaseCount('settings', 0);
    }

    public function test_incomplete_offers_never_link_to_whatsapp(): void
    {
        $url = '/katalog/minang-premium/layanan?service_type=self_service';
        foreach ([[null, 45000], ['+12345', 45000], ['12025550123', 0], ['12025550123', null]] as [$number, $price]) {
            config(['catalog.whatsapp' => $number, 'catalog.themes.minang-premium.self_service' => $price]);
            $this->get($url)->assertOk()->assertSee('Salin draf')->assertDontSee('Kirim ke WhatsApp Admin')->assertDontSee('wa.me');
            $this->get(str_replace('layanan', 'pesan', $url).'&price=Rp45.000')->assertOk()->assertDontSee('Kirim ke WhatsApp Admin');
        }
        $this->get($url.'x')->assertNotFound();
        $this->get('/katalog/minang-premium/layanan?service_type[]=x')->assertNotFound();
    }

    public function test_catalog_keeps_an_existing_invitation_and_guest_unchanged(): void
    {
        $user = User::factory()->create();
        $invitation = Invitation::create(['title' => 'Simulasi', 'user_id' => $user->id, 'theme_id' => Theme::first()->id]);
        $guest = $invitation->guests()->create(['name' => 'Simulasi', 'total_views' => 3]);
        $snapshot = fn () => array_map(fn ($model) => $model->fresh()->getAttributes(), [$user, $invitation, $guest]);
        $before = $snapshot();
        config(['catalog.whatsapp' => '12025550123', 'catalog.themes.elegant-white.full_service' => 45000]);
        $this->get('/katalog')->assertOk();
        $this->get('/demo/elegant-white')->assertOk();
        $page = $this->get('/katalog/elegant-white/layanan?service_type=full_service')->assertOk();
        $this->get($page->viewData('order'))->assertRedirect();
        $this->assertSame($before, $snapshot());
        $this->assertDatabaseCount('visitor_logs', 0);
        $this->assertGuest();
    }

    public function test_direct_and_demo_paths_build_only_a_draft_and_recheck_the_offer(): void
    {
        config(['catalog.whatsapp' => '12025550123']);
        foreach (Theme::all() as $theme) {
            $slug = $theme->slug;
            $filters = ['q' => $slug, 'category' => config("catalog.themes.$slug.category")];
            $catalog = route('catalog.index', $filters);
            $demo = route('demo.show', [$slug] + $filters);
            $direct = route('catalog.services', [$slug] + $filters);
            $this->get($catalog)->assertSee($direct)->assertSee($demo);
            $this->get($direct)->assertOk()->assertDontSee(' checked', false)->assertDontSee('Kirim ke WhatsApp Admin');
            foreach (['self_service' => 'Buat Sendiri', 'full_service' => 'Terima Beres'] as $key => $label) {
                config(["catalog.themes.$slug.$key" => 45000]);
                $url = route('catalog.services', [$slug, 'service_type' => $key] + $filters);
                $this->get($demo)->assertSee($url)->assertSee($catalog.'#tema-'.$slug);
                $page = $this->get($url)->assertOk()->assertSee('Kirim ke WhatsApp Admin')->assertSee('Rp45.000')->assertViewHas('selected', $key);
                $order = $page->viewData('order');
                $color = $slug === 'minang-premium' ? 'Maroon Gold' : 'Ivory Champagne';
                $draft = "Halo Admin, saya ingin memesan tema {$theme->name} (kode: $slug).\nLayanan: $label\nWarna: $color\nHarga: Rp45.000";
                $this->get($order)->assertRedirect('https://wa.me/12025550123?text='.rawurlencode($draft));
                config(["catalog.themes.$slug.$key" => 46000]);
                $this->get($order)->assertOk()->assertSee('Rp46.000');
            }
            $theme->update(['is_active' => false]);
            $this->get($order)->assertNotFound()->assertSee('Kembali ke katalog');
        }
        $this->assertGuest();
        foreach (['users', 'invitations', 'guests', 'visitor_logs', 'rsvps', 'wishes'] as $table) {
            $this->assertDatabaseCount($table, 0);
        }
    }
}
