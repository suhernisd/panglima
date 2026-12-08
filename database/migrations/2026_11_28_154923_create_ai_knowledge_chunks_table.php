<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_knowledge_chunks', function (Blueprint $table) {
            $table->id();

            // Relasi ke dokumen pengetahuan
            $table->foreignId('document_id')
                ->constrained('ai_knowledge_documents')
                ->cascadeOnDelete();

            // Urutan potongan teks dalam dokumen
            $table->unsignedInteger('chunk_index');

            // Isi potongan pengetahuan
            $table->longText('content');

            // Informasi sumber
            $table->unsignedInteger('page_number')->nullable();
            $table->string('section_title')->nullable();

            // Informasi tambahan untuk pencarian
            $table->json('metadata')->nullable();

            // Hash untuk mendeteksi perubahan isi
            $table->string('content_hash', 64)->nullable();

            $table->timestamps();

            // Mencegah nomor potongan ganda dalam satu dokumen
            $table->unique(['document_id', 'chunk_index']);

            $table->index(['document_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_knowledge_chunks');
    }
};
