<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Theme;
use App\Models\User;
use App\View\InvitationTemplateResolver;
use Database\Seeders\ElegantWhiteThemeSeeder;
use Database\Seeders\ThemeSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Js;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class InvitationTemplateAvailabilityTest extends TestCase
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

    private function theme(string $slug, bool $active = true): Theme
    {
        return Theme::create(['name' => $slug, 'slug' => $slug, 'is_active' => $active]);
    }

    private function invitation(Theme $theme): Invitation
    {
        return Invitation::create(['title' => 'Simulasi', 'theme_id' => $theme->id, 'user_id' => auth()->id()]);
    }

    public function test_private_preview_checks_access_and_uses_the_assigned_theme_without_guests(): void
    {
        $owner = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $this->actingAs($owner);
        $invitation = $this->invitation($this->theme('minangkabau-emas', false));
        $url = route('invitations.preview', $invitation);
        $this->get(route('admin.invitations.show', $invitation))->assertOk()
            ->assertSee('href="'.$url.'"', false)->assertSee('<iframe src="'.$url.'"', false);
        $response = $this->get($url.'?theme=elegant-white&mode=guest&token=ignored')->assertOk()
            ->assertViewIs('templates.minang-premium.index')->assertViewHas('mode', 'preview')
            ->assertViewHas('isPublic', false)->assertViewHas('invitationConfig', fn ($config) => $config['token'] === null);
        $response->assertSee('Pratinjau pribadi')->assertSee('Belum diisi: data mempelai dan jadwal acara.')
            ->assertSee(route('admin.invitations.show', $invitation))->assertDontSee('service_type')
            ->assertDontSee('rsvpForm(')->assertDontSee('wishBoard(');
        $this->assertNull($response->viewData('guest'));
        $this->assertTrue($response->headers->hasCacheControlDirective('no-store'));
        $this->assertDatabaseCount('guests', 0);

        auth()->logout();
        $this->get($url)->assertRedirect(route('login'));
        foreach (['admin', 'editor'] as $role) {
            $this->actingAs(User::factory()->create(['role' => $role, 'is_active' => true]))->get($url)->assertForbidden();
        }
        $this->actingAs(User::factory()->create(['role' => 'super_admin', 'is_active' => false]))
            ->get($url)->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create(['role' => 'super_admin', 'is_active' => true]))->get($url)->assertOk();
        $invitation->update(['theme_id' => $this->theme('missing-template')->id]);
        $this->get($url)->assertNotFound();
    }

    public function test_public_demo_uses_only_sample_data_and_the_requested_design(): void
    {
        foreach (['minang-premium', 'elegant-white'] as $slug) {
            $this->theme($slug);
            $url = route('demo.show', ['slugTema' => $slug], false);
            $this->assertSame("/demo/$slug", $url);
            $this->get($url.'?mode=guest&token=ignored&theme=other')
                ->assertOk()->assertViewIs("templates.$slug.index")
                ->assertViewHas('mode', 'demo')
                ->assertViewHas('invitation', fn (Invitation $invitation) => ! $invitation->exists)
                ->assertViewHas('invitationConfig', fn (array $config) => $config['token'] === null)
                ->assertSee('Arga Pradana')->assertSee('Laras Wulandari')
                ->assertSee('Demo undangan')->assertSee('Pilih layanan untuk tema ini')
                ->assertSee('Kami bisa menambahkan lagu pilihan Anda ke undangan.')
                ->assertSee('self_service')->assertSee('full_service')->assertDontSee('Kembali ke editor')
                ->assertSee('Contoh jawaban')->assertSee('Contoh ucapan')
                ->assertDontSee('rsvpForm(')->assertDontSee('wishBoard(')
                ->assertSee("themes/$slug/css/style.css");
        }

        $this->assertGuest();
        $this->assertDatabaseCount('invitations', 0);
        $this->assertDatabaseCount('guests', 0);
        $this->post('/demo/elegant-white')->assertMethodNotAllowed();
    }

    public function test_demo_requires_an_active_registered_theme_with_its_own_view(): void
    {
        $this->theme('minang-premium', false);
        $this->theme('minangkabau-emas');
        $this->theme('minangkabau-hijau');
        $this->theme('classic-white');

        foreach (['minang-premium', 'elegant-white', 'minangkabau-emas', 'minangkabau-hijau',
            'classic-white', 'Elegant_White', 'elegant-white/extra'] as $slug) {
            $this->get("/demo/$slug")->assertNotFound();
        }
    }

    public function test_elegant_white_registration_preserves_existing_themes_and_admin_changes(): void
    {
        $this->seed(ThemeSeeder::class);

        $classic = Theme::where('slug', 'classic-white')->sole();
        $letter = Theme::active()->where('slug', 'elegant-white')->sole();
        $this->assertSame('Elegant White', $letter->name);
        $this->assertSame('templates.elegant-white.index', app(InvitationTemplateResolver::class)->resolve($letter->slug, false));

        $letter->update(['is_active' => false, 'price' => 125]);
        $this->seed(ElegantWhiteThemeSeeder::class);

        $this->assertSame($classic->getAttributes(), $classic->fresh()->getAttributes());
        $registered = Theme::where('slug', 'elegant-white')->sole();
        $this->assertTrue($registered->is($letter));
        $this->assertFalse($registered->is_active);
        $this->assertSame('125.00', $registered->price);
    }

    public function test_new_invitations_require_an_active_theme_with_its_own_view(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin', 'is_active' => true]));
        $installed = $this->theme('minang-premium', false);
        $missing = $this->theme('minangkabau-biru');
        $alias = $this->theme('minangkabau-emas');
        $this->get(route('admin.invitations.create'))->assertOk()->assertSee('Belum ada template yang tersedia');

        foreach ([$installed, $missing, $alias] as $theme) {
            $this->post(route('admin.invitations.store'), ['title' => 'Baru', 'theme_id' => $theme->id])
                ->assertSessionHasErrors(['theme_id' => 'Tema tidak tersedia. Pilih tema lain.']);
        }
        $this->assertDatabaseCount('invitations', 0);

        $installed->update(['is_active' => true]);
        $this->get(route('admin.invitations.create'))->assertOk()->assertSee('Pilih tema undangan')
            ->assertSee($installed->name)->assertDontSee($missing->name)->assertDontSee($alias->name);
        $customer = User::factory()->create(['role' => 'customer']);
        $this->withSession(['pending_customers' => [auth()->id() => [$customer->id => $customer->email]]]);
        $this->followingRedirects()->post(route('admin.invitations.store'), ['title' => 'Baru', 'theme_id' => (string) $installed->id,
            'user_id' => $customer->id, 'service_type' => 'full_service', 'max_guests' => 50])
            ->assertOk()->assertViewIs('admin.invitations.show')->assertSee('selected>'.$installed->name.'</option>', false);
        $this->assertDatabaseHas('invitations', ['title' => 'Baru', 'theme_id' => $installed->id]);
    }

    public function test_only_the_current_alias_or_inactive_theme_can_be_retained(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin', 'is_active' => true]));
        $current = $this->theme('minangkabau-emas');
        $other = $this->theme('minangkabau-hijau');
        $inactive = $this->theme('minang-premium', false);
        $invitation = $this->invitation($current);
        $url = route('admin.invitations.update', $invitation);

        foreach (['edit', 'show'] as $page) {
            $this->get(route("admin.invitations.$page", $invitation))->assertOk()
                ->assertSee('selected>'.$current->name.'</option>', false)->assertDontSee($other->name)
                ->assertDontSee('>'.$inactive->name.'</option>', false);
        }
        foreach ([$other, $inactive] as $theme) {
            $this->put($url, ['title' => 'Ditolak', 'theme_id' => $theme->id])->assertSessionHasErrors('theme_id');
        }
        $this->assertSame($current->id, $invitation->refresh()->theme_id);
        foreach ([$invitation, $this->invitation($inactive)] as $existing) {
            $this->put(route('admin.invitations.update', $existing), ['title' => 'Tetap', 'theme_id' => $existing->theme_id])
                ->assertSessionHasNoErrors()->assertRedirect();
            $this->assertDatabaseHas('invitations', ['id' => $existing->id, 'theme_id' => $existing->theme_id, 'title' => 'Tetap']);
        }
    }

    public function test_missing_current_template_requires_explicit_replacement(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin', 'is_active' => true]));
        $missing = $this->theme('minangkabau-biru');
        $installed = $this->theme('minang-premium');
        $invitation = $this->invitation($missing);
        $url = route('admin.invitations.update', $invitation);
        $this->get(route('admin.invitations.edit', $invitation))->assertOk()
            ->assertSee('disabled selected>Template sebelumnya tidak tersedia. Pilih pengganti', false)
            ->assertSee($installed->name)->assertDontSee($missing->name);
        foreach ([null, $missing->id] as $id) {
            $this->put($url, ['title' => 'Ditolak', 'theme_id' => $id])->assertSessionHasErrors('theme_id');
        }
        $this->assertSame($missing->id, $invitation->refresh()->theme_id);
        $this->put($url, ['title' => 'Ganti', 'theme_id' => $installed->id])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame($installed->id, $invitation->refresh()->theme_id);
    }

    public function test_missing_template_returns_404_without_recording_first_or_repeat_visits(): void
    {
        $invitation = $this->invitation($this->theme('minangkabau-biru'));
        foreach (['unopened' => 0, 'opened' => 3] as $status => $views) {
            $guest = $invitation->guests()->create(['name' => 'Simulasi', 'status' => $status, 'total_views' => $views]);
            $before = $guest->refresh()->getAttributes();
            $this->get(route('invitation.show', [$invitation->slug, $guest->token]))->assertNotFound();
            $this->assertSame($before, $guest->refresh()->getAttributes());
        }
        $this->get(route('invitation.show', [$invitation->slug, 'publik']))->assertOk()->assertViewIs('front.invitation.show');
    }

    public function test_existing_aliases_render_minang_premium_for_simulated_guests(): void
    {
        foreach (['minangkabau-emas', 'minangkabau-hijau'] as $slug) {
            $invitation = $this->invitation($this->theme($slug));
            $guest = $invitation->guests()->create(['name' => 'Simulasi']);
            $this->get(route('invitation.show', [$invitation->slug, $guest->token]))
                ->assertOk()->assertViewIs('templates.minang-premium.index');
            $this->assertSame(1, $guest->refresh()->total_views);
        }
    }

    public static function minangThemes(): array
    {
        return [
            'langsung' => ['minang-premium'],
            'emas' => ['minangkabau-emas'],
            'hijau' => ['minangkabau-hijau'],
        ];
    }

    private function populatedInvitation(string $slug): Invitation
    {
        $invitation = $this->invitation($this->theme($slug));
        $invitation->couple()->create([
            'groom_name' => 'Ali Simulasi', 'groom_nickname' => 'Ali',
            'bride_name' => 'Ayu Simulasi', 'bride_nickname' => 'Ayu',
            'groom_parents' => 'Johan & Ani', 'bride_parents' => 'Dodi & Ida',
            'groom_photo' => 'couples/ali.jpg', 'bride_photo' => 'https://example.test/ayu.jpg',
            'cover_image' => 'couples/sampul.jpg', 'quote' => 'Kami & keluarga <bersama>',
        ]);
        $invitation->events()->createMany([
            ['type' => 'akad', 'name' => 'Akad Simulasi', 'date' => '2027-05-01',
                'time_start' => '08:00:00', 'location' => 'Bukittinggi', 'order' => 1,
                'location_detail' => 'Jalan Simulasi 17', 'maps_url' => 'https://www.google.com/maps?q=Bukittinggi'],
            ['type' => 'resepsi', 'name' => 'Resepsi Simulasi', 'date' => '2027-05-02',
                'time_start' => '10:15:00', 'location' => 'Padang', 'order' => 2, 'is_main' => true],
        ]);
        $invitation->stories()->create(['title' => 'Pertemuan Simulasi', 'description' => 'Kisah kami',
            'date' => '2025-01-01', 'photo' => 'stories/pertemuan.jpg']);
        $invitation->galleries()->create(['type' => 'photo', 'file_path' => 'galeri/simulasi.jpg']);
        $invitation->gifts()->create(['bank_name' => 'Bank Simulasi', 'account_number' => '000000', 'account_holder' => 'Ali']);
        $invitation->musics()->create(['title' => 'Audio simulasi', 'file_path' => 'musik/simulasi.mp3']);

        return $invitation;
    }

    #[TestWith(['minang-premium'])]
    #[TestWith(['minangkabau-emas'])]
    #[TestWith(['minangkabau-hijau'])]
    #[TestWith(['elegant-white'])]
    public function test_preview_and_demo_preserve_published_content_and_guest_activity(string $slug): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin', 'is_active' => true]));
        $invitation = $this->populatedInvitation($slug);
        $invitation->update(['published_at' => now(), 'is_active' => true]);
        $invitation->settings()->create(['key' => 'allow_wishes', 'value' => false]);
        $first = $invitation->guests()->create(['name' => 'Tamu belum membuka']);
        $guest = $invitation->guests()->create(['name' => 'Tamu sudah menjawab']);
        $params = [$invitation->slug, $guest->token];
        $this->get(route('invitation.show', $params))->assertOk()->assertDontSee('Pilih layanan untuk tema ini')
            ->assertDontSee('Kami bisa menambahkan lagu pilihan Anda ke undangan.');
        $this->postJson(route('front.visitor.log', $params), ['duration' => 30])->assertOk();
        $this->postJson(route('front.rsvp.store', $params), ['attendance' => 'hadir', 'guest_count' => 2])->assertOk();
        $wish = $this->postJson(route('front.wishes.store', $params), ['message' => 'Pesan asli tamu'])->assertOk()->json('wish.id');
        $this->postJson(route('front.wishes.like', $wish), ['token' => $guest->token])->assertOk();

        $snapshot = fn () => collect(['invitations', 'themes', 'couples', 'events', 'stories', 'galleries', 'gifts',
            'musics', 'invitation_music', 'settings', 'guests', 'visitor_logs', 'rsvps', 'wishes'])
            ->mapWithKeys(fn ($table) => [$table => DB::table($table)->get()->toJson()])->all();
        $before = $snapshot();
        $this->travel(1)->hour();
        $url = route('invitations.preview', $invitation);
        $theme = $slug === 'elegant-white' ? $slug : 'minang-premium';
        for ($i = 0; $i < 2; $i++) {
            $this->get(route('admin.invitations.show', $invitation))->assertOk()
                ->assertSee('href="'.$url.'"', false)->assertSee('<iframe src="'.$url.'"', false)->assertDontSee($first->token);
            $this->get($url)->assertOk()->assertViewIs("templates.$theme.index")
                ->assertDontSee('Kami bisa menambahkan lagu pilihan Anda ke undangan.')
                ->assertSee('Ali Simulasi')->assertSee('Contoh jawaban')->assertDontSee('Contoh ucapan')
                ->assertDontSee('service_type')->assertDontSee('rsvpForm(')->assertDontSee('wishBoard(')
                ->assertDontSee($first->token)->assertDontSee($guest->token)->assertDontSee('Pesan asli tamu');
            if ($slug === $theme) {
                $this->get(route('demo.show', $slug))->assertOk()->assertSee('Arga Pradana')
                    ->assertDontSee('Ali Simulasi')->assertDontSee($first->token)->assertDontSee('Pesan asli tamu');
            }
            $this->assertSame($before, $snapshot());
        }
    }

    public function test_guest_actions_require_a_matching_invitation_and_guest(): void
    {
        $invitation = $this->invitation($this->theme('elegant-white'));
        $guest = $invitation->guests()->create(['name' => 'Tamu']);
        $other = $this->invitation($invitation->theme)->guests()->create(['name' => 'Tamu lain']);
        $wish = $invitation->wishes()->create(['guest_id' => $guest->id, 'guest_name' => $guest->name,
            'message' => 'Selamat', 'is_approved' => true, 'likes' => 3]);
        $like = route('front.wishes.like', $wish);
        $this->postJson($like)->assertNotFound();
        foreach (['preview', $other->token] as $token) {
            $params = [$invitation->slug, $token];
            $this->postJson(route('front.rsvp.store', $params), ['attendance' => 'hadir', 'guest_count' => 1])->assertNotFound();
            $this->getJson(route('front.wishes.index', $params))->assertNotFound();
            $this->postJson(route('front.wishes.store', $params), ['message' => 'Uji'])->assertNotFound();
            $this->postJson(route('front.visitor.log', $params))->assertNotFound();
            $this->postJson($like, compact('token'))->assertNotFound();
        }
        $wish->update(['is_hidden' => true]);
        $this->postJson($like, ['token' => $guest->token])->assertNotFound();
        $this->assertSame(3, $wish->fresh()->likes);
        $this->assertDatabaseCount('visitor_logs', 0);
        $this->assertDatabaseCount('rsvps', 0);
        $this->assertDatabaseCount('wishes', 1);
    }

    public function test_admin_can_switch_templates_both_ways_without_changing_content_or_sections(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin', 'is_active' => true]));
        $invitation = $this->populatedInvitation('minang-premium');
        $minang = $invitation->theme;
        $this->seed(ElegantWhiteThemeSeeder::class);
        $letter = Theme::where('slug', 'elegant-white')->sole();
        $guest = $invitation->guests()->create(['name' => 'Tamu Simulasi']);
        $params = [$invitation->slug, $guest->token];
        $url = route('invitation.show', $params);
        $this->postJson(route('front.rsvp.store', $params), ['attendance' => 'hadir', 'guest_count' => '2'])
            ->assertOk()->assertJsonPath('status', 'success');
        $this->postJson(route('front.wishes.store', $params), ['message' => 'Selamat menikah!'])->assertOk();

        foreach (['show_timeline' => false, 'show_gallery' => true, 'show_music' => 'off',
            'allow_rsvp' => true, 'allow_wishes' => false] as $key => $value) {
            $invitation->settings()->create(compact('key', 'value'));
        }
        $initial = $this->get($url)->assertOk()->assertViewIs('templates.minang-premium.index');

        // Compare before the next guest visit, which legitimately increments view counters.
        $snapshot = function () use ($invitation) {
            $data = ['invitation' => $invitation->fresh()->getRawOriginal()];
            unset($data['invitation']['theme_id'], $data['invitation']['updated_at']);
            foreach (['couples', 'events', 'stories', 'galleries', 'gifts', 'musics', 'invitation_music',
                'guests', 'rsvps', 'wishes', 'settings'] as $table) {
                $data[$table] = DB::table($table)->get()->map(fn ($row) => (array) $row)->all();
            }

            return $data;
        };

        foreach ([$letter, $minang] as $target) {
            $before = $snapshot();
            $this->get(route('admin.invitations.edit', $invitation))->assertOk()
                ->assertSee('selected>'.$invitation->theme->name.'</option>', false)->assertSee($target->name);
            $this->put(route('admin.invitations.update', $invitation), [
                'title' => $invitation->title, 'theme_id' => (string) $target->id,
                'max_guests' => (string) $before['invitation']['max_guests'], 'is_active' => '1',
            ])->assertSessionHasNoErrors()->assertRedirect(route('admin.invitations.show', $invitation));
            $this->assertSame($target->id, $invitation->refresh()->theme_id);
            $this->get(route('admin.invitations.show', $invitation))->assertOk()
                ->assertSee('selected>'.$target->name.'</option>', false);
            $this->assertSame($before, $snapshot());

            $this->get($url)->assertOk()->assertViewIs('templates.'.$target->slug.'.index')
                ->assertViewHas('sections', $initial->viewData('sections'))
                ->assertViewHas('invitationConfig', $initial->viewData('invitationConfig'))
                ->assertSee('themes/'.$target->slug.'/css/style.css')->assertSee('Ali Simulasi')
                ->assertSee('Resepsi Simulasi')->assertSee('Bank Simulasi')->assertSee('rsvpForm(true)', false)
                ->assertSee('id="gallery"', false)->assertDontSee('id="timeline"', false)
                ->assertDontSee('id="wishes"', false)->assertDontSee('<audio', false);
        }
    }

    #[DataProvider('minangThemes')]
    public function test_populated_minang_invitations_keep_their_content_and_assets(string $slug): void
    {
        $invitation = $this->populatedInvitation($slug);
        $themeId = $invitation->theme_id;
        $guest = $invitation->guests()->create(['name' => "Ma'ruf & Keluarga"]);
        $config = ['slug' => $invitation->slug, 'token' => $guest->token, 'guestName' => $guest->name,
            'targetDate' => '2027-05-02T10:15:00+07:00'];
        $response = $this->get(route('invitation.show', [$invitation->slug, $guest->token]))
            ->assertOk()->assertViewIs('templates.minang-premium.index')->assertViewHas('mode', 'guest')
            ->assertSee('invitationApp('.Js::from($config).')', false)
            ->assertSeeInOrder(['id="home"', 'openInvitation()', 'countdown(targetDate)', 'id="hero"', 'id="couple"', 'id="timeline"',
                'id="events"', 'Menghitung Hari', 'id="gallery"', 'id="gift"', 'id="rsvp"',
                'id="wishes"', '<footer', '<nav'], false)
            ->assertSeeInOrder(['>Ali Simulasi</h3>', '>Ayu Simulasi</h3>', '>Pertemuan Simulasi</h4>',
                '>Akad Simulasi</h3>', '>Resepsi Simulasi</h3>', '>Bank Simulasi</p>', '>02 May 2027 · Padang</p>'], false)
            ->assertSee('src="'.asset('storage/galeri/simulasi.jpg').'"', false)
            ->assertSee('src="'.asset('storage/musik/simulasi.mp3').'"', false)
            ->assertSee('<title>Simulasi</title>', false)->assertSee('Kami & keluarga <bersama>')
            ->assertDontSee('QS. Ar-Rum')->assertDontSee('images.unsplash.com')
            ->assertSee('Johan & Ani')->assertSee('Dodi & Ida')->assertSee('Kisah kami')
            ->assertSee('Jalan Simulasi 17')->assertSee('href="https://www.google.com/maps?q=Bukittinggi"', false)
            ->assertSee('src="'.asset('storage/couples/ali.jpg').'"', false)
            ->assertSee('src="https://example.test/ayu.jpg"', false)
            ->assertSee('src="'.asset('storage/stories/pertemuan.jpg').'"', false)
            ->assertDontSee('resources/archive');

        $this->assertSame(2, substr_count($response->getContent(), 'src="'.asset('storage/couples/sampul.jpg').'"'));
        $response->assertSee('src="'.asset('storage/couples/sampul.jpg').'" alt="" fetchpriority="high"', false)
            ->assertSee('preload="none" src="'.asset('storage/musik/simulasi.mp3').'"', false)
            ->assertDontSee('fonts.googleapis.com/css2')
            ->assertDontSee('new IntersectionObserver');
        $this->assertSame(5, substr_count($response->getContent(), 'loading="lazy"'));

        $response->assertSeeInOrder(['<footer', "scrollToSection('home')", 'Kembali ke Atas', '</footer>'], false);
        $this->assertSame(2, substr_count($response->getContent(), 'https://calendar.google.com/calendar/render?'));
        $this->assertSame(2, substr_count($response->getContent(), 'data:text/calendar;charset=utf-8;base64,'));
        $nav = stristr($response->getContent(), '<nav');
        foreach (['home', 'couple', 'events', 'gallery'] as $id) {
            $this->assertSame(1, substr_count($nav, "scrollToSection('$id')"), $id);
        }

        $response->assertSee('class="songket-curtain" aria-hidden="true"', false)
            ->assertSee('Jeda animasi')->assertSee('Lanjutkan animasi')->assertDontSee('particle-float');
        $this->assertSame(1, substr_count($response->getContent(), 'class="gold-dust"'));
        foreach (['css/style.css', 'js/script.js', 'ornaments/pucuak.svg', 'ornaments/itiak.svg'] as $file) {
            $path = 'themes/minang-premium/'.$file;
            $url = asset($path).'?v='.hash_file('xxh3', public_path($path));
            $this->assertSame(1, substr_count($response->getContent(), $url));
        }
        $this->assertSame($themeId, $invitation->refresh()->theme_id);
    }

    public function test_calendar_links_preserve_local_times_and_escape_calendar_text(): void
    {
        $invitation = $this->populatedInvitation('minang-premium');
        $event = $invitation->events()->firstWhere('type', 'akad');
        $event->update(['time_start' => '23:30', 'time_end' => '01:15', 'timezone' => 'Asia/Makassar',
            'name' => 'Akad & Syukuran', 'location' => 'Aula A; B',
            'location_detail' => "Jalan 1, Blok \\C\r\nBEGIN:VALARM ".str_repeat('é', 80)]);
        $guest = $invitation->guests()->create(['name' => 'Tamu Rahasia']);
        $html = $this->get(route('invitation.show', [$invitation->slug, $guest->token]))->assertOk()
            ->assertSee('Durasi kalender: 1 jam')->getContent();
        preg_match_all('~href="(https://calendar.google.com/calendar/render\?[^"<>]+)"~', $html, $google);
        preg_match_all('~href="data:text/calendar;charset=utf-8;base64,([^"]+)"~', $html, $files);
        $this->assertCount(2, $google[1]);
        $this->assertCount(2, $files[1]);
        foreach (['20270501T153000Z/20270501T171500Z', '20270502T031500Z/20270502T041500Z'] as $i => $dates) {
            parse_str(parse_url(html_entity_decode($google[1][$i]), PHP_URL_QUERY), $params);
            $this->assertSame('TEMPLATE', $params['action']);
            $this->assertSame($dates, $params['dates']);
            $ics = base64_decode($files[1][$i], true);
            foreach (explode("\r\n", $ics) as $line) {
                $this->assertLessThanOrEqual(75, strlen($line));
                $this->assertTrue(mb_check_encoding($line, 'UTF-8'));
            }
            $ics = str_replace("\r\n ", '', $ics);
            [$start, $end] = explode('/', $dates);
            $this->assertStringContainsString("DTSTART:$start\r\nDTEND:$end\r\n", $ics);
            $this->assertStringContainsString('SUMMARY:'.$params['text'], $ics);
            $this->assertStringEndsWith("END:VEVENT\r\nEND:VCALENDAR\r\n", $ics);
            $this->assertStringNotContainsString($guest->token, $ics.urldecode($google[1][$i]));
            $this->assertStringNotContainsString('Tamu Rahasia', $ics.urldecode($google[1][$i]));
            if ($i === 0) {
                $this->assertSame('Akad & Syukuran', $params['text']);
                $this->assertSame('https://www.google.com/maps?q=Bukittinggi', $params['details']);
                $this->assertStringContainsString('LOCATION:Aula A\; B\, Jalan 1\, Blok \\\\C\nBEGIN:VALARM', $ics);
                $this->assertStringNotContainsString("\r\nBEGIN:VALARM", $ics);
            }
        }
    }

    public function test_minang_without_photos_or_optional_details_keeps_the_invitation_readable(): void
    {
        $invitation = $this->invitation($this->theme('minang-premium'));
        $guest = $invitation->guests()->create(['name' => 'Tamu Simulasi']);
        $url = route('invitation.show', [$invitation->slug, $guest->token]);
        $this->get($url)->assertOk()->assertSee('Buka Undangan')->assertSee('id="hero"', false)
            ->assertDontSee('id="couple"', false)->assertDontSee('id="events"', false)
            ->assertDontSee('id="timeline"', false)->assertDontSee('Menghitung Hari');

        $invitation->couple()->create(['groom_name' => 'Rafi', 'bride_name' => 'Sari', 'bride_parents' => '  ']);
        $invitation->stories()->create(['title' => 'Awal Kisah', 'description' => 'Bertemu saat kuliah.']);
        $invitation->events()->create(['type' => 'akad', 'name' => 'Akad', 'date' => '2028-01-20',
            'time_start' => '09:00', 'location' => 'Padang', 'maps_url' => '  ']);
        $invitation->galleries()->create(['type' => 'photo', 'file_path' => ' ', 'is_cover' => true]);
        $page = $this->get($url)->assertOk()->assertSee('>Rafi</h3>', false)->assertSee('>Sari</h3>', false)
            ->assertSee('Awal Kisah')->assertSee('Bertemu saat kuliah.')->assertSee('Padang')->assertSee('09:00')
            ->assertDontSee('Putra dari')->assertDontSee('Putri dari')->assertDontSee('>Peta</a>', false)
            ->assertDontSee('<img ', false)->assertDontSee('id="gallery"', false)->assertDontSee("scrollToSection('gallery')", false);
        $this->assertSame(2, substr_count($page->getContent(), 'songket-backdrop'));
    }

    public function test_minang_uses_updated_names_and_only_visible_gallery_covers(): void
    {
        $invitation = $this->populatedInvitation('minang-premium');
        $guest = $invitation->guests()->create(['name' => 'Tamu']);
        $url = route('invitation.show', [$invitation->slug, $guest->token]);
        $invitation->couple->update(['groom_nickname' => ' ', 'bride_nickname' => null,
            'cover_image' => null, 'quote' => null, 'groom_photo' => null, 'bride_photo' => null]);
        $invitation->galleries()->update(['is_visible' => false, 'is_cover' => true]);
        $this->get($url)->assertOk()->assertDontSee('galeri/simulasi.jpg')->assertDontSee('id="gallery"', false)
            ->assertDontSee('images.unsplash.com')->assertSee('QS. Ar-Rum: 21')
            ->assertSeeInOrder(['>Ali Simulasi</h1>', '>Ayu Simulasi</h1>', 'Ali Simulasi & Ayu Simulasi',
                '<footer', 'Ali Simulasi & Ayu Simulasi'], false);

        $external = "https://example.test/ali's.jpg?a=1&b=2";
        $invitation->galleries()->create(['type' => 'photo', 'file_path' => $external, 'is_cover' => true]);
        $page = $this->get($url)->assertOk()->assertDontSee('galeri/simulasi.jpg')
            ->assertDontSee('storage/https:')->assertSee('lightbox = '.Js::from($external), false);
        $this->assertSame(3, substr_count($page->getContent(), 'src="'.e($external).'"'));
        $invitation->settings()->create(['key' => 'show_gallery', 'value' => false]);
        $this->get($url)->assertOk()->assertDontSee('example.test/ali')->assertDontSee('id="gallery"', false);
    }

    public function test_section_settings_apply_to_guest_and_public_views_without_deleting_content(): void
    {
        $invitation = $this->invitation($this->theme('minangkabau-hijau'));
        $guest = $invitation->guests()->create(['name' => 'Simulasi']);
        $invitation->couple()->create([
            'groom_name' => 'Ali Simulasi', 'groom_nickname' => 'Ali',
            'bride_name' => 'Ayu Simulasi', 'bride_nickname' => 'Ayu',
        ]);
        $invitation->events()->create(['type' => 'akad', 'name' => 'Akad Simulasi', 'date' => '2027-05-01',
            'time_start' => '08:00:00', 'location' => 'Bukittinggi']);
        $invitation->stories()->create(['title' => 'Kisah', 'description' => 'Simulasi', 'date' => '2025-01-01']);
        $invitation->galleries()->create(['type' => 'photo', 'file_path' => 'galeri/simulasi.jpg']);
        $invitation->gifts()->create(['bank_name' => 'Bank Simulasi', 'account_number' => '001234', 'account_holder' => 'Ali']);
        $invitation->musics()->create(['title' => 'Audio simulasi', 'file_path' => 'musik/simulasi.mp3']);
        $settings = [
            'show_couple' => false, 'show_timeline' => 'false', 'show_events' => 0,
            'show_countdown' => '0', 'show_gallery' => false, 'show_gift' => 'off',
            'allow_rsvp' => 'false', 'allow_wishes' => false, 'show_music' => false,
        ];
        foreach ($settings as $key => $value) {
            $invitation->settings()->create(compact('key', 'value'));
        }

        foreach ([$guest->token, 'publik'] as $token) {
            $page = $this->get(route('invitation.show', [$invitation->slug, $token]))->assertOk()
                ->assertSee('id="hero"', false)->assertSee('Bukittinggi')->assertSee('<footer', false);
            $this->assertSame(1, substr_count(stristr($page->getContent(), '<nav'), "scrollToSection('home')"));
            foreach (['couple', 'timeline', 'events', 'gallery', 'gift', 'rsvp', 'wishes'] as $id) {
                $page->assertDontSee('id="'.$id.'"', false)->assertDontSee("scrollToSection('$id')", false);
            }
            foreach (['calendar.google.com', 'data:text/calendar', 'countdown(targetDate)', 'String(seconds)', 'Menghitung Hari', '<audio', 'toggleMusic()',
                'wishBoard(', 'rsvpForm(', 'Bank Simulasi'] as $marker) {
                $page->assertDontSee($marker, false);
            }
        }

        foreach (['show_gallery' => true, 'allow_rsvp' => 'true', 'allow_wishes' => 'invalid'] as $key => $value) {
            $invitation->settings()->firstWhere('key', $key)->update(['value' => $value]);
        }
        foreach ([$guest->token, 'publik'] as $token) {
            $page = $this->get(route('invitation.show', [$invitation->slug, $token]))->assertOk()
                ->assertSee('id="gallery"', false)
                ->assertSee('id="rsvp"', false)->assertSee('id="wishes"', false)
                ->assertDontSee('id="gift"', false)->assertDontSee('id="events"', false);
            $this->assertSame(1, substr_count($page->getContent(), "scrollToSection('gallery')"));
        }
    }

    public function test_rsvp_validation_decline_and_repeat_submission(): void
    {
        $invitation = $this->invitation($this->theme('minangkabau-hijau'));
        $guest = $invitation->guests()->create(['name' => 'Tamu Simulasi']);
        $params = [$invitation->slug, $guest->token];
        $url = route('front.rsvp.store', $params);

        foreach ([$params, [$invitation->slug, 'publik']] as $page) {
            $this->get(route('invitation.show', $page))->assertOk()
                ->assertSee('x-data="rsvpForm(false)"', false)->assertDontSee('function rsvpForm(', false)
                ->assertSee(':disabled="submitting || !token"', false);
        }
        $this->postJson($url, ['attendance' => 'hadir', 'guest_count' => 6, 'message' => str_repeat('a', 501)])
            ->assertUnprocessable()->assertJsonValidationErrors(['guest_count', 'message']);
        $this->assertDatabaseCount('rsvps', 0);
        $this->post($url, ['attendance' => 'invalid'])->assertRedirect();
        $this->postJson($url, ['attendance' => 'tidak_hadir', 'guest_count' => null, 'message' => 'Maaf'])
            ->assertOk()->assertJsonPath('status', 'success');
        $this->get(route('invitation.show', $params))->assertOk()->assertSee('x-data="rsvpForm(true)"', false);
        $this->postJson($url, ['attendance' => 'hadir'])->assertStatus(400)->assertJsonStructure(['message']);
        $this->assertDatabaseCount('rsvps', 1);
        $this->assertDatabaseHas('rsvps', [
            'guest_id' => $guest->id, 'invitation_id' => $invitation->id,
            'attendance' => 'tidak_hadir', 'guest_count' => 0, 'message' => 'Maaf',
        ]);
    }

    public function test_shared_wish_board_validation_visibility_and_like_count(): void
    {
        $invitation = $this->invitation($this->theme('minangkabau-emas'));
        $guest = $invitation->guests()->create(['name' => 'Tamu Simulasi']);
        $params = [$invitation->slug, $guest->token];
        foreach ([$guest->token, 'publik'] as $token) {
            $this->get(route('invitation.show', [$invitation->slug, $token]))->assertOk()
                ->assertSee('x-data="wishBoard(slug, token)"', false)->assertSee('likeWish(w)', false)
                ->assertDontSee('function wishBoard(', false);
        }

        $url = route('front.wishes.store', $params);
        foreach (['', 'ab', str_repeat('a', 501)] as $message) {
            $this->postJson($url, ['message' => $message])->assertUnprocessable()->assertJsonValidationErrors('message');
        }
        $this->assertDatabaseCount('wishes', 0);
        $message = "Selamat menikah! \u{1F38A}";
        $id = $this->postJson($url, ['message' => $message])->assertOk()
            ->assertJsonPath('wish.guest_name', $guest->name)->json('wish.id');
        $this->postJson(route('front.wishes.like', $id), ['token' => $guest->token])->assertOk()->assertJsonPath('likes', 1);
        foreach ([['is_hidden' => true], ['is_approved' => false]] as $flags) {
            $invitation->wishes()->create($flags + [
                'guest_id' => $guest->id, 'guest_name' => $guest->name, 'message' => 'Tidak tampil',
            ]);
        }
        $this->getJson(route('front.wishes.index', $params))->assertOk()->assertJsonCount(1)
            ->assertJsonPath('0.id', $id)->assertJsonPath('0.likes', 1)->assertJsonPath('0.message', $message);
    }

    public function test_legacy_visits_rsvp_and_wishes_preserve_guest_state(): void
    {
        $invitation = $this->populatedInvitation('minangkabau-emas');
        $invitation->gifts()->create(['bank_name' => 'Bank Kedua', 'account_number' => '001234',
            'account_holder' => 'Ayu', 'order' => 2, 'qr_image' => 'gifts/ayu.png']);
        $guest = $invitation->guests()->create(['name' => 'Tamu Simulasi']);
        $params = [$invitation->slug, $guest->token];
        $url = route('invitation.show', $params);
        $initial = $this->get($url)->assertOk()->assertSee('rsvpForm(false)', false);
        $initial->assertSee('src="'.asset('storage/gifts/ayu.png').'" alt="Kode QR Ayu" loading="lazy"', false);
        $this->assertSame('opened', $guest->refresh()->status);
        $this->assertSame(1, $guest->total_views);
        $opened = $guest->opened_at;
        $this->assertNotNull($opened);

        $this->postJson(route('front.rsvp.store', $params), ['attendance' => 'hadir', 'guest_count' => '2'])
            ->assertOk()->assertJsonPath('status', 'success');
        $this->assertDatabaseHas('rsvps', ['invitation_id' => $invitation->id, 'guest_id' => $guest->id, 'guest_count' => 2]);
        $wishId = $this->postJson(route('front.wishes.store', $params), ['message' => 'Selamat menikah!'])
            ->assertOk()->json('wish.id');
        $this->postJson(route('front.wishes.like', $wishId), ['token' => $guest->token])->assertOk()->assertJsonPath('likes', 1);
        $this->getJson(route('front.wishes.index', $params))->assertOk()
            ->assertJsonCount(1)->assertJsonPath('0.likes', 1)
            ->assertJsonFragment(['message' => 'Selamat menikah!', 'guest_name' => $guest->name]);

        $this->travel(1)->hour();
        $repeat = $this->get($url)->assertOk()->assertViewIs('templates.minang-premium.index')
            ->assertSee('rsvpForm(true)', false);
        $this->assertSame('rsvped', $guest->refresh()->status);
        $this->assertSame(2, $guest->total_views);
        $this->assertTrue($opened->equalTo($guest->opened_at));
        $public = $this->get(route('invitation.show', [$invitation->slug, 'publik']))->assertOk()
            ->assertViewIs('front.invitation.show')->assertViewHas('mode', 'public')->assertDontSee($guest->token)
            ->assertSee('rsvpForm(false)', false);
        foreach ([$initial, $repeat, $public] as $page) {
            $html = $page->getContent();
            // These fixtures contain no customer emoji; guest wishes load separately.
            $this->assertDoesNotMatchRegularExpression('/[\p{Extended_Pictographic}\x{2713}\x{FE0F}]/u', html_entity_decode($html));
            foreach (['rings', 'flower', 'bank', 'check', 'x'] as $icon) {
                $page->assertSee('data-icon="'.$icon.'"', false);
            }
            foreach (['withMusic(invitationApp(', '<audio ', 'countdown(targetDate)', 'rsvpForm(', 'wishBoard(slug, token)'] as $binding) {
                $this->assertSame(1, substr_count($html, $binding), $binding);
            }
            $this->assertSame(2, substr_count($html, 'x-data="copyAccount()"'));
            $page->assertSeeInOrder(['Bank Simulasi', 'Bank Kedua', '001234'], false);
        }
        $this->assertSame(2, $guest->refresh()->total_views);
    }
}
