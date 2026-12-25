<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Guest;

class GuestTokenMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->route('token');

        if (!$token) {
            return redirect()->route('login'); // Atau ke halaman 404
        }

        // Cari tamu berdasarkan token
        $guest = Guest::where('token', $token)->first();

        // Jika token tidak ditemukan, kita biarkan proses tetap lanjut ke controller
        // Controller akan menangani jika tamu adalah null (menampilkan undangan sebagai public/guest umum)
        // Atau Anda bisa memilih untuk abort(403) jika ingin ketat.
        if ($guest) {
            // Inject data guest ke dalam request agar controller tidak perlu query DB lagi
            $request->attributes->add(['currentGuest' => $guest]);
        }

        return $next($request);
    }
}
