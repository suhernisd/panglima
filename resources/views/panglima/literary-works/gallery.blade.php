
@extends('layouts.app')

@section('title', 'Galeri Karya | PANGLIMA')

@section('content')

<style>
    .gallery-page {
        --gallery-navy: #102b4e;
        --gallery-gold: #f4c66a;
        padding: 28px 16px 60px;
    }

    @media (max-width: 767.98px) {
        .gallery-page {
            padding: 16px 16px 50px;
        }
    }

    .gallery-hero {
        position: relative;
        overflow: hidden;
        padding: 42px;
        border-radius: 24px;
        color: #fff;
        background:
            radial-gradient(circle at 90% 10%, rgba(244,198,106,.25), transparent 28%),
            linear-gradient(120deg, #102b4e, #1b456e);
        margin-bottom: 34px;
    }

    .gallery-hero::after {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 50%;
        right: -55px;
        bottom: -125px;
    }

    .gallery-hero h1 {
        font-size: clamp(1.8rem, 4vw, 2.7rem);
        font-weight: 800;
        letter-spacing: -.8px;
        margin-bottom: 12px;
    }

    .gallery-hero p {
        max-width: 590px;
        color: rgba(255,255,255,.78);
        margin-bottom: 0;
        line-height: 1.7;
    }

    .gallery-hero .hero-icon {
        width: 68px;
        height: 68px;
        display: grid;
        place-items: center;
        border-radius: 20px;
        background: rgba(244,198,106,.16);
        color: var(--gallery-gold);
        font-size: 2rem;
        margin-bottom: 22px;
    }

    .gallery-section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 22px;
    }

    .gallery-section-heading h2 {
        color: var(--gallery-navy);
        font-size: 1.35rem;
        font-weight: 800;
        margin: 0;
    }

    .gallery-section-heading p {
        color: #8491a2;
        font-size: .9rem;
        margin: 5px 0 0;
    }

    .gallery-count {
        background: #fff8e8;
        color: #916719;
        padding: 8px 14px;
        border-radius: 30px;
        font-size: .82rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .gallery-card {
        height: 100%;
        overflow: hidden;
        border: 1px solid #edf0f4;
        border-radius: 19px;
        background: #fff;
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .gallery-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 36px rgba(16,43,78,.11);
    }

    .gallery-cover {
        position: relative;
        height: 220px;
        overflow: hidden;
        background: linear-gradient(135deg, #e9eef5, #f8f3e8);
    }

    .gallery-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .4s ease;
    }

    .gallery-card:hover .gallery-cover img {
        transform: scale(1.05);
    }

    .gallery-cover-placeholder {
        width: 100%;
        height: 100%;
        display: grid;
        place-items: center;
        color: #9aa9ba;
        font-size: 3.5rem;
    }

    .gallery-approved {
        position: absolute;
        top: 14px;
        left: 14px;
        padding: 6px 11px;
        border-radius: 30px;
        background: rgba(255,255,255,.94);
        color: #23845c;
        font-size: .72rem;
        font-weight: 700;
        box-shadow: 0 3px 12px rgba(0,0,0,.06);
    }

    .gallery-card-body {
        padding: 19px;
    }

    .gallery-work-type {
        display: inline-block;
        color: #a47724;
        background: #fff7e7;
        border-radius: 7px;
        padding: 5px 9px;
        font-size: .72rem;
        font-weight: 700;
        margin-bottom: 11px;
    }

    .gallery-work-title {
        color: #1d2d42;
        font-size: 1.06rem;
        font-weight: 800;
        line-height: 1.45;
        margin-bottom: 9px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 3.05rem;
    }

    .gallery-work-description {
        color: #7c8998;
        font-size: .86rem;
        line-height: 1.6;
        min-height: 42px;
        margin-bottom: 17px;
    }

    .gallery-author {
        display: flex;
        align-items: center;
        gap: 10px;
        padding-top: 14px;
        border-top: 1px solid #f0f2f5;
    }

    .gallery-author-avatar {
        width: 36px;
        height: 36px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #edf2f8;
        color: var(--gallery-navy);
        font-weight: 800;
        font-size: .85rem;
    }

    .gallery-author-info {
        min-width: 0;
        flex: 1;
    }

    .gallery-author-name {
        color: #34445a;
        font-size: .82rem;
        font-weight: 700;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .gallery-date {
        color: #9aa4b1;
        font-size: .73rem;
        margin-top: 2px;
    }

    .gallery-detail-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--gallery-navy);
        font-size: .8rem;
        font-weight: 800;
        text-decoration: none;
        white-space: nowrap;
    }

    .gallery-detail-link:hover {
        color: #bd8c2f;
    }

    .gallery-empty {
        padding: 65px 20px;
        text-align: center;
        border: 1px dashed #dce2e9;
        border-radius: 20px;
        background: #fff;
    }

    .gallery-empty i {
        font-size: 3rem;
        color: #c1cbd6;
    }

    .gallery-empty h3 {
        color: var(--gallery-navy);
        font-size: 1.15rem;
        font-weight: 800;
        margin-top: 16px;
    }

    .gallery-empty p {
        color: #8793a1;
        margin-bottom: 0;
    }

    .gallery-pagination {
        margin-top: 32px;
    }

    @media (max-width: 767.98px) {
        .gallery-page {
            padding-top: 16px;
        }

        .gallery-hero {
            padding: 28px 23px;
            border-radius: 19px;
        }

        .gallery-cover {
            height: 200px;
        }

        .gallery-section-heading {
            align-items: flex-start;
        }
    }
