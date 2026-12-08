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
     *
     * XP hanya diberikan sebesar peningkatan skor terbaik.
     */
    public function recordScore(
        User $user,
        Activity $activity,
        int $score,
        int $maxScore,
        array $details = []
    ): ActivityAttempt {

        return DB::transaction(function () use (
            $user,
            $activity,
            $score,
            $maxScore,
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

            // Validasi nilai maksimal dan skor aktual.
            if ($maxScore <= 0) {
                throw ValidationException::withMessages([
                    'max_score' => 'Nilai maksimal aktivitas tidak valid.',
                ]);
            }

            if ($score < 0 || $score > $maxScore) {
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
                'max_score' => $maxScore,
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
                $best->max_score = $maxScore;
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
}
