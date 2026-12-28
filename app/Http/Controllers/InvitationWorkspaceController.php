<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\Setting;
use App\View\InvitationTemplateResolver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class InvitationWorkspaceController extends Controller
{
    public static function summary(Invitation $order, InvitationTemplateResolver $templates): array
    {
        $view = $templates->resolve($order->theme?->slug);
        $cover = $view ? 'themes/'.explode('.', $view)[1].'/preview.webp' : null;
        $full = $order->service_type === 'full_service';
        $approved = $full && $order->hasOwnerApproval();
        $publication = match (true) {
            (bool) $order->published_at => 'Sudah terbit',
            $approved => 'Disetujui, menunggu admin',
            $full => 'Menunggu persetujuan pelanggan',
            default => 'Belum terbit',
        };
        $restriction = match (true) {
            ! $order->service_type => 'Layanan belum dipetakan. Hubungi admin.',
            ! $order->is_active => 'Pesanan nonaktif.',
            ! $order->is_paid => 'Menunggu konfirmasi pembayaran.',
            $order->expired_at && ! $order->expired_at->isFuture() => 'Masa aktif berakhir.',
            $order->max_guests <= 0 || $order->guests_count > $order->max_guests => 'Kuota tamu terlampaui.',
            ! $view => 'Template tidak tersedia. Hubungi admin.',
            default => null,
        };

        return compact('publication', 'approved', 'restriction', 'cover');
    }

    public function show(Invitation $invitation, InvitationTemplateResolver $templates)
    {
        $invitation->load(['theme', 'couple', 'events'])->loadCount(['guests', 'rsvps', 'wishes']);
        $event = $invitation->events->firstWhere('is_main', true) ?? $invitation->events->first();
        $progress = [
            'Nama kedua mempelai' => filled($invitation->couple?->groom_name) && filled($invitation->couple?->bride_name),
            'Tanggal dan waktu acara' => $event?->date && $event->time_start,
            'Lokasi acara' => filled($event?->location),
        ];
        $phone = config('catalog.whatsapp');
        $contact = preg_match('/^[1-9][0-9]{7,14}$/D', (string) $phone) ? "https://wa.me/$phone" : null;
        $note = null;
        if ($invitation->service_type === 'full_service') {
            $request = Setting::getValue($invitation->id, 'revision_request');
            if (($request['owner'] ?? null) === $invitation->user_id && $invitation->user_id !== null) {
                $note = Crypt::decryptString($request['note']);
            }
        }

        return view('workspace.show', compact('invitation', 'progress', 'contact', 'note') + self::summary($invitation, $templates));
    }

    public function requestRevision(Request $request, Invitation $invitation)
    {
        DB::transaction(function () use ($request, $invitation) {
            $order = Invitation::lockForUpdate()->findOrFail($invitation->id);
            abort_unless($request->user()->isCustomer() && $order->user_id === $request->user()->id
                && $order->service_type === 'full_service' && ! $order->published_at && $order->withinOrderLimits(), 403);
            $data = $request->validate(['revision' => 'required|string', 'note' => 'required|string|max:2000']);
            abort_unless($data['revision'] === $order->revision(), 409, 'Isi berubah. Tinjau ulang undangan.');

            // Invalidate approval and outstanding approval forms for the previous review.
            $order->returnToDraft();
            Setting::setValue($order->id, 'revision_request', [
                'owner' => $order->user_id,
                'note' => Crypt::encryptString($data['note']),
            ], 'workspace');
        });

        return to_route('workspace.show', $invitation)->with('success', 'Permintaan revisi tersimpan.');
    }

    public function editor(Invitation $invitation, InvitationTemplateResolver $templates)
    {
        abort_unless($invitation->canEditContent(auth()->user()), 403);
        $invitation->load(['theme', 'couple', 'events', 'stories', 'galleries', 'gifts', 'musics']);
        abort_unless($templates->resolve($invitation->theme?->slug), 404);

        return view('admin.invitations.show', compact('invitation'));
    }
}
