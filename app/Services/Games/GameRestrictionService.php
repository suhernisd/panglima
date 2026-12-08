<?php

namespace App\Services\Games;

use App\Models\User;
use App\Models\Activity;
use App\Models\ActivityAttempt;
use App\Models\MemberGameProgress;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GameRestrictionService
{
    public const MAX_LOSSES = 3;

    public const MINIMUM_QUIZ_SCORE = 70;

    /**
     * Memeriksa apakah anggota masih boleh memainkan Game.
     */
    public function assertCanPlay(
        User $user,
        Activity $activity
    ): void {
        $progress = MemberGameProgress::where('user_id', $user->id)
            ->where('activity_id', $activity->id)
            ->first();

        if ($progress && $progress->is_locked) {
            throw ValidationException::withMessages([
                'game' => 'Game terkunci karena Anda sudah kalah 3 kali. Silakan selesaikan materi literasi dan kuis pemahaman terlebih dahulu.',
            ]);
        }
    }

    /**
     * Mencatat satu kekalahan yang sudah divalidasi oleh adapter Game.
     *
     * Satu ActivityAttempt hanya boleh dihitung satu kali.
     */
    public function recordLoss(
        User $user,
        Activity $activity,
        ActivityAttempt $attempt
    ): MemberGameProgress {
        return DB::transaction(function () use (
            $user,
            $activity,
            $attempt
        ) {
            // Mengunci akun agar pencatatan kekalahan berurutan.
            User::whereKey($user->id)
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
                    'game' => 'Percobaan Game tidak valid.',
                ]);
            }

            if ($attempt->status !== 'completed') {
                throw ValidationException::withMessages([
                    'game' => 'Percobaan Game belum diselesaikan.',
                ]);
            }

            $details = $attempt->details ?? [];

            if (($details['outcome'] ?? null) !== 'loss') {
                throw ValidationException::withMessages([
                    'game' => 'Percobaan ini tidak tercatat sebagai kekalahan.',
                ]);
            }

            // Cegah satu percobaan dihitung lebih dari sekali.
            if (!empty($details['loss_counted_at'])) {
                return MemberGameProgress::where('user_id', $user->id)
                    ->where('activity_id', $activity->id)
                    ->firstOrFail();
            }

            $progress = MemberGameProgress::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'activity_id' => $activity->id,
                ],
                [
                    'loss_count' => 0,
                    'is_locked' => false,
                ]
            );

            $progress = MemberGameProgress::whereKey($progress->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Game yang sudah terkunci tidak menambah kekalahan lagi.
            if (!$progress->is_locked) {
                $progress->loss_count++;

                if ($progress->loss_count >= self::MAX_LOSSES) {
                    $progress->loss_count = self::MAX_LOSSES;
                    $progress->is_locked = true;
                    $progress->locked_at = now();
                }

                $progress->save();
            }

            // Tandai percobaan sebagai sudah dihitung.
            $details['loss_counted_at'] = now()->toISOString();

            $attempt->details = $details;
            $attempt->save();

            return $progress->fresh();
        });
    }

    /**
     * Mengambil progres pembatasan anggota pada satu Game.
     */
    public function getProgress(
        User $user,
        Activity $activity
    ): MemberGameProgress {
        return MemberGameProgress::firstOrCreate(
            [
                'user_id' => $user->id,
                'activity_id' => $activity->id,
            ],
            [
                'loss_count' => 0,
                'is_locked' => false,
            ]
        );
    }
}
