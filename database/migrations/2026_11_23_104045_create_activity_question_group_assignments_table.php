<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_question_group_assignments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('activity_id')
                ->constrained('activities')
                ->cascadeOnDelete();

            $table->foreignId('question_group_id')
                ->constrained('question_groups')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(
                ['activity_id', 'question_group_id'],
                'activity_question_group_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_question_group_assignments');
    }
};