
@extends('layouts.app')

@section('title', 'Peringkat Kuis - ' . $activity->title)

@section('content')

<style>
    .quiz-board {
        min-height: 100vh;
        padding: 30px 0 60px;
        color: #fff;
        background:
            radial-gradient(ellipse at top, rgba(54,103,158,.35), transparent 48%),
            linear-gradient(180deg, #08182c, #102b4e 55%, #091a30);
    }

    .quiz-board .container {
        max-width: 950px;
    }

    .board-header {
        text-align: center;
        padding: 35px 20px;
        border-radius: 25px;
        border: 1px solid rgba(244,198,106,.25);
        background: linear-gradient(145deg, #1b426d, #102b4e);
        margin-bottom: 25px;
    }

    .board-header .trophy {
        font-size: 55px;
        color: #f4c66a;
        margin-bottom: 12px;
    }

    .board-header h1 {
        font-size: clamp(25px, 5vw, 36px);
        font-weight: 900;
    }

    .board-header p {
        color: #b8c9dc;
        font-size: 13px;
        margin-bottom: 0;
    }

    .board-panel {
        border-radius: 21px;
        padding: 22px;
        background: rgba(22,52,86,.95);
        border: 1px solid rgba(255,255,255,.09);
    }

    .board-podium {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        align-items: end;
        margin-bottom: 25px;
    }

    .podium-item {
        text-align: center;
        padding: 20px 8px;
        border-radius: 17px;
        background: rgba(255,255,255,.05);
        border: 1px solid rgba(255,255,255,.08);
        overflow-wrap: anywhere;
    }

    .podium-item.first {
        padding-top: 32px;
        background: rgba(244,198,106,.13);
        border-color: rgba(244,198,106,.35);
    }

    .podium-medal {
        font-size: 32px;
        margin-bottom: 9px;
    }

    .podium-name {
        font-size: 12px;
        font-weight: 800;
    }

    .podium-percent {
        font-size: 22px;
        color: #f4c66a;
        font-weight: 900;
        margin-top: 5px;
    }

    .podium-score {
        font-size: 10px;
        color: #a9b8ca;
    }

    .board-row {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 14px 12px;
        border-bottom: 1px solid rgba(255,255,255,.07);
        border-radius: 12px;
    }

    .board-row:last-child {
        border-bottom: 0;
    }

    .board-rank {
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 10px;
        background: rgba(255,255,255,.08);
        font-weight: 900;
    }

    .board-user {
        flex: 1;
        min-width: 0;
    }

    .board-name {
        font-size: 13px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .board-duration {
        color: #a9b8ca;
        font-size: 11px;
        margin-top: 4px;
    }

    .board-score {
        color: #f4c66a;
        font-size: 17px;
        font-weight: 900;
        text-align: right;
        white-space: nowrap;
    }

    .board-score small {
        display: block;
        color: #a9b8ca;
        font-size: 10px;
        font-weight: 500;
    }

    .board-empty {
        padding: 45px 15px;
        text-align: center;
        color: #a9b8ca;
    }

    .board-actions {
        display: flex;
        justify-content: center;
        margin-top: 25px;
    }

    .board-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 13px 22px;
        border-radius: 12px;
        background: linear-gradient(135deg, #ffe5a3, #e8ae43);
        color: #49300a;
        font-size: 13px;
        font-weight: 800;
        text-decoration: none;
    }

    .board-btn:hover {
        color: #49300a;
        transform: translateY(-2px);
    }

    @media(max-width: 600px) {
        .board-panel {
            padding: 14px;
        }

        .board-podium {
            gap: 7px;
        }

        .podium-item {
            padding: 14px 5px;
        }

        .podium-name {
            font-size: 10px;
        }

        .podium-percent {
            font-size: 17px;
        }

        .board-row {
            gap: 9px;
            padding: 12px 6px;
        }

        .board-name {
            font-size: 12px;
        }
    }

    /* Avatar khusus leaderboard */
    .avatar-leaderboard {
        width: 38px;
        height: 38px;
        min-width: 38px;
        font-size: 14px;
        border-radius: 50%;
        overflow: hidden;
        flex-shrink: 0;
    }

    .avatar-leaderboard img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
</style>

@php
    $topThree = $leaderboard->take(3)->values();

    $podiumOrder = [
        2 => $topThree->get(1),
        1 => $topThree->get(0),
        3 => $topThree->get(2),
    ];

    $medals = [
        1 => '🥇',
        2 => '🥈',
        3 => '🥉',
    ];

    $formatDuration = function ($seconds) {
        if ($seconds === PHP_INT_MAX) {
            return '-';
        }

        $seconds = max(0, (int) $seconds);

        return intdiv($seconds, 60) > 0
            ? sprintf(
                '%d menit %02d detik',
                intdiv($seconds, 60),
                $seconds % 60
            )
            : sprintf('%d detik', $seconds);
    };
@endphp

<div class="quiz-board">
    <div class="container">

        <div class="board-header">
            <div class="trophy">
                <i class="bi bi-trophy-fill"></i>
            </div>

            <div class="text-uppercase fw-bold mb-2"
                 style="color:#f4c66a;letter-spacing:3px;font-size:11px">
                PANGLIMA QUIZ ARENA
            </div>

            <h1>HALL OF FAME</h1>

            <p>{{ $activity->title }}</p>

            <div class="mt-3">
                <span class="badge rounded-pill text-bg-warning">
                    {{ $totalParticipants }} peserta
                </span>
                <span class="badge rounded-pill bg-light text-dark">
                    Peringkat sepanjang waktu
                </span>
            </div>
        </div>

        <div class="board-panel">

            @if($leaderboard->isNotEmpty())

                <div class="board-podium">
                    @foreach($podiumOrder as $rank => $record)
                        @if($record)
                            <div class="podium-item {{ $rank === 1 ? 'first' : '' }}">
                                <div class="podium-medal">
                                    {{ $medals[$rank] }}
                                </div>

                                <div class="podium-name">
                                    {{-- {{ $record->user->name ?? 'Anggota PANGLIMA' }}  --}}

                                    <a href="{{ route('panglima.members.show', $record->user) }}"
                                    class="board-member-link">

                                        <x-user-avatar :user="$record->user" size="leaderboard" /><br>

                                        <span>{{ $record->user->name }}</span>

                                    </a>
                                </div>

                                <div class="podium-percent">
                                    {{ number_format($record->percentage, 1) }}%
                                </div>

                                <div class="podium-score">
                                    {{ $record->best_score }} / {{ $record->max_score }} poin
                                </div>

                                <div class="podium-score mt-1">
                                    {{ $formatDuration($record->duration_seconds) }}
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>

                <h5 class="fw-bold mb-3">
                    <i class="bi bi-list-ol" style="color:#f4c66a"></i>
                    PERINGKAT 10 BESAR
                </h5>

                @foreach($leaderboard as $index => $record)
                    @php
                        $rank = $index + 1;
                        $isMe = (int) $record->user_id === (int) auth()->id();
                    @endphp

                    <div class="board-row"
                         style="{{ $isMe ? 'background:rgba(244,198,106,.12);border:1px solid rgba(244,198,106,.25);' : '' }}">

                        <div class="board-rank">
                            @if($rank <= 3)
                                {{ $medals[$rank] }}
                            @else
                                {{ $rank }}
                            @endif
                        </div>

                        <div class="board-user">
                            <div class="board-name">
                                <a href="{{ route('panglima.members.show', $record->user) }}"
                                class="board-member-link">

                                    <x-user-avatar :user="$record->user" size="leaderboard" />

                                    <span>{{ $record->user->name }}</span>

                                </a>

                                @if($isMe)
                                    <span class="badge text-bg-warning">KAMU</span>
                                @endif
                            </div>

                            <div class="board-duration">
                                <i class="bi bi-stopwatch"></i>
                                {{ $formatDuration($record->duration_seconds) }}
                            </div>
                        </div>

                        <div class="board-score">
                            {{ number_format($record->percentage, 1) }}%
                            <small>
                                {{ $record->best_score }} / {{ $record->max_score }} poin
                            </small>
                        </div>
                    </div>
                @endforeach

            @else
                <div class="board-empty">
                    <i class="bi bi-trophy" style="font-size:45px"></i>
                    <h5 class="mt-3 text-white fw-bold">
                        Belum Ada Juara
                    </h5>
                    <p class="mb-0">
                        Jadilah petualang pertama yang menyelesaikan kuis ini!
                    </p>
                </div>
            @endif

        </div>

        <div class="board-actions">
            <a href="{{ route('panglima.quizzes.index') }}" class="board-btn">
                <i class="bi bi-arrow-left"></i>
                Kembali ke Arena Kuis
            </a>
        </div>

    </div>
</div>

@endsection
