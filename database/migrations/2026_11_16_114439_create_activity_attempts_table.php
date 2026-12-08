<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_attempts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('activity_id')
                ->constrained('activities')
                ->restrictOnDelete();

            $table->unsignedSmallInteger('activity_version');
            $table->unsignedInteger('score');
            $table->unsignedInteger('max_score');

            // XP tambahan yang diperoleh dari percobaan ini
            $table->unsignedInteger('xp_delta')->default(0);

            // Informasi jawaban atau hasil permainan bila diperlukan
            $table->json('details')->nullable();

            $table->timestamp('completed_at');
            $table->timestamps();

            $table->index(['user_id', 'activity_id']);
            $table->index(['activity_id', 'completed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_attempts');
    }
};