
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

        {{-- HERO --}}
        <section class="pf-hero">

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

            <div class="pf-hero-art">

                <div class="pf-art-circle">
                    <i class="bi bi-chat-square-heart-fill"></i>
                </div>

                <div class="pf-art-card pf-art-card-one">
                    <i class="bi bi-chat-dots-fill"></i>
                    <span>Berbagi cerita</span>
                </div>

                <div class="pf-art-card pf-art-card-two">
                    <i class="bi bi-lightbulb-fill"></i>
                    <span>Bertukar ide</span>
                </div>

                <div class="pf-art-card pf-art-card-three">
                    <i class="bi bi-book-half"></i>
                    <span>Tumbuh bersama</span>
                </div>

            </div>

        </section>

    

        {{-- AREA BUAT DISKUSI --}}
        <section class="pf-create-banner">

            <div class="pf-create-icon">
                <i class="bi bi-pencil-square"></i>
            </div>

            <div class="pf-create-content">
                <span>SUARAKAN GAGASANMU</span>
                <h2>Punya sesuatu untuk dibagikan?</h2>
                <p>
                    Mulai diskusi baru dan ajak anggota lain bertukar pikiran.
                    Pilih kategori yang paling sesuai dengan gagasanmu.
                </p>
            </div>

            <div class="pf-create-action">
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
                    {{ $forums->sum('topics_count') }} Diskusi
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
        <section class="pf-category-section" id="pf-kategori">

            <div class="pf-section-heading">
                <div>
                    <span class="pf-section-label">TEMUKAN RUANGMU</span>
                    <h2>Jelajahi Kategori</h2>
                    <p>Pilih ruang diskusi sesuai minat dan ketertarikanmu.</p>
                </div>

                <div class="pf-category-total">
                    {{ $forums->count() }} Kategori
                </div>
            </div>

            <div class="row g-4">

                @forelse ($forums as $forum)

                    <div class="col-md-6 col-xl-4">

                        <article class="pf-category-card">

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
