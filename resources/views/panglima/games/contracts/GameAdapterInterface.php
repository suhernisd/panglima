<?php

namespace App\Services\Games\Contracts;

use App\Models\Activity;
use App\Models\ActivityAttempt;

interface GameAdapterInterface
{
    /**
     * Menyiapkan data awal permainan.
     *
     * Contoh:
     * - Membuat ronde permainan.
     * - Menentukan objek yang harus dimainkan.
     * - Menyimpan konfigurasi sesi permainan.
     *
     * Data dikirim ke halaman Game.
     */
    public function initialize(
        Activity $activity,
        ActivityAttempt $attempt
    ): array;

    /**
     * Memvalidasi satu aksi atau event dari Game.
     *
     * Setiap Game bebas menentukan jenis event
     * sesuai mekanisme permainannya.
     */
    public function handleEvent(
        Activity $activity,
        ActivityAttempt $attempt,
        array $event
    ): array;

    /**
     * Memvalidasi dan menghitung hasil akhir permainan.
     *
     * Hasil wajib memiliki:
     * - score
     * - max_score
     * - statistics
     * - outcome
     *
     * Skor dihitung oleh server, bukan dipercaya
     * dari nilai yang dikirim browser.
     */
    public function finalize(
        Activity $activity,
        ActivityAttempt $attempt,
        array $payload
    ): array;
}
