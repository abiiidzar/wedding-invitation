<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvitationWorkspaceGuestTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;
    private User $manager;
    private Invitation $self;
    private Invitation $full;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->owner = User::factory()->create(['role' => 'customer']);
        $this->manager = User::factory()->create();
        $theme = Theme::create(['name' => 'Elegant White', 'slug' => 'elegant-white']);
        foreach (['self', 'full'] as $type) {
            $this->$type = $this->owner->invitations()->create([
                'title' => 'Pesanan '.$type, 'theme_id' => $theme->id, 'service_type' => $type.'_service',
                'managed_by' => $this->manager->id, 'max_guests' => 2, 'is_active' => true, 'is_paid' => true,
            ]);
        }
        $this->actingAs($this->owner);
    }

    public function test_search_by_title_or_couple_stays_within_the_account(): void
    {
        $this->full->couple()->create(['groom_name' => 'Bayu', 'bride_name' => 'Ratna']);
        $this->get('/dashboard?q=Ratna')->assertOk()->assertSee($this->full->title)->assertDontSee($this->self->title);
        $this->get('/dashboard?q=self')->assertOk()->assertSee($this->self->title)->assertDontSee($this->full->title);
        $this->actingAs(User::factory()->create(['role' => 'customer']))->get('/dashboard?q=Ratna')
            ->assertOk()->assertSee('Undangan tidak ditemukan')->assertDontSee($this->full->title);
    }

    public function test_panels_and_scoped_guest_routes_on_both_services(): void
    {
        foreach ([$this->self, $this->full] as $order) {
            $order->update(['max_guests' => 3]);
            $guest = $order->guests()->create(['name' => 'Tamu '.$order->id]);
            $url = route('workspace.guests.index', $order);
            foreach ([$this->owner, $this->manager] as $actor) {
                $this->actingAs($actor)->get($url)->assertOk()->assertSee($guest->name);
                $this->get($url.'/create')->assertOk()->assertSee('Simpan & Tambah Lagi');
                $this->get($url.'/'.$guest->id)->assertOk()->assertSee($guest->link);
                $this->get($url.'/'.$guest->id.'/edit')->assertOk()->assertSee('Edit tamu')->assertSee('Terapkan');
            }
        }
        $url = route('workspace.guests.index', $this->self);
        $wrong = $url.'/'.$guest->id;
        $this->get($wrong)->assertNotFound();
        $this->get($wrong.'/edit')->assertNotFound();
        $this->put($wrong, ['name' => 'Salah'])->assertNotFound();
        $this->delete($wrong)->assertNotFound();
        $this->assertModelExists($guest);
        foreach (['customer', 'admin', 'editor'] as $role) {
            $this->actingAs(User::factory()->create(compact('role')))->get($url)->assertForbidden();
            $this->post($url, ['name' => 'Ditolak'])->assertForbidden();
        }
        $this->owner->update(['is_active' => false]);
        $this->actingAs($this->owner)->get($url)->assertRedirect(route('login'));
    }

    public function test_filters_are_not_guest_data_and_writes_recheck_capacity(): void
    {
        $url = route('workspace.guests.index', $this->self);
        $query = '?search=Rani&category=vip&status=opened&page=2';
        $this->post($url, ['name' => '', 'phone' => 'bad'])->assertSessionHasErrors(['name', 'phone']);
        $bad = ['name' => 'Rani', 'invitation_id' => $this->full->id];
        $this->post($url, $bad)->assertSessionHasErrors('invitation_id');
        $this->post($url.$query, ['name' => 'Rani', 'again' => 1])->assertRedirect($url.'/create'.$query);
        $guest = $this->self->guests()->sole();
        $this->assertSame('teman', $guest->category);
        $this->post($url, ['name' => 'Budi'])->assertRedirect($url);
        $this->post($url, ['name' => 'Lebih'])->assertSessionHasErrors('invitation_id');
        $this->get($url.'?search=kosong')->assertSee('Kuota tamu sudah penuh')->assertSee('Tamu belum ditemukan');
        $row = $url.'/'.$guest->id;
        $this->put($row, $bad)->assertSessionHasErrors('invitation_id');
        $this->put($row.$query, ['name' => 'Rania', 'category' => 'keluarga', 'status' => 'checked_in', 'phone' => '081234567890'])->assertRedirect($url.$query);
        $this->assertSame($guest->link, $guest->fresh()->link);
        $this->assertSame('unopened', $guest->fresh()->status);
        $guest->rsvp()->create(['invitation_id' => $this->self->id, 'attendance' => 'maybe']);
        $this->get($url.'?search=081234&category=keluarga&attendance=maybe')->assertSee('Rania')->assertDontSee('Budi');
        $this->get($url.'?attendance=pending')->assertDontSee('Rania')->assertSee('Budi');
        $this->delete($row.$query)->assertRedirect($url.$query);
        $this->assertDatabaseCount('rsvps', 0);
        $this->assertDatabaseCount('guests', 1);
    }

    public function test_pagination_preserves_search_and_ignores_foreign_order_filter(): void
    {
        $this->full->guests()->create(['name' => 'Nama asing']);
        for ($i = 0; $i < 16; $i++) {
            $this->self->guests()->create(['name' => 'Nama '.$i]);
        }
        $url = route('workspace.guests.index', $this->self).'?search=Nama';
        $this->get($url.'&invitation_id='.$this->full->id)->assertSee('Nama 15')->assertDontSee('Nama asing')->assertSee('search=Nama&amp;page=2', false);
        $this->get($url.'&page=2')->assertSee('Nama 0')->assertDontSee('Nama 15');
    }
}
