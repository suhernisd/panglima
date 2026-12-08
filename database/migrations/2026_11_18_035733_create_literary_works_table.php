<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('literary_works', function (Blueprint $table) {
            $table->id();

            // Pemilik karya
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Jenis karya yang dipilih anggota
            $table->foreignId('work_type_id')
                ->constrained('work_types')
                ->restrictOnDelete();

            // Identitas karya
            $table->string('title', 180);
            $table->text('description')->nullable();

            // File utama karya
            $table->string('file_path', 500)->nullable();
            $table->string('file_name')->nullable();
            $table->string('file_type', 20)->nullable();

            // Cover karya (opsional)
            $table->string('cover_path', 500)->nullable();

            // Tautan karya (opsional)
            $table->text('youtube_url')->nullable();
            $table->text('external_url')->nullable();

            // pending, approved, revision, rejected
            $table->string('status', 20)->default('pending');

            // XP yang benar-benar diberikan setelah disetujui
            $table->unsignedInteger('xp_awarded')->default(0);

            // Pemeriksa dari pihak admin
            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_notes')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['work_type_id', 'status']);
            $table->index(['reviewed_by', 'reviewed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('literary_works');
    }
};
