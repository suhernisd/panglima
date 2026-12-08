
@props([
    'model',
    'comments' => collect(),
    'count' => 0,
])

@php
    $type = match (class_basename($model)) {
        'Book' => 'book',
        'LiteraryWork' => 'literary-work',
        default => abort(422, 'Jenis konten tidak didukung.'),
    };

    $commentUrl = route('panglima.interactions.comment', [
        'type' => $type,
        'id' => $model->getKey(),
    ]);
@endphp

<div
    class="pi-comment-section"
    data-comment-section
    data-comment-url="{{ $commentUrl }}"
    data-content-type="{{ $type }}"
>
    @php
        $totalComments = $comments->sum(
            fn ($comment) => 1 + $comment->replies->count()
        );
    @endphp

    <div class="pi-comment-heading d-flex align-items-center gap-2">
        <i class="bi bi-chat-dots pi-comment-icon"></i>
        <span class="pi-comment-total" data-total-comments>
            {{ $totalComments }}
        </span>
    </div>

    <form class="pi-comment-form" data-comment-form>
        @csrf
        <textarea
            name="body"
            rows="3"
            maxlength="5000"
            placeholder="Tulis komentar..."
            required
        ></textarea>

        <div class="pi-comment-form-footer">
            <small>Maksimal 5.000 karakter</small>
            <button type="submit" class="pi-submit-btn">
                <i class="bi bi-send"></i> Kirim
            </button>
        </div>
        <div class="pi-error" data-form-error></div>
    </form>

    <div class="pi-comment-list" data-comment-list>
        @forelse ($comments as $comment)
            <div class="pi-comment" data-comment-id="{{ $comment->id }}">
                <div class="pi-comment-avatar">
                    {{ strtoupper(substr($comment->user->name ?? 'U', 0, 1)) }}
                </div>

                <div class="pi-comment-content">
                    <div class="pi-comment-meta">
                        <strong>{{ $comment->user->name ?? 'Pengguna' }}</strong>
                        <small>{{ $comment->created_at?->diffForHumans() }}</small>
                    </div>

                    <p class="pi-comment-body">{{ $comment->body }}</p>

                    <div class="pi-comment-tools">
                        <button
                            type="button"
                            class="pi-text-btn"
                            data-reply-toggle
                        >
                            Balas
                        </button>

                        @if ($comment->user_id === auth()->id())
                            <button
                                type="button"
                                class="pi-text-btn pi-delete-btn"
                                data-comment-delete
                                data-url="{{ route('panglima.interactions.comment.delete', [
                                    'type' => $type,
                                    'id' => $model->getKey(),
                                    'commentId' => $comment->id,
                                ]) }}"
                            >
                                Hapus
                            </button>
                        @endif
                    </div>

                    <form
                        class="pi-comment-form pi-reply-form"
                        data-comment-form
                        data-parent-id="{{ $comment->id }}"
                        hidden
                    >
                        @csrf
                        <textarea
                            name="body"
                            rows="2"
                            maxlength="5000"
                            placeholder="Tulis balasan..."
                            required
                        ></textarea>
                        <div class="pi-comment-form-footer">
                            <button type="submit" class="pi-submit-btn">
                                Kirim balasan
                            </button>
                        </div>
                        <div class="pi-error" data-form-error></div>
                    </form>

                    <div class="pi-replies">
                        @foreach ($comment->replies ?? [] as $reply)
                            <div
                                class="pi-comment pi-reply"
                                data-comment-id="{{ $reply->id }}"
                            >
                                <div class="pi-comment-avatar">
                                    {{ strtoupper(substr($reply->user->name ?? 'U', 0, 1)) }}
                                </div>

                                <div class="pi-comment-content">
                                    <div class="pi-comment-meta">
                                        <strong>{{ $reply->user->name ?? 'Pengguna' }}</strong>
                                        <small>{{ $reply->created_at?->diffForHumans() }}</small>
                                    </div>

                                    <p class="pi-comment-body">{{ $reply->body }}</p>

                                    @if ($reply->user_id === auth()->id())
                                        <button
                                            type="button"
                                            class="pi-text-btn pi-delete-btn"
                                            data-comment-delete
                                            data-url="{{ route('panglima.interactions.comment.delete', [
                                                'type' => $type,
                                                'id' => $model->getKey(),
                                                'commentId' => $reply->id,
                                            ]) }}"
                                        >
                                            Hapus
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @empty
            <div class="pi-empty-comments" data-empty-comments>
                Belum ada komentar. Jadilah yang pertama berkomentar.
            </div>
        @endforelse
    </div>
</div>
