
@extends('layouts.app')

@section('title', 'Beranda PANGLIMA')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/panglima-home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/panglima-profile-modal.css') }}">
    <link rel="stylesheet" href="{{ asset('css/panglima-home-timeline.css') }}">
@endpush

@section('content')
@php
    $user = auth()->user();
    $initial = strtoupper(substr($user->name ?? 'P', 0, 1));

    $dataProfil = $user->memberProfile;

    /*ambil Xp*/
    $totalXp = array_sum($xpProgress['xp'] ?? []);

    $statusNames = [
        'penjelajah' => 'Penjelajah',
        'cendekia' => 'Cendekia',
        'ksatria' => 'Ksatria',
        'panglima' => 'Panglima',
    ];

    $statusAktif = $xpProgress['unlocked_status']
        ? ($statusNames[$xpProgress['unlocked_status']] ?? 'Belum terbuka')
        : 'Belum terbuka';

    /*end ambil xp*/

    $kolomWajib = [
        'nik',
        'jenis_kelamin',
        'tahun_lahir',
        'kecamatan_id',
        'desa_id',
        'pendidikan_terakhir',
        'pekerjaan',
    ];

    $totalKolom = count($kolomWajib);

    $jumlahTerisi = 0;

    foreach ($kolomWajib as $kolom) {
        if (filled($dataProfil?->{$kolom})) {
            $jumlahTerisi++;
        }
    }

    $persentaseProfil = (int) round(
        ($jumlahTerisi / $totalKolom) * 100
    );

    $profilBelumLengkap = $persentaseProfil < 100;
@endphp

