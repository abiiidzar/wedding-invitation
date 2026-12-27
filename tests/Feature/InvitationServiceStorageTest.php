<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class InvitationServiceStorageTest extends TestCase
{
    private $migration;
    private Theme $theme;

    protected function setUp(): void
    {
        parent::setUp();
        $this->assertTrue(app()->environment('testing'));
        $this->assertSame('sqlite', DB::getDefaultConnection());
        $this->assertSame(':memory:', DB::connection()->getDatabaseName());
        config(['telescope.storage.database.connection' => 'sqlite']);
        $this->artisan('migrate')->assertSuccessful();
        $this->withoutVite();
        $this->migration = require database_path('migrations/2026_12_27_000003_add_service_and_manager_to_invitations.php');
        $this->theme = Theme::create(['name' => 'Simulasi', 'slug' => 'elegant-white', 'is_active' => true]);
    }

    public function test_round_trip_preserves_legacy_rows_links_and_related_content(): void
    {
        $this->migration->down();
        $this->assertFalse(Schema::hasColumn('invitations', 'managed_by'));
        $this->assertFalse(Schema::hasColumn('invitations', 'service_type'));
        $owner = User::factory()->create();
        $invitation = $owner->invitations()->create(['theme_id' => $this->theme->id, 'title' => 'Simulasi',
            'published_at' => now(), 'expired_at' => now()->addMonth(), 'max_guests' => 81, 'is_paid' => true]);
        Invitation::create(['theme_id' => $this->theme->id, 'title' => 'Tanpa pemilik']);
        $this->assertSame([$invitation->id], Invitation::accessibleTo($owner)->pluck('id')->all());
        $guest = $invitation->guests()->create(['name' => 'Tamu Uji']);
        $invitation->rsvps()->create(['guest_id' => $guest->id, 'attendance' => 'hadir']);
        $invitation->wishes()->create(['guest_id' => $guest->id, 'guest_name' => $guest->name, 'message' => 'Selamat']);
        $invitation->settings()->create(['key' => 'allow_wishes', 'value' => false]);
        $invitation->musics()->create(['title' => 'Uji', 'file_path' => 'uji.mp3'], ['volume' => 31, 'start_seconds' => 7]);
        $preview = route('invitations.preview', $invitation);
        $link = $guest->link;
        $columns = Schema::getColumnListing('invitations');
        $snapshot = fn () => collect(['invitations', 'themes', 'guests', 'rsvps', 'wishes', 'settings', 'musics', 'invitation_music'])
            ->mapWithKeys(fn ($table) => [$table => DB::table($table)->orderBy('id')
                ->get($table === 'invitations' ? $columns : ['*'])->toJson()])->all();
        $before = $snapshot();
        $this->travel(1)->hour();
        $this->migration->up();
        $this->assertSame($before, $snapshot());
        $this->assertSame(2, Invitation::whereNull('service_type')->whereNull('managed_by')->count());
        $this->assertTrue(Schema::hasIndex('invitations', ['managed_by']));
        $this->assertSame($preview, route('invitations.preview', $invitation->fresh()));
        $this->assertSame($link, $guest->fresh()->link);
        $this->actingAs($owner)->get($preview)->assertOk();
        $this->migration->down();
        $this->assertSame($before, $snapshot());
        $this->migration->up();
        $this->get($link)->assertOk();
    }

    public function test_services_and_assignments_are_independent_and_config_cannot_restore_access(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $admins = User::factory()->count(2)->create();
        foreach (['self_service', 'full_service'] as $i => $service) {
            $invitation = $customer->invitations()->create(['title' => 'Uji '.$i, 'theme_id' => $this->theme->id,
                'service_type' => $service, 'managed_by' => $admins[$i]->id])->fresh();
            $this->assertSame($service, $invitation->service_type);
            $this->assertTrue($invitation->manager->is($admins[$i]));
            $this->assertTrue($invitation->user->is($customer));
            $ids[] = $invitation->id;
        }
        $this->assertSame($ids, Invitation::accessibleTo($customer)->orderBy('id')->pluck('id')->all());
        config(['invitation_managers' => [$ids[1] => ['owner_id' => $customer->id, 'admin_id' => $admins[0]->id]]]);
        $this->assertSame([$ids[0]], Invitation::accessibleTo($admins[0])->pluck('id')->all());
        $admins[1]->update(['is_active' => false]);
        $this->assertFalse(Invitation::accessibleTo($admins[1])->exists());
        $admins[1]->update(['is_active' => true, 'role' => 'editor']);
        $this->assertFalse(Invitation::accessibleTo($admins[1])->exists());
        $admins[1]->delete();
        $this->assertNull($invitation->fresh()->managed_by);
        $this->assertSame($customer->id, $invitation->fresh()->user_id);
        $this->assertSame('full_service', $invitation->fresh()->service_type);
        $this->assertSame([$ids[0]], Invitation::accessibleTo($admins[0])->pluck('id')->all());
    }

    public function test_rollback_refuses_each_nonempty_column_independently(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $invitation = $customer->invitations()->create(['title' => 'Uji', 'theme_id' => $this->theme->id]);
        foreach ([['service_type' => 'self_service'], ['service_type' => null, 'managed_by' => User::factory()->create()->id]] as $data) {
            $invitation->update($data);
            try {
                $this->migration->down();
                $this->fail('Rollback seharusnya ditolak.');
            } catch (\RuntimeException $e) {
                $this->assertStringContainsString('Rollback dibatalkan', $e->getMessage());
                $this->assertDatabaseHas('invitations', ['id' => $invitation->id] + $data);
            }
        }
    }

    public function test_invalid_service_is_rejected_by_database(): void
    {
        $this->expectException(QueryException::class);
        Invitation::create(['title' => 'Uji', 'theme_id' => $this->theme->id, 'service_type' => 'other']);
    }

    public function test_inactive_admin_cannot_be_assigned(): void
    {
        $owner = User::factory()->create(['role' => 'customer']);
        $admin = User::factory()->create(['is_active' => false]);
        $this->expectException(\InvalidArgumentException::class);
        $owner->invitations()->create(['title' => 'Uji', 'theme_id' => $this->theme->id, 'managed_by' => $admin->id]);
    }
}
