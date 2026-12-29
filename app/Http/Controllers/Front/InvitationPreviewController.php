<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\Theme;
use App\View\InvitationDemoData;
use App\View\InvitationTemplateData;
use App\View\InvitationTemplateResolver;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;

class InvitationPreviewController extends Controller
{
    public function demo(string $slugTema, InvitationTemplateResolver $templates): View
    {
        $view = $templates->resolve($slugTema, allowLegacy: false);
        abort_unless($view && Theme::active()->where('slug', $slugTema)->exists(), 404);

        $filters = CatalogController::filters(request()) + CatalogController::variantQuery($slugTema);
        $colors = config('invitation-colors')[$slugTema] ?? [];
        return view($view, InvitationDemoData::make($slugTema) + [
            'demoSlug' => $slugTema,
            'filters' => $filters,
            'demoColors' => $colors,
            'previewVariant' => $filters['variant'] ?? array_key_first($colors),
        ]);
    }

    public function preview(Invitation $invitation, InvitationTemplateResolver $templates): Response
    {
        $view = $templates->resolve($invitation->theme?->slug);
        abort_if($view === null, 404);

        $data = ['mode' => 'preview', 'isPublic' => false] + InvitationTemplateData::make($invitation, null);
        $variant = request()->query('variant');
        if (is_string($variant) && isset($invitation->colorOptions()[$variant]) && $invitation->canChooseColor(request()->user())) {
            $data['previewVariant'] = $variant;
        }

        return response()->view($view, $data)->header('Cache-Control', 'private, no-store');
    }
}
