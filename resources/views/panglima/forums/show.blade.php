
@extends('layouts.app')

@section('title', $forum->name . ' - Forum PANGLIMA')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/panglima/forum.css') }}">
@endpush


@section('content')
<div class="container py-4">

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item">
                <a href="{{ route('panglima.forums.index') }}">Forum</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
                {{ $forum->name }}
            </li>
        </ol>
    </nav>

    {{-- Header Forum --}}
    <div class="forum-header mb-4">
        <div class="forum-header-content">
            <span class="forum-eyebrow">
                <i class="bi bi-chat-square-text"></i>
                RUANG DISKUSI PANGLIMA
            </span>

            <h1>
                {{ $forum->name }}
            </h1>

            <p>
                {{ $forum->description ?: 'Tempat berbagi gagasan dan berdiskusi bersama.' }}
            </p>
        </div>

        <div class="forum-header-icon">
            @if ($forum->icon)
                <i class="{{ $forum->icon }}"></i>
            @else
                <i class="bi bi-people-fill"></i>
            @endif
        </div>
    </div>

    {{-- Toolbar --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="forum-section-title mb-1">Diskusi</h4>
            <p class="text-muted small mb-0">
                {{ $topics->total() }} topik diskusi
            </p>
        </div>

        @auth
            <a href="{{ route('panglima.forums.create', $forum->slug) }}"
            class="btn btn-primary forum-create-button">
                <i class="bi bi-plus-lg me-1"></i>
                Buat Diskusi
            </a>
        @endauth
        
    </div>

    {{-- Daftar Topik --}}
    @forelse ($topics as $topic)
        <div class="forum-topic-card mb-3">

            <div class="forum-topic-main">
                <div class="forum-topic-labels">
                    @if ($topic->is_pinned)
                        <span class="forum-label pinned">
                            <i class="bi bi-pin-angle-fill"></i>
                            Disematkan
                        </span>
                    @endif

                    @if ($topic->status === 'closed')
                        <span class="forum-label closed">
                            <i class="bi bi-lock-fill"></i>
                            Diskusi ditutup
                        </span>
                    @endif
                </div>

                <h5 class="forum-topic-title">
                    <a href="{{ route('panglima.forums.discussion', [
                        'forum' => $forum->slug,
                        'topic' => $topic->id,
                    ]) }}">
                        {{ $topic->title }}
                    </a>
                </h5>

                <p class="forum-topic-excerpt">
                    {{ \Illuminate\Support\Str::limit(strip_tags($topic->body), 180) }}
                </p>

                <div class="forum-topic-meta">
                    <span>
                        <i class="bi bi-person-circle"></i>
                        {{ $topic->user->name ?? 'Anggota PANGLIMA' }}
                    </span>

                    <span>
                        <i class="bi bi-clock"></i>
                        {{ $topic->created_at->diffForHumans() }}
                    </span>

                    <span>
                        <i class="bi bi-chat-left-text"></i>
                        {{ $topic->replies_count }} balasan
                    </span>

                    <span>
                        <i class="bi bi-heart"></i>
                        {{ $topic->likes_count }} suka
                    </span>
                </div>
            </div>

            <div class="forum-topic-action">
                <i class="bi bi-chevron-right"></i>
            </div>

        </div>
    @empty
        <div class="forum-empty">
            <i class="bi bi-chat-square-dots"></i>
            <h5>Belum Ada Diskusi</h5>
            <p>Jadilah anggota pertama yang memulai percakapan di forum ini.</p>
        </div>
    @endforelse

    {{-- Pagination --}}
    @if ($topics->hasPages())
        <div class="mt-4">
            {{ $topics->links() }}
        </div>
    @endif

    <div class="mt-4">
        <a href="{{ route('panglima.forums.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Forum
        </a>
    </div>

</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/panglima-forums.js') }}"></script>
@endpush
