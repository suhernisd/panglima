<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_revisions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('literary_work_id')
                ->constrained('literary_works')
                ->cascadeOnDelete();

            // File karya pada versi revisi
            $table->string('file_path', 500)->nullable();
            $table->string('file_name')->nullable();
            $table->string('file_type', 20)->nullable();

            // Cover pada versi revisi
            $table->string('cover_path', 500)->nullable();

            // Tautan karya pada versi revisi
            $table->text('youtube_url')->nullable();
            $table->text('external_url')->nullable();

            // Catatan anggota saat mengirim revisi
            $table->text('submission_notes')->nullable();

            // Catatan pemeriksaan admin
            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_notes')->nullable();

            // pending, approved, rejected
            $table->string('status', 20)->default('pending');

            $table->timestamps();

            $table->index(['literary_work_id', 'status']);
            $table->index(['reviewed_by', 'reviewed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_revisions');
    }
};
