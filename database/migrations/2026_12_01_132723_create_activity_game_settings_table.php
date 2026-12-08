<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_game_settings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('activity_id')
                ->unique()
                ->constrained('activities')
                ->cascadeOnDelete();

            $table->string('game_engine', 50)->default('html5');
            $table->string('game_version', 30)->default('1.0.0');

            // Lokasi paket game, disimpan di luar public web root.
            $table->string('package_path')->nullable();
            $table->string('extracted_path')->nullable();
            $table->string('entry_file')->default('index.html');

            // Identitas dan pemeriksaan integritas paket.
            $table->string('package_checksum', 64)->nullable();

            // pending_scan, quarantined, approved, rejected
            $table->string('package_status', 30)
                ->default('quarantined');

            $table->foreignId('uploaded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('uploaded_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_game_settings');
    }
};
