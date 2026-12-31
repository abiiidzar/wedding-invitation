<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Theme;
use App\View\InvitationTemplateResolver;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class CatalogController extends Controller
{
    public function __construct(private InvitationTemplateResolver $templates) {}

    private function availableDesigns(): \Illuminate\Support\Collection
    {
        return Theme::active()->orderBy('order')->orderBy('name')->get(['name', 'slug', 'settings'])
            ->filter(fn ($theme) => $this->templates->resolve($theme->slug, allowLegacy: false))
            ->map(fn ($theme) => $this->design($theme));
    }

    public function home(): Response
    {
        try {
            $designs = $this->availableDesigns()->take(2);
        } catch (QueryException $error) {
            report($error);
            // Keep the service guide and login accessible when the catalog is offline.
            $designs = null;
        }

        $number = (string) config('catalog.whatsapp');
        return response()->view('front.catalog.home', [
            'designs' => $designs,
            'contact' => preg_match('/^[1-9][0-9]{7,14}$/D', $number) ? "https://wa.me/$number" : null,
        ]);
    }

    public function index(Request $request): Response
    {
        $filters = self::filters($request);
        try {
            $available = $this->availableDesigns();
        } catch (QueryException $error) {
            report($error);
            return $this->failure(503);
        }

        $categories = $available->pluck('category')->filter()->unique()->sort();
        $designs = $available->filter(fn ($item) =>
            (!isset($filters['category']) || $item['category'] === $filters['category']) &&
            (!isset($filters['q']) || Str::contains($item['name'], $filters['q'], true)
                || Str::contains($item['slug'], $filters['q'], true)));

        return response()->view('front.catalog.index', compact('designs', 'categories', 'filters') + [
            'empty' => $available->isEmpty(),
        ]);
    }

    public static function filters(Request $request): array
    {
        $filters = [];
        foreach (['q', 'category'] as $key) {
            $value = $request->query()[$key] ?? null;
            if (is_string($value) && trim($value) !== '') {
                $filters[$key] = mb_substr(trim($value), 0, 100);
            }
        }
        return $filters;
    }

    public static function variantQuery(string $slug, bool $strict = true): array
    {
        $variant = request()->query('variant');
        if (is_string($variant) && isset(config('invitation-colors')[$slug][$variant])) {
            return ['variant' => $variant];
        }
        abort_if($strict && $variant !== null, 404);

        return [];
    }

    private function design(Theme $theme): array
    {
        $options = config('catalog.themes.'.$theme->slug, []);
        return [
            'name' => $theme->name, 'slug' => $theme->slug, 'prices' => $theme->catalogPrices(),
            'category' => $options['category'] ?? null,
            'colors' => config('invitation-colors')[$theme->slug] ?? [],
            'variantQuery' => self::variantQuery($theme->slug, strict: false),
        ];
    }

    public function services(Request $request, string $slug): Response|RedirectResponse
    {
        try {
            $theme = Theme::active()->where('slug', $slug)->first(['name', 'slug', 'settings']);
        } catch (QueryException $error) {
            report($error);
            return $this->failure(503);
        }
        if (!$theme || $theme->slug !== $slug || !$this->templates->resolve($slug, allowLegacy: false)) {
            return $this->failure(404);
        }

        $design = $this->design($theme);
        $filters = self::filters($request) + self::variantQuery($slug);
        $variant = $filters['variant'] ?? array_key_first($design['colors']);
        $color = $design['colors'][$variant][0] ?? null;
        $services = config('catalog.services');
        $selected = $request->query()['service_type'] ?? null;
        abort_if($selected !== null && (!is_string($selected) || !isset($services[$selected])), 404);
        $draft = $order = null;
        if ($selected) {
            $price = $design['prices'][$selected];
            $number = config('catalog.whatsapp');
            $ready = $price && preg_match('/^[1-9][0-9]{7,14}$/D', (string) $number);
            $intent = $ready ? 'memesan' : 'menanyakan ketersediaan';
            $draft = "Halo Admin, \nSaya ingin $intent tema {$theme->name} (kode: $slug).\nLayanan: {$services[$selected][0]}";
            if ($color) {
                $draft .= "\nWarna: $color";
            }
            $draft .= $price ? "\nHarga: $price" : "\nMohon informasi harga.";
            if ($ready) {
                if ($request->routeIs('catalog.order') && ($request->query()['price'] ?? null) === $price) {
                    return redirect()->away("https://wa.me/$number?text=".rawurlencode($draft))
                        ->header('Cache-Control', 'no-store');
                }
                $order = route('catalog.order', ['slug' => $slug, 'service_type' => $selected, 'price' => $price] + $filters);
            }
        }
        return response()->view('front.catalog.services', compact('design', 'filters', 'services', 'selected', 'draft', 'order', 'variant', 'color'))
            ->header('Cache-Control', 'private, no-store');
    }

    private function failure(int $status): Response
    {
        return response()->view('front.catalog.index', ['failure' => $status], $status);
    }
}
