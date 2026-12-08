@extends('layouts.app')

@section('title', 'Manajemen Buku')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
<link rel="stylesheet" href="{{ asset('css/panglima-admin-books.css') }}">
@endpush

@section('content')

<main class="admin-dashboard">
    <div class="admin-container admin-layout">

        @include('components.admin-navigation')

        <div class="admin-content">

            <div class="book-admin-page">

                {{-- HEADER --}}
                <div class="book-admin-header">
                    <div>
                        <div class="book-admin-breadcrumb">
                            Portal Admin <i class="bi bi-chevron-right"></i> Perpustakaan Digital
                        </div>
                        <h2>Manajemen Buku</h2>
                        <p>Kelola koleksi buku digital PANGLIMA.</p>
                    </div>

                    <a href="{{ route('admin.books.create') }}" class="book-btn-primary">
                        <i class="bi bi-plus-lg"></i>
                        <span>Tambah Buku</span>
                    </a>
                </div>

                {{-- STATISTIK --}}
                <div class="book-stat-grid">

                    <div class="book-stat-card">
                        <div class="book-stat-icon navy">
                            <i class="bi bi-collection"></i>
                        </div>
                        <div>
                            <span>Total Koleksi</span>
                            <strong>{{ \App\Models\Book::count() }}</strong>
                        </div>
                    </div>

                    <div class="book-stat-card">
                        <div class="book-stat-icon green">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div>
                            <span>Buku Terbit</span>
                            <strong>{{ \App\Models\Book::where('status', 'published')->count() }}</strong>
                        </div>
                    </div>

                    <div class="book-stat-card">
                        <div class="book-stat-icon gold">
                            <i class="bi bi-pencil-square"></i>
                        </div>
                        <div>
                            <span>Draft</span>
                            <strong>{{ \App\Models\Book::where('status', 'draft')->count() }}</strong>
                        </div>
                    </div>

                    <div class="book-stat-card">
                        <div class="book-stat-icon gray">
                            <i class="bi bi-archive"></i>
                        </div>
                        <div>
                            <span>Diarsipkan</span>
                            <strong>{{ \App\Models\Book::where('status', 'archived')->count() }}</strong>
                        </div>
                    </div>

                </div>

                {{-- KOLEKSI --}}
                <div class="book-list-panel">

                    <div class="book-list-heading">
                        <div>
                            <h5>Daftar Koleksi Buku</h5>
                            <p>Seluruh koleksi buku yang dikelola perpustakaan.</p>
                        </div>

                        <span class="book-total-label">
                            {{ $books->total() }} koleksi
                        </span>
                    </div>

                    {{-- PENCARIAN --}}
                    <form method="GET" action="{{ route('admin.books.index') }}"
                          class="book-filter-form">

                        <div class="book-search-box">
                            <i class="bi bi-search"></i>
                            <input type="search"
                                   name="q"
                                   value="{{ request('q') }}"
                                   placeholder="Cari judul, ISBN, pengarang, penerbit...">
                        </div>

                        <select name="status" class="book-status-filter">
                            <option value="">Semua Status</option>
                            <option value="published" @selected(request('status') === 'published')>
                                Terbit
                            </option>
                            <option value="draft" @selected(request('status') === 'draft')>
                                Draft
                            </option>
                            <option value="archived" @selected(request('status') === 'archived')>
                                Diarsipkan
                            </option>
                        </select>

                        <button type="submit" class="book-filter-button">
                            <i class="bi bi-funnel"></i>
                            Filter
                        </button>

                        @if(request()->hasAny(['q', 'status']))
                            <a href="{{ route('admin.books.index') }}" class="book-reset-button">
                                Reset
                            </a>
                        @endif

                    </form>

                    {{-- TABEL DESKTOP --}}
                    <div class="book-desktop-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Buku</th>
                                    <th>Pengarang</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($books as $book)
                                    <tr>
                                        <td class="book-number">
                                            {{ $books->firstItem() + $loop->index }}
                                        </td>

                                        <td>
                                            <div class="book-info-cell">
                                                @if($book->cover_path)
                                                    <img src="{{ \Illuminate\Support\Facades\Storage::url($book->cover_path) }}"
                                                         alt="{{ $book->title }}">
                                                @else
                                                    <div class="book-no-cover">
                                                        <i class="bi bi-book"></i>
                                                    </div>
                                                @endif

                                                <div>
                                                    <strong>{{ $book->title }}</strong>
                                                    <small>
                                                        {{ $book->publisher ?: 'Penerbit belum diisi' }}
                                                        @if($book->publication_year)
                                                            · {{ $book->publication_year }}
                                                        @endif
                                                    </small>
                                                    @if($book->isbn)
                                                        <small>ISBN: {{ $book->isbn }}</small>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            {{ $book->authors->pluck('name')->implode(', ') ?: '-' }}
                                        </td>

                                        <td>
                                            {{ $book->category->name ?? '-' }}
                                        </td>

                                        <td>
                                            <span class="book-status {{ $book->status }}">
                                                @if($book->status === 'published')
                                                    Terbit
                                                @elseif($book->status === 'draft')
                                                    Draft
                                                @else
                                                    Diarsipkan
                                                @endif
                                            </span>
                                        </td>

                                        <td>
                                            <div class="book-action-group">
                                                <a href="{{ route('admin.books.edit', $book) }}"
                                                   class="book-action edit"
                                                   title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>

                                                @if ($book->status === 'draft')
                                                    <form action="{{ route('admin.books.publish', $book) }}"
                                                          method="POST"
                                                          class="d-inline"
                                                          onsubmit="return confirm('Terbitkan buku ini sekarang?')">
                                                        @csrf

                                                        <button type="submit"
                                                                class="book-action publish"
                                                                title="Terbitkan Buku">
                                                            <i class="bi bi-send-check"></i>
                                                        </button>
                                                    </form>
                                                @else
                                                    <button type="button"
                                                            class="book-action publish"
                                                            disabled
                                                            title="Buku sudah diterbitkan">
                                                        <i class="bi bi-send-check"></i>
                                                    </button>
                                                @endif

                                                <form action="{{ route('admin.books.destroy', $book) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="book-action delete" title="Hapus">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6">
                                            <div class="book-empty-state">
                                                <i class="bi bi-bookshelf"></i>
                                                <strong>Belum ada koleksi buku</strong>
                                                <p>Mulai tambahkan buku pertama ke perpustakaan digital.</p>
                                                <a href="{{ route('admin.books.create') }}"
                                                   class="book-btn-primary">
                                                    <i class="bi bi-plus-lg"></i> Tambah Buku
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- KARTU MOBILE --}}
                    <div class="book-mobile-list">

                        @forelse($books as $book)
                            <article class="book-mobile-card">

                                <div class="book-mobile-main">
                                    @if($book->cover_path)
                                        <img src="{{ \Illuminate\Support\Facades\Storage::url($book->cover_path) }}"
                                             alt="{{ $book->title }}">
                                    @else
                                        <div class="book-no-cover">
                                            <i class="bi bi-book"></i>
                                        </div>
                                    @endif

                                    <div class="book-mobile-info">
                                        <span class="book-status {{ $book->status }}">
                                            {{ $book->status === 'published' ? 'Terbit' : ($book->status === 'draft' ? 'Draft' : 'Diarsipkan') }}
                                        </span>

                                        <strong>{{ $book->title }}</strong>

                                        <small>
                                            {{ $book->authors->pluck('name')->implode(', ') ?: 'Pengarang belum diisi' }}
                                        </small>

                                        <small>
                                            {{ $book->category->name ?? 'Tanpa kategori' }}
                                        </small>
                                    </div>
                                </div>

                                <div class="book-mobile-footer">
                                    <span>
                                        {{ $book->publisher ?: 'Penerbit belum diisi' }}
                                        @if($book->publication_year)
                                            · {{ $book->publication_year }}
                                        @endif
                                    </span>

                                    <div class="book-action-group">
                                        <a href="{{ route('admin.books.edit', $book) }}"
                                           class="book-action edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        @if ($book->status === 'draft')
                                            <form action="{{ route('admin.books.publish', $book) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Terbitkan buku ini sekarang?')">
                                                @csrf

                                                <button type="submit"
                                                        class="btn btn-sm btn-success"
                                                        title="Terbitkan Buku">
                                                    <i class="bi bi-send-check"></i>
                                                </button>
                                            </form>
                                        @else
                                            <span class="badge bg-success">Terbit</span>
                                        @endif

                                        <form action="{{ route('admin.books.destroy', $book) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="book-action delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>

                            </article>
                        @empty
                            <div class="book-empty-state">
                                <i class="bi bi-bookshelf"></i>
                                <strong>Belum ada koleksi buku</strong>
                                <p>Tambahkan buku pertama ke perpustakaan digital.</p>
                                <a href="{{ route('admin.books.create') }}"
                                   class="book-btn-primary">
                                    <i class="bi bi-plus-lg"></i> Tambah Buku
                                </a>
                            </div>
                        @endforelse

                    </div>

                    {{-- PAGINATION --}}
                    <div class="book-pagination">
                        <small>
                            Menampilkan {{ $books->firstItem() ?? 0 }}
                            – {{ $books->lastItem() ?? 0 }}
                            dari {{ $books->total() }} buku
                        </small>

                        {{ $books->withQueryString()->links() }}
                    </div>

                </div>

            </div>

        </div>
    </div>
</main>

@endsection