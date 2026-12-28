<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class WorkspaceDistributionController extends Controller
{
    private const CATEGORIES = [
        'keluarga' => 'Keluarga', 'teman' => 'Teman', 'rekan_kerja' => 'Rekan Kerja',
        'vip' => 'VIP', 'lainnya' => 'Lainnya',
    ];

    public function share(Invitation $invitation)
    {
        $guests = $invitation->guests()->latest('id')->paginate(50);

        return view('workspace.guests.share', compact('invitation', 'guests') + [
            'categories' => self::CATEGORIES,
            'published' => Invitation::visibleToGuests()->whereKey($invitation)->exists(),
        ]);
    }

    public function bulk(Request $request, Invitation $invitation)
    {
        $data = $request->validate([
            'invitation_id' => 'prohibited',
            'action' => 'required|in:category,export,delete',
            'guests' => 'required|array|min:1|max:50',
            'guests.*' => 'required|integer|min:1|distinct',
            'confirmed_count' => 'required|integer|min:1|max:50',
            'category' => ['exclude_unless:action,category', 'required', Rule::in(array_keys(self::CATEGORIES))],
        ]);

        return DB::transaction(function () use ($data, $invitation) {
            $query = $invitation->guests()->whereKey($data['guests']);
            $guests = $query->lockForUpdate()->latest('id')->get();
            $count = $guests->count();
            if ($count !== count($data['guests']) || $count !== (int) $data['confirmed_count']) {
                throw ValidationException::withMessages(['guests' => 'Pilihan tamu berubah. Periksa dan konfirmasi ulang.']);
            }

            if ($data['action'] === 'export') {
                return response()->streamDownload(function () use ($guests, $invitation) {
                    $file = fopen('php://output', 'w');
                    fputcsv($file, ['Nama', 'WhatsApp', 'Kategori', 'Tautan personal'], ',', '"', '');
                    foreach ($guests as $guest) {
                        $guest->setRelation('invitation', $invitation);
                        $row = [$guest->name, $guest->phone, $guest->category_label, $guest->link];
                        foreach ($row as $i => $value) {
                            if (preg_match('/^(?:[\t\r\n]|\s*[=+@-])/u', (string) $value)) {
                                $row[$i] = "'".$value;
                            }
                        }
                        fputcsv($file, $row, ',', '"', '');
                    }
                    fclose($file);
                }, 'tamu-'.$invitation->id.'.csv', ['Content-Type' => 'text/csv; charset=UTF-8', 'Cache-Control' => 'no-store, private']);
            }

            if ($data['action'] === 'delete') {
                $query->delete();
                $message = "$count tamu dihapus.";
            } else {
                $query->update(['category' => $data['category']]);
                $message = "Kategori $count tamu diperbarui.";
            }

            return to_route('workspace.guests.share', $invitation)->with('success', $message);
        });
    }

    public function responses(Invitation $invitation)
    {
        $invitation->loadCount(['guests', 'visitorLogs', 'rsvps as attending_count' => fn ($q) => $q->hadir()]);
        $people = $invitation->rsvps()->hadir()->sum('guest_count');
        $rsvps = $invitation->rsvps()->with(['guest' => fn ($q) => $q->where('invitation_id', $invitation->id)])
            ->latest('updated_at')->orderByDesc('id')->paginate(15, ['*'], 'rsvp_page')->withQueryString();
        $wishes = $invitation->wishes()->latest('id')->paginate(15, ['*'], 'wish_page')->withQueryString();

        return view('workspace.responses', compact('invitation', 'rsvps', 'wishes', 'people'));
    }
}
