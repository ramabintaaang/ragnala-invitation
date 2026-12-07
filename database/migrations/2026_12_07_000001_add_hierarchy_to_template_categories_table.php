<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('template_categories', function (Blueprint $table) {
            if (! Schema::hasColumn('template_categories', 'parent_id')) {
                $table->foreignId('parent_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('template_categories')
                    ->nullOnDelete();
            }
            if (! Schema::hasColumn('template_categories', 'is_active')) {
                $table->boolean('is_active')
                    ->default(true)
                    ->after('sort_order');
            }
        });

        // Only reorganize existing categories when migrating a populated database.
        // Fresh test databases (RefreshDatabase) start empty and seed via DatabaseSeeder.
        if (! DB::table('template_categories')->exists()) {
            return;
        }

        // Organize existing categories into 2-level Master Kategori (Wedding & Syukuran)
        $now = now();

        $weddingId = DB::table('template_categories')->where('slug', 'wedding')->value('id');
        if ($weddingId) {
            DB::table('template_categories')->where('id', $weddingId)->update([
                'name'        => 'Wedding',
                'parent_id'   => null,
                'description' => 'Koleksi undangan pernikahan digital dengan berbagai tema adat, premium, hingga modern minimalis.',
                'sort_order'  => 1,
                'is_active'   => true,
                'updated_at'  => $now,
            ]);
        } else {
            $weddingId = DB::table('template_categories')->insertGetId([
                'name'        => 'Wedding',
                'slug'        => 'wedding',
                'parent_id'   => null,
                'description' => 'Koleksi undangan pernikahan digital dengan berbagai tema adat, premium, hingga modern minimalis.',
                'sort_order'  => 1,
                'is_active'   => true,
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
        }

        $syukuranId = DB::table('template_categories')->where('slug', 'syukuran')->value('id');
        if (! $syukuranId) {
            $syukuranId = DB::table('template_categories')->insertGetId([
                'name'        => 'Syukuran & Walimah',
                'slug'        => 'syukuran',
                'parent_id'   => null,
                'description' => 'Koleksi undangan acara syukuran keluarga seperti walimatul khitan, aqiqah, dan tasyakuran lainnya.',
                'sort_order'  => 2,
                'is_active'   => true,
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
        }

        // Sub-categories under Wedding
        $adatId = DB::table('template_categories')->where('slug', 'wedding-adat')->value('id');
        if (! $adatId) {
            $adatId = DB::table('template_categories')->insertGetId([
                'name'        => 'Adat & Budaya Nusantara',
                'slug'        => 'wedding-adat',
                'parent_id'   => $weddingId,
                'description' => 'Undangan pernikahan bernuansa adat Jawa, keraton, wayang, dan budaya Nusantara.',
                'sort_order'  => 1,
                'is_active'   => true,
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
        }

        $luxuryId = DB::table('template_categories')->where('slug', 'luxury')->value('id');
        if ($luxuryId) {
            DB::table('template_categories')->where('id', $luxuryId)->update([
                'name'        => 'Luxury & Premium',
                'parent_id'   => $weddingId,
                'description' => 'Seri flagship mewah dengan nuansa botanical, klasik editorial, dan fitur lengkap.',
                'sort_order'  => 2,
                'is_active'   => true,
                'updated_at'  => $now,
            ]);
        }

        $modernId = DB::table('template_categories')->where('slug', 'wedding-modern')->value('id');
        if ($modernId) {
            DB::table('template_categories')->where('id', $modernId)->update([
                'name'        => 'Modern & Minimalis',
                'parent_id'   => $weddingId,
                'description' => 'Template pernikahan bergaya modern, bersih, dan kontemporer.',
                'sort_order'  => 3,
                'is_active'   => true,
                'updated_at'  => $now,
            ]);
        }

        // Sub-categories under Syukuran & Walimah
        $khitananId = DB::table('template_categories')->where('slug', 'khitanan')->value('id');
        if ($khitananId) {
            DB::table('template_categories')->where('id', $khitananId)->update([
                'name'        => 'Khitanan',
                'parent_id'   => $syukuranId,
                'description' => 'Koleksi undangan digital tasyakuran & walimatul khitan Islami.',
                'sort_order'  => 1,
                'is_active'   => true,
                'updated_at'  => $now,
            ]);
        }

        $aqiqahId = DB::table('template_categories')->where('slug', 'aqiqah')->value('id');
        if (! $aqiqahId) {
            DB::table('template_categories')->insert([
                'name'        => 'Aqiqah & Kelahiran',
                'slug'        => 'aqiqah',
                'parent_id'   => $syukuranId,
                'description' => 'Koleksi undangan tasyakuran aqiqah dan kelahiran buah hati.',
                'sort_order'  => 2,
                'is_active'   => true,
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
        }

        // Assign existing heritage templates to Wedding > Adat & Budaya Nusantara
        if ($adatId) {
            DB::table('templates')
                ->whereIn('slug', ['asmaraloka', 'arunika'])
                ->update(['category_id' => $adatId, 'updated_at' => $now]);
        }
    }

    public function down(): void
    {
        Schema::table('template_categories', function (Blueprint $table) {
            if (Schema::hasColumn('template_categories', 'parent_id')) {
                $table->dropConstrainedForeignId('parent_id');
            }
            if (Schema::hasColumn('template_categories', 'is_active')) {
                $table->dropColumn('is_active');
            }
        });
    }
};

