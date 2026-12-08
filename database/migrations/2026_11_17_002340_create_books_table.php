<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();

            // Identitas buku
            $table->foreignId('book_category_id')
                ->nullable()
                ->constrained('book_categories')
                ->nullOnDelete();

            $table->string('title', 255);
            $table->string('subtitle', 255)->nullable();
            $table->string('slug', 280)->unique();
            $table->string('isbn', 30)->nullable()->index();

            // Bibliografi
            $table->string('edition', 100)->nullable();
            $table->string('printing', 100)->nullable();
            $table->string('language', 50)->default('Indonesia');
            $table->string('ddc_classification', 50)->nullable();

            // Penerbitan
            $table->string('publisher', 150)->nullable();
            $table->string('publication_city', 100)->nullable();
            $table->unsignedSmallInteger('publication_year')->nullable();

            // Informasi fisik buku
            $table->unsignedSmallInteger('page_count')->nullable();
            $table->string('dimension', 50)->nullable();

            // Deskripsi
            $table->text('synopsis')->nullable();
            $table->json('keywords')->nullable();

            // Gambar sampul
            $table->string('cover_path', 500)->nullable();

            // Pengelolaan
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->enum('status', [
                'draft',
                'published',
                'archived'
            ])->default('draft');

            $table->timestamp('published_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'published_at']);
            $table->index(['book_category_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
