<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\Invitation;
use App\View\InvitationTemplateData;
use App\View\InvitationTemplateResolver;

class InvitationController extends Controller
{
    /**
     * Menampilkan halaman undangan kepada tamu.
     */
    public function show($slug, $token, InvitationTemplateResolver $templates)
    {
        $invitation = Invitation::visibleToGuests()->where('slug', $slug)->firstOrFail();
        $guest = $invitation->guests()->where('token', $token)->first();
        $data = InvitationTemplateData::make($invitation, $guest);

        if (!$guest) {
            return view('front.invitation.show', $data);
        }

        $templatePath = $templates->resolve($invitation->theme?->slug);

        if ($templatePath === null) {
            abort(404, 'Template undangan tidak ditemukan.');
        }

        if ($guest->status === 'unopened') {
            $guest->markAsOpened();
        } else {
            $guest->increment('total_views');
        }

        return view($templatePath, $data);
    }
}
