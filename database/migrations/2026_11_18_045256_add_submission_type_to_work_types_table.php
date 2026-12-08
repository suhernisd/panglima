<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('work_types', function (Blueprint $table) {
            $table->string('submission_type', 20)
                ->default('pdf')
                ->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('work_types', function (Blueprint $table) {
            $table->dropColumn('submission_type');
        });
    }
};