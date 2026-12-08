<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('desas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kecamatan_id')
                ->constrained('kecamatans')
                ->restrictOnDelete();

            $table->string('kode', 30)->nullable()->unique();
            $table->string('nama', 100);

            // desa atau kelurahan
            $table->string('jenis', 20);

            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['kecamatan_id', 'nama']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('desas');
    }
};
