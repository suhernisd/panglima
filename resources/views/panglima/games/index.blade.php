@extends('layouts.app')

@section('title', 'PANGLIMA Game Arena')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/panglima-game-list.css') }}">
@endpush

@section('content')

<main class="panglima-game-center">

    {{-- HEADER GAME ARENA --}}
    <section class="game-library-heading">

        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <i class="bi bi-controller"></i>
                <span>PANGLIMA ARCADE</span>
            </div>

            <h1>GAME ARENA</h1>

            <p>
                Pilih permainanmu, asah kemampuan, dan kumpulkan XP!
            </p>
        </div>

        <div class="game-count">
            <strong>{{ $games->total() }}</strong>
            <span>GAME TERSEDIA</span>
        </div>

    </section>


    {{-- KATALOG GAME --}}
    <section class="game-library-section">

        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h2 class="mb-1">
                    <i class="bi bi-joystick"></i>
                    EXPLORE GAMES
                </h2>

                <small>
                    Temukan tantangan literasi berikutnya.
                </small>
            </div>
        </div>


        <div class="game-arcade-grid">

            @forelse ($games as $game)

                @php
                    $trackNames = [
                        'penjelajah' => 'Penjelajah',
                        'cendekia' => 'Cendekia',
                        'ksatria' => 'Ksatria',
                        'panglima' => 'Panglima',
                    ];

                    $trackName = $trackNames[$game->xp_track] ?? 'Umum';

                    $coverPath = $game->cover;
                @endphp

                <article class="arcade-game-card">

                    {{-- COVER GAME --}}
                    <div class="arcade-game-cover">

                        @if ($coverPath)
                            <img
                                src="{{ asset('storage/' . $coverPath) }}"
                                alt="{{ $game->title }}"
                                loading="lazy">
                        @else
                            <div class="arcade-game-cover-placeholder">
                                <i class="bi bi-controller"></i>
                                <span>PANGLIMA GAME</span>
                            </div>
                        @endif

                        <span class="arcade-game-badge">
                            <i class="bi bi-lightning-charge-fill"></i>
                            GAME
                        </span>

                        <span class="arcade-game-play-icon">
                            <i class="bi bi-play-fill"></i>
                        </span>

                    </div>


                    {{-- INFORMASI GAME --}}
                    <div class="arcade-game-info">

                        <div class="arcade-game-category">
                            <i class="bi bi-bookmark-star-fill"></i>
                            {{ $game->literacyDomain?->name ?? 'Literasi Umum' }}
                        </div>

                        <h3>{{ $game->title }}</h3>

                        <p class="arcade-game-description">
                            {{ $game->description
                                ? \Illuminate\Support\Str::limit($game->description, 90)
                                : 'Jelajahi permainan dan tingkatkan kemampuan literasimu.' }}
                        </p>


                        <div class="arcade-game-bottom">

                            <div class="arcade-xp-track">
                                <i class="bi bi-stars"></i>
                                XP {{ $trackName }}
                            </div>

                            <form
                                action="{{ route('panglima.games.start', $game->slug) }}"
                                method="POST">

                                @csrf

                                <button
                                    type="submit"
                                    class="arcade-play-button">

                                    <i class="bi bi-play-fill"></i>
                                    MAIN

                                </button>

                            </form>

                        </div>

                    </div>

                </article>

            @empty

                {{-- BELUM ADA GAME --}}
                <div class="game-empty-state" style="grid-column: 1 / -1;">

                    <div class="game-empty-icon">
                        <i class="bi bi-joystick"></i>
                    </div>

                    <h3>ARCADE IS WAITING!</h3>

                    <p>
                        Belum ada permainan yang tersedia saat ini.
                        Petualangan literasi seru akan segera hadir di sini.
                    </p>

                    <span>
                        PANGLIMA • PLAY • LEARN • LEVEL UP
                    </span>

                </div>

            @endforelse

        </div>


        {{-- PAGINATION --}}
        @if ($games->hasPages())
            <div class="game-pagination">
                {{ $games->links() }}
            </div>
        @endif

    </section>

</main>

@endsection
