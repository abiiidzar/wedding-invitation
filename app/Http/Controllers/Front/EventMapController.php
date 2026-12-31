<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\View\EventMap;
use Illuminate\Http\Request;

class EventMapController extends Controller
{
    public function __invoke(Request $request)
    {
        $data = $request->validate(['url' => ['required', 'string', 'max:4096']]);
        $embed = EventMap::resolve($data['url']);

        if ($embed === null) {
            return response('Peta dari tautan tersimpan belum dapat ditampilkan. Gunakan tombol Buka Google Maps pada undangan.', 422)
                ->header('Content-Type', 'text/plain; charset=UTF-8')
                ->header('Cache-Control', 'no-store');
        }

        return redirect()->away($embed)->header('Referrer-Policy', 'no-referrer');
    }
}
