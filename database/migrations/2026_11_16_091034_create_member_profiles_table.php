<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('member_profiles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->unique()
                ->constrained()
                ->cascadeOnDelete();

            // NIK disimpan dalam bentuk terenkripsi
            $table->text('nik');

            // Untuk pemeriksaan NIK ganda tanpa membuka NIK asli
            $table->char('nik_hash', 64)->unique();

            $table->string('jenis_kelamin', 20)->nullable();
            $table->unsignedSmallInteger('tahun_lahir')->nullable();

            // Domisili
            $table->foreignId('kecamatan_id')
                ->nullable()
                ->constrained('kecamatans')
                ->restrictOnDelete();

            $table->foreignId('desa_id')
                ->nullable()
                ->constrained('desas')
                ->restrictOnDelete();

            // Pendidikan dan pekerjaan
            $table->string('pendidikan_terakhir', 50)->nullable();
            $table->string('status_pekerjaan', 50)->nullable();
            $table->string('pekerjaan', 100)->nullable();

            // Persiapan integrasi aplikasi perpustakaan
            $table->string('external_library_member_id')
                ->nullable()
                ->unique();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('member_profiles');
    }
};
