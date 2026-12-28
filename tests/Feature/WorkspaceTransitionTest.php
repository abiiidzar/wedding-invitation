<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WorkspaceTransitionTest extends TestCase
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

    public function test_legacy_content_survives_schema_transition_mapping_and_republication(): void
    {
        $migration = require database_path('migrations/2026_12_27_000003_add_service_and_manager_to_invitations.php');
        $migration->down();
        $disk = Storage::fake('public');
        $files = ['couples/foto.jpg', 'stories/kisah.jpg', 'galeri/pesta.jpg', 'musik/lagu.mp3'];
        foreach ($files as $file) {
            $disk->put($file, 'fixture:'.$file);
        }
        $owner = User::factory()->create(['role' => 'customer']);
        $admin = User::factory()->create();
        $super = User::factory()->create(['role' => 'super_admin']);
        $theme = Theme::create(['name' => 'Minang Premium', 'slug' => 'minang-premium', 'is_active' => true]);
        $order = $owner->invitations()->create([
            'title' => 'Data sebelum pemetaan', 'theme_id' => $theme->id, 'max_guests' => 1,
            'is_active' => true, 'is_paid' => true, 'published_at' => now(),
        ]);
        $order->couple()->create(['groom_name' => 'Arga', 'bride_name' => 'Laras', 'groom_photo' => $files[0]]);
        $order->events()->create(['type' => 'akad', 'name' => 'Akad lama', 'date' => '2027-05-01', 'time_start' => '08:00:00', 'location' => 'Padang']);
        $order->stories()->create(['title' => 'Cerita lama', 'date' => '2025-01-01', 'description' => 'Pertemuan', 'photo' => $files[1]]);
        $order->galleries()->create(['type' => 'photo', 'file_path' => $files[2]]);
        $order->gifts()->create(['bank_name' => 'Simulasi', 'account_number' => '000000', 'account_holder' => 'Arga']);
        $track = $order->musics()->create(['title' => 'Musik lama', 'file_path' => $files[3]], ['volume' => 32, 'start_seconds' => 9]);
        $order->settings()->create(['key' => 'show_gallery', 'value' => true]);
        $guest = $order->guests()->create(['name' => 'Tamu lama', 'status' => 'rsvped', 'is_sent' => true, 'sent_at' => now()]);
        $order->rsvps()->create(['guest_id' => $guest->id, 'attendance' => 'hadir', 'guest_count' => 2, 'message' => 'Jawaban lama']);
        $order->wishes()->create(['guest_id' => $guest->id, 'guest_name' => $guest->name, 'message' => 'Ucapan lama', 'is_approved' => true]);
        $link = $guest->link;
        $preview = route('invitations.preview', $order);
        $snapshot = function () use ($order) {
            $fresh = $order->fresh();
            // Compare persisted values, not formatted dates or presentation accessors.
            $rows = collect(['couple', 'events', 'stories', 'galleries', 'gifts', 'musics', 'guests', 'rsvps', 'wishes', 'visitorLogs'])
                ->mapWithKeys(fn ($relation) => [$relation => $fresh->$relation()->get()->map->getRawOriginal()->all()]);
            return [$fresh->slug, $fresh->theme_id, $fresh->user_id, $rows->all(),
                DB::table('invitation_music')->where('invitation_id', $fresh->id)->get()->toJson(),
                $fresh->settings()->where('key', 'show_gallery')->sole()->getRawOriginal()];
        };
        $before = $snapshot();
        $this->actingAs($owner)->get('/dashboard')->assertOk()->assertSee('Belum dipetakan');
        $this->get($preview)->assertOk();
        $this->travel(1)->hour();
        $migration->up();
        $this->assertNull($order->fresh()->service_type);
        $this->assertSame($before, $snapshot());
        $this->get(route('workspace.editor', $order))->assertForbidden();
        $this->actingAs($admin)->get(route('workspace.show', $order))->assertForbidden();
        $this->actingAs($super)->put(route('admin.invitations.update', $order), [
            'title' => $order->title, 'theme_id' => $theme->id, 'service_type' => 'full_service', 'managed_by' => $admin->id,
        ])->assertSessionHas('success');
        $this->assertNull($order->fresh()->published_at);
        $this->get($link)->assertNotFound();
        $this->actingAs($admin)->get(route('admin.invitations.show', $order))->assertOk()->assertSee($preview);
        $this->get(route('workspace.editor', $order))->assertOk()->assertSee('Musik lama');
        $this->get(route('admin.invitations.musics.preview', [$order, $track]))->assertOk();
        $this->get(route('admin.guests.show', $guest))->assertOk()->assertSee($link);
        $this->actingAs($owner)->get(route('workspace.responses', $order))->assertOk()->assertSee('Jawaban lama')->assertSee('Ucapan lama');
        $this->get($preview)->assertOk()->assertSee('Akad lama');
        $this->post(route('invitations.approve', $order), ['revision' => $order->fresh()->revision()])->assertSessionHas('success');
        $this->actingAs($admin)->post(route('invitations.publish', $order))->assertSessionHas('success');
        $this->assertSame($before, $snapshot());
        $this->assertSame($link, $guest->fresh()->link);
        $this->assertSame($preview, route('invitations.preview', $order->fresh()));
        foreach ($files as $file) {
            $this->assertSame('fixture:'.$file, $disk->get($file));
        }
        $this->get($link)->assertOk()->assertSee('Akad lama');
    }

    public function test_switch_orders_import_exact_capacity_and_reuse_personal_message_without_side_effects(): void
    {
        $owner = User::factory()->create(['role' => 'customer']);
        $manager = User::factory()->create();
        foreach (['self_service' => 'minang-premium', 'full_service' => 'elegant-white'] as $service => $slug) {
            $theme = Theme::create(['name' => $slug, 'slug' => $slug, 'is_active' => true]);
            $orders[$service] = $owner->invitations()->create([
                'title' => 'Pesanan '.$slug, 'theme_id' => $theme->id, 'service_type' => $service,
                'managed_by' => $manager->id, 'max_guests' => 100, 'is_active' => true, 'is_paid' => true,
            ]);
        }
        $self = $orders['self_service'];
        $full = $orders['full_service'];
        $other = $full->guests()->create(['name' => 'Tamu 100', 'phone' => '081200000100']);
        $this->actingAs($owner)->get('/dashboard')->assertOk()->assertSee(route('workspace.show', $self))->assertSee(route('workspace.show', $full));
        $this->get(route('workspace.show', $self))->assertSee(route('workspace.editor', $self));
        $this->get(route('workspace.editor', $self))->assertSee(route('workspace.guests.index', $self));
        $this->put(route('invitations.couple.update', $self), ['groom_name' => 'Arga', 'bride_name' => 'Laras'])->assertSessionHas('success');
        $this->get(route('invitations.preview', $self))->assertOk()->assertSee('Arga');
        $this->assertSame(0, $self->guests()->count());
        $this->post(route('invitations.publish', $self))->assertSessionHas('success');
        $this->get(route('workspace.show', $full))->assertDontSee(route('workspace.editor', $full));
        $this->post(route('workspace.revision', $full), ['revision' => $full->revision(), 'note' => 'Perbaiki nama'])->assertSessionHas('success');
        $this->actingAs($manager)->get(route('workspace.show', $full))->assertSee('Perbaiki nama');
        $this->put(route('admin.invitations.couple.update', $full), ['groom_name' => 'Dina', 'bride_name' => 'Fahri'])->assertSessionHas('success');
        $this->actingAs($owner)->get(route('invitations.preview', $full))->assertOk()->assertSee('Fahri');
        $this->post(route('invitations.approve', $full), ['revision' => $full->fresh()->revision()])->assertSessionHas('success');
        $this->actingAs($manager)->post(route('invitations.publish', $full))->assertSessionHas('success');
        $before = $full->fresh(['guests', 'settings', 'couple'])->toArray();
        $import = route('workspace.guests.import', $self);
        $paste = collect(range(1, 100))->map(fn ($n) => sprintf("Tamu %d\t081200000%03d", $n, $n))->implode("\n");
        $review = $this->actingAs($owner)->post($import, ['paste' => $paste, 'default_category' => 'teman'])
            ->assertOk()->assertSee('Valid: 100')->assertSee('Sisa kuota: 100');
        $payload = ['batch' => $review->viewData('batch'), 'rows' => json_encode($review->viewData('rows'), JSON_THROW_ON_ERROR)];
        $this->post(route('workspace.guests.import.store', $full), $payload)->assertSessionHasErrors('rows');
        $this->post($import.'/store', $payload)->assertRedirect($import);
        $this->post($import.'/store', $payload)->assertSessionHasErrors('rows');
        $this->post(route('workspace.guests.store', $self), ['name' => 'Tamu 101'])->assertSessionHasErrors('invitation_id');
        $this->assertSame(100, $self->guests()->count());
        $this->assertSame(100, $self->guests()->distinct()->count('token'));
        $selected = $self->guests()->where('name', 'Tamu 100')->sole();
        $this->assertNotSame($other->token, $selected->token);
        foreach (['index', 'share', 'index'] as $page) {
            $this->get(route('workspace.guests.'.$page, $self))->assertOk()->assertSee($selected->link)
                ->assertSee('wa.me/6281200000100')->assertSee(rawurlencode($selected->link))->assertDontSee($other->token);
        }
        $this->assertFalse((bool) $selected->fresh()->is_sent);
        $this->assertNull($selected->fresh()->sent_at);
        $this->assertSame($before, $full->fresh(['guests', 'settings', 'couple'])->toArray());
        $this->assertDatabaseCount('visitor_logs', 0);
        $this->assertDatabaseCount('rsvps', 0);
        $this->assertDatabaseCount('wishes', 0);
    }
}
