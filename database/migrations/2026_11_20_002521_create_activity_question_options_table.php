
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_question_options', function (Blueprint $table) {
            $table->id();

            $table->foreignId('activity_question_id')
                ->constrained('activity_questions')
                ->cascadeOnDelete();

            $table->text('option_text');

            $table->boolean('is_correct')->default(false);

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index([
                'activity_question_id',
                'sort_order'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_question_options');
    }
};
