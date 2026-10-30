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
            ['email' => 'admin@berkahbahagia.id'],
            [
                'name'     => 'Admin Berkah Bahagia',
                'password' => Hash::make('password'),
                'role'     => 'admin',
                'status'   => 'active',
            ]
        );

        // ─── Demo Customer ────────────────────────────────────────────────────
        $customer = User::firstOrCreate(
            ['email' => 'demo@berkahbahagia.id'],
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

        // ─── Template Categories ──────────────────────────────────────────────
        $catWedding = TemplateCategory::firstOrCreate(
            ['slug' => 'wedding'],
            ['name' => 'Pernikahan', 'description' => 'Template undangan pernikahan elegan dan romantis.']
        );

        $catWedding2 = TemplateCategory::firstOrCreate(
            ['slug' => 'wedding-modern'],
            ['name' => 'Pernikahan Modern', 'description' => 'Template dengan desain modern dan minimalis.']
        );

        // ─── Templates ────────────────────────────────────────────────────────
        Template::firstOrCreate(
            ['slug' => 'sekar-aby'],
            [
                'category_id'       => $catWedding->id,
                'name'              => 'Sekar & Aby',
                'price'             => 75000.00,
                'active_days'       => 365,
                'description'       => 'Template pernikahan mewah dengan sentuhan bunga magnolia. Elegan, romantis, dan memukau.',
                'version'           => '1.0.0',
                'is_active'         => true,
                'is_premium'        => false,
                'supported_modules' => ['bride_groom', 'events', 'love_story', 'gallery', 'gifts', 'guests', 'rsvp', 'wishes', 'music'],
                'default_config'    => [
                    'primary_color'   => '#8B7355',
                    'secondary_color' => '#D4C4A0',
                    'font_heading'    => 'Cormorant Garamond',
                    'font_body'       => 'Montserrat',
                    'show_countdown'  => true,
                    'show_live_stream' => false,
                ],
                'thumbnail_url'     => null,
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

        // ─── Demo Invitation (Sekar & Aby Live Preview) ──────────────────────
        $tplSekarAby = Template::where('slug', 'sekar-aby')->first();
        if ($tplSekarAby) {
            $invitation = \App\Models\Invitation::firstOrCreate(
                ['slug' => 'sekar-aby'],
                [
                    'user_id'       => $customer->id,
                    'template_id'   => $tplSekarAby->id,
                    'title'         => 'The Wedding of Sekar & Aby',
                    'status'        => 'published',
                    'price_paid'    => 75000.00,
                    'purchased_at'  => now(),
                    'expires_at'    => now()->addYear(),
                    'quote_title'   => 'QS. Ar-Rum: 21',
                    'quote_content' => 'Dan di antara tanda-tanda (kebesaran)-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang.',
                    'quote_source'  => 'Al-Qur\'an',
                ]
            );

            // Mempelai (Couple)
            \App\Models\BrideGroom::firstOrCreate(
                ['invitation_id' => $invitation->id, 'gender' => 'male'],
                [
                    'call_name'   => 'Aby',
                    'full_name'   => 'Abyan Pradipta, S.Kom.',
                    'order_text'  => 'Putra Pertama dari',
                    'father_name' => 'Bambang Sudarmono',
                    'mother_name' => 'Sri Wahyuni',
                    'instagram'   => 'abyan.pradipta',
                    'order_index' => 1,
                ]
            );

            \App\Models\BrideGroom::firstOrCreate(
                ['invitation_id' => $invitation->id, 'gender' => 'female'],
                [
                    'call_name'   => 'Sekar',
                    'full_name'   => 'Sekar Ayu Ningrum, S.Ds.',
                    'order_text'  => 'Putri Kedua dari',
                    'father_name' => 'Hartono Kusuma',
                    'mother_name' => 'Endang Lestari',
                    'instagram'   => 'sekar.ayuningrum',
                    'order_index' => 2,
                ]
            );

            // Events
            \App\Models\Event::firstOrCreate(
                ['invitation_id' => $invitation->id, 'title' => 'Akad Nikah'],
                [
                    'event_type'       => 'ceremony',
                    'event_date'       => now()->addMonths(2)->format('Y-m-d'),
                    'start_time'       => '08:00:00',
                    'end_time'         => '10:00:00',
                    'timezone'         => 'WIB',
                    'location_name'    => 'Masjid Agung Jawa Tengah',
                    'location_address' => 'Jl. Gajah Raya, Sambirejo, Kec. Gayamsari, Kota Semarang',
                    'google_maps_url'  => 'https://maps.google.com',
                    'dresscode'        => 'Nuansa Putih / Tradisional',
                    'is_main_event'    => true,
                    'sort_order'       => 1,
                ]
            );

            \App\Models\Event::firstOrCreate(
                ['invitation_id' => $invitation->id, 'title' => 'Resepsi Pernikahan'],
                [
                    'event_type'       => 'reception',
                    'event_date'       => now()->addMonths(2)->format('Y-m-d'),
                    'start_time'       => '11:00:00',
                    'end_time'         => '14:00:00',
                    'timezone'         => 'WIB',
                    'location_name'    => 'Grand Ballroom Hotel Ciputra Semarang',
                    'location_address' => 'Simpang Lima, Jl. KH Ahmad Dahlan No.2, Semarang',
                    'google_maps_url'  => 'https://maps.google.com',
                    'dresscode'        => 'Batik / Formal Nuansa Earth Tone',
                    'is_main_event'    => false,
                    'sort_order'       => 2,
                ]
            );

            // Love Stories
            \App\Models\LoveStory::firstOrCreate(
                ['invitation_id' => $invitation->id, 'title' => 'Awal Bertemu'],
                [
                    'year_date'  => '2019',
                    'story'      => 'Pertama kali bertegur sapa di sebuah lokakarya desain grafis di Semarang. Sebuah percakapan santai yang menjadi awal dari cerita panjang.',
                    'sort_order' => 1,
                ]
            );

            \App\Models\LoveStory::firstOrCreate(
                ['invitation_id' => $invitation->id, 'title' => 'Menjalin Komitmen'],
                [
                    'year_date'  => '2022',
                    'story'      => 'Setelah melewati masa perkuliahan dan suka duka merintis karir, kami berdua memutuskan untuk melangkah bersama ke jenjang yang lebih serius.',
                    'sort_order' => 2,
                ]
            );

            \App\Models\LoveStory::firstOrCreate(
                ['invitation_id' => $invitation->id, 'title' => 'Hari Pertunangan'],
                [
                    'year_date'  => '2025',
                    'story'      => 'Di hadapan kedua keluarga besar yang kami cintai, sebuah cincin tersemat sebagai tanda kesiapan kami membina mahligai rumah tangga.',
                    'sort_order' => 3,
                ]
            );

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
                    'message'     => 'Barakallahu lakuma wa baraka alaikuma wa jama\'a bainakuma fii khoir. Selamat berbahagia Sekar & Aby!',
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
