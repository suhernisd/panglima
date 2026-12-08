<?php

namespace App\Services;

use App\Models\User;
use App\Models\XpTrackSetting;
use App\Models\XpTransaction;

class XpProgressService
{
    public function getProgress(User $user): array
    {
    $trackOrder = [
        'penjelajah' => 1,
        'cendekia' => 2,
        'ksatria' => 3,
        'panglima' => 4,
    ];

    $tracks = XpTrackSetting::all()
        ->sortBy(fn ($track) => $trackOrder[$track->track] ?? 99)
        ->values();

        $xpTotals = XpTransaction::query()
            ->where('user_id', $user->id)
            ->selectRaw('track, SUM(amount) as total_xp')
            ->groupBy('track')
            ->pluck('total_xp', 'track');

        $totals = [];

        foreach ($tracks as $track) {
            $totals[$track->track] = max(
                0,
                (int) ($xpTotals[$track->track] ?? 0)
            );
        }

        $profileComplete = $user->hasCompleteMemberProfile();

        $unlockedStatus = null;
        $nextStatus = null;
        $nextThreshold = null;

        foreach ($tracks as $track) {
            $currentXp = $totals[$track->track] ?? 0;

            if (
                $track->track === 'penjelajah'
                && ! $profileComplete
            ) {
                $nextStatus = $track->track;
                $nextThreshold = $track->minimum_xp;
                break;
            }

            if ($currentXp < $track->minimum_xp) {
                $nextStatus = $track->track;
                $nextThreshold = $track->minimum_xp;
                break;
            }

            $unlockedStatus = $track->track;
        }

        $currentXp = $nextStatus
            ? ($totals[$nextStatus] ?? 0)
            : 0;

        $progressPercent = $nextThreshold
            ? min(100, (int) floor(
                ($currentXp / $nextThreshold) * 100
            ))
            : 100;

        return [
            'xp' => $totals,

             // Konfigurasi status dari database
            'tracks' => $tracks,

            'unlocked_status' => $unlockedStatus,
            'next_status' => $nextStatus,
            'next_threshold' => $nextThreshold,
            'next_status_xp' => $currentXp,
            'progress_percent' => $progressPercent,
            'profile_complete' => $profileComplete,
            'all_status_unlocked' => $unlockedStatus === 'panglima',
        ];
    }
}
