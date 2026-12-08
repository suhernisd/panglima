<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ai_pandu_conversations', function (Blueprint $table) {
            $table->unique('user_id', 'ai_pandu_conversations_user_id_unique');
        });
    }

    /**
     * Reverse the migrations.
     */

    public function down(): void
    {
        Schema::table('ai_pandu_conversations', function (Blueprint $table) {
            $table->dropUnique('ai_pandu_conversations_user_id_unique');
        });
    }
};
