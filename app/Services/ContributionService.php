<?php

namespace App\Services;

use App\Models\ContributionRevision;
use App\Models\ContributionSubmission;
use App\Models\ContributionType;
use App\Models\LiteracyDomain;
use App\Models\User;
use App\Models\XpTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ContributionService
{
    /**
     * Mengambil riwayat revisi terbaru.
     */
    private function latestRevision(
        ContributionSubmission $submission
    ): ?ContributionRevision {

        return ContributionRevision::where(
            'contribution_submission_id',
            $submission->id
        )
            ->orderByDesc('revision_number')
            ->lockForUpdate()
            ->first();
    }

    /**
     * Memperbarui status riwayat revisi terbaru.
     */
    private function updateLatestRevision(
        ContributionSubmission $submission,
        User $reviewer,
        string $status,
        ?string $notes
    ): void {

        $revision = $this->latestRevision($submission);

        if (!$revision) {
            return;
        }

        $revision->status = $status;
        $revision->reviewed_by = $reviewer->id;
        $revision->reviewed_at = now();
        $revision->review_notes = $notes;
        $revision->save();
    }

    /**
     * Pengajuan kontribusi pertama kali.
     */
    public function submit(
        User $member,
        array $data
    ): ContributionSubmission {

        return DB::transaction(function () use ($member, $data) {

            $type = ContributionType::whereKey(
                $data['contribution_type_id']
            )
                ->where('is_active', true)
                ->first();

            if (!$type) {
                throw ValidationException::withMessages([
                    'contribution_type_id' =>
                        'Jenis kontribusi tidak tersedia atau tidak aktif.',
                ]);
            }

            $domain = LiteracyDomain::whereKey(
                $data['literacy_domain_id']
            )
                ->where('is_active', true)
                ->first();

            if (!$domain) {
                throw ValidationException::withMessages([
                    'literacy_domain_id' =>
                        'Domain Literasi tidak tersedia atau tidak aktif.',
                ]);
            }

            $evidence = $data['evidence'] ?? [];

            $photos = $evidence['photos'] ?? [];

            if ($type->requires_evidence && empty($photos)) {
                throw ValidationException::withMessages([
                    'evidence' =>
                        'Foto bukti kontribusi wajib disertakan.',
                ]);
            }

            $submission = ContributionSubmission::create([
                'user_id' => $member->id,
                'contribution_type_id' => $type->id,
                'literacy_domain_id' => $domain->id,
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'evidence' => $evidence,
                'status' => 'pending',
                'xp_awarded' => 0,
            ]);

            // Catat pengajuan pertama sebagai revisi pertama.
            ContributionRevision::create([
                'contribution_submission_id' => $submission->id,
                'submitted_by' => $member->id,
                'revision_number' => 1,
                'description' => $submission->description,
                'evidence' => $evidence,
                'status' => 'pending',
            ]);

            return $submission;
        });
    }

    /**
     * Menyetujui kontribusi dan memberikan XP satu kali.
     */

    /**
     * Menyetujui kontribusi dan memberikan XP satu kali.
     */
    public function approve(
        int $submissionId,
        User $reviewer,
        ?string $notes = null
    ): ContributionSubmission {

        return DB::transaction(function () use (
            $submissionId,
            $reviewer,
            $notes
        ) {

            $submission = ContributionSubmission::whereKey($submissionId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($submission->status !== 'pending') {
                throw ValidationException::withMessages([
                    'submission' => 'Pengajuan ini sudah diproses.',
                ]);
            }

            $type = $submission->contributionType;

            if (!$type || !$type->is_active) {
                throw ValidationException::withMessages([
                    'contribution_type' => 'Jenis kontribusi tidak aktif.',
                ]);
            }

            $validTracks = [
                'penjelajah',
                'cendekia',
                'ksatria',
                'panglima',
            ];

            if (!in_array($type->xp_track, $validTracks, true)) {
                throw ValidationException::withMessages([
                    'contribution_type' => 'Jalur XP tidak valid.',
                ]);
            }

            $evidence = $submission->evidence ?? [];
            $photos = $evidence['photos'] ?? [];
            $journal = $evidence['journal'] ?? null;

            if ($type->requires_evidence && empty($photos)) {
                throw ValidationException::withMessages([
                    'evidence' => 'Foto bukti kontribusi belum tersedia.',
                ]);
            }

            // Tentukan XP berdasarkan kelengkapan bukti.
            $hasJournal = !empty($journal['path']);

            $xpAmount = $hasJournal
                ? (int) $type->xp_amount_with_journal
                : (int) $type->xp_amount;

            $user = User::whereKey($submission->user_id)
                ->lockForUpdate()
                ->firstOrFail();

            $submission->status = 'approved';
            $submission->xp_awarded = $xpAmount;
            $submission->reviewed_by = $reviewer->id;
            $submission->reviewed_at = now();
            $submission->review_notes = $notes;
            $submission->save();

            $this->updateLatestRevision(
                $submission,
                $reviewer,
                'approved',
                $notes
            );

            if ($xpAmount > 0) {
                XpTransaction::create([
                    'user_id' => $user->id,
                    'track' => $type->xp_track,
                    'amount' => $xpAmount,
                    'source_type' => 'contribution_submission',
                    'source_id' => $submission->id,
                    'idempotency_key' =>
                        'contribution-submission-' . $submission->id,
                    'description' =>
                        'Kontribusi disetujui: ' . $submission->title,
                ]);
            }

            return $submission;
        });
    }

   
    /**
     * Mengembalikan pengajuan untuk diperbaiki.
     */
    public function requestRevision(
        int $submissionId,
        User $reviewer,
        string $notes
    ): ContributionSubmission {

        return DB::transaction(function () use (
            $submissionId,
            $reviewer,
            $notes
        ) {

            $submission = ContributionSubmission::whereKey($submissionId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($submission->status !== 'pending') {
                throw ValidationException::withMessages([
                    'submission' => 'Pengajuan ini sudah diproses.',
                ]);
            }

            $submission->status = 'revision';
            $submission->reviewed_by = $reviewer->id;
            $submission->reviewed_at = now();
            $submission->review_notes = $notes;
            $submission->save();

            $this->updateLatestRevision(
                $submission,
                $reviewer,
                'revision',
                $notes
            );

            return $submission;
        });
    }

    /**
     * Menolak pengajuan.
     */
    public function reject(
        int $submissionId,
        User $reviewer,
        string $notes
    ): ContributionSubmission {

        return DB::transaction(function () use (
            $submissionId,
            $reviewer,
            $notes
        ) {

            $submission = ContributionSubmission::whereKey($submissionId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($submission->status !== 'pending') {
                throw ValidationException::withMessages([
                    'submission' => 'Pengajuan ini sudah diproses.',
                ]);
            }

            $submission->status = 'rejected';
            $submission->reviewed_by = $reviewer->id;
            $submission->reviewed_at = now();
            $submission->review_notes = $notes;
            $submission->save();

            $this->updateLatestRevision(
                $submission,
                $reviewer,
                'rejected',
                $notes
            );

            return $submission;
        });
    }

    /**
     * Mengirim ulang kontribusi setelah diperbaiki.
     *
     * literacyDomainId bersifat opsional agar domain lama
     * tetap digunakan jika tidak ada perubahan domain.
     */
    public function resubmitRevision(
        int $submissionId,
        User $member,
        ?string $description,
        ?array $evidence,
        ?int $literacyDomainId = null
    ): ContributionSubmission {

        return DB::transaction(function () use (
            $submissionId,
            $member,
            $description,
            $evidence,
            $literacyDomainId
        ) {

            $submission = ContributionSubmission::whereKey($submissionId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($submission->user_id !== $member->id) {
                throw ValidationException::withMessages([
                    'submission' =>
                        'Anda tidak memiliki akses ke pengajuan ini.',
                ]);
            }

            if ($submission->status !== 'revision') {
                throw ValidationException::withMessages([
                    'submission' =>
                        'Pengajuan ini tidak sedang menunggu revisi.',
                ]);
            }

            $type = $submission->contributionType;

            if (!$type || !$type->is_active) {
                throw ValidationException::withMessages([
                    'contribution_type' =>
                        'Jenis kontribusi tidak aktif.',
                ]);
            }

            $domainId = $literacyDomainId
                ?? $submission->literacy_domain_id;

            $domain = LiteracyDomain::whereKey($domainId)
                ->where('is_active', true)
                ->first();

            if (!$domain) {
                throw ValidationException::withMessages([
                    'literacy_domain_id' =>
                        'Domain Literasi tidak tersedia atau tidak aktif.',
                ]);
            }

            $evidence = $evidence ?? [];

            $photos = $evidence['photos'] ?? [];

            if ($type->requires_evidence && empty($photos)) {
                throw ValidationException::withMessages([
                    'evidence' => 'Foto bukti revisi wajib disertakan.',
                ]);
            }

            $lastRevisionNumber = ContributionRevision::where(
                'contribution_submission_id',
                $submission->id
            )
                ->lockForUpdate()
                ->max('revision_number') ?? 0;

            ContributionRevision::create([
                'contribution_submission_id' => $submission->id,
                'submitted_by' => $member->id,
                'revision_number' => $lastRevisionNumber + 1,
                'description' => $description,
                'evidence' => $evidence,
                'status' => 'pending',
            ]);

            $submission->description = $description;
            $submission->evidence = $evidence;
            $submission->literacy_domain_id = $domain->id;
            $submission->status = 'pending';
            $submission->reviewed_by = null;
            $submission->reviewed_at = null;
            $submission->review_notes = null;
            $submission->save();

            return $submission;
        });
    }
}
