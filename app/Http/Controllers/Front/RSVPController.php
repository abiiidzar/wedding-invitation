<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRSVPRequest;
use App\Models\Guest;
use App\Models\Rsvp;
use Illuminate\Http\Request;

class RSVPController extends Controller
{
    /**
     * Simpan data RSVP tamu.
     */
    public function store(StoreRSVPRequest $request, $slug, $token)
    {
        $guest = Guest::forInvitationLink($slug, $token)->firstOrFail();

        // Cek apakah tamu sudah pernah RSVP
        if ($guest->hasRsvped()) {
            return response()->json([
                'message' => 'Anda sudah melakukan konfirmasi kehadiran sebelumnya.'
            ], 400);
        }

        $validated = $request->validated();

        // Simpan data RSVP
        Rsvp::create([
            'guest_id' => $guest->id,
            'invitation_id' => $guest->invitation_id,
            'attendance' => $validated['attendance'],
            'guest_count' => $validated['attendance'] === 'hadir' ? ($validated['guest_count'] ?? 1) : 0,
            'message' => $validated['message'] ?? null,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // Update status tamu menjadi 'rsvped'
        $guest->markAsRsvped();

        return response()->json([
            'message' => 'Terima kasih atas konfirmasi kehadiran Anda!',
            'status' => 'success'
        ], 200);
    }
}
