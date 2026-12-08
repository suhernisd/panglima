<?php

namespace App\Services;

use App\Models\WorkType;
use App\Models\LiteraryWork;
use App\Models\WorkRevision;
use App\Models\User;
use App\Models\XpTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LiteraryWorkService
{
    /**
     * Mengambil riwayat revisi terbaru.
     */
    private function latestRevision(
        LiteraryWork $work
    ): ?WorkRevision {
        return $work->revisions()
            ->orderByDesc('revision_number')
            ->lockForUpdate()
            ->first();
    }

    /**
     * Memperbarui status riwayat revisi terbaru.
     */
    private function updateLatestRevision(
        LiteraryWork $work,
        User $reviewer,
        string $status,
        ?string $notes
    ): void {
        $revision = $this->latestRevision($work);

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
     * Memastikan karya memiliki file atau tautan.
     */
    private function validateWorkContent(
        LiteraryWork $work
    ): void {
        if (
            empty($work->file_path) &&
            empty($work->youtube_url) &&
            empty($work->external_url)
        ) {
            throw ValidationException::withMessages([
                'file' => 'File atau tautan karya belum tersedia.',
            ]);
        }
    }



    /**
     * Mengajukan karya literasi baru.
     */
    public function submit(
        User $member,
        array $data
    ): LiteraryWork {
        return DB::transaction(function () use (
            $member,
            $data
        ) {
            $type = WorkType::whereKey($data['work_type_id'] ?? null)
                ->where('is_active', true)
                ->first();

            if (!$type) {
                throw ValidationException::withMessages([
                    'work_type_id' => 'Jenis karya tidak tersedia.',
                ]);
            }

            $filePath = $data['file_path'] ?? null;
            $youtubeUrl = $data['youtube_url'] ?? null;
            $externalUrl = $data['external_url'] ?? null;

            // Satu karya hanya boleh memiliki satu sumber utama.
            $sourceCount = collect([
                $filePath,
                $youtubeUrl,
                $externalUrl,
            ])->filter(fn ($value) => filled($value))->count();

            if ($sourceCount !== 1) {
                throw ValidationException::withMessages([
                    'file' => 'Karya harus memiliki satu file utama atau satu tautan.',
                ]);
            }

            $workData = [
                'user_id' => $member->id,
                'work_type_id' => $type->id,
                'literacy_domain_id' => $data['literacy_domain_id'],
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'file_path' => $filePath,
                'file_name' => $data['file_name'] ?? null,
                'file_type' => $data['file_type'] ?? null,
                'cover_path' => $data['cover_path'] ?? null,
                'youtube_url' => $youtubeUrl,
                'external_url' => $externalUrl,
                'status' => 'pending',
            ];

            $work = LiteraryWork::create($workData);

            // Simpan snapshot pengajuan pertama.
            $work->revisions()->create([
                'submitted_by' => $member->id,
                'literacy_domain_id' => $work->literacy_domain_id,
                'revision_number' => 1,
                'title' => $work->title,
                'description' => $work->description,
                'file_path' => $work->file_path,
                'file_name' => $work->file_name,
                'file_type' => $work->file_type,
                'cover_path' => $work->cover_path,
                'youtube_url' => $work->youtube_url,
                'external_url' => $work->external_url,
                'status' => 'pending',
            ]);

            return $work;
        });
    }




    /**
     * Menyetujui karya dan memberikan XP satu kali.
     */
    public function approve(
        int $workId,
        User $reviewer,
        ?string $notes = null
    ): LiteraryWork {
        return DB::transaction(function () use (
            $workId,
            $reviewer,
            $notes
        ) {
            $work = LiteraryWork::whereKey($workId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($work->status !== 'pending') {
                throw ValidationException::withMessages([
                    'work' => 'Pengajuan karya ini sudah diproses.',
                ]);
            }

            $type = $work->workType;

            if (!$type || !$type->is_active) {
                throw ValidationException::withMessages([
                    'work_type' => 'Jenis karya tidak aktif.',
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
                    'work_type' => 'Jalur XP tidak valid.',
                ]);
            }

            $this->validateWorkContent($work);

            $user = User::whereKey($work->user_id)
                ->lockForUpdate()
                ->firstOrFail();

            $xpAmount = $type->xp_amount;

            $work->status = 'approved';
            $work->xp_awarded = $xpAmount;
            $work->reviewed_by = $reviewer->id;
            $work->reviewed_at = now();
            $work->review_notes = $notes;
            $work->save();

            // Sinkronkan riwayat revisi terbaru.
            $this->updateLatestRevision(
                $work,
                $reviewer,
                'approved',
                $notes
            );

            // XP hanya diberikan satu kali untuk satu karya.
            if ($xpAmount > 0) {
                XpTransaction::create([
                    'user_id' => $user->id,
                    'track' => $type->xp_track,
                    'amount' => $xpAmount,
                    'source_type' => 'literary_work',
                    'source_id' => $work->id,
                    'idempotency_key' =>
                        'literary-work-' . $work->id,
                    'description' =>
                        'Karya literasi disetujui: ' . $work->title,
                ]);
            }

            return $work;
        });
    }

    /**
     * Meminta anggota memperbaiki karya.
     */
    public function requestRevision(
        int $workId,
        User $reviewer,
        string $notes
    ): LiteraryWork {
        return DB::transaction(function () use (
            $workId,
            $reviewer,
            $notes
        ) {
            $work = LiteraryWork::whereKey($workId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($work->status !== 'pending') {
                throw ValidationException::withMessages([
                    'work' => 'Pengajuan karya ini sudah diproses.',
                ]);
            }

            $work->status = 'revision';
            $work->reviewed_by = $reviewer->id;
            $work->reviewed_at = now();
            $work->review_notes = $notes;
            $work->save();

            $this->updateLatestRevision(
                $work,
                $reviewer,
                'revision',
                $notes
            );

            return $work;
        });
    }

    /**
     * Menolak pengajuan karya.
     */
    public function reject(
        int $workId,
        User $reviewer,
        string $notes
    ): LiteraryWork {
        return DB::transaction(function () use (
            $workId,
            $reviewer,
            $notes
        ) {
            $work = LiteraryWork::whereKey($workId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($work->status !== 'pending') {
                throw ValidationException::withMessages([
                    'work' => 'Pengajuan karya ini sudah diproses.',
                ]);
            }

            $work->status = 'rejected';
            $work->reviewed_by = $reviewer->id;
            $work->reviewed_at = now();
            $work->review_notes = $notes;
            $work->save();

            $this->updateLatestRevision(
                $work,
                $reviewer,
                'rejected',
                $notes
            );

            return $work;
        });
    }

    /**
     * Mengirim ulang karya setelah diperbaiki.
     */
    public function resubmitRevision(
        int $workId,
        User $member,
        array $data
    ): LiteraryWork {
        return DB::transaction(function () use (
            $workId,
            $member,
            $data
        ) {
            $work = LiteraryWork::whereKey($workId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($work->user_id !== $member->id) {
                throw ValidationException::withMessages([
                    'work' => 'Anda tidak memiliki akses ke karya ini.',
                ]);
            }

            if ($work->status !== 'revision') {
                throw ValidationException::withMessages([
                    'work' => 'Karya ini tidak sedang menunggu revisi.',
                ]);
            }

            $allowedFields = [
                'title',
                'description',
                'file_path',
                'file_name',
                'file_type',
                'cover_path',
                'youtube_url',
                'external_url',
                'literacy_domain_id',
            ];

            $revisionData = [];

            foreach ($allowedFields as $field) {
                if (array_key_exists($field, $data)) {
                    $revisionData[$field] = $data[$field];
                }
            }

            $updatedContent = array_merge(
                $work->only($allowedFields),
                $revisionData
            );

            if (
                empty($updatedContent['file_path']) &&
                empty($updatedContent['youtube_url']) &&
                empty($updatedContent['external_url'])
            ) {
                throw ValidationException::withMessages([
                    'file' => 'File atau tautan karya wajib tersedia.',
                ]);
            }

            $lastRevisionNumber = $work->revisions()
                ->max('revision_number') ?? 0;

            WorkRevision::create([
                'literary_work_id' => $work->id,
                'submitted_by' => $member->id,
                'literacy_domain_id' => $updatedContent['literacy_domain_id'],
                'revision_number' => $lastRevisionNumber + 1,
                'title' => $updatedContent['title'],
                'description' => $updatedContent['description'],
                'file_path' => $updatedContent['file_path'],
                'file_name' => $updatedContent['file_name'],
                'file_type' => $updatedContent['file_type'],
                'cover_path' => $updatedContent['cover_path'],
                'youtube_url' => $updatedContent['youtube_url'],
                'external_url' => $updatedContent['external_url'],
                'submission_notes' => $data['submission_notes'] ?? null,
                'status' => 'pending',
            ]);

            $work->fill($revisionData);

            $work->status = 'pending';
            $work->reviewed_by = null;
            $work->reviewed_at = null;
            $work->review_notes = null;
            $work->save();

            return $work;
        });
    }
}
