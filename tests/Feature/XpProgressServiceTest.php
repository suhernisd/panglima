<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\MemberProfile;
use App\Models\Desa;
use App\Models\Kecamatan;
use App\Models\XpTrackSetting;
use App\Models\XpTransaction;
use App\Services\XpProgressService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class XpProgressServiceTest extends TestCase
{
    use RefreshDatabase;


    
    private function createCompleteMember(): User
    {
        $kecamatan = Kecamatan::create([
            'kode' => 'TEST01',
            'nama' => 'Kecamatan Pengujian',
            'is_active' => true,
        ]);

        $desa = Desa::create([
            'kecamatan_id' => $kecamatan->id,
            'kode' => 'TEST001',
            'nama' => 'Desa Pengujian',
            'jenis' => 'desa',
            'is_active' => true,
        ]);

        $user = User::factory()->create();

        MemberProfile::create([
            'user_id' => $user->id,
            'nik' => '3200000000000001',
            'jenis_kelamin' => 'Laki-laki',
            'tahun_lahir' => 1990,
            'kecamatan_id' => $kecamatan->id,
            'desa_id' => $desa->id,
            'pendidikan_terakhir' => 'SMA',
            'pekerjaan' => 'Pelajar',
        ]);

        return $user->fresh();
    }


    private function addXp(User $user, string $track, int $amount): void
    {
        XpTransaction::create([
            'user_id' => $user->id,
            'track' => $track,
            'amount' => $amount,
            'source_type' => 'test',
            'idempotency_key' => uniqid('test_', true),
        ]);
    }

    public function test_member_without_xp_has_no_unlocked_status(): void
    {
        $user = $this->createCompleteMember();

        $progress = app(XpProgressService::class)->getProgress($user);

        $this->assertNull($progress['unlocked_status']);
        $this->assertSame('penjelajah', $progress['next_status']);
        $this->assertSame(0, $progress['progress_percent']);
    }

    public function test_member_unlocks_penjelajah_after_100_xp(): void
    {
        $user = $this->createCompleteMember();

        $this->addXp($user, 'penjelajah', 100);

        $progress = app(XpProgressService::class)->getProgress($user);

        $this->assertSame('penjelajah', $progress['unlocked_status']);
        $this->assertSame('cendekia', $progress['next_status']);
    }

    public function test_member_cannot_skip_status(): void
    {
        $user = $this->createCompleteMember();

        $this->addXp($user, 'cendekia', 500);
        $this->addXp($user, 'ksatria', 500);

        $progress = app(XpProgressService::class)->getProgress($user);

        $this->assertNull($progress['unlocked_status']);
        $this->assertSame('penjelajah', $progress['next_status']);
    }

    public function test_member_can_unlock_all_statuses(): void
    {
        $user = $this->createCompleteMember();

        $this->addXp($user, 'penjelajah', 100);
        $this->addXp($user, 'cendekia', 200);
        $this->addXp($user, 'ksatria', 300);
        $this->addXp($user, 'panglima', 400);

        $progress = app(XpProgressService::class)->getProgress($user);

        $this->assertSame('panglima', $progress['unlocked_status']);
        $this->assertTrue($progress['all_status_unlocked']);
    }

    public function test_negative_xp_does_not_make_progress_negative(): void
    {
        $user = $this->createCompleteMember();

        $this->addXp($user, 'penjelajah', -50);

        $progress = app(XpProgressService::class)->getProgress($user);

        $this->assertSame(0, $progress['xp']['penjelajah']);
        $this->assertSame(0, $progress['progress_percent']);
    }
}
