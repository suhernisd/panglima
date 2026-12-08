
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activity_attempts', function (Blueprint $table) {
            $table->unsignedInteger('score')->nullable()->change();
            $table->unsignedInteger('max_score')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('activity_attempts')
            ->whereNull('score')
            ->update(['score' => 0]);

        DB::table('activity_attempts')
            ->whereNull('max_score')
            ->update(['max_score' => 0]);

        Schema::table('activity_attempts', function (Blueprint $table) {
            $table->unsignedInteger('score')->nullable(false)->change();
            $table->unsignedInteger('max_score')->nullable(false)->change();
        });
    }
};
