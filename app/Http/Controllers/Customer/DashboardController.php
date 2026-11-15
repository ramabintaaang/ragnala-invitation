<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\Rsvp;
use App\Models\Template;
use App\Models\Wish;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(): \Illuminate\View\View
    {
        $user = Auth::user();
        $wallet = $user->wallet;

        // Invitations count
        $totalInvitations = $user->invitations()->count();
        $activeInvitations = $user->invitations()
            ->where('status', 'published')
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->count();
        $draftInvitations = $user->invitations()->where('status', 'draft')->count();

        // Guest and RSVP counts across all invitations owned by this user
        $totalGuests = Guest::whereHas('invitation', fn ($q) => $q->where('user_id', $user->id))->count();

        $attendingRsvps = Rsvp::whereHas('invitation', fn ($q) => $q->where('user_id', $user->id))
            ->where('attendance_status', 'attending')
            ->count();

        $declinedRsvps = Rsvp::whereHas('invitation', fn ($q) => $q->where('user_id', $user->id))
            ->where('attendance_status', 'declined')
            ->count();

        $totalRsvps = $attendingRsvps + $declinedRsvps;
        $pendingGuests = max(0, $totalGuests - $totalRsvps);

        // Wishes count
        $totalWishes = Wish::whereHas('invitation', fn ($q) => $q->where('user_id', $user->id))->count();

        // All invitations owned by user with relational counts (supports multiple invitations)
        $myInvitations = $user->invitations()
            ->with(['template', 'brideGrooms'])
            ->withCount(['guests', 'rsvps', 'wishes'])
            ->latest()
            ->get();

        // Pending topups
        $pendingTopups = $user->topupRequests()
            ->where('status', 'pending')
            ->latest()
            ->take(3)
            ->get();

        // Upcoming wedding events for agenda panel (real data)
        $upcomingEvents = Event::whereHas('invitation', fn ($q) => $q->where('user_id', $user->id))
            ->where('event_date', '>=', now()->toDateString())
            ->orderBy('event_date')
            ->orderBy('start_time')
            ->take(4)
            ->get();

        if ($upcomingEvents->isEmpty()) {
            $upcomingEvents = Event::whereHas('invitation', fn ($q) => $q->where('user_id', $user->id))
                ->orderByDesc('event_date')
                ->take(4)
                ->get();
        }

        // Popular Templates for recommendation card
        $popularTemplates = Template::where('is_active', true)
            ->withCount('invitations')
            ->orderByDesc('is_premium')
            ->take(3)
            ->get();

        return view('customer.dashboard', compact(
            'user',
            'wallet',
            'totalInvitations',
            'activeInvitations',
            'draftInvitations',
            'totalGuests',
            'totalRsvps',
            'attendingRsvps',
            'declinedRsvps',
            'pendingGuests',
            'totalWishes',
            'myInvitations',
            'pendingTopups',
            'upcomingEvents',
            'popularTemplates'
        ));
    }
}
