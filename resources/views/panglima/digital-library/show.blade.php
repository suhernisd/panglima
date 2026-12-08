@extends('layouts.app')

@section('title', $book->title)

@section('content')
<div class="container py-4">

    {{-- Breadcrumb --}}
    <nav class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('panglima.digital-library.landing') }}">
                    Perpustakaan Digital
                </a>
            </li>
            <li class="breadcrumb-item active">
                Detail Buku
            </li>
        </ol>
    </nav>

   

    {{-- DETAIL BUKU --}}
    <div class="row g-4">

        {{-- KOLOM KIRI: SAMPUL, SINOPSIS, KATA KUNCI --}}
        <div class="col-md-4 col-lg-3">

            {{-- Sampul --}}
            <div class="text-center mb-4">
                @if ($book->cover_path)
                    <img
                        src="{{ asset('storage/' . $book->cover_path) }}"
                        alt="{{ $book->title }}"
                        class="img-fluid rounded shadow-sm"
                        style="max-height: 420px; object-fit: contain;">
                @else
                    <div class="bg-light rounded d-flex align-items-center justify-content-center"
                        style="height: 350px;">
                        <i class="bi bi-book text-secondary" style="font-size: 5rem;"></i>
                    </div>
                @endif
            </div>

            {{-- Sinopsis --}}
            <section class="mb-4">
                <h5 class="fw-bold mb-3">Sinopsis Buku</h5>

                <div class="text-secondary" style="line-height: 1.8;">
                    {!! nl2br(e($book->synopsis ?: 'Sinopsis belum tersedia.')) !!}
                </div>
            </section>

            {{-- Kata Kunci --}}
            @if ($book->keywords)
                <section class="mb-4">
                    <h5 class="fw-bold mb-3">Kata Kunci</h5>

                    <div>
                        @foreach ($book->keywords as $keyword)
                            <span class="badge bg-light text-dark border me-1 mb-2">
                                {{ $keyword }}
                            </span>
                        @endforeach
                    </div>
                </section>
            @endif

        </div>

        {{-- KOLOM KANAN: INFORMASI DAN INTERAKSI --}}
        <div class="col-md-8 col-lg-9">

            @if ($book->category)
                <span class="badge bg-primary mb-2">
                    {{ $book->category->name }}
                </span>
            @endif

            <h2 class="fw-bold">{{ $book->title }}</h2>

            @if ($book->subtitle)
                <p class="text-muted">{{ $book->subtitle }}</p>
            @endif

            <p class="mb-3">
                <span class="text-muted">Pengarang:</span>
                @forelse ($book->authors as $author)
                    <span class="fw-semibold">
                        {{ $author->name }}{{ !$loop->last ? ', ' : '' }}
                    </span>
                @empty
                    <span class="text-muted">Belum tersedia</span>
                @endforelse
            </p>

            <hr>

            {{-- Informasi Buku --}}
            <div class="row g-3 mb-4">

                <div class="col-6 col-lg-4">
                    <small class="text-muted">Penerbit</small>
                    <div class="fw-semibold">{{ $book->publisher ?: '-' }}</div>
                </div>

                <div class="col-6 col-lg-4">
                    <small class="text-muted">Tahun Terbit</small>
                    <div class="fw-semibold">{{ $book->publication_year ?: '-' }}</div>
                </div>

                <div class="col-6 col-lg-4">
                    <small class="text-muted">ISBN</small>
                    <div class="fw-semibold">{{ $book->isbn ?: '-' }}</div>
                </div>

                <div class="col-6 col-lg-4">
                    <small class="text-muted">Bahasa</small>
                    <div class="fw-semibold">{{ $book->language ?: '-' }}</div>
                </div>

                <div class="col-6 col-lg-4">
                    <small class="text-muted">Jumlah Halaman</small>
                    <div class="fw-semibold">{{ $book->page_count ?: '-' }}</div>
                </div>

                <div class="col-6 col-lg-4">
                    <small class="text-muted">Edisi</small>
                    <div class="fw-semibold">{{ $book->edition ?: '-' }}</div>
                </div>

            </div>

            <hr>

            {{-- Interaksi --}}
            <div data-content-interactions class="d-flex flex-wrap gap-2 mb-4">

                <x-interactions.like-button
                    :model="$book"
                    :liked="$book->likes()->where('user_id', auth()->id())->exists()"
                    :count="$book->likes()->count()"
                />

                <x-interactions.favorite-button
                    :model="$book"
                    :favorited="$book->favorites()->where('user_id', auth()->id())->exists()"
                    :count="$book->favorites()->count()"
                />

                <x-interactions.share-button
                    :url="url()->current()"
                    :title="$book->title"
                />
                
                {{-- BACA BUKU --}}
                @if ($book->activePdfFile->isNotEmpty())
                    <form action="{{ route('panglima.books.borrow', $book->id) }}"
                        method="POST">
                        @csrf

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-book-half me-1"></i> Baca Buku
                        </button>
                    </form>
                @else
                    <button type="button" class="btn btn-secondary" disabled>
                        File belum tersedia
                    </button>
                @endif

                {{-- AI PENGUJI --}}
                @if ($aiExamReady)
                    <a href="{{ route('panglima.ai-exam.create', $book->slug) }}"
                        class="btn btn-warning">
                        <i class="bi bi-robot me-1"></i> AI Penguji
                    </a>
                @endif

            </div>

            {{-- Komentar --}}
            <x-interactions.comment-section
                :model="$book"
                :comments="$book->comments()->with(['user', 'replies.user'])->get()"
                :count="$book->comments()->count()"
            />

        </div>
    </div>



    {{-- BUKU TERKAIT --}}
    @if ($relatedBooks->isNotEmpty())
        <section class="mb-5">
            <h5 class="fw-bold mb-3">Buku dalam Kategori yang Sama</h5>

            <div class="row g-3">
                @foreach ($relatedBooks as $related)
                    <div class="col-6 col-md-4 col-lg-2">
                        <a href="{{ route('panglima.digital-library.show', $related->slug) }}"
                           class="text-decoration-none text-dark">

                            @if ($related->cover_path)
                                <img
                                    src="{{ asset('storage/' . $related->cover_path) }}"
                                    class="img-fluid rounded shadow-sm mb-2"
                                    style="width:100%; height:190px; object-fit:cover;"
                                    alt="{{ $related->title }}">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center mb-2"
                                     style="height:190px;">
                                    <i class="bi bi-book fs-1 text-secondary"></i>
                                </div>
                            @endif

                            <div class="fw-semibold small">
                                {{ $related->title }}
                            </div>
                            <small class="text-muted">
                                {{ $related->authors->pluck('name')->join(', ') ?: 'Pengarang belum tersedia' }}
                            </small>
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

</div>
@endsection

@push('scripts')
<script>
function shareBook() {
    const shareData = {
        title: @json($book->title),
        text: 'Lihat buku ini di Perpustakaan Digital PANGLIMA',
        url: window.location.href
    };

    if (navigator.share) {
        navigator.share(shareData);
    } else if (navigator.clipboard) {
        navigator.clipboard.writeText(window.location.href)
            .then(() => alert('Tautan buku berhasil disalin.'));
    } else {
        alert('Browser tidak mendukung fitur berbagi.');
    }
}
</script>
@endpush
