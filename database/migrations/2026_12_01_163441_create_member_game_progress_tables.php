<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('member_game_progress', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('activity_id')
                ->constrained()
                ->cascadeOnDelete();

            // Jumlah kekalahan sejak terakhir berhasil membuka Game.
            $table->unsignedTinyInteger('loss_count')->default(0);

            $table->boolean('is_locked')->default(false);

            $table->timestamp('locked_at')->nullable();
            $table->timestamp('unlocked_at')->nullable();

            $table->timestamp('reading_completed_at')->nullable();
            $table->timestamp('quiz_passed_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['user_id', 'activity_id'],
                'member_game_progress_user_activity_unique'
            );

            $table->index(['activity_id', 'is_locked']);
        });

        Schema::create('member_game_loss_events', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('activity_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('activity_attempt_id')
                ->constrained('activity_attempts')
                ->cascadeOnDelete();

            $table->timestamp('lost_at');

            $table->timestamps();

            // Satu percobaan hanya boleh dicatat sebagai kekalahan satu kali.
            $table->unique(
                'activity_attempt_id',
                'member_game_loss_attempt_unique'
            );

            $table->index(['user_id', 'activity_id', 'lost_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('member_game_loss_events');
        Schema::dropIfExists('member_game_progress');
    }
};
