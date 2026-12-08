<?php

namespace App\Http\Controllers;

use App\Models\LiteraryWork;
use App\Models\WorkType;
use App\Models\LiteracyDomain;
use App\Services\LiteraryWorkService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;


class LiteraryWorkController extends Controller
{
    /**
     * Menampilkan daftar karya milik anggota.
     */
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $works = $user
            ->literaryWorks()
            ->with('workType')
            ->latest()
            ->paginate(10);

        return view('panglima.literary-works.index', compact('works'));
    }

    /**
     * Menampilkan formulir pengajuan karya.
     */
    public function create()
    {
        $workTypes = WorkType::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $literacyDomains = LiteracyDomain::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('panglima.literary-works.create', compact('workTypes','literacyDomains'));
    }

    /**
     * Menyimpan pengajuan karya baru.
     */
    public function store(Request $request, LiteraryWorkService $service)
    {
        $validated = $request->validate([
            'work_type_id' => ['required', 'integer', 'exists:work_types,id'],
            'literacy_domain_id' => [
                'required',
                'integer',
                'exists:literacy_domains,id',
            ],
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        $workType = WorkType::where('id', $validated['work_type_id'])
            ->where('is_active', true)
            ->first();

        if (!$workType) {
            throw ValidationException::withMessages([
                'work_type_id' => 'Jenis karya tidak tersedia atau sudah dinonaktifkan.',
            ]);
        }

        /* PASTIKAN DOMAIN AKTIF */
        $domain = LiteracyDomain::where('id', $validated['literacy_domain_id'])
            ->where('is_active', true)
            ->first();

        if (!$domain) {
            throw ValidationException::withMessages([
                'literacy_domain_id' => 'Domain literasi tidak tersedia atau sudah dinonaktifkan.',
            ]);
        }


        $rules = [
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ];

        switch ($workType->submission_type) {
            case 'pdf':
                $rules['file'] = ['required', 'file', 'mimes:pdf', 'max:20480'];
                break;

            case 'image':
                $rules['file'] = ['required', 'image', 'mimes:jpg,jpeg,png', 'max:20480'];
                break;

            case 'youtube':
                $rules['youtube_url'] = ['required', 'url', 'max:2048'];
                break;

            case 'external':
                $rules['external_url'] = ['required', 'url', 'max:2048'];
                break;

            default:
                throw ValidationException::withMessages([
                    'work_type_id' => 'Format pengiriman jenis karya belum dikonfigurasi.',
                ]);
        }

        $content = $request->validate($rules);

        $this->validateSourceFields($request, $workType->submission_type);

        if ($workType->submission_type === 'youtube') {
            $this->validateYoutubeUrl($content['youtube_url']);
        }

        $uploadedPaths = [];

        try {
            $filePath = null;
            $fileName = null;
            $fileType = null;
            $coverPath = null;

            if ($request->hasFile('file')) {
                $file = $request->file('file');

                $filePath = $file->store('literary-works/files', 'public');
                $uploadedPaths[] = $filePath;

                $fileName = $file->getClientOriginalName();
                $fileType = strtolower($file->getClientOriginalExtension());
            }

            if ($request->hasFile('cover')) {
                $coverPath = $request->file('cover')
                    ->store('literary-works/covers', 'public');

                $uploadedPaths[] = $coverPath;
            }

            $service->submit(Auth::user(), [
                'work_type_id' => $validated['work_type_id'],
                'literacy_domain_id' => $domain->id,
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'file_path' => $filePath,
                'file_name' => $fileName,
                'file_type' => $fileType,
                'cover_path' => $coverPath,
                'youtube_url' => $content['youtube_url'] ?? null,
                'external_url' => $content['external_url'] ?? null,
            ]);
        } catch (\Throwable $exception) {
            if ($uploadedPaths) {
                Storage::disk('public')->delete($uploadedPaths);
            }

            throw $exception;
        }

        return redirect()
            ->route('panglima.literary-works.index')
            ->with('success', 'Karya literasi berhasil diajukan dan menunggu pemeriksaan admin.');
    }

    /**
     * Menampilkan detail karya milik anggota.
     */
    public function show(int $id)
    {
        $work = LiteraryWork::with([
            'workType',
            'user',
            'revisions' => function ($query) {
                $query->orderByDesc('revision_number');
            },
            'revisions.submitter',
            'revisions.reviewer',
            'reviewer',
        ])->withCount('likes')->findOrFail($id);

        $isOwner = Auth::check() && $work->user_id === Auth::id();

        if ($work->status !== 'approved' && !$isOwner) {
            abort(404, 'Karya tidak ditemukan.');
        }

        $comments = $work->comments()
            ->whereNull('parent_id')
            ->where('status', 'visible')
            ->with([
                'user',
                'replies.user',
            ])
            ->latest()
            ->get();

        $isLiked = Auth::check()
            ? $work->likes()->where('user_id', Auth::id())->exists()
            : false;

        $isFavorited = Auth::check()
            ? $work->favorites()->where('user_id', Auth::id())->exists()
            : false;

        return view('panglima.literary-works.show', compact(
            'work',
            'comments',
            'isLiked',
            'isFavorited',
            'isOwner'
        ));
    }

    public function read(int $id)
    {
        $work = LiteraryWork::with('workType')->findOrFail($id);

        $isOwner = Auth::check() && $work->user_id === Auth::id();

        if ($work->status !== 'approved' && !$isOwner) {
            abort(404, 'Karya tidak ditemukan.');
        }

        if (!$work->file_path || !Storage::disk('public')->exists($work->file_path)) {
            abort(404, 'Berkas karya tidak ditemukan.');
        }

        $mimeType = Storage::disk('public')->mimeType($work->file_path);

        if (!in_array($mimeType, ['application/pdf', 'image/jpeg', 'image/png'])) {
            abort(404, 'Format berkas karya tidak didukung.');
        }

        return response()->file(
            Storage::disk('public')->path($work->file_path),
            [
                'Content-Type' => $mimeType,
                'Content-Disposition' => 'inline; filename="' .
                    basename($work->file_name ?? 'karya') . '"',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    /**
     * Mengirim ulang karya setelah diperbaiki.
     */
    public function resubmit(
        Request $request,
        int $id,
        LiteraryWorkService $service
    ) {
        $work = LiteraryWork::with('workType')->findOrFail($id);

        if ($work->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke karya ini.');
        }

        if ($work->status !== 'revision') {
            throw ValidationException::withMessages([
                'work' => 'Karya ini tidak sedang menunggu revisi.',
            ]);
        }

        $workType = $work->workType;

        if (!$workType || !$workType->is_active) {
            throw ValidationException::withMessages([
                'work_type_id' => 'Jenis karya tidak tersedia.',
            ]);
        }

        $literacyDomains = LiteracyDomain::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $rules = [
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'submission_notes' => ['nullable', 'string', 'max:2000'],
            'literacy_domain_id' => [
                'required',
                'integer',
                'exists:literacy_domains,id',
            ],
        ];

        switch ($workType->submission_type) {
            case 'pdf':
                $rules['file'] = ['nullable', 'file', 'mimes:pdf', 'max:20480'];
                break;

            case 'image':
                $rules['file'] = ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:20480'];
                break;

            case 'youtube':
                $rules['youtube_url'] = ['nullable', 'url', 'max:2048'];
                break;

            case 'external':
                $rules['external_url'] = ['nullable', 'url', 'max:2048'];
                break;

            default:
                throw ValidationException::withMessages([
                    'work_type_id' => 'Format pengiriman jenis karya belum dikonfigurasi.',
                ]);
        }

        $validated = $request->validate($rules);

        $domain = LiteracyDomain::where('id', $validated['literacy_domain_id'])
            ->where('is_active', true)
            ->first();

        if (!$domain) {
            throw ValidationException::withMessages([
                'literacy_domain_id' => 'Domain literasi tidak tersedia atau sudah dinonaktifkan.',
            ]);
        }

        $this->validateSourceFields($request, $workType->submission_type);

        if (!empty($validated['youtube_url'])) {
            $this->validateYoutubeUrl($validated['youtube_url']);
        }

        $uploadedPaths = [];

        try {
            $data = [
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'submission_notes' => $validated['submission_notes'] ?? null,
                'literacy_domain_id' => $domain->id,
            ];

            if ($request->hasFile('file')) {
                $file = $request->file('file');

                $filePath = $file->store('literary-works/files', 'public');
                $uploadedPaths[] = $filePath;

                $data['file_path'] = $filePath;
                $data['file_name'] = $file->getClientOriginalName();
                $data['file_type'] = strtolower($file->getClientOriginalExtension());
                $data['youtube_url'] = null;
                $data['external_url'] = null;
            }

            if ($request->hasFile('cover')) {
                $coverPath = $request->file('cover')
                    ->store('literary-works/covers', 'public');

                $uploadedPaths[] = $coverPath;
                $data['cover_path'] = $coverPath;
            }

            if (!empty($validated['youtube_url'])) {
                $data['youtube_url'] = $validated['youtube_url'];
                $data['file_path'] = null;
                $data['file_name'] = null;
                $data['file_type'] = null;
                $data['external_url'] = null;
            }

            if (!empty($validated['external_url'])) {
                $data['external_url'] = $validated['external_url'];
                $data['file_path'] = null;
                $data['file_name'] = null;
                $data['file_type'] = null;
                $data['youtube_url'] = null;
            }

            $service->resubmitRevision(
                $work->id,
                Auth::user(),
                $data
            );
        } catch (\Throwable $exception) {
            if ($uploadedPaths) {
                Storage::disk('public')->delete($uploadedPaths);
            }

            throw $exception;
        }

        return redirect()
            ->route('panglima.literary-works.show', $work->id)
            ->with('success', 'Perbaikan karya berhasil dikirim ulang dan menunggu pemeriksaan admin.');
    }


    /**
     * Like atau batal like pada karya literasi.
     */
    public function toggleLike(int $id)
    {
        $work = LiteraryWork::findOrFail($id);

        if ($work->status !== 'approved') {
            abort(404, 'Karya tidak ditemukan.');
        }

        $like = $work->likes()
            ->where('user_id', Auth::id())
            ->first();

        if ($like) {
            $like->delete();

            $message = 'Like berhasil dibatalkan.';
        } else {
            $work->likes()->create([
                'user_id' => Auth::id(),
            ]);

            $message = 'Karya berhasil disukai.';
        }

        return back()->with('success', $message);
    }

    /**
     * Menambahkan komentar atau balasan pada karya literasi.
     */
    public function storeComment(Request $request, int $id)
    {
        $work = LiteraryWork::findOrFail($id);

        if ($work->status !== 'approved') {
            abort(404, 'Karya tidak ditemukan.');
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
            'parent_id' => ['nullable', 'integer'],
        ]);

        $parentId = null;

        if (!empty($validated['parent_id'])) {
            $parent = $work->comments()
                ->where('id', $validated['parent_id'])
                ->where('status', 'visible')
                ->first();

            if (!$parent) {
                throw ValidationException::withMessages([
                    'parent_id' => 'Komentar yang akan dibalas tidak ditemukan.',
                ]);
            }

            $parentId = $parent->id;
        }

        $work->comments()->create([
            'user_id' => Auth::id(),
            'parent_id' => $parentId,
            'body' => $validated['body'],
            'status' => 'visible',
        ]);

        return back()->with('success', 'Komentar berhasil dikirim.');
    }


    /**
     * Memastikan hanya sumber yang sesuai format yang dikirim.
     */
    private function validateSourceFields(Request $request, string $submissionType): void
    {
        $allowedFields = match ($submissionType) {
            'pdf', 'image' => ['file'],
            'youtube' => ['youtube_url'],
            'external' => ['external_url'],
            default => [],
        };

        foreach (['file', 'youtube_url', 'external_url'] as $field) {
            if (
                !in_array($field, $allowedFields) &&
                ($request->hasFile($field) || $request->filled($field))
            ) {
                throw ValidationException::withMessages([
                    $field => 'Sumber karya tidak sesuai dengan jenis karya yang dipilih.',
                ]);
            }
        }
    }

    /**
     * Memastikan tautan video berasal dari YouTube.
     */
    private function validateYoutubeUrl(string $url): void
    {
        $host = strtolower(parse_url($url, PHP_URL_HOST) ?? '');

        if (!in_array($host, [
            'youtube.com',
            'www.youtube.com',
            'm.youtube.com',
            'youtu.be',
            'www.youtu.be',
        ])) {
            throw ValidationException::withMessages([
                'youtube_url' => 'Masukkan tautan video YouTube yang valid.',
            ]);
        }
    }


    public function toggleFavorite(int $id)
    {
        $work = LiteraryWork::findOrFail($id);

        if ($work->status !== 'approved') {
            abort(404, 'Karya tidak ditemukan.');
        }

        $favorite = $work->favorites()
            ->where('user_id', Auth::id())
            ->first();

        if ($favorite) {
            $favorite->delete();

            return back()->with('success', 'Karya dihapus dari favorit.');
        }

        $work->favorites()->create([
            'user_id' => Auth::id(),
        ]);

        return back()->with('success', 'Karya berhasil disimpan ke favorit.');
    }


    /**
     * Menampilkan galeri karya literasi yang telah disetujui admin.
     */
    public function gallery()
    {
        $works = LiteraryWork::query()
            ->where('status', 'approved')
            ->with([
                'user',
                'workType',
                'literacyDomain',
            ])
            ->withCount('likes')
            ->orderByDesc('updated_at')
            ->paginate(12);

        return view('panglima.literary-works.gallery', compact('works'));
    }

}

