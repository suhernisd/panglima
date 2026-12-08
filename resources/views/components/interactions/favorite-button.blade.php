
@props([
    'model',
    'favorited' => false,
    'count' => 0,
])

@php
    $type = match (class_basename($model)) {
        'Book' => 'book',
        'LiteraryWork' => 'literary-work',
        'ForumTopic' => 'forum-topic',
        default => abort(422, 'Jenis konten tidak didukung.'),
    };

    $url = route('panglima.interactions.favorite', [
        'type' => $type,
        'id' => $model->getKey(),
    ]);
@endphp

<button
    type="button"
    class="pi-action-btn {{ $favorited ? 'is-active' : '' }}"
    data-interaction="favorite"
    data-url="{{ $url }}"
    aria-pressed="{{ $favorited ? 'true' : 'false' }}"
>
    <i class="bi {{ $favorited ? 'bi-bookmark-fill' : 'bi-bookmark' }}"></i>
    <span>{{ $favorited ? 'Tersimpan' : 'Simpan' }}</span>
    <span class="pi-count">{{ $count }}</span>
</button>
