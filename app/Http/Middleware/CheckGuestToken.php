<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Guest;

class CheckGuestToken // <-- Ubah nama class di sini
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->route('token');

        if (!$token) {
            return redirect()->route('login');
        }

        $guest = Guest::where('token', $token)->first();

        if ($guest) {
            $request->attributes->add(['currentGuest' => $guest]);
        }

        return $next($request);
    }
}
