
@extends('layouts.app')

@section('title', 'Forum Literasi - PANGLIMA')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/panglima-forums.css') }}">
@endpush

@section('content')

<div class="pf-page">

    <div class="container">

        {{-- BREADCRUMB --}}
        <div class="pf-breadcrumb">
            <a href="{{ url('/panglima') }}">
                <i class="bi bi-house-door"></i> Beranda
            </a>
            <i class="bi bi-chevron-right"></i>
            <span>Forum Literasi</span>
        </div>

        {{-- DISKUSI TERBARU --}}
        <section class="pf-latest-section">

            <div class="pf-section-heading">
                <div>
                    <span class="pf-section-label">AKTIVITAS KOMUNITAS</span>
                    <h2>Diskusi Terbaru</h2>
                    <p>
                        Ikuti gagasan dan percakapan terbaru dari seluruh kategori PANGLIMA.
                    </p>
                </div>

                <div class="pf-category-total">
                    {{ $latestTopics->total() }} Diskusi
                </div>   
            </div>

            <div class="pf-latest-list">

                @forelse ($latestTopics as $latestTopic)

                    <article class="pf-latest-item">

                        <div class="pf-latest-meta">

                            <span class="pf-latest-category">
                                <i class="{{ $latestTopic->forum->icon ?: 'bi bi-chat-square-text' }}"></i>
                                {{ $latestTopic->forum->name }}
                            </span>

                            <span class="pf-latest-time">
                                <i class="bi bi-clock"></i>
                                @if ($latestTopic->last_reply_at)
                                    {{ \Carbon\Carbon::parse($latestTopic->last_reply_at)->diffForHumans() }}
                                @else
                                    {{ $latestTopic->created_at->diffForHumans() }}
                                @endif
                            </span>

                        </div>

                        <h3 class="pf-latest-title">
                            <a href="{{ route('panglima.forums.discussion', [
                                'forum' => $latestTopic->forum->slug,
                                'topic' => $latestTopic->id,
                            ]) }}">
                                {{ $latestTopic->title }}
                            </a>
                        </h3>

                        <p class="pf-latest-description">
                            {{ \Illuminate\Support\Str::limit(strip_tags($latestTopic->body), 240) }}
                        </p>

                        <div class="pf-latest-footer">

                            <div class="pf-latest-author">
                                <i class="bi bi-person-circle"></i>
                                {{ $latestTopic->user->name ?? 'Anggota PANGLIMA' }}
                            </div>

                            <div class="pf-latest-stats">

                                <span>
                                    <i class="bi bi-chat-left-text"></i>
                                    {{ $latestTopic->replies_count }} balasan
                                </span>

                                <span>
                                    <i class="bi bi-heart"></i>
                                    {{ $latestTopic->likes_count }} suka
                                </span>

                                @if ($latestTopic->status === 'closed')
                                    <span class="pf-latest-closed">
                                        <i class="bi bi-lock-fill"></i>
                                        Ditutup
                                    </span>
                                @endif

                            </div>

                        </div>

                    </article>

                @empty

                    <div class="pf-empty">
                        <div class="pf-empty-icon">
                            <i class="bi bi-chat-square-dots"></i>
                        </div>

                        <h3>Belum Ada Diskusi</h3>

                        <p>
                            Jadilah yang pertama memulai percakapan di PANGLIMA.
                        </p>
                    </div>

                @endforelse

                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div class="text-muted small">
                        Menampilkan {{ $latestTopics->firstItem() ?? 0 }}
                        sampai {{ $latestTopics->lastItem() ?? 0 }}
                        dari {{ $latestTopics->total() }} diskusi
                    </div>

                    {{ $latestTopics->links() }}
                </div>

            </div>
            
            {{-- lihat semua --}}
            <div class="forum-pagination mt-5">

                <div class="forum-pagination-info">
                    Menampilkan
                    <strong>{{ $latestTopics->firstItem() ?? 0 }}–{{ $latestTopics->lastItem() ?? 0 }}</strong>
                    dari
                    <strong>{{ number_format($latestTopics->total()) }}</strong>
                    diskusi
                </div>

                @if ($latestTopics->hasPages())
                    <nav class="forum-pagination-nav">
                        {{-- Previous --}}
                        @if ($latestTopics->onFirstPage())
                            <span class="forum-page-arrow disabled">
                                <i class="bi bi-chevron-left"></i>
                            </span>
                        @else
                            <a href="{{ $latestTopics->previousPageUrl() }}" class="forum-page-arrow">
                                <i class="bi bi-chevron-left"></i>
                            </a>
                        @endif

                        {{-- Nomor halaman --}}
                        @foreach ($latestTopics->getUrlRange(
                            max(1, $latestTopics->currentPage() - 2),
                            min($latestTopics->lastPage(), $latestTopics->currentPage() + 2)
                        ) as $page => $url)
                            <a href="{{ $url }}"
                            class="forum-page-number {{ $latestTopics->currentPage() == $page ? 'active' : '' }}">
                                {{ $page }}
                            </a>
                        @endforeach

                        {{-- Next --}}
                        @if ($latestTopics->hasMorePages())
                            <a href="{{ $latestTopics->nextPageUrl() }}" class="forum-page-arrow">
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        @else
                            <span class="forum-page-arrow disabled">
                                <i class="bi bi-chevron-right"></i>
                            </span>
                        @endif
                    </nav>
                @endif

            </div>

        </section>
       

        {{-- FOOTER BANNER --}}
        <section class="pf-bottom">

            <div class="pf-bottom-icon">
                <i class="bi bi-book-half"></i>
            </div>

            <div>
                <span>PANGLIMA • PETUALANG LITERASI MASYARAKAT</span>
                <h2>Literasi tumbuh ketika gagasan saling bertemu.</h2>
                <p>
                    Baca, diskusikan, bagikan, dan jadilah bagian
                    dari perubahan melalui literasi.
                </p>
            </div>

        </section>

    </div>

</div>

@endsection
