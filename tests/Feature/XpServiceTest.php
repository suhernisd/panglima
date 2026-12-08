<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\LiteracyDomain;
use App\Models\Activity;
use App\Models\ActivityAttempt;
use App\Models\MemberActivityBest;
use App\Models\XpTransaction;
use App\Services\XpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class XpServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_xp_only_increases_when_new_best_score_is_achieved(): void
    {
        $user = User::factory()->create();

        $domain = LiteracyDomain::create([
            'name' => 'Literasi Digital',
            'slug' => 'literasi-digital',
            'description' => 'Pengujian literasi digital',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $activity = Activity::create([
            'literacy_domain_id' => $domain->id,
            'title' => 'Kuis Literasi Digital',
            'slug' => 'kuis-literasi-digital',
            'description' => 'Kuis untuk pengujian XP',
            'instructions' => 'Jawab pertanyaan dengan benar',
            'type' => 'quiz',
            'xp_track' => 'penjelajah',
            'scoring_enabled' => true,
            'max_score' => 100,
            'version' => 1,
            'status' => 'published',
        ]);

        $service = app(XpService::class);

        // Percobaan pertama: skor 60
        $attempt1 = $service->recordScore($user, $activity, 60);

        $this->assertEquals(60, $attempt1->xp_delta);

        // Percobaan kedua: skor 80
        $attempt2 = $service->recordScore($user, $activity, 80);

        $this->assertEquals(20, $attempt2->xp_delta);

        // Percobaan ketiga: skor 70
        $attempt3 = $service->recordScore($user, $activity, 70);

        $this->assertEquals(0, $attempt3->xp_delta);

        // Percobaan keempat: skor 95
        $attempt4 = $service->recordScore($user, $activity, 95);

        $this->assertEquals(15, $attempt4->xp_delta);

        // Total XP dari aktivitas ini harus 95
        $this->assertEquals(
            95,
            XpTransaction::where('user_id', $user->id)
                ->where('source_type', 'activity_attempt')
                ->sum('amount')
        );

        // Best Score harus 95
        $this->assertEquals(
            95,
            MemberActivityBest::where('user_id', $user->id)
                ->where('activity_id', $activity->id)
                ->value('best_score')
        );

        // Semua empat percobaan tetap tersimpan
        $this->assertEquals(
            4,
            ActivityAttempt::where('user_id', $user->id)
                ->where('activity_id', $activity->id)
                ->count()
        );
    }
}
