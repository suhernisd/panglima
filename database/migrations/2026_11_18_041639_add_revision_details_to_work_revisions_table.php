<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('work_revisions', function (Blueprint $table) {
            $table->foreignId('submitted_by')
                ->nullable()
                ->after('literary_work_id')
                ->constrained('users')
                ->nullOnDelete();

            $table->unsignedInteger('revision_number')
                ->default(1)
                ->after('submitted_by');

            $table->string('title', 180)
                ->nullable()
                ->after('revision_number');

            $table->text('description')
                ->nullable()
                ->after('title');

            $table->unique(
                ['literary_work_id', 'revision_number'],
                'work_revisions_work_number_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('work_revisions', function (Blueprint $table) {
            $table->dropUnique('work_revisions_work_number_unique');

            $table->dropConstrainedForeignId('submitted_by');

            $table->dropColumn([
                'revision_number',
                'title',
                'description',
            ]);
        });
    }
};
