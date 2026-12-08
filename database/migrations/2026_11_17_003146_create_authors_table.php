<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('authors', function (Blueprint $table) {
            $table->id();

            $table->string('name', 200);
            $table->string('slug', 220)->unique();

            $table->text('biography')->nullable();
            $table->string('birth_year', 20)->nullable();
            $table->string('nationality', 100)->nullable();
            $table->string('photo_path', 500)->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('authors');
    }
};
