<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Invitation;

class CheckInvitationOwner
{
    public function handle(Request $request, Closure $next)
    {
        $invitation = $request->route('invitation') ?? $request->route('id');

        if ($invitation instanceof Invitation) {
            $invitationId = $invitation->id;
        } else {
            $invitationId = $invitation;
        }

        $invitation = Invitation::find($invitationId);

        if (!$invitation) {
            abort(404, 'Invitation not found.');
        }

        $user = auth()->user();

        // Super admin bisa akses semua
        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        // Cek apakah user adalah pemilik undangan
        if ($invitation->user_id !== $user->id) {
            abort(403, 'You do not have permission to access this invitation.');
        }

        return $next($request);
    }
}
