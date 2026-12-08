
@extends('layouts.app')

@section('title', 'Arena Kuis - PANGLIMA')

@section('content')

<link rel="stylesheet" href="{{ asset('css/panglima-quiz-list.css') }}">

<main class="quiz-arena-page">
    <div class="container py-3">

        {{-- HERO ARENA --}}
        <section class="quiz-arena-hero mb-4">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="quiz-arena-label">
                        <i class="bi bi-trophy-fill"></i>
                        PANGLIMA QUIZ ARENA
                    </span>

                    <h1>
                        Asah Pengetahuanmu.
                        Raih Prestasi Terbaikmu!
                    </h1>

                    <p>
                        Ikuti berbagai kuis literasi, kumpulkan XP,
                        dan jadilah peserta terbaik PANGLIMA.
                    </p>

                    <div class="quiz-hero-stats">
                        <span><i class="bi bi-lightning-charge-fill"></i> Kumpulkan XP</span>
                        <span><i class="bi bi-award-fill"></i> Raih Prestasi</span>
                        <span><i class="bi bi-trophy-fill"></i> Jadilah Juara</span>
                    </div>
                </div>

                <div class="col-lg-4 text-center">
                    <div class="quiz-hero-trophy">🏆</div>
                    <div class="quiz-hero-stars">⭐ ✨ ⭐</div>
                </div>
            </div>
        </section>

        {{-- JUDUL DAFTAR KUIS --}}
        <div class="quiz-list-heading">
            <div>
                <h2 class="quiz-section-title">Pilih Kuis Favoritmu!</h2>
                <p>Siapkan dirimu dan buktikan kemampuanmu.</p>
            </div>

            <span class="quiz-total">
                <i class="bi bi-collection-fill"></i>
                {{ $quizzes->total() }} Kuis
            </span>
        </div>

        {{-- DAFTAR KUIS --}}
        <div class="row g-3">

            @forelse ($quizzes as $quiz)

                @php
                    $colors = ['purple', 'blue', 'orange', 'green', 'pink'];
                    $color = $colors[$loop->index % count($colors)];

                    // Prioritaskan pengaturan kuis.
                    // Jika kosong, gunakan pengaturan pada Activity.
                    $timeLimitSeconds =
                        $quiz->quizSetting?->time_limit_seconds
                        ?? $quiz->time_limit_seconds;

                    $maxAttempts =
                        $quiz->quizSetting?->max_attempts
                        ?? $quiz->max_attempts;

                    $questionCount = $quiz->quizSetting?->question_limit ?? 0;

                    $maxXp = $quiz->bankQuestions
                        ->where('is_active', true)
                        ->sum('points');

                    $trackNames = [
                        'penjelajah' => 'Penjelajah',
                        'cendekia' => 'Cendekia',
                        'ksatria' => 'Ksatria',
                        'panglima' => 'Panglima',
                    ];

                    $trackName = $trackNames[$quiz->xp_track] ?? 'Umum';

                    $timeLabel = 'Tanpa batas waktu';

                    if ($timeLimitSeconds !== null && $timeLimitSeconds > 0) {
                        if ($timeLimitSeconds >= 60) {
                            $minutes = intdiv($timeLimitSeconds, 60);
                            $seconds = $timeLimitSeconds % 60;

                            $timeLabel = $minutes . ' menit';

                            if ($seconds > 0) {
                                $timeLabel .= ' ' . $seconds . ' detik';
                            }
                        } else {
                            $timeLabel = $timeLimitSeconds . ' detik';
                        }
                    }
                @endphp

                <div class="col-6 col-md-6 col-xl-4">
                    <article class="quiz-card quiz-card-{{ $color }}">

                        <div class="quiz-card-top">
                            <span class="quiz-card-category">
                                {{ $quiz->literacyDomain?->name ?? 'Literasi Umum' }}
                            </span>

                            <span class="quiz-card-icon">
                                <i class="bi bi-patch-question-fill"></i>
                            </span>
                        </div>

                        @if ($quiz->cover)
                            <div class="quiz-card-cover">
                                <img
                                    src="{{ asset('storage/' . $quiz->cover) }}"
                                    alt="{{ $quiz->title }}">
                            </div>
                        @else
                            <div class="quiz-card-illustration">
                                <span>🧠</span>
                                <span class="quiz-card-decoration">✨</span>
                            </div>
                        @endif

                        <div class="quiz-card-body">

                            <div class="quiz-card-level">
                                <i class="bi bi-star-fill"></i>
                                {{ ucfirst($quiz->target_level ?? 'Semua Level') }}
                            </div>

                            <h3>{{ $quiz->title }}</h3>

                            <p class="quiz-card-description">
                                {{ $quiz->description
                                    ? \Illuminate\Support\Str::limit($quiz->description, 100)
                                    : 'Uji pengetahuan dan kemampuan literasimu melalui kuis ini.' }}
                            </p>

                            <div class="quiz-card-info">
                                <div>
                                    <i class="bi bi-question-circle-fill"></i>
                                    <span>{{ $questionCount }} Soal</span>
                                </div>

                                <div>
                                    <i class="bi bi-clock-fill"></i>
                                    <span>{{ $timeLabel }}</span>
                                </div>

                                <div>
                                    <i class="bi bi-arrow-repeat"></i>
                                    <span>
                                        {{ $maxAttempts && $maxAttempts > 0
                                            ? $maxAttempts . ' Kesempatan'
                                            : 'Kesempatan bebas' }}
                                    </span>
                                </div>

                                <div>
                                    <i class="bi bi-lightning-charge-fill"></i>
                                    <span>
                                        MaxXP {{ $trackName }}: {{ number_format($maxXp) }} XP
                                    </span>
                                </div>
                            </div>

                            <div class="quiz-card-actions">

                                <form action="{{ route('panglima.quizzes.start', $quiz->slug) }}"
                                      method="POST"
                                      class="quiz-start-form">
                                    @csrf

                                    <button type="submit" class="quiz-start-button">
                                        MULAI KUIS
                                        <i class="bi bi-arrow-right-circle-fill"></i>
                                    </button>
                                </form>

                                <a href="{{ route('panglima.quizzes.ranking', $quiz->slug) }}"
                                   class="quiz-ranking-button">
                                    <i class="bi bi-trophy-fill"></i>
                                    PERINGKAT
                                </a>

                            </div>
                        </div>
                    </article>
                </div>

            @empty

                <div class="col-12">
                    <div class="quiz-empty">
                        <div>🏆</div>
                        <h3>Belum Ada Kuis Tersedia</h3>
                        <p>Kuis baru akan segera hadir. Tunggu keseruannya!</p>
                    </div>
                </div>

            @endforelse

        </div>

        {{-- PAGINATION --}}
        <div class="quiz-pagination mt-3">
            {{ $quizzes->links() }}
        </div>

    </div>
</main>

@endsection
