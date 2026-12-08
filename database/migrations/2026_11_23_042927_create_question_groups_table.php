
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('question_groups', function (Blueprint $table) {
            $table->id();

            $table->foreignId('question_topic_id')
                ->constrained('question_topics')
                ->restrictOnDelete();

            $table->string('title', 180);
            $table->text('description')->nullable();

            // Sasaran peserta: SD, SMP, SMA, Mahasiswa, Umum, dll.
            $table->string('target_level', 50)->nullable();

            // Tingkat kesulitan: mudah, sedang, sulit, dll.
            $table->string('difficulty', 30)->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['question_topic_id', 'is_active']);
            $table->index(['target_level', 'difficulty']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_groups');
    }
};
