<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('xp_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // penjelajah, cendekia, ksatria, panglima
            $table->string('track', 30);

            // Positif untuk penambahan, negatif untuk koreksi
            $table->integer('amount');

            // Sumber transaksi, misalnya activity_attempt
            $table->string('source_type', 50);
            $table->unsignedBigInteger('source_id')->nullable();

            // Mencegah transaksi XP yang sama tercatat dua kali
            $table->string('idempotency_key', 120)->unique();

            $table->foreignId('activity_attempt_id')
                ->nullable()
                ->unique()
                ->constrained('activity_attempts')
                ->restrictOnDelete();

            $table->foreignId('awarded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('description', 255)->nullable();

            $table->timestamps();

            $table->index(['user_id', 'track']);
            $table->index(['source_type', 'source_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('xp_transactions');
    }
};