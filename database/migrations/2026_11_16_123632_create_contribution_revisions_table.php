
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contribution_revisions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('contribution_submission_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('submitted_by')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->unsignedSmallInteger('revision_number');
            $table->text('description')->nullable();
            $table->json('evidence')->nullable();
            $table->string('status')->default('pending');
            $table->text('review_notes')->nullable();
            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();

            $table->unique([
                'contribution_submission_id',
                'revision_number',
            ]);

            $table->index([
                'contribution_submission_id',
                'status',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contribution_revisions');
    }
};
