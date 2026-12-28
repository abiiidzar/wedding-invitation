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

        return view($view, InvitationDemoData::make($slugTema) + [
            'demoSlug' => $slugTema,
            'filters' => CatalogController::filters(request()),
        ]);
    }

    public function preview(Invitation $invitation, InvitationTemplateResolver $templates): Response
    {
        $view = $templates->resolve($invitation->theme?->slug);
        abort_if($view === null, 404);

        $data = ['mode' => 'preview', 'isPublic' => false] + InvitationTemplateData::make($invitation, null);

        return response()->view($view, $data)->header('Cache-Control', 'private, no-store');
    }
}
