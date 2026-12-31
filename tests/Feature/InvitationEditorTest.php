<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InvitationEditorTest extends TestCase
{
    use RefreshDatabase;

    private Invitation $order;
    private Invitation $other;
    private User $admin;
    private string $editor;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $owner = User::factory()->create(['role' => 'customer']);
        $this->actingAs($owner);
        $this->admin = User::factory()->create();
        $theme = Theme::create(['name' => 'Simulasi', 'slug' => 'elegant-white', 'is_active' => true]);
        $data = ['theme_id' => $theme->id, 'managed_by' => $this->admin->id, 'is_paid' => true, 'is_active' => true, 'max_guests' => 20];
        $this->order = $owner->invitations()->create($data + ['title' => 'A', 'service_type' => 'self_service']);
        $this->other = $owner->invitations()->create($data + ['title' => 'B', 'service_type' => 'full_service']);
        $this->editor = route('workspace.editor', $this->order);
    }

    public function test_10_16_section_survives_validation_and_save_without_exposing_order_fields(): void
    {
        $url = route('invitations.gifts.store', $this->order);
        $this->from($this->editor)->post($url, ['bank_name' => 'Simulasi'])->assertRedirect($this->editor);
        $this->get($this->editor)->assertOk()->assertSee('role="alert"', false)->assertSee("invitationEditor('gifts')", false)
            ->assertSee('value="Simulasi"', false)->assertSee('Pilih bagian')->assertSee('@beforeunload.window', false)
            ->assertDontSee('name="theme_id"', false);
        $this->post($url, ['bank_name' => 'Bank', 'account_number' => '0123', 'account_holder' => 'Uji'])->assertSessionHasNoErrors();
        $this->get($this->editor)->assertOk()->assertSee("invitationEditor('gifts')", false);
        $this->actingAs($this->admin)->get(route('workspace.editor', $this->other))->assertOk()->assertDontSee('Pengaturan Dasar');
        $this->get(route('admin.invitations.show', $this->other))->assertOk()->assertSee('Pengaturan Dasar');
    }

    public function test_10_17_private_preview_reflects_save_without_guest_or_response_writes(): void
    {
        $preview = route('invitations.preview', $this->order);
        $this->get($this->editor)->assertOk()->assertSee('href="'.$preview.'"', false)
            ->assertSee('<iframe src="'.$preview.'"', false)->assertSee('390px')->assertSee('1280px');
        $this->get($preview)->assertOk()->assertViewHas('mode', 'preview')->assertDontSee('Pasangan Uji');
        $this->from($this->editor)->put(route('invitations.couple.update', $this->order), [
            'groom_name' => 'Pasangan Uji', 'bride_name' => 'Simulasi',
        ])->assertRedirect($this->editor);
        $this->get($preview)->assertOk()->assertSee('Pasangan Uji')->assertDontSee('rsvpForm(')->assertDontSee('wishBoard(');
        foreach (['guests', 'visitor_logs', 'wishes', 'rsvps'] as $table) {
            $this->assertDatabaseCount($table, 0);
        }
    }

    public function test_10_18_event_address_and_corrections_are_scoped_to_existing_rows(): void
    {
        $event = ['type' => 'akad', 'name' => 'Akad', 'date' => '2028-02-10', 'time_start' => '10:00',
            'location' => 'Aula', 'location_detail' => 'Jalan Uji', 'maps_url' => 'https://example.test/peta'];
        $this->post(route('invitations.events.store', $this->order), $event)->assertSessionHasNoErrors();
        $story = $this->order->stories()->create(['title' => 'Awal', 'description' => 'Uji', 'type' => 'meeting', 'photo' => 'local.jpg']);
        $gift = $this->order->gifts()->create(['bank_name' => 'Bank', 'account_number' => '001', 'account_holder' => 'Uji', 'qr_image' => 'qr.png']);
        $this->get($this->editor)->assertOk()->assertSee('Jalan Uji')->assertSee($event['maps_url'])->assertSee('Nama panggilan');
        $storyUrl = route('invitations.stories.update', [$this->order, $story]);
        $this->from($this->editor)->put($storyUrl, ['title' => 'Belum lengkap'])->assertRedirect($this->editor);
        $html = $this->get($this->editor)->assertOk()->assertSee("invitationEditor('stories')", false)->getContent();
        $this->assertSame(1, substr_count($html, 'value="Belum lengkap"'));
        $this->put($storyUrl, ['title' => 'Baru', 'description' => 'Uji', 'type' => 'meeting'])->assertSessionHasNoErrors();
        $this->put(route('invitations.gifts.update', [$this->order, $gift]), [
            'account_number' => '002', 'account_holder' => 'Uji', 'bank_name' => 'Bank',
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('stories', ['id' => $story->id, 'photo' => 'local.jpg', 'title' => 'Baru']);
        $this->assertDatabaseHas('gifts', ['id' => $gift->id, 'qr_image' => 'qr.png', 'account_number' => '002']);
        $this->actingAs($this->admin)->put(route('admin.invitations.stories.update', [$this->other, $story]))->assertNotFound();
        $this->put(route('admin.invitations.gifts.update', [$this->other, $gift]))->assertNotFound();
    }

    public function test_editor_saves_one_verified_coordinate_pair_and_clears_it_when_replacing_the_link(): void
    {
        $store = route('invitations.events.store', $this->order);
        $data = ['name' => 'Akad', 'type' => 'akad', 'location' => 'Aula', 'date' => '2028-01-01', 'time_start' => '10:00'];
        foreach ([['latitude' => 0], ['longitude' => 1], ['latitude' => 91, 'longitude' => 0], ['latitude' => 0, 'longitude' => -181]] as $bad) {
            $this->post($store, $bad + $data)->assertSessionHasErrors();
        }
        $this->assertDatabaseCount('events', 0);
        $this->post($store, $data + ['latitude' => 0, 'longitude' => 100.1234567])->assertSessionHasNoErrors();
        $event = $this->order->events()->sole();
        $this->assertSame('https://www.google.com/maps?q=0.000000,100.123457', $event->maps_url);
        $this->assertSame([0.0, 100.123457], \App\View\EventMap::make($event)['point']);
        $this->get($this->editor)->assertOk()->assertSee('Ubah titik di peta')->assertSee('100.123457');
        $update = route('invitations.events.update', [$this->order, $event]);
        $this->put($update, $data + ['latitude' => 0, 'longitude' => 100.123457, 'maps_url' => 'https://maps.app.goo.gl/new'])->assertSessionHasNoErrors();
        $this->assertNull($event->refresh()->latitude);
        $this->assertNull($event->longitude);
        $this->assertSame('https://maps.app.goo.gl/new', $event->maps_url);
        $this->put($update, $data + ['latitude' => -90, 'longitude' => 180])->assertSessionHasNoErrors();
        $this->assertSame([-90.0, 180.0], \App\View\EventMap::make($event->refresh())['point']);
        $this->put($update, $data + ['longitude' => null])->assertSessionHasNoErrors();
        $this->assertNull($event->refresh()->latitude);
        $this->assertNull($event->longitude);
        $this->put($update, $data + ['latitude' => 90, 'longitude' => -180])->assertSessionHasNoErrors();
        $longUrl = 'https://www.google.com/maps?q='.str_repeat('x', 300);
        $this->put($update, $data + ['maps_url' => $longUrl])->assertSessionHasNoErrors();
        $this->assertSame($longUrl, $event->refresh()->maps_url);
        $this->assertNull($event->latitude);
        $this->assertNull($event->longitude);
        $this->actingAs($this->admin)->post(route('admin.invitations.events.store', $this->other),
            $data + ['latitude' => -1, 'longitude' => 102])->assertSessionHasNoErrors();
        $this->assertSame('https://www.google.com/maps?q=-1.000000,102.000000', $this->other->events()->sole()->maps_url);
    }

    public function test_place_lookup_requires_edit_rights_and_limits_uncached_searches_across_editors(): void
    {
        $http = \Illuminate\Support\Facades\Http::class;
        $http::preventStrayRequests();
        $http::fake(['https://nominatim.openstreetmap.org/search*' => $http::response([
            ['lat' => '0', 'lon' => '100.5', 'name' => 'Aula', 'display_name' => 'Aula, Jalan Uji'],
            ['lat' => 200, 'lon' => 1, 'display_name' => 'Invalid'],
        ])]);
        $url = route('workspace.places', $this->order);
        $this->order->forceFill(['published_at' => now()])->save();
        $this->postJson(route('workspace.places', $this->other), ['query' => 'Aula'])->assertForbidden();
        $this->postJson($url, ['lat' => 0])->assertUnprocessable();
        $http::assertNothingSent();
        for ($i = 0; $i < 2; $i++) {
            $this->postJson($url, ['query' => 'Aula'])->assertOk()->assertExactJson([
                ['lat' => 0, 'lon' => 100.5, 'location' => 'Aula', 'location_detail' => 'Aula, Jalan Uji'],
            ]);
        }
        $this->assertNotNull($this->order->fresh()->published_at);
        $this->actingAs($this->admin)->postJson(route('workspace.places', $this->other), ['lat' => 1, 'lon' => 2])->assertStatus(429);
        $http::assertSentCount(1);
    }

    public function test_reverse_lookup_returns_nearby_details_without_writing_the_event(): void
    {
        \Illuminate\Support\Facades\Http::fake(['https://nominatim.openstreetmap.org/reverse*' => \Illuminate\Support\Facades\Http::response([
            'lat' => '1.01', 'lon' => '101', 'display_name' => 'Alamat Uji',
        ])]);
        $this->postJson(route('workspace.places', $this->order), ['lat' => 1, 'lon' => 101])->assertOk()
            ->assertJsonPath('0.location_detail', 'Alamat Uji');
        $this->assertDatabaseCount('events', 0);
    }

    public function test_10_19_gallery_retry_draft_order_and_scoped_selection(): void
    {
        Storage::fake('public');
        $this->order->forceFill(['published_at' => now()])->save();
        $url = route('invitations.galleries.store', $this->order);
        $this->postJson($url, ['file_upload' => UploadedFile::fake()->create('invalid.txt', 1, 'text/plain')])->assertUnprocessable();
        $this->assertNotNull($this->order->fresh()->published_at);
        $ids = [];
        for ($i = 0; $i < 20; $i++) {
            $ids[] = $this->postJson($url, ['file_upload' => UploadedFile::fake()->create("$i.png", 1, 'image/png')])
                ->assertCreated()->json('id');
        }
        $this->assertNull($this->order->fresh()->published_at);
        $this->assertCount(20, Storage::disk('public')->allFiles());
        $foreign = $this->other->galleries()->create(['type' => 'photo', 'file_path' => 'other.png']);
        $this->put($url, ['ids' => [$ids[0]]])->assertSessionHasErrors('ids');
        $this->put($url, ['ids' => array_reverse($ids)])->assertSessionHasNoErrors();
        $this->assertSame(array_reverse($ids), $this->order->galleries()->pluck('id')->all());
        $this->delete($url, ['ids' => [$ids[0], $foreign->id]])->assertSessionHasErrors('ids');
        $this->assertDatabaseCount('galleries', 21);
        $this->delete($url, ['ids' => [$ids[0], $ids[1]]])->assertSessionHasNoErrors();
        $this->assertSame(18, $this->order->galleries()->count());
        $this->assertModelExists($foreign);
        $this->get($this->editor)->assertOk()->assertSee('multiple')->assertSee('Coba lagi')->assertSee('Hapus terpilih');
    }

    public function test_10_19_active_music_changes_only_this_playlist_and_keeps_each_setting(): void
    {
        $first = $this->order->musics()->create(['title' => 'Pertama', 'file_path' => 'a.mp3'], ['volume' => 23, 'start_seconds' => 7]);
        $next = $this->order->musics()->create(['title' => 'Kedua', 'file_path' => 'b.mp3'], ['order' => 2, 'volume' => 40, 'start_seconds' => 3]);
        $this->other->musics()->attach($next, ['order' => 8]);
        $this->put(route('invitations.musics.activate', [$this->order, $next]))->assertRedirect();
        $this->assertSame([$next->id, $first->id], $this->order->musics()->pluck('musics.id')->all());
        $this->assertSame(8, $this->other->musics()->sole()->pivot->order);
        $this->get($this->editor)->assertOk()->assertSeeInOrder(['Kedua', 'Diputar di undangan', 'Pertama', 'Jadikan aktif'])
            ->assertSee('volume: 23, start: 7')->assertSee('volume: 40, start: 3')->assertSee(route('invitations.musics.preview', [$this->order, $first]));
        $this->actingAs($this->admin)->put(route('admin.invitations.musics.activate', [$this->other, $first]))->assertNotFound();
    }
}
