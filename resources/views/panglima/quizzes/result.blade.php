
@extends('layouts.app')

@section('title', 'Hasil Kuis - ' . $activity->title)

@section('content')

@php
    $percentage = $attempt->max_score > 0
        ? round(($attempt->score / $attempt->max_score) * 100)
        : 0;

    $formatDuration = function ($seconds) {
        if ($seconds === PHP_INT_MAX) {
            return '-';
        }

        $seconds = max(0, (int) $seconds);

        $minutes = intdiv($seconds, 60);
        $remainingSeconds = $seconds % 60;

        if ($minutes > 0) {
            return sprintf('%d menit %02d detik', $minutes, $remainingSeconds);
        }

        return sprintf('%d detik', $remainingSeconds);
    };

    $questions = data_get($attempt->details, 'questions', []);

    $topThree = $leaderboard->take(3)->values();
    $remainingLeaders = $leaderboard->slice(3)->values();

    $rankLabels = [
        1 => 'JUARA 1',
        2 => 'JUARA 2',
        3 => 'JUARA 3',
    ];

    $rankIcons = [
        1 => 'bi-trophy-fill',
        2 => 'bi-award-fill',
        3 => 'bi-medal-fill',
    ];
@endphp

<style>
    .quiz-result-page {
        --qr-navy: #102b4e;
        --qr-navy-light: #173c67;
        --qr-gold: #f4c66a;
        --qr-gold-light: #ffe5a3;
        --qr-muted: #a9b8ca;
        --qr-green: #35d69a;

        background:
            radial-gradient(ellipse at 50% 0%, rgba(47, 100, 158, .35), transparent 48%),
            linear-gradient(180deg, #08182c 0%, #102b4e 48%, #0a1c32 100%);
        color: #fff;
        min-height: 100vh;
        padding: 30px 0 60px;
        overflow: hidden;
    }

    .quiz-result-page .container {
        max-width: 1100px;
    }

    .qr-topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .qr-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        color: var(--qr-gold);
        font-weight: 800;
        letter-spacing: 1.5px;
        font-size: 13px;
    }

    .qr-brand-icon {
        width: 38px;
        height: 38px;
        display: grid;
        place-items: center;
        border-radius: 12px;
        background: rgba(244, 198, 106, .13);
        border: 1px solid rgba(244, 198, 106, .3);
        font-size: 20px;
    }

    .qr-back {
        color: #dbe7f5;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .qr-back:hover {
        color: var(--qr-gold);
    }

    .qr-hero {
        position: relative;
        text-align: center;
        padding: 38px 20px 32px;
        border: 1px solid rgba(244, 198, 106, .25);
        border-radius: 28px;
        background:
            radial-gradient(circle at 50% 20%, rgba(244, 198, 106, .13), transparent 38%),
            linear-gradient(145deg, rgba(28, 65, 106, .95), rgba(11, 30, 53, .97));
        box-shadow: 0 20px 65px rgba(0, 0, 0, .25);
        overflow: hidden;
    }

    .qr-hero::before,
    .qr-hero::after {
        content: '';
        position: absolute;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        border: 1px solid rgba(244, 198, 106, .08);
        pointer-events: none;
    }

    .qr-hero::before {
        top: -120px;
        left: -100px;
    }

    .qr-hero::after {
        right: -100px;
        bottom: -140px;
    }

    .qr-victory-icon {
        width: 88px;
        height: 88px;
        margin: 0 auto 18px;
        display: grid;
        place-items: center;
        border-radius: 28px;
        background: linear-gradient(145deg, #ffe6a4, #e8ae43);
        color: #62400b;
        font-size: 43px;
        box-shadow: 0 0 45px rgba(244, 198, 106, .27);
        transform: rotate(-5deg);
    }

    .qr-eyebrow {
        color: var(--qr-gold);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 3px;
        text-transform: uppercase;
    }

    .qr-hero h1 {
        font-size: clamp(25px, 5vw, 39px);
        font-weight: 900;
        margin: 9px 0;
        letter-spacing: -.7px;
    }

    .qr-subtitle {
        color: #b8c9dc;
        font-size: 14px;
        margin-bottom: 0;
    }

    .qr-score-ring {
        --score-angle: {{ $percentage * 3.6 }}deg;

        width: 190px;
        height: 190px;
        margin: 30px auto 20px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        background: conic-gradient(
            var(--qr-gold) var(--score-angle),
            rgba(255,255,255,.12) var(--score-angle)
        );
        position: relative;
        box-shadow: 0 0 35px rgba(244, 198, 106, .12);
    }

    .qr-score-inner {
        width: 166px;
        height: 166px;
        border-radius: 50%;
        background: #102b4e;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border: 5px solid rgba(255,255,255,.06);
    }

    .qr-score-number {
        color: var(--qr-gold);
        font-size: 51px;
        line-height: 1;
        font-weight: 900;
    }

    .qr-score-total {
        color: #b8c9dc;
        font-size: 13px;
        margin-top: 7px;
    }

    .qr-score-percent {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 17px;
        border-radius: 50px;
        color: var(--qr-gold-light);
        background: rgba(244, 198, 106, .12);
        border: 1px solid rgba(244, 198, 106, .25);
        font-weight: 800;
        font-size: 14px;
    }

    .qr-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 13px;
        margin-top: 23px;
    }

    .qr-stat {
        padding: 20px 12px;
        border-radius: 17px;
        background: rgba(255,255,255,.055);
        border: 1px solid rgba(255,255,255,.09);
        text-align: center;
    }

    .qr-stat-icon {
        font-size: 21px;
        margin-bottom: 9px;
    }

    .qr-stat-value {
        font-size: 23px;
        font-weight: 900;
        line-height: 1.2;
    }

    .qr-stat-label {
        color: var(--qr-muted);
        font-size: 11px;
        margin-top: 5px;
        font-weight: 600;
    }

    .qr-green { color: var(--qr-green); }
    .qr-red { color: #ff777e; }
    .qr-gold { color: var(--qr-gold); }
    .qr-blue { color: #79c6ff; }

    .qr-section {
        margin-top: 30px;
    }

    .qr-section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 17px;
    }

    .qr-section-title {
        font-size: 20px;
        font-weight: 900;
        margin: 0;
    }

    .qr-section-subtitle {
        color: var(--qr-muted);
        font-size: 12px;
        margin-top: 4px;
    }

    .qr-panel {
        border-radius: 22px;
        background: linear-gradient(145deg, rgba(24, 55, 91, .96), rgba(13, 34, 59, .96));
        border: 1px solid rgba(255,255,255,.09);
        padding: 22px;
    }

    .qr-my-rank {
        display: flex;
        align-items: center;
        gap: 18px;
        padding: 22px;
        border-radius: 20px;
        background: linear-gradient(110deg, rgba(244,198,106,.16), rgba(244,198,106,.035));
        border: 1px solid rgba(244,198,106,.3);
    }

    .qr-rank-number {
        min-width: 70px;
        height: 70px;
        display: grid;
        place-items: center;
        border-radius: 20px;
        background: linear-gradient(145deg, #ffe5a3, #e8ae43);
        color: #65440e;
        font-size: 29px;
        font-weight: 900;
    }

    .qr-rank-description {
        color: #b8c9dc;
        font-size: 12px;
    }

    .qr-rank-title {
        color: var(--qr-gold-light);
        font-size: 19px;
        font-weight: 900;
        margin: 3px 0;
    }

    .qr-podium {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        align-items: end;
    }

    .qr-podium-item {
        text-align: center;
        padding: 17px 9px;
        border-radius: 17px 17px 12px 12px;
        background: rgba(255,255,255,.055);
        border: 1px solid rgba(255,255,255,.08);
        min-width: 0;
    }

    .qr-podium-item.first {
        padding-top: 28px;
        background: linear-gradient(180deg, rgba(244,198,106,.18), rgba(255,255,255,.045));
        border-color: rgba(244,198,106,.4);
    }

    .qr-podium-medal {
        font-size: 31px;
        margin-bottom: 10px;
    }

    .qr-podium-name {
        font-size: 12px;
        font-weight: 800;
        overflow-wrap: anywhere;
        margin-bottom: 5px;
    }

    .qr-podium-score {
        color: var(--qr-gold);
        font-size: 19px;
        font-weight: 900;
    }

    .qr-podium-rank {
        color: var(--qr-muted);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1px;
        margin-top: 7px;
    }

    .qr-leaderboard {
        margin-top: 20px;
    }

    .qr-leader-row {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 13px 12px;
        border-bottom: 1px solid rgba(255,255,255,.07);
        border-radius: 12px;
    }

    .qr-leader-row:last-child {
        border-bottom: 0;
    }

    .qr-leader-row.me {
        background: rgba(244,198,106,.12);
        border: 1px solid rgba(244,198,106,.25);
        margin: 5px 0;
    }

    .qr-leader-rank {
        width: 31px;
        height: 31px;
        display: grid;
        place-items: center;
        border-radius: 10px;
        background: rgba(255,255,255,.08);
        color: #d5e3f2;
        font-size: 12px;
        font-weight: 900;
        flex-shrink: 0;
    }

    .qr-leader-info {
        flex: 1;
        min-width: 0;
    }

    .qr-leader-name {
        font-size: 13px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .qr-leader-duration {
        color: var(--qr-muted);
        font-size: 11px;
        margin-top: 3px;
    }

    .qr-leader-score {
        color: var(--qr-gold);
        font-size: 15px;
        font-weight: 900;
        white-space: nowrap;
    }

    .qr-empty {
        text-align: center;
        color: var(--qr-muted);
        padding: 25px 10px;
        font-size: 13px;
    }

    .qr-review-item {
        margin-bottom: 12px;
        border-radius: 15px;
        overflow: hidden;
        background: rgba(255,255,255,.045);
        border: 1px solid rgba(255,255,255,.08);
    }

    .qr-review-item summary {
        cursor: pointer;
        padding: 15px;
        list-style: none;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        font-weight: 700;
    }

    .qr-review-item summary::-webkit-details-marker {
        display: none;
    }

    .qr-review-item summary::after {
        content: '+';
        margin-left: auto;
        color: var(--qr-gold);
        font-size: 20px;
    }

    .qr-review-item[open] summary::after {
        content: '−';
    }

    .qr-review-body {
        padding: 0 15px 16px;
        color: #c6d4e4;
        font-size: 13px;
        line-height: 1.7;
    }

    .qr-answer-option {
        padding: 9px 12px;
        border-radius: 9px;
        margin-top: 7px;
        background: rgba(255,255,255,.04);
    }

    .qr-answer-option.correct {
        color: #8df0c5;
        background: rgba(53,214,154,.10);
        border: 1px solid rgba(53,214,154,.2);
    }

    .qr-answer-option.selected-wrong {
        color: #ff9da2;
        background: rgba(255,119,126,.09);
        border: 1px solid rgba(255,119,126,.2);
    }

    .qr-actions {
        display: flex;
        justify-content: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 30px;
    }

    .qr-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        border-radius: 13px;
        padding: 13px 22px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 800;
        transition: .2s ease;
    }

    .qr-btn:hover {
        transform: translateY(-2px);
    }

    .qr-btn-primary {
        background: linear-gradient(135deg, #ffe5a3, #e8ae43);
        color: #49300a;
        box-shadow: 0 7px 20px rgba(244,198,106,.16);
    }

    .qr-btn-secondary {
        color: #e2ecf7;
        background: rgba(255,255,255,.07);
        border: 1px solid rgba(255,255,255,.14);
    }

    .qr-footer {
        text-align: center;
        color: #8298b2;
        font-size: 11px;
        margin-top: 35px;
    }

    @media (max-width: 767px) {
        .quiz-result-page {
            padding-top: 18px;
        }

        .qr-hero {
            padding: 30px 15px 25px;
            border-radius: 21px;
        }

        .qr-score-ring {
            width: 165px;
            height: 165px;
        }

        .qr-score-inner {
            width: 143px;
            height: 143px;
        }

        .qr-score-number {
            font-size: 43px;
        }

        .qr-stats {
            grid-template-columns: repeat(2, 1fr);
            gap: 9px;
        }

        .qr-stat {
            padding: 15px 8px;
        }

        .qr-stat-value {
            font-size: 20px;
        }

        .qr-section-title {
            font-size: 17px;
        }

        .qr-panel {
            padding: 15px;
        }

        .qr-my-rank {
            padding: 16px;
            gap: 13px;
        }

        .qr-rank-number {
            min-width: 58px;
            height: 58px;
            font-size: 24px;
        }

        .qr-rank-title {
            font-size: 16px;
        }

        .qr-podium {
            gap: 7px;
        }

        .qr-podium-item {
            padding: 13px 5px;
        }

        .qr-podium-name {
            font-size: 10px;
        }

        .qr-podium-score {
            font-size: 16px;
        }

        .qr-btn {
            width: 100%;
        }
    }
</style>

<div class="quiz-result-page">
    <div class="container">

        {{-- TOP BAR --}}
        <div class="qr-topbar">
            <div class="qr-brand">
                <div class="qr-brand-icon">
                    <i class="bi bi-controller"></i>
                </div>
                <span>PANGLIMA QUIZ ARENA</span>
            </div>

            <a href="{{ route('panglima.quizzes.index') }}" class="qr-back">
                <i class="bi bi-arrow-left"></i>
                Arena Kuis
            </a>
        </div>

        {{-- HERO HASIL --}}
        <section class="qr-hero">
            <div class="qr-victory-icon">
                <i class="bi bi-trophy-fill"></i>
            </div>

            <div class="qr-eyebrow">MISI BERHASIL DISELESAIKAN</div>

            <h1>HASIL PETUALANGANMU!</h1>

            <p class="qr-subtitle">
                {{ $activity->title }}
            </p>

            <div class="qr-score-ring">
                <div class="qr-score-inner">
                    <div class="qr-score-number">
                        {{ $attempt->score }}
                    </div>
                    <div class="qr-score-total">
                        dari {{ $attempt->max_score }} poin
                    </div>
                </div>
            </div>

            <div class="qr-score-percent">
                <i class="bi bi-stars"></i>
                {{ $percentage }}% Pencapaian
            </div>

            <div class="qr-stats">
                <div class="qr-stat">
                    <div class="qr-stat-icon qr-green">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <div class="qr-stat-value qr-green">
                        {{ $correctCount }}
                    </div>
                    <div class="qr-stat-label">JAWABAN BENAR</div>
                </div>

                <div class="qr-stat">
                    <div class="qr-stat-icon qr-red">
                        <i class="bi bi-x-circle-fill"></i>
                    </div>
                    <div class="qr-stat-value qr-red">
                        {{ $wrongCount }}
                    </div>
                    <div class="qr-stat-label">JAWABAN SALAH</div>
                </div>

                <div class="qr-stat">
                    <div class="qr-stat-icon qr-gold">
                        <i class="bi bi-lightning-charge-fill"></i>
                    </div>
                    <div class="qr-stat-value qr-gold">
                        +{{ number_format($attempt->xp_delta) }}
                    </div>
                    <div class="qr-stat-label">XP DIPEROLEH</div>
                </div>

                <div class="qr-stat">
                    <div class="qr-stat-icon qr-blue">
                        <i class="bi bi-stopwatch-fill"></i>
                    </div>
                    <div class="qr-stat-value qr-blue" style="font-size:17px">
                        {{ $formatDuration($durationSeconds) }}
                    </div>
                    <div class="qr-stat-label">WAKTU PENGERJAAN</div>
                </div>
            </div>
        </section>

        {{-- PERINGKAT PRIBADI --}}
        <section class="qr-section">
            <div class="qr-my-rank">
                <div class="qr-rank-number">
                    @if($currentRank)
                        #{{ $currentRank }}
                    @else
                        -
                    @endif
                </div>

                <div>
                    <div class="qr-rank-description">
                        PERINGKATMU DI KUIS INI
                    </div>

                    <div class="qr-rank-title">
                        @if($currentRank === 1)
                            Sang Juara! 👑
                        @elseif($currentRank && $currentRank <= 3)
                            Luar biasa, masuk podium!
                        @elseif($currentRank)
                            Terus tingkatkan kemampuanmu!
                        @else
                            Belum masuk peringkat
                        @endif
                    </div>

                    <div class="qr-rank-description">
                        Peringkat dihitung berdasarkan nilai terbaik seluruh versi kuis.
                    </div>
                </div>
            </div>
        </section>

        {{-- LEADERBOARD --}}
        <section class="qr-section">
            <div class="qr-section-heading">
                <div>
                    <h2 class="qr-section-title">
                        <i class="bi bi-trophy-fill qr-gold"></i>
                        HALL OF FAME
                    </h2>
                    <div class="qr-section-subtitle">
                        Para petualang terbaik di kuis ini
                    </div>
                </div>

                <span class="badge rounded-pill text-bg-warning">
                    TOP 10
                </span>
            </div>

            <div class="qr-panel">

                @if($topThree->isNotEmpty())

                    {{-- PODIUM --}}
                    @php
                        $podiumOrder = [
                            2 => $topThree->get(1),
                            1 => $topThree->get(0),
                            3 => $topThree->get(2),
                        ];
                    @endphp

                    <div class="qr-podium">
                        @foreach($podiumOrder as $rank => $record)
                            @if($record)
                                @php
                                    $bestAttempt = $record->bestAttempt;
                                    $startedAt = data_get(
                                        $bestAttempt->details,
                                        'started_at'
                                    );

                                    $bestDuration = $startedAt && $bestAttempt->completed_at
                                        ? max(
                                            0,
                                            \Illuminate\Support\Carbon::parse($startedAt)
                                                ->diffInSeconds($bestAttempt->completed_at)
                                        )
                                        : PHP_INT_MAX;
                                @endphp

                                <div class="qr-podium-item {{ $rank === 1 ? 'first' : '' }}">
                                    <div class="qr-podium-medal">
                                        @if($rank === 1)
                                            🥇
                                        @elseif($rank === 2)
                                            🥈
                                        @else
                                            🥉
                                        @endif
                                    </div>

                                    <div class="qr-podium-name">
                                        {{ $record->user->name ?? 'Anggota PANGLIMA' }}
                                    </div>

                                    <div class="qr-podium-score">
                                        {{ number_format($record->percentage, 1) }}%
                                    </div>
                                    <div class="qr-podium-rank">
                                        {{ $record->best_score }} / {{ $record->max_score }} poin
                                    </div>

                                    <div class="qr-podium-rank">
                                        {{ $rankLabels[$rank] }}
                                    </div>

                                    <div class="qr-podium-rank">
                                        {{ $formatDuration($bestDuration) }}
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    {{-- DAFTAR PERINGKAT --}}
                    <div class="qr-leaderboard">
                        @foreach($leaderboard as $index => $record)
                            @php
                                $rank = $index + 1;
                                $isMe = (int) $record->user_id === (int) auth()->id();

                                $bestAttempt = $record->bestAttempt;
                                $startedAt = data_get(
                                    $bestAttempt->details,
                                    'started_at'
                                );

                                $bestDuration = $startedAt && $bestAttempt->completed_at
                                    ? max(
                                        0,
                                        \Illuminate\Support\Carbon::parse($startedAt)
                                            ->diffInSeconds($bestAttempt->completed_at)
                                    )
                                    : PHP_INT_MAX;
                            @endphp

                            <div class="qr-leader-row {{ $isMe ? 'me' : '' }}">
                                <div class="qr-leader-rank">
                                    @if($rank <= 3)
                                        <i class="bi {{ $rankIcons[$rank] }} qr-gold"></i>
                                    @else
                                        {{ $rank }}
                                    @endif
                                </div>

                                <div class="qr-leader-info">
                                    <div class="qr-leader-name">
                                        {{ $record->user->name ?? 'Anggota PANGLIMA' }}

                                        @if($isMe)
                                            <span class="badge rounded-pill text-bg-warning ms-1">
                                                KAMU
                                            </span>
                                        @endif
                                    </div>

                                    <div class="qr-leader-duration">
                                        <i class="bi bi-stopwatch"></i>
                                        {{ $formatDuration($bestDuration) }}
                                    </div>
                                </div>

                                <div class="qr-leader-score">
                                    {{ number_format($record->percentage, 1) }}%
                                    <small style="font-size:10px;color:#a9b8ca">
                                        {{ $record->best_score }} / {{ $record->max_score }} poin
                                    </small>
                                </div>
                                
                            </div>
                        @endforeach
                    </div>

                @else
                    <div class="qr-empty">
                        <i class="bi bi-trophy" style="font-size:35px"></i>
                        <p class="mt-2 mb-0">
                            Belum ada peserta dalam papan peringkat.
                        </p>
                    </div>
                @endif

            </div>
        </section>

        {{-- PEMBAHASAN --}}
        <section class="qr-section" id="pembahasan">
            <div class="qr-section-heading">
                <div>
                    <h2 class="qr-section-title">
                        <i class="bi bi-lightbulb-fill qr-gold"></i>
                        REVIEW JAWABAN
                    </h2>
                    <div class="qr-section-subtitle">
                        Pelajari kembali setiap soal dan pembahasannya
                    </div>
                </div>
            </div>

            <div class="qr-panel">
                @foreach($questions as $index => $question)
                    @php
                        $isCorrect = (bool) ($question['is_correct_answer'] ?? false);
                        $selectedId = $question['answer'] ?? null;
                        $correctId = $question['correct_option_id'] ?? null;
                    @endphp

                    <details class="qr-review-item">
                        <summary>
                            <span class="{{ $isCorrect ? 'qr-green' : 'qr-red' }}">
                                <i class="bi {{ $isCorrect ? 'bi-check-circle-fill' : 'bi-x-circle-fill' }}"></i>
                            </span>

                            <span>
                                Soal {{ $index + 1 }}
                                <small class="d-block" style="color:#a9b8ca;font-weight:500">
                                    {{ $isCorrect ? 'Jawaban benar' : 'Jawaban belum tepat' }}
                                </small>
                            </span>
                        </summary>

                        <div class="qr-review-body">
                            <div class="mb-3" style="color:#fff;font-weight:700">
                                {{ $question['question'] ?? 'Soal' }}
                            </div>

                            @foreach(($question['options'] ?? []) as $option)
                                @php
                                    $optionId = $option['id'] ?? null;
                                    $isRightOption = (int) $optionId === (int) $correctId;
                                    $isSelected = (int) $optionId === (int) $selectedId;
                                @endphp

                                <div class="qr-answer-option
                                    {{ $isRightOption ? 'correct' : '' }}
                                    {{ $isSelected && !$isCorrect ? 'selected-wrong' : '' }}">

                                    @if($isRightOption)
                                        <i class="bi bi-check-circle-fill"></i>
                                    @elseif($isSelected)
                                        <i class="bi bi-x-circle-fill"></i>
                                    @else
                                        <i class="bi bi-circle"></i>
                                    @endif

                                    {{ $option['text'] ?? '' }}

                                    @if($isSelected)
                                        <small>(Jawabanmu)</small>
                                    @endif

                                    @if($isRightOption)
                                        <small>(Jawaban benar)</small>
                                    @endif
                                </div>
                            @endforeach

                            @if(!empty($question['explanation']))
                                <div class="mt-3 p-3 rounded-3"
                                     style="background:rgba(244,198,106,.09);border:1px solid rgba(244,198,106,.18)">
                                    <div class="qr-gold fw-bold mb-1">
                                        <i class="bi bi-lightbulb"></i>
                                        PEMBAHASAN
                                    </div>

                                    {{ $question['explanation'] }}
                                </div>
                            @endif
                        </div>
                    </details>
                @endforeach
            </div>
        </section>

        {{-- TOMBOL AKSI --}}
        <div class="qr-actions">
            <a href="#pembahasan" class="qr-btn qr-btn-primary">
                <i class="bi bi-journal-check"></i>
                Lihat Pembahasan
            </a>

            <a href="{{ route('panglima.quizzes.index') }}"
               class="qr-btn qr-btn-secondary">
                <i class="bi bi-controller"></i>
                Kembali ke Arena Kuis
            </a>
        </div>

        <div class="qr-footer">
            <div class="qr-gold fw-bold mb-1">
                PANGLIMA — PETUALANG LITERASI MASYARAKAT
            </div>
            Terus belajar, terus bertualang, jadilah Panglima Literasi!
        </div>

    </div>
</div>

@endsection
