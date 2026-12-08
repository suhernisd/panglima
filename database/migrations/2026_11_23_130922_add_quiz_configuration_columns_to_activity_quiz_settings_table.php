<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activity_quiz_settings', function (Blueprint $table) {
            $table->unsignedInteger('question_limit')->nullable();

            $table->boolean('scoring_enabled')->default(true);
            $table->unsignedInteger('max_score')->default(100);

            $table->unsignedInteger('time_limit_seconds')->nullable();
            $table->unsignedInteger('max_attempts')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('activity_quiz_settings', function (Blueprint $table) {
            $table->dropColumn([
                'question_limit',
                'scoring_enabled',
                'max_score',
                'time_limit_seconds',
                'max_attempts',
            ]);
        });
    }
};