<div class="app-shell">

    {{-- POPUP KELENGKAPAN PROFIL --}}
    @if ($profilBelumLengkap)
    <div class="profile-modal" id="profileModal">
        <div class="profile-modal-backdrop"></div>

        <div class="profile-modal-content">

            <button type="button"
                    class="profile-modal-close"
                    id="closeProfileModal"
                    aria-label="Tutup popup">
                <i class="bi bi-x-lg"></i>
            </button>

            <div class="profile-modal-banner">
                <span class="profile-modal-label">
                    <i class="bi bi-stars"></i> PETUALANG PANGLIMA
                </span>

                <div class="profile-modal-illustration">
                    <i class="bi bi-book-half"></i>
                    <i class="bi bi-stars"></i>
                    <i class="bi bi-compass-fill"></i>
                </div>

                <h2>Ayo Lengkapi Profilmu!</h2>

                <p>
                    Kenali dirimu lebih dekat dan lengkapi data anggota
                    untuk memaksimalkan petualangan literasimu.
                </p>
            </div>

            <div class="profile-modal-body">

                <div class="profile-progress-heading">
                    <strong>Progres Profil</strong>
                    <span>{{ $persentaseProfil }}%</span>
                </div>

                <div class="profile-progress-track">
                    <div class="profile-progress-value"
                        style="width: {{ $persentaseProfil }}%">
                    </div>
                </div>

                <div class="profile-progress-info">
                    <i class="bi bi-gift-fill"></i>
                    <span>
                        {{ $jumlahTerisi }} dari {{ $totalKolom }}
                        data wajib sudah terisi.
                    </span>
                </div>

                <a href="{{ route('profile.edit') }}"
                class="profile-modal-button">
                    Lengkapi Sekarang
                    <i class="bi bi-arrow-right"></i>
                </a>

                <button type="button"
                        class="profile-modal-later"
                        id="laterProfileModal">
                    Nanti saja, saya lengkapi kemudian
                </button>

            </div>
        </div>
    </div>
    @endif

    {{-- HEADER UTAMA PANGLIMA --}}

    <div class="page-grid">

        {{-- SIDEBAR KIRI --}}
        <aside class="left-sidebar" id="leftSidebar">

            {{-- NAVIGASI --}}
            <nav class="main-nav" aria-label="Navigasi utama">
                <a class="nav-link active" href="{{ route('panglima.home') }}">
                    <i class="bi bi-house-door-fill"></i> Beranda
                </a>

                <a class="nav-link {{ request()->routeIs('panglima.literacy-journey') ? 'active' : '' }}"
                href="{{ route('panglima.literacy-journey') }}">
                    <i class="bi bi-compass"></i>
                    <span>Jelajah Literasi</span>
                </a>

                <a class="nav-link {{ request()->routeIs('panglima.games.*') ? 'active' : '' }}"
                href="{{ route('panglima.games.index') }}">
                    <i class="bi bi-controller"></i>
                    <span>Game Literasi</span>
                </a>

                <a class="nav-link" href="{{ route('panglima.quizzes.index') }}">
                    <i class="bi bi-patch-check"></i> Kuis
                </a>

                <a class="nav-link" href="{{ route('panglima.literary-works.gallery') }}">
                    <i class="bi bi-palette"></i> Galeri Karya
                </a>

                <a class="nav-link" href="{{ route('panglima.forums.index') }}">
                    <i class="bi bi-people"></i> Komunitas
                </a>

                <a class="nav-link" href="{{ route('panglima.forums.index') }}">
                    <i class="bi bi-chat-square-text"></i> Forum Diskusi
                </a>

                <a class="nav-link" href="{{ route('panglima.leaderboard') }}">
                    <i class="bi bi-trophy"></i> Papan Peringkat
                </a>

                <a class="nav-link" href="{{ route('panglima.digital-library.landing') }}">
                    <i class="bi bi-book-half"></i> Perpustakaan Digital
                </a>

                <a class="nav-link {{ request()->routeIs('panglima.contributions.*') ? 'active' : '' }}"
                href="{{ route('panglima.contributions.index') }}">
                    <i class="bi bi-hand-thumbs-up"></i>
                    <span>Kontribusi Literasi</span>
                </a>


            </nav>

            {{-- PANGKAT LITERASI BIRU --}}
            <div class="sidebar-level-card level-blue">
                <div class="sidebar-card-heading">
                    <span class="eyebrow">PANGKAT LITERASI</span>
                    <i class="bi bi-stars"></i>
                </div>

                <div class="level-identity">
                    <span class="mini-level-icon blue">
                        <i class="bi bi-compass-fill"></i>
                    </span>
                    <div>
                        <strong>Penjelajah</strong>
                        <small>Awali perjalanan literasimu</small>
                    </div>
                </div>

                <p class="sidebar-note">
                    Selesaikan aktivitas literasi untuk membuka status berikutnya.
                </p>
            </div>

            {{-- FOOTER SIDEBAR --}}
            <div class="sidebar-footer">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-link">
                        <i class="bi bi-box-arrow-right"></i> Keluar
                    </button>
                </form>
            </div>
        </aside>

        {{-- KONTEN TENGAH --}}
        <main class="main-content" id="beranda">

            {{-- BANNER SELAMAT DATANG --}}
            <section class="welcome-banner">
                <div class="welcome-copy">
                    <span class="welcome-kicker">
                        <i class="bi bi-stars"></i>
                        SELAMAT DATANG DI PANGLIMA
                    </span>

                    <h1>Halo, {{ $user->name }}! <span>👋</span></h1>

                    <p>
                        Setiap pengetahuan adalah kekuatan. Mulai petualanganmu,
                        temukan hal baru, dan jadilah inspirasi bagi masyarakat.
                    </p>

                    <a class="btn btn-gold" href="#jelajah">
                        Mulai Petualangan <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="welcome-art" aria-hidden="true">
                    <div class="sun-glow"></div>
                    <i class="bi bi-book-half book-art"></i>
                    <i class="bi bi-stars star-one"></i>
                    <i class="bi bi-stars star-two"></i>
                    <i class="bi bi-compass compass-art"></i>
                </div>
            </section>

            {{-- STATISTIK
            <section class="quick-stats" aria-label="Ringkasan aktivitas">
                <div class="stat-card">
                    <span class="stat-icon xp">
                        <i class="bi bi-lightning-charge-fill"></i>
                    </span>
                    <div>
                        <small>Pengalaman</small>
                        <strong>{{ number_format($totalXp, 0, ',', '.') }} <em>XP</em></strong>
                    </div>
                </div>

                <div class="stat-card">
                    <span class="stat-icon mission">
                        <i class="bi bi-flag-fill"></i>
                    </span>
                    <div>
                        <small>Aktivitas</small>
                        <strong>{{ $aktivitasSelesai }}<em> aktivitas</em></strong>
                    </div>
                </div>

                <div class="stat-card">
                    <span class="stat-icon streak">
                        <i class="bi bi-feather"></i>
                    </span>
                    <div>
                        <small>Karya</small>
                        <strong>{{ $jumlahKarya }}<em> karya</em></strong>
                    </div>
                </div>
                <div class="stat-card">
                    <span class="stat-icon streak">
                        <i class="bi bi-fire"></i>
                    </span>
                    <div>
                        <small>Kontribusi</small>
                        <strong>{{ $jumlahKontribusi }}<em> kontribusi</em></strong>
                    </div>
                </div>
            </section> --}}

            {{-- KOMUNITAS DAN UNGGAH STATUS --}}

            {{-- =====================================================
                LINIMASA KOMUNITAS PANGLIMA
            ===================================================== --}}
            <section class="section-block activity-section" id="komunitas">

                {{-- NOTIFIKASI --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ session('success') }}

                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                            aria-label="Tutup"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <strong>Postingan belum berhasil dibagikan.</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- FORM UNGGAH STATUS --}}
                <div class="post-composer">

                    <div class="composer-header">
                        <x-user-avatar :user="$user" size="md" />

                        <div class="composer-user-info">
                            <strong>{{ $user->name }}</strong>
                            <span>Bagikan cerita dan aktivitas literasimu</span>
                        </div>
                    </div>

                    <form
                        class="composer-form"
                        action="{{ route('panglima.community.store') }}"
                        method="POST"
                        enctype="multipart/form-data"
                    >
                        @csrf

                        <textarea
                            name="body"
                            rows="3"
                            maxlength="5000"
                            placeholder="Apa yang ingin kamu bagikan hari ini?"
                        >{{ old('body') }}</textarea>

                        <div class="composer-actions">

                            <label for="community-photos" class="composer-photo-button">
                                <i class="bi bi-image"></i>
                                Foto
                            </label>

                            <input
                                type="file"
                                id="community-photos"
                                name="photos[]"
                                accept="image/jpeg,image/png,image/webp"
                                multiple
                                hidden
                            >

                            <button type="submit" class="btn btn-gold">
                                <i class="bi bi-send-fill"></i>
                                Bagikan
                            </button>

                        </div>

                        <div id="community-photo-preview" class="community-photo-preview"></div>

                        <div class="composer-note">
                            <i class="bi bi-info-circle"></i>
                            Kamu dapat membagikan tulisan, foto, atau keduanya.
                            Maksimal 5 foto dalam satu postingan.
                        </div>

                    </form>
                </div>


                {{-- DAFTAR LINIMASA --}}
                {{-- DAFTAR LINIMASA --}}
                <div class="community-feed" id="community-feed"
                    data-csrf="{{ csrf_token() }}">

                    {{--<div class="feed-heading">
                        <div>
                            <span class="eyebrow">RUANG KEBERSAMAAN</span>
                            <h3>Linimasa PANGLIMA</h3>
                            <span>Berbagi cerita dan inspirasi bersama anggota lainnya.</span>
                        </div>
                    </div>--}}

                    @forelse ($latestPosts as $post)
                        <article class="feed-post"
                            data-post-id="{{ $post->id }}"
                            data-like-url="{{ route('panglima.interactions.like', ['type' => 'post', 'id' => $post->id]) }}"
                            data-comment-url="{{ route('panglima.interactions.comment', ['type' => 'post', 'id' => $post->id]) }}">

                            {{-- HEADER POSTINGAN --}}
                            <div class="feed-post-header">
                                <x-user-avatar :user="$post->user" size="md" />

                                <div class="feed-author">
                                    <strong>{{ $post->user->name }}</strong>
                                    <span>{{ $post->created_at->diffForHumans() }}</span>
                                </div>
                            </div>

                            {{-- ISI POSTINGAN --}}
                            @if ($post->body)
                                <div class="feed-post-body">
                                    {!! nl2br(e($post->body)) !!}
                                </div>
                            @endif

                            {{-- FOTO POSTINGAN --}}
                            @if ($post->media->isNotEmpty())
                                <div class="feed-post-media">
                                    @foreach ($post->media as $media)
                                        <a href="{{ asset('storage/' . $media->file_path) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="feed-media-item">

                                            <img src="{{ asset('storage/' . $media->file_path) }}"
                                                alt="Foto unggahan {{ $post->user->name }}"
                                                loading="lazy">
                                        </a>
                                    @endforeach
                                </div>
                            @endif

                            {{-- JUMLAH INTERAKSI --}}
                            <div class="feed-post-stats">
                                <button type="button"
                                    class="post-like-count {{ $post->is_liked ? 'is-liked' : '' }}"
                                    data-action="like"
                                    aria-label="{{ $post->is_liked ? 'Batalkan suka' : 'Suka postingan' }}"
                                    aria-pressed="{{ $post->is_liked ? 'true' : 'false' }}">

                                    <i class="bi {{ $post->is_liked ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                                    <span>{{ $post->likes_count }}</span> suka
                                </button>

                                <button type="button"
                                    class="post-comment-count"
                                    data-action="toggle-comments">
                                    <span class="comment-count-number">
                                        {{ $post->comments_count }}
                                    </span>
                                    komentar
                                </button>
                            </div>


                            {{-- PANEL KOMENTAR --}}
                            <div class="post-comments-panel" hidden>

                                {{-- FORM KOMENTAR UTAMA --}}
                                <form class="inline-comment-form"
                                    data-comment-form>

                                    <textarea name="body"
                                        rows="1"
                                        maxlength="5000"
                                        placeholder="Tulis komentar..."
                                        required></textarea>

                                    <button type="submit" aria-label="Kirim komentar">
                                        <i class="bi bi-send-fill"></i>
                                    </button>
                                </form>

                                {{-- DAFTAR KOMENTAR --}}
                                <div class="inline-comment-list">

                                    @foreach ($post->comments as $comment)
                                        <div class="comment-item"
                                            data-comment-id="{{ $comment->id }}">

                                            <div class="comment-main">
                                                <div class="comment-avatar">
                                                    {{ strtoupper(substr($comment->user->name ?? 'A', 0, 1)) }}
                                                </div>

                                                <div class="comment-content">
                                                    <div class="comment-bubble">
                                                        <strong>{{ $comment->user->name ?? 'Anggota PANGLIMA' }}</strong>
                                                        <p>{{ $comment->body }}</p>
                                                    </div>

                                                    <div class="comment-meta">
                                                        <span>{{ $comment->created_at->diffForHumans() }}</span>

                                                        <button type="button"
                                                            data-action="reply"
                                                            data-comment-id="{{ $comment->id }}">
                                                            Balas
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- BALASAN --}}
                                            <div class="comment-replies">
                                                @foreach ($comment->replies as $reply)
                                                    <div class="comment-item reply-item"
                                                        data-comment-id="{{ $reply->id }}">

                                                        <div class="comment-main">
                                                            <div class="comment-avatar">
                                                                {{ strtoupper(substr($reply->user->name ?? 'A', 0, 1)) }}
                                                            </div>

                                                            <div class="comment-content">
                                                                <div class="comment-bubble">
                                                                    <strong>{{ $reply->user->name ?? 'Anggota PANGLIMA' }}</strong>
                                                                    <p>{{ $reply->body }}</p>
                                                                </div>

                                                                <div class="comment-meta">
                                                                    <span>{{ $reply->created_at->diffForHumans() }}</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>

                                            {{-- FORM BALASAN AKAN DITAMPILKAN JS --}}
                                            <div class="reply-form-container"></div>

                                        </div>
                                    @endforeach

                                </div>
                            </div>
                        </article>

                    @empty
                        <div class="empty-state">
                            <i class="bi bi-chat-square-text"></i>
                            <h4>Belum ada unggahan</h4>
                            <p>
                                Belum ada cerita yang dibagikan.
                                Jadilah anggota pertama yang berbagi inspirasi di PANGLIMA.
                            </p>
                        </div>
                    @endforelse

                    @if ($latestPosts->hasPages())
                        <div class="feed-pagination">
                            {{ $latestPosts->links() }}
                        </div>
                    @endif

                </div>

            </section>
            <script src="{{ asset('js/panglima-community-interactions.js') }}" defer></script>




            {{-- EMPAT STATUS LITERASI --}}
            <section class="section-block" id="jelajah">
                <div class="section-heading">
                    <div>
                        <span class="eyebrow">PERJALANAN LITERASIMU</span>
                        <h2>Empat Pangkat Literasi</h2>
                        <p>Terus bertumbuh melalui pengalaman dan aktivitas literasi.</p>
                    </div>
                </div>

                <div class="level-grid">

                    <article class="level-card level-blue current">
                        <div class="level-card-top">
                            <span>PANGKAT 01</span>
                            <span class="status-pill">Penjelajah</span>
                        </div>
                        <div class="level-emblem">
                            <i class="bi bi-compass-fill"></i>
                        </div>
                        <h3>Penjelajah</h3>
                        <p><b>Menemukan dan mengakses informasi.</b></p>
                        <p>Klaim pangkat dengan kumpulkan 500XP Penjelajah.</p>
                    </article>

                    <article class="level-card level-green">
                        <div class="level-card-top">
                            <span>PANGKAT 02</span>
                            <span class="status-pill locked">Berikutnya</span>
                        </div>
                        <div class="level-emblem">
                            <i class="bi bi-book-half"></i>
                        </div>
                        <h3>Cendekia</h3>
                        <p><b>Memahami dan mengolah pengetahuan.</b></p>
                        <p>Klaim pangkat dengan kumpulkan 500XP Cendekia dan telah klaim Pejelajah.</p>
                    </article>

                    <article class="level-card level-purple">
                        <div class="level-card-top">
                            <span>PANGKAT 03</span>
                            <span class="status-pill locked">Berikutnya</span>
                        </div>
                        <div class="level-emblem">
                            <i class="bi bi-lightbulb-fill"></i>
                        </div>
                        <h3>Ksatria</h3>
                        <p><b>Berkarya dan mengembangkan gagasan.</b></p>
                        <p>Klaim pangkat dengan kumpulkan 500XP Ksatria dan telah klaim Cendekia.</p>
                    </article>

                    <article class="level-card level-gold">
                        <div class="level-card-top">
                            <span>PANGKAT 04</span>
                            <span class="status-pill locked">Puncak</span>
                        </div>
                        <div class="level-emblem">
                            <i class="bi bi-shield-fill-check"></i>
                        </div>
                        <h3>Panglima</h3>
                        <p><b>Memberi dampak bagi masyarakat.</b></p>
                        <p>Klaim pangkat dengan kumpulkan 500XP Panglima dan telah klaim Ksatria.</p>
                    </article>

                </div>
            </section>

            {{-- MISI PETUALANGAN --}}
            {{--<section class="section-block" id="game">
                <div class="section-heading">
                    <div>
                        <span class="eyebrow">BELAJAR SAMBIL BERMAIN</span>
                        <h2>Misi Petualangan</h2>
                        <p>Tantangan literasi untuk menambah pengalamanmu.</p>
                    </div>
                    <a href="#game" class="text-link">
                        Jelajahi misi <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="empty-state">
                    <span><i class="bi bi-controller"></i></span>
                    <strong>Petualangan segera dimulai!</strong>
                    <p>Misi dan tantangan literasi akan tampil di sini.</p>
                </div>
            </section>--}}

            {{-- KUIS TERBARU --}}
            <section class="section-block" id="kuis">
                <div class="section-heading">
                    <div>
                        <span class="eyebrow">UJI PENGETAHUANMU</span>
                        <h2>Kuis Literasi</h2>
                        <p>Asah pengetahuan dan kumpulkan pengalaman melalui kuis.</p>
                    </div>

                    <a href="{{ route('panglima.quizzes.index') }}" class="text-link">
                        Lihat semua kuis <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="game-list">
                    @forelse ($latestQuizzes as $quiz)
                        <article class="game-card">
                            <div class="game-cover">
                                <i class="bi bi-patch-question"></i>
                            </div>

                            <div class="game-info">
                                <h3>{{ $quiz->title }}</h3>

                                <p>
                                    {{ $quiz->description ?: 'Uji pengetahuanmu melalui kuis literasi.' }}
                                </p>

                                <small>
                                    <i class="bi bi-book"></i>
                                    {{ $quiz->literacyDomain?->name ?? 'Kuis Literasi' }}
                                </small>

                                <form action="{{ route('panglima.quizzes.start', $quiz->slug) }}"
                                    method="POST">
                                    @csrf

                                    <button type="submit" class="game-button">
                                        Mulai Kuis <i class="bi bi-arrow-right"></i>
                                    </button>
                                </form>

                            </div>
                        </article>
                    @empty
                        <div class="empty-state">
                            <span><i class="bi bi-patch-question"></i></span>
                            <strong>Belum ada kuis tersedia</strong>
                            <p>Kuis literasi yang telah diterbitkan akan tampil di sini.</p>
                        </div>
                    @endforelse
                </div>

            </section>


            {{-- FORUM DISKUSI --}}
            <section class="section-block" id="forum">
                <div class="section-heading">
                    <div>
                        <span class="eyebrow">RUANG BERTUKAR GAGASAN</span>
                        <h2>Diskusi Terbaru</h2>
                        <p>Ikuti percakapan dan berbagi pengetahuan bersama anggota PANGLIMA.</p>
                    </div>

                    <a href="{{ route('panglima.forums.index') }}" class="text-link">
                        Lihat semua diskusi <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="forum-list">
                    @forelse ($latestTopics as $topic)
                        <article class="forum-card">
                            <span class="forum-icon">
                                <i class="bi bi-chat-square-text"></i>
                            </span>

                            <div class="forum-info">
                                <h3>
                                    <a href="{{ route('panglima.forums.discussion', [$topic->forum->slug,$topic->id]) }}">
                                        {{ $topic->title }}
                                    </a>
                                </h3>

                                <p>
                                    {{ $topic->user->name }}
                                    <span class="mx-1">·</span>
                                    {{ $topic->forum->name }}
                                </p>

                                <small>
                                    <i class="bi bi-chat-dots"></i>
                                    {{ $topic->replies_count }} komentar
                                </small>
                            </div>

                            <a href="{{ route('panglima.forums.discussion', [
                                    $topic->forum->slug,
                                    $topic->id
                                ]) }}"
                            class="forum-arrow"
                            aria-label="Buka diskusi {{ $topic->title }}">
                                <i class="bi bi-chevron-right"></i>
                            </a>

                        </article>
                    @empty
                        <div class="empty-state">
                            <span><i class="bi bi-chat-square-text"></i></span>
                            <strong>Belum ada diskusi</strong>
                            <p>Diskusi yang dibuat anggota akan ditampilkan di sini.</p>
                        </div>
                    @endforelse
                </div>
            </section>

            {{-- GALERI KARYA --}}
            <section class="section-block literary-gallery-preview" id="karya">
                <div class="gallery-preview-heading">
                    <div>
                        <span class="eyebrow">RUANG KREATIVITAS</span>
                        <h2>Galeri Karya</h2>
                        <p>
                            Ide, cerita, dan inspirasi dari para petualang literasi.
                        </p>
                    </div>

                    <a href="{{ route('panglima.literary-works.gallery') }}"
                    class="gallery-view-all">
                        Lihat Semua Karya
                        <i class="bi bi-arrow-up-right"></i>
                    </a>
                </div>

                @if(isset($featuredWorks) && $featuredWorks->count())
                    <div class="literary-preview-grid">
                        @foreach($featuredWorks as $work)
                            <a href="{{ route('panglima.literary-works.show', $work->id) }}"
                            class="literary-preview-card">

                                <div class="literary-preview-cover">
                                    @if($work->cover_path)
                                        <img src="{{ asset('storage/' . $work->cover_path) }}"
                                            alt="{{ $work->title }}">
                                    @else
                                        <div class="literary-cover-placeholder">
                                            <i class="bi bi-journal-richtext"></i>
                                        </div>
                                    @endif

                                    <span class="literary-cover-label">
                                        {{ $work->workType->name ?? 'Karya Literasi' }}
                                    </span>
                                </div>

                                <div class="literary-preview-content">
                                    <h3>{{ $work->title }}</h3>

                                    <p class="literary-preview-description">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($work->description), 100) }}
                                    </p>

                                    <div class="literary-preview-author">
                                        <span class="author-avatar">
                                            <i class="bi bi-person"></i>
                                        </span>

                                        <span>
                                            <small>Karya oleh</small>
                                            <strong>{{ $work->user->name ?? 'Anggota PANGLIMA' }}</strong>
                                        </span>

                                        <i class="bi bi-arrow-right-circle ms-auto"></i>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="gallery-empty-state">
                        <span><i class="bi bi-palette"></i></span>
                        <strong>Ruang kreativitas sedang menunggu karyamu</strong>
                        <p>Jadilah bagian dari cerita dan inspirasi di PANGLIMA.</p>
                    </div>
                @endif
            </section>



            {{-- PERPUSTAKAAN DIGITAL --}}


            {{-- PERPUSTAKAAN DIGITAL --}}
            <section class="section-block digital-library-preview" id="perpustakaan">
                <div class="gallery-preview-heading">
                    <div>
                        <span class="eyebrow">JENDELA PENGETAHUAN</span>
                        <h2>Perpustakaan Digital</h2>
                        <p>Temukan bacaan menarik untuk menemani petualanganmu.</p>
                    </div>

                    <a href="{{ route('panglima.digital-library.landing') }}"
                    class="gallery-view-all">
                        Jelajahi Buku
                        <i class="bi bi-arrow-up-right"></i>
                    </a>
                </div>

                @if(isset($latestBooks) && $latestBooks->count())
                    <div class="digital-book-grid">
                        @foreach($latestBooks as $book)
                            <a href="{{ route('panglima.digital-library.show', $book->slug) }}"
                            class="digital-book-card">

                                <div class="digital-book-cover">
                                    @if($book->cover_path)
                                        <img src="{{ asset('storage/' . $book->cover_path) }}"
                                            alt="{{ $book->title }}">
                                    @else
                                        <div class="digital-book-placeholder">
                                            <i class="bi bi-book-half"></i>
                                        </div>
                                    @endif
                                </div>

                                <div class="digital-book-info">
                                    <h3>{{ $book->title }}</h3>
                                </div>

                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="gallery-empty-state">
                        <span><i class="bi bi-bookshelf"></i></span>
                        <strong>Koleksi bacaan sedang dipersiapkan</strong>
                        <p>Buku-buku pilihan akan hadir untuk menemani perjalanan literasimu.</p>
                    </div>
                @endif
            </section>

        </main>

        {{-- SIDEBAR KANAN --}}
        <aside class="right-sidebar">


            {{-- PROFIL AKUN HANYA DI SEBELAH KANAN --}}
                <div class="right-card-heading">
                    <h3>Petualang Saya</h3>
                    <i class="bi bi-three-dots"></i>
                </div>

                <div class="profile-row">
                    <x-user-avatar size="lg" />
                    <div>
                        <strong>{{ $user->name }}</strong>
                        <small>Anggota PANGLIMA</small>
                    </div>
                </div>

                <div class="profile-xp">
                    {{--<div>
                        <span>Total XP</span>
                        <strong>{{ number_format($totalXp, 0, ',', '.') }}</strong>
                    </div>
                    <div>
                        <span>Status</span>
                        <strong>{{ $statusAktif }}</strong>
                    </div>  --}}
                </div>
            </section>

            {{-- TARGET PANGKAT LITERASI --}}
            <section class="right-card" id="kompetensi">

                <div class="right-card-heading">
                    <h3>Perjalanan berikutnya</h3>
                    <i class="bi bi-bullseye"></i>
                </div>

                @php
                    $pangkatNames = [
                        'penjelajah' => 'Penjelajah',
                        'cendekia' => 'Cendekia',
                        'ksatria' => 'Ksatria',
                        'panglima' => 'Panglima',
                    ];

                    $nextPangkat = $xpProgress['next_status'] ?? null;
                    $currentXp = (int) ($xpProgress['next_status_xp'] ?? 0);
                    $targetXp = (int) ($xpProgress['next_threshold'] ?? 0);
                    $remainingXp = max(0, $targetXp - $currentXp);
                    $progressPercent = (int) ($xpProgress['progress_percent'] ?? 0);

                    $nextPangkatName = $nextPangkat
                        ? ($pangkatNames[$nextPangkat] ?? ucfirst($nextPangkat))
                        : null;
                @endphp

                @if($nextPangkat)

                    <div class="target-level">
                        <span class="mini-level-icon green">
                            <i class="bi bi-book-half"></i>
                        </span>

                        <div>
                            <strong>Menuju {{ $nextPangkatName }}</strong>
                            <small>
                                @if($nextPangkat === 'penjelajah' && !($xpProgress['profile_complete'] ?? false))
                                    Lengkapi profil untuk membuka pangkat Penjelajah.
                                @else
                                    Kurang {{ number_format($remainingXp, 0, ',', '.') }} XP lagi.
                                @endif
                            </small>
                        </div>
                    </div>

                    <div class="target-xp-info">
                        <strong>
                            {{ number_format($currentXp, 0, ',', '.') }}
                            <span>/ {{ number_format($targetXp, 0, ',', '.') }} XP</span>
                        </strong>

                        <span>{{ $progressPercent }}%</span>
                    </div>

                    <div class="target-progress">
                        <div class="target-progress-bar"
                            style="width: {{ $progressPercent }}%">
                        </div>
                    </div>

                    @if($nextPangkat === 'penjelajah' && !($xpProgress['profile_complete'] ?? false))
                        <div class="target-remaining">
                            Lengkapi data profil anggota terlebih dahulu.
                        </div>
                    @else
                        <div class="target-remaining">
                            Masih membutuhkan
                            {{ number_format($remainingXp, 0, ',', '.') }} XP
                            untuk mencapai {{ $nextPangkatName }}.
                        </div>
                    @endif

                @else

                    <div class="target-level">
                        <span class="mini-level-icon green">
                            <i class="bi bi-trophy-fill"></i>
                        </span>

                        <div>
                            <strong>Semua Pangkat Terbuka!</strong>
                            <small>Selamat, kamu telah mencapai Panglima.</small>
                        </div>
                    </div>

                @endif

                <a href="#jelajah" class="btn btn-soft w-100 mt-3">
                    Lihat perjalanan pangkat
                </a>

            </section>

            {{-- PAPAN PERINGKAT --}}
            <section class="right-card" id="peringkat">

                <div class="right-card-heading">
                    <h3>Papan Peringkat</h3>
                    <i class="bi bi-trophy"></i>
                </div>

                @if(isset($topLeaderboard) && $topLeaderboard->isNotEmpty())

                    <div class="mini-leaderboard">

                        @foreach($topLeaderboard as $member)

                            <div class="mini-leaderboard-item">

                                <span class="mini-rank rank-{{ $member->rank_number }}">
                                    @if($member->rank_number === 1)
                                        <i class="bi bi-trophy-fill"></i>
                                    @elseif($member->rank_number === 2)
                                        <i class="bi bi-award-fill"></i>
                                    @elseif($member->rank_number === 3)
                                        <i class="bi bi-award"></i>
                                    @else
                                        {{ $member->rank_number }}
                                    @endif
                                </span>

                                <a href="{{ route('panglima.members.show', $member->id) }}"
                                class="mini-member-avatar">
                                    <x-user-avatar :user="$member" size="leaderboard" />
                                </a>

                                <div class="mini-member-info">
                                    <a href="{{ route('panglima.members.show', $member->id) }}"
                                    class="mini-member-name">
                                        {{ $member->name }}
                                    </a>

                                    <span class="mini-member-rank">
                                        {{ $member->pangkat_literasi }}
                                    </span>
                                </div>

                                <div class="mini-member-xp">
                                    {{ number_format($member->total_xp, 0, ',', '.') }}
                                    <small>XP</small>
                                </div>

                            </div>

                        @endforeach

                    </div>

                @else

                    <div class="empty-state compact-empty">
                        <span><i class="bi bi-bar-chart"></i></span>
                        <p>Belum ada peringkat petualang.</p>
                    </div>

                @endif

                <a href="{{ route('panglima.leaderboard') }}"
                class="mini-leaderboard-link">
                    Lihat Papan Peringkat
                    <i class="bi bi-arrow-right"></i>
                </a>

            </section>

            {{-- PESAN HARIAN --}}
            <section class="right-card daily-card">
                <div class="right-card-heading">
                    <h3>Pesan hari ini</h3>
                    <i class="bi bi-quote"></i>
                </div>

                <p>
                    “Membaca membuka jendela dunia, pengetahuan menuntun langkah kita.”
                </p>
                <span>Semangat bertualang! ✨</span>
            </section>

            {{-- <div class="right-footer">
                Tentang PANGLIMA · Bantuan · Kebijakan Privasi
                <br>Disarpus Kabupaten Sumedang
            </div> --}}
        </aside>
    </div>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- NAVIGASI BAWAH HP --}}
    <nav class="mobile-bottom-nav" aria-label="Navigasi mobile">
        <a class="active" href="#beranda">
            <i class="bi bi-house-door-fill"></i>
            <span>Beranda</span>
        </a>
        <a href="#jelajah">
            <i class="bi bi-compass"></i>
            <span>Jelajah</span>
        </a>
        <a href="#game">
            <i class="bi bi-controller"></i>
            <span>Game</span>
        </a>
        <a href="#komunitas">
            <i class="bi bi-people"></i>
            <span>Komunitas</span>
        </a>
        <a href="#kompetensi">
            <i class="bi bi-person-circle"></i>
            <span>Profil</span>
        </a>
    </nav>

</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/panglima-profile-modal.js') }}"></script>
@endpush
