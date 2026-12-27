<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GuestController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Guest::with('invitation')->whereIn('invitation_id', Invitation::accessibleTo($user)->select('id'));

        if ($request->filled('invitation_id')) {
            $query->where('invitation_id', $request->invitation_id);
        }

        $guests = $query->latest()->paginate(15);
        $invitations = Invitation::accessibleTo($user)->get();

        return view('admin.guests.index', compact('guests', 'invitations'));
    }

    public function create()
    {
        $user = auth()->user();
        $invitations = Invitation::accessibleTo($user)->get();
        return view('admin.guests.create', compact('invitations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'invitation_id' => 'required|integer|exists:invitations,id',
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'category' => 'required|in:keluarga,teman,rekan_kerja,vip,lainnya',
        ]);

        DB::transaction(function () use ($validated) {
            $this->checkCapacity($validated['invitation_id'], 1);
            Guest::create($validated);
        });

        return redirect()->route('admin.guests.index')
            ->with('success', 'Tamu berhasil ditambahkan.');
    }

    public function show(Guest $guest)
    {
        $this->authorizeGuest($guest);
        return view('admin.guests.show', compact('guest'));
    }

    public function edit(Guest $guest)
    {
        $this->authorizeGuest($guest);
        $user = auth()->user();
        $invitations = Invitation::accessibleTo($user)->get();
        return view('admin.guests.edit', compact('guest', 'invitations'));
    }

    public function update(Request $request, Guest $guest)
    {
        $this->authorizeGuest($guest);
        $validated = $request->validate([
            'invitation_id' => 'required|integer|exists:invitations,id',
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'category' => 'required|in:keluarga,teman,rekan_kerja,vip,lainnya',
        ]);

        DB::transaction(function () use ($guest, $validated) {
            $current = Guest::lockForUpdate()->findOrFail($guest->id);
            $this->authorizeGuest($current);
            $this->checkCapacity($validated['invitation_id'], (int) ($current->invitation_id != $validated['invitation_id']));
            $current->update($validated);
        });

        return redirect()->route('admin.guests.index')
            ->with('success', 'Data tamu berhasil diperbarui.');
    }

    public function destroy(Guest $guest)
    {
        $this->authorizeGuest($guest);
        $guest->delete();
        return redirect()->route('admin.guests.index')
            ->with('success', 'Tamu berhasil dihapus.');
    }

    // Fitur Import Sederhana (Array/JSON)
    public function import(Request $request)
    {
        $validated = $request->validate([
            'invitation_id' => 'required|integer|exists:invitations,id',
            'guests_data' => 'required|array',
            'guests_data.*.name' => 'required|string',
            'guests_data.*.phone' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {
            $this->checkCapacity($validated['invitation_id'], count($validated['guests_data']));
            foreach ($validated['guests_data'] as $data) {
                Guest::create([
                    'invitation_id' => $validated['invitation_id'],
                    'name' => $data['name'],
                    'phone' => $data['phone'] ?? null,
                    'category' => 'lainnya',
                ]);
            }
        });

        return response()->json(['message' => count($validated['guests_data']) . ' tamu berhasil diimport.']);
    }

    private function checkCapacity(int $id, int $additional): void
    {
        $order = Invitation::accessibleTo(auth()->user())->lockForUpdate()->find($id);
        abort_unless($order, 403);
        if ($additional && $order->guests()->count() + $additional > $order->max_guests) {
            throw ValidationException::withMessages(['invitation_id' => 'Kapasitas tamu tidak mencukupi.']);
        }
    }

    private function authorizeGuest(Guest $guest)
    {
        $this->authorizeInvitation($guest->invitation_id);
    }

    private function authorizeInvitation(int $id): void
    {
        abort_unless(Invitation::accessibleTo(auth()->user())->whereKey($id)->exists(), 403);
    }
}
