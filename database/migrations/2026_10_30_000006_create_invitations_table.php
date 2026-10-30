<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('invitations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('template_id')->constrained('templates')->restrictOnDelete();
            $table->string('title', 200);
            $table->string('slug', 150)->unique();
            $table->string('event_type', 50)->default('wedding');
            $table->enum('status', ['draft', 'published', 'inactive', 'expired'])->default('draft')->index();
            $table->decimal('price_paid', 12, 2)->unsigned()->default(0.00);
            $table->timestamp('purchased_at')->nullable();
            $table->timestamp('expires_at')->nullable()->index();
            $table->string('cover_photo', 500)->nullable();
            $table->string('music_url', 500)->nullable();
            $table->string('quote_title', 255)->nullable();
            $table->text('quote_content')->nullable();
            $table->string('quote_source', 255)->nullable();
            $table->string('primary_lang', 10)->default('id');
            $table->boolean('is_multilingual')->default(false);
            $table->json('custom_config')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invitations');
    }
};
