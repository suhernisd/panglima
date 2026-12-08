<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();

            $table->foreignId('literacy_domain_id')
                ->constrained('literacy_domains')
                ->restrictOnDelete();

            $table->string('title', 150);
            $table->string('slug', 180)->unique();
            $table->text('description')->nullable();
            $table->longText('instructions')->nullable();

            // Jenis aktivitas
            $table->string('type', 50);

            // Level sasaran dan jalur XP
            $table->string('target_level', 30)->nullable();
            $table->string('xp_track', 30)->nullable();

            // Pengaturan skor
            $table->boolean('scoring_enabled')->default(true);
            $table->unsignedInteger('max_score')->default(100);

            // Pengaturan aktivitas
            $table->unsignedInteger('time_limit_seconds')->nullable();
            $table->unsignedInteger('max_attempts')->nullable();
            $table->unsignedSmallInteger('version')->default(1);

            // Konten aktivitas, jika diperlukan
            $table->json('content')->nullable();

            // draft, published, archived
            $table->string('status', 20)->default('draft');

            $table->timestamps();

            $table->index(['literacy_domain_id', 'status']);
            $table->index(['type', 'status']);
            $table->index(['target_level', 'xp_track']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};