<?php

namespace App\View;

use App\Models\Event;
use GuzzleHttp\Psr7\Uri;
use GuzzleHttp\Psr7\UriResolver;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\URL;

final class EventMap
{
    public static function make(Event $event): array
    {
        if ($event->latitude !== null && $event->longitude !== null) {
            $point = [(float) $event->latitude, (float) $event->longitude];

            return ['url' => self::navigation(...$point), 'point' => $point, 'embed' => null];
        }
        $url = self::googleUrl($event->maps_url);
        if ($url === null) {
            return ['url' => null, 'embed' => null];
        }

        return [
            'url' => $url,
            'embed' => self::embedUrl($url) ?? URL::signedRoute('maps.embed', ['url' => $url], absolute: false),
        ];
    }

    public static function navigation(float $lat, float $lon): string
    {
        return sprintf('https://www.google.com/maps?q=%.6F,%.6F', $lat, $lon);
    }

    public static function resolve(string $url): ?string
    {
        // Cache failures too, so an unavailable short link cannot trigger a request on every click.
        $result = Cache::remember('event-map:'.hash('sha256', $url), 300, fn () => self::inspect($url, false));

        return $result['embed'];
    }

    public static function details(string $url): array
    {
        $result = Cache::remember('event-map-details:'.hash('sha256', $url), 300, fn () => self::inspect($url, true));

        return ['location' => $result['location'], 'location_detail' => $result['location_detail']];
    }

    private static function inspect(string $url, bool $details): array
    {
        $result = ['embed' => null, 'location' => null, 'location_detail' => null];
        $visited = [];
        for ($hop = 0; $hop < 4; $hop++) {
            if (self::googleUrl($url) === null || isset($visited[$url])) {
                break;
            }
            $result['embed'] = self::embedUrl($url);
            if (! $details && $result['embed']) {
                return $result;
            }
            if ($details && preg_match('~/maps/place/([^/]+)~', parse_url($url, PHP_URL_PATH) ?? '', $place)) {
                $name = urldecode($place[1]);
                if (! preg_match('/^(?:@|[-+\d.,\s]+$)/', $name)) {
                    $result['location'] = self::plainText($name, 255);
                }
            }
            $visited[$url] = true;
            try {
                $response = Http::connectTimeout(2)->timeout(4)
                    ->withOptions(['allow_redirects' => false, 'stream' => true])->get($url);
                $body = $response->toPsrResponse()->getBody();
                try {
                    if ($details && $response->status() === 200
                        && preg_match('~^(?:text/html|application/xhtml\+xml)(?:;|$)~i', $response->header('Content-Type'))) {
                        // Never execute provider scripts or read an unbounded Maps page.
                        $html = '';
                        $deadline = microtime(true) + 4;
                        while (! $body->eof() && strlen($html) <= 262144 && microtime(true) < $deadline) {
                            $chunk = $body->read(min(8192, 262145 - strlen($html)));
                            if ($chunk === '') {
                                break;
                            }
                            $html .= $chunk;
                        }
                        if ($body->eof() && strlen($html) <= 262144) {
                            $result = self::metadata($html, $result['location']) + $result;
                        }
                    }
                } finally {
                    $body->close();
                }
            } catch (ConnectionException|\RuntimeException) {
                break;
            }
            if (! in_array($response->status(), [301, 302, 303, 307, 308], true)) {
                break;
            }
            $location = $response->header('Location');
            if ($location === '' || preg_match('/[\x00-\x20\x7f\\\\]/', $location)) {
                break;
            }
            $absolute = str_starts_with($location, '//') ? 'https:'.$location : $location;
            if (str_contains($absolute, '://') && self::googleUrl($absolute) === null) {
                break;
            }
            try {
                $url = (string) UriResolver::resolve(new Uri($url), new Uri($location));
            } catch (\InvalidArgumentException) {
                break;
            }
            if (! $details && self::googleUrl($url) !== null && ($embed = self::embedUrl($url))) {
                $result['embed'] = $embed;

                return $result;
            }
        }

        return $result;
    }

