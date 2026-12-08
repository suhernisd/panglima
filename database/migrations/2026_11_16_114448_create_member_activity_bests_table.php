<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('member_activity_bests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('activity_id')
                ->constrained('activities')
                ->restrictOnDelete();

            $table->unsignedSmallInteger('activity_version');
            $table->unsignedInteger('best_score');
            $table->unsignedInteger('max_score');
            $table->unsignedInteger('best_xp');

            $table->foreignId('best_attempt_id')
                ->constrained('activity_attempts')
                ->restrictOnDelete();

            $table->timestamp('achieved_at');
            $table->timestamps();

            $table->unique(
                ['user_id', 'activity_id', 'activity_version'],
                'member_activity_best_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('member_activity_bests');
    }
};