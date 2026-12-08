
@props([
    'url' => url()->current(),
    'title' => config('app.name'),
])

<button
    type="button"
    class="pi-action-btn"
    data-interaction="share"
    data-share-url="{{ $url }}"
    data-share-title="{{ $title }}"
>
    <i class="bi bi-share"></i>
    <span>Bagikan</span>
</button>
