
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_exam_sessions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('book_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('book_file_id')
                ->constrained('book_files')
                ->cascadeOnDelete();

            $table->string('difficulty', 20);
            $table->unsignedSmallInteger('question_count');

            // Snapshot soal dan kunci jawaban untuk sesi ini.
            $table->json('questions');
            $table->json('answer_key');

            // in_progress, completed, expired
            $table->string('status', 20)->default('in_progress');

            $table->unsignedInteger('score')->nullable();
            $table->unsignedInteger('max_score');

            $table->unsignedInteger('xp_delta')->default(0);

            $table->timestamp('started_at');
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'book_id']);
            $table->index(['status', 'started_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_exam_sessions');
    }
};
