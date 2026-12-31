<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\Setting;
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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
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
        $invitations = Invitation::accessibleTo($user)->with(['user', 'theme'])->latest()->paginate(10);

        return view('admin.invitations.index', compact('invitations'));
    }

    private function customers(Request $request): Collection
    {
        $admin = $request->user();
        $customers = User::where('role', 'customer');
        if (! $admin->isSuperAdmin()) {
            $pending = $request->session()->get("pending_customers.{$admin->id}", []);
            $customers->where(function ($query) use ($pending, $admin) {
                $query->whereHas('invitations', fn ($q) => $q->where('managed_by', $admin->id));
                foreach ($pending as $id => $email) {
                    $query->orWhere(fn ($q) => $q->whereKey($id)->where('email', $email));
                }
            });
        }

        return $customers->orderBy('name')->get(['id', 'name', 'email']);
    }

    private function managers()
    {
        return auth()->user()->isSuperAdmin()
            ? User::where('role', 'admin')->where('is_active', true)->orderBy('name')->get(['id', 'name', 'email'])
            : collect();
    }

    public function create(Request $request)
    {
        $themes = $this->availableThemes();
        $users = Schema::hasColumn('invitations', 'managed_by') ? $this->customers($request) : collect();
        return view('admin.invitations.create', compact('themes', 'users') + ['managers' => $this->managers()]);
    }

    private function orderData(Request $request, ?Invitation $invitation = null): array
    {
        $creating = ! $invitation;
        $mapped = $invitation?->service_type !== null;
        $super = $request->user()->isSuperAdmin();
        $customerOwned = $creating || $invitation->user?->isCustomer();
        if (! $creating && $request->hasAny(['service_type', 'managed_by']) && ! Schema::hasColumns('invitations', ['service_type', 'managed_by'])) {
            throw ValidationException::withMessages(['service_type' => 'Migrasi layanan belum diterapkan.']);
        }
        $rules = [
            'title' => 'required|string|max:255',
            'theme_id' => ['required', 'integer', Rule::in($this->availableThemes($invitation)->modelKeys())],
            'user_id' => $creating ? ['required', 'integer', Rule::in($this->customers($request)->modelKeys())] : 'missing',
            'managed_by' => $super && $customerOwned ? ['nullable', 'integer', Rule::exists('users', 'id')->where('role', 'admin')->where('is_active', true)] : 'missing',
            'service_type' => $customerOwned && ($creating || $mapped || $super)
                ? [$creating ? 'required' : ($mapped ? 'filled' : 'nullable'), Rule::in(['self_service', 'full_service'])] : 'missing',
            'is_active' => 'boolean',
            'is_paid' => 'boolean',
            'design_package' => $customerOwned ? ['sometimes', Rule::in(['free', 'premium'])] : 'missing',
            'color_variant' => $creating ? 'nullable|string' : 'missing',
            'expired_at' => 'nullable|date_format:Y-m-d\TH:i:s,Y-m-d\TH:i',
            'max_guests' => [$creating ? 'required' : 'sometimes', 'integer', 'min:'.max(1, $invitation?->guests()->count() ?? 0), 'max:2147483647'],
            'published_at' => 'missing',
        ];
        $validated = $request->validate($rules, [
            'theme_id.in' => 'Tema tidak tersedia. Pilih tema lain.',
            'user_id.in' => 'Pilih pelanggan yang Anda tangani.',
            'service_type.required' => 'Pilih layanan pesanan.',
            'max_guests.min' => 'Kapasitas minimal :min tamu.',
        ]);

        if ($customerOwned && ($creating || $mapped || ! empty($validated['service_type']))) {
            $package = $validated['design_package'] ?? $invitation?->designPackage() ?? 'free';
            $theme = Theme::findOrFail($validated['theme_id']);
            if ($theme->is_premium && $package !== 'premium') {
                throw ValidationException::withMessages(['design_package' => 'Tema ini memerlukan paket Premium. Periksa pesanan pelanggan.']);
            }
            if (! $theme->is_active && ! $invitation?->is_paid && ! empty($validated['is_paid'])) {
                throw ValidationException::withMessages(['theme_id' => 'Pilih tema aktif sebelum mengonfirmasi pembayaran.']);
            }
            $validated['design_package'] = $package;
            if (isset($validated['color_variant'])) {
                $colors = config('invitation-colors')[$theme->slug] ?? [];
                $variant = $validated['color_variant'];
                if (! isset($colors[$variant])) {
                    throw ValidationException::withMessages(['color_variant' => 'Pilih warna yang tersedia untuk tema ini.']);
                }
                if ($validated['service_type'] === 'self_service' && $package !== 'premium' && $variant !== array_key_first($colors)) {
                    throw ValidationException::withMessages(['color_variant' => 'Buat Sendiri Gratis hanya mendukung warna bawaan.']);
                }
            }
        }

        if ($creating) {
            $validated['managed_by'] = $super ? ($validated['managed_by'] ?? null) : $request->user()->id;
            $validated['is_paid'] = $request->boolean('is_paid');
            $validated['is_active'] = $request->boolean('is_active');
        }

        return $validated;
    }

    public function store(Request $request)
    {
        if (! Schema::hasColumns('invitations', ['managed_by', 'service_type'])) {
            return back()->withErrors(['service_type' => 'Migrasi layanan belum diterapkan. Hubungi super admin.']);
        }
        $invitation = DB::transaction(function () use ($request) {
            $data = $this->orderData($request);
            $package = \Illuminate\Support\Arr::pull($data, 'design_package');
            $variant = \Illuminate\Support\Arr::pull($data, 'color_variant');
            $order = Invitation::create($data);
            Setting::setValue($order->id, 'design_package', $package, 'order');
            if ($variant !== null) {
                Setting::setValue($order->id, 'color_variant', $variant, 'design');
            }

            return $order;
        });

        return redirect()->route('admin.invitations.show', $invitation)
            ->with('success', 'Draf undangan dibuat. Undangan belum diterbitkan.');
    }

    public function show(Invitation $invitation)
    {
        $this->authorizeOwner($invitation);

        // Load relasi yang dibutuhkan di halaman show
        $invitation->load(['couple', 'events', 'stories', 'galleries', 'gifts', 'musics']);

        // Ambil daftar tema untuk dropdown di tab Pengaturan Dasar
        $themes = $this->availableThemes($invitation);

        return view('admin.invitations.show', compact('invitation', 'themes') + ['managers' => $this->managers()]);
    }

    public function edit(Invitation $invitation)
    {
        $this->authorizeOwner($invitation);
        $themes = $this->availableThemes($invitation);
        return view('admin.invitations.edit', compact('invitation', 'themes') + ['managers' => $this->managers()]);
    }

    public function update(Request $request, Invitation $invitation)
    {
        DB::transaction(function () use ($request, $invitation) {
            $order = Invitation::lockForUpdate()->findOrFail($invitation->id);
            $this->authorizeOwner($order);
            $data = $this->orderData($request, $order);
            $package = \Illuminate\Support\Arr::pull($data, 'design_package');
            $order->fill($data);
            $resetColor = $order->service_type === 'self_service' && $package === 'free';
            $colorChanged = $resetColor && ! $order->isDirty(['theme_id', 'service_type'])
                && $order->colorVariant() !== array_key_first($order->colorOptions());
            if ($order->isDirty(['theme_id', 'service_type']) || $resetColor) {
                $order->settings()->where('key', 'color_variant')->delete();
            }
            if ($package && $order->service_type) {
                Setting::setValue($order->id, 'design_package', $package, 'order');
            }
            if ($order->service_type && ($colorChanged || $order->isDirty(['service_type', 'theme_id', 'title']))) {
                $order->returnToDraft();
            }
            $order->save();
        });

        return redirect()->route('admin.invitations.show', $invitation)
            ->with('success', 'Data undangan berhasil diperbarui.');
    }

    public function destroy(Invitation $invitation)
    {
        $this->authorizeOwner($invitation);
        abort_unless(auth()->user()->isSuperAdmin() || $invitation->user_id === auth()->id(), 403);
        $invitation->delete();
        return redirect()->route('admin.invitations.index')
            ->with('success', 'Undangan berhasil dihapus.');
    }

    private function authorizeOwner(Invitation $invitation)
    {
        abort_unless(Invitation::accessibleTo(auth()->user())->whereKey($invitation)->exists(), 403);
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

        $data = \Illuminate\Support\Arr::except($validated, ['groom_photo_upload', 'groom_photo_url', 'bride_photo_upload', 'bride_photo_url']);

        // Handle Groom Photo
        if ($request->hasFile('groom_photo_upload')) {
            $file = $request->file('groom_photo_upload');
            $data['groom_photo'] = $file->store('couples', 'public');
        } elseif ($request->filled('groom_photo_url')) {
            $data['groom_photo'] = $request->input('groom_photo_url');
        }

        // Handle Bride Photo
        if ($request->hasFile('bride_photo_upload')) {
            $file = $request->file('bride_photo_upload');
            $data['bride_photo'] = $file->store('couples', 'public');
        } elseif ($request->filled('bride_photo_url')) {
            $data['bride_photo'] = $request->input('bride_photo_url');
        }

        $invitation->couple()->updateOrCreate(
            ['invitation_id' => $invitation->id],
            $data
        );

        return back()->with('success', 'Data mempelai berhasil diperbarui.');
    }

    public function mapDetails(Request $request, Invitation $invitation)
    {
        abort_unless($invitation->canEditContent($request->user()), 403);
        $data = $request->validate(['url' => ['required', 'string', 'url:https', 'max:4096']]);

        return response()->json(\App\View\EventMap::details(trim($data['url'])))
            ->header('Cache-Control', 'no-store');
    }

    private function eventData(Request $request, ?Event $event = null): array
    {
        $validated = $request->validate([
            'type' => 'required|in:akad,resepsi,ngunduh_mantu,other',
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'time_start' => 'required',
            'time_end' => 'nullable',
            'location' => 'required|string',
            'location_detail' => 'nullable|string',
            'maps_url' => 'nullable|url|max:4096',
            'latitude' => 'nullable|required_with:longitude|numeric|between:-90,90',
            'longitude' => 'nullable|required_with:latitude|numeric|between:-180,180',
        ]);

        $linkChanged = $event && array_key_exists('maps_url', $validated) && $event->maps_url !== $validated['maps_url'];
        if (isset($validated['latitude'], $validated['longitude'])) {
            $validated['latitude'] = round((float) $validated['latitude'], 6);
            $validated['longitude'] = round((float) $validated['longitude'], 6);
            // Without Alpine, changing the link still submits the original hidden fields.
            if ($linkChanged && $event->latitude !== null && $event->longitude !== null
                && (float) $event->latitude === $validated['latitude'] && (float) $event->longitude === $validated['longitude']) {
                return ['latitude' => null, 'longitude' => null] + $validated;
            }
            $validated['maps_url'] = \App\View\EventMap::navigation($validated['latitude'], $validated['longitude']);
        } elseif ($linkChanged || $request->hasAny(['latitude', 'longitude'])) {
            $validated['latitude'] = $validated['longitude'] = null;
        }

        return $validated;
    }

    public function storeEvent(Request $request, Invitation $invitation)
    {
        $this->authorizeOwner($invitation);
        $validated = $this->eventData($request);

        $invitation->events()->create($validated);

        return back()->with('success', 'Acara baru berhasil ditambahkan.');
    }

    public function updateEvent(Request $request, Invitation $invitation, Event $event)
    {
        $this->authorizeOwner($invitation);

        $event->update($this->eventData($request, $event));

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

        $validator = validator($request->all(), [
            'type' => 'nullable|in:photo,video',
            'caption' => 'nullable|string',
            'file_upload' => 'required_without:file_url|nullable|file|mimes:jpeg,png,webp,gif,mp4,webm,mov',
            'file_url' => 'nullable|url:http,https',
        ]);
        if ($request->expectsJson() && $validator->fails()) {
            return response()->json(['message' => $validator->errors()->first(), 'errors' => $validator->errors()], 422);
        }
        $validated = $validator->validate();

        if ($request->hasFile('file_upload')) {
            $file = $request->file('file_upload');
            $filePath = $file->store('galleries', 'public');
            if (!$filePath) {
                $message = 'Penyimpanan gagal. Coba lagi.';
                if ($request->expectsJson()) {
                    return response()->json(compact('message'), 503);
                }
                throw ValidationException::withMessages(['file_upload' => $message]);
            }
        } else {
            $filePath = $validated['file_url'];
        }

        $gallery = $invitation->galleries()->create([
            'order' => (int) $invitation->galleries()->max('order') + 1,
            'type' => $validated['type'] ?? 'photo', // Default 'photo'
            'file_path' => $filePath,
            'caption' => $validated['caption'] ?? null,
        ]);

        if ($request->expectsJson()) {
            return response()->json(['id' => $gallery->id, 'url' => $gallery->file_url, 'caption' => $gallery->caption], 201);
        }

        return back()->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    private function galleryIds(Request $request, Invitation $invitation, bool $all): array
    {
        $this->authorizeOwner($invitation);
        $ids = $request->validate(['ids' => 'required|array|list', 'ids.*' => 'required|integer|distinct'])['ids'];
        $current = $invitation->galleries()->pluck('id')->all();
        if (array_diff($ids, $current) || ($all && count($ids) !== count($current))) {
            throw ValidationException::withMessages(['ids' => 'Daftar foto tidak sesuai. Muat ulang galeri.']);
        }
        return $ids;
    }

    public function orderGalleries(Request $request, Invitation $invitation)
    {
        foreach ($this->galleryIds($request, $invitation, true) as $index => $id) {
            $invitation->galleries()->whereKey($id)->update(['order' => $index + 1]);
        }
        return back()->with('success', 'Urutan galeri disimpan.');
    }

    public function deleteGalleries(Request $request, Invitation $invitation)
    {
        $ids = $this->galleryIds($request, $invitation, false);
        $invitation->galleries()->whereKey($ids)->delete();
        return back()->with('success', 'Foto terpilih dihapus.');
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
        $invitation->gifts()->create($this->giftData($request));
        return back()->with('success', 'Rekening berhasil ditambahkan.');
    }

    public function updateGift(Request $request, Invitation $invitation, Gift $gift)
    {
        $this->authorizeOwner($invitation);
        $gift->update($this->giftData($request));
        return back()->with('success', 'Rekening berhasil diperbarui.');
    }

    private function giftData(Request $request): array
    {
        return $request->validate([
            'bank_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:255',
            'account_holder' => 'required|string|max:255',
        ]);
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
        $invitation->stories()->create($this->storyData($request));
        return back()->with('success', 'Cerita cinta berhasil ditambahkan.');
    }

    public function updateStory(Request $request, Invitation $invitation, Story $story)
    {
        $this->authorizeOwner($invitation);
        $story->update($this->storyData($request));
        return back()->with('success', 'Cerita berhasil diperbarui.');
    }

    private function storyData(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'nullable|date',
            'location' => 'nullable|string|max:255',
            'photo' => 'nullable|url:http,https|max:255',
            'type' => 'required|in:meeting,dating,proposal,engagement,prewedding,other',
        ]);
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
                throw ValidationException::withMessages(['file_upload' => 'File musik gagal diupload. Mungkin ukurannya terlalu besar (Maks 20MB).']);
            }

            $allowedExtensions = ['mp3', 'mpga', 'wav', 'ogg', 'mpeg'];
            $extension = strtolower($file->getClientOriginalExtension());

            if (!in_array($extension, $allowedExtensions, true)) {
                throw ValidationException::withMessages(['file_upload' => 'Format file musik tidak didukung. Gunakan file MP3, MPGA, WAV, OGG, atau MPEG.']);
            }

            $fileName = \Illuminate\Support\Str::uuid().'.'.$extension;
            $filePath = $file->storeAs('musics', $fileName, 'public');
            $title = $title ?: pathinfo($fileName, PATHINFO_FILENAME);
        } elseif ($request->filled('file_url')) {
            $filePath = $request->input('file_url');
            $title = $title ?: 'External Music';
        } else {
            throw ValidationException::withMessages(['file_upload' => 'Harap upload file atau masukkan URL musik.']);
        }

        $music = Music::firstOrCreate(
            ['file_path' => $filePath],
            ['title' => $title, 'is_active' => true]
        );

        if ($invitation->musics()->whereKey($music)->exists()) {
            throw ValidationException::withMessages(['file_url' => 'Lagu sudah tersedia. Pilih Jadikan aktif.']);
        }
        $order = (int) $invitation->musics()->max('invitation_music.order') + 1;
        $invitation->musics()->attach($music->id, ['order' => $order, 'is_autoplay' => true]);

        return back()->with('success', 'Musik berhasil ditambahkan ke undangan.')->with('musicTab', true);
    }

    public function activateMusic(Invitation $invitation, Music $music)
    {
        $this->authorizeOwner($invitation);
        $tracks = $invitation->musics()->get();
        abort_unless($tracks->contains($music), 404);
        $order = 1;
        foreach ($tracks as $track) {
            $invitation->musics()->updateExistingPivot($track->id, ['order' => $music->is($track) ? 1 : ++$order]);
        }
        return back()->with('success', 'Lagu aktif diperbarui.');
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
