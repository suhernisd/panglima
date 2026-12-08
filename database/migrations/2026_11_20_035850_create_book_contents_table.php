
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_contents', function (Blueprint $table) {
            $table->id();

            $table->foreignId('book_file_id')
                ->unique()
                ->constrained('book_files')
                ->cascadeOnDelete();

            $table->longText('extracted_text')->nullable();

            $table->string('processing_status', 30)->default('pending');

            $table->unsignedInteger('page_count')->default(0);
            $table->unsignedInteger('word_count')->default(0);

            $table->text('error_message')->nullable();
            $table->timestamp('processed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_contents');
    }
};
