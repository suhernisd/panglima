@props([
    'user' => null,
    'size' => 'md',
    'class' => '',
])

@php
    $avatarUser = $user ?? auth()->user();
    $initial = strtoupper(substr($avatarUser?->name ?? 'P', 0, 1));
@endphp

<span {{ $attributes->merge(['class' => "avatar avatar-{$size} {$class}"]) }}>
    @if ($avatarUser?->profile_photo_url)
        <img
            src="{{ $avatarUser->profile_photo_url }}"
            alt="Foto {{ $avatarUser->name }}"
        >
    @else
        {{ $initial }}
    @endif
</span>