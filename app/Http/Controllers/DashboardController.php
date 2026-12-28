<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Invitation;
use App\Models\RSVP;
use App\Models\Wish;
use App\View\InvitationTemplateResolver;

class DashboardController extends Controller
{
    public function index(InvitationTemplateResolver $templates)
    {
        $user = auth()->user();

        // Get statistics based on user role
        if ($user->isSuperAdmin()) {
            $stats = $this->getSuperAdminStats();
        } else {
            $stats = $this->getUserStats($user);
        }

        if ($user->isAdmin() || $user->isCustomer()) {
            $search = request()->validate(['q' => 'nullable|string|max:100'])['q'] ?? '';
            $stats['workspace_invitations'] = Invitation::accessibleTo($user)
                ->when($search !== '', fn ($orders) => $orders->where(fn ($query) => $query
                    ->where('title', 'like', '%'.$search.'%')
                    ->orWhereHas('couple', fn ($couple) => $couple->where('groom_name', 'like', '%'.$search.'%')
                        ->orWhere('bride_name', 'like', '%'.$search.'%'))))
                ->with(['theme', 'couple'])->withCount('guests')
                ->latest()->orderByDesc('id')->paginate(12, ['*'], 'workspace_page')->appends(array_filter(['q' => $search], 'strlen'));
            $summaries = $stats['workspace_invitations']->getCollection()->mapWithKeys(
                fn ($order) => [$order->id => InvitationWorkspaceController::summary($order, $templates)]
            );
        }

        return view('dashboard', ['stats' => $stats, 'summaries' => $summaries ?? []]);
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
                ->latest()->orderByDesc('id')
                ->take(5)
                ->get(),
            'guests_by_status' => Guest::selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status'),
        ];
    }

    private function getUserStats($user)
    {
        $invitations = Invitation::accessibleTo($user);
        $invitationIds = (clone $invitations)->select('id');

        return [
            'total_invitations' => $invitations->count(),
            'total_guests' => Guest::whereIn('invitation_id', $invitationIds)->count(),
            'total_rsvp' => RSVP::whereIn('invitation_id', $invitationIds)->count(),
            'total_wishes' => Wish::whereIn('invitation_id', $invitationIds)->count(),
            'recent_invitations' => $user->isCustomer() ? collect() : $invitations
                ->with(['theme'])
                ->latest()->orderByDesc('id')
                ->take(5)
                ->get(),
            'guests_by_status' => Guest::whereIn('invitation_id', $invitationIds)
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status'),
        ];
    }
}
