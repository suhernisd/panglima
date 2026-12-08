<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LiteraryWork;
use App\Models\WorkType;
use App\Services\LiteraryWorkService;
use Illuminate\Http\Request;

class LiteraryWorkVerificationController extends Controller
{
    /**
     * Daftar karya literasi untuk diverifikasi.
     */
    public function index(Request $request)
    {
        $query = LiteraryWork::with([
            'user',
            'workType',
            'reviewer',
        ])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->whereIn('status', [
                'pending',
                'revision',
                'approved',
                'rejected',
            ]);
        }

        if ($request->filled('work_type_id')) {
            $query->where('work_type_id', $request->work_type_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $works = $query->paginate(15)->withQueryString();

        $workTypes = WorkType::orderBy('name')->get();

        $counts = LiteraryWork::selectRaw(
            "status, COUNT(*) as total"
        )
            ->groupBy('status')
            ->pluck('total', 'status');

        return view(
            'admin.literary-works.index',
            compact('works', 'workTypes', 'counts')
        );
    }

    /**
     * Detail karya dan riwayat revisi.
     */
    public function show(int $id)
    {
        $work = LiteraryWork::with([
            'user',
            'workType',
            'reviewer',
            'revisions' => function ($query) {
                $query->with([
                    'submitter',
                    'reviewer',
                ])->orderByDesc('revision_number');
            },
        ])->findOrFail($id);

        return view('admin.literary-works.show', compact('work'));
    }



    /**
     * Memproses keputusan pemeriksaan karya melalui dropdown.
     */
    public function decide(
        Request $request,
        int $id,
        LiteraryWorkService $service
    ) {
        $validated = $request->validate([
            'decision' => [
                'required',
                'in:approved,revision,rejected',
            ],
            'review_notes' => [
                'nullable',
                'string',
                'max:2000',
                'required_if:decision,revision,rejected',
            ],
        ]);

        $user = $request->user();
        $notes = $validated['review_notes'] ?? null;

        switch ($validated['decision']) {
            case 'approved':
                $service->approve($id, $user, $notes);
                $message = 'Karya berhasil disetujui.';
                break;

            case 'revision':
                $service->requestRevision($id, $user, $notes);
                $message = 'Permintaan revisi berhasil dikirim.';
                break;

            case 'rejected':
                $service->reject($id, $user, $notes);
                $message = 'Pengajuan karya berhasil ditolak.';
                break;

            default:
                abort(422);
        }

        return redirect()
            ->route('admin.literary-works.show', $id)
            ->with('success', $message);
    }



    /**
     * Menyetujui karya.
     */
    public function approve(
        Request $request,
        int $id,
        LiteraryWorkService $service
    ) {
        $validated = $request->validate([
            'review_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $service->approve(
            $id,
            $request->user(),
            $validated['review_notes'] ?? null
        );

        return redirect()
            ->route('admin.literary-works.show', $id)
            ->with('success', 'Karya berhasil disetujui.');
    }

    /**
     * Meminta revisi karya.
     */
    public function requestRevision(
        Request $request,
        int $id,
        LiteraryWorkService $service
    ) {
        $validated = $request->validate([
            'review_notes' => ['required', 'string', 'max:2000'],
        ]);

        $service->requestRevision(
            $id,
            $request->user(),
            $validated['review_notes']
        );

        return redirect()
            ->route('admin.literary-works.show', $id)
            ->with('success', 'Permintaan revisi berhasil dikirim.');
    }

    /**
     * Menolak karya.
     */
    public function reject(
        Request $request,
        int $id,
        LiteraryWorkService $service
    ) {
        $validated = $request->validate([
            'review_notes' => ['required', 'string', 'max:2000'],
        ]);

        $service->reject(
            $id,
            $request->user(),
            $validated['review_notes']
        );

        return redirect()
            ->route('admin.literary-works.show', $id)
            ->with('success', 'Pengajuan karya berhasil ditolak.');
    }
}
