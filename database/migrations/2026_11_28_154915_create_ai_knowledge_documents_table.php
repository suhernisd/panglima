<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_knowledge_documents', function (Blueprint $table) {
            $table->id();

            // Kategori pengetahuan
            $table->foreignId('category_id')
                ->constrained('ai_knowledge_categories')
                ->restrictOnDelete();

            // Identitas materi
            $table->string('title', 255);
            $table->string('slug', 280)->unique();
            $table->text('description')->nullable();

            // Sumber pengetahuan
            $table->enum('source_type', ['manual', 'upload'])
                ->default('manual');

            $table->string('original_filename')->nullable();
            $table->string('file_path')->nullable();
            $table->string('file_type', 20)->nullable();
            $table->unsignedBigInteger('file_size')->nullable();

            // Isi materi hasil penulisan atau ekstraksi dokumen
            $table->longText('content')->nullable();

            // Status pengolahan dan publikasi
            $table->enum('processing_status', [
                'draft',
                'pending',
                'processing',
                'processed',
                'failed'
            ])->default('draft');

            $table->enum('publication_status', [
                'draft',
                'published',
                'archived'
            ])->default('draft');

            // Pengelolaan dokumen
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('published_at')->nullable();
            $table->timestamp('processed_at')->nullable();

            $table->timestamps();

            $table->index(['category_id', 'publication_status']);
            $table->index(['processing_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_knowledge_documents');
    }
};
