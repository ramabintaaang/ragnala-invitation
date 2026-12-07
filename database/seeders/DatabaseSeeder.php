<?php

namespace Database\Seeders;

use App\Models\TemplateCategory;
use App\Models\Template;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Admin User ───────────────────────────────────────────────────────
        $admin = User::firstOrCreate(
            ['email' => 'admin@ragnala.com'],
            [
                'name'     => 'Admin Invitation by Ragnala',
                'password' => Hash::make('password'),
                'role'     => 'admin',
                'status'   => 'active',
            ]
        );

        // ─── Demo Customer ────────────────────────────────────────────────────
        $customer = User::firstOrCreate(
            ['email' => 'demo@ragnala.com'],
            [
                'name'              => 'Demo Pelanggan',
                'password'          => Hash::make('password'),
                'role'              => 'customer',
                'status'            => 'active',
                'email_verified_at' => now(),
            ]
        );

        // Create wallet for demo customer
        Wallet::firstOrCreate(
            ['user_id' => $customer->id],
            ['balance' => 500000.00]
        );

        // ─── Template Categories (2-Level Hierarchy) ──────────────────────────
        $catWeddingParent = TemplateCategory::firstOrCreate(
            ['slug' => 'wedding'],
            [
                'parent_id'   => null,
                'name'        => 'Wedding',
                'description' => 'Koleksi undangan pernikahan digital dengan berbagai tema adat, premium, hingga modern minimalis.',
                'sort_order'  => 1,
                'is_active'   => true,
            ]
        );

        $catSyukuranParent = TemplateCategory::firstOrCreate(
            ['slug' => 'syukuran'],
            [
                'parent_id'   => null,
                'name'        => 'Syukuran & Walimah',
                'description' => 'Koleksi undangan acara syukuran keluarga seperti walimatul khitan, aqiqah, dan tasyakuran lainnya.',
                'sort_order'  => 2,
                'is_active'   => true,
            ]
        );

        $catAdat = TemplateCategory::firstOrCreate(
            ['slug' => 'wedding-adat'],
            [
                'parent_id'   => $catWeddingParent->id,
                'name'        => 'Adat & Budaya Nusantara',
                'description' => 'Undangan pernikahan bernuansa adat Jawa, keraton, wayang, dan budaya Nusantara.',
                'sort_order'  => 1,
                'is_active'   => true,
            ]
        );

        $catLuxury = TemplateCategory::firstOrCreate(
            ['slug' => 'luxury'],
            [
                'parent_id'   => $catWeddingParent->id,
                'name'        => 'Luxury & Premium',
                'description' => 'Seri template undangan pernikahan flagship dan paling mewah dengan fitur terlengkap.',
                'sort_order'  => 2,
                'is_active'   => true,
            ]
        );

        $catWedding2 = TemplateCategory::firstOrCreate(
            ['slug' => 'wedding-modern'],
            [
                'parent_id'   => $catWeddingParent->id,
                'name'        => 'Modern & Minimalis',
                'description' => 'Template dengan desain modern dan minimalis.',
                'sort_order'  => 3,
                'is_active'   => true,
            ]
        );

        // ─── Templates ────────────────────────────────────────────────────────
        // Flagship Luxury Template: Asmaraloka
        Template::firstOrCreate(
            ['slug' => 'asmaraloka'],
            [
                'category_id'       => $catAdat->id,
                'name'              => 'Asmaraloka',
                'price'             => 99000.00,
                'active_days'       => 365,
                'description'       => 'Template pernikahan flagship seri Luxury bernuansa botanical anggun, gerbang pernikahan megah, dan fitur multimedia dokumentasi terlengkap.',
                'version'           => '1.0.0',
                'is_active'         => true,
                'is_premium'        => true,
                'supported_modules' => ['bride_groom', 'events', 'love_story', 'gallery', 'gifts', 'guests', 'rsvp', 'wishes', 'music', 'video'],
                'default_config'    => [
                    'primary_color'   => '#8e8f51',
                    'secondary_color' => '#cfaa64',
                    'font_heading'    => 'Hatolie',
                    'font_body'       => 'Cambo',
                    'show_countdown'  => true,
                    'show_live_stream' => true,
                ],
                'thumbnail_url'     => '/templates/asmaraloka/thumbnail-motion.webp',
            ]
        );

        // Flagship Luxury Template: Renjana (Botanical Romance)
        Template::firstOrCreate(
            ['slug' => 'renjana'],
            [
                'category_id'       => $catLuxury->id,
                'name'              => 'Renjana',
                'price'             => 99000.00,
                'active_days'       => 365,
                'description'       => 'Template pernikahan seri Luxury bertema enchanted botanical garden dengan video pembuka gerbang istana (motion looping), nuansa emerald sage, tipografi klasik BodegaScript & Bauer Bodoni, serta alunan melodi romantis.',
                'version'           => '1.0.0',
                'is_active'         => true,
                'is_premium'        => true,
                'supported_modules' => ['bride_groom', 'events', 'love_story', 'gallery', 'gifts', 'guests', 'rsvp', 'wishes', 'music', 'video'],
                'default_config'    => [
                    'primary_color'   => '#1f6d71',
                    'secondary_color' => '#5f726d',
                    'font_heading'    => 'BauerBodoni',
                    'font_body'       => 'Cormorant Upright',
                    'show_countdown'  => true,
                    'show_live_stream' => true,
                ],
            ]
        );

        // Flagship Luxury Template: Nilanjana (Classical Dusty Blue Serenity)
        Template::firstOrCreate(
            ['slug' => 'nilanjana'],
            [
                'category_id'       => $catLuxury->id,
                'name'              => 'Nilanjana',
                'price'             => 99000.00,
                'active_days'       => 365,
                'description'       => 'Template pernikahan flagship seri Luxury bernuansa dusty blue serenity & classical botanical romance, ornamen air mancur klasik, bingkai lengkung agung, kepakan kupu-kupu bermekaran, tipografi AstonScript & Bodoni, serta alunan melodi romantis.',
                'version'           => '1.0.0',
                'is_active'         => true,
                'is_premium'        => true,
                'supported_modules' => ['bride_groom', 'events', 'love_story', 'gallery', 'gifts', 'guests', 'rsvp', 'wishes', 'music', 'video'],
                'default_config'    => [
                    'primary_color'   => '#687e96',
                    'secondary_color' => '#9db2c6',
                    'accent_color'    => '#ffebca',
                    'bg_cream'        => '#fff8ed',
                    'font_heading'    => 'AstonScript',
                    'font_body'       => 'Cormorant Upright',
                    'show_countdown'  => true,
                    'show_live_stream' => true,
                ],
                'thumbnail_url'     => '/templates/nilanjana/thumbnail-video.jpg',
            ]
        );

        // Flagship Heritage Royal Template: Arunika (Burgundy, Gold, & Wayang Rama-Shinta)
        Template::firstOrCreate(
            ['slug' => 'arunika'],
            [
                'category_id'       => $catAdat->id,
                'name'              => 'Arunika',
                'price'             => 99000.00,
                'active_days'       => 365,
                'description'       => 'Template pernikahan flagship seri Heritage Royal bernuansa merah marun burgundy megah (#934b60) berpadu aksen emas (#e0af34) dan ivory lembut (#fff8ed). Menghadirkan romansa klasik pewayangan Rama & Shinta, gunungan animated, kelopak bunga berjatuhan, bingkai ukiran klasik, dan musik latar syahdu.',
                'version'           => '1.0.0',
                'is_active'         => true,
                'is_premium'        => true,
                'supported_modules' => ['bride_groom', 'events', 'love_story', 'gallery', 'gifts', 'guests', 'rsvp', 'wishes', 'music', 'video'],
                'default_config'    => [
                    'primary_color'   => '#934b60',
                    'secondary_color' => '#e0af34',
                    'accent_sage'     => '#5f726d',
                    'bg_cream'        => '#fff8ed',
                    'font_heading'    => 'BickhamScript',
                    'font_body'       => 'Lora',
                    'show_countdown'  => true,
                    'show_live_stream' => true,
                ],
                'thumbnail_url'     => '/templates/arunika/pattern.jpg',
            ]
        );

        // Flagship Symphony Romance Template: Gitasmara (Classical Piano, Violin, & Vintage Rose)
        Template::firstOrCreate(
            ['slug' => 'gitasmara'],
            [
                'category_id'       => $catLuxury->id,
                'name'              => 'Gitasmara',
                'price'             => 99000.00,
                'active_days'       => 365,
                'description'       => 'Template pernikahan flagship seri Symphony of Romance terinspirasi dari keanggunan resital musik klasik, grand piano antik, biola, kupu-kupu bermekaran, dan mawar vintage bernuansa dusty rose blush (#954557). Menghadirkan alunan musik instrumental klasik syahdu, tipografi Bauer Bodoni & Bickham Script, serta editorial split-screen desktop yang memukau.',
                'version'           => '1.0.0',
                'is_active'         => true,
                'is_premium'        => true,
                'supported_modules' => ['bride_groom', 'events', 'love_story', 'gallery', 'gifts', 'guests', 'rsvp', 'wishes', 'music', 'video'],
                'default_config'    => [
                    'primary_color'    => '#954557',
                    'secondary_color'  => '#b86277',
                    'accent_rose_gold' => '#d8a48f',
                    'bg_blush'         => '#f9f3f2',
                    'font_heading'     => 'BauerBodoni',
                    'font_body'        => 'Outfit',
                    'show_countdown'   => true,
                    'show_live_stream' => true,
                ],
                'thumbnail_url'     => '/templates/gitasmara/cover-piano.png',
            ]
        );

        $catKhitanan = TemplateCategory::firstOrCreate(
            ['slug' => 'khitanan'],
            [
                'parent_id'   => $catSyukuranParent->id,
                'name'        => 'Khitanan',
                'description' => 'Koleksi undangan digital tasyakuran & walimatul khitan Islami',
                'sort_order'  => 1,
                'is_active'   => true,
            ]
        );

        TemplateCategory::firstOrCreate(
            ['slug' => 'aqiqah'],
            [
                'parent_id'   => $catSyukuranParent->id,
                'name'        => 'Aqiqah & Kelahiran',
                'description' => 'Koleksi undangan tasyakuran aqiqah dan kelahiran buah hati.',
                'sort_order'  => 2,
                'is_active'   => true,
            ]
        );

        // Flagship Khitanan Template: Khitanan 1 (Emerald Sanctuary & Gold Nusantara)
        Template::firstOrCreate(
            ['slug' => 'khitanan-1'],
            [
                'category_id'       => $catKhitanan->id,
                'name'              => 'Khitanan 1',
                'price'             => 89000.00,
                'active_days'       => 365,
                'description'       => 'Template undangan Walimatul Khitan bernuansa hijau zamrud (Emerald Sanctuary) berpadu emas (#D4A84B) & ivory hangat (#FBF7EE), dilengkapi ornamen lentera Islami, doa anak sholeh, Split-Screen Desktop, Studio Kreasi, dan Photobooth.',
                'version'           => '1.0.0',
                'is_active'         => true,
                'is_premium'        => true,
                'supported_modules' => ['bride_groom', 'events', 'love_story', 'gallery', 'gifts', 'guests', 'rsvp', 'wishes', 'music', 'video'],
                'default_config'    => [
                    'landing_category' => 'khitanan',
                    'category_label'   => 'Khitanan & Walimah',
                    'series'           => 'Islamic Nusantara Heritage',
                    'tag'              => 'Khitanan Zamrud Emas',
                    'primary_color'    => '#0B4F3F',
                    'secondary_color'  => '#D4A84B',
                    'bg_cream'         => '#FBF7EE',
                    'cover'            => '/images/templates/covers/khitanan-1.svg',
                    'features'         => ['Split-Screen Desktop', 'Doa Walimatul Khitan', 'Studio Kreasi', 'Photobooth Acara'],
                    'font_heading'     => 'Cormorant Garamond',
                    'font_body'        => 'Plus Jakarta Sans',
                    'show_countdown'   => true,
                    'show_live_stream' => true,
                ],
                'thumbnail_url'     => '/images/templates/covers/khitanan-1.svg',
            ]
        );

        // Flagship Khitanan Template: Khitanan 2 (Royal Sapphire Sanctuary & Champagne Gold)
        Template::firstOrCreate(
            ['slug' => 'khitanan-2'],
            [
                'category_id'       => $catKhitanan->id,
                'name'              => 'Khitanan 2',
                'price'             => 89000.00,
                'active_days'       => 365,
                'description'       => 'Template undangan Walimatul Khitan bernuansa Royal Sapphire (#122645) berpadu champagne gold (#D4A553) & sky ivory (#F6F9FC), dilengkapi ornamen bintang segi delapan Islami, doa khitan, Split-Screen Desktop, Studio Kreasi, dan Photobooth.',
                'version'           => '1.0.0',
                'is_active'         => true,
                'is_premium'        => true,
                'supported_modules' => ['bride_groom', 'events', 'love_story', 'gallery', 'gifts', 'guests', 'rsvp', 'wishes', 'music', 'video'],
                'default_config'    => [
                    'landing_category' => 'khitanan',
                    'category_label'   => 'Khitanan & Walimah',
                    'series'           => 'Seri Lentera Langit',
                    'tag'              => 'Royal Sapphire Gold',
                    'primary_color'    => '#122645',
                    'secondary_color'  => '#D4A553',
                    'bg_cream'         => '#F6F9FC',
                    'cover'            => '/images/templates/covers/khitanan-2.svg',
                    'features'         => ['Split-Screen Desktop', 'Sapphire Arch Gallery', 'Studio Kreasi', 'Photobooth Acara'],
                    'font_heading'     => 'Cinzel',
                    'font_body'        => 'Plus Jakarta Sans',
                    'show_countdown'   => true,
                    'show_live_stream' => true,
                ],
                'thumbnail_url'     => '/images/templates/covers/khitanan-2.svg',
            ]
        );

        Template::firstOrCreate(
            ['slug' => 'elegant-ivory'],
            [
                'category_id'       => $catWedding2->id,
                'name'              => 'Elegant Ivory',
                'price'             => 95000.00,
                'active_days'       => 365,
                'description'       => 'Template minimalis modern dengan palet warna ivory dan hitam. Cocok untuk pasangan yang menyukai estetika bersih.',
                'version'           => '1.0.0',
                'is_active'         => true,
                'is_premium'        => true,
                'supported_modules' => ['bride_groom', 'events', 'love_story', 'gallery', 'gifts', 'guests', 'rsvp', 'wishes', 'music'],
                'default_config'    => [
                    'primary_color'   => '#1A1A1A',
                    'secondary_color' => '#F5F0E8',
                    'font_heading'    => 'Playfair Display',
                    'font_body'       => 'Lato',
                    'show_countdown'  => true,
                    'show_live_stream' => false,
                ],
                'thumbnail_url'     => null,
            ]
        );

        // ─── Demo Customer Invitation (Kaesang & Erina using Asmaraloka Flagship Template) ──
        $tplAsmaraloka = Template::where('slug', 'asmaraloka')->first();
        if ($tplAsmaraloka) {
            $invitation = \App\Models\Invitation::firstOrCreate(
                ['slug' => 'kaesang-erina'],
                [
                    'user_id'       => $customer->id,
                    'template_id'   => $tplAsmaraloka->id,
                    'title'         => 'The Wedding of Kaesang & Erina',
                    'status'        => 'published',
                    'price_paid'    => 99000.00,
                    'purchased_at'  => now(),
                    'expires_at'    => now()->addYear(),
                    'cover_photo'   => '/templates/asmaraloka/prewedding-desktop.jpg',
                    'quote_title'   => 'QS. Ar-Rum: 21',
                    'quote_content' => 'Dan di antara tanda-tanda (kebesaran)-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang.',
                    'quote_source'  => 'Al-Qur\'an',
                ]
            );

            // Mempelai (Couple)
            \App\Models\BrideGroom::updateOrCreate(
                ['invitation_id' => $invitation->id, 'gender' => 'female'],
                [
                    'call_name'   => 'Erina',
                    'full_name'   => 'Erina Sofia Gudono, B.Sc., M.P.A.',
                    'order_text'  => 'Putri Ketiga dari',
                    'father_name' => 'Alm. Prof. Dr. Gudono, MBA.',
                    'mother_name' => 'Dra. Sofiatun Gudono, M.Si.',
                    'instagram'   => 'erinasofia',
                    'order_index' => 1,
                ]
            );

            \App\Models\BrideGroom::updateOrCreate(
                ['invitation_id' => $invitation->id, 'gender' => 'male'],
                [
                    'call_name'   => 'Kaesang',
                    'full_name'   => 'Kaesang Pangarep, B.Sc.',
                    'order_text'  => 'Putra Ketiga dari',
                    'father_name' => 'Ir. H. Joko Widodo',
                    'mother_name' => 'Hj. Iriana Joko Widodo',
                    'instagram'   => 'kaesangp',
                    'order_index' => 2,
                ]
            );

            // Events
            \App\Models\Event::updateOrCreate(
                ['invitation_id' => $invitation->id, 'title' => 'Akad Nikah'],
                [
                    'event_type'       => 'ceremony',
                    'event_date'       => '2026-12-20',
                    'start_time'       => '09:00:00',
                    'end_time'         => '10:00:00',
                    'timezone'         => 'WIB',
                    'location_name'    => 'Park Hyatt Jakarta',
                    'location_address' => 'Jl. Kebon Sirih No.17-19, Kb. Sirih, Kec. Menteng, Jakarta Pusat',
                    'google_maps_url'  => 'https://maps.google.com',
                    'dresscode'        => 'Nuansa Putih / Tradisional',
                    'is_main_event'    => true,
                    'sort_order'       => 1,
                ]
            );

            \App\Models\Event::updateOrCreate(
                ['invitation_id' => $invitation->id, 'title' => 'Resepsi Pernikahan'],
                [
                    'event_type'       => 'reception',
                    'event_date'       => '2026-12-20',
                    'start_time'       => '11:00:00',
                    'end_time'         => '13:00:00',
                    'timezone'         => 'WIB',
                    'location_name'    => 'Park Hyatt Jakarta',
                    'location_address' => 'Jl. Kebon Sirih No.17-19, Kb. Sirih, Kec. Menteng, Jakarta Pusat',
                    'google_maps_url'  => 'https://maps.google.com',
                    'dresscode'        => 'Batik / Formal Nuansa Earth Tone',
                    'is_main_event'    => false,
                    'sort_order'       => 2,
                ]
            );

            // Love Stories (Invitato Exact)
            \App\Models\LoveStory::where('invitation_id', $invitation->id)->delete();
            $demoStories = [
                ['year_date' => '2022', 'title' => 'First Met', 'story' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'sort_order' => 1],
                ['year_date' => '2022', 'title' => 'First Date', 'story' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'sort_order' => 2],
                ['year_date' => '2025', 'title' => 'Engagement', 'story' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'sort_order' => 3],
                ['year_date' => '2026', 'title' => 'Wedding', 'story' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'sort_order' => 4],
            ];
            foreach ($demoStories as $s) {
                \App\Models\LoveStory::create(array_merge(['invitation_id' => $invitation->id], $s));
            }

            // Gifts
            \App\Models\Gift::firstOrCreate(
                ['invitation_id' => $invitation->id, 'provider_name' => 'BCA'],
                [
                    'gift_type'      => 'bank',
                    'account_number' => '1234567890',
                    'account_holder' => 'Abyan Pradipta',
                ]
            );

            \App\Models\Gift::firstOrCreate(
                ['invitation_id' => $invitation->id, 'provider_name' => 'Bank Mandiri'],
                [
                    'gift_type'      => 'bank',
                    'account_number' => '9876543210123',
                    'account_holder' => 'Sekar Ayu Ningrum',
                ]
            );

            // Dummy Guest matching referensi user (?code=DUMMY-P0001)
            \App\Models\Guest::firstOrCreate(
                ['invitation_id' => $invitation->id, 'code' => 'DUMMY-P0001'],
                [
                    'name'      => 'Bpk. Budi Santoso & Rekan',
                    'max_seats' => 2,
                ]
            );

            // Wishes
            \App\Models\Wish::firstOrCreate(
                ['invitation_id' => $invitation->id, 'sender_name' => 'Dimas & Keluarga'],
                [
                    'message'     => 'Barakallahu lakuma wa baraka alaikuma wa jama\'a bainakuma fii khoir. Selamat berbahagia Kaesang & Erina!',
                    'is_approved' => true,
                ]
            );

            \App\Models\Wish::firstOrCreate(
                ['invitation_id' => $invitation->id, 'sender_name' => 'Sarah Amalia'],
                [
                    'message'     => 'MasyaAllah, lancar sampai hari H ya Sekar & Mas Aby! Semoga menjadi keluarga yang sakinah, mawaddah, warahmah.',
                    'is_approved' => true,
                ]
            );
        }
    }
}
