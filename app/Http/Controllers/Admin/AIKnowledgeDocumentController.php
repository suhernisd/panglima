<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AIKnowledgeCategory;
use App\Models\AIKnowledgeDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Services\AIKnowledgeChunkService;
use Illuminate\Support\Facades\DB;
use App\Services\AIKnowledgeFileService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AIKnowledgeDocumentController extends Controller
{
    public function index(Request $request)
    {
        $documents = AIKnowledgeDocument::with('category')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('title', 'like', '%' . $request->search . '%');
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('publication_status', $request->status);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.ai-knowledge.documents.index', compact('documents'));
    }

    public function create()
    {
        $categories = AIKnowledgeCategory::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('admin.ai-knowledge.documents.create', compact('categories'));
    }

    public function store(
        Request $request,
        AIKnowledgeChunkService $chunkService,
        AIKnowledgeFileService $fileService
    ) {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:ai_knowledge_categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],

            'content' => ['nullable', 'required_without:document_file', 'string'],

            'document_file' => [
                'nullable',
                'required_without:content',
                'file',
                'mimes:pdf,docx,txt',
                'max:20480',
            ],
        ]);

        $file = $request->file('document_file');

        // Jika mengunggah dokumen, ekstrak teksnya.
        if ($file) {
            try {
                $content = $fileService->extract($file);
            } catch (\Throwable $e) {
                throw ValidationException::withMessages([
                    'document_file' => $e->getMessage(),
                ]);
            }

            $filePath = $file->store('ai-knowledge', 'local');

            if (!$filePath) {
                throw ValidationException::withMessages([
                    'document_file' => 'File dokumen gagal disimpan.',
                ]);
            }
        } else {
            $content = $validated['content'];
            $filePath = null;
        }

        $documentData = [
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'content' => $content,
            'slug' => $this->generateSlug($validated['title']),
            'source_type' => $file ? 'upload' : 'manual',
            'original_filename' => $file?->getClientOriginalName(),
            'file_path' => $filePath,
            'file_type' => $file
                ? strtolower($file->getClientOriginalExtension())
                : null,
            'file_size' => $file?->getSize(),
            'publication_status' => 'draft',
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ];

        try {
            $document = DB::transaction(function () use (
                $documentData,
                $chunkService
            ) {
                $document = AIKnowledgeDocument::create($documentData);

                $chunkService->rebuild($document);

                return $document;
            });
        } catch (\Throwable $e) {
            if ($filePath) {
                Storage::disk('local')->delete($filePath);
            }

            throw $e;
        }

        return redirect()
            ->route('admin.ai-knowledge.documents.edit', $document)
            ->with(
                'success',
                'Materi berhasil disimpan sebagai draf dan diproses menjadi potongan pengetahuan.'
            );
    }

    public function edit(AIKnowledgeDocument $document)
    {
        $categories = AIKnowledgeCategory::orderBy('sort_order')->get();

        return view('admin.ai-knowledge.documents.edit', compact('document', 'categories'));
    }



    public function update(
        Request $request,
        AIKnowledgeDocument $document,
        AIKnowledgeChunkService $chunkService,
        AIKnowledgeFileService $fileService
    ) {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:ai_knowledge_categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'document_file' => [
                'nullable',
                'file',
                'mimes:pdf,docx,txt',
                'max:20480',
            ],
        ]);

        $newFile = $request->file('document_file');
        $oldFilePath = $document->file_path;
        $newFilePath = null;

        if ($newFile) {
            try {
                $content = $fileService->extract($newFile);
            } catch (\Throwable $e) {
                throw ValidationException::withMessages([
                    'document_file' => $e->getMessage(),
                ]);
            }

            $newFilePath = $newFile->store('ai-knowledge', 'local');

            if (!$newFilePath) {
                throw ValidationException::withMessages([
                    'document_file' => 'File dokumen gagal disimpan.',
                ]);
            }

            $filePath = $newFilePath;
            $sourceType = 'upload';
            $originalFilename = $newFile->getClientOriginalName();
            $fileType = strtolower($newFile->getClientOriginalExtension());
            $fileSize = $newFile->getSize();

        } else {
            $content = $document->content;

            if ($document->source_type === 'manual') {
                $content = $validated['content'] ?? '';
            } elseif ($request->filled('content')) {
                $content = $validated['content'];
            }

            $filePath = $document->file_path;
            $sourceType = $document->source_type;
            $originalFilename = $document->original_filename;
            $fileType = $document->file_type;
            $fileSize = $document->file_size;
        }

        if (trim($content) === '') {
            return back()
                ->withInput()
                ->with('error', 'Isi materi tidak boleh kosong.');
        }

        $documentData = [
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'content' => $content,
            'slug' => $this->generateSlug(
                $validated['title'],
                $document->id
            ),
            'source_type' => $sourceType,
            'original_filename' => $originalFilename,
            'file_path' => $filePath,
            'file_type' => $fileType,
            'file_size' => $fileSize,
            'updated_by' => Auth::id(),

            // Setiap perubahan materi harus diterbitkan ulang.
            'publication_status' => 'draft',
            'published_at' => null,
        ];

        try {
            DB::transaction(function () use (
                $document,
                $documentData,
                $chunkService
            ) {
                $document->update($documentData);

                $chunkService->rebuild($document->fresh());
            });
        } catch (\Throwable $e) {
            if ($newFilePath) {
                Storage::disk('local')->delete($newFilePath);
            }

            throw $e;
        }

        // Hapus file lama setelah perubahan berhasil.
        if ($newFilePath && $oldFilePath && $oldFilePath !== $newFilePath) {
            Storage::disk('local')->delete($oldFilePath);
        }

        return redirect()
            ->route('admin.ai-knowledge.documents.edit', $document)
            ->with(
                'success',
                'Materi berhasil diperbarui, diproses ulang, dan disimpan sebagai Draf. Silakan terbitkan kembali.'
            );
    }



    public function publish(AIKnowledgeDocument $document)
    {
        if (empty(trim($document->content ?? ''))) {
            return back()->with(
                'error',
                'Materi belum memiliki isi dan tidak dapat diterbitkan.'
            );
        }

        if (
            $document->processing_status !== 'processed' ||
            !$document->chunks()->exists()
        ) {
            return back()->with(
                'error',
                'Materi belum berhasil diproses menjadi potongan pengetahuan.'
            );
        }

        $document->update([
            'publication_status' => 'published',
            'published_at' => now(),
            'updated_by' => Auth::id(),
        ]);

        return back()->with(
            'success',
            'Materi berhasil diterbitkan dan siap digunakan AI PANDU.'
        );
    }

    public function archive(AIKnowledgeDocument $document)
    {
        $document->update([
            'publication_status' => 'archived',
            'updated_by' => Auth::id(),
        ]);

        return back()->with('success', 'Materi berhasil diarsipkan.');
    }


    public function destroy(AIKnowledgeDocument $document)
    {
        $filePath = $document->file_path;

        $document->delete();

        if ($filePath) {
            Storage::disk('local')->delete($filePath);
        }

        return redirect()
            ->route('admin.ai-knowledge.documents.index')
            ->with('success', 'Materi dan file sumber berhasil dihapus.');
    }


    private function generateSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 1;

        while (
            AIKnowledgeDocument::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
    }


}
