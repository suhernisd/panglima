@extends('layouts.app')

@section('title', 'Papan Peringkat | PANGLIMA')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/panglima-leaderboard.css') }}">
@endpush

@section('content')

<div class="leaderboard-page">

    <div class="leaderboard-container">

        {{-- HEADER --}}
        <div class="leaderboard-header">

            <div class="leaderboard-heading-icon">
                <i class="bi bi-trophy-fill"></i>
            </div>

            <div>
                <span class="leaderboard-eyebrow">
                    ARENA PRESTASI PANGLIMA
                </span>

                <h1>Papan Peringkat</h1>

                <p>
                    Apresiasi untuk para petualang literasi
                    yang terus mengumpulkan pengalaman.
                </p>
            </div>

        </div>


        {{-- PERIODE --}}
        <div class="leaderboard-period">

            <a href="{{ route('panglima.leaderboard', ['periode' => 'mingguan']) }}"
               class="period-button {{ $period === 'mingguan' ? 'active' : '' }}">
                <i class="bi bi-calendar-week"></i>
                Mingguan
            </a>

            <a href="{{ route('panglima.leaderboard', ['periode' => 'bulanan']) }}"
               class="period-button {{ $period === 'bulanan' ? 'active' : '' }}">
                <i class="bi bi-calendar-month"></i>
                Bulanan
            </a>

            <a href="{{ route('panglima.leaderboard', ['periode' => 'semua']) }}"
               class="period-button {{ $period === 'semua' ? 'active' : '' }}">
                <i class="bi bi-infinity"></i>
                Sepanjang Waktu
            </a>

        </div>


        {{-- INFORMASI --}}
        <div class="leaderboard-summary">

            <div class="summary-icon">
                <i class="bi bi-people-fill"></i>
            </div>

            <div>
                <strong>{{ number_format($totalParticipants, 0, ',', '.') }}</strong>
                <span>Petualang memperoleh XP · {{ $periodLabel }}</span>
            </div>

        </div>


        @if($users->isEmpty())

            {{-- EMPTY STATE --}}
            <div class="leaderboard-empty">

                <div class="empty-trophy">
                    <i class="bi bi-trophy"></i>
                </div>

                <h3>Belum Ada Peringkat</h3>

                <p>
                    Belum ada petualang yang memperoleh XP
                    pada periode {{ strtolower($periodLabel) }}.
                    Jadilah salah satu yang pertama!
                </p>

                <a href="{{ route('panglima.home') }}"
                   class="leaderboard-home-button">
                    <i class="bi bi-house"></i>
                    Kembali ke Beranda
                </a>

            </div>

        @else

            {{-- PODIUM 3 BESAR --}}
            @if($users->count() >= 1)

                <section class="podium-section">

                    <div class="section-heading">
                        <div>
                            <span class="section-eyebrow">TOP PETUALANG</span>
                            <h2>Para Juara Literasi</h2>
                        </div>

                        <i class="bi bi-award-fill"></i>
                    </div>


                    <div class="podium">

                        {{-- PERINGKAT 2 --}}
                        @if($users->firstWhere('rank_number', 2))
                            @php
                                $second = $users->firstWhere('rank_number', 2);
                            @endphp

                            <div class="podium-item second-place">

                                <div class="podium-medal">
                                    <i class="bi bi-award-fill"></i>
                                    <span>2</span>
                                </div>

                                <a href="{{ route('panglima.members.show', $second->id) }}"
                                   class="podium-avatar">
                                    <x-user-avatar :user="$second" size="leaderboard" />
                                </a>

                                <a href="{{ route('panglima.members.show', $second->id) }}"
                                   class="podium-name">
                                    {{ $second->name }}
                                </a>

                                <span class="podium-rank">
                                    {{ $second->pangkat_literasi }}
                                </span>

                                <strong class="podium-xp">
                                    {{ number_format($second->total_xp, 0, ',', '.') }}
                                    <small>XP</small>
                                </strong>

                                <div class="podium-base">
                                    <span>2</span>
                                </div>

                            </div>
                        @endif


                        {{-- PERINGKAT 1 --}}
                        @php
                            $first = $users->firstWhere('rank_number', 1);
                        @endphp

                        <div class="podium-item first-place">

                            <div class="champion-crown">
                                <i class="bi bi-crown-fill"></i>
                            </div>

                            <div class="podium-medal">
                                <i class="bi bi-trophy-fill"></i>
                                <span>1</span>
                            </div>

                            <a href="{{ route('panglima.members.show', $first->id) }}"
                               class="podium-avatar">
                                <x-user-avatar :user="$first" size="leaderboard" />
                            </a>

                            <a href="{{ route('panglima.members.show', $first->id) }}"
                               class="podium-name">
                                {{ $first->name }}
                            </a>

                            <span class="podium-rank">
                                {{ $first->pangkat_literasi }}
                            </span>

                            <strong class="podium-xp">
                                {{ number_format($first->total_xp, 0, ',', '.') }}
                                <small>XP</small>
                            </strong>

                            <div class="podium-base">
                                <span>1</span>
                            </div>

                        </div>


                        {{-- PERINGKAT 3 --}}
                        @if($users->firstWhere('rank_number', 3))
                            @php
                                $third = $users->firstWhere('rank_number', 3);
                            @endphp

                            <div class="podium-item third-place">

                                <div class="podium-medal">
                                    <i class="bi bi-award-fill"></i>
                                    <span>3</span>
                                </div>

                                <a href="{{ route('panglima.members.show', $third->id) }}"
                                   class="podium-avatar">
                                    <x-user-avatar :user="$third" size="leaderboard" />
                                </a>

                                <a href="{{ route('panglima.members.show', $third->id) }}"
                                   class="podium-name">
                                    {{ $third->name }}
                                </a>

                                <span class="podium-rank">
                                    {{ $third->pangkat_literasi }}
                                </span>

                                <strong class="podium-xp">
                                    {{ number_format($third->total_xp, 0, ',', '.') }}
                                    <small>XP</small>
                                </strong>

                                <div class="podium-base">
                                    <span>3</span>
                                </div>

                            </div>
                        @endif

                    </div>

                </section>

            @endif


            {{-- DAFTAR PERINGKAT --}}
            @if($users->count() > 3)

                <section class="ranking-list-section">

                    <div class="section-heading">
                        <div>
                            <span class="section-eyebrow">DAFTAR PETUALANG</span>
                            <h2>Peringkat Selanjutnya</h2>
                        </div>

                        <i class="bi bi-list-ol"></i>
                    </div>


                    <div class="ranking-list">

                        @foreach($users->skip(3) as $member)

                            <div class="ranking-row">

                                <div class="ranking-number">
                                    {{ $member->rank_number }}
                                </div>

                                <a href="{{ route('panglima.members.show', $member->id) }}"
                                   class="ranking-avatar">
                                    <x-user-avatar :user="$member" size="leaderboard" />
                                </a>

                                <div class="ranking-member-info">

                                    <a href="{{ route('panglima.members.show', $member->id) }}"
                                       class="ranking-member-name">
                                        {{ $member->name }}
                                    </a>

                                    <span class="ranking-member-rank">
                                        <i class="bi bi-shield-fill"></i>
                                        {{ $member->pangkat_literasi }}
                                    </span>

                                </div>

                                <div class="ranking-xp">
                                    <strong>
                                        {{ number_format($member->total_xp, 0, ',', '.') }}
                                    </strong>
                                    <span>XP</span>
                                </div>

                            </div>

                        @endforeach

                    </div>

                </section>

            @endif

        @endif


        {{-- KEMBALI --}}
        <div class="leaderboard-footer">

            <a href="{{ route('panglima.home') }}">
                <i class="bi bi-arrow-left"></i>
                Kembali ke Beranda
            </a>

            <span>
                Terus bertualang, terus bertumbuh!
            </span>

        </div>

    </div>

</div>

@endsection