
@php
    $isMine = auth()->check() && auth()->id() === $reply->user_id;
@endphp

<div class="wa-message-row {{ $isMine ? 'wa-message-mine' : 'wa-message-other' }}"
     id="reply-{{ $reply->id }}">

    @unless ($isMine)
        <div class="wa-avatar">
            {{ strtoupper(substr($reply->user->name ?? 'A', 0, 1)) }}
        </div>
    @endunless

    <div class="wa-message-wrap">

        @unless ($isMine)
            <div class="wa-sender-name">
                {{ $reply->user->name ?? 'Anggota PANGLIMA' }}
            </div>
        @endunless



        <div class="wa-bubble">

            @if ($reply->parent)
                <a href="#reply-{{ $reply->parent->id }}"
                class="wa-quoted-message">
                    <span class="wa-quote-author">
                        {{ $reply->parent->user->name ?? 'Anggota PANGLIMA' }}
                    </span>
                    <span class="wa-quote-text">
                        {{ \Illuminate\Support\Str::limit($reply->parent->body, 110) }}
                    </span>
                </a>
            @endif

            <div class="wa-message-body">
                {!! nl2br(e($reply->body)) !!}
            </div>

            <div class="wa-message-footer">
                <div class="wa-message-meta">
                    {{ $reply->created_at->format('H:i · d M Y') }}
                </div>

                    @if ($topic->status === 'open')
                        @auth
                            <button type="button"
                                    class="wa-action-button"
                                    onclick="toggleReplyForm({{ $reply->id }})"
                                    title="Balas pesan"
                                    aria-label="Balas pesan">
                                <i class="bi bi-reply-fill"></i>
                            </button>
                        @endauth
                    @endif
            </div>

        </div>


        {{-- Form balasan --}}
        @if ($topic->status === 'open')
            @auth
                <form id="reply-form-{{ $reply->id }}"
                      class="wa-inline-reply-form"
                      action="{{ route('panglima.forums.replies.store', [
                          'forum' => $forum->slug,
                          'topic' => $topic->id,
                      ]) }}"
                      method="POST"
                      hidden>

                    @csrf

                    <input type="hidden"
                           name="parent_id"
                           value="{{ $reply->id }}">

                    <textarea name="body"
                              rows="2"
                              class="form-control"
                              placeholder="Tulis balasan..."
                              required></textarea>

                    <div class="d-flex justify-content-end mt-2">
                        <button type="submit" class="wa-send-button">
                            <i class="bi bi-send"></i>
                            Kirim
                        </button>
                    </div>
                </form>
            @endauth
        @endif

    </div>
</div>
