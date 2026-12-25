<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\Guest;
use Illuminate\Http\Request;

class InvitationController extends Controller
{
    /**
     * Menampilkan halaman undangan kepada tamu.
     */
    public function show($slug, $token)
    {
        $invitation = Invitation::where('slug', $slug)
            ->with(['theme', 'couple', 'events', 'stories', 'galleries', 'gifts', 'musics', 'settings'])
            ->firstOrFail();

        $guest = Guest::where('token', $token)->first();

        if (!$guest) {
            return view('front.invitation.show', [
                'invitation' => $invitation,
                'guest' => null,
            ]);
        }

        if ($guest->status === 'unopened') {
            $guest->markAsOpened();
        } else {
            $guest->increment('total_views');
        }

        $templatePath = $this->resolveTemplatePath($invitation->theme?->slug);

        if (!view()->exists($templatePath)) {
            abort(404, 'Template undangan tidak ditemukan.');
        }

        return view($templatePath, [
            'invitation' => $invitation,
            'guest' => $guest,
            'isPublic' => !$guest,
        ]);
    }

    protected function resolveTemplatePath(?string $themeSlug): string
    {
        $candidates = [];

        if (!empty($themeSlug)) {
            $candidates[] = $themeSlug;
            $candidates[] = str_replace('minangkabau-', 'minang-', $themeSlug);
        }

        $candidates[] = 'minang-premium';

        foreach (array_unique(array_filter($candidates)) as $candidate) {
            $templatePath = 'templates.' . $candidate . '.index';

            if (view()->exists($templatePath)) {
                return $templatePath;
            }
        }

        return 'templates.minang-premium.index';
    }
}
