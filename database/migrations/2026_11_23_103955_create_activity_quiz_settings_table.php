<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_quiz_settings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('activity_id')
                ->unique()
                ->constrained('activities')
                ->cascadeOnDelete();

            $table->boolean('shuffle_questions')->default(false);
            $table->boolean('shuffle_options')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_quiz_settings');
    }
};