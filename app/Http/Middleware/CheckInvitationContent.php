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
            // Validation redirects need the same section and row as successful writes.
            if ($response->isRedirect()) {
                $section = explode('.', $request->route()->getName());
                $row = collect($request->route()->parameters())->except('invitation')->first();
                $request->session()->flash('editor.'.$invitation->id, [
                    'section' => $section[count($section) - 2], 'row' => $row?->getKey(),
                ]);
            }
            if ($invitation->service_type && ! isset($response->exception) && ($response->isRedirect() || $response->isSuccessful())) {
                $invitation->returnToDraft();
                $invitation->save();
            }

            return $response;
        });
    }
}
