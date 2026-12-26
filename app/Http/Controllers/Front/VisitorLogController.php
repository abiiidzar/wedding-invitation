<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\VisitorLog;
use Illuminate\Http\Request;

class VisitorLogController extends Controller
{
    /**
     * Catat log kunjungan tamu (dikirim via AJAX saat tamu meninggalkan halaman).
     */
    public function log(Request $request, $slug, $token)
    {
        $guest = Guest::forInvitationLink($slug, $token)->firstOrFail();

        $validated = $request->validate([
            'duration' => 'nullable|integer',
            'scroll_depth' => 'nullable|integer',
        ]);

        VisitorLog::create([
            'invitation_id' => $guest->invitation_id,
            'guest_id' => $guest->id,
            'session_id' => session()->getId(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'visited_at' => now(),
            'duration' => $validated['duration'] ?? 0,
            'scroll_depth' => $validated['scroll_depth'] ?? 0,
            // Data device, browser, os bisa didapat dari library parsing user agent
            // atau diisi otomatis oleh Model VisitorLog helper
        ]);

        return response()->json(['status' => 'success']);
    }
}
