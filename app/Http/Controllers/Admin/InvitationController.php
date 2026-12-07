<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\Template;
use App\Models\User;
use App\Services\LandingCatalogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class InvitationController extends Controller
{
    public function __construct(
        private readonly LandingCatalogService $catalogService
    ) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $filter = (string) $request->query('type', 'all');

        $query = Invitation::with(['template', 'user'])
            ->withCount(['guests', 'rsvps', 'wishes'])
            ->latest();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%")
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
            });
        }

        if ($filter === 'concierge') {
            $query->where('custom_config->is_concierge', true);
        } elseif ($filter === 'diy') {
            $query->where(function ($q) {
                $q->whereNull('custom_config->is_concierge')
                  ->orWhere('custom_config->is_concierge', false);
            });
        }

        $invitations = $query->paginate(15)->withQueryString();
        $templates = Template::where('is_active', true)->orderBy('id')->get();
        $customers = User::where('role', 'customer')->orderBy('name')->get(['id', 'name', 'email']);
        $landingSettings = $this->catalogService->getSettings();

        return view('admin.invitations.index', compact(
            'invitations',
            'templates',
            'customers',
            'landingSettings',
            'search',
            'filter'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'template_id'     => ['required', 'exists:templates,id'],
            'title'           => ['required', 'string', 'max:200'],
            'slug'            => ['nullable', 'string', 'max:150', 'alpha_dash', 'unique:invitations,slug'],
            'price_paid'      => ['required', 'numeric', 'min:0', 'max:50000000'],
            'status'          => ['required', 'in:draft,published'],
            'client_name'     => ['nullable', 'string', 'max:120'],
            'client_whatsapp' => ['nullable', 'string', 'max:30'],
            'user_id'         => ['nullable', 'exists:users,id'],
            'client_pin'      => ['nullable', 'digits_between:4,8'],
        ]);

        $template = Template::findOrFail($validated['template_id']);

        $slug = $validated['slug'] ?? '';
        if ($slug === '') {
            $baseSlug = Str::slug($validated['title']) ?: 'undangan';
            $slug = $baseSlug;
            $counter = 1;
            while (Invitation::where('slug', $slug)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }
        }

        $pin = ! empty($validated['client_pin'])
            ? $validated['client_pin']
            : str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $purchasedAt = now();
        $expiresAt = $purchasedAt->copy()->addDays($template->active_days ?: 365);

        $invitation = Invitation::create([
            'user_id'       => $validated['user_id'] ?? Auth::id(),
            'template_id'   => $template->id,
            'title'         => $validated['title'],
            'slug'          => $slug,
            'status'        => $validated['status'],
            'price_paid'    => $validated['price_paid'],
            'purchased_at'  => $purchasedAt,
            'expires_at'    => $expiresAt,
            'custom_config' => [
                'is_concierge'       => true,
                'client_name'        => $validated['client_name'] ?? null,
                'client_whatsapp'    => $validated['client_whatsapp'] ?? null,
                'client_pin_hash'    => Hash::make($pin),
                'client_pin_enabled' => true,
                'client_pin_version' => Str::random(16),
                'client_can_edit'    => false,
            ],
        ]);

        return back()
            ->with('success', "Undangan Terima Jadi \"{$invitation->title}\" berhasil dibuat!")
            ->with('created_portal_info', $this->buildPortalFlashInfo($invitation, $pin));
    }

    public function updatePin(Request $request, Invitation $invitation): RedirectResponse
    {
        $validated = $request->validate([
            'client_pin'         => ['nullable', 'digits_between:4,8'],
            'generate_random'    => ['nullable', 'boolean'],
            'client_pin_enabled' => ['nullable', 'boolean'],
            'client_can_edit'    => ['nullable', 'boolean'],
        ]);

        $config = $invitation->custom_config ?? [];
        $config['client_pin_enabled'] = $request->boolean('client_pin_enabled');
        $config['client_can_edit'] = $request->boolean('client_can_edit');

        $newPin = null;
        if ($request->boolean('generate_random')) {
            $newPin = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        } elseif (! empty($validated['client_pin'])) {
            $newPin = $validated['client_pin'];
        }

        if ($newPin !== null) {
            $config['client_pin_hash'] = Hash::make($newPin);
            $config['client_pin_version'] = Str::random(16);
        } elseif (! $config['client_pin_enabled']) {
            // Invalidate active portal sessions when disabled
            $config['client_pin_version'] = Str::random(16);
        }

        $invitation->update(['custom_config' => $config]);

        $redirect = back()->with('success', "Pengaturan Portal PIN untuk \"{$invitation->title}\" berhasil diperbarui.");

        if ($newPin !== null) {
            $redirect->with('created_portal_info', $this->buildPortalFlashInfo($invitation, $newPin));
        }

        return $redirect;
    }

    public function transferOwner(Request $request, Invitation $invitation): RedirectResponse
    {
        $validated = $request->validate([
            'customer_email' => ['required', 'email', 'exists:users,email'],
        ]);

        $targetUser = User::where('email', $validated['customer_email'])->firstOrFail();

        if (! $targetUser->isCustomer()) {
            return back()->withErrors([
                'customer_email' => 'Akun tujuan harus memiliki role customer (bukan admin).',
            ]);
        }

        $invitation->update(['user_id' => $targetUser->id]);

        return back()->with(
            'success',
            "Kepemilikan undangan \"{$invitation->title}\" berhasil ditransfer ke akun {$targetUser->name} ({$targetUser->email}). Seluruh data, tamu, RSVP, ucapan, dan link /u/{$invitation->slug} tetap utuh."
        );
    }

    private function buildPortalFlashInfo(Invitation $invitation, string $plainPin): array
    {
        $publicUrl = route('invitation.public', $invitation->slug);
        $portalUrl = route('portal.show', $invitation->slug);
        $clientName = $invitation->custom_config['client_name'] ?? 'Kak';

        $waMessage = "Halo {$clientName}, undangan digital \"{$invitation->title}\" sudah siap!\n\n"
            . "Link Undangan Publik:\n{$publicUrl}\n\n"
            . "Portal Pengantin (untuk Tambah Tamu, Kirim WhatsApp, & Cek RSVP/Ucapan):\n{$portalUrl}\n"
            . "PIN Akses: {$plainPin}\n\n"
            . "Simpan baik-baik PIN ini ya. Terima kasih telah mempercayakan momen bahagiamu kepada Invitation by Ragnala!";

        return [
            'title'      => $invitation->title,
            'slug'       => $invitation->slug,
            'pin'        => $plainPin,
            'public_url' => $publicUrl,
            'portal_url' => $portalUrl,
            'wa_text'    => $waMessage,
        ];
    }
}

