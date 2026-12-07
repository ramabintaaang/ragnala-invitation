<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\BrideGroom;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\Gift;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\LoveStory;
use App\Models\Template;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Models\Wish;
use App\Support\WhatsAppMessagePresets;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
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
                    'user_id'      => $user->id,
                    'template_id'  => $template->id,
                    'title'        => $validated['title'],
                    'slug'         => $slug,
                    'status'       => 'draft',
                    'price_paid'   => $template->price,
                    'purchased_at' => $purchasedAt,
                    'expires_at'   => $expiresAt,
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
            'rsvp_attending' => (int) $invitation->rsvps()->where('attendance_status', 'attending')->sum('total_guests'),
            'rsvp_declined'  => (int) $invitation->rsvps()->where('attendance_status', 'not_attending')->count(),
            'total_wishes'   => (int) $invitation->wishes()->where('is_approved', true)->count(),
        ];

        $bride = $invitation->brideGrooms->where('gender', 'female')->first();
        $groom = $invitation->brideGrooms->where('gender', 'male')->first();
        $events = $invitation->events;
        $stories = $invitation->loveStories;
        $galleries = $invitation->galleries;
        $gifts = $invitation->gifts;
        $guests = $invitation->guests()->latest()->get();
        $wishes = $invitation->wishes()->latest()->get();

        return view('customer.invitations.show', compact(
            'invitation',
            'stats',
            'bride',
            'groom',
            'events',
            'stories',
            'galleries',
            'gifts',
            'guests',
            'wishes'
        ));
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

    // ── AJAX CRUD METHODS FOR ALL MODULES ────────────────────────────────────

    public function updateBasic(Request $request, Invitation $invitation): JsonResponse|RedirectResponse
    {
        $this->authorizeOwner($invitation);

        $validated = $request->validate([
            'title'                => ['required', 'string', 'max:200'],
            'slug'                 => ['required', 'string', 'max:150', 'alpha_dash', 'unique:invitations,slug,' . $invitation->id],
            'quote_title'          => ['nullable', 'string', 'max:255'],
            'quote_content'        => ['nullable', 'string'],
            'quote_source'         => ['nullable', 'string', 'max:255'],
            'music_url'            => ['nullable', 'string', 'max:500'],
            'cover_photo'          => ['nullable', 'string', 'max:500'],
            'cover_photo_file'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'prewedding_video_url' => ['nullable', 'string', 'max:500'],
            'livestream_url'       => ['nullable', 'string', 'max:500'],
            'highlight_video_url'  => ['nullable', 'string', 'max:500'],
        ], [
            'cover_photo_file.image' => 'Foto sampul harus berupa file gambar.',
            'cover_photo_file.mimes' => 'Format foto sampul harus JPG, JPEG, PNG, atau WEBP.',
            'cover_photo_file.max'   => 'Ukuran foto sampul maksimal 3 MB.',
        ]);

        $config = $invitation->custom_config ?? [];
        if (isset($validated['prewedding_video_url'])) {
            $config['prewedding_video_url'] = $validated['prewedding_video_url'];
        }
        if (isset($validated['livestream_url'])) {
            $config['livestream_url'] = $validated['livestream_url'];
        }
        if (isset($validated['highlight_video_url'])) {
            $config['highlight_video_url'] = $validated['highlight_video_url'];
        }

        $coverPhoto = $this->resolveUploadedPhotoUrl(
            $request,
            $invitation,
            'cover',
            'cover_photo_file',
            'cover_photo',
            'remove_cover_photo',
            $invitation->cover_photo
        );

        $invitation->update([
            'title'         => $validated['title'],
            'slug'          => $validated['slug'],
            'quote_title'   => $validated['quote_title'] ?? null,
            'quote_content' => $validated['quote_content'] ?? null,
            'quote_source'  => $validated['quote_source'] ?? null,
            'music_url'     => $validated['music_url'] ?? null,
            'cover_photo'   => $coverPhoto,
            'custom_config' => $config,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'status'          => 'success',
                'success'         => true,
                'message'         => 'Informasi dasar berhasil disimpan!',
                'invitation'      => $invitation,
                'cover_photo_url' => $coverPhoto,
            ]);
        }

        return back()->with('success', 'Informasi dasar berhasil disimpan!');
    }

    public function updateSections(Request $request, Invitation $invitation): JsonResponse
    {
        $this->authorizeOwner($invitation);

        $validated = $request->validate([
            'sections' => ['nullable', 'array'],
            'section'  => ['nullable', 'string', 'max:50'],
            'visible'  => ['nullable'],
        ]);

        $config = $invitation->custom_config ?? [];
        $sections = $config['sections'] ?? [];

        // Support single toggle or bulk dictionary update
        if ($request->has('section')) {
            $sections[$validated['section']] = filter_var($validated['visible'] ?? false, FILTER_VALIDATE_BOOLEAN);
        } elseif (isset($validated['sections']) && is_array($validated['sections'])) {
            foreach ($validated['sections'] as $key => $val) {
                $sections[$key] = filter_var($val, FILTER_VALIDATE_BOOLEAN);
            }
        }

        $config['sections'] = $sections;
        $invitation->update(['custom_config' => $config]);

        return response()->json([
            'status'     => 'success',
            'success'    => true,
            'message'    => 'Pengaturan visibilitas section berhasil diperbarui!',
            'sections'   => $sections,
        ]);
    }

    public function updateCouples(Request $request, Invitation $invitation): JsonResponse
    {
        $this->authorizeOwner($invitation);

        $request->validate([
            'bride_photo_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'groom_photo_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'bride_photo_url'  => ['nullable', 'string', 'max:500'],
            'groom_photo_url'  => ['nullable', 'string', 'max:500'],
        ], [
            'bride_photo_file.image' => 'Foto mempelai wanita harus berupa file gambar.',
            'bride_photo_file.mimes' => 'Format foto mempelai wanita harus JPG, JPEG, PNG, atau WEBP.',
            'bride_photo_file.max'   => 'Ukuran foto mempelai wanita maksimal 3 MB.',
            'groom_photo_file.image' => 'Foto mempelai pria harus berupa file gambar.',
            'groom_photo_file.mimes' => 'Format foto mempelai pria harus JPG, JPEG, PNG, atau WEBP.',
            'groom_photo_file.max'   => 'Ukuran foto mempelai pria maksimal 3 MB.',
        ]);

        $existingBride = BrideGroom::where('invitation_id', $invitation->id)->where('gender', 'female')->first();
        $existingGroom = BrideGroom::where('invitation_id', $invitation->id)->where('gender', 'male')->first();

        $brideFullName  = trim((string) ($request->input('bride_full_name') ?? $request->input('bride_name') ?? ''));
        $brideCallName  = trim((string) ($request->input('bride_call_name') ?? $request->input('bride_nickname') ?? ''));
        $brideFather    = $request->input('bride_father_name') ?? $request->input('bride_father');
        $brideMother    = $request->input('bride_mother_name') ?? $request->input('bride_mother');
        $brideOrderText = $request->input('bride_order_text') ?? $request->input('bride_bio');
        $brideInstagram = $request->input('bride_instagram');
        $bridePhotoUrl  = $this->resolveUploadedPhotoUrl(
            $request,
            $invitation,
            'couples',
            'bride_photo_file',
            'bride_photo_url',
            'remove_bride_photo',
            $existingBride?->photo_url
        );

        $groomFullName  = trim((string) ($request->input('groom_full_name') ?? $request->input('groom_name') ?? ''));
        $groomCallName  = trim((string) ($request->input('groom_call_name') ?? $request->input('groom_nickname') ?? ''));
        $groomFather    = $request->input('groom_father_name') ?? $request->input('groom_father');
        $groomMother    = $request->input('groom_mother_name') ?? $request->input('groom_mother');
        $groomOrderText = $request->input('groom_order_text') ?? $request->input('groom_bio');
        $groomInstagram = $request->input('groom_instagram');
        $groomPhotoUrl  = $this->resolveUploadedPhotoUrl(
            $request,
            $invitation,
            'couples',
            'groom_photo_file',
            'groom_photo_url',
            'remove_groom_photo',
            $existingGroom?->photo_url
        );

        // Bride (female)
        BrideGroom::updateOrCreate(
            ['invitation_id' => $invitation->id, 'gender' => 'female'],
            [
                'full_name'   => $brideFullName,
                'call_name'   => $brideCallName,
                'order_text'  => $brideOrderText,
                'father_name' => $brideFather,
                'mother_name' => $brideMother,
                'instagram'   => $brideInstagram,
                'photo_url'   => $bridePhotoUrl,
                'order_index' => 1,
            ]
        );

        // Groom (male)
        BrideGroom::updateOrCreate(
            ['invitation_id' => $invitation->id, 'gender' => 'male'],
            [
                'full_name'   => $groomFullName,
                'call_name'   => $groomCallName,
                'order_text'  => $groomOrderText,
                'father_name' => $groomFather,
                'mother_name' => $groomMother,
                'instagram'   => $groomInstagram,
                'photo_url'   => $groomPhotoUrl,
                'order_index' => 2,
            ]
        );

        return response()->json([
            'status'          => 'success',
            'success'         => true,
            'message'         => 'Data mempelai pengantin berhasil disimpan!',
            'bride_photo_url' => $bridePhotoUrl,
            'groom_photo_url' => $groomPhotoUrl,
        ]);
    }

    /**
     * Resolve uploaded image file, removal flag, or fallback URL into organized per-module storage path.
     */
    private function resolveUploadedPhotoUrl(
        Request $request,
        Invitation $invitation,
        string $subfolder,
        string $fileField,
        string $urlField,
        string $removeField,
        ?string $currentUrl
    ): ?string {
        if ($request->hasFile($fileField)) {
            $this->deleteLocalPublicPhoto($currentUrl);

            return $this->storeInvitationPhoto($request->file($fileField), $invitation, $subfolder);
        }

        if ($request->boolean($removeField)) {
            $this->deleteLocalPublicPhoto($currentUrl);

            return null;
        }

        if ($request->has($urlField)) {
            $inputUrl = trim((string) $request->input($urlField));

            return $inputUrl !== '' ? $inputUrl : null;
        }

        return $currentUrl;
    }

    private function storeInvitationPhoto(\Illuminate\Http\UploadedFile $file, Invitation $invitation, string $subfolder): string
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
        $filename = Str::uuid() . '.' . $ext;
        $path = $file->storeAs("invitations/{$invitation->id}/{$subfolder}", $filename, 'public');

        return '/storage/' . $path;
    }

    /**
     * Delete previously uploaded local invitation photo if stored under public/storage/invitations.
     */
    private function deleteLocalPublicPhoto(?string $url): void
    {
        if (! $url || ! str_starts_with($url, '/storage/')) {
            return;
        }

        $relPath = substr($url, strlen('/storage/'));
        if (str_starts_with($relPath, 'invitations/')) {
            Storage::disk('public')->delete($relPath);
        }
    }

    public function saveEvent(Request $request, Invitation $invitation): JsonResponse
    {
        $this->authorizeOwner($invitation);

        $title           = $request->input('title') ?? $request->input('name') ?? 'Acara Pernikahan';
        $eventType       = $request->input('event_type') ?? 'reception';
        $eventDate       = $request->input('event_date') ?? $request->input('date') ?? date('Y-m-d');
        $startTime       = $request->input('start_time') ?? '08:00';
        $endTime         = $request->input('end_time');
        $timezone        = $request->input('timezone') ?? 'WIB';
        $locationName    = $request->input('location_name') ?? $request->input('venue_name') ?? 'Lokasi Acara';
        $locationAddress = $request->input('location_address') ?? $request->input('venue_address') ?? '-';
        $mapsUrl         = $request->input('google_maps_url') ?? $request->input('map_url');
        $isMain          = !empty($request->input('is_main_event'));

        $event = Event::updateOrCreate(
            ['id' => $request->input('id'), 'invitation_id' => $invitation->id],
            [
                'invitation_id'    => $invitation->id,
                'event_type'       => $eventType,
                'title'            => $title,
                'event_date'       => $eventDate,
                'start_time'       => $startTime,
                'end_time'         => $endTime,
                'timezone'         => $timezone,
                'location_name'    => $locationName,
                'location_address' => $locationAddress,
                'google_maps_url'  => $mapsUrl,
                'is_main_event'    => $isMain,
            ]
        );

        return response()->json([
            'status'  => 'success',
            'success' => true,
            'message' => 'Jadwal acara berhasil disimpan!',
            'event'   => $event,
        ]);
    }

    public function deleteEvent(Invitation $invitation, Event $event): JsonResponse
    {
        $this->authorizeOwner($invitation);
        if ($event->invitation_id !== $invitation->id) {
            abort(403);
        }
        $event->delete();

        return response()->json([
            'status'  => 'success',
            'success' => true,
            'message' => 'Acara berhasil dihapus!',
        ]);
    }

    public function saveStory(Request $request, Invitation $invitation): JsonResponse
    {
        $this->authorizeOwner($invitation);

        $validated = $request->validate([
            'id'        => ['nullable', 'exists:love_stories,id'],
            'year_date' => ['required', 'string', 'max:100'],
            'title'     => ['required', 'string', 'max:150'],
            'story'     => ['required', 'string'],
            'photo_url' => ['nullable', 'string', 'max:500'],
            'image_url' => ['nullable', 'string', 'max:500'],
        ]);

        $story = LoveStory::updateOrCreate(
            ['id' => $validated['id'] ?? null, 'invitation_id' => $invitation->id],
            [
                'invitation_id' => $invitation->id,
                'year_date'     => $validated['year_date'],
                'title'         => $validated['title'],
                'story'         => $validated['story'],
                'photo_url'     => $validated['photo_url'] ?? $validated['image_url'] ?? null,
            ]
        );

        return response()->json([
            'status'  => 'success',
            'success' => true,
            'message' => 'Cerita cinta berhasil disimpan!',
            'story'   => $story,
        ]);
    }

    public function deleteStory(Invitation $invitation, LoveStory $story): JsonResponse
    {
        $this->authorizeOwner($invitation);
        if ($story->invitation_id !== $invitation->id) {
            abort(403);
        }
        $story->delete();

        return response()->json([
            'status'  => 'success',
            'success' => true,
            'message' => 'Cerita berhasil dihapus!',
        ]);
    }

    public function saveGallery(Request $request, Invitation $invitation): JsonResponse
    {
        $this->authorizeOwner($invitation);

        $validated = $request->validate([
            'id'            => ['nullable', 'exists:galleries,id'],
            'media_type'    => ['required', 'string', 'in:photo,image,video,youtube,youtube_video'],
            'media_url'     => ['nullable', 'string', 'max:500', 'required_without_all:media_file,media_files'],
            'media_file'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'media_files'   => ['nullable', 'array', 'max:10'],
            'media_files.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'caption'       => ['nullable', 'string', 'max:255'],
        ], [
            'media_url.required_without_all' => 'Silakan upload foto atau masukkan tautan media.',
            'media_file.image'               => 'File galeri harus berupa gambar.',
            'media_file.mimes'               => 'Format foto galeri harus JPG, JPEG, PNG, atau WEBP.',
            'media_file.max'                 => 'Ukuran foto galeri maksimal 3 MB per foto.',
            'media_files.max'                => 'Maksimal 10 foto sekaligus dalam sekali unggah.',
            'media_files.*.image'            => 'Semua file galeri harus berupa gambar.',
            'media_files.*.mimes'            => 'Format semua foto galeri harus JPG, JPEG, PNG, atau WEBP.',
            'media_files.*.max'              => 'Ukuran setiap foto galeri maksimal 3 MB.',
        ]);

        $uploadedFiles = [];
        if ($request->hasFile('media_file')) {
            $uploadedFiles[] = $request->file('media_file');
        }
        if ($request->hasFile('media_files')) {
            foreach ($request->file('media_files') as $file) {
                $uploadedFiles[] = $file;
            }
        }

        if (! empty($uploadedFiles)) {
            $nextSort = (int) $invitation->galleries()->max('sort_order');
            $saved = [];

            foreach ($uploadedFiles as $file) {
                $nextSort++;
                $storedUrl = $this->storeInvitationPhoto($file, $invitation, 'galleries');
                $saved[] = Gallery::create([
                    'invitation_id' => $invitation->id,
                    'media_type'    => 'image',
                    'media_url'     => $storedUrl,
                    'caption'       => $validated['caption'] ?? null,
                    'sort_order'    => $nextSort,
                ]);
            }

            $count = count($saved);

            return response()->json([
                'status'    => 'success',
                'success'   => true,
                'message'   => $count > 1 ? "{$count} foto galeri berhasil diunggah!" : 'Foto galeri berhasil diunggah!',
                'gallery'   => $saved[0],
                'galleries' => $saved,
            ]);
        }

        $mediaType = in_array($validated['media_type'], ['youtube', 'youtube_video', 'video']) ? 'youtube_video' : 'image';

        $gallery = Gallery::updateOrCreate(
            ['id' => $validated['id'] ?? null, 'invitation_id' => $invitation->id],
            [
                'invitation_id' => $invitation->id,
                'media_type'    => $mediaType,
                'media_url'     => $validated['media_url'],
                'caption'       => $validated['caption'] ?? null,
            ]
        );

        return response()->json([
            'status'    => 'success',
            'success'   => true,
            'message'   => 'Media galeri berhasil disimpan!',
            'gallery'   => $gallery,
            'galleries' => [$gallery],
        ]);
    }

    public function deleteGallery(Invitation $invitation, Gallery $gallery): JsonResponse
    {
        $this->authorizeOwner($invitation);
        if ($gallery->invitation_id !== $invitation->id) {
            abort(403);
        }

        $this->deleteLocalPublicPhoto($gallery->media_url);
        $gallery->delete();

        return response()->json([
            'status'  => 'success',
            'success' => true,
            'message' => 'Media galeri berhasil dihapus!',
        ]);
    }

    public function saveGift(Request $request, Invitation $invitation): JsonResponse
    {
        $this->authorizeOwner($invitation);

        $type = $request->input('gift_type') ?? $request->input('type') ?? 'bank';
        if ($type === 'physical') {
            $type = 'physical_address';
        }

        $providerName    = $request->input('provider_name') ?? $request->input('bank_name') ?? ($type === 'physical_address' ? 'Kirim Kado' : 'Bank');
        $accountHolder   = $request->input('account_holder') ?? $request->input('account_name');
        $receiverName    = $request->input('receiver_name') ?? $accountHolder;
        $physicalAddress = $request->input('physical_address') ?? $request->input('address');

        $gift = Gift::updateOrCreate(
            ['id' => $request->input('id'), 'invitation_id' => $invitation->id],
            [
                'invitation_id'    => $invitation->id,
                'gift_type'        => $type,
                'provider_name'    => $providerName,
                'account_number'   => $request->input('account_number'),
                'account_holder'   => $accountHolder,
                'physical_address' => $physicalAddress,
                'receiver_name'    => $receiverName,
            ]
        );

        return response()->json([
            'status'  => 'success',
            'success' => true,
            'message' => 'Rekening / alamat kado berhasil disimpan!',
            'gift'    => $gift,
        ]);
    }

    public function deleteGift(Invitation $invitation, Gift $gift): JsonResponse
    {
        $this->authorizeOwner($invitation);
        if ($gift->invitation_id !== $invitation->id) {
            abort(403);
        }
        $gift->delete();

        return response()->json([
            'status'  => 'success',
            'success' => true,
            'message' => 'Data kado berhasil dihapus!',
        ]);
    }

    public function saveGuest(Request $request, Invitation $invitation): JsonResponse
    {
        $this->authorizeOwner($invitation);

        $validated = $request->validate([
            'id'           => ['nullable', 'exists:guests,id'],
            'name'         => ['required', 'string', 'max:150'],
            'phone_number' => ['nullable', 'string', 'max:30'],
            'max_seats'    => ['nullable', 'integer', 'min:1', 'max:20'],
            'category'     => ['nullable', 'string', 'max:50'],
        ]);

        $code = $request->input('code') ?: ('GUEST-' . strtoupper(Str::random(5)));

        $guest = Guest::updateOrCreate(
            ['id' => $validated['id'] ?? null, 'invitation_id' => $invitation->id],
            [
                'invitation_id' => $invitation->id,
                'name'          => $validated['name'],
                'phone_number'  => $validated['phone_number'] ?? $request->input('phone') ?? null,
                'max_seats'     => $validated['max_seats'] ?? 2,
                'category'      => $validated['category'] ?? 'Tamu Umum',
                'code'          => $code,
            ]
        );

        return response()->json([
            'status'     => 'success',
            'success'    => true,
            'message'    => 'Tamu berhasil disimpan!',
            'guest'      => $guest,
            'invite_url' => url('/u/' . $invitation->slug . '?code=' . $guest->code),
        ]);
    }

    public function deleteGuest(Invitation $invitation, Guest $guest): JsonResponse
    {
        $this->authorizeOwner($invitation);
        if ($guest->invitation_id !== $invitation->id) {
            abort(403);
        }
        $guest->delete();

        return response()->json([
            'status'  => 'success',
            'success' => true,
            'message' => 'Tamu berhasil dihapus!',
        ]);
    }

    public function updateWaTemplate(Request $request, Invitation $invitation): JsonResponse
    {
        $this->authorizeOwner($invitation);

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

    public function toggleWishPin(Invitation $invitation, Wish $wish): JsonResponse
    {
        $this->authorizeOwner($invitation);
        if ($wish->invitation_id !== $invitation->id) {
            abort(403);
        }

        $wish->update(['is_pinned' => !$wish->is_pinned]);

        return response()->json([
            'status'    => 'success',
            'success'   => true,
            'message'   => $wish->is_pinned ? 'Ucapan berhasil disematkan di atas!' : 'Sematkan ucapan dilepas.',
            'is_pinned' => $wish->is_pinned,
        ]);
    }

    public function deleteWish(Invitation $invitation, Wish $wish): JsonResponse
    {
        $this->authorizeOwner($invitation);
        if ($wish->invitation_id !== $invitation->id) {
            abort(403);
        }

        $wish->delete();

        return response()->json([
            'status'  => 'success',
            'success' => true,
            'message' => 'Ucapan berhasil dihapus!',
        ]);
    }

    private function authorizeOwner(Invitation $invitation): void
    {
        $user = Auth::user();
        if (! $user || (! $user->isAdmin() && $invitation->user_id !== $user->id)) {
            abort(403, 'Anda tidak memiliki akses ke undangan ini.');
        }
    }
}
