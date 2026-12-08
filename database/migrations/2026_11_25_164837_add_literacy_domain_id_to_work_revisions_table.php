<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('work_revisions', function (Blueprint $table) {
            $table->foreignId('literacy_domain_id')
                ->nullable()
                ->after('literary_work_id')
                ->constrained('literacy_domains')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('work_revisions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('literacy_domain_id');
        });
    }
};