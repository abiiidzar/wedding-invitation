<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\Setting;
use App\View\InvitationTemplateResolver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvitationPublicationController extends Controller
{
    public function approve(Request $request, Invitation $invitation)
    {
        DB::transaction(function () use ($request, $invitation) {
            $order = Invitation::lockForUpdate()->findOrFail($invitation->id);
            abort_unless($request->user()->isCustomer() && $order->user_id === $request->user()->id
                && $order->service_type === 'full_service' && $order->withinOrderLimits(), 403);
            $revision = $order->revision();
            abort_unless($request->input('revision') === $revision, 409, 'Isi berubah. Tinjau ulang undangan.');
            Setting::setValue($order->id, 'publication_approval', ['owner' => $order->user_id, 'revision' => $revision]);
        });

        return back()->with('success', 'Persetujuan tersimpan. Admin dapat menerbitkan undangan.');
    }

    public function publish(Request $request, Invitation $invitation, InvitationTemplateResolver $templates)
    {
        DB::transaction(function () use ($request, $invitation, $templates) {
            $order = Invitation::lockForUpdate()->findOrFail($invitation->id);
            abort_unless($order->service_type && $order->canEditContent($request->user()), 403);
            abort_if($order->service_type === 'full_service' && ! $order->hasOwnerApproval(), 403);
            abort_unless($templates->resolve($order->theme?->slug), 422, 'Template tidak tersedia.');
            $order->published_at = now();
            $order->save();
        });

        return back()->with('success', 'Undangan diterbitkan.');
    }
}