</style>

<div class="container gallery-page">

    {{-- HERO --}}
    <section class="gallery-hero">
        <div class="hero-icon">
            <i class="bi bi-palette2"></i>
        </div>

        <h1>Galeri Karya</h1>

        <p>
            Setiap karya punya cerita. Temukan inspirasi, jelajahi kreativitas,
            dan apresiasi karya-karya terbaik dari para petualang literasi PANGLIMA.
        </p>

        @auth
            <div class="mt-4">
                <a href="{{ route('panglima.literary-works.create') }}"
                class="btn btn-warning fw-bold px-4 py-3 rounded-pill">
                    <i class="bi bi-cloud-arrow-up-fill me-2"></i>
                    Unggah Karya Saya
                </a>
            </div>
        @endauth


    </section>

    {{-- JUDUL GALERI --}}
    <div class="gallery-section-heading">
        <div>
            <h2>Karya Pilihan Anggota</h2>
            <p>Ruang apresiasi untuk kreativitas dan inspirasi.</p>
        </div>

        <span class="gallery-count">
            <i class="bi bi-collection me-1"></i>
            {{ $works->total() }} Karya
        </span>
    </div>


    {{-- DAFTAR KARYA --}}
    @if($works->count())

        <div class="row g-4">

            @foreach($works as $work)
                <div class="col-12 col-sm-6 col-lg-4">

                    <article class="gallery-card">

                        {{-- COVER --}}
                        <div class="gallery-cover">

                            @if($work->cover_path)
                                <img
                                    src="{{ asset('storage/' . $work->cover_path) }}"
                                    alt="Sampul {{ $work->title }}"
                                    loading="lazy"
                                >
                            @else
                                <div class="gallery-cover-placeholder">
                                    <i class="bi bi-journal-richtext"></i>
                                </div>
                            @endif

                            <span class="gallery-approved">
                                <i class="bi bi-patch-check-fill me-1"></i>
                                Terverifikasi
                            </span>

                        </div>

                        {{-- INFORMASI KARYA --}}
                        <div class="gallery-card-body">

                            <span class="gallery-work-type">
                                {{ $work->workType->name ?? 'Karya Literasi' }}
                            </span>

                            @if($work->literacyDomain)
                                <div class="mb-2">
                                    <span class="badge rounded-pill text-bg-light border">
                                        <i class="bi bi-bookmark-star me-1"></i>
                                        {{ $work->literacyDomain->name }}
                                    </span>
                                </div>
                            @endif

                            <h3 class="gallery-work-title">
                                {{ $work->title }}
                            </h3>

                            <p class="gallery-work-description">
                                {{ $work->description
                                    ? \Illuminate\Support\Str::limit($work->description, 90)
                                    : 'Sebuah karya literasi dari anggota PANGLIMA.' }}
                            </p>

                            {{-- PENULIS DAN DETAIL --}}
                            <div class="gallery-author">

                                <div class="gallery-author-avatar">
                                    {{ strtoupper(substr($work->user->name ?? 'A', 0, 1)) }}
                                </div>

                                <div class="gallery-author-info">
                                    <div class="gallery-author-name">
                                        {{ $work->user->name ?? 'Anggota PANGLIMA' }}
                                    </div>

                                    <div class="gallery-date">
                                        {{ $work->updated_at->translatedFormat('d M Y') }}
                                    </div>
                                </div>

                                <a
                                    href="{{ route('panglima.literary-works.show', $work->id) }}"
                                    class="gallery-detail-link"
                                >
                                    Jelajahi
                                    <i class="bi bi-arrow-up-right"></i>
                                </a>

                            </div>

                        </div>
                    </article>

                </div>
            @endforeach

        </div>

        {{-- PAGINATION --}}
        <div class="gallery-pagination">
            {{ $works->links() }}
        </div>

    @else

        <div class="gallery-empty">
            <i class="bi bi-journal-bookmark"></i>

            <h3>Galeri Masih Menunggu Karya</h3>

            <p>
                Belum ada karya yang dipublikasikan.
                Jadilah salah satu anggota pertama yang berbagi inspirasi!
            </p>
        </div>

    @endif

</div>

@endsection
