<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('literary_works', function (Blueprint $table) {
            $table->foreignId('literacy_domain_id')
                ->nullable()
                ->after('work_type_id')
                ->constrained('literacy_domains')
                ->restrictOnDelete();

            $table->index(['literacy_domain_id', 'status']);
        });

        Schema::table('contribution_submissions', function (Blueprint $table) {
            $table->foreignId('literacy_domain_id')
                ->nullable()
                ->after('contribution_type_id')
                ->constrained('literacy_domains')
                ->restrictOnDelete();

            $table->index(['literacy_domain_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('contribution_submissions', function (Blueprint $table) {
            $table->dropIndex(['literacy_domain_id', 'status']);
            $table->dropConstrainedForeignId('literacy_domain_id');
        });

        Schema::table('literary_works', function (Blueprint $table) {
            $table->dropIndex(['literacy_domain_id', 'status']);
            $table->dropConstrainedForeignId('literacy_domain_id');
        });
    }
};
