<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Jobs\ProcessBookPdf;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with(['category', 'authors']);

        if ($request->filled('q')) {
            $search = $request->q;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%")
                    ->orWhere('publisher', 'like', "%{$search}%")
                    ->orWhereHas('authors', function ($authorQuery) use ($search) {
                        $authorQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $books = $query->latest()->paginate(15)->withQueryString();

        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        $categories = BookCategory::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.books.create', compact('categories'));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'book_category_id' => ['nullable', 'exists:book_categories,id'],
            'isbn' => ['nullable', 'string', 'max:50'],
            'edition' => ['nullable', 'string', 'max:100'],
            'printing' => ['nullable', 'string', 'max:100'],
            'language' => ['nullable', 'string', 'max:100'],
            'ddc_classification' => ['nullable', 'string', 'max:100'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'publication_city' => ['nullable', 'string', 'max:150'],
            'publication_year' => ['nullable', 'integer', 'min:1000', 'max:2100'],
            'page_count' => ['nullable', 'integer', 'min:1'],
            'dimension' => ['nullable', 'string', 'max:100'],
            'synopsis' => ['nullable', 'string'],
            'keywords' => ['nullable', 'string'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            'file' => ['nullable', 'file', 'mimes:pdf', 'max:51200'],
            'access_type' => ['required_with:file', 'in:open_access,registered,restricted'],
            'allow_download' => ['nullable', 'boolean'],
            'max_concurrent_access' => ['nullable', 'integer', 'min:1'],
            'rights_holder' => ['nullable', 'string', 'max:255'],
            'license_name' => ['nullable', 'string', 'max:255'],
            'license_notes' => ['nullable', 'string'],
        ], [
            'title.required' => 'Judul buku wajib diisi.',
            'cover.image' => 'Sampul harus berupa gambar.',
            'cover.max' => 'Ukuran sampul maksimal 2 MB.',
            'file.mimes' => 'File buku harus berformat PDF.',
            'file.max' => 'Ukuran PDF maksimal 50 MB.',
        ]);

        $coverPath = null;
        $filePath = null;
        $bookFileId = null;

        try {
            DB::transaction(function () use (
                $request,
                $validated,
                &$coverPath,
                &$filePath,
                &$bookFileId
            ) {
                // Upload sampul.
                if ($request->hasFile('cover')) {
                    $coverPath = $request->file('cover')
                        ->store('books/covers', 'public');
                }

                // Proses kata kunci.
                $keywords = collect(explode(',', $validated['keywords'] ?? ''))
                    ->map(fn ($word) => trim($word))
                    ->filter()
                    ->unique()
                    ->values()
                    ->all();

                // Membuat slug unik.
                $baseSlug = Str::slug($validated['title']);
                $slug = $baseSlug;
                $number = 1;

                while (Book::where('slug', $slug)->exists()) {
                    $slug = $baseSlug . '-' . $number++;
                }

                // Simpan data buku.
                $book = Book::create([
                    'book_category_id' => $validated['book_category_id'] ?? null,
                    'title' => $validated['title'],
                    'subtitle' => $validated['subtitle'] ?? null,
                    'slug' => $slug,
                    'isbn' => $validated['isbn'] ?? null,
                    'edition' => $validated['edition'] ?? null,
                    'printing' => $validated['printing'] ?? null,
                    'language' => $validated['language'] ?? 'Indonesia',
                    'ddc_classification' => $validated['ddc_classification'] ?? null,
                    'publisher' => $validated['publisher'] ?? null,
                    'publication_city' => $validated['publication_city'] ?? null,
                    'publication_year' => $validated['publication_year'] ?? null,
                    'page_count' => $validated['page_count'] ?? null,
                    'dimension' => $validated['dimension'] ?? null,
                    'synopsis' => $validated['synopsis'] ?? null,
                    'keywords' => $keywords,
                    'cover_path' => $coverPath,
                    'created_by' => Auth::id(),
                    'status' => 'draft',
                ]);

                // Upload dan simpan PDF.
                if ($request->hasFile('file')) {
                    $uploadedFile = $request->file('file');

                    $filePath = $uploadedFile->store(
                        'books/files',
                        'local'
                    );

                    $bookFile = $book->files()->create([
                        'file_path' => $filePath,
                        'original_filename' => $uploadedFile->getClientOriginalName(),
                        'file_type' => 'pdf',
                        'file_size' => $uploadedFile->getSize(),
                        'access_type' => $validated['access_type'],
                        'allow_download' => $request->boolean('allow_download'),
                        'max_concurrent_access' => $validated['max_concurrent_access'] ?? null,
                        'rights_holder' => $validated['rights_holder'] ?? null,
                        'license_name' => $validated['license_name'] ?? null,
                        'license_notes' => $validated['license_notes'] ?? null,
                        'is_active' => true,
                    ]);

                    // Simpan ID untuk proses ekstraksi.
                    $bookFileId = $bookFile->id;
                }
            });
        } catch (\Throwable $e) {
            if ($coverPath) {
                Storage::disk('public')->delete($coverPath);
            }

            if ($filePath) {
                Storage::disk('local')->delete($filePath);
            }

            throw $e;
        }

        // Kirim ekstraksi PDF setelah transaksi berhasil.
        if ($bookFileId) {
            ProcessBookPdf::dispatch($bookFileId)->afterCommit();
        }

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Buku berhasil ditambahkan sebagai draf.');
    }


    //public function show(Book $book)
    //{
    //    return redirect()->route('admin.books.edit', $book);
    //}

    public function edit(Book $book)
    {
        $categories = BookCategory::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $book->load(['category', 'authors', 'files']);

        return view('admin.books.edit', compact('book', 'categories'));
    }

    

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'book_category_id' => ['nullable', 'exists:book_categories,id'],
            'isbn' => ['nullable', 'string', 'max:50'],
            'edition' => ['nullable', 'string', 'max:100'],
            'printing' => ['nullable', 'string', 'max:100'],
            'language' => ['nullable', 'string', 'max:100'],
            'ddc_classification' => ['nullable', 'string', 'max:100'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'publication_city' => ['nullable', 'string', 'max:150'],
            'publication_year' => ['nullable', 'integer', 'min:1000', 'max:2100'],
            'page_count' => ['nullable', 'integer', 'min:1'],
            'dimension' => ['nullable', 'string', 'max:100'],
            'synopsis' => ['nullable', 'string'],
            'keywords' => ['nullable', 'string'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            'file' => ['nullable', 'file', 'mimes:pdf', 'max:51200'],
            'access_type' => ['nullable', 'in:open_access,registered,restricted'],
            'allow_download' => ['nullable', 'boolean'],
            'max_concurrent_access' => ['nullable', 'integer', 'min:1'],
            'rights_holder' => ['nullable', 'string', 'max:255'],
            'license_name' => ['nullable', 'string', 'max:255'],
            'license_notes' => ['nullable', 'string'],
        ], [
            'title.required' => 'Judul buku wajib diisi.',
            'cover.image' => 'Sampul harus berupa gambar.',
            'cover.max' => 'Ukuran sampul maksimal 2 MB.',
            'file.mimes' => 'File buku harus berformat PDF.',
            'file.max' => 'Ukuran PDF maksimal 50 MB.',
        ]);

        $newCoverPath = null;
        $newFilePath = null;
        $newBookFileId = null;

        $oldCoverPath = $book->cover_path;

        try {
            DB::transaction(function () use (
                $request,
                $validated,
                $book,
                &$newCoverPath,
                &$newFilePath,
                &$newBookFileId
            ) {
                // Upload sampul baru jika tersedia.
                if ($request->hasFile('cover')) {
                    $newCoverPath = $request->file('cover')
                        ->store('books/covers', 'public');
                }

                // Proses kata kunci.
                $keywords = collect(explode(',', $validated['keywords'] ?? ''))
                    ->map(fn ($word) => trim($word))
                    ->filter()
                    ->unique()
                    ->values()
                    ->all();

                // Perbarui data buku.
                $book->update([
                    'book_category_id' => $validated['book_category_id'] ?? null,
                    'title' => $validated['title'],
                    'subtitle' => $validated['subtitle'] ?? null,
                    'isbn' => $validated['isbn'] ?? null,
                    'edition' => $validated['edition'] ?? null,
                    'printing' => $validated['printing'] ?? null,
                    'language' => $validated['language'] ?? 'Indonesia',
                    'ddc_classification' => $validated['ddc_classification'] ?? null,
                    'publisher' => $validated['publisher'] ?? null,
                    'publication_city' => $validated['publication_city'] ?? null,
                    'publication_year' => $validated['publication_year'] ?? null,
                    'page_count' => $validated['page_count'] ?? null,
                    'dimension' => $validated['dimension'] ?? null,
                    'synopsis' => $validated['synopsis'] ?? null,
                    'keywords' => $keywords,
                    'cover_path' => $newCoverPath ?? $book->cover_path,
                ]);

                // Ambil file PDF aktif terbaru.
                $activeFile = $book->files()
                    ->where('is_active', true)
                    ->where('file_type', 'pdf')
                    ->latest('id')
                    ->lockForUpdate()
                    ->first();

                // Jika PDF baru diunggah.
                if ($request->hasFile('file')) {
                    $uploadedFile = $request->file('file');

                    $newFilePath = $uploadedFile->store(
                        'books/files',
                        'local'
                    );

                    // Nonaktifkan file PDF sebelumnya.
                    $book->files()
                        ->where('file_type', 'pdf')
                        ->where('is_active', true)
                        ->update(['is_active' => false]);

                    // Buat record file baru.
                    $newBookFile = $book->files()->create([
                        'file_path' => $newFilePath,
                        'original_filename' => $uploadedFile->getClientOriginalName(),
                        'file_type' => 'pdf',
                        'file_size' => $uploadedFile->getSize(),
                        'access_type' => $validated['access_type'] ?? 'registered',
                        'allow_download' => $request->boolean('allow_download'),
                        'max_concurrent_access' => $validated['max_concurrent_access'] ?? null,
                        'rights_holder' => $validated['rights_holder'] ?? null,
                        'license_name' => $validated['license_name'] ?? null,
                        'license_notes' => $validated['license_notes'] ?? null,
                        'is_active' => true,
                    ]);

                    // Simpan ID untuk proses ekstraksi.
                    $newBookFileId = $newBookFile->id;

                } elseif ($activeFile) {
                    // PDF tidak diganti, hanya perbarui pengaturannya.
                    $activeFile->update([
                        'access_type' => $validated['access_type'] ?? $activeFile->access_type,
                        'allow_download' => $request->boolean('allow_download'),
                        'max_concurrent_access' => $validated['max_concurrent_access'] ?? null,
                        'rights_holder' => $validated['rights_holder'] ?? null,
                        'license_name' => $validated['license_name'] ?? null,
                        'license_notes' => $validated['license_notes'] ?? null,
                    ]);
                }
            });
        } catch (\Throwable $e) {
            if ($newCoverPath) {
                Storage::disk('public')->delete($newCoverPath);
            }

            if ($newFilePath) {
                Storage::disk('local')->delete($newFilePath);
            }

            throw $e;
        }

        // Kirim ekstraksi PDF setelah transaksi berhasil.
        if ($newBookFileId) {
            ProcessBookPdf::dispatch($bookFileId)->afterCommit();
        }

        // Hapus sampul lama setelah transaksi berhasil.
        if ($newCoverPath && $oldCoverPath) {
            Storage::disk('public')->delete($oldCoverPath);
        }

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    
    
    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Buku berhasil dihapus.');
    }
    
    public function publish(Book $book)
    {
        if ($book->status === 'published') {
            return back()->with('info', 'Buku sudah diterbitkan.');
        }

        $book->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        return back()->with('success', 'Buku berhasil diterbitkan.');
    }

    public function show(Book $book)
    {
        abort_unless($book->status === 'published', 404);

        $book->load([
            'category',
            'authors',
            'activePdfFile',
        ]);

        $relatedBooks = Book::query()
            ->where('status', 'published')
            ->where('id', '!=', $book->id)
            ->where('book_category_id', $book->book_category_id)
            ->with(['category', 'authors', 'activePdfFile'])
            ->latest('published_at')
            ->take(6)
            ->get();

        return view('panglima.digital-library.show', [
            'book' => $book,
            'relatedBooks' => $relatedBooks,
        ]);
    }
}
