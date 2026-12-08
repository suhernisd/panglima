@props([
    'model',
    'liked' => false,
    'count' => 0,
])

@php
    $type = match (class_basename($model)) {
        'Book' => 'book',
        'LiteraryWork' => 'literary-work',
        'ForumTopic' => 'forum-topic',
        default => abort(422, 'Jenis konten tidak didukung.'),
    };

    $url = route('panglima.interactions.like', [
        'type' => $type,
        'id' => $model->getKey(),
    ]);
@endphp

<button
    type="button"
    class="pi-action-btn {{ $liked ? 'is-active' : '' }}"
    data-interaction="like"
    data-url="{{ $url }}"
    aria-pressed="{{ $liked ? 'true' : 'false' }}"
>
    <i class="bi {{ $liked ? 'bi-heart-fill' : 'bi-heart' }}"></i>
    <span>Suka</span>
    <span class="pi-count">{{ $count }}</span>
</button>
