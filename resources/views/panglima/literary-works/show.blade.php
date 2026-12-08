
@extends('layouts.app')

@section('title', $work->title)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/panglima-literary-works.css') }}">
@endpush

@section('content')

@php
    $likeCount = $work->likes()->count();
    $commentCount = $comments->count();
@endphp

<div class="literary-page">

    {{-- HEADER --}}
    <div class="literary-header">
        <div>
            <span class="literary-eyebrow">RUANG KREATIVITAS</span>
            <h1>Detail Karya Literasi</h1>
            <p>Jelajahi dan apresiasi karya anggota PANGLIMA.</p>
        </div>

        <a href="{{ route('panglima.literary-works.index') }}"
           class="btn-literary-primary">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>
    </div>

    <div class="literary-form-card">

        {{-- JUDUL KARYA --}}
        <div class="literary-form-heading">
            <i class="bi bi-journal-richtext"></i>
            <div>
                <h3>{{ $work->title }}</h3>
                <p>{{ $work->workType->name ?? 'Jenis karya' }}</p>
            </div>
        </div>

        {{-- PREVIEW KARYA --}}
        <div class="literary-upload-divider">
            <span>PRATINJAU KARYA</span>
        </div>

        @if ($work->workType->submission_type === 'pdf' && $work->file_path)

            <div class="literary-viewer">
                <iframe
                    src="{{ route('panglima.literary-works.read', $work->id) }}"
                    title="Dokumen {{ $work->title }}"
                    width="100%"
                    height="750"
                    style="border:0; border-radius:10px;">
                </iframe>
            </div>

        @elseif ($work->workType->submission_type === 'image' && $work->file_path)

            <div class="literary-image-viewer">
                <img
                    src="{{ route('panglima.literary-works.read', $work->id) }}"
                    alt="{{ $work->title }}"
                    style="display:block; max-width:100%; max-height:800px; margin:auto; object-fit:contain;">
            </div>

        @elseif ($work->workType->submission_type === 'youtube' && $work->youtube_url)

            @php
                $youtubeHost = parse_url($work->youtube_url, PHP_URL_HOST);
                $youtubePath = parse_url($work->youtube_url, PHP_URL_PATH);
                $youtubeId = null;

                if (in_array($youtubeHost, [
                    'youtube.com',
                    'www.youtube.com',
                    'm.youtube.com'
                ])) {
                    parse_str(
                        parse_url($work->youtube_url, PHP_URL_QUERY) ?? '',
                        $youtubeQuery
                    );

                    $youtubeId = $youtubeQuery['v'] ?? null;

                    if (!$youtubeId && str_starts_with($youtubePath ?? '', '/embed/')) {
                        $youtubeId = basename($youtubePath);
                    }
                } elseif (in_array($youtubeHost, ['youtu.be', 'www.youtu.be'])) {
                    $youtubeId = trim($youtubePath ?? '', '/');
                }
            @endphp

            @if ($youtubeId)
                <div class="literary-video-viewer">
                    <div style="position:relative; padding-bottom:56.25%; height:0; overflow:hidden; border-radius:12px;">
                        <iframe
                            src="https://www.youtube-nocookie.com/embed/{{ $youtubeId }}"
                            title="Video {{ $work->title }}"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen
                            style="position:absolute; inset:0; width:100%; height:100%; border:0;">
                        </iframe>
                    </div>
                </div>
            @else
                <p>Tautan YouTube tidak dapat ditampilkan.</p>
                <a href="{{ $work->youtube_url }}" target="_blank" rel="noopener noreferrer">
                    Buka Video YouTube
                </a>
            @endif

        @elseif ($work->workType->submission_type === 'external' && $work->external_url)

            <div class="literary-form-notice">
                <i class="bi bi-link-45deg"></i>
                <div>
                    <strong>Karya tersedia di publikasi eksternal</strong>
                    <p>Klik tombol berikut untuk membuka karya.</p>

                    <a href="{{ $work->external_url }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn-literary-primary">
                        <i class="bi bi-box-arrow-up-right"></i>
                        Buka Karya
                    </a>
                </div>
            </div>

        @else

            <div class="literary-alert literary-alert-error">
                Pratinjau karya belum tersedia atau berkas belum ditemukan.
            </div>

        @endif

        {{-- DESKRIPSI --}}
        <div class="literary-upload-divider">
            <span>DESKRIPSI KARYA</span>
        </div>

        <div class="literary-form-group">
            <p style="white-space:pre-line;">
                {{ $work->description ?: 'Tidak ada deskripsi.' }}
            </p>
        </div>

        {{-- INFORMASI KARYA --}}
        <div class="literary-upload-divider">
            <span>INFORMASI KARYA</span>
        </div>

        <div class="literary-form-group">
            <p>
                <i class="bi bi-person"></i>
                Penulis:
                <strong>{{ $work->user->name ?? 'Anggota PANGLIMA' }}</strong>
            </p>

            <p>
                <i class="bi bi-calendar3"></i>
                Diajukan:
                {{ $work->created_at->translatedFormat('d F Y') }}
            </p>

            @if ($isOwner)
                <p>
                    <i class="bi bi-info-circle"></i>
                    Status:
                    <strong>{{ ucfirst(str_replace('_', ' ', $work->status)) }}</strong>
                </p>
            @endif
        </div>

        {{-- CATATAN ADMIN --}}
        @if ($isOwner && $work->review_notes)
            <div class="literary-upload-divider">
                <span>CATATAN ADMIN</span>
            </div>

            <div class="literary-form-notice">
                <i class="bi bi-chat-left-text"></i>
                <div>
                    <strong>Catatan pemeriksaan</strong>
                    <p>{{ $work->review_notes }}</p>
                </div>
            </div>
        @endif

        {{-- INTERAKSI KARYA --}}
        @if ($work->status === 'approved')

            {{-- STATISTIK APRESIASI --}}
            <div class="literary-upload-divider">
                <span>APRESIASI KARYA</span>
            </div>

            <div class="literary-stats">
                <div class="literary-stat-item">
                    <i class="bi bi-heart-fill"></i>
                    <div>
                        <strong id="literary-like-count">{{ $likeCount }}</strong>
                        <span>Suka</span>
                    </div>
                </div>

                <div class="literary-stat-item">
                    <i class="bi bi-chat-dots-fill"></i>
                    <div>
                        <strong id="literary-comment-count">{{ $commentCount }}</strong>
                        <span>Komentar</span>
                    </div>
                </div>
            </div>

            {{-- TOMBOL SOSIAL --}}
            <div class="literary-social-actions">

                @auth
                    <form
                        action="{{ route('panglima.interactions.like', [
                            'type' => 'literary-work',
                            'id' => $work->id
                        ]) }}"
                        method="POST"
                        class="literary-ajax-toggle"
                        data-type="like">
                        @csrf

                        <button type="submit"
                                class="literary-social-btn {{ $isLiked ? 'active' : '' }}">
                            <i class="bi {{ $isLiked ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                            <span>{{ $isLiked ? 'Disukai' : 'Suka' }}</span>
                        </button>
                    </form>

                    <form
                        action="{{ route('panglima.interactions.favorite', [
                            'type' => 'literary-work',
                            'id' => $work->id
                        ]) }}"
                        method="POST"
                        class="literary-ajax-toggle"
                        data-type="favorite">
                        @csrf

                        <button type="submit"
                                class="literary-social-btn {{ $isFavorited ? 'active' : '' }}">
                            <i class="bi {{ $isFavorited ? 'bi-bookmark-fill' : 'bi-bookmark' }}"></i>
                            <span>{{ $isFavorited ? 'Tersimpan' : 'Simpan' }}</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="literary-social-btn">
                        <i class="bi bi-heart"></i>
                        <span>Suka</span>
                    </a>

                    <a href="{{ route('login') }}" class="literary-social-btn">
                        <i class="bi bi-bookmark"></i>
                        <span>Simpan</span>
                    </a>
                @endauth

                <button type="button"
                        class="literary-social-btn"
                        data-action="share">
                    <i class="bi bi-share"></i>
                    <span>Bagikan</span>
                </button>

            </div>

            {{-- DISKUSI --}}
            <div class="literary-upload-divider">
                <span>DISKUSI KARYA</span>
            </div>

            {{-- FORM KOMENTAR --}}
            @auth
                <form
                    action="{{ route('panglima.interactions.comment', [
                        'type' => 'literary-work',
                        'id' => $work->id
                    ]) }}"
                    method="POST"
                    class="literary-comment-form literary-main-comment-form">
                    @csrf

                    <label for="comment-body">Tulis komentar</label>

                    <textarea
                        name="body"
                        id="comment-body"
                        rows="3"
                        maxlength="5000"
                        required
                        placeholder="Berikan apresiasi atau pendapatmu tentang karya ini..."
                        class="form-control">{{ old('body') }}</textarea>

                    <div class="literary-comment-error text-danger"
                         style="display:none; margin-top:5px;"></div>

                    <button type="submit" class="btn-literary-primary" style="margin-top:12px;">
                        <i class="bi bi-send-fill"></i>
                       
                    </button>
                </form>
            @else
                <div class="literary-form-notice">
                    <i class="bi bi-chat-dots"></i>
                    <div>
                        <strong>Ingin ikut berdiskusi?</strong>
                        <p>Silakan login untuk memberikan komentar pada karya ini.</p>

                        <a href="{{ route('login') }}" class="btn-literary-primary">
                            Login
                        </a>
                    </div>
                </div>
            @endauth

            {{-- DAFTAR KOMENTAR --}}
            <div class="literary-form-group">

                <h4 class="literary-comment-title">
                    Komentar
                    (<span id="literary-comment-count-heading">{{ $commentCount }}</span>)
                </h4>

                <p id="literary-empty-comments"
                   class="text-muted"
                   style="{{ $commentCount ? 'display:none;' : '' }}">
                    Belum ada komentar. Jadilah orang pertama yang memberikan apresiasi!
                </p>

                <div id="literary-comments-list">

                    @foreach ($comments as $comment)
                        <div class="literary-comment-item"
                             id="literary-comment-{{ $comment->id }}"
                             style="border:1px solid #e5e7eb; border-radius:10px; padding:15px; margin-bottom:15px;">

                            <div style="display:flex; justify-content:space-between; gap:10px; flex-wrap:wrap;">
                                <strong>
                                    <i class="bi bi-person-circle"></i>
                                    {{ $comment->user->name ?? 'Anggota PANGLIMA' }}
                                </strong>

                                <small class="text-muted">
                                    {{ $comment->created_at->diffForHumans() }}
                                </small>
                            </div>

                            <p style="white-space:pre-line; margin-top:10px; margin-bottom:10px;">
                                {{ $comment->body }}
                            </p>

                            @auth
                                <details>
                                    <summary style="cursor:pointer; color:#102b4e;">
                                        <i class="bi bi-reply"></i>
                                        Balas komentar
                                    </summary>

                                    <form
                                        action="{{ route('panglima.interactions.comment', [
                                            'type' => 'literary-work',
                                            'id' => $work->id
                                        ]) }}"
                                        method="POST"
                                        class="literary-comment-form literary-reply-form"
                                        style="margin-top:12px;">
                                        @csrf

                                        <input type="hidden"
                                               name="parent_id"
                                               value="{{ $comment->id }}">

                                        <textarea
                                            name="body"
                                            rows="2"
                                            maxlength="5000"
                                            required
                                            class="form-control"
                                            placeholder="Tulis balasan..."></textarea>

                                        <div class="literary-comment-error text-danger"
                                             style="display:none; margin-top:5px;"></div>

                                        <button type="submit"
                                                class="btn-literary-primary"
                                                style="margin-top:10px;">
                                            <i class="bi bi-reply"></i>
                                            Kirim Balasan
                                        </button>
                                    </form>
                                </details>
                            @endauth

                            {{-- BALASAN --}}
                            <div class="literary-replies"
                                 data-parent-id="{{ $comment->id }}">

                                @foreach ($comment->replies as $reply)
                                    <div style="margin:15px 0 0 25px; padding:12px; border-left:3px solid #f4c66a; background:#f8f9fa; border-radius:5px;">

                                        <div style="display:flex; justify-content:space-between; gap:10px; flex-wrap:wrap;">
                                            <strong>
                                                <i class="bi bi-person-circle"></i>
                                                {{ $reply->user->name ?? 'Anggota PANGLIMA' }}
                                            </strong>

                                            <small class="text-muted">
                                                {{ $reply->created_at->diffForHumans() }}
                                            </small>
                                        </div>

                                        <p style="white-space:pre-line; margin-top:8px; margin-bottom:0;">
                                            {{ $reply->body }}
                                        </p>
                                    </div>
                                @endforeach

                            </div>
                        </div>
                    @endforeach

                </div>
            </div>

        @endif

    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/panglima-literary-detail.js') }}"></script>
@endpush
