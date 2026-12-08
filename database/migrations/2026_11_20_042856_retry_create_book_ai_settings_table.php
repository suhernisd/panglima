
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_ai_settings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('book_id')
                ->unique()
                ->constrained('books')
                ->cascadeOnDelete();

            $table->boolean('ai_exam_enabled')->default(false);
            $table->boolean('ai_reader_enabled')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_ai_settings');
    }
};
