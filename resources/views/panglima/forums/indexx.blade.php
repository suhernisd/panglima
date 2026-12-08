@extends('layouts.app')

@section('title', 'Forum Literasi - PANGLIMA')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/panglima-forums.css') }}">
<style>
    /* Modern Forum Thread & Mobile-First Enhancement Layer */
    .pf-page {
        background: #f4f6fa;
        min-height: 100vh;
        padding-bottom: 4rem;
    }

    .pf-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.45rem;
        font-size: 0.85rem;
        padding: 1rem 0 0.5rem;
    }

    .pf-hero-modern {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 60%, #1d3557 100%);
        color: #ffffff;
        border-radius: 24px;
        padding: 1.75rem;
        box-shadow: 0 18px 40px -18px rgba(15, 23, 42, 0.35);
    }

    .pf-hero-modern h1 {
        font-size: clamp(1.65rem, 4vw, 2.5rem);
        font-weight: 800;
        line-height: 1.18;
        letter-spacing: -0.02em;
    }

    .pf-hero-modern p {
        color: rgba(255, 255, 255, 0.82);
        font-size: 0.96rem;
        max-width: 58ch;
    }

    .pf-hero-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.75rem;
        margin-top: 1.25rem;
    }

    .pf-hero-pills {
        display: grid;
        grid-template-columns: 1fr;
        gap: 0.75rem;
        margin-top: 1.5rem;
    }

    .pf-pill-card {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.14);
        backdrop-filter: blur(8px);
        border-radius: 14px;
        padding: 0.85rem 1rem;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .pf-create-banner {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 1.25rem 1.35rem;
        margin-top: 1.5rem;
        box-shadow: 0 6px 20px -12px rgba(15, 23, 42, 0.14);
    }

    .pf-section-heading {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 0.65rem;
        margin-bottom: 1.25rem;
    }

    /* Thread Card Styling (Gaya Forum Diskusi Modern) */
    .pf-latest-list {
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
    }

    .pf-latest-item {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 1.1rem 1.2rem;
        transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
    }

    .pf-latest-item:hover {
        transform: translateY(-2px);
        border-color: #cbd5e1;
        box-shadow: 0 12px 24px -16px rgba(15, 23, 42, 0.2);
    }

    .pf-thread-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 0.65rem;
    }

    .pf-author-block {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        min-width: 0;
    }

    .pf-avatar {
        width: 36px;
        height: 36px;
        border-radius: 999px;
        background: #eef2ff;
        color: #1e3a8a;
        font-weight: 700;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .pf-latest-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.45rem;
        font-size: 0.8rem;
    }

    .pf-latest-category {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        background: #f1f5f9;
        color: #0f172a;
        font-weight: 600;
        padding: 0.25rem 0.65rem;
        border-radius: 999px;
    }

    .pf-latest-title {
        font-size: 1.08rem;
        font-weight: 700;
        line-height: 1.38;
        margin: 0.35rem 0 0.45rem;
    }

    .pf-latest-title a {
        color: inherit;
        text-decoration: none;
    }

    .pf-latest-title a:hover {
        text-decoration: underline;
    }

    .pf-latest-description {
        color: #475569;
        font-size: 0.92rem;
        line-height: 1.55;
        margin-bottom: 0.85rem;
    }

    /* Action Bar Ala Forum (Balas / Suka / Status) */
    .pf-thread-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.65rem;
        padding-top: 0.75rem;
        border-top: 1px solid #f1f5f9;
    }

    .pf-latest-stats {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.5rem;
    }

    .pf-stat-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.82rem;
        font-weight: 600;
        color: #334155;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 0.3rem 0.65rem;
        border-radius: 999px;
    }

    .pf-reply-cta {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.82rem;
        font-weight: 600;
        text-decoration: none;
        padding: 0.35rem 0.75rem;
        border-radius: 999px;
        background: #eff6ff;
        color: #1d4ed8;
    }

    .pf-latest-closed {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.78rem;
        font-weight: 600;
        color: #b91c1c;
        background: #fef2f2;
        border: 1px solid #fecaca;
        padding: 0.25rem 0.6rem;
        border-radius: 999px;
    }

    /* Category Cards */
    .pf-category-card {
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 1.2rem;
    }

    .pf-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 0.85rem;
    }

    .pf-card-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding-top: 0.85rem;
        margin-top: 0.85rem;
        border-top: 1px solid #f1f5f9;
    }

    .pf-bottom {
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 1.35rem;
        margin-top: 2.5rem;
    }

    @media (min-width: 576px) {
        .pf-hero-pills {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .pf-section-heading {
            flex-direction: row;
            align-items: flex-end;
            justify-content: space-between;
        }
    }

    @media (min-width: 768px) {
        .pf-hero-modern {
            padding: 2.25rem;
        }

        .pf-create-banner {
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            padding: 1.5rem 1.75rem;
        }

        .pf-bottom {
            flex-direction: row;
            align-items: center;
            padding: 1.75rem;
        }
    }

    @media (max-width: 575.98px) {
        .pf-hero-actions .pf-btn,
        .pf-create-action .pf-btn,
        .pf-latest-pagination .pf-btn {
            width: 100%;
            justify-content: center;
        }

        .pf-thread-bar {
            flex-direction: column;
            align-items: stretch;
        }

        .pf-reply-cta {
            justify-content: center;
        }
    }
</style>
@endpush

@section('content')

<div class="pf-page">

    <div class="container">

        {{-- BREADCRUMB --}}
        <nav class="pf-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ url('/panglima') }}">
                <i class="bi bi-house-door"></i> Beranda
            </a>
            <i class="bi bi-chevron-right"></i>
            <span>Forum Literasi</span>
        </nav>

        {{-- HERO --}}
        <section class="pf-hero pf-hero-modern mt-2">

            <div class="pf-hero-content">

                <div class="pf-label">
                    <span class="pf-label-dot"></span>
                    KOMUNITAS LITERASI PANGLIMA
                </div>

                <h1>
                    Satu Gagasan,<br>
                    <span>Seribu Percakapan.</span>
                </h1>

                <p>
                    Ruang terbuka bagi para petualang literasi untuk
                    bertanya, berbagi pengalaman, menyampaikan gagasan,
                    dan saling menginspirasi.
                </p>

                <div class="pf-hero-actions">

                    <a href="#pf-kategori" class="pf-btn pf-btn-gold">
                        Jelajahi Diskusi
                        <i class="bi bi-arrow-down-right"></i>
                    </a>

                    @auth
                        <span class="pf-welcome">
                            <i class="bi bi-person-circle"></i>
                            Halo, {{ auth()->user()->name }}
                        </span>
                    @else
                        <span class="pf-welcome">
                            <i class="bi bi-people"></i>
                            Terbuka untuk semua pembaca
                        </span>
                    @endauth

                </div>

            </div>

            <div class="pf-hero-art pf-hero-pills">

                <div class="pf-pill-card pf-art-card-one">
                    <i class="bi bi-chat-dots-fill"></i>
                    <span>Berbagi cerita</span>
                </div>

                <div class="pf-pill-card pf-art-card-two">
                    <i class="bi bi-lightbulb-fill"></i>
                    <span>Bertukar ide</span>
                </div>

                <div class="pf-pill-card pf-art-card-three">
                    <i class="bi bi-book-half"></i>
                    <span>Tumbuh bersama</span>
                </div>

            </div>

        </section>

        {{-- AREA BUAT DISKUSI --}}
        <section class="pf-create-banner">

            <div class="d-flex align-items-start gap-3">
                <div class="pf-create-icon flex-shrink-0">
                    <i class="bi bi-pencil-square"></i>
                </div>

                <div class="pf-create-content">
                    <span>SUARAKAN GAGASANMU</span>
                    <h2>Punya sesuatu untuk dibagikan?</h2>
                    <p class="mb-0">
                        Mulai diskusi baru dan ajak anggota lain bertukar pikiran.
                        Pilih kategori yang paling sesuai dengan gagasanmu.
                    </p>
                </div>
            </div>

            <div class="pf-create-action flex-shrink-0">
                @auth
                    <a href="{{ route('panglima.forums.create.general') }}"
                       class="pf-btn pf-btn-navy">
                        <i class="bi bi-plus-lg"></i>
                        Buat Diskusi Baru
                    </a>
                @else
                    <a href="{{ route('login') }}" class="pf-btn pf-btn-navy">
                        Login untuk Berdiskusi
                    </a>
                @endauth
            </div>

        </section>

        {{-- DISKUSI TERBARU --}}
        <section class="pf-latest-section mt-4">

            <div class="pf-section-heading">
                <div>
                    <span class="pf-section-label">AKTIVITAS KOMUNITAS</span>
                    <h2 class="mb-1">Diskusi Terbaru</h2>
                    <p class="mb-0">
                        Ikuti gagasan dan percakapan terbaru dari seluruh kategori PANGLIMA.
                    </p>
                </div>

                <div class="pf-category-total">
                    {{ $forums->sum('topics_count') }} Diskusi
                </div>
            </div>

            <div class="pf-latest-list">

                @forelse ($latestTopics as $latestTopic)
                    @php
                        $authorName = $latestTopic->user->name ?? 'Anggota PANGLIMA';
                        $initial = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($authorName, 0, 1));
                        $discussionUrl = route('panglima.forums.discussion', [
                            'forum' => $latestTopic->forum->slug,
                            'topic' => $latestTopic->id,
                        ]);
                    @endphp

                    <article class="pf-latest-item">

                        <div class="pf-thread-head">

                            <div class="pf-author-block">
                                <span class="pf-avatar" aria-hidden="true">{{ $initial }}</span>
                                <div class="pf-latest-meta">
                                    <span class="pf-latest-author fw-semibold">
                                        {{ $authorName }}
                                    </span>
                                    <span class="pf-latest-category">
                                        <i class="{{ $latestTopic->forum->icon ?: 'bi bi-chat-square-text' }}"></i>
                                        {{ $latestTopic->forum->name }}
                                    </span>
                                </div>
                            </div>

                            <span class="pf-latest-time text-nowrap">
                                <i class="bi bi-clock"></i>
                                @if ($latestTopic->last_reply_at)
                                    {{ \Carbon\Carbon::parse($latestTopic->last_reply_at)->diffForHumans() }}
                                @else
                                    {{ $latestTopic->created_at->diffForHumans() }}
                                @endif
                            </span>

                        </div>

                        <h3 class="pf-latest-title">
                            <a href="{{ $discussionUrl }}">
                                {{ $latestTopic->title }}
                            </a>
                        </h3>

                        <p class="pf-latest-description">
                            {{ \Illuminate\Support\Str::limit(strip_tags($latestTopic->body), 240) }}
                        </p>

                        <div class="pf-thread-bar">

                            <div class="pf-latest-stats">

                                <span class="pf-stat-chip">
                                    <i class="bi bi-chat-left-text"></i>
                                    {{ $latestTopic->replies_count }} balasan
                                </span>

                                <span class="pf-stat-chip">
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

                            <a href="{{ $discussionUrl }}" class="pf-reply-cta">
                                <i class="bi bi-reply-fill"></i>
                                @if ($latestTopic->status === 'closed')
                                    Lihat Utas
                                @else
                                    Balas Diskusi
                                @endif
                            </a>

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

            </div>

            {{-- lihat semua --}}
            <div class="pf-latest-pagination">
                @if ($latestTopics->isNotEmpty())
                    <div class="text-center mt-4">
                        <a href="{{ route('panglima.forums.all') }}"
                           class="pf-btn pf-btn-navy">
                            Lihat Semua Diskusi
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                @endif
            </div>

        </section>

        {{-- KATEGORI --}}
        <section class="pf-category-section mt-5" id="pf-kategori">

            <div class="pf-section-heading">
                <div>
                    <span class="pf-section-label">TEMUKAN RUANGMU</span>
                    <h2 class="mb-1">Jelajahi Kategori</h2>
                    <p class="mb-0">Pilih ruang diskusi sesuai minat dan ketertarikanmu.</p>
                </div>

                <div class="pf-category-total">
                    {{ $forums->count() }} Kategori
                </div>
            </div>

            <div class="row g-3 g-md-4">

                @forelse ($forums as $forum)

                    <div class="col-12 col-md-6 col-xl-4">

                        <article class="pf-category-card">

                            <div>
                                <div class="pf-card-top">

                                    <div class="pf-card-icon">
                                        @if ($forum->icon)
                                            <i class="{{ $forum->icon }}"></i>
                                        @else
                                            <i class="bi bi-chat-square-text-fill"></i>
                                        @endif
                                    </div>

                                    <span class="pf-topic-count">
                                        <i class="bi bi-chat-dots"></i>
                                        {{ $forum->topics_count }} diskusi
                                    </span>

                                </div>

                                <div class="pf-card-content">

                                    <h3>{{ $forum->name }}</h3>

                                    <p>
                                        {{ $forum->description ?: 'Tempat berbagi gagasan, pengalaman, dan pengetahuan bersama.' }}
                                    </p>

                                </div>

                                <div class="pf-card-latest">

                                    @if ($forum->topics->isNotEmpty())
                                        <i class="bi bi-clock-history"></i>
                                        <span>
                                            Diskusi terbaru
                                            {{ $forum->topics->first()->created_at->diffForHumans() }}
                                        </span>
                                    @else
                                        <i class="bi bi-stars"></i>
                                        <span>Jadilah yang pertama berdiskusi</span>
                                    @endif

                                </div>
                            </div>

                            <div class="pf-card-actions">

                                <a href="{{ route('panglima.forums.show', $forum->slug) }}"
                                   class="pf-link-explore">
                                    Lihat Diskusi
                                    <i class="bi bi-arrow-right"></i>
                                </a>

                                @auth
                                    <a href="{{ route('panglima.forums.create', $forum->slug) }}"
                                       class="pf-link-create"
                                       title="Buat diskusi di {{ $forum->name }}">
                                        <i class="bi bi-plus-lg"></i>
                                        Buat
                                    </a>
                                @else
                                    <a href="{{ route('login') }}"
                                       class="pf-link-create">
                                        <i class="bi bi-box-arrow-in-right"></i>
                                        Login
                                    </a>
                                @endauth

                            </div>

                        </article>

                    </div>

                @empty

                    <div class="col-12">
                        <div class="pf-empty">
                            <div class="pf-empty-icon">
                                <i class="bi bi-chat-square-dots"></i>
                            </div>
                            <h3>Belum Ada Kategori Forum</h3>
                            <p>
                                Ruang diskusi sedang dipersiapkan.
                                Silakan kembali lagi nanti.
                            </p>
                        </div>
                    </div>

                @endforelse

            </div>

        </section>

        {{-- FOOTER BANNER --}}
        <section class="pf-bottom">

            <div class="pf-bottom-icon flex-shrink-0">
                <i class="bi bi-book-half"></i>
            </div>

            <div>
                <span>PANGLIMA • PETUALANG LITERASI MASYARAKAT</span>
                <h2>Literasi tumbuh ketika gagasan saling bertemu.</h2>
                <p class="mb-0">
                    Baca, diskusikan, bagikan, dan jadilah bagian
                    dari perubahan melalui literasi.
                </p>
            </div>

        </section>

    </div>

</div>

@endsection