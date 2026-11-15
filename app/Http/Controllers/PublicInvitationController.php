<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\Guest;
use App\Models\Rsvp;
use App\Models\Template;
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
    public function show(Request $request, string $slug): View|RedirectResponse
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

    /**
     * Show live public demo preview for any template.
     * Accessible by guests/visitors without needing an account.
     * Route: GET /demo/{slug}
     */
    public function preview(Request $request, string $slug): View
    {
        $template = Template::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $guestName = $request->query('to') ?: ($request->query('code') ?: 'Tamu Undangan (Demo)');

        // Build standardized demo data contract
        $invitation = new Invitation([
            'title'         => 'The Wedding of Kaesang & Erina',
            'slug'          => $template->slug,
            'status'        => 'published',
            'quote_title'   => 'QS. Ar-Rum: 21',
            'quote_content' => 'Dan di antara tanda-tanda (kebesaran)-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang.',
            'quote_source'  => 'Al-Qur\'an',
            'music_url'     => null,
            'custom_config' => [
                'prewedding_video_url' => 'https://www.youtube.com/watch?v=5qap5aO4i9A',
                'livestream_url'       => 'https://www.youtube.com/watch?v=5qap5aO4i9A',
            ],
        ]);
        $invitation->id = 0;
        $invitation->setRelation('template', $template);

        // Demo Couple (Kaesang & Erina - Royal Javanese Wedding)
        $bride = new \App\Models\BrideGroom([
            'gender'      => 'female',
            'call_name'   => 'Erina',
            'full_name'   => 'Erina Sofia Gudono, B.A., M.P.A.',
            'order_text'  => 'Putri ketiga dari',
            'father_name' => 'Prof. Dr. Gudono, MBA',
            'mother_name' => 'Dra. Sofiatun Gudono, M.Si',
            'instagram'   => 'erinagudono',
            'photo_url'   => null,
            'order_index' => 1,
        ]);
        $groom = new \App\Models\BrideGroom([
            'gender'      => 'male',
            'call_name'   => 'Kaesang',
            'full_name'   => 'Kaesang Pangarep, B.Sc.',
            'order_text'  => 'Putra bungsu dari',
            'father_name' => 'Ir. H. Joko Widodo',
            'mother_name' => 'Hj. Iriana Joko Widodo',
            'instagram'   => 'kaesangp',
            'photo_url'   => null,
            'order_index' => 2,
        ]);
        $couple = collect([$bride, $groom]);

        // Demo Events (Royal Javanese Locations)
        $event1 = new \App\Models\Event([
            'title'            => 'Akad Nikah',
            'event_type'       => 'ceremony',
            'event_date'       => '2026-12-10',
            'start_time'       => '12:30:00',
            'end_time'         => '14:30:00',
            'timezone'         => 'WIB',
            'location_name'    => 'Pendopo Agung Royal Ambarrukmo',
            'location_address' => 'Jl. Laksda Adisucipto No.81, Caturtunggal, Sleman, D.I. Yogyakarta',
            'google_maps_url'  => 'https://maps.google.com',
            'dresscode'        => 'Busana Tradisional Adat Jawa / Putih',
            'is_main_event'    => true,
            'sort_order'       => 1,
        ]);
        $event2 = new \App\Models\Event([
            'title'            => 'Tasyakuran & Resepsi',
            'event_type'       => 'reception',
            'event_date'       => '2026-12-11',
            'start_time'       => '09:30:00',
            'end_time'         => '13:00:00',
            'timezone'         => 'WIB',
            'location_name'    => 'Pura Mangkunegaran',
            'location_address' => 'Jl. Ronggowarsito No.83, Keprabon, Banjarsari, Kota Surakarta',
            'google_maps_url'  => 'https://maps.google.com',
            'dresscode'        => 'Batik / Formal Adat Tradisional',
            'is_main_event'    => false,
            'sort_order'       => 2,
        ]);
        $events = collect([$event1, $event2]);

        // Demo Stories
        $stories = collect([
            new \App\Models\LoveStory(['year_date' => '2021', 'title' => 'Awal Perkenalan', 'story' => 'Pertemuan yang sederhana berawal dari ketertarikan pada dedikasi dan visi hidup yang sejalan.', 'sort_order' => 1]),
            new \App\Models\LoveStory(['year_date' => '2022', 'title' => 'Menjalin Kedekatan', 'story' => 'Bersama-sama saling mendukung, berbagi kebahagiaan, dan mengenal keluarga besar.', 'sort_order' => 2]),
            new \App\Models\LoveStory(['year_date' => '2022', 'title' => 'Lamaran Resmi', 'story' => 'Mengikat janji suci dan memohon restu kedua orang tua tercinta di Yogyakarta.', 'sort_order' => 3]),
            new \App\Models\LoveStory(['year_date' => '2022', 'title' => 'Hari Bahagia', 'story' => 'Penyatuan cinta dalam balutan adat agung Jawa di hadapan keluarga dan kerabat terkasih.', 'sort_order' => 4]),
        ]);

        // Demo Galleries
        $baseTpl = file_exists(public_path("templates/{$template->slug}/gallery-1.jpg"))
            ? $template->slug
            : 'asmaraloka';

        $galleries = collect([
            new \App\Models\Gallery(['media_url' => asset("templates/{$baseTpl}/prewedding-desktop.jpg"), 'caption' => 'Prewedding Kaesang & Erina', 'sort_order' => 1]),
            new \App\Models\Gallery(['media_url' => asset("templates/{$baseTpl}/gallery-1.jpg"), 'caption' => 'Prewedding Royal Garden', 'sort_order' => 2]),
            new \App\Models\Gallery(['media_url' => asset("templates/{$baseTpl}/gallery-2.jpg"), 'caption' => 'Pendopo Agung Kasultanan', 'sort_order' => 3]),
            new \App\Models\Gallery(['media_url' => asset("templates/{$baseTpl}/gallery-3.jpg"), 'caption' => 'Anggun Busana Tradisional', 'sort_order' => 4]),
            new \App\Models\Gallery(['media_url' => asset("templates/{$baseTpl}/gallery-4.jpg"), 'caption' => 'Wibawa Busana Beskap Jawi', 'sort_order' => 5]),
        ]);

        // Demo Gifts
        $gifts = collect([
            new \App\Models\Gift(['gift_type' => 'bank', 'provider_name' => 'BCA', 'account_number' => '1234567890', 'account_holder' => 'Kaesang Pangarep']),
            new \App\Models\Gift(['gift_type' => 'bank', 'provider_name' => 'Bank Mandiri', 'account_number' => '9876543210123', 'account_holder' => 'Erina Sofia Gudono']),
        ]);

        // Demo Guest
        $guest = new \App\Models\Guest(['name' => $guestName, 'code' => 'DEMO-PREVIEW', 'max_seats' => 2]);

        // Demo Wishes
        $wishes = collect([
            new \App\Models\Wish(['sender_name' => 'Bpk. Pratikno & Keluarga', 'message' => 'Selamat untuk Mas Kaesang dan Mbak Erina. Semoga menjadi keluarga yang sakinah, mawaddah, warahmah serta senantiasa dilimpahi keberkahan.', 'is_approved' => true, 'is_pinned' => true]),
            new \App\Models\Wish(['sender_name' => 'Raffi & Nagita', 'message' => 'Selamat berbahagia Mas Kaesang dan Mbak Erina! Bahagia langgeng sampai kakek nenek!', 'is_approved' => true, 'is_pinned' => false]),
        ]);

        $isDemo = true;
        $templateSlug = $template->slug;

        return view("templates.{$templateSlug}.index", compact(
            'invitation',
            'template',
            'couple',
            'events',
            'stories',
            'galleries',
            'gifts',
            'guest',
            'wishes',
            'isDemo',
        ));
    }

    /**
     * Simulated RSVP for template demo preview.
     */
    public function demoRsvp(Request $request, string $slug): JsonResponse
    {
        return response()->json([
            'status'  => 'success',
            'success' => true,
            'message' => 'Konfirmasi kehadiran demo berhasil disimulasikan!',
        ]);
    }

    /**
     * Simulated Wish for template demo preview.
     */
    public function demoWish(Request $request, string $slug): JsonResponse
    {
        $validated = $request->validate([
            'sender_name' => ['required', 'string', 'max:100'],
            'message'     => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        return response()->json([
            'status'  => 'success',
            'success' => true,
            'message' => 'Doa restu demo berhasil disimulasikan!',
            'wish'    => [
                'name'    => e($validated['sender_name']),
                'message' => e($validated['message']),
            ],
        ]);
    }
}
