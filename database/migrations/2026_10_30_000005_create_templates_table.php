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
        Schema::create('templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('template_categories')->nullOnDelete();
            $table->string('name', 150);
            $table->string('slug', 100)->unique();
            $table->decimal('price', 12, 2)->unsigned()->default(75000.00);
            $table->unsignedInteger('active_days')->default(365);
            $table->string('thumbnail_url', 500)->nullable();
            $table->text('description')->nullable();
            $table->string('version', 20)->default('1.0.0');
            $table->boolean('is_active')->default(true)->index();
            $table->boolean('is_premium')->default(false);
            $table->json('supported_modules')->nullable();
            $table->json('default_config')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('templates');
    }
};
