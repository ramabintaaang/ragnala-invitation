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
        Schema::create('guests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained('invitations')->cascadeOnDelete();
            $table->string('code', 50)->index();
            $table->string('name', 200);
            $table->string('phone_number', 30)->nullable();
            $table->string('category', 100)->nullable();
            $table->integer('max_seats')->default(2);
            $table->enum('status', ['pending', 'opened', 'confirmed'])->default('pending')->index();
            $table->timestamps();

            $table->unique(['invitation_id', 'code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guests');
    }
};
