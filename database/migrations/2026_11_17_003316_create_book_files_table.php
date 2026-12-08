
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_files', function (Blueprint $table) {
            $table->id();

            $table->foreignId('book_id')
                ->constrained('books')
                ->cascadeOnDelete();

            // Informasi file
            $table->string('file_path', 500);
            $table->string('original_filename', 255)->nullable();
            $table->string('file_type', 20)->default('pdf');
            $table->unsignedBigInteger('file_size')->nullable();
            $table->unsignedInteger('page_count')->nullable();

            // Pengaturan lisensi
            $table->enum('access_type', [
                'open_access',
                'registered',
                'restricted',
            ])->default('registered');

            $table->string('license_name', 150)->nullable();
            $table->text('license_notes')->nullable();
            $table->string('rights_holder', 200)->nullable();

            // Masa dan batas akses
            $table->boolean('allow_download')->default(false);
            $table->unsignedSmallInteger('max_concurrent_access')->nullable();
            $table->date('access_start_date')->nullable();
            $table->date('access_end_date')->nullable();

            // Status file
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['book_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_files');
    }
};
