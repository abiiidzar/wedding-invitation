<?php

namespace App\Http\Middleware;

use App\Models\Invitation;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckInvitationContent
{
    public function handle(Request $request, Closure $next)
    {
        return DB::transaction(function () use ($request, $next) {
            $invitation = Invitation::lockForUpdate()->findOrFail($request->route('invitation')->id);
            abort_unless($request->routeIs('admin.*') === $request->user()->isAdmin()
                && $invitation->canEditContent($request->user()), 403);
            $request->route()->setParameter('invitation', $invitation);
            $response = $next($request);
            // Laravel can return a redirect for a validation exception.
            if ($invitation->service_type && ! isset($response->exception) && $response->isRedirect()) {
                $invitation->returnToDraft();
                $invitation->save();
            }

            return $response;
        });
    }
}
