<?php

namespace Tests\Feature;

use App\Models\Couple;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvitationGuestPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_invitation_page_returns_200_for_existing_theme_slug(): void
    {
        $user = User::factory()->create();

        $theme = Theme::create([
            'name' => 'Minangkabau Emas',
            'slug' => 'minangkabau-emas',
            'primary_color' => '#D4AF37',
            'secondary_color' => '#800000',
            'accent_color' => '#F5E6CC',
            'background_color' => '#1a0a0a',
            'font_family' => 'Playfair Display, serif',
            'background_type' => 'gradient',
            'background_value' => 'linear-gradient(135deg, #1a0a0a 0%, #2d1b1b 50%, #1a0a0a 100%)',
            'cover_style' => 'classic',
            'animation_set' => 'elegant',
            'is_active' => true,
            'is_premium' => false,
            'price' => 0,
            'order' => 1,
        ]);

        $invitation = Invitation::create([
            'user_id' => $user->id,
            'theme_id' => $theme->id,
            'slug' => 'undangan-coba',
            'title' => 'Undangan Coba',
            'is_active' => true,
            'is_paid' => true,
            'published_at' => now(),
            'max_guests' => 100,
        ]);

        Couple::create([
            'invitation_id' => $invitation->id,
            'groom_name' => 'Andri',
            'groom_nickname' => 'Andri',
            'groom_parents' => 'Bapak A',
            'bride_name' => 'Putri',
            'bride_nickname' => 'Putri',
            'bride_parents' => 'Bapak B',
            'description' => 'Deskripsi',
            'quote' => 'Quote',
            'wedding_date' => '2026-08-20',
        ]);

        $guest = Guest::create([
            'invitation_id' => $invitation->id,
            'name' => 'Tamu',
            'token' => 'guest-token-test',
            'status' => 'unopened',
            'total_views' => 0,
        ]);

        $response = $this->get(route('invitation.show', [
            'slug' => $invitation->slug,
            'token' => $guest->token,
        ]));

        $response->assertOk();
    }
}
