<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class EventPlaceController extends Controller
{
    public function __invoke(Request $request, Invitation $invitation)
    {
        abort_unless($invitation->canEditContent($request->user()), 403);
        $search = $request->has('query');
        $data = $request->validate($search ? ['query' => 'required|string|min:3|max:180'] : [
            'lat' => 'required|numeric|between:-90,90', 'lon' => 'required|numeric|between:-180,180',
        ]);
        $params = $search ? ['q' => $data['query'], 'limit' => 5] : [
            'lat' => round($data['lat'], 6), 'lon' => round($data['lon'], 6),
        ];
        $url = rtrim(config('services.maps.geocoder'), '/').($search ? '/search' : '/reverse');
        $key = 'places:'.hash('sha256', $url.json_encode($params));
        $places = Cache::remember($key, 86400, function () use ($url, $params, $search) {
            // Shared across all editors, including reverse lookups. No autocomplete or retries.
            if (! Cache::add('places:request', true, 2)) {
                abort(429, 'Tunggu sebentar sebelum mencari lagi.', ['Retry-After' => '2']);
            }
            try {
                $response = Http::withoutRedirecting()->connectTimeout(2)->timeout(5)
                    ->withUserAgent('WeddingInvitationMapPicker/1.0 ('.config('app.url').')')
                    ->get($url, $params + ['format' => 'jsonv2', 'accept-language' => 'id']);
            } catch (ConnectionException) {
                abort(503);
            }
            abort_unless($response->ok() && is_array($response->json()), 503);
            $rows = $search ? $response->json() : [$response->json()];
            $places = [];
            foreach (array_slice($rows, 0, 5) as $row) {
                if (! is_numeric($row['lat'] ?? null) || ! is_numeric($row['lon'] ?? null)
                    || abs($row['lat']) > 90 || abs($row['lon']) > 180 || ! is_string($row['display_name'] ?? null)) {
                    continue;
                }
                $places[] = [
                    'lat' => (float) $row['lat'], 'lon' => (float) $row['lon'],
                    'location' => is_string($row['name'] ?? null) ? $row['name'] : null,
                    'location_detail' => $row['display_name'],
                ];
            }

            return $places;
        });

        return response()->json($places)->header('Cache-Control', 'no-store');
    }
}
