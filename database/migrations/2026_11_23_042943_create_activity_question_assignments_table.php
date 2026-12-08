
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Soal Bank Soal boleh belum terhubung dengan kuis.
        Schema::table('activity_questions', function (Blueprint $table) {
            $table->unsignedBigInteger('activity_id')
                ->nullable()
                ->change();

            $table->foreignId('question_group_id')
                ->nullable()
                ->after('activity_id')
                ->constrained('question_groups')
                ->nullOnDelete();
        });

        // Relasi soal dengan paket kuis.
        Schema::create('activity_question_assignments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('activity_id')
                ->constrained('activities')
                ->cascadeOnDelete();

            $table->foreignId('activity_question_id')
                ->constrained('activity_questions')
                ->cascadeOnDelete();

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->unique(
                ['activity_id', 'activity_question_id'],
                'activity_question_assignment_unique'
            );

            $table->index(['activity_id', 'sort_order']);
        });

        // Pindahkan hubungan kuis lama ke tabel penghubung.
        DB::table('activity_question_assignments')->insertUsing(
            [
                'activity_id',
                'activity_question_id',
                'sort_order',
                'created_at',
                'updated_at',
            ],
            DB::table('activity_questions')
                ->whereNotNull('activity_id')
                ->selectRaw(
                    'activity_id, id, sort_order, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP'
                )
        );
    }

    public function down(): void
    {
        // Jangan menghapus soal Bank Soal yang belum terhubung ke kuis.
        if (DB::table('activity_questions')->whereNull('activity_id')->exists()) {
            throw new RuntimeException(
                'Rollback dibatalkan: masih ada soal Bank Soal tanpa activity_id.'
            );
        }

        Schema::dropIfExists('activity_question_assignments');

        Schema::table('activity_questions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('question_group_id');

            $table->unsignedBigInteger('activity_id')
                ->nullable(false)
                ->change();
        });
    }
};
