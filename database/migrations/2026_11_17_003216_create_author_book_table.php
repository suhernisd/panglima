
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('author_book', function (Blueprint $table) {
            $table->id();

            $table->foreignId('book_id')
                ->constrained('books')
                ->cascadeOnDelete();

            $table->foreignId('author_id')
                ->constrained('authors')
                ->cascadeOnDelete();

            $table->string('role', 30)->default('author');

            $table->unsignedSmallInteger('sort_order')->default(0);

            $table->timestamps();

            $table->unique(
                ['book_id', 'author_id', 'role'],
                'author_book_unique'
            );

            $table->index(['author_id', 'role']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('author_book');
    }
};
