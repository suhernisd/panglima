<?php

namespace App\Services;

use App\Models\User;
use App\Models\Activity;
use App\Models\ActivityAttempt;
use App\Models\MemberActivityBest;
use App\Models\XpTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class XpService
{
    /**
     * Menyimpan hasil aktivitas dan menghitung XP berdasarkan Best Score.
     */
    public function recordScore(
        User $user,
        Activity $activity,
        int $score,
        array $details = []
    ): ActivityAttempt {

        return DB::transaction(function () use (
            $user,
            $activity,
            $score,
            $details
        ) {

            // Mengunci akun agar percobaan bersamaan tidak
            // menghasilkan perhitungan XP ganda.
            User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            $activity = Activity::whereKey($activity->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Pastikan aktivitas dapat dikerjakan.
            if ($activity->status !== 'published') {
                throw ValidationException::withMessages([
                    'activity' => 'Aktivitas belum tersedia.',
                ]);
            }

            if (!$activity->scoring_enabled) {
                throw ValidationException::withMessages([
                    'activity' => 'Aktivitas ini tidak menggunakan sistem skor.',
                ]);
            }

            // Validasi skor.
            if ($score < 0 || $score > $activity->max_score) {
                throw ValidationException::withMessages([
                    'score' => 'Skor tidak valid.',
                ]);
            }

            // Validasi jalur XP.
            $validTracks = [
                'penjelajah',
                'cendekia',
                'ksatria',
                'panglima',
            ];

            if (!in_array($activity->xp_track, $validTracks, true)) {
                throw ValidationException::withMessages([
                    'activity' => 'Jalur XP aktivitas belum diatur dengan benar.',
                ]);
            }

            // Menghitung jumlah percobaan pada versi aktivitas ini.
            $attemptCount = ActivityAttempt::where('user_id', $user->id)
                ->where('activity_id', $activity->id)
                ->where('activity_version', $activity->version)
                ->count();

            if (
                $activity->max_attempts !== null &&
                $attemptCount >= $activity->max_attempts
            ) {
                throw ValidationException::withMessages([
                    'activity' => 'Batas percobaan aktivitas sudah tercapai.',
                ]);
            }

            // Mengambil Best Score anggota.
            $best = MemberActivityBest::where('user_id', $user->id)
                ->where('activity_id', $activity->id)
                ->where('activity_version', $activity->version)
                ->first();

            $oldBestScore = $best ? $best->best_score : 0;

            // Apakah skor sekarang lebih tinggi?
            $isNewBest = !$best || $score > $oldBestScore;

            // XP hanya sebesar selisih Best Score.
            $xpDelta = $isNewBest
                ? $score - $oldBestScore
                : 0;

            // Simpan seluruh riwayat percobaan.
            $attempt = ActivityAttempt::create([
                'user_id' => $user->id,
                'activity_id' => $activity->id,
                'activity_version' => $activity->version,
                'score' => $score,
                'max_score' => $activity->max_score,
                'xp_delta' => $xpDelta,
                'details' => $details,
                'completed_at' => now(),
            ]);

            // Perbarui Best Score hanya jika lebih tinggi.
            if ($isNewBest) {

                if (!$best) {
                    $best = new MemberActivityBest();

                    $best->user_id = $user->id;
                    $best->activity_id = $activity->id;
                    $best->activity_version = $activity->version;
                }

                $best->best_score = $score;
                $best->max_score = $activity->max_score;
                $best->best_attempt_id = $attempt->id;
                $best->achieved_at = now();

                $best->save();
            }

            // Catat XP hanya jika ada tambahan.
            if ($xpDelta > 0) {

                XpTransaction::create([
                    'user_id' => $user->id,
                    'track' => $activity->xp_track,
                    'amount' => $xpDelta,
                    'source_type' => 'activity_attempt',
                    'source_id' => $attempt->id,
                    'idempotency_key' => 'activity-attempt-' . $attempt->id,
                    'activity_attempt_id' => $attempt->id,
                    'description' => 'XP dari aktivitas: ' . $activity->title,
                ]);
            }

            return $attempt;
        });
    }

    /**
     * Menyelesaikan percobaan kuis yang sudah berlangsung.
     * XP dihitung berdasarkan peningkatan Best Score.
     */
    public function completeQuizAttempt(
        User $user,
        Activity $activity,
        ActivityAttempt $attempt,
        int $score,
        int $maxScore,
        array $details = []
    ): ActivityAttempt {

        return DB::transaction(function () use (
            $user,
            $activity,
            $attempt,
            $score,
            $maxScore,
            $details
        ) {

            // Kunci akun agar tidak terjadi penyelesaian bersamaan.
            User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            $activity = Activity::whereKey($activity->id)
                ->lockForUpdate()
                ->firstOrFail();

            $attempt = ActivityAttempt::whereKey($attempt->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $attempt->user_id !== $user->id ||
                $attempt->activity_id !== $activity->id
            ) {
                throw ValidationException::withMessages([
                    'activity' => 'Percobaan kuis tidak valid.',
                ]);
            }

            if ($attempt->status !== 'in_progress') {
                throw ValidationException::withMessages([
                    'activity' => 'Kuis ini sudah diselesaikan atau tidak aktif.',
                ]);
            }

            if ($activity->type !== 'quiz') {
                throw ValidationException::withMessages([
                    'activity' => 'Aktivitas ini bukan kuis.',
                ]);
            }

            if (! $activity->scoring_enabled) {
                throw ValidationException::withMessages([
                    'activity' => 'Kuis ini tidak menggunakan sistem skor.',
                ]);
            }

            if (
                $maxScore <= 0 ||
                $score < 0 ||
                $score > $maxScore
            ) {
                throw ValidationException::withMessages([
                    'score' => 'Skor kuis tidak valid.',
                ]);
            }

            // Periksa batas percobaan berdasarkan yang sudah selesai.
            $completedCount = ActivityAttempt::where('user_id', $user->id)
                ->where('activity_id', $activity->id)
                ->where('activity_version', $activity->version)
                ->where('status', 'completed')
                ->count();

            if (
                $activity->max_attempts !== null &&
                $completedCount >= $activity->max_attempts
            ) {
                throw ValidationException::withMessages([
                    'activity' => 'Batas percobaan kuis sudah tercapai.',
                ]);
            }

            $validTracks = [
                'penjelajah',
                'cendekia',
                'ksatria',
                'panglima',
            ];

            if (! in_array($activity->xp_track, $validTracks, true)) {
                throw ValidationException::withMessages([
                    'activity' => 'Jalur XP kuis belum diatur dengan benar.',
                ]);
            }

            // Ambil nilai terbaik sebelumnya.
            $best = MemberActivityBest::where('user_id', $user->id)
                ->where('activity_id', $activity->id)
                ->where('activity_version', $activity->version)
                ->lockForUpdate()
                ->first();

            $oldBestScore = $best
                ? (int) $best->best_score
                : 0;

            $isNewBest = ! $best || $score > $oldBestScore;

            // XP hanya sebesar peningkatan skor terbaik.
            $xpDelta = $isNewBest
                ? $score - $oldBestScore
                : 0;

            // Perbarui percobaan yang sedang berlangsung.
            $attempt->update([
                'score' => $score,
                'max_score' => $maxScore,
                'xp_delta' => $xpDelta,
                'status' => 'completed',
                'details' => $details,
                'completed_at' => now(),
            ]);

            // Perbarui catatan nilai terbaik.
            if ($isNewBest) {

                if (! $best) {
                    $best = new MemberActivityBest();

                    $best->user_id = $user->id;
                    $best->activity_id = $activity->id;
                    $best->activity_version = $activity->version;
                }

                $best->best_score = $score;
                $best->max_score = $maxScore;
                $best->best_attempt_id = $attempt->id;
                $best->achieved_at = now();

                $best->save();
            }

            // Catat transaksi XP hanya jika ada peningkatan.
            if ($xpDelta > 0) {

                XpTransaction::firstOrCreate(
                    [
                        'idempotency_key' => 'activity-attempt-' . $attempt->id,
                    ],
                    [
                        'user_id' => $user->id,
                        'track' => $activity->xp_track,
                        'amount' => $xpDelta,
                        'source_type' => 'activity_attempt',
                        'source_id' => $attempt->id,
                        'activity_attempt_id' => $attempt->id,
                        'description' => 'XP dari kuis: ' . $activity->title,
                    ]
                );
            }

            return $attempt->fresh();
        });
    }


    /**
     * Menyelesaikan percobaan Game.
     * XP dihitung berdasarkan peningkatan Best Score.
     */
    public function completeGameAttempt(
        User $user,
        Activity $activity,
        ActivityAttempt $attempt,
        int $score,
        array $details = []
    ): ActivityAttempt {

        return DB::transaction(function () use (
            $user,
            $activity,
            $attempt,
            $score,
            $details
        ) {
            User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            $activity = Activity::whereKey($activity->id)
                ->lockForUpdate()
                ->firstOrFail();

            $attempt = ActivityAttempt::whereKey($attempt->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                (int) $attempt->user_id !== (int) $user->id ||
                (int) $attempt->activity_id !== (int) $activity->id
            ) {
                throw ValidationException::withMessages([
                    'activity' => 'Percobaan Game tidak valid.',
                ]);
            }

            if ($attempt->status !== 'in_progress') {
                throw ValidationException::withMessages([
                    'activity' => 'Game sudah diselesaikan atau tidak aktif.',
                ]);
            }

            if (
                $activity->type !== 'game' ||
                $activity->status !== 'published'
            ) {
                throw ValidationException::withMessages([
                    'activity' => 'Game belum tersedia.',
                ]);
            }

            if (! $activity->scoring_enabled) {
                throw ValidationException::withMessages([
                    'activity' => 'Game ini tidak menggunakan sistem skor.',
                ]);
            }

            $maxScore = (int) $activity->max_score;

            if (
                $maxScore <= 0 ||
                $score < 0 ||
                $score > $maxScore
            ) {
                throw ValidationException::withMessages([
                    'score' => 'Skor Game tidak valid.',
                ]);
            }

            if (
                $attempt->activity_version !== $activity->version
            ) {
                throw ValidationException::withMessages([
                    'activity' => 'Versi Game sudah berubah. Percobaan ini tidak dapat diselesaikan.',
                ]);
            }

            $completedCount = ActivityAttempt::where('user_id', $user->id)
                ->where('activity_id', $activity->id)
                ->where('activity_version', $activity->version)
                ->where('status', 'completed')
                ->count();

            if (
                $activity->max_attempts !== null &&
                $completedCount >= $activity->max_attempts
            ) {
                throw ValidationException::withMessages([
                    'activity' => 'Batas percobaan Game sudah tercapai.',
                ]);
            }

            $validTracks = [
                'penjelajah',
                'cendekia',
                'ksatria',
                'panglima',
            ];

            if (! in_array($activity->xp_track, $validTracks, true)) {
                throw ValidationException::withMessages([
                    'activity' => 'Jalur XP Game belum diatur dengan benar.',
                ]);
            }

            $best = MemberActivityBest::where('user_id', $user->id)
                ->where('activity_id', $activity->id)
                ->where('activity_version', $activity->version)
                ->lockForUpdate()
                ->first();

            $oldBestScore = $best
                ? (int) $best->best_score
                : 0;

            $isNewBest = ! $best || $score > $oldBestScore;

            $xpDelta = $isNewBest
                ? $score - $oldBestScore
                : 0;

            $attempt->update([
                'score' => $score,
                'max_score' => $maxScore,
                'xp_delta' => $xpDelta,
                'status' => 'completed',
                'details' => $details,
                'completed_at' => now(),
            ]);

            if ($isNewBest) {
                if (! $best) {
                    $best = new MemberActivityBest();

                    $best->user_id = $user->id;
                    $best->activity_id = $activity->id;
                    $best->activity_version = $activity->version;
                }

                $best->best_score = $score;
                $best->max_score = $maxScore;
                $best->best_attempt_id = $attempt->id;
                $best->achieved_at = now();

                $best->save();
            }

            if ($xpDelta > 0) {
                XpTransaction::firstOrCreate(
                    [
                        'idempotency_key' => 'activity-attempt-' . $attempt->id,
                    ],
                    [
                        'user_id' => $user->id,
                        'track' => $activity->xp_track,
                        'amount' => $xpDelta,
                        'source_type' => 'activity_attempt',
                        'source_id' => $attempt->id,
                        'activity_attempt_id' => $attempt->id,
                        'description' => 'XP dari Game: ' . $activity->title,
                    ]
                );
            }

            return $attempt->fresh();
        });
    }

}
