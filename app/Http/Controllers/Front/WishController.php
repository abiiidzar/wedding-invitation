<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreWishRequest;
use App\Models\Guest;
use App\Models\Wish;
use Illuminate\Http\Request;

class WishController extends Controller
{
    /**
     * Ambil daftar ucapan (untuk di-load via AJAX).
     */
    public function index($slug, $token)
    {
        $guest = Guest::forInvitationLink($slug, $token)->firstOrFail();

        $wishes = Wish::where('invitation_id', $guest->invitation_id)
            ->where('is_hidden', false)
            ->where('is_approved', true)
            ->latest()
            ->get();

        return response()->json($wishes);
    }

    /**
     * Simpan ucapan/doa baru.
     */
    public function store(StoreWishRequest $request, $slug, $token)
    {
        $guest = Guest::forInvitationLink($slug, $token)->firstOrFail();

        $validated = $request->validated();

        $wish = Wish::create([
            'guest_id' => $guest->id,
            'invitation_id' => $guest->invitation_id,
            'guest_name' => $guest->name,
            'message' => $validated['message'],
            'emoji' => $validated['emoji'] ?? null,
            'is_approved' => true, // Auto approve, ubah ke false jika butuh moderasi admin
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'message' => 'Ucapan berhasil dikirim!',
            'wish' => $wish
        ], 200);
    }

    /**
     * Tambah jumlah like pada ucapan.
     */
    public function like(Request $request, Wish $wish)
    {
        $token = $request->input('token');
        abort_unless(is_string($token) && filled($token) && $wish->is_approved && ! $wish->is_hidden
            && Guest::where('invitation_id', $wish->invitation_id)->where('token', $token)
                ->whereHas('invitation', fn ($q) => $q->visibleToGuests())->exists(), 404);

        $wish->increment('likes');

        return response()->json([
            'message' => 'Like berhasil ditambahkan!',
            'likes' => $wish->likes
        ], 200);
    }
}
