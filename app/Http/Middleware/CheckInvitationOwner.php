<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Invitation;

class CheckInvitationOwner
{
    public function handle(Request $request, Closure $next)
    {
        $invitation = $request->route('invitation');
        abort_unless($invitation instanceof Invitation, 404);
        abort_unless(Invitation::accessibleTo($request->user())->whereKey($invitation)->exists(), 403);

        return $next($request);
    }
}