    private static function metadata(string $html, ?string $expectedName): array
    {
        $dom = new \DOMDocument;
        if (! @$dom->loadHTML('<?xml encoding="utf-8" ?>'.$html, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING)) {
            return [];
        }
        $place = null;
        foreach ((new \DOMXPath($dom))->query('//script[@type="application/ld+json"]') as $script) {
            $data = json_decode($script->textContent, true, 16);
            if (! is_array($data)) {
                continue;
            }
            $nodes = $data['@graph'] ?? (array_is_list($data) ? $data : [$data]);
            if (! is_array($nodes)) {
                continue;
            }
            if (count($nodes) > 128) {
                return [];
            }
            foreach ($nodes as $node) {
                if (! is_array($node)) {
                    continue;
                }
                $type = $node['@type'] ?? null;
                $name = self::plainText($node['name'] ?? null, 255);
                if (! in_array($type, ['Place', 'EventVenue', 'LocalBusiness', 'Hotel', 'Restaurant', 'PlaceOfWorship', 'Mosque', 'Church'], true)
                    && ! ($type === null && $expectedName !== null && $name && isset($node['address']))) {
                    continue;
                }
                // A second place is ambiguous even if only one includes an address.
                if ($place !== null || ($expectedName !== null && $name !== null
                    && mb_strtolower($expectedName) !== mb_strtolower($name))) {
                    return [];
                }
                $address = $node['address'] ?? null;
                if (is_array($address)) {
                    $address = implode(', ', array_filter(array_map(
                        fn ($key) => self::plainText($address[$key] ?? null, 255),
                        ['streetAddress', 'addressLocality', 'addressRegion', 'postalCode', 'addressCountry'],
                    )));
                }
                $place = array_filter(['location' => $name, 'location_detail' => self::plainText($address, 2000)],
                    fn ($value) => $value !== null);
            }
        }

        return $place ?? [];
    }

    private static function plainText(mixed $value, int $max): ?string
    {
        if (! is_string($value) || ! mb_check_encoding($value, 'UTF-8')) {
            return null;
        }
        $value = trim(preg_replace('/[\x00-\x1f\x7f]/', ' ', strip_tags($value)));

        return $value !== '' && mb_strlen($value) <= $max ? $value : null;
    }

    private static function embedUrl(string $url): ?string
    {
        // Short-link query parameters are not the destination; only trust their resolved URL.
        if (in_array(parse_url($url, PHP_URL_HOST), ['maps.app.goo.gl', 'goo.gl'], true)) {
            return null;
        }
        parse_str(parse_url($url, PHP_URL_QUERY) ?? '', $params);
        if (parse_url($url, PHP_URL_PATH) === '/maps/embed') {
            if (is_string($params['pb'] ?? null) && $params['pb'] !== '') {
                return 'https://www.google.com/maps/embed?'.http_build_query(['pb' => $params['pb']]);
            }
        }
        if (is_string($params['query_place_id'] ?? null) && $params['query_place_id'] !== '') {
            return 'https://www.google.com/maps?'.http_build_query(['q' => 'place_id:'.$params['query_place_id'], 'output' => 'embed']);
        }
        if (is_string($params['cid'] ?? null) && preg_match('/^\d+$/D', $params['cid'])) {
            return 'https://www.google.com/maps?'.http_build_query(['cid' => $params['cid'], 'output' => 'embed']);
        }
        $path = rawurldecode(parse_url($url, PHP_URL_PATH) ?? '');
        if (str_starts_with($path, '/maps/dir/')) {
            return null;
        }
        if (preg_match('/!1s0x[0-9a-f]+:0x([0-9a-f]{1,16})(?:!|\/|$)/i', $path, $place)) {
            // CID is unsigned 64-bit; hexdec can round large values through a float.
            $cid = sprintf('%u', unpack('J', hex2bin(str_pad($place[1], 16, '0', STR_PAD_LEFT)))[1]);

            return 'https://www.google.com/maps?'.http_build_query(['cid' => $cid, 'output' => 'embed']);
        }
        // !3d / !4d identify the selected place. @lat,lng is only the camera position.
        if (preg_match('/!3d(-?\d+(?:\.\d+)?)!4d(-?\d+(?:\.\d+)?)/', $path, $point)
            && abs((float) $point[1]) <= 90 && abs((float) $point[2]) <= 180) {
            return 'https://www.google.com/maps?'.http_build_query(['q' => $point[1].','.$point[2], 'output' => 'embed']);
        }
        $query = $params['query'] ?? $params['q'] ?? null;
        if (is_string($query) && trim($query) !== '') {
            return 'https://www.google.com/maps?'.http_build_query(['q' => $query, 'output' => 'embed']);
        }

        return null;
    }

    private static function googleUrl(?string $value): ?string
    {
        $url = trim($value ?? '');
        if (strlen($url) > 4096 || !filter_var($url, FILTER_VALIDATE_URL) || preg_match('/[\x00-\x20\x7f\\\\]/', $url)) {
            return null;
        }
        $parts = parse_url($url);
        if (($parts['scheme'] ?? '') !== 'https' || isset($parts['user']) || isset($parts['pass']) || isset($parts['port'])) {
            return null;
        }
        $path = $parts['path'] ?? '/';
        $allowed = match ($parts['host'] ?? '') {
            'google.com', 'www.google.com', 'google.co.id', 'www.google.co.id' => $path === '/maps' || str_starts_with($path, '/maps/'),
            'maps.google.com', 'maps.google.co.id' => $path === '/' || $path === '/maps' || str_starts_with($path, '/maps/'),
            'maps.app.goo.gl' => $path !== '/',
            'goo.gl' => str_starts_with($path, '/maps/'),
            default => false,
        };

        return $allowed ? $url : null;
    }
}
