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

    public function test_incomplete_offers_never_link_to_whatsapp(): void
    {
        $url = '/katalog/minang-premium/layanan?service_type=self_service';
        foreach ([[null, 45000], ['+12345', 45000], ['12025550123', 0], ['12025550123', null]] as [$number, $price]) {
            config(['catalog.whatsapp' => $number, 'catalog.themes.minang-premium.self_service' => $price]);
            $this->get($url)->assertOk()->assertSee('Salin draf')->assertDontSee('Pesan Tema')->assertDontSee('wa.me');
            $this->get(str_replace('layanan', 'pesan', $url).'&price=Rp45.000')->assertOk()->assertDontSee('Pesan Tema');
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
            $this->get($direct)->assertOk()->assertDontSee(' checked', false)->assertDontSee('Pesan Tema');
            foreach (['self_service' => 'Buat Sendiri', 'full_service' => 'Terima Beres'] as $key => $label) {
                config(["catalog.themes.$slug.$key" => 45000]);
                $url = route('catalog.services', [$slug, 'service_type' => $key] + $filters);
                $this->get($demo)->assertSee($url)->assertSee($catalog.'#tema-'.$slug);
                $page = $this->get($url)->assertOk()->assertSee('Pesan Tema')->assertSee('Rp45.000')->assertViewHas('selected', $key);
                $order = $page->viewData('order');
                $draft = "Halo Admin, saya ingin memesan tema {$theme->name} (kode: $slug).\nLayanan: $label\nHarga: Rp45.000";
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
