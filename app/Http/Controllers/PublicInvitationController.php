<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\Guest;
use App\Models\Rsvp;
use App\Models\Wish;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PublicInvitationController extends Controller
{
    /**
     * Show the public invitation page — the main guest-facing view.
     * Route: GET /u/{slug}  or  GET /u/{slug}?to={guestCode}
     */
    public function show(Request $request, string $slug): View
    {
        $invitation = Invitation::where('slug', $slug)
            ->with([
                'template',
                'brideGrooms',
                'events',
                'loveStories',
                'galleries',
                'gifts',
                'wishes' => fn ($q) => $q->where('is_approved', true)->orderByDesc('is_pinned')->latest()->take(50),
            ])
            ->firstOrFail();

        // Block access to expired (403) or draft/inactive (404) invitations
        if ($invitation->isExpired()) {
            abort(403, 'Masa aktif undangan ini sudah berakhir.');
        }

        if (! $invitation->isPubliclyAccessible()) {
            abort(404, 'Undangan tidak ditemukan atau belum dipublikasikan.');
        }

        // Resolve specific guest from ?code= or ?to= query param
        $guest = null;
        $guestCode = $request->query('code') ?: $request->query('to');
        if ($guestCode) {
            $guest = Guest::where('invitation_id', $invitation->id)
                ->where('code', $guestCode)
                ->first();

            // Mark guest as "opened" if still pending
            if ($guest && $guest->status === 'pending') {
                $guest->update(['status' => 'opened']);
            }
        }

        // Build standardized data contract for templates
        $couple   = $invitation->brideGrooms;
        $events   = $invitation->events;
        $stories  = $invitation->loveStories;
        $galleries = $invitation->galleries;
        $gifts    = $invitation->gifts;
        $wishes   = $invitation->wishes;

        $templateSlug = $invitation->template->slug;

        return view("templates.{$templateSlug}.index", compact(
            'invitation',
            'couple',
            'events',
            'stories',
            'galleries',
            'gifts',
            'guest',
            'wishes',
        ));
    }

    /**
     * Handle RSVP form submission from the public invitation page.
     * Route: POST /u/{slug}/rsvp
     */
    public function rsvp(Request $request, string $slug): JsonResponse
    {
        $invitation = Invitation::where('slug', $slug)->firstOrFail();

        if (! $invitation->isPubliclyAccessible()) {
            return response()->json(['message' => 'Undangan tidak aktif.'], 403);
        }

        $validated = $request->validate([
            'guest_code'        => ['nullable', 'string', 'max:50'],
            'sender_name'       => ['required', 'string', 'max:200'],
            'attendance_status' => ['required', 'in:attending,not_attending'],
            'total_guests'      => ['required', 'integer', 'min:1', 'max:10'],
            'notes'             => ['nullable', 'string', 'max:500'],
        ]);

        $guest = null;
        if (! empty($validated['guest_code'])) {
            $guest = Guest::where('invitation_id', $invitation->id)
                ->where('code', $validated['guest_code'])
                ->first();
        }

        Rsvp::create([
            'invitation_id'     => $invitation->id,
            'guest_id'          => $guest?->id,
            'sender_name'       => $validated['sender_name'],
            'attendance_status' => $validated['attendance_status'],
            'total_guests'      => $validated['total_guests'],
            'notes'             => $validated['notes'] ?? null,
            'ip_address'        => $request->ip(),
            'user_agent'        => $request->userAgent(),
        ]);

        return response()->json(['success' => true, 'message' => 'RSVP berhasil dikirim. Terima kasih!']);
    }

    /**
     * Handle wish/doa submission from the public invitation page.
     * Route: POST /u/{slug}/wish
     */
    public function wish(Request $request, string $slug): JsonResponse
    {
        $invitation = Invitation::where('slug', $slug)->firstOrFail();

        if (! $invitation->isPubliclyAccessible()) {
            return response()->json(['success' => false, 'message' => 'Undangan tidak aktif.'], 403);
        }

        $validated = $request->validate([
            'guest_code'  => ['nullable', 'string', 'max:50'],
            'sender_name' => ['required', 'string', 'max:200'],
            'message'     => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $guest = null;
        if (! empty($validated['guest_code'])) {
            $guest = Guest::where('invitation_id', $invitation->id)
                ->where('code', $validated['guest_code'])
                ->first();
        }

        Wish::create([
            'invitation_id' => $invitation->id,
            'guest_id'      => $guest?->id,
            'sender_name'   => e($validated['sender_name']),
            'message'       => e($validated['message']),
            'is_approved'   => true,
            'ip_address'    => $request->ip(),
        ]);

        return response()->json(['success' => true, 'message' => 'Ucapan doa berhasil terkirim. Terima kasih!']);
    }
}
