<?php

namespace App\Http\Controllers;

use App\Services\XpProgressService;
use Illuminate\Support\Facades\Auth;

class LiteracyJourneyController extends Controller
{
    public function index(XpProgressService $xpProgressService)
    {
        $user = Auth::user();

        // Ambil progres XP dari sistem PANGLIMA
        $progress = $xpProgressService->getProgress($user);

        // Data empat wilayah kerajaan
        $journeyDefinitions = [
            'penjelajah' => [
                'number' => '01',
                'name' => 'Penjelajah',
                'title' => 'Kerajaan Penjelajah',
                'description' => 'Menemukan dan mengakses informasi.',
                'region' => 'Gerbang Pengetahuan',
            ],
            'cendekia' => [
                'number' => '02',
                'name' => 'Cendekia',
                'title' => 'Kerajaan Cendekia',
                'description' => 'Memahami dan mengolah pengetahuan.',
                'region' => 'Perpustakaan Agung',
            ],
            'ksatria' => [
                'number' => '03',
                'name' => 'Ksatria',
                'title' => 'Kerajaan Ksatria',
                'description' => 'Berkarya dan mengembangkan gagasan.',
                'region' => 'Benteng Karya',
            ],
            'panglima' => [
                'number' => '04',
                'name' => 'Panglima',
                'title' => 'Istana Panglima',
                'description' => 'Memberi dampak bagi masyarakat.',
                'region' => 'Puncak Kerajaan',
            ],
        ];

        $settings = collect($progress['tracks'])
            ->keyBy('track');

        $journeyTracks = [];

        foreach ($journeyDefinitions as $key => $definition) {
            $currentXp = (int) ($progress['xp'][$key] ?? 0);

            $targetXp = (int) (
                $settings->get($key)?->minimum_xp ?? 500
            );

            $journeyTracks[] = array_merge($definition, [
                'track' => $key,
                'xp' => $currentXp,
                'target_xp' => $targetXp,
                'remaining_xp' => max(0, $targetXp - $currentXp),
                'progress_percent' => $targetXp > 0
                    ? min(100, (int) floor(
                        ($currentXp / $targetXp) * 100
                    ))
                    : 0,
                'is_completed' => $currentXp >= $targetXp,
            ]);
        }

        return view(
            'panglima.literacy-journey.index',
            compact('journeyTracks', 'progress')
        );
    }
}
