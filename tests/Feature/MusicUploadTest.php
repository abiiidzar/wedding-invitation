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

        $file = UploadedFile::fake()->createWithContent('track.mp3', '0123456789');

        $response = $this->actingAs($user)
            ->post(route('admin.invitations.musics.store', $invitation), [
                'title' => 'Demo Track',
                'file_upload' => $file,
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Musik berhasil ditambahkan ke undangan.');
        $this->assertDatabaseHas('musics', ['title' => 'Demo Track']);
        $this->assertDatabaseHas('invitation_music', ['invitation_id' => $invitation->id]);

        $music = $invitation->musics()->firstOrFail();
        $preview = route('admin.invitations.musics.preview', [$invitation, $music]);
        $this->get($preview, ['Range' => 'bytes=3-6'])->assertStatus(206)
            ->assertHeader('Content-Range', 'bytes 3-6/10')
            ->assertHeader('Content-Length', '4');
        $url = route('admin.invitations.musics.update', [$invitation, $music]);
        $this->put($url, ['volume' => 101, 'start_seconds' => -1])
            ->assertSessionHasErrors(['volume', 'start_seconds']);
        $this->put($url, ['volume' => 35, 'start_seconds' => 42])
            ->assertRedirect()->assertSessionHas('musicTab', true);
        $this->get(route('admin.invitations.show', $invitation))->assertOk()
            ->assertSee($preview)
            ->assertSee('name="volume"', false)->assertSee('name="start_seconds"', false);
        $audio = view('front.invitation.audio', ['invitation' => $invitation->fresh(), 'publicPlayer' => true])->render();
        $this->assertStringContainsString('data-volume="35"', $audio);
        $this->assertStringContainsString('data-start="42"', $audio);
    }
}
