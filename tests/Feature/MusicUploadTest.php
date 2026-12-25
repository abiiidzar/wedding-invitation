<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MusicUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_upload_music_to_invitation(): void
    {
        Storage::fake('public');

        $user = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $theme = Theme::create([
            'name' => 'Test Theme',
            'slug' => 'test-theme',
            'primary_color' => '#D4AF37',
            'secondary_color' => '#800000',
            'accent_color' => '#F5E6CC',
            'background_color' => '#1a0a0a',
            'is_active' => true,
            'is_premium' => false,
        ]);

        $invitation = Invitation::create([
            'user_id' => $user->id,
            'theme_id' => $theme->id,
            'title' => 'Test Invitation',
            'slug' => 'test-invitation',
            'is_active' => true,
            'is_paid' => true,
        ]);

        $file = UploadedFile::fake()->create('track.mp3', 10, 'audio/mpeg');

        $response = $this->actingAs($user)
            ->post(route('admin.invitations.musics.store', $invitation), [
                'title' => 'Demo Track',
                'file_upload' => $file,
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Musik berhasil ditambahkan ke undangan.');
        $this->assertDatabaseHas('musics', ['title' => 'Demo Track']);
        $this->assertDatabaseHas('invitation_music', ['invitation_id' => $invitation->id]);
    }
}
