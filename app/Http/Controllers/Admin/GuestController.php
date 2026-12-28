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
    private function filters(Request $request): array
    {
        return array_filter(validator($request->query(), [
            'search' => 'nullable|string|max:100',
            'category' => 'nullable|in:keluarga,teman,rekan_kerja,vip,lainnya',
            'status' => 'nullable|in:unopened,opened,rsvped,checked_in',
            'attendance' => 'nullable|in:hadir,tidak_hadir,maybe,pending',
            'page' => 'nullable|integer|min:1',
        ])->validate(), fn ($value) => filled($value));
    }

    public function index(Request $request)
    {
        $filters = $this->filters($request);
        $user = auth()->user();
        $workspace = $this->workspaceInvitation($request);
        $workspace?->loadCount('guests');
        $query = Guest::with(['invitation', 'rsvp'])->whereIn('invitation_id', Invitation::accessibleTo($user)->select('id'));

        if ($workspace) {
            $query->where('invitation_id', $workspace->id);
        } elseif ($request->filled('invitation_id')) {
            $query->where('invitation_id', $request->invitation_id);
        }
        if (filled($filters['search'] ?? null)) {
            $search = trim($filters['search']);
            $query->where(fn ($q) => $q->where('name', 'like', '%'.$search.'%')
                ->orWhere('phone', 'like', '%'.$search.'%'));
        }
        if (filled($filters['category'] ?? null)) {
            $query->where('category', $filters['category']);
        }
        if (filled($filters['status'] ?? null)) {
            $query->where('status', $filters['status']);
        }

        if ($workspace && isset($filters['attendance'])) {
            if ($filters['attendance'] === 'pending') {
                $query->whereDoesntHave('rsvp', fn ($q) => $q->where('invitation_id', $workspace->id));
            } else {
                $query->whereHas('rsvp', fn ($q) => $q->where('invitation_id', $workspace->id)
                    ->where('attendance', $filters['attendance']));
            }
        }
        if ($workspace) {
            $query->with(['rsvp' => fn ($q) => $q->where('invitation_id', $workspace->id)]);
        }
        $guests = $query->latest()->orderByDesc('id')->paginate(15);
        if ($workspace) {
            $guests->appends($filters)->withPath(route('workspace.guests.index', $workspace));
            return view('workspace.guests.index', compact('guests', 'filters') + [
                'invitation' => $workspace,
                'editing' => $request->route('guest'),
            ]);
        }
        $guests->withQueryString();
        $invitations = Invitation::accessibleTo($user)->get();
        return view('admin.guests.index', compact('guests', 'invitations'));
    }

    public function workspaceIndex(Request $request, Invitation $invitation)
    {
        return $this->index($request);
    }

    public function create()
    {
        $invitations = Invitation::accessibleTo(auth()->user())->get();
        return view('admin.guests.create', compact('invitations'));
    }

    public function workspaceCreate(Request $request, Invitation $invitation)
    {
        return $this->index($request);
    }

    public function store(Request $request)
    {
        $workspace = $this->workspaceInvitation($request);
        $validated = $this->guestData($request, $workspace);
        $filters = $workspace ? $this->filters($request) : [];

        DB::transaction(function () use ($validated) {
            $this->checkCapacity($validated['invitation_id'], 1);
            Guest::create($validated);
        });

        if ($workspace && $request->post('again') && $workspace->guests()->count() < $workspace->max_guests) {
            return redirect()->route('workspace.guests.create', ['invitation' => $workspace] + $filters)
                ->withInput(['category' => $validated['category']])->with('success', 'Tamu berhasil ditambahkan.');
        }
        return $this->indexRedirect($workspace, $filters)
            ->with('success', 'Tamu berhasil ditambahkan.');
    }

    public function workspaceStore(Request $request, Invitation $invitation)
    {
        return $this->store($request);
    }

    public function show(Guest $guest)
    {
        $this->authorizeGuest($guest);
        return view('admin.guests.show', compact('guest'));
    }

    public function workspaceShow(Request $request, Invitation $invitation, Guest $guest)
    {
        abort_unless($guest->invitation_id === $invitation->id, 404);
        $this->authorizeGuest($guest);

        $guest->load(['rsvp' => fn ($q) => $q->where('invitation_id', $invitation->id)]);
        return view('workspace.guests.show', compact('guest', 'invitation') + ['filters' => $this->filters($request)]);
    }

    public function edit(Guest $guest)
    {
        $this->authorizeGuest($guest);
        $invitations = Invitation::accessibleTo(auth()->user())->get();

        return view('admin.guests.edit', compact('guest', 'invitations'));
    }

    public function workspaceEdit(Request $request, Invitation $invitation, Guest $guest)
    {
        abort_unless($guest->invitation_id === $invitation->id, 404);
        $this->authorizeGuest($guest);

        return $this->index($request);
    }

    public function update(Request $request, Guest $guest)
    {
        return $this->persistUpdate($request, $guest, null);
    }

    public function workspaceUpdate(Request $request, Invitation $invitation, Guest $guest)
    {
        abort_unless($guest->invitation_id === $invitation->id, 404);

        return $this->persistUpdate($request, $guest, $invitation);
    }

    private function guestData(Request $request, ?Invitation $workspace, ?Guest $guest = null): array
    {
        $data = $request->isJson() ? $request->json()->all() : $request->post();
        if ($workspace) {
            $data += ['category' => $guest?->category ?? 'teman'];
            if ($request->query->has('invitation_id')) {
                throw ValidationException::withMessages(['invitation_id' => 'Gunakan undangan dari ruang kerja.']);
            }
        }
        $validated = validator($data, [
            'invitation_id' => $workspace ? 'missing' : 'required|integer|exists:invitations,id',
            'name' => 'required|string|max:255',
            'phone' => $workspace ? ['nullable', 'string', 'max:20', 'regex:/^\+?[0-9 ()-]+$/', 'regex:/^(?:\D*\d){8,15}\D*$/'] : 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'category' => 'required|in:keluarga,teman,rekan_kerja,vip,lainnya',
        ], ['phone.regex' => 'Gunakan nomor WhatsApp dengan 8 sampai 15 digit.', 'name.required' => 'Isi nama tamu.'])->validate();
        $validated['invitation_id'] = $workspace?->id ?? $validated['invitation_id'];
        return $validated;
    }

    private function persistUpdate(Request $request, Guest $guest, ?Invitation $workspace): mixed
    {
        $this->authorizeGuest($guest);
        $validated = $this->guestData($request, $workspace, $guest);
        $filters = $workspace ? $this->filters($request) : [];

        DB::transaction(function () use ($guest, $validated, $workspace) {
            $current = Guest::lockForUpdate()->findOrFail($guest->id);
            $this->authorizeGuest($current);
            abort_unless(! $workspace || $current->invitation_id === $workspace->id, 404);
            $this->checkCapacity($validated['invitation_id'], (int) ($current->invitation_id != $validated['invitation_id']));
            $current->update($validated);
        });

        return $this->indexRedirect($workspace, $filters)
            ->with('success', 'Data tamu berhasil diperbarui.');
    }

    public function destroy(Guest $guest)
    {
        $this->authorizeGuest($guest);
        $guest->delete();

        return redirect()->route('admin.guests.index')
            ->with('success', 'Tamu berhasil dihapus.');
    }

    public function workspaceDestroy(Request $request, Invitation $invitation, Guest $guest)
    {
        $filters = $this->filters($request);
        DB::transaction(function () use ($guest, $invitation) {
            $current = $invitation->guests()->lockForUpdate()->findOrFail($guest->id);
            $this->authorizeGuest($current);
            $current->delete();
        });

        return $this->indexRedirect($invitation, $filters)->with('success', 'Tamu berhasil dihapus.');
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

    private function workspaceInvitation(Request $request): ?Invitation
    {
        $invitation = $request->route('invitation');

        return $invitation instanceof Invitation ? $invitation : null;
    }

    private function indexRedirect(?Invitation $workspace, array $filters)
    {
        $route = $workspace ? 'workspace.guests.index' : 'admin.guests.index';
        $parameters = $workspace ? ['invitation' => $workspace] : [];

        return redirect()->route($route, $parameters + $filters);
    }
}
