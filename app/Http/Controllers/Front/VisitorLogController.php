<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\VisitorLog;
use Illuminate\Http\Request;

class VisitorLogController extends Controller
{
    /**
     * Catat log kunjungan tamu (dikirim via AJAX saat tamu meninggalkan halaman).
     */
    public function log(Request $request, $slug, $token)
    {
        $invitation = Invitation::where('slug', $slug)->first();
        $guest = Guest::where('token', $token)->first();

        if (!$invitation) {
            return response()->json(['error' => 'Invalid invitation'], 404);
        }

        $validated = $request->validate([
            'duration' => 'nullable|integer',
            'scroll_depth' => 'nullable|integer',
        ]);

        VisitorLog::create([
            'invitation_id' => $invitation->id,
            'guest_id' => $guest?->id, // Bisa null jika tamu umum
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
