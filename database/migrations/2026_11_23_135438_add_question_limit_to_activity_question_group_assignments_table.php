<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activity_question_group_assignments', function (Blueprint $table) {
            $table->unsignedInteger('question_limit')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('activity_question_group_assignments', function (Blueprint $table) {
            $table->dropColumn('question_limit');
        });
    }
};