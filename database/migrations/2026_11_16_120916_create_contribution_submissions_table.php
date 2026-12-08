
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contribution_submissions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('contribution_type_id')
                ->constrained('contribution_types')
                ->restrictOnDelete();

            $table->string('title', 180);
            $table->text('description')->nullable();

            // Bukti dapat berupa beberapa file/foto
            $table->json('evidence')->nullable();

            // pending, approved, revision, rejected
            $table->string('status', 20)->default('pending');

            // Nilai XP yang benar-benar diberikan saat disetujui
            $table->unsignedInteger('xp_awarded')->default(0);

            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_notes')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['contribution_type_id', 'status']);
            $table->index(['reviewed_by', 'reviewed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contribution_submissions');
    }
};
