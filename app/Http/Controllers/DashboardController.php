<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invitation;
use App\Models\Guest;
use App\Models\RSVP;
use App\Models\Wish;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Get statistics based on user role
        if ($user->isSuperAdmin()) {
            $stats = $this->getSuperAdminStats();
        } else {
            $stats = $this->getUserStats($user);
        }

        return view('dashboard', compact('stats'));
    }

    private function getSuperAdminStats()
    {
        return [
            'total_invitations' => Invitation::count(),
            'total_guests' => Guest::count(),
            'total_rsvp' => RSVP::count(),
            'total_wishes' => Wish::count(),
            'total_users' => \App\Models\User::count(),
            'recent_invitations' => Invitation::with(['user', 'theme'])
                ->latest()
                ->take(5)
                ->get(),
            'guests_by_status' => Guest::selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status'),
        ];
    }

        private function getUserStats($user)
    {
        // Perbaikan: Gunakan ->invitations()->pluck('id') agar lebih hemat memori (Query Optimize)
        $invitationIds = $user->invitations()->pluck('id');

        return [
            'total_invitations' => $user->invitations()->count(),
            'total_guests' => Guest::whereIn('invitation_id', $invitationIds)->count(),
            'total_rsvp' => Rsvp::whereIn('invitation_id', $invitationIds)->count(), // Pastikan nama model Rsvp
            'total_wishes' => Wish::whereIn('invitation_id', $invitationIds)->count(),
            'recent_invitations' => $user->invitations()
                ->with(['theme'])
                ->latest()
                ->take(5)
                ->get(),
            'guests_by_status' => Guest::whereIn('invitation_id', $invitationIds)
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status'),
        ];
    }
}
