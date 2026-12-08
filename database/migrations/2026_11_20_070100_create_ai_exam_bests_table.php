
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_exam_bests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('book_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->unsignedInteger('best_score')->default(0);
            $table->unsignedInteger('max_score');

            $table->foreignId('best_session_id')
                ->nullable()
                ->constrained('ai_exam_sessions')
                ->nullOnDelete();

            $table->timestamp('achieved_at')->nullable();

            $table->timestamps();

            $table->unique(['user_id', 'book_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_exam_bests');
    }
};
