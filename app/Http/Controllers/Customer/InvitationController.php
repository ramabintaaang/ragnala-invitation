<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\Template;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class InvitationController extends Controller
{
    public function index(): View
    {
        $invitations = Auth::user()->invitations()
            ->with('template')
            ->latest()
            ->paginate(12);

        return view('customer.invitations.index', compact('invitations'));
    }

    public function create(): View
    {
        $templates = Template::where('is_active', true)->with('category')->get();

        return view('customer.invitations.create', compact('templates'));
    }

    /**
     * Purchase & instantiate a new invitation using wallet balance.
     * Wrapped in DB::transaction with lockForUpdate() on wallet.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'template_id' => ['required', 'exists:templates,id'],
            'title'        => ['required', 'string', 'max:200'],
        ]);

        $user = Auth::user();
        $template = Template::where('id', $validated['template_id'])
            ->where('is_active', true)
            ->firstOrFail();

        try {
            DB::transaction(function () use ($user, $template, $validated) {
                // Lock wallet to prevent race conditions
                $wallet = Wallet::where('user_id', $user->id)->lockForUpdate()->firstOrFail();

                if ($wallet->balance < $template->price) {
                    throw new \Exception('Saldo dompet tidak mencukupi. Silakan top-up terlebih dahulu.');
                }

                $balanceBefore = $wallet->balance;
                $wallet->balance -= $template->price;
                $wallet->save();

                $purchasedAt = now();
                $expiresAt   = $purchasedAt->copy()->addDays($template->active_days);

                // Generate unique slug
                $baseSlug = Str::slug($validated['title']);
                $slug     = $baseSlug;
                $counter  = 1;
                while (Invitation::where('slug', $slug)->exists()) {
                    $slug = "{$baseSlug}-{$counter}";
                    $counter++;
                }

                $invitation = Invitation::create([
                    'user_id'     => $user->id,
                    'template_id' => $template->id,
                    'title'       => $validated['title'],
                    'slug'        => $slug,
                    'status'      => 'draft',
                    'price_paid'  => $template->price,
                    'purchased_at' => $purchasedAt,
                    'expires_at'  => $expiresAt,
                ]);

                // Record wallet transaction
                WalletTransaction::create([
                    'wallet_id'       => $wallet->id,
                    'type'            => 'purchase',
                    'amount'          => $template->price,
                    'balance_before'  => $balanceBefore,
                    'balance_after'   => $wallet->balance,
                    'reference_type'  => Invitation::class,
                    'reference_id'    => $invitation->id,
                    'description'     => "Pembelian undangan: {$invitation->title} (Template: {$template->name})",
                    'created_at'      => now(),
                ]);
            });
        } catch (\Exception $e) {
            return back()->withErrors(['purchase' => $e->getMessage()])->withInput();
        }

        return redirect()->route('customer.invitations.index')
            ->with('success', 'Undangan berhasil dibuat! Silakan lengkapi datanya.');
    }

    public function show(Invitation $invitation): View
    {
        $this->authorizeOwner($invitation);

        $invitation->load([
            'template', 'brideGrooms', 'events', 'loveStories',
            'galleries', 'gifts', 'guests', 'rsvps', 'wishes',
        ]);

        $stats = [
            'total_guests'   => $invitation->guests()->count(),
            'rsvp_attending' => $invitation->rsvps()->where('attendance_status', 'attending')->sum('total_guests'),
            'rsvp_declined'  => $invitation->rsvps()->where('attendance_status', 'not_attending')->count(),
            'total_wishes'   => $invitation->wishes()->where('is_approved', true)->count(),
        ];

        return view('customer.invitations.show', compact('invitation', 'stats'));
    }

    public function edit(Invitation $invitation): RedirectResponse
    {
        $this->authorizeOwner($invitation);

        return redirect()->route('customer.invitations.show', $invitation);
    }

    public function update(Request $request, Invitation $invitation): RedirectResponse
    {
        $this->authorizeOwner($invitation);

        $validated = $request->validate([
            'title'         => ['required', 'string', 'max:200'],
            'quote_title'   => ['nullable', 'string', 'max:255'],
            'quote_content' => ['nullable', 'string'],
            'quote_source'  => ['nullable', 'string', 'max:255'],
        ]);

        $invitation->update($validated);

        return back()->with('success', 'Data undangan berhasil diperbarui.');
    }

    public function publish(Invitation $invitation): RedirectResponse
    {
        $this->authorizeOwner($invitation);

        if ($invitation->isExpired()) {
            return back()->withErrors(['publish' => 'Undangan sudah kedaluwarsa.']);
        }

        $invitation->update(['status' => 'published']);

        return back()->with('success', 'Undangan berhasil dipublikasikan!');
    }

    public function unpublish(Invitation $invitation): RedirectResponse
    {
        $this->authorizeOwner($invitation);

        $invitation->update(['status' => 'inactive']);

        return back()->with('success', 'Undangan dinonaktifkan.');
    }

    private function authorizeOwner(Invitation $invitation): void
    {
        if ($invitation->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke undangan ini.');
        }
    }
}
