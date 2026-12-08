
@extends('layouts.app')

@section('title', 'Profil Saya | PANGLIMA')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/panglima-profile.css') }}">
    <link rel="stylesheet" href="{{ asset('css/panglima-profile-posts.css') }}">
@endpush

@section('content')

@php
    $totalXp = collect($xpProgress['xp'] ?? [])->sum();
    $xpTracks = $xpProgress['xp'] ?? [];

    // Konfigurasi status diambil dari database melalui XpProgressService.
    $statuses = collect($xpProgress['tracks'] ?? []);

    $statusOrder = $statuses->pluck('track')->all();
    $unlockedStatus = $xpProgress['unlocked_status'] ?? null;

    $unlockedIndex = $unlockedStatus
        ? array_search($unlockedStatus, $statusOrder, true)
        : false;

    $currentStatus = $unlockedIndex !== false
        ? $statuses->get($unlockedIndex)
        : null;

    $booksRead = $booksRead ?? collect();
    $favoriteBooks = $favoriteBooks ?? collect();
    $savedBooks = $savedBooks ?? collect();
    $myWorks = $myWorks ?? collect();

    // Disiapkan untuk integrasi fitur berikutnya.
    $myPosts = $myPosts ?? collect();
    $myForumDiscussions = $myForumDiscussions ?? collect();
    $myPlayedGames = $myPlayedGames ?? collect();
@endphp

