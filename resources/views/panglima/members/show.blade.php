
@extends('layouts.app')

@section('title', 'Profil Anggota | PANGLIMA')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/panglima-profile.css') }}">
@endpush

@section('content')

@php
    $myPosts = collect();
    $myWorks = collect();
    $booksRead = collect();
    $favoriteBooks = collect();
    $savedBooks = collect();

    $statusNames = [
        'penjelajah' => 'Penjelajah',
        'cendekia' => 'Cendekia',
        'ksatria' => 'Ksatria',
        'panglima' => 'Panglima',
    ];

    $firstName = explode(' ', trim($user->name))[0];
@endphp

<div class="profile-dashboard">

    {{-- HEADER PROFIL ANGGOTA --}}
    <section class="profile-hero">
        <div class="profile-hero-decoration decoration-one"></div>
        <div class="profile-hero-decoration decoration-two"></div>

        <div class="profile-hero-content">

            <div class="profile-avatar-wrapper">
                <div class="profile-avatar-large">
                    <x-user-avatar
                        :user="$user"
                        size="md"
                        class="profile-avatar-photo"
                    />
                </div>
            </div>

            <div class="profile-identity">

                <div class="profile-current-status">
                    <i class="bi {{ $currentStatus?->icon ?? 'bi-compass-fill' }}"></i>
                    <span>
                        {{ $currentStatus
                            ? ($statusNames[$currentStatus->track] ?? ucfirst($currentStatus->track))
                            : 'Calon Penjelajah'
                        }}
                    </span>
                </div>

                <h1>{{ $user->name }}</h1>

                <div class="profile-identity-tags">
                    <span>
                        <i class="bi bi-calendar3"></i>
                        Bergabung
                        {{ $user->created_at?->translatedFormat('M Y') ?? '-' }}
                    </span>
                </div>

            </div>

            <div class="profile-hero-stats">

                <div class="hero-stat-item">
                    <strong>{{ number_format($totalXp) }}</strong>
                    <span>
                        <i class="bi bi-lightning-charge-fill"></i>
                        Total XP
                    </span>
                </div>

                <div class="hero-stat-item">
                    <strong>{{ $statuses->where('track', '!=', null)->count() }}</strong>
                    <span>
                        <i class="bi bi-award-fill"></i>
                        Jalur Literasi
                    </span>
                </div>

            </div>

        </div>
    </section>


    {{-- AREA UTAMA --}}
    <div class="profile-content-grid">

        {{-- SIDEBAR --}}
        <aside class="profile-sidebar">

            {{-- STATUS ANGGOTA --}}
            <section class="profile-side-card">

                <div class="profile-side-heading">
                    <h3>
                        <i class="bi bi-award"></i>
                        Status Anggota
                    </h3>
                </div>

                <div class="profile-status-list">

                    @foreach ($statuses as $index => $status)

                        @php
                            $isUnlocked = $unlockedIndex !== false
                                && $index <= $unlockedIndex;

                            $isNext = ($xpProgress['next_status'] ?? null)
                                === $status->track;

                            $progress = $isUnlocked
                                ? 100
                                : ($isNext
                                    ? ($xpProgress['progress_percent'] ?? 0)
                                    : 0);

                            $statusName = $statusNames[$status->track]
                                ?? ucfirst($status->track);
                        @endphp

                        <div class="profile-status-item
                            {{ $isUnlocked ? 'is-unlocked' : 'is-locked' }}">

                            <div class="profile-status-icon {{ $status->color }}">
                                <i class="bi {{ $status->icon }}"></i>
                            </div>

                            <div class="profile-status-info">

                                <div class="profile-status-title">
                                    <strong>{{ $statusName }}</strong>

                                    @if ($isUnlocked)
                                        <i class="bi bi-check-circle-fill"></i>
                                    @elseif ($isNext)
                                        <span class="status-next-label">
                                            Berikutnya
                                        </span>
                                    @else
                                        <i class="bi bi-lock-fill"></i>
                                    @endif
                                </div>

                                <span>
                                    {{ number_format($xpTracks[$status->track] ?? 0) }}
                                    XP
                                </span>

                                <div class="profile-status-progress">
                                    <div style="width: {{ $progress }}%"></div>
                                </div>

                            </div>
                        </div>

                    @endforeach

                </div>

                <p class="profile-side-note">
                    <i class="bi bi-info-circle"></i>
                    XP setiap jalur dihitung secara terpisah.
                </p>

            </section>


            {{-- INFORMASI ANGGOTA --}}
            <section class="profile-side-card">

                <div class="profile-side-heading">
                    <h3>
                        <i class="bi bi-person-vcard"></i>
                        Tentang Anggota
                    </h3>
                </div>

                <div class="profile-side-empty">
                    <i class="bi bi-book-half"></i>
                    <p>
                        Anggota komunitas Petualang Literasi Masyarakat.
                    </p>
                </div>

            </section>

        </aside>


        {{-- KOLOM KANAN --}}
        <main class="profile-timeline">

            {{-- IDENTITAS --}}
            <section class="profile-create-post">

                <div class="profile-timeline-heading">
                    <h2>Profil Anggota</h2>
                    <span>
                        Mengenal lebih dekat anggota komunitas PANGLIMA
                    </span>
                </div>

                <div class="create-post-input">

                    <x-user-avatar
                        :user="$user"
                        size="sm"
                        class="create-post-avatar"
                    />

                    <div class="create-post-placeholder">
                        {{ $user->name }}
                    </div>

                </div>

                <p class="profile-feature-hint">
                    Halaman ini menampilkan informasi publik anggota
                    PANGLIMA.
                </p>

            </section>


            {{-- POSTINGAN --}}
            <section class="profile-post-section">

                <div class="profile-timeline-heading">
                    <div>
                        <h2>Postingan Anggota</h2>
                        <span>
                            Cerita dan aktivitas yang dibagikan
                        </span>
                    </div>

                    <i class="bi bi-newspaper"></i>
                </div>

                <div class="profile-timeline-empty">

                    <div class="timeline-empty-icon">
                        <i class="bi bi-chat-square-heart"></i>
                    </div>

                    <h3>Belum ada postingan yang ditampilkan</h3>

                    <p>
                        Aktivitas komunitas anggota akan ditampilkan
                        di bagian ini.
                    </p>

                </div>

            </section>


            {{-- KARYA --}}
            <section class="profile-collection" id="karya-anggota">

                <div class="collection-heading">
                    <h3>
                        <i class="bi bi-palette-fill"></i>
                        Karya Literasi
                    </h3>
                </div>

                <div class="profile-empty-state">
                    <i class="bi bi-pencil-square"></i>

                    <strong>Belum ada karya yang ditampilkan</strong>

                    <p>
                        Karya literasi anggota akan muncul di bagian ini.
                    </p>
                </div>

            </section>


            {{-- KOLEKSI BUKU --}}
            <section class="profile-collection">

                <div class="collection-heading">
                    <h3>
                        <i class="bi bi-bookshelf"></i>
                        Aktivitas Membaca
                    </h3>
                </div>

                <div class="profile-empty-state">
                    <i class="bi bi-book-half"></i>

                    <strong>Belum ada aktivitas membaca yang ditampilkan</strong>

                    <p>
                        Koleksi dan aktivitas membaca anggota akan
                        ditampilkan di sini.
                    </p>
                </div>

            </section>

        </main>

    </div>


    {{-- FOOTER --}}
    <footer class="profile-dashboard-footer">
        <strong>PANGLIMA</strong>
        <span>Petualang Literasi Masyarakat</span>
        <p>
            © {{ date('Y') }}
            Dinas Arsip dan Perpustakaan Kabupaten Sumedang
        </p>
    </footer>

</div>

@endsection
