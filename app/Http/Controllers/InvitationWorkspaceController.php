<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\Setting;
use App\View\InvitationTemplateResolver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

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
            ! $view || ! $order->allowsDesign() => 'Template tidak tersedia. Hubungi admin.',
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
        $serviceNotes = collect();
        if ($invitation->service_type === 'full_service') {
            $serviceNotes = $invitation->settings()->where('group', 'service_notes')
                ->where('key', 'like', 'service:'.$invitation->user_id.':%')->latest('id')->limit(10)->get()
                ->map(fn (Setting $entry) => $entry->value + [
                    'text' => Crypt::decryptString($entry->value['note']),
                    'date' => $entry->created_at->format('d/m/Y H:i'),
                ]);
            $request = Setting::getValue($invitation->id, 'revision_request');
            if (($request['owner'] ?? null) === $invitation->user_id && $invitation->user_id !== null) {
                $note = Crypt::decryptString($request['note']);
            }
        }

        return view('workspace.show', compact('invitation', 'progress', 'contact', 'note', 'serviceNotes') + self::summary($invitation, $templates));
    }

    public function recordServiceNote(Request $request, Invitation $invitation)
    {
        DB::transaction(function () use ($request, $invitation) {
            $actor = $request->user();
            $order = Invitation::accessibleTo($actor)->lockForUpdate()->findOrFail($invitation->id);
            abort_unless($order->service_type === 'full_service' && ! $order->published_at && $order->readyForAccess(), 403);
            $data = $request->validate([
                'kind' => 'required|in:materials,revision,approval',
                'revision' => 'required|string',
                'note' => 'required|string|max:2000',
            ]);
            $kind = $data['kind'];
            if ($kind !== 'materials') {
                abort_unless($actor->role === 'admin' && $order->managed_by === $actor->id, 403);
                $request->validate(['confirmed' => 'accepted']);
            }
            abort_unless($data['revision'] === $order->revision(), 409, 'Isi berubah. Tinjau ulang undangan.');
            $entry = [
                'owner' => $order->user_id, 'actor' => $actor->id, 'role' => $actor->role,
                'revision' => $data['revision'], 'kind' => $kind, 'note' => Crypt::encryptString($data['note']),
            ];
            $key = 'service:'.$order->user_id.':'.Str::uuid();
            Setting::setValue($order->id, $key, $entry, 'service_notes');
            if ($kind === 'approval') {
                Setting::setValue($order->id, 'publication_approval', [
                    'owner' => $order->user_id, 'revision' => $data['revision'], 'record' => $key,
                ]);
            } else {
                $order->returnToDraft();
                if ($kind === 'revision') {
                    Setting::setValue($order->id, 'revision_request', $entry, 'workspace');
                }
            }
        });

        return to_route('workspace.show', $invitation)->with('success', 'Catatan Terima Beres tersimpan.');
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

    public function updateColor(Request $request, Invitation $invitation)
    {
        DB::transaction(function () use ($request, $invitation) {
            $order = Invitation::lockForUpdate()->findOrFail($invitation->id);
            abort_unless($order->canChooseColor($request->user()), 403);
            $request->session()->flash('editor.'.$order->id, ['section' => 'colors']);
            $data = $request->validate([
                'variant' => ['required', 'string', \Illuminate\Validation\Rule::in(array_keys($order->colorOptions()))],
                'theme_id' => 'missing',
            ], ['variant.in' => 'Pilih warna yang tersedia untuk tema saat ini.']);
            if ($order->colorVariant() !== $data['variant']) {
                Setting::setValue($order->id, 'color_variant', $data['variant'], 'design');
                $order->returnToDraft();
                $order->save();
            }
        });

        return back()->with('success', 'Warna undangan tersimpan.');
    }

    public function editor(Invitation $invitation, InvitationTemplateResolver $templates)
    {
        abort_unless($invitation->canEditContent(auth()->user()), 403);
        $invitation->load(['theme', 'couple', 'events', 'stories', 'galleries', 'gifts', 'musics']);
        abort_unless($templates->resolve($invitation->theme?->slug), 404);

        return view('admin.invitations.show', compact('invitation'));
    }
}
