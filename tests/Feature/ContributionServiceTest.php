<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\ContributionType;
use App\Models\ContributionSubmission;
use App\Models\XpTransaction;
use App\Services\ContributionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ContributionServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_xp_is_awarded_only_after_contribution_is_approved(): void
    {
        $member = User::factory()->create();
        $reviewer = User::factory()->create();

        $type = ContributionType::create([
            'name' => 'Puisi',
            'slug' => 'puisi-test',
            'description' => 'Kontribusi karya puisi',
            'xp_track' => 'ksatria',
            'xp_amount' => 10,
            'requires_evidence' => true,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $submission = ContributionSubmission::create([
            'user_id' => $member->id,
            'contribution_type_id' => $type->id,
            'title' => 'Puisi Literasi',
            'description' => 'Karya puisi tentang literasi',
            'evidence' => [
                'file' => 'bukti-puisi.pdf',
            ],
            'status' => 'pending',
            'xp_awarded' => 0,
        ]);

        // Sebelum disetujui, XP belum diberikan.
        $this->assertEquals(0, XpTransaction::count());

        $service = app(ContributionService::class);

        // Admin menyetujui kontribusi.
        $approved = $service->approve(
            $submission->id,
            $reviewer,
            'Karya telah diverifikasi.'
        );

        $this->assertEquals('approved', $approved->status);
        $this->assertEquals(10, $approved->xp_awarded);
        $this->assertEquals($reviewer->id, $approved->reviewed_by);

        // Pastikan XP tercatat satu kali.
        $this->assertEquals(1, XpTransaction::count());

        $transaction = XpTransaction::first();

        $this->assertEquals($member->id, $transaction->user_id);
        $this->assertEquals('ksatria', $transaction->track);
        $this->assertEquals(10, $transaction->amount);
        $this->assertEquals(
            'contribution_submission',
            $transaction->source_type
        );
    }

    public function test_approved_contribution_cannot_be_approved_twice(): void
    {
        $member = User::factory()->create();
        $reviewer = User::factory()->create();

        $type = ContributionType::create([
            'name' => 'Puisi',
            'slug' => 'puisi-test-2',
            'description' => 'Kontribusi karya puisi',
            'xp_track' => 'ksatria',
            'xp_amount' => 10,
            'requires_evidence' => true,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $submission = ContributionSubmission::create([
            'user_id' => $member->id,
            'contribution_type_id' => $type->id,
            'title' => 'Puisi Kedua',
            'description' => 'Karya puisi',
            'evidence' => [
                'file' => 'bukti-puisi-kedua.pdf',
            ],
            'status' => 'pending',
            'xp_awarded' => 0,
        ]);

        $service = app(ContributionService::class);

        $service->approve($submission->id, $reviewer);

        // Persetujuan kedua harus ditolak.
        try {
            $service->approve($submission->id, $reviewer);
            $this->fail('Kontribusi tidak boleh disetujui dua kali.');
        } catch (ValidationException $exception) {
            $this->assertNotEmpty($exception->errors());
        }

        // XP tetap hanya diberikan satu kali.
        $this->assertEquals(
            1,
            XpTransaction::where(
                'source_type',
                'contribution_submission'
            )->count()
        );
    }


    public function test_revision_does_not_award_xp(): void
    {
        $member = User::factory()->create();
        $reviewer = User::factory()->create();

        $type = ContributionType::create([
            'name' => 'Puisi',
            'slug' => 'puisi-revision-test',
            'description' => 'Pengujian revisi puisi',
            'xp_track' => 'ksatria',
            'xp_amount' => 10,
            'requires_evidence' => true,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $submission = ContributionSubmission::create([
            'user_id' => $member->id,
            'contribution_type_id' => $type->id,
            'title' => 'Puisi untuk Revisi',
            'description' => 'Karya puisi',
            'evidence' => ['file' => 'puisi.pdf'],
            'status' => 'pending',
            'xp_awarded' => 0,
        ]);

        $service = app(ContributionService::class);

        $result = $service->requestRevision(
            $submission->id,
            $reviewer,
            'Mohon perbaiki isi karya.'
        );

        $this->assertEquals('revision', $result->status);
        $this->assertEquals(0, $result->xp_awarded);
        $this->assertEquals(0, XpTransaction::count());
    }

    public function test_rejected_contribution_does_not_award_xp(): void
    {
        $member = User::factory()->create();
        $reviewer = User::factory()->create();

        $type = ContributionType::create([
            'name' => 'Puisi',
            'slug' => 'puisi-rejected-test',
            'description' => 'Pengujian penolakan puisi',
            'xp_track' => 'ksatria',
            'xp_amount' => 10,
            'requires_evidence' => true,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $submission = ContributionSubmission::create([
            'user_id' => $member->id,
            'contribution_type_id' => $type->id,
            'title' => 'Puisi Ditolak',
            'description' => 'Karya puisi',
            'evidence' => ['file' => 'puisi-ditolak.pdf'],
            'status' => 'pending',
            'xp_awarded' => 0,
        ]);

        $service = app(ContributionService::class);

        $result = $service->reject(
            $submission->id,
            $reviewer,
            'Karya belum memenuhi ketentuan.'
        );

        $this->assertEquals('rejected', $result->status);
        $this->assertEquals(0, $result->xp_awarded);
        $this->assertEquals(0, XpTransaction::count());
    }



    public function test_member_can_resubmit_revision_and_history_is_saved(): void
    {
        $member = User::factory()->create();
        $reviewer = User::factory()->create();

        $type = ContributionType::create([
            'name' => 'Puisi',
            'slug' => 'puisi-resubmit-test',
            'description' => 'Pengujian pengajuan ulang puisi',
            'xp_track' => 'ksatria',
            'xp_amount' => 10,
            'requires_evidence' => true,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $submission = ContributionSubmission::create([
            'user_id' => $member->id,
            'contribution_type_id' => $type->id,
            'title' => 'Puisi PANGLIMA',
            'description' => 'Karya awal',
            'evidence' => ['file' => 'puisi-awal.pdf'],
            'status' => 'pending',
            'xp_awarded' => 0,
        ]);

        $service = app(ContributionService::class);

        // Admin meminta revisi.
        $service->requestRevision(
            $submission->id,
            $reviewer,
            'Mohon perbaiki karya.'
        );

        // Anggota mengirim ulang karya yang sudah diperbaiki.
        $result = $service->resubmitRevision(
            $submission->id,
            $member,
            'Karya sudah diperbaiki.',
            ['file' => 'puisi-revisi.pdf']
        );

        $this->assertEquals('pending', $result->status);
        $this->assertEquals('Karya sudah diperbaiki.', $result->description);
        $this->assertEquals(
            'puisi-revisi.pdf',
            $result->evidence['file']
        );

        // Pastikan riwayat revisi tersimpan.
        $this->assertDatabaseHas('contribution_revisions', [
            'contribution_submission_id' => $submission->id,
            'submitted_by' => $member->id,
            'revision_number' => 1,
            'status' => 'pending',
        ]);

        // Pengajuan ulang belum menghasilkan XP.
        $this->assertEquals(0, XpTransaction::count());
    }



    public function test_approval_updates_latest_revision_history(): void
    {
        $member = User::factory()->create();
        $reviewer = User::factory()->create();

        $type = ContributionType::create([
            'name' => 'Puisi',
            'slug' => 'puisi-approval-history',
            'description' => 'Pengujian riwayat persetujuan',
            'xp_track' => 'ksatria',
            'xp_amount' => 10,
            'requires_evidence' => true,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $submission = ContributionSubmission::create([
            'user_id' => $member->id,
            'contribution_type_id' => $type->id,
            'title' => 'Puisi Persetujuan',
            'description' => 'Karya awal',
            'evidence' => ['file' => 'awal.pdf'],
            'status' => 'pending',
            'xp_awarded' => 0,
        ]);

        $service = app(ContributionService::class);

        $service->requestRevision(
            $submission->id,
            $reviewer,
            'Mohon perbaiki.'
        );

        $service->resubmitRevision(
            $submission->id,
            $member,
            'Karya diperbaiki.',
            ['file' => 'revisi.pdf']
        );

        $service->approve(
            $submission->id,
            $reviewer,
            'Karya sudah baik.'
        );

        $this->assertDatabaseHas('contribution_revisions', [
            'contribution_submission_id' => $submission->id,
            'revision_number' => 1,
            'status' => 'approved',
            'reviewed_by' => $reviewer->id,
            'review_notes' => 'Karya sudah baik.',
        ]);
    }

    public function test_second_revision_request_updates_latest_revision_history(): void
    {
        $member = User::factory()->create();
        $reviewer = User::factory()->create();

        $type = ContributionType::create([
            'name' => 'Puisi',
            'slug' => 'puisi-revision-history',
            'description' => 'Pengujian riwayat revisi',
            'xp_track' => 'ksatria',
            'xp_amount' => 10,
            'requires_evidence' => true,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $submission = ContributionSubmission::create([
            'user_id' => $member->id,
            'contribution_type_id' => $type->id,
            'title' => 'Puisi Revisi',
            'description' => 'Karya awal',
            'evidence' => ['file' => 'awal.pdf'],
            'status' => 'pending',
            'xp_awarded' => 0,
        ]);

        $service = app(ContributionService::class);

        $service->requestRevision(
            $submission->id,
            $reviewer,
            'Perbaiki karya.'
        );

        $service->resubmitRevision(
            $submission->id,
            $member,
            'Karya revisi pertama.',
            ['file' => 'revisi-1.pdf']
        );

        $service->requestRevision(
            $submission->id,
            $reviewer,
            'Masih perlu diperbaiki.'
        );

        $this->assertDatabaseHas('contribution_revisions', [
            'contribution_submission_id' => $submission->id,
            'revision_number' => 1,
            'status' => 'revision',
            'reviewed_by' => $reviewer->id,
            'review_notes' => 'Masih perlu diperbaiki.',
        ]);
    }

    public function test_rejection_updates_latest_revision_history(): void
    {
        $member = User::factory()->create();
        $reviewer = User::factory()->create();

        $type = ContributionType::create([
            'name' => 'Puisi',
            'slug' => 'puisi-rejection-history',
            'description' => 'Pengujian riwayat penolakan',
            'xp_track' => 'ksatria',
            'xp_amount' => 10,
            'requires_evidence' => true,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $submission = ContributionSubmission::create([
            'user_id' => $member->id,
            'contribution_type_id' => $type->id,
            'title' => 'Puisi Penolakan',
            'description' => 'Karya awal',
            'evidence' => ['file' => 'awal.pdf'],
            'status' => 'pending',
            'xp_awarded' => 0,
        ]);

        $service = app(ContributionService::class);

        $service->requestRevision(
            $submission->id,
            $reviewer,
            'Mohon perbaiki.'
        );

        $service->resubmitRevision(
            $submission->id,
            $member,
            'Karya diperbaiki.',
            ['file' => 'revisi.pdf']
        );

        $service->reject(
            $submission->id,
            $reviewer,
            'Karya tidak memenuhi ketentuan.'
        );

        $this->assertDatabaseHas('contribution_revisions', [
            'contribution_submission_id' => $submission->id,
            'revision_number' => 1,
            'status' => 'rejected',
            'reviewed_by' => $reviewer->id,
            'review_notes' => 'Karya tidak memenuhi ketentuan.',
        ]);
    }


}
