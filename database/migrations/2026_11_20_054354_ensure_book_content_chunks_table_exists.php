<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('book_content_chunks')) {
            Schema::create('book_content_chunks', function (Blueprint $table) {
                $table->id();

                $table->foreignId('book_content_id')
                    ->constrained('book_contents')
                    ->cascadeOnDelete();

                $table->string('title')->nullable();
                $table->longText('content');
                $table->unsignedInteger('start_page')->nullable();
                $table->unsignedInteger('end_page')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->json('metadata')->nullable();

                $table->timestamps();

                $table->index(['book_content_id', 'sort_order']);
            });
        }
    }

    public function down(): void
    {
       
    }
};