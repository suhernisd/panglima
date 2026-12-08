<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contribution_types', function (Blueprint $table) {
            $table->unsignedInteger('xp_amount_with_journal')
                ->default(0)
                ->after('xp_amount');
        });
    }

    public function down(): void
    {
        Schema::table('contribution_types', function (Blueprint $table) {
            $table->dropColumn('xp_amount_with_journal');
        });
    }
};
