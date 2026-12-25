<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GuestController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Guest::with('invitation');

        if (!$user->isSuperAdmin()) {
            $invitationIds = $user->invitations()->pluck('id');
            $query->whereIn('invitation_id', $invitationIds);
        }

        if ($request->filled('invitation_id')) {
            $query->where('invitation_id', $request->invitation_id);
        }

        $guests = $query->latest()->paginate(15);
        $invitations = $user->isSuperAdmin() ? Invitation::all() : $user->invitations;

        return view('admin.guests.index', compact('guests', 'invitations'));
    }

    public function create()
    {
        $user = auth()->user();
        $invitations = $user->isSuperAdmin() ? Invitation::all() : $user->invitations;
        return view('admin.guests.create', compact('invitations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'invitation_id' => 'required|exists:invitations,id',
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'category' => 'required|in:keluarga,teman,rekan_kerja,vip,lainnya',
        ]);

        Guest::create($validated);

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
        $invitations = $user->isSuperAdmin() ? Invitation::all() : $user->invitations;
        return view('admin.guests.edit', compact('guest', 'invitations'));
    }

    public function update(Request $request, Guest $guest)
    {
        $this->authorizeGuest($guest);
        $validated = $request->validate([
            'invitation_id' => 'required|exists:invitations,id',
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'category' => 'required|in:keluarga,teman,rekan_kerja,vip,lainnya',
        ]);

        $guest->update($validated);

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
            'invitation_id' => 'required|exists:invitations,id',
            'guests_data' => 'required|array',
            'guests_data.*.name' => 'required|string',
            'guests_data.*.phone' => 'nullable|string',
        ]);

        foreach ($validated['guests_data'] as $data) {
            Guest::create([
                'invitation_id' => $validated['invitation_id'],
                'name' => $data['name'],
                'phone' => $data['phone'] ?? null,
                'category' => 'lainnya',
            ]);
        }

        return response()->json(['message' => count($validated['guests_data']) . ' tamu berhasil diimport.']);
    }

    private function authorizeGuest(Guest $guest)
    {
        $user = auth()->user();
        if (!$user->isSuperAdmin() && $guest->invitation->user_id !== $user->id) {
            abort(403, 'ANDA TIDAK PUNYA AKSES KE DATA INI.');
        }
    }
}
