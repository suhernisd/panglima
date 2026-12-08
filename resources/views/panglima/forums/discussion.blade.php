
@extends('layouts.app')

@section('title', $topic->title . ' - Forum PANGLIMA')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/panglima-forums.css') }}">
@endpush

@section('content')
<div class="forum-page">
<div class="container py-4">

    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item">
                <a href="{{ route('panglima.forums.index') }}">Forum</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('panglima.forums.show', $forum->slug) }}">
                    {{ $forum->name }}
                </a>
            </li>
            <li class="breadcrumb-item active">Diskusi</li>
        </ol>
    </nav>

    {{-- Topik utama --}}
    <div class="forum-discussion-card mb-4">

        <div class="forum-topic-labels mb-3">
            @if ($topic->is_pinned)
                <span class="forum-label pinned">
                    <i class="bi bi-pin-angle-fill"></i> Disematkan
                </span>
            @endif

            @if ($topic->status === 'closed')
                <span class="forum-label closed">
                    <i class="bi bi-lock-fill"></i> Diskusi ditutup
                </span>
            @endif
        </div>

        <h2 class="forum-discussion-title">{{ $topic->title }}</h2>

        <div class="forum-discussion-author mb-4">
            <i class="bi bi-person-circle"></i>
            <strong>{{ $topic->user->name ?? 'Anggota PANGLIMA' }}</strong>
            <span>· {{ $topic->created_at->diffForHumans() }}</span>
        </div>

        <div class="forum-discussion-body">
            {!! nl2br(e($topic->body)) !!}
        </div>

                <x-interactions.like-button
                    :model="$topic"
                    :liked="$topic->likes()->where('user_id', auth()->id())->exists()"
                    :count="$topic->likes()->count()"
                />

                <x-interactions.favorite-button
                    :model="$topic"
                    :favorited="$topic->favorites()->where('user_id', auth()->id())->exists()"
                    :count="$topic->favorites()->count()"
                />

                <x-interactions.share-button
                    :url="url()->current()"
                    :title="$topic->title"
                />
    </div>

    {{-- Form balasan utama --}}
    @if ($topic->status === 'open')
        @auth
            <div class="forum-reply-form-card mb-4">
                <h5 class="mb-3">Ikut Berdiskusi</h5>

                <form action="{{ route('panglima.forums.replies.store', [
                    'forum' => $forum->slug,
                    'topic' => $topic->id,
                ]) }}" method="POST">
                    @csrf

                    <textarea
                        name="body"
                        rows="3"
                        class="form-control @error('body') is-invalid @enderror"
                        placeholder="Tuliskan pendapat atau tanggapanmu..."
                        required
                    >{{ old('body') }}</textarea>

                    @error('body')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <button type="submit"
                            class="btn btn-primary forum-submit-button mt-3">
                        <i class="bi bi-send me-1"></i>
                        Kirim Balasan
                    </button>
                </form>
            </div>
        @else
            <div class="forum-login-notice mb-4">
                Silakan <a href="{{ route('login') }}">login</a>
                untuk ikut berdiskusi.
            </div>
        @endauth
    @else
        <div class="forum-login-notice mb-4">
            <i class="bi bi-lock me-1"></i>
            Diskusi ini telah ditutup. Kamu masih dapat membaca percakapan.
        </div>
    @endif

    {{-- Seluruh percakapan --}}
    <div class="forum-replies-section">

        <h5 class="forum-section-title mb-3">
            Percakapan ({{ $replies->count() }})
        </h5>

        @forelse ($replies as $reply)

            @include('panglima.forums.partials.reply', [
                'reply' => $reply,
                'forum' => $forum,
                'topic' => $topic,
            ])

        @empty

            <div class="forum-empty">
                <i class="bi bi-chat-square-dots"></i>
                <h5>Belum Ada Balasan</h5>
                <p>Jadilah yang pertama memberikan tanggapan.</p>
            </div>

        @endforelse

    </div>

    <a href="{{ route('panglima.forums.show', $forum->slug) }}"
       class="btn btn-outline-secondary mt-4">
        <i class="bi bi-arrow-left me-1"></i>
        Kembali ke Forum
    </a>

</div>
</div>
@endsection

@push('scripts')
<script>
    function toggleReplyForm(replyId) {
        const form = document.getElementById('reply-form-' + replyId);

        if (!form) return;

        const isHidden = form.hidden;

        // Tutup form balasan lainnya.
        document.querySelectorAll('.forum-inline-reply-form').forEach(item => {
            item.hidden = true;
        });

        // Buka form yang dipilih.
        form.hidden = !isHidden;

        if (!form.hidden) {
            form.querySelector('textarea')?.focus();
        }
    }
</script>
@endpush
