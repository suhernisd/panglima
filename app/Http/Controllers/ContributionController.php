<?php

namespace App\Http\Controllers;

use App\Models\ContributionSubmission;
use App\Models\ContributionType;
use App\Models\LiteracyDomain;
use App\Services\ContributionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class ContributionController extends Controller
{
    public function __construct(
        protected ContributionService $contributionService
    ) {}

    /**
     * Daftar kontribusi milik anggota yang sedang login.
     */
    public function index()
    {
        $contributions = ContributionSubmission::query()
            ->with(['contributionType', 'literacyDomain', 'reviewer'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('panglima.contributions.index', compact('contributions'));
    }

    /**
     * Form pengajuan kontribusi.
     */
    public function create()
    {
        $contributionTypes = ContributionType::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $literacyDomains = LiteracyDomain::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('panglima.contributions.create', compact(
            'contributionTypes',
            'literacyDomains'
        ));
    }

    /**
     * Menyimpan pengajuan kontribusi baru.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'contribution_type_id' => [
                'required',
                'integer',
                'exists:contribution_types,id',
            ],
            'literacy_domain_id' => [
                'required',
                'integer',
                'exists:literacy_domains,id',
            ],
            'title' => [
                'required',
                'string',
                'max:180',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'photo_evidence' => [
                'required',
                'array',
                'min:1',
                'max:5',
            ],
            'photo_evidence.*' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png',
                'max:10240',
            ],
            'journal_evidence' => [
                'nullable',
                'file',
                'mimes:pdf',
                'max:20480',
            ],
        ], [
            'photo_evidence.required' => 'Foto kegiatan wajib diunggah.',
            'photo_evidence.min' => 'Unggah minimal satu foto kegiatan.',
            'photo_evidence.max' => 'Maksimal lima foto kegiatan.',
            'photo_evidence.*.mimes' => 'Foto harus berformat JPG, JPEG, atau PNG.',
            'photo_evidence.*.max' => 'Ukuran setiap foto maksimal 10 MB.',
            'journal_evidence.mimes' => 'Jurnal kegiatan harus berformat PDF.',
            'journal_evidence.max' => 'Ukuran jurnal maksimal 20 MB.',
        ]);

        $contributionType = ContributionType::query()
            ->whereKey($data['contribution_type_id'])
            ->where('is_active', true)
            ->first();

        if (!$contributionType) {
            throw ValidationException::withMessages([
                'contribution_type_id' => 'Jenis kontribusi tidak tersedia.',
            ]);
        }

        $literacyDomain = LiteracyDomain::query()
            ->whereKey($data['literacy_domain_id'])
            ->where('is_active', true)
            ->first();

        if (!$literacyDomain) {
            throw ValidationException::withMessages([
                'literacy_domain_id' => 'Bidang literasi tidak tersedia.',
            ]);
        }

        $uploadedPaths = [];

        try {
            $photos = [];

            foreach ($request->file('photo_evidence', []) as $photo) {
                $photos[] = $this->storeEvidenceFile(
                    $photo,
                    $uploadedPaths
                );
            }

            $journal = null;

            if ($request->hasFile('journal_evidence')) {
                $journal = $this->storeEvidenceFile(
                    $request->file('journal_evidence'),
                    $uploadedPaths
                );
            }

            $this->contributionService->submit(Auth::user(), [
                'contribution_type_id' => $contributionType->id,
                'literacy_domain_id' => $literacyDomain->id,
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'evidence' => [
                    'photos' => $photos,
                    'journal' => $journal,
                ],
            ]);
        } catch (Throwable $exception) {
            $this->deleteUploadedFiles($uploadedPaths);

            throw $exception;
        }

        return redirect()
            ->route('panglima.contributions.index')
            ->with('success', 'Kontribusi berhasil diajukan dan menunggu verifikasi.');
    }

    /**
     * Detail kontribusi milik anggota.
     */
    public function show(int $id)
    {
        $contribution = ContributionSubmission::query()
            ->with([
                'contributionType',
                'literacyDomain',
                'reviewer',
                'revisions' => function ($query) {
                    $query->with(['submitter', 'reviewer'])
                        ->orderBy('revision_number');
                },
            ])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        $literacyDomains = LiteracyDomain::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('panglima.contributions.show', compact(
            'contribution',
            'literacyDomains'
        ));
    }

    /**
     * Mengirimkan perbaikan kontribusi.
     */
    public function resubmit(Request $request, int $id)
    {
        $contribution = ContributionSubmission::query()
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        if ($contribution->status !== 'revision') {
            abort(403, 'Kontribusi ini tidak sedang menunggu perbaikan.');
        }

        $data = $request->validate([
            'literacy_domain_id' => [
                'required',
                'integer',
                'exists:literacy_domains,id',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'photo_evidence' => [
                'sometimes',
                'array',
                'max:5',
            ],
            'photo_evidence.*' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png',
                'max:10240',
            ],
            'journal_evidence' => [
                'nullable',
                'file',
                'mimes:pdf',
                'max:20480',
            ],
        ], [
            'photo_evidence.max' => 'Maksimal lima foto kegiatan.',
            'photo_evidence.*.mimes' => 'Foto harus berformat JPG, JPEG, atau PNG.',
            'photo_evidence.*.max' => 'Ukuran setiap foto maksimal 10 MB.',
            'journal_evidence.mimes' => 'Jurnal kegiatan harus berformat PDF.',
            'journal_evidence.max' => 'Ukuran jurnal maksimal 20 MB.',
        ]);

        $literacyDomain = LiteracyDomain::query()
            ->whereKey($data['literacy_domain_id'])
            ->where('is_active', true)
            ->first();

        if (!$literacyDomain) {
            throw ValidationException::withMessages([
                'literacy_domain_id' => 'Bidang literasi tidak tersedia.',
            ]);
        }

        $evidence = $contribution->evidence ?? [];

        // Pertahankan foto sebelumnya jika tidak ada foto pengganti.
        $photos = $evidence['photos'] ?? [];

        // Jika anggota mengunggah foto baru, gunakan foto yang baru.
        if ($request->hasFile('photo_evidence')) {
            $photos = [];
        }

        // Pertahankan jurnal sebelumnya jika tidak ada jurnal pengganti.
        $journal = $evidence['journal'] ?? null;

        $uploadedPaths = [];

        try {
            if ($request->hasFile('photo_evidence')) {
                foreach ($request->file('photo_evidence') as $photo) {
                    $photos[] = $this->storeEvidenceFile(
                        $photo,
                        $uploadedPaths
                    );
                }
            }

            if ($request->hasFile('journal_evidence')) {
                $journal = $this->storeEvidenceFile(
                    $request->file('journal_evidence'),
                    $uploadedPaths
                );
            }

            if (empty($photos)) {
                throw ValidationException::withMessages([
                    'photo_evidence' => 'Bukti harus memiliki minimal satu foto kegiatan.',
                ]);
            }

            $this->contributionService->resubmitRevision(
                $contribution->id,
                Auth::user(),
                $data['description'] ?? null,
                [
                    'photos' => $photos,
                    'journal' => $journal,
                ],
                $literacyDomain->id
            );
        } catch (Throwable $exception) {
            $this->deleteUploadedFiles($uploadedPaths);

            throw $exception;
        }

        return redirect()
            ->route('panglima.contributions.show', $contribution->id)
            ->with('success', 'Perbaikan kontribusi berhasil dikirim dan menunggu verifikasi ulang.');
    }

    /**
     * Menyimpan satu berkas bukti ke storage public.
     */
    private function storeEvidenceFile($file, array &$uploadedPaths): array
    {
        $path = $file->store('contributions/evidence', 'public');

        if (!$path) {
            throw new \RuntimeException('Berkas bukti gagal disimpan.');
        }

        $uploadedPaths[] = $path;

        return [
            'path' => $path,
            'name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
        ];
    }

    /**
     * Menghapus berkas yang baru diunggah jika proses pengajuan gagal.
     */
    private function deleteUploadedFiles(array $paths): void
    {
        foreach ($paths as $path) {
            Storage::disk('public')->delete($path);
        }
    }
}
