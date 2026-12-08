<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_types', function (Blueprint $table) {
            $table->id();

            $table->string('name', 120);
            $table->string('slug', 150)->unique();
            $table->text('description')->nullable();

            // Jalur XP: penjelajah, cendekia, ksatria, panglima
            $table->string('xp_track', 30);

            // Besaran XP setelah karya disetujui
            $table->unsignedInteger('xp_amount')->default(0);

            // Mengaktifkan atau menonaktifkan jenis karya
            $table->boolean('is_active')->default(true);

            // Urutan tampil di halaman
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_types');
    }
};
