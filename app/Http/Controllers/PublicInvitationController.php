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
        $isDemo = false;

        return view("templates.{$templateSlug}.index", compact(
            'invitation',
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
        $isKhitanan = str_starts_with($template->slug, 'khitanan');

        if ($isKhitanan) {
            $isKhitanan2 = $template->slug === 'khitanan-2';
            $coverFile = $isKhitanan2 ? 'templates/khitanan-2/cover-desktop.svg' : 'templates/khitanan-1/cover-desktop.jpg';
            $portraitFile = $isKhitanan2 ? 'templates/khitanan-2/child-portrait.svg' : 'templates/khitanan-1/child-portrait.jpg';
            $musicFile = $isKhitanan2 ? 'templates/khitanan-2/bg-sound.mp3' : 'templates/khitanan-1/bg-sound.mp3';

            $invitation = new Invitation([
                'title'         => $isKhitanan2 ? 'Walimatul Khitan Ananda Danish' : 'Walimatul Khitan Ananda Rayyan',
                'slug'          => $template->slug,
                'status'        => 'published',
                'cover_photo'   => asset($coverFile),
                'quote_title'   => $isKhitanan2 ? 'Doa Tasyakuran Khitan' : 'Doa Anak Sholeh',
                'quote_content' => $isKhitanan2
                    ? 'Ya Allah, anugerahkanlah kepada putra kami keberanian, keteguhan iman, kesehatan paripurna, serta hati yang senantiasa mencintai Al-Qur\'an dan berbakti kepada kedua orang tuanya.'
                    : 'Ya Allah, muliakanlah ananda kami dalam ketaatan kepada-Mu, jadikanlah ia anak yang sholeh, berbakti kepada kedua orang tua, cerdas akalnya, serta membawa keberkahan bagi agama, nusa, dan bangsa.',
                'quote_source'  => 'Doa Orang Tua',
                'music_url'     => asset($musicFile),
                'custom_config' => [
                    'prewedding_video_url' => null,
                    'livestream_url'       => null,
                ],
            ]);
            $invitation->id = 0;
            $invitation->setRelation('template', $template);

            $child = new \App\Models\BrideGroom([
                'gender'      => 'male',
                'call_name'   => $isKhitanan2 ? 'Danish' : 'Rayyan',
                'full_name'   => $isKhitanan2 ? 'Danish Farhan Al-Ghifari' : 'Ahmad Rayyan Al-Fatih',
                'order_text'  => $isKhitanan2 ? 'Putra kedua dari' : 'Putra pertama dari',
                'father_name' => $isKhitanan2 ? 'Bpk. Ir. Rizky Darmawan' : 'Bpk. H. Hendra Pratama',
                'mother_name' => $isKhitanan2 ? 'Ibu dr. Nabila Putri' : 'Ibu Hj. Siti Aminah',
                'instagram'   => null,
                'photo_url'   => asset($portraitFile),
                'order_index' => 1,
            ]);
            $couple = collect([$child]);

            $events = collect([
                new \App\Models\Event([
                    'title'            => $isKhitanan2 ? 'Pembacaan Doa & Walimatul Khitan' : 'Walimatul Khitan & Doa Syukur',
                    'event_type'       => 'ceremony',
                    'event_date'       => $isKhitanan2 ? '2026-12-27' : '2026-12-20',
                    'start_time'       => $isKhitanan2 ? '09:30:00' : '09:00:00',
                    'end_time'         => '11:30:00',
                    'timezone'         => 'WIB',
                    'location_name'    => $isKhitanan2 ? 'Aula Masjid Agung Al-Azhar' : 'Masjid Raya Al-Ikhlas & Kediaman',
                    'location_address' => $isKhitanan2 ? 'Jl. Sisingamangaraja, Kebayoran Baru, Jakarta Selatan' : 'Jl. Taman Cempaka No. 18, Menteng, Jakarta Pusat',
                    'google_maps_url'  => 'https://maps.google.com',
                    'dresscode'        => $isKhitanan2 ? 'Nuansa Navy, Putih atau Biru Muda' : 'Busana Muslim / Sopan & Rapi',
                    'is_main_event'    => true,
                    'sort_order'       => 1,
                ]),
                new \App\Models\Event([
                    'title'            => 'Ramah Tamah & Santap Siang',
                    'event_type'       => 'reception',
                    'event_date'       => $isKhitanan2 ? '2026-12-27' : '2026-12-20',
                    'start_time'       => '11:30:00',
                    'end_time'         => '14:30:00',
                    'timezone'         => 'WIB',
                    'location_name'    => $isKhitanan2 ? 'Ruang Pertemuan Sapphire' : 'Pendopo Tamu Kediaman Keluarga',
                    'location_address' => $isKhitanan2 ? 'Jl. Sisingamangaraja, Kebayoran Baru, Jakarta Selatan' : 'Jl. Taman Cempaka No. 18, Menteng, Jakarta Pusat',
                    'google_maps_url'  => 'https://maps.google.com',
                    'dresscode'        => $isKhitanan2 ? 'Formal Rapi' : 'Bebas Rapi / Nuansa Hijau & Krem',
                    'is_main_event'    => false,
                    'sort_order'       => 2,
                ]),
            ]);

            $stories = collect([
                new \App\Models\LoveStory(['year_date' => '2018', 'title' => 'Lahir ke Dunia', 'story' => 'Kelahiran ananda menjadi pelita kebahagiaan dan rasa syukur tak terhingga bagi seluruh keluarga.', 'sort_order' => 1]),
                new \App\Models\LoveStory(['year_date' => '2022', 'title' => 'Langkah Awal Mengaji', 'story' => 'Mulai bersemangat menghafal surat-surat pendek serta belajar adab dan doa harian.', 'sort_order' => 2]),
                new \App\Models\LoveStory(['year_date' => '2026', 'title' => 'Menunaikan Sunnah Khitan', 'story' => 'Dengan penuh keberanian dan syukur, ananda melangkah menuju masa aqil baligh yang mandiri dan bertakwa.', 'sort_order' => 3]),
            ]);

            $galleries = collect([
                new \App\Models\Gallery(['media_url' => asset($portraitFile), 'caption' => 'Potret Ananda ' . ($isKhitanan2 ? 'Danish Farhan Al-Ghifari' : 'Ahmad Rayyan Al-Fatih'), 'sort_order' => 1]),
                new \App\Models\Gallery(['media_url' => asset($coverFile), 'caption' => 'Suasana Hangat Syukuran Keluarga', 'sort_order' => 2]),
            ]);

            $gifts = collect([
                new \App\Models\Gift(['gift_type' => 'bank', 'provider_name' => 'Bank Syariah Indonesia (BSI)', 'account_number' => $isKhitanan2 ? '7987654321' : '7123456789', 'account_holder' => $isKhitanan2 ? 'Rizky Darmawan' : 'Hendra Pratama']),
                new \App\Models\Gift(['gift_type' => 'bank', 'provider_name' => 'BCA Syariah', 'account_number' => $isKhitanan2 ? '0055443322' : '0098765432', 'account_holder' => $isKhitanan2 ? 'Nabila Putri' : 'Siti Aminah']),
            ]);

            $guest = new \App\Models\Guest(['name' => $guestName, 'code' => 'DEMO-PREVIEW', 'max_seats' => 2]);

            $callDisplay = $isKhitanan2 ? 'Danish' : 'Rayyan';
            $wishes = collect([
                new \App\Models\Wish(['sender_name' => 'Ustadz Ahmad Fauzan & Keluarga', 'message' => "Barakallahu fiikum untuk Ananda {$callDisplay}. Semoga lekas pulih, semakin semangat menuntut ilmu, dan menjadi anak sholeh kebanggaan orang tua.", 'is_approved' => true, 'is_pinned' => true]),
                new \App\Models\Wish(['sender_name' => 'Keluarga Besar H. Ridwan', 'message' => "Selamat atas khitanannya Ananda {$callDisplay}! Semoga tumbuh sehat, cerdas, dan senantiasa dalam lindungan Allah SWT.", 'is_approved' => true, 'is_pinned' => false]),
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

        // Build standardized demo data contract (Wedding default)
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
