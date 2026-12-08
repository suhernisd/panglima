<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('permissions', function (Blueprint $table) {
            $table->string('route_name', 150)
                ->nullable()
                ->after('name');

            $table->boolean('is_coming_soon')
                ->default(false)
                ->after('route_name');
        });
    }

    public function down(): void
    {
        Schema::table('permissions', function (Blueprint $table) {
            $table->dropColumn([
                'route_name',
                'is_coming_soon',
            ]);
        });
    }
};
