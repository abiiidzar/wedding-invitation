<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkspaceDistributionTest extends TestCase
{
    use RefreshDatabase;

    private Invitation $order;
    private Invitation $other;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $owner = User::factory()->create(['role' => 'customer']);
        $this->actingAs($owner);
        $common = [
            'theme_id' => Theme::create(['name' => 'Tema Uji', 'slug' => 'tema-uji'])->id,
            'managed_by' => User::factory()->create(['role' => 'admin'])->id,
            'max_guests' => 100,
        ];
        $this->order = $owner->invitations()->create($common + ['title' => 'Acara A', 'service_type' => 'full_service']);
        $this->other = $owner->invitations()->create($common + ['title' => 'Acara B', 'service_type' => 'self_service']);
    }

    public function test_personal_preview_and_whatsapp_are_read_only_and_reusable(): void
    {
        $invitation = $this->order;
        $invitation->couple()->create(['groom_name' => 'Adi', 'bride_name' => 'Ayu']);
        $guest = $invitation->guests()->create(['name' => "Dina & O'Neil", 'phone' => '0812-0000-0000']);
        $invitation->guests()->create(['name' => 'Tanpa HP']);
        $outside = $this->other->guests()->create(['name' => 'Tamu luar']);
        $message = implode("\n\n", [
            "Tanpa mengurangi rasa hormat, perkenankan kami mengundang Bapak/Ibu/Saudara/i *Dina & O'Neil* untuk menghadiri acara kami.",
            '*Berikut link undangan kami*, untuk info lengkap dari acara bisa kunjungi:',
            $guest->link,
            'Merupakan suatu kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan untuk hadir dan memberikan doa restu.',
            '*Mohon maaf perihal undangan hanya dibagikan melalui pesan ini.*',
            'Terima kasih banyak atas perhatiannya.',
        ]);
        $this->get(route('workspace.guests.share', $invitation))->assertOk()
            ->assertSee($message)->assertSee($guest->link)
            ->assertSee('https://wa.me/6281200000000?text='.rawurlencode($message))
            ->assertSee('*Tanpa HP*')->assertSee('https://wa.me/?text=')
            ->assertDontSee($outside->token)->assertSee('Salin tautan terpilih');
        $this->get(route('workspace.guests.index', $invitation))->assertOk()->assertSee(rawurlencode($guest->link));
        $this->get(route('workspace.guests.show', [$invitation, $guest]))->assertOk()->assertSee(rawurlencode($guest->link));
        $html = (string) $this->blade("@include('workspace.guests.message') @include('workspace.guests.message')", compact('guest', 'invitation'));
        $this->assertSame(2, substr_count($html, 'x-ref="result"'));
        $this->assertSame(1, substr_count($html, 'function copyInvitation('));
        $this->assertStringNotContainsString(' id="', $html);
        $this->assertFalse($guest->refresh()->is_sent);
        $this->assertNull($guest->sent_at);
        $this->assertNull($guest->opened_at);
        $this->assertDatabaseCount('visitor_logs', 0);
    }

    public function test_every_route_requires_access_and_bulk_rejects_a_mixed_selection_atomically(): void
    {
        $guest = $this->order->guests()->create(['name' => 'Lokal', 'category' => 'teman']);
        $outside = $this->other->guests()->create(['name' => 'Luar']);
        $url = route('workspace.guests.bulk', $this->order);
        $payload = ['guests' => [$guest->id, $outside->id], 'confirmed_count' => 2, 'category' => 'vip'];
        foreach (['category', 'export', 'delete'] as $action) {
            $this->post($url, $payload + compact('action'))->assertSessionHasErrors('guests');
        }
        $this->assertSame('teman', $guest->refresh()->category);
        $this->assertModelExists($outside);
        $this->actingAs(User::factory()->create(['role' => 'customer']));
        $this->get(route('workspace.guests.share', $this->order))->assertForbidden();
        $this->get(route('workspace.responses', $this->order))->assertForbidden();
        $this->post($url, [])->assertForbidden();
    }

    public function test_bulk_requires_matching_count_unique_ids_and_valid_category(): void
    {
        $guest = $this->order->guests()->create(['name' => 'Satu']);
        $url = route('workspace.guests.bulk', $this->order);
        $data = ['guests' => [$guest->id], 'action' => 'delete'];
        $this->post($url, $data)->assertSessionHasErrors('confirmed_count');
        $this->post($url, $data + ['confirmed_count' => 2])->assertSessionHasErrors('guests');
        $this->post($url, ['guests' => [$guest->id, $guest->id], 'confirmed_count' => 2] + $data)->assertSessionHasErrors('guests.0');
        $this->post($url, ['action' => 'category', 'category' => 'x', 'confirmed_count' => 1] + $data)->assertSessionHasErrors('category');
        $this->assertModelExists($guest);
    }

    public function test_selected_guests_only_are_updated_exported_and_deleted(): void
    {
        $guest = $this->other->guests()->create(['name' => 'Dwi, Sari', 'phone' => '081200000000']);
        $second = $this->other->guests()->create(['name' => '=123']);
        $keep = $this->other->guests()->create(['name' => 'Tetap', 'category' => 'teman']);
        $guest->rsvp()->create(['invitation_id' => $this->other->id, 'attendance' => 'hadir']);
        $wish = $guest->wishes()->create(['invitation_id' => $this->other->id, 'guest_name' => 'Dwi', 'message' => 'Selamat']);
        $url = route('workspace.guests.bulk', $this->other);
        $data = ['guests' => [$guest->id, $second->id], 'confirmed_count' => '2'];
        $this->post($url, $data + ['action' => 'category', 'category' => 'vip'])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame('vip', $guest->refresh()->category);
        $this->assertSame('vip', $second->refresh()->category);
        $csv = $this->post($url, $data + ['action' => 'export'])->assertDownload()->streamedContent();
        $this->assertStringContainsString('"Dwi, Sari",081200000000,VIP,'.$guest->link, $csv);
        $this->assertStringContainsString("'=123", $csv);
        $this->assertStringNotContainsString($keep->token, $csv);
        $this->post($url, $data + ['action' => 'delete'])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertModelMissing($guest);
        $this->assertModelMissing($second);
        $this->assertDatabaseCount('rsvps', 0);
        $this->assertNull($wish->refresh()->guest_id);
        $this->assertSame('teman', $keep->refresh()->category);
    }

    public function test_responses_and_totals_are_scoped_to_the_selected_invitation(): void
    {
        foreach ([$this->order, $this->other] as $order) {
            $guest = $order->guests()->create(['name' => 'Tamu '.$order->title]);
            $order->rsvps()->create(['guest_id' => $guest->id, 'attendance' => 'hadir', 'guest_count' => 3]);
            $order->wishes()->create(['guest_name' => $guest->name, 'message' => 'Pesan '.$order->title]);
        }
        $this->actingAs($this->order->manager)->get(route('workspace.responses', $this->order))->assertOk()
            ->assertSee('Tamu Acara A')->assertSee('Hadir: 3 orang')->assertSee('Pesan Acara A')
            ->assertDontSee('Tamu Acara B')->assertDontSee('Pesan Acara B')->assertViewHas('people', 3)
            ->assertViewHas('invitation', fn ($i) => $i->guests_count === 1 && $i->attending_count === 1);
    }
}