<div class="profile-dashboard">

    {{-- HEADER PROFIL PENUH --}}
    <section class="profile-hero">
        <div class="profile-hero-decoration decoration-one"></div>
        <div class="profile-hero-decoration decoration-two"></div>

        <div class="profile-hero-content">
        
            <div class="profile-avatar-wrapper">
                <button type="button"
                        class="profile-avatar-large"
                        id="profileAvatarToggle"
                        aria-label="Menu foto profil"
                        aria-haspopup="true"
                        aria-expanded="false">

                    <x-user-avatar
                        :user="$user"
                        size="md"
                        class="profile-avatar-photo"
                    />

                </button>

                <div class="profile-avatar-menu" id="profileAvatarMenu">
                    <button type="button" id="viewProfilePhoto">
                        <i class="bi bi-eye"></i>
                        Lihat Foto Profil
                    </button>

                    <button type="button" id="editProfilePhoto">
                        <i class="bi bi-camera"></i>
                        Edit Foto Profil
                    </button>

                    <a href="{{ route('profile.edit') }}">
                        <i class="bi bi-pencil-square"></i>
                        Edit Profil
                    </a>
                </div>
            </div>


        
            <div class="profile-identity">

                

                <div class="profile-current-status">
                    <i class="bi {{ $currentStatus?->icon ?? 'bi-compass-fill' }}"></i>
                    <span>
                        {{ $currentStatus ? ucfirst($currentStatus->track) : 'Calon Penjelajah' }}
                    </span>
                </div>
                <h1>{{ $user->name }}</h1>

                <div class="profile-identity-tags">
                    <span>
                        <i class="bi bi-calendar3"></i>
                        Bergabung {{ $user->created_at?->translatedFormat('M Y') }}
                    </span>
                </div>

            </div>

          
            {{-- STATISTIK PROFIL --}}
            <div class="profile-hero-stats">

                <div class="hero-stat-item">
                    <strong>{{ $booksRead->count() }}</strong>
                    <span>
                        <i class="bi bi-book-half"></i>
                        Buku Dibaca
                    </span>
                </div>

                <div class="hero-stat-item">
                    <strong>{{ $aktivitasSelesai }}</strong>
                    <span>
                        <i class="bi bi-flag-fill"></i>
                        Aktivitas Selesai
                    </span>
                </div>

                <div class="hero-stat-item">
                    <strong>{{ $myWorks->count() }}</strong>
                    <span>
                        <i class="bi bi-palette-fill"></i>
                        Karya
                    </span>
                </div>

                <div class="hero-stat-item">
                    <strong>{{ $jumlahKontribusi }}</strong>
                    <span>
                        <i class="bi bi-fire"></i>
                        Kontribusi
                    </span>
                </div>

                <div class="hero-stat-item">
                    <strong>{{ number_format($totalXp, 0, ',', '.') }}</strong>
                    <span>
                        <i class="bi bi-lightning-charge-fill"></i>
                        Total XP
                    </span>
                </div>

            </div>


        </div>

       
    </section>


    {{-- POPUP EDIT FOTO PROFIL --}}
    <div class="photo-modal-overlay" id="editPhotoModal">
        <div class="photo-modal">

            <div class="photo-modal-header">
                <div>
                    <h3>Ubah Foto Profil</h3>
                    <p>Pilih foto terbaik untuk profilmu.</p>
                </div>
                <button type="button" class="photo-modal-close" id="closeEditPhoto">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <form action="{{ route('profile.photo.update') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <div class="photo-preview-area">
                    <div class="photo-preview-circle">
                        <img
                            id="photoPreview"
                            src="{{ $user->profile_photo_url ?? '' }}"
                            alt="Pratinjau foto profil"
                            style="{{ $user->profile_photo_url ? '' : 'display:none;' }}"
                        >

                        <span id="photoPreviewInitial"
                            style="{{ $user->profile_photo_url ? 'display:none;' : '' }}">
                            {{ $initial }}
                        </span>
                    </div>
                </div>

                <label for="profilePhotoInput" class="photo-upload-button">
                    <i class="bi bi-camera-fill"></i>
                    Pilih Foto
                </label>

                <input type="file"
                    name="photo"
                    id="profilePhotoInput"
                    accept="image/jpeg,image/png,image/webp"
                    hidden
                    required>

                <p class="photo-upload-info">
                    JPG, PNG, atau WebP. Maksimal 2 MB.
                </p>

                @error('photo')
                    <div class="photo-upload-error">{{ $message }}</div>
                @enderror

                <div class="photo-modal-actions">
                    <button type="button" class="photo-cancel-button" id="cancelEditPhoto">
                        Batal
                    </button>

                    <button type="submit" class="photo-save-button">
                        <i class="bi bi-check-lg"></i>
                        Simpan Foto
                    </button>
                </div>

            </form>
        </div>
    </div>



    {{-- AREA UTAMA: SIDEBAR DAN TIMELINE --}}
    <div class="profile-content-grid">

        {{-- SIDEBAR KIRI --}}
        <aside class="profile-sidebar">

            {{-- STATUS ANGGOTA --}}
            <section class="profile-side-card">
                <div class="profile-side-heading">
                    <h3><i class="bi bi-award"></i> Status Anggota</h3>
                </div>

                <div class="profile-status-list">
                    
                    @foreach ($statuses as $index => $status)
                        @php
                            $isUnlocked = $unlockedIndex !== false && $index <= $unlockedIndex;
                            $isNext = ($xpProgress['next_status'] ?? null) === $status->track;

                            $progress = $isUnlocked
                                ? 100
                                : ($isNext ? ($xpProgress['progress_percent'] ?? 0) : 0);

                            $statusName = [
                                'penjelajah' => 'Penjelajah',
                                'cendekia' => 'Cendekia',
                                'ksatria' => 'Ksatria',
                                'panglima' => 'Panglima',
                            ][$status->track] ?? ucfirst($status->track);
                        @endphp

                        <div class="profile-status-item {{ $isUnlocked ? 'is-unlocked' : 'is-locked' }}">

                            <div class="profile-status-icon {{ $status->color }}">
                                <i class="bi {{ $status->icon }}"></i>
                            </div>

                            <div class="profile-status-info">
                                <div class="profile-status-title">
                                    <strong>{{ $statusName }}</strong>

                                    @if ($isUnlocked)
                                        <i class="bi bi-check-circle-fill"></i>
                                    @elseif ($isNext)
                                        <span class="status-next-label">Berikutnya</span>
                                    @else
                                        <i class="bi bi-lock-fill"></i>
                                    @endif
                                </div>

                                <span>
                                    {{ number_format($xpTracks[$status->track] ?? 0) }} XP
                                </span>

                                <div class="profile-status-progress">
                                    <div style="width: {{ $progress }}%"></div>
                                </div>
                            </div>

                        </div>
                    @endforeach

                </div>

                <p class="profile-side-note">
                    <i class="bi bi-info-circle"></i>
                    XP setiap jalur dihitung secara terpisah.
                </p>
            </section>


            {{-- KOLEKSI BUKU --}}
            <section class="profile-side-card">
                <div class="profile-side-heading">
                    <h3><i class="bi bi-bookshelf"></i> Koleksi Saya</h3>
                </div>

            <nav class="profile-side-menu">

                <a href="#buku-favorit">
                    <span>
                        <i class="bi bi-heart-fill menu-heart"></i>
                        Buku Favorit
                    </span>
                    <strong>{{ $favoriteBooks->count() }}</strong>
                </a>

                <a href="#buku-dibaca">
                    <span>
                        <i class="bi bi-book-half menu-blue"></i>
                        Sudah Dibaca
                    </span>
                    <strong>{{ $booksRead->count() }}</strong>
                </a>

                <a href="#karya-saya">
                    <span>
                        <i class="bi bi-pencil-square menu-purple"></i>
                        Karya Saya
                    </span>
                    <strong>{{ $myWorks->count() }}</strong>
                </a>

            </nav>
            </section>


            {{-- FORUM DISKUSI --}}
            <section class="profile-side-card">
                <div class="profile-side-heading">
                    <h3><i class="bi bi-chat-square-text"></i> Forum Diskusi</h3>
                </div>

                @php
                    $allMyForumDiscussions = $myForumDiscussions
                        ->concat($myCommentedDiscussions)
                        ->unique('id')
                        ->sortByDesc('created_at')
                        ->values();
                @endphp

                @if ($allMyForumDiscussions->isNotEmpty())
                    <div class="profile-side-activity-list">
                        @foreach ($allMyForumDiscussions as $discussion)
                            <a href="{{ route('panglima.forums.discussion', [
                                    'forum' => $discussion->forum->slug,
                                    'topic' => $discussion->id
                                ]) }}"
                            class="profile-side-activity profile-forum-link">

                                <div class="side-activity-icon forum-icon">
                                    <i class="bi bi-chat-dots-fill"></i>
                                </div>

                                <div class="profile-forum-info">
                                    <strong>{{ $discussion->title }}</strong>
                                    <span>
                                        Lihat diskusi
                                        <i class="bi bi-arrow-up-right"></i>
                                    </span>
                                </div>

                                <i class="bi bi-chevron-right profile-forum-arrow"></i>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="profile-side-empty">
                        <i class="bi bi-chat-square-dots"></i>
                        <p>Belum ada aktivitas diskusi.</p>
                    </div>
                @endif
            </section>


            {{-- PERMAINAN YANG PERNAH DIMAINKAN --}}
            <section class="profile-side-card">
                <div class="profile-side-heading">
                    <h3><i class="bi bi-controller"></i> Permainan Saya</h3>
                </div>

                @if ($myPlayedGames->isNotEmpty())
                    <div class="profile-side-activity-list">
                        @foreach ($myPlayedGames as $game)
                            <div class="profile-side-activity">
                                <div class="side-activity-icon game-icon">
                                    <i class="bi bi-joystick"></i>
                                </div>
                                <div>
                                    <strong>{{ $game->name }}</strong>
                                    <span>Skor terbaik: {{ $game->best_score ?? 0 }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="profile-side-empty">
                        <i class="bi bi-controller"></i>
                        <p>Permainan yang pernah kamu mainkan akan muncul di sini.</p>
                    </div>
                @endif
            </section>

        </aside>


        {{-- KOLOM KANAN: TIMELINE PRIBADI --}}
        <main class="profile-timeline">


            {{-- ========================================================= --}}
            {{-- BUAT POSTINGAN --}}
            {{-- ========================================================= --}}
            <section class="profile-create-post">

                <div class="profile-timeline-heading">
                    <div>
                        <h2>Buat Postingan</h2>
                        <span>Bagikan cerita dan pengalamanmu</span>
                    </div>
                </div>


                <form action="{{ route('panglima.community.store') }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf

                    {{-- INPUT ISI POSTINGAN --}}
                    <div class="create-post-input">

                        <x-user-avatar
                            :user="$user"
                            size="sm"
                            class="create-post-avatar"
                        />

                        <textarea
                            name="body"
                            rows="3"
                            maxlength="5000"
                            placeholder="Apa yang ingin kamu bagikan, {{ explode(' ', trim($user->name))[0] }}?"
                        >{{ old('body') }}</textarea>

                    </div>

                    @error('body')
                        <div class="text-danger small mt-2">
                            {{ $message }}
                        </div>
                    @enderror

                    {{-- INPUT FOTO --}}
                    <input
                        type="file"
                        name="photos[]"
                        id="profilePostPhotos"
                        accept="image/jpeg,image/png,image/webp"
                        multiple
                        hidden
                    >

                    {{-- BARIS FOTO DAN BAGIKAN --}}
                    <div class="create-post-actions">

                        <label for="profilePostPhotos">
                            <i class="bi bi-image"></i>
                            Foto
                        </label>

                        <button type="submit" class="profile-post-share-btn">
                            <i class="bi bi-send-fill"></i>
                            Bagikan
                        </button>

                    </div>

                    {{-- NAMA FOTO TERPILIH --}}
                    <div id="profilePostPhotoNames" class="small mt-2"></div>

                    {{-- ERROR VALIDASI FOTO --}}
                    @error('photos')
                        <div class="text-danger small mt-2">
                            {{ $message }}
                        </div>
                    @enderror

                    @foreach ($errors->get('photos.*') as $messages)
                        @foreach ($messages as $message)
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @endforeach
                    @endforeach

                </form>


            </section>


            {{-- ========================================================= --}}
            {{-- TIMELINE POSTINGAN PRIBADI --}}
            {{-- ========================================================= --}}
            <section class="profile-post-section">

                <div class="profile-timeline-heading">

                    <div>
                        <h2>Postingan Saya</h2>
                        <span>Semua cerita dan aktivitas yang kamu bagikan</span>
                    </div>

                    <i class="bi bi-newspaper"></i>

                </div>

                {{-- WADAH KHUSUS JAVASCRIPT PROFIL --}}
                <div id="profile-post-feed"
                    class="profile-post-feed"
                    data-csrf="{{ csrf_token() }}">

                    @forelse ($myPosts as $post)

                        <article class="profile-post-card feed-post"
                            data-post-id="{{ $post->id }}"
                            data-like-url="{{ route('panglima.interactions.like', ['type' => 'post', 'id' => $post->id]) }}"
                            data-comment-url="{{ route('panglima.interactions.comment', ['type' => 'post', 'id' => $post->id]) }}">

                            {{-- HEADER POSTINGAN --}}
                            <div class="profile-post-header">

                                <x-user-avatar
                                    :user="$user"
                                    size="sm"
                                    class="profile-post-avatar"
                                />

                                <div class="profile-post-author">
                                    <strong>{{ $user->name }}</strong>
                                    <span>{{ $post->created_at?->diffForHumans() }}</span>
                                </div>

                                <a
                                    href="{{ route('panglima.community.show', $post) }}"
                                    class="profile-post-more"
                                    aria-label="Lihat postingan"
                                >
                                    <i class="bi bi-three-dots"></i>
                                </a>

                            </div>


                            {{-- ISI POSTINGAN --}}
                            @if (filled($post->body))
                                <div class="profile-post-content">
                                    {!! nl2br(e($post->body)) !!}
                                </div>
                            @endif


                            {{-- FOTO POSTINGAN --}}
                            @if ($post->media->isNotEmpty())

                                <div class="profile-post-media">

                                    @foreach ($post->media as $media)

                                        <a
                                            href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($media->file_path) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                        >
                                            <img
                                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($media->file_path) }}"
                                                alt="{{ $media->original_name ?? 'Foto postingan' }}"
                                                loading="lazy"
                                            >
                                        </a>

                                    @endforeach

                                </div>

                            @endif


                            {{-- JUMLAH SUKA DAN KOMENTAR --}}
                            <div class="feed-post-stats">

                                {{-- TOMBOL SUKA --}}
                                <button
                                    type="button"
                                    class="post-like-count {{ $post->is_liked ? 'is-liked' : '' }}"
                                    data-action="like"
                                    aria-label="{{ $post->is_liked ? 'Batalkan suka' : 'Suka postingan' }}"
                                    aria-pressed="{{ $post->is_liked ? 'true' : 'false' }}"
                                >

                                    <i class="bi {{ $post->is_liked ? 'bi-heart-fill' : 'bi-heart' }}"></i>

                                    <span>{{ number_format($post->likes_count ?? 0) }}</span>
                                    suka

                                </button>


                                {{-- TOMBOL KOMENTAR --}}
                                <button
                                    type="button"
                                    class="post-comment-count"
                                    data-action="toggle-comments"
                                >

                                    <span class="comment-count-number">
                                        {{ number_format($post->comments_count ?? 0) }}
                                    </span>

                                    komentar

                                </button>

                            </div>


                            {{-- PANEL KOMENTAR --}}
                            <div class="post-comments-panel" hidden>

                                {{-- FORM KOMENTAR UTAMA --}}
                                <form
                                    class="inline-comment-form"
                                    data-comment-form
                                >

                                    <textarea
                                        name="body"
                                        rows="1"
                                        maxlength="5000"
                                        placeholder="Tulis komentar..."
                                        required
                                    ></textarea>

                                    <button
                                        type="submit"
                                        aria-label="Kirim komentar"
                                    >
                                        <i class="bi bi-send-fill"></i>
                                    </button>

                                </form>


                                {{-- DAFTAR KOMENTAR --}}
                                <div class="inline-comment-list">

                                    @foreach ($post->comments as $comment)

                                        <div
                                            class="comment-item"
                                            data-comment-id="{{ $comment->id }}"
                                        >

                                            <div class="comment-main">

                                                <div class="comment-avatar">
                                                    {{ strtoupper(substr($comment->user->name ?? 'A', 0, 1)) }}
                                                </div>

                                                <div class="comment-content">

                                                    <div class="comment-bubble">

                                                        <strong>
                                                            {{ $comment->user->name ?? 'Anggota PANGLIMA' }}
                                                        </strong>

                                                        <p>{{ $comment->body }}</p>

                                                    </div>

                                                    <div class="comment-meta">

                                                        <span>
                                                            {{ $comment->created_at->diffForHumans() }}
                                                        </span>

                                                        <button
                                                            type="button"
                                                            data-action="reply"
                                                            data-comment-id="{{ $comment->id }}"
                                                        >
                                                            Balas
                                                        </button>

                                                    </div>

                                                </div>

                                            </div>


                                            {{-- DAFTAR BALASAN --}}
                                            <div class="comment-replies">

                                                @foreach ($comment->replies as $reply)

                                                    <div
                                                        class="comment-item reply-item"
                                                        data-comment-id="{{ $reply->id }}"
                                                    >

                                                        <div class="comment-main">

                                                            <div class="comment-avatar">
                                                                {{ strtoupper(substr($reply->user->name ?? 'A', 0, 1)) }}
                                                            </div>

                                                            <div class="comment-content">

                                                                <div class="comment-bubble">

                                                                    <strong>
                                                                        {{ $reply->user->name ?? 'Anggota PANGLIMA' }}
                                                                    </strong>

                                                                    <p>{{ $reply->body }}</p>

                                                                </div>

                                                                <div class="comment-meta">
                                                                    <span>
                                                                        {{ $reply->created_at->diffForHumans() }}
                                                                    </span>
                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div>

                                                @endforeach

                                            </div>


                                            {{-- FORM BALASAN DARI JAVASCRIPT --}}
                                            <div class="reply-form-container"></div>

                                        </div>

                                    @endforeach

                                </div>

                            </div>

                        </article>

                    @empty

                        {{-- KONDISI BELUM ADA POSTINGAN --}}
                        <div class="profile-timeline-empty">

                            <div class="timeline-empty-icon">
                                <i class="bi bi-chat-square-heart"></i>
                            </div>

                            <h3>Belum ada postingan</h3>

                            <p>
                                Ceritakan pengalaman membaca, bagikan karya,
                                atau unggah momen literasimu kepada komunitas PANGLIMA.
                            </p>

                        </div>

                    @endforelse

                </div>

            </section>


            {{-- RAK BUKU DI KOLOM KANAN --}}
            <section class="profile-timeline-collections">

                {{-- SUDAH DIBACA --}}
                <div class="profile-collection" id="buku-dibaca">
                    <div class="collection-heading">
                        <h3><i class="bi bi-book-half"></i> Buku Sudah Dibaca</h3>
                        <span>{{ $booksRead->count() }} buku</span>
                    </div>

                    @if ($booksRead->isNotEmpty())
                        <div class="profile-book-grid">
                            @foreach ($booksRead as $book)
                                <article class="profile-book-card">
                                    <div class="profile-book-cover">
                                        @if ($book->cover_path)
                                            <img
                                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($book->cover_path) }}"
                                                alt="{{ $book->title }}"
                                                loading="lazy"
                                            >
                                        @else
                                            <i class="bi bi-book"></i>
                                        @endif
                                    </div>
                                    <strong>{{ $book->title }}</strong>
                                </article>
                            @endforeach
                        </div>
                    @else
                        <div class="profile-empty-state">
                            <i class="bi bi-journal-bookmark"></i>
                            <strong>Belum ada buku yang selesai dibaca</strong>
                            <p>Buku yang selesai kamu baca akan muncul di sini.</p>
                        </div>
                    @endif
                </div>


                {{-- BUKU FAVORIT --}}
                <div class="profile-collection" id="buku-favorit">
                    <div class="collection-heading">
                        <h3><i class="bi bi-heart-fill"></i> Buku Favorit</h3>
                        <span>{{ $favoriteBooks->count() }} buku</span>
                    </div>

                    @if ($favoriteBooks->isNotEmpty())
                        <div class="profile-book-grid">
                            @foreach ($favoriteBooks as $book)
                                <a href="{{ route('panglima.digital-library.show', $book->slug) }}"
                                class="profile-book-card profile-book-link">
                                    <div class="profile-book-cover">
                                        @php
                                            $coverUrl = $book->cover_path
                                                ? \Illuminate\Support\Facades\Storage::url($book->cover_path)
                                                : null;
                                        @endphp

                                        @if ($coverUrl)
                                            <img
                                                src="{{ $coverUrl }}"
                                                alt="{{ $book->title }}"
                                                loading="lazy"
                                            >
                                        @else
                                            <i class="bi bi-book"></i>
                                        @endif
                                    </div>
                                    <strong>{{ $book->title }}</strong>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="profile-empty-state">
                            <i class="bi bi-heart"></i>
                            <strong>Belum ada buku favorit</strong>
                            <p>Buku yang kamu sukai akan tersimpan di sini.</p>
                        </div>
                    @endif
                </div>



                {{-- KARYA SAYA --}}
                <div class="profile-collection my-works-collection" id="karya-saya">

                    @php
                        $karyaTulis = $myWorks->filter(function ($work) {
                            return $work->workType?->submission_type === 'pdf';
                        });

                        $karyaAudioVisual = $myWorks->filter(function ($work) {
                            return $work->workType?->submission_type === 'youtube';
                        });

                        $totalKarya = $karyaTulis->count() + $karyaAudioVisual->count();
                    @endphp

                    <div class="my-works-header">
                        <div class="my-works-heading">
                            <div class="my-works-heading-icon">
                                <i class="bi bi-palette-fill"></i>
                            </div>
                            <div>
                                <h3>Karya Saya</h3>
                                <p>Kumpulan karya literasi yang telah disetujui</p>
                            </div>
                        </div>

                        <div class="my-works-total">
                            <strong>{{ $totalKarya }}</strong>
                            <span>Total Karya</span>
                        </div>
                    </div>

                    @if ($totalKarya > 0)

                        {{-- KARYA TULIS --}}
                        @if ($karyaTulis->isNotEmpty())
                            <section class="my-works-section">

                                <div class="my-works-section-heading">
                                    <div class="my-works-section-title">
                                        <div class="my-works-category-icon writing">
                                            <i class="bi bi-file-earmark-text-fill"></i>
                                        </div>
                                        <div>
                                            <h4>Karya Tulis</h4>
                                            <p>Artikel, esai, puisi, dan karya tulis lainnya</p>
                                        </div>
                                    </div>

                                    <span class="my-works-count">
                                        {{ $karyaTulis->count() }} karya
                                    </span>
                                </div>

                                <div class="my-works-grid">
                                    @foreach ($karyaTulis as $work)
                                        <a href="{{ url('/panglima/karya-literasi/' . $work->id) }}"
                                        class="my-work-card writing-card my-work-link">
                                            <div class="my-work-card-icon">
                                                <i class="bi bi-file-earmark-pdf-fill"></i>
                                            </div>

                                            <div class="my-work-card-content">
                                                <span class="my-work-type-label">KARYA TULIS</span>
                                                <h5>{{ $work->title }}</h5>
                                                <div class="my-work-approved">
                                                    <i class="bi bi-patch-check-fill"></i>
                                                    Telah disetujui
                                                </div>
                                            </div>

                                            <div class="my-work-card-decoration">
                                                <i class="bi bi-file-earmark-text"></i>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>

                            </section>
                        @endif

                        {{-- KARYA AUDIO VISUAL --}}
                        @if ($karyaAudioVisual->isNotEmpty())
                            <section class="my-works-section">

                                <div class="my-works-section-heading">
                                    <div class="my-works-section-title">
                                        <div class="my-works-category-icon audiovisual">
                                            <i class="bi bi-camera-video-fill"></i>
                                        </div>
                                        <div>
                                            <h4>Karya Audio Visual</h4>
                                            <p>Video dan konten literasi audio visual</p>
                                        </div>
                                    </div>

                                    <span class="my-works-count">
                                        {{ $karyaAudioVisual->count() }} karya
                                    </span>
                                </div>

                                <div class="my-works-grid">
                                    @foreach ($karyaAudioVisual as $work)
                                        <a href="{{ url('/panglima/karya-literasi/' . $work->id) }}"
                                        class="my-work-card writing-card my-work-link">
                                            <div class="my-work-card-icon">
                                                <i class="bi bi-play-fill"></i>
                                            </div>

                                            <div class="my-work-card-content">
                                                <span class="my-work-type-label">VIDEO LITERASI</span>
                                                <h5>{{ $work->title }}</h5>
                                                <div class="my-work-approved">
                                                    <i class="bi bi-patch-check-fill"></i>
                                                    Telah disetujui
                                                </div>
                                            </div>

                                            <div class="my-work-card-decoration">
                                                <i class="bi bi-camera-video"></i>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>

                            </section>
                        @endif

                    @else
                        <div class="my-works-empty">
                            <div class="my-works-empty-icon">
                                <i class="bi bi-palette"></i>
                            </div>
                            <h4>Belum Ada Karya</h4>
                            <p>
                                Karya literasi yang telah disetujui admin
                                akan ditampilkan di sini.
                            </p>
                        </div>
                    @endif

                </div>


            </section>

        </main>
    </div>


</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/panglima-profile-menu.js') }}"></script>
    <script src="{{ asset('js/panglima-profile-photo.js') }}"></script>
    <script src="{{ asset('js/panglima-profile-posts.js') }}"></script>
@endpush


