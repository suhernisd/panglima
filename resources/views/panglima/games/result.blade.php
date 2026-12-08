
@extends('layouts.app')

@section('title', 'Hasil Permainan '.$activity->title.' | PANGLIMA')

@php
    $details = $attempt->details ?? [];

    $won = data_get($details, 'outcome') === 'win';

    $score = (int) ($attempt->score ?? 0);
    $maxScore = max(1, (int) ($attempt->max_score ?? $activity->max_score ?? 100));

    $percentage = min(100, (int) round(($score / $maxScore) * 100));

    $completedItems = (int) data_get($details, 'completed_items', 0);
    $totalItems = (int) data_get($details, 'total_items', 20);
    $mistakes = (int) data_get($details, 'mistakes', 0);

    $xpEarned = max(0, (int) ($attempt->xp_delta ?? 0));

    $duration = max(0, (int) ($durationSeconds ?? 0));

    $minutes = floor($duration / 60);
    $seconds = $duration % 60;

    $durationLabel = $minutes > 0
        ? $minutes . ' menit ' . $seconds . ' detik'
        : $seconds . ' detik';

    $currentUserId = auth()->id();
@endphp

@push('styles')
<style>
    .panglima-result-page {
        width: 100%;
        max-width: 1180px;
        margin: 0 auto;
        padding: 25px 20px 45px;
        color: #263b53;
    }

    .result-hero {
        position: relative;
        overflow: hidden;
        padding: 35px 25px;
        border-radius: 22px;
        background: linear-gradient(135deg, #102b4e, #194c7d);
        color: #fff;
        text-align: center;
        box-shadow: 0 15px 40px rgba(16,43,78,.15);
    }

    .result-hero::before,
    .result-hero::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.06);
        pointer-events: none;
    }

    .result-hero::before {
        width: 240px;
        height: 240px;
        top: -130px;
        left: -65px;
    }

    .result-hero::after {
        width: 300px;
        height: 300px;
        right: -130px;
        bottom: -190px;
    }

    .result-hero-content {
        position: relative;
        z-index: 1;
    }

    .result-eyebrow {
        display: inline-block;
        margin-bottom: 12px;
        color: #f4c66a;
        font-size: 10px;
        font-weight: 900;
        letter-spacing: 2px;
    }

    .result-emoji {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 85px;
        height: 85px;
        margin: 0 auto 15px;
        border-radius: 25px;
        background: rgba(255,255,255,.13);
        font-size: 43px;
    }

    .result-hero h1 {
        margin: 0 0 8px;
        color: #fff;
        font-size: clamp(25px, 4vw, 36px);
        font-weight: 900;
    }

    .result-hero p {
        margin: 0;
        color: rgba(255,255,255,.78);
        font-size: 13px;
    }

    .result-game-name {
        margin-top: 17px;
        color: #f4c66a;
        font-size: 13px;
        font-weight: 800;
    }

    .result-score-card {
        position: relative;
        z-index: 2;
        width: min(420px, 100%);
        margin: -25px auto 25px;
        padding: 22px;
        border: 1px solid #e5edf5;
        border-radius: 18px;
        background: #fff;
        text-align: center;
        box-shadow: 0 10px 35px rgba(16,43,78,.09);
    }

    .result-score-label {
        color: #8291a3;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .result-score-number {
        margin: 5px 0;
        color: #102b4e;
        font-size: 49px;
        font-weight: 950;
        line-height: 1.1;
    }

    .result-score-number span {
        color: #9aa8b7;
        font-size: 18px;
        font-weight: 700;
    }

    .result-progress {
        height: 9px;
        margin-top: 15px;
        overflow: hidden;
        border-radius: 20px;
        background: #edf2f7;
    }

    .result-progress-fill {
        height: 100%;
        border-radius: inherit;
        background: linear-gradient(90deg, #2878d0, #55a4ed);
    }

    .result-percentage {
        display: block;
        margin-top: 8px;
        color: #2878d0;
        font-size: 12px;
        font-weight: 900;
    }

    .result-section-title {
        margin: 28px 0 13px;
        color: #102b4e;
        font-size: 17px;
        font-weight: 900;
    }

    .result-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 13px;
    }

    .result-stat {
        min-width: 0;
        padding: 18px 14px;
        border: 1px solid #e5edf5;
        border-radius: 15px;
        background: #fff;
    }

    .result-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        margin-bottom: 12px;
        border-radius: 11px;
        background: #edf5ff;
        color: #2878d0;
        font-size: 17px;
    }

    .result-stat-label {
        display: block;
        margin-bottom: 4px;
        color: #8997a8;
        font-size: 10px;
        font-weight: 800;
    }

    .result-stat-value {
        display: block;
        color: #102b4e;
        font-size: 21px;
        font-weight: 900;
        overflow-wrap: anywhere;
    }

    .result-stat-value small {
        color: #8794a5;
        font-size: 11px;
        font-weight: 700;
    }

    .result-xp-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-top: 16px;
        padding: 20px;
        border: 1px solid #f0dfb5;
        border-radius: 16px;
        background: linear-gradient(110deg, #fffaf0, #fff);
    }

    .result-xp-info {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
    }

    .result-xp-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        border-radius: 14px;
        background: #fff0c9;
        color: #b47b13;
        font-size: 23px;
    }

    .result-xp-info strong {
        display: block;
        color: #785514;
        font-size: 14px;
        font-weight: 900;
    }

    .result-xp-info span {
        color: #a18b61;
        font-size: 11px;
    }

    .result-xp-number {
        flex-shrink: 0;
        color: #a66c08;
        font-size: 25px;
        font-weight: 950;
    }

    .result-leaderboard {
        overflow: hidden;
        border: 1px solid #e5edf5;
        border-radius: 16px;
        background: #fff;
    }

    .result-leaderboard-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 17px 18px;
        border-bottom: 1px solid #edf1f5;
    }

    .result-leaderboard-header h3 {
        margin: 0;
        color: #102b4e;
        font-size: 14px;
        font-weight: 900;
    }

    .result-leaderboard-header span {
        color: #8997a8;
        font-size: 10px;
    }

    .result-ranking-row {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px 18px;
        border-bottom: 1px solid #f0f3f7;
    }

    .result-ranking-row:last-child {
        border-bottom: 0;
    }

    .result-ranking-row.is-current {
        background: #f0f7ff;
    }

    .result-rank {
        width: 27px;
        flex-shrink: 0;
        color: #718196;
        font-size: 13px;
        font-weight: 900;
        text-align: center;
    }

    .result-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        overflow: hidden;
        border-radius: 50%;
        background: #eaf2fb;
        color: #2878d0;
        font-size: 14px;
        font-weight: 900;
    }

    .result-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .result-player {
        flex: 1;
        min-width: 0;
    }

    .result-player strong {
        display: block;
        overflow: hidden;
        color: #263b53;
        font-size: 12px;
        font-weight: 800;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .result-player span {
        color: #8997a8;
        font-size: 10px;
    }

    .result-ranking-score {
        flex-shrink: 0;
        color: #102b4e;
        font-size: 13px;
        font-weight: 900;
        text-align: right;
    }

    .result-ranking-score small {
        display: block;
        color: #8997a8;
        font-size: 9px;
        font-weight: 700;
    }

    .result-empty {
        padding: 25px;
        color: #8997a8;
        font-size: 12px;
        text-align: center;
    }

    .result-actions {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 11px;
        margin-top: 27px;
    }

    .result-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 44px;
        padding: 11px 19px;
        border: 1px solid transparent;
        border-radius: 11px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 900;
        transition: .2s ease;
    }

    .result-button-primary {
        background: #2878d0;
        color: #fff;
    }

    .result-button-primary:hover {
        background: #1b61ae;
        color: #fff;
        transform: translateY(-2px);
    }

    .result-button-secondary {
        border-color: #dce6f1;
        background: #fff;
        color: #36516e;
    }

    .result-button-secondary:hover {
        border-color: #2878d0;
        color: #2878d0;
    }

    @media (max-width: 700px) {
        .panglima-result-page {
            padding: 13px 10px 30px;
        }

        .result-hero {
            padding: 27px 16px 35px;
            border-radius: 16px;
        }

        .result-emoji {
            width: 66px;
            height: 66px;
            border-radius: 19px;
            font-size: 34px;
        }

        .result-hero p {
            font-size: 11px;
        }

        .result-score-card {
            margin-top: -20px;
            padding: 17px;
        }

        .result-score-number {
            font-size: 40px;
        }

        .result-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px;
        }

        .result-stat {
            padding: 13px;
        }

        .result-stat-value {
            font-size: 19px;
        }

        .result-xp-card {
            padding: 14px;
        }

        .result-xp-number {
            font-size: 21px;
        }

        .result-section-title {
            font-size: 15px;
        }
    }

    @media (max-width: 380px) {
        .result-ranking-row {
            gap: 8px;
            padding: 11px 10px;
        }

        .result-avatar {
            width: 33px;
            height: 33px;
        }

        .result-player strong {
            font-size: 11px;
        }

        .result-ranking-score {
            font-size: 11px;
        }

        .result-button {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')

<main class="panglima-result-page">

    {{-- HERO HASIL --}}
    <section class="result-hero">
        <div class="result-hero-content">

            <span class="result-eyebrow">
                PANGLIMA GAME ARENA
            </span>

            <div class="result-emoji">
                {{ $won ? '🏆' : '💪' }}
            </div>

            <h1>
                {{ $won ? 'Hebat, Berhasil!' : 'Tetap Semangat!' }}
            </h1>

            <p>
                {{ $won
                    ? 'Kamu berhasil menyelesaikan permainan. Pertahankan semangat literasimu!'
                    : 'Permainan telah selesai. Jangan menyerah, coba lagi dan tingkatkan kemampuanmu!'
                }}
            </p>

            <div class="result-game-name">
                {{ $activity->title }}
            </div>

        </div>
    </section>

    {{-- SKOR UTAMA --}}
    <section class="result-score-card">

        <div class="result-score-label">
            Skor Akhir
        </div>

        <div class="result-score-number">
            {{ number_format($score) }}
            <span>/ {{ number_format($maxScore) }}</span>
        </div>

        <div class="result-progress">
            <div class="result-progress-fill"
                 style="width: {{ $percentage }}%">
            </div>
        </div>

        <span class="result-percentage">
            {{ $percentage }}% Pencapaian
        </span>

    </section>

    {{-- STATISTIK PERMAINAN --}}
    <h2 class="result-section-title">
        <i class="bi bi-bar-chart-fill"></i>
        Ringkasan Permainan
    </h2>

    <section class="result-stats">

        <div class="result-stat">
            <div class="result-stat-icon">
                <i class="bi bi-check-circle-fill"></i>
            </div>

            <span class="result-stat-label">
                Berhasil Dipilah
            </span>

            <strong class="result-stat-value">
                {{ $completedItems }}
                <small>/ {{ $totalItems }}</small>
            </strong>
        </div>

        <div class="result-stat">
            <div class="result-stat-icon">
                <i class="bi bi-x-circle-fill"></i>
            </div>

            <span class="result-stat-label">
                Kesalahan
            </span>

            <strong class="result-stat-value">
                {{ $mistakes }}
                <small>kali</small>
            </strong>
        </div>

        <div class="result-stat">
            <div class="result-stat-icon">
                <i class="bi bi-stopwatch-fill"></i>
            </div>

            <span class="result-stat-label">
                Durasi
            </span>

            <strong class="result-stat-value" style="font-size: 15px">
                {{ $durationLabel }}
            </strong>
        </div>

        <div class="result-stat">
            <div class="result-stat-icon">
                <i class="bi bi-trophy-fill"></i>
            </div>

            <span class="result-stat-label">
                Peringkat
            </span>

            <strong class="result-stat-value">
                {{ $currentRank ? '#'.$currentRank : '-' }}
            </strong>
        </div>

    </section>

    {{-- XP --}}
    <section class="result-xp-card">

        <div class="result-xp-info">
            <div class="result-xp-icon">
                <i class="bi bi-lightning-charge-fill"></i>
            </div>

            <div>
                <strong>XP Diperoleh</strong>
                <span>Kontribusi pengalaman literasimu</span>
            </div>
        </div>

        <div class="result-xp-number">
            +{{ number_format($xpEarned) }} XP
        </div>

    </section>

    {{-- LEADERBOARD --}}
    <h2 class="result-section-title">
        <i class="bi bi-trophy-fill"></i>
        Papan Peringkat
    </h2>

    <section class="result-leaderboard">

        <div class="result-leaderboard-header">
            <h3>
                10 Pemain Terbaik
            </h3>

            <span>
                {{ $activity->title }}
            </span>
        </div>

        @forelse($leaderboard as $index => $record)

            @php
                $player = $record->user;
                $playerName = $player->name ?? 'Anggota PANGLIMA';
                $avatar = $player->profile_photo_url ?? null;
                $playerScore = (int) ($record->bestAttempt->score ?? 0);
                $playerMaxScore = max(1, (int) ($record->bestAttempt->max_score ?? $maxScore));
                $playerPercentage = min(100, (int) round(($playerScore / $playerMaxScore) * 100));
                $isCurrentPlayer = (int) $record->user_id === (int) $currentUserId;
            @endphp

            <div class="result-ranking-row {{ $isCurrentPlayer ? 'is-current' : '' }}">

                <div class="result-rank">
                    @if($index === 0)
                        🥇
                    @elseif($index === 1)
                        🥈
                    @elseif($index === 2)
                        🥉
                    @else
                        {{ $index + 1 }}
                    @endif
                </div>

                <div class="result-avatar">
                    @if($avatar)
                        <img src="{{ $avatar }}"
                             alt="{{ $playerName }}">
                    @else
                        {{ strtoupper(substr($playerName, 0, 1)) }}
                    @endif
                </div>

                <div class="result-player">
                    <strong>
                        {{ $playerName }}

                        @if($isCurrentPlayer)
                            <span style="color:#2878d0">
                                (Kamu)
                            </span>
                        @endif
                    </strong>

                    <span>
                        Pencapaian {{ $playerPercentage }}%
                    </span>
                </div>

                <div class="result-ranking-score">
                    {{ number_format($playerScore) }}
                    <small>poin</small>
                </div>

            </div>

        @empty

            <div class="result-empty">
                Belum ada data peringkat untuk permainan ini.
            </div>

        @endforelse

    </section>

    {{-- TOMBOL AKSI --}}
    <div class="result-actions">

        <a href="{{ route('panglima.games.start', [
            'activity' => $activity->slug
        ]) }}"
           class="result-button result-button-primary">

            <i class="bi bi-arrow-repeat"></i>
            Main Lagi

        </a>

        <a href="{{ route('panglima.games.index') }}"
           class="result-button result-button-secondary">

            <i class="bi bi-grid-fill"></i>
            Daftar Game

        </a>

    </div>

</main>

@endsection
