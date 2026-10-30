<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(): \Illuminate\View\View
    {
        $user = Auth::user();
        $wallet = $user->wallet;

        // Summary stats
        $totalInvitations = $user->invitations()->count();
        $activeInvitations = $user->invitations()
            ->where('status', 'published')
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->count();

        $totalRsvps = Invitation::whereHas('rsvps', fn ($q) => $q->where('attendance_status', 'attending'))
            ->whereUserId($user->id)
            ->withCount(['rsvps as attending_count' => fn ($q) => $q->where('attendance_status', 'attending')])
            ->get()
            ->sum('attending_count');

        $totalWishes = Invitation::whereUserId($user->id)
            ->withCount('wishes')
            ->get()
            ->sum('wishes_count');

        // Recent invitations
        $recentInvitations = $user->invitations()
            ->with('template')
            ->latest()
            ->take(5)
            ->get();

        // Pending topups
        $pendingTopups = $user->topupRequests()
            ->where('status', 'pending')
            ->latest()
            ->take(3)
            ->get();

        return view('customer.dashboard', compact(
            'user',
            'wallet',
            'totalInvitations',
            'activeInvitations',
            'totalRsvps',
            'totalWishes',
            'recentInvitations',
            'pendingTopups',
        ));
    }
}
