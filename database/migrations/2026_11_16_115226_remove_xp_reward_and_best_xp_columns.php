<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            $table->dropColumn('xp_reward');
        });

        Schema::table('member_activity_bests', function (Blueprint $table) {
            $table->dropColumn('best_xp');
        });
    }

    public function down(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            $table->unsignedInteger('xp_reward')->default(100);
        });

        Schema::table('member_activity_bests', function (Blueprint $table) {
            $table->unsignedInteger('best_xp')->default(0);
        });
    }
};