<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Invitation;
use App\Models\Wish;
use App\Support\WhatsAppMessagePresets;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ClientPortalController extends Controller
{
    public function show(Request $request, string $slug): View
    {
        $invitation = Invitation::with('template')
            ->where('slug', $slug)
            ->firstOrFail();

        $config = $invitation->custom_config ?? [];
        $pinEnabled = (bool) ($config['client_pin_enabled'] ?? false) && ! empty($config['client_pin_hash']);

        if (! $pinEnabled) {
            return view('portal.locked', [
                'invitation' => $invitation,
                'disabled'   => true,
            ]);
        }

        if (! $this->isSessionUnlocked($request, $invitation)) {
            return view('portal.locked', [
                'invitation' => $invitation,
                'disabled'   => false,
            ]);
        }

        $invitation->load(['guests', 'rsvps', 'wishes']);

        $guests = $invitation->guests()->latest()->get();
        $rsvps = $invitation->rsvps()->latest()->get();
        $wishes = $invitation->wishes()->latest()->get();

        $stats = [
            'total_guests'   => $guests->count(),
            'rsvp_attending' => (int) $invitation->rsvps()->where('attendance_status', 'attending')->sum('total_guests'),
            'rsvp_declined'  => (int) $invitation->rsvps()->where('attendance_status', 'not_attending')->count(),
            'total_wishes'   => (int) $invitation->wishes()->where('is_approved', true)->count(),
        ];

        $canEdit = (bool) ($config['client_can_edit'] ?? false);

        return view('portal.dashboard', compact(
            'invitation',
            'guests',
            'rsvps',
            'wishes',
            'stats',
            'canEdit'
        ));
    }

    public function unlock(Request $request, string $slug): RedirectResponse
    {
        $invitation = Invitation::where('slug', $slug)->firstOrFail();
        $config = $invitation->custom_config ?? [];

        if (! ($config['client_pin_enabled'] ?? false) || empty($config['client_pin_hash'])) {
            return back()->withErrors(['pin' => 'Portal PIN untuk undangan ini belum diaktifkan oleh Admin.']);
        }

        $rateKey = "portal-pin:{$slug}:{$request->ip()}";
        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            $seconds = RateLimiter::availableIn($rateKey);
            return back()->withErrors([
                'pin' => "Terlalu banyak percobaan PIN salah. Coba lagi dalam {$seconds} detik.",
            ]);
        }

        $validated = $request->validate([
            'pin' => ['required', 'string', 'min:4', 'max:12'],
        ]);

        if (! Hash::check($validated['pin'], $config['client_pin_hash'])) {
            RateLimiter::hit($rateKey, 60);
            return back()->withErrors(['pin' => 'PIN akses tidak sesuai. Silakan periksa kembali.']);
        }

        RateLimiter::clear($rateKey);

        $request->session()->put(
            "portal_unlocked.{$invitation->id}",
            $config['client_pin_version'] ?? 'v1'
        );

        return redirect()->route('portal.show', $invitation->slug);
    }

    public function logout(Request $request, string $slug): RedirectResponse
    {
        $invitation = Invitation::where('slug', $slug)->firstOrFail();
        $request->session()->forget("portal_unlocked.{$invitation->id}");

        return redirect()->route('portal.show', $invitation->slug)
            ->with('status', 'Sesi portal berhasil dikunci.');
    }

    public function saveGuest(Request $request, string $slug): JsonResponse
    {
        $invitation = $this->resolveUnlockedInvitation($request, $slug);

        $validated = $request->validate([
            'name'         => ['required', 'string', 'max:150'],
            'phone'        => ['nullable', 'string', 'max:30'],
            'phone_number' => ['nullable', 'string', 'max:30'],
            'category'     => ['nullable', 'string', 'max:50'],
            'max_seats'    => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);

        $code = strtoupper(Str::random(6));
        while (Guest::where('invitation_id', $invitation->id)->where('code', $code)->exists()) {
            $code = strtoupper(Str::random(6));
        }

        $guest = Guest::create([
            'invitation_id' => $invitation->id,
            'name'          => $validated['name'],
            'phone_number'  => $validated['phone_number'] ?? $validated['phone'] ?? null,
            'category'      => $validated['category'] ?? 'Umum',
            'code'          => $code,
            'max_seats'     => $validated['max_seats'] ?? 2,
            'status'        => 'pending',
        ]);

        return response()->json([
            'status'    => 'success',
            'success'   => true,
            'message'   => 'Tamu berhasil ditambahkan!',
            'guest'     => $guest,
            'share_url' => route('invitation.public', $invitation->slug) . '?to=' . $guest->code,
        ]);
    }

    public function deleteGuest(Request $request, string $slug, Guest $guest): JsonResponse
    {
        $invitation = $this->resolveUnlockedInvitation($request, $slug);
        if ($guest->invitation_id !== $invitation->id) {
            abort(403);
        }

        $guest->delete();

        return response()->json([
            'status'  => 'success',
            'success' => true,
            'message' => 'Tamu berhasil dihapus.',
        ]);
    }

    public function toggleWishPin(Request $request, string $slug, Wish $wish): JsonResponse
    {
        $invitation = $this->resolveUnlockedInvitation($request, $slug);
        if ($wish->invitation_id !== $invitation->id) {
            abort(403);
        }

        $wish->update(['is_pinned' => ! $wish->is_pinned]);

        return response()->json([
            'status'    => 'success',
            'success'   => true,
            'message'   => $wish->is_pinned ? 'Ucapan berhasil disematkan!' : 'Sematkan ucapan dilepas.',
            'is_pinned' => $wish->is_pinned,
        ]);
    }

    public function deleteWish(Request $request, string $slug, Wish $wish): JsonResponse
    {
        $invitation = $this->resolveUnlockedInvitation($request, $slug);
        if ($wish->invitation_id !== $invitation->id) {
            abort(403);
        }

        $wish->delete();

        return response()->json([
            'status'  => 'success',
            'success' => true,
            'message' => 'Ucapan berhasil dihapus.',
        ]);
    }

    public function updateBasic(Request $request, string $slug): JsonResponse
    {
        $invitation = $this->resolveUnlockedInvitation($request, $slug);
        $config = $invitation->custom_config ?? [];

        if (! ($config['client_can_edit'] ?? false)) {
            abort(403, 'Mode edit konten belum diaktifkan oleh Admin.');
        }

        $validated = $request->validate([
            'title'         => ['required', 'string', 'max:200'],
            'quote_title'   => ['nullable', 'string', 'max:255'],
            'quote_content' => ['nullable', 'string', 'max:2000'],
        ]);

        $invitation->update($validated);

        return response()->json([
            'status'  => 'success',
            'success' => true,
            'message' => 'Teks dasar undangan berhasil diperbarui!',
        ]);
    }

    public function updateWaTemplate(Request $request, string $slug): JsonResponse
    {
        $invitation = $this->resolveUnlockedInvitation($request, $slug);

        $validated = $request->validate([
            'wa_message_template' => ['required', 'string', 'min:10', 'max:2500'],
            'wa_template_preset'  => ['nullable', 'string', 'max:40'],
        ], [
            'wa_message_template.required' => 'Format pesan WhatsApp tidak boleh kosong.',
            'wa_message_template.min'      => 'Format pesan WhatsApp terlalu pendek (minimal 10 karakter).',
        ]);

        $saved = WhatsAppMessagePresets::saveForInvitation(
            $invitation,
            $validated['wa_message_template'],
            $validated['wa_template_preset'] ?? null
        );

        return response()->json([
            'status'              => 'success',
            'success'             => true,
            'message'             => 'Format pesan WhatsApp berhasil disimpan!',
            'wa_message_template' => $saved['wa_message_template'],
            'wa_template_preset'  => $saved['wa_template_preset'],
        ]);
    }

    private function isSessionUnlocked(Request $request, Invitation $invitation): bool
    {
        $config = $invitation->custom_config ?? [];
        if (! ($config['client_pin_enabled'] ?? false) || empty($config['client_pin_hash'])) {
            return false;
        }

        $expectedVersion = $config['client_pin_version'] ?? 'v1';
        $sessionToken = $request->session()->get("portal_unlocked.{$invitation->id}");

        return is_string($sessionToken) && hash_equals($expectedVersion, $sessionToken);
    }

    private function resolveUnlockedInvitation(Request $request, string $slug): Invitation
    {
        $invitation = Invitation::where('slug', $slug)->firstOrFail();

        if (! $this->isSessionUnlocked($request, $invitation)) {
            abort(403, 'Sesi portal terkunci. Silakan masukkan PIN terlebih dahulu.');
        }

        return $invitation;
    }
}

