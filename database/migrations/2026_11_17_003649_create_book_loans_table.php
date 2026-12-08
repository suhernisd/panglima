
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_loans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('book_id')
                ->constrained('books')
                ->cascadeOnDelete();

            $table->foreignId('book_file_id')
                ->constrained('book_files')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Waktu akses
            $table->timestamp('accessed_at');
            $table->timestamp('expires_at')->nullable();

            // Status akses
            $table->enum('status', [
                'active',
                'expired',
                'revoked',
            ])->default('active');

            $table->timestamps();

            $table->index(['user_id', 'accessed_at']);
            $table->index(['book_id', 'accessed_at']);
            $table->index(['book_file_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_loans');
    }
};
