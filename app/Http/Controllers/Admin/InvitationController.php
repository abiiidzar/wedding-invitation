<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\Gift;
use App\Models\Story;
use App\Models\Music;
use App\View\InvitationTemplateResolver;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class InvitationController extends Controller
{
    public function __construct(private InvitationTemplateResolver $templates) {}

    private function availableThemes(?Invitation $invitation = null): Collection
    {
        $currentId = $invitation?->theme_id;

        return Theme::active()->when($currentId, fn ($query) => $query->orWhere('id', $currentId))
            ->get()->filter(fn (Theme $theme) => $this->templates->resolve(
                $theme->slug, allowLegacy: $invitation !== null && $theme->getKey() == $currentId
            ) !== null);
    }

    public function index()
    {
        $user = auth()->user();
        $invitations = $user->isSuperAdmin()
            ? Invitation::with(['user', 'theme'])->latest()->paginate(10)
            : $user->invitations()->with(['theme'])->latest()->paginate(10);

        return view('admin.invitations.index', compact('invitations'));
    }

    public function create()
    {
        $themes = $this->availableThemes();
        $users = User::where('is_active', true)->get();
        return view('admin.invitations.create', compact('themes', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'theme_id' => ['required', 'integer', Rule::in($this->availableThemes()->modelKeys())],
            'user_id' => 'nullable|exists:users,id',
            'is_active' => 'boolean',
            'max_guests' => 'integer|min:1',
        ], ['theme_id.in' => 'Tema tidak tersedia. Pilih tema lain.']);

        if (!auth()->user()->isSuperAdmin()) {
            $validated['user_id'] = auth()->id();
        }

        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_paid'] = true;

        $invitation = Invitation::create($validated);

        return redirect()->route('admin.invitations.show', $invitation)
            ->with('success', 'Undangan berhasil dibuat. Silakan lengkapi data pasangan dan acara.');
    }

    public function show(Invitation $invitation)
    {
        $this->authorizeOwner($invitation);

        // Load relasi yang dibutuhkan di halaman show
        $invitation->load(['couple', 'events', 'stories', 'galleries', 'gifts', 'guests', 'musics']);

        // Ambil daftar tema untuk dropdown di tab Pengaturan Dasar
        $themes = $this->availableThemes($invitation);

        return view('admin.invitations.show', compact('invitation', 'themes'));
    }

    public function edit(Invitation $invitation)
    {
        $this->authorizeOwner($invitation);
        $themes = $this->availableThemes($invitation);
        return view('admin.invitations.edit', compact('invitation', 'themes'));
    }

    public function update(Request $request, Invitation $invitation)
    {
        $this->authorizeOwner($invitation);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'theme_id' => ['required', 'integer', Rule::in($this->availableThemes($invitation)->modelKeys())],
            'is_active' => 'boolean',
            'max_guests' => 'integer|min:1',
        ], ['theme_id.in' => 'Tema tidak tersedia. Pilih tema lain.']);

        $validated['is_active'] = $request->boolean('is_active');
        $invitation->update($validated);

        return redirect()->route('admin.invitations.show', $invitation)
            ->with('success', 'Data undangan berhasil diperbarui.');
    }

    public function destroy(Invitation $invitation)
    {
        $this->authorizeOwner($invitation);
        $invitation->delete();
        return redirect()->route('admin.invitations.index')
            ->with('success', 'Undangan berhasil dihapus.');
    }

    private function authorizeOwner(Invitation $invitation)
    {
        if (!auth()->user()->isSuperAdmin() && $invitation->user_id !== auth()->id()) {
            abort(403, 'ANDA TIDAK PUNYA AKSES KE UNDANGAN INI.');
        }
    }


    public function updateCouple(Request $request, Invitation $invitation)
    {
        $this->authorizeOwner($invitation);

        $validated = $request->validate([
            'groom_name' => 'required|string|max:255',
            'groom_nickname' => 'nullable|string|max:255',
            'groom_parents' => 'nullable|string',
            'groom_description' => 'nullable|string',
            'groom_photo_upload' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'groom_photo_url' => 'nullable|url',
            'bride_name' => 'required|string|max:255',
            'bride_nickname' => 'nullable|string|max:255',
            'bride_parents' => 'nullable|string',
            'bride_description' => 'nullable|string',
            'bride_photo_upload' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'bride_photo_url' => 'nullable|url',
            'wedding_date' => 'nullable|date',
            'quote' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $data = $request->except(['groom_photo_upload', 'groom_photo_url', 'bride_photo_upload', 'bride_photo_url']);

        // Handle Groom Photo
        if ($request->hasFile('groom_photo_upload')) {
            $file = $request->file('groom_photo_upload');
            $data['groom_photo'] = $file->storeAs('couples', time() . '_groom_' . $file->getClientOriginalName(), 'public');
        } elseif ($request->filled('groom_photo_url')) {
            $data['groom_photo'] = $request->input('groom_photo_url');
        }

        // Handle Bride Photo
        if ($request->hasFile('bride_photo_upload')) {
            $file = $request->file('bride_photo_upload');
            $data['bride_photo'] = $file->storeAs('couples', time() . '_bride_' . $file->getClientOriginalName(), 'public');
        } elseif ($request->filled('bride_photo_url')) {
            $data['bride_photo'] = $request->input('bride_photo_url');
        }

        $invitation->couple()->updateOrCreate(
            ['invitation_id' => $invitation->id],
            $data
        );

        return back()->with('success', 'Data mempelai berhasil diperbarui.');
    }

    public function storeEvent(Request $request, Invitation $invitation)
    {
        $this->authorizeOwner($invitation);

        $validated = $request->validate([
            'type' => 'required|in:akad,resepsi,ngunduh_mantu,other',
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'time_start' => 'required',
            'time_end' => 'nullable',
            'location' => 'required|string',
            'location_detail' => 'nullable|string',
            'maps_url' => 'nullable|url',
        ]);

        $invitation->events()->create($validated);

        return back()->with('success', 'Acara baru berhasil ditambahkan.');
    }

    public function updateEvent(Request $request, Invitation $invitation, Event $event)
    {
        $this->authorizeOwner($invitation);

        $validated = $request->validate([
            'type' => 'required|in:akad,resepsi,ngunduh_mantu,other',
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'time_start' => 'required',
            'time_end' => 'nullable',
            'location' => 'required|string',
            'location_detail' => 'nullable|string',
            'maps_url' => 'nullable|url',
        ]);

        $event->update($validated);

        return back()->with('success', 'Data acara berhasil diperbarui.');
    }

    public function destroyEvent(Invitation $invitation, Event $event)
    {
        $this->authorizeOwner($invitation);
        $event->delete();

        return back()->with('success', 'Acara berhasil dihapus.');
    }


    // --- GALLERY ---
    public function storeGallery(Request $request, Invitation $invitation)
    {
        $this->authorizeOwner($invitation);

        $validated = $request->validate([
            'type' => 'nullable|in:photo,video', // Ubah jadi nullable
            'caption' => 'nullable|string',
        ]);

        $filePath = null;

        if ($request->hasFile('file_upload')) {
            $file = $request->file('file_upload');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('galleries', $fileName, 'public');
        } elseif ($request->filled('file_url')) {
            $filePath = $request->input('file_url');
        } else {
            return back()->withErrors(['file_upload' => 'Harap upload file atau masukkan URL gambar.'])->withInput();
        }

        $invitation->galleries()->create([
            'type' => $validated['type'] ?? 'photo', // Default 'photo'
            'file_path' => $filePath,
            'caption' => $validated['caption'],
        ]);

        return back()->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function destroyGallery(Invitation $invitation, Gallery $gallery)
    {
        $this->authorizeOwner($invitation);
        $gallery->delete();
        return back()->with('success', 'Foto galeri berhasil dihapus.');
    }

    // --- GIFT ---
    public function storeGift(Request $request, Invitation $invitation)
    {
        $this->authorizeOwner($invitation);
        $validated = $request->validate([
            'bank_name' => 'required|string',
            'account_number' => 'required|string',
            'account_holder' => 'required|string',
        ]);
        $invitation->gifts()->create($validated);
        return back()->with('success', 'Rekening berhasil ditambahkan.');
    }

    public function destroyGift(Invitation $invitation, Gift $gift)
    {
        $this->authorizeOwner($invitation);
        $gift->delete();
        return back()->with('success', 'Rekening berhasil dihapus.');
    }

    // --- STORY ---
    public function storeStory(Request $request, Invitation $invitation)
    {
        $this->authorizeOwner($invitation);
        $validated = $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'date' => 'nullable|date',
            'location' => 'nullable|string',
            'photo' => 'nullable|url',
            'type' => 'required|in:meeting,dating,proposal,engagement,prewedding,other',
        ]);
        $invitation->stories()->create($validated);
        return back()->with('success', 'Cerita cinta berhasil ditambahkan.');
    }

    public function destroyStory(Invitation $invitation, Story $story)
    {
        $this->authorizeOwner($invitation);
        $story->delete();
        return back()->with('success', 'Cerita cinta berhasil dihapus.');
    }


        public function storeMusic(Request $request, Invitation $invitation)
    {
        $this->authorizeOwner($invitation);

        $request->validate([
            'title' => 'nullable|string|max:255',
            'file_upload' => 'nullable|file|max:20480',
            'file_url' => 'nullable|url',
        ]);

        $filePath = null;
        $title = $request->input('title');

        if ($request->hasFile('file_upload')) {
            $file = $request->file('file_upload');

            if (!$file->isValid()) {
                return back()->withErrors(['file_upload' => 'File musik gagal diupload. Mungkin ukurannya terlalu besar (Maks 20MB).'])->withInput();
            }

            $allowedExtensions = ['mp3', 'mpga', 'wav', 'ogg', 'mpeg'];
            $extension = strtolower($file->getClientOriginalExtension());

            if (!in_array($extension, $allowedExtensions, true)) {
                return back()->withErrors(['file_upload' => 'Format file musik tidak didukung. Gunakan file MP3, MPGA, WAV, OGG, atau MPEG.'])->withInput();
            }

            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('musics', $fileName, 'public');
            $title = $title ?: pathinfo($fileName, PATHINFO_FILENAME);
        } elseif ($request->filled('file_url')) {
            $filePath = $request->input('file_url');
            $title = $title ?: 'External Music';
        } else {
            return back()->withErrors(['file_upload' => 'Harap upload file atau masukkan URL musik.'])->withInput();
        }

        $music = Music::firstOrCreate(
            ['file_path' => $filePath],
            ['title' => $title, 'is_active' => true]
        );

        $order = (int) $invitation->musics()->max('invitation_music.order') + 1;
        $invitation->musics()->attach($music->id, ['order' => $order, 'is_autoplay' => true]);

        return back()->with('success', 'Musik berhasil ditambahkan ke undangan.')->with('musicTab', true);
    }

    public function previewMusic(Invitation $invitation, Music $music)
    {
        $this->authorizeOwner($invitation);
        abort_unless($invitation->musics()->whereKey($music->id)->exists(), 404);

        $disk = Storage::disk('public');
        abort_if(str_starts_with($music->file_path, 'http') || !$disk->exists($music->file_path), 404);

        // BinaryFileResponse handles browser byte-range requests when seeking.
        return response()->file($disk->path($music->file_path))->setPrivate();
    }

    public function updateMusic(Request $request, Invitation $invitation, Music $music)
    {
        $this->authorizeOwner($invitation);
        abort_unless($invitation->musics()->whereKey($music->id)->exists(), 404);

        $settings = $request->validate([
            'volume' => 'required|integer|between:0,100',
            'start_seconds' => 'required|integer|between:0,2147483647',
        ], [
            'volume.*' => 'Pilih volume antara 0 dan 100%.',
            'start_seconds.*' => 'Masukkan detik mulai berupa bilangan bulat minimal 0.',
        ]);

        $invitation->musics()->updateExistingPivot($music->id, $settings);

        return back()->with('success', 'Pengaturan musik berhasil disimpan.')->with('musicTab', true);
    }

    public function destroyMusic(Invitation $invitation, Music $music)
    {
        $this->authorizeOwner($invitation);
        $invitation->musics()->detach($music->id);
        return back()->with('success', 'Musik berhasil dihapus dari undangan ini.');
    }
}
