<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('member_game_progress', function (Blueprint $table) {
            $table->unsignedTinyInteger('quiz_score')
                ->nullable()
                ->after('reading_completed_at');
        });
    }

    public function down(): void
    {
        Schema::table('member_game_progress', function (Blueprint $table) {
            $table->dropColumn('quiz_score');
        });
    }
};
