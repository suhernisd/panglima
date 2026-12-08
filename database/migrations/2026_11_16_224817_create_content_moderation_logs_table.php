
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('content_moderation_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('moderator_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Konten yang dimoderasi.
            $table->morphs('moderatable');

            // hide, restore, delete, edit, lock, unlock
            $table->string('action', 30);

            $table->text('reason')->nullable();

            // Menyimpan laporan terkait jika tindakan berasal dari laporan.
            $table->foreignId('content_report_id')
                ->nullable()
                ->constrained('content_reports')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['moderator_id', 'created_at']);
            $table->index(['action', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_moderation_logs');
    }
};
