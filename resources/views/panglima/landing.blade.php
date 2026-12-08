
@extends('layouts.app')

@section('title', 'PANGLIMA | Petualang Literasi Masyarakat')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/panglima-landing.css') }}">
@endpush

@section('content')
<div class="landing-page">

    {{-- NAVBAR --}}
    <header class="landing-navbar">
        <div class="landing-container navbar-inner">

            <a href="{{ url('/panglima') }}" class="landing-brand">
                <span class="brand-mark">
                    <i class="bi bi-compass-fill"></i>
                </span>
                <span class="brand-text">
                    <strong>PANGLIMA</strong>
                    <small>Petualang Literasi Masyarakat</small>
                </span>
            </a>

            <button class="landing-menu-toggle" id="landingMenuToggle"
                    type="button" aria-label="Buka navigasi" aria-expanded="false">
                <i class="bi bi-list"></i>
            </button>

            <nav class="landing-nav" id="landingNav">
                <a href="#beranda">Beranda</a>
                <a href="#tentang">Tentang</a>
                <a href="#fitur">Fitur</a>
                <a href="#status">Status Literasi</a>

                <div class="navbar-auth">
                    @auth
                        <a href="{{ route('panglima.home') }}" class="btn btn-gold">
                            Masuk ke Beranda <i class="bi bi-arrow-right"></i>
                        </a>
                    @else
                        <a href="{{ url('/panglima/login') }}" class="login-link">
                            Masuk
                        </a>
                        <a href="{{ url('/panglima/daftar') }}" class="btn btn-gold">
                            Daftar Sekarang
                        </a>
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    {{-- HERO --}}
    <main>
        <section class="landing-hero" id="beranda">
            <div class="landing-container hero-grid">

                <div class="hero-content">
                    <span class="hero-label">
                        <i class="bi bi-stars"></i>
                        PETUALANG LITERASI MASYARAKAT
                    </span>

                    <h1>
                        Jelajahi Pengetahuan,
                        <span>Bangun Masa Depan.</span>
                    </h1>

                    <p>
                        Jadikan literasi sebagai petualangan yang menyenangkan.
                        Temukan pengetahuan baru, selesaikan tantangan,
                        baca buku, dan tumbuh bersama komunitas PANGLIMA.
                    </p>

                    <div class="hero-actions">
                        @auth
                            <a href="{{ route('panglima.home') }}" class="btn btn-gold btn-large">
                                Mulai Petualangan
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        @else
                            <a href="{{ url('/panglima/login') }}" class="btn btn-gold btn-large">
                                Mulai Petualangan
                                <i class="bi bi-arrow-right"></i>
                            </a>
                            <a href="#tentang" class="btn btn-outline-light btn-large">
                                Kenali PANGLIMA
                            </a>
                        @endauth
                    </div>

                    <div class="hero-note">
                        <i class="bi bi-book-half"></i>
                        <span>Belajar · Membaca · Berkarya · Berbagi</span>
                    </div>
                </div>

                {{-- ILUSTRASI HERO --}}
                <div class="hero-visual">
                    <div class="hero-circle circle-one"></div>
                    <div class="hero-circle circle-two"></div>

                    <div class="hero-orbit orbit-one">
                        <span><i class="bi bi-lightbulb-fill"></i></span>
                    </div>

                    <div class="hero-orbit orbit-two">
                        <span><i class="bi bi-stars"></i></span>
                    </div>

                    <div class="hero-book">
                        <div class="book-glow"></div>
                        <i class="bi bi-book-half"></i>
                    </div>

                    <div class="floating-card floating-card-top">
                        <span class="floating-icon blue-icon">
                            <i class="bi bi-compass-fill"></i>
                        </span>
                        <div>
                            <strong>Jadi Penjelajah</strong>
                            <small>Mulai langkah pertamamu</small>
                        </div>
                    </div>

                    <div class="floating-card floating-card-bottom">
                        <span class="floating-icon gold-icon">
                            <i class="bi bi-lightning-charge-fill"></i>
                        </span>
                        <div>
                            <strong>Kumpulkan XP</strong>
                            <small>Terus tumbuh dan berkembang</small>
                        </div>
                    </div>

                    <div class="hero-decoration decoration-one">
                        <i class="bi bi-stars"></i>
                    </div>
                    <div class="hero-decoration decoration-two">
                        <i class="bi bi-stars"></i>
                    </div>
                </div>

            </div>

            <div class="hero-bottom-wave"></div>
        </section>

        {{-- IDENTITAS SINGKAT --}}
        <section class="intro-strip">
            <div class="landing-container intro-grid">
                <div class="intro-item">
                    <i class="bi bi-book-half"></i>
                    <div>
                        <strong>Gemar Membaca</strong>
                        <span>Bangun kebiasaan literasi</span>
                    </div>
                </div>

                <div class="intro-item">
                    <i class="bi bi-controller"></i>
                    <div>
                        <strong>Belajar Interaktif</strong>
                        <span>Jelajahi tantangan seru</span>
                    </div>
                </div>

                <div class="intro-item">
                    <i class="bi bi-people"></i>
                    <div>
                        <strong>Tumbuh Bersama</strong>
                        <span>Berbagi dengan komunitas</span>
                    </div>
                </div>
            </div>
        </section>

        {{-- TENTANG --}}
        <section class="landing-section about-section" id="tentang">
            <div class="landing-container about-grid">

                <div class="about-visual">
                    <div class="about-main-card">
                        <span class="about-icon">
                            <i class="bi bi-compass-fill"></i>
                        </span>
                        <span class="about-small-label">PETUALANG LITERASI</span>
                        <h3>Setiap langkah adalah perjalanan menuju pengetahuan.</h3>
                        <div class="about-decoration">
                            <i class="bi bi-stars"></i>
                            <i class="bi bi-book-half"></i>
                        </div>
                    </div>
                    <div class="about-small-card">
                        <i class="bi bi-lightbulb-fill"></i>
                        <span>Temukan potensimu!</span>
                    </div>
                </div>

                <div class="about-content">
                    <span class="section-label">MENGENAL PANGLIMA</span>
                    <h2>
                        Bukan Sekadar Membaca,
                        <span>Ini Petualangan Literasi.</span>
                    </h2>

                    <p>
                        PANGLIMA atau Petualang Literasi Masyarakat merupakan
                        ruang digital untuk mengembangkan budaya literasi
                        melalui pengalaman belajar yang interaktif,
                        kreatif, dan menyenangkan.
                    </p>

                    <p>
                        Setiap anggota dapat menjelajahi bacaan, mengikuti
                        tantangan, mengembangkan karya, serta berbagi
                        pengetahuan bersama masyarakat.
                    </p>

                    <a href="#fitur" class="section-link">
                        Jelajahi fitur PANGLIMA
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

            </div>
        </section>

        {{-- FITUR --}}
        <section class="landing-section feature-section" id="fitur">
            <div class="landing-container">

                <div class="section-heading-center">
                    <span class="section-label">RUANG PETUALANGAN</span>
                    <h2>Temukan Pengalaman Literasi Baru</h2>
                    <p>
                        Beragam ruang untuk belajar, membaca, berkarya,
                        dan tumbuh bersama.
                    </p>
                </div>

                <div class="feature-grid">

                    <article class="feature-card feature-blue">
                        <span class="feature-icon">
                            <i class="bi bi-controller"></i>
                        </span>
                        <h3>Game Literasi</h3>
                        <p>
                            Ikuti permainan dan tantangan interaktif
                            untuk mengasah pengetahuan.
                        </p>
                        <span class="feature-number">01</span>
                    </article>

                    <article class="feature-card feature-gold">
                        <span class="feature-icon">
                            <i class="bi bi-book-half"></i>
                        </span>
                        <h3>Perpustakaan Digital</h3>
                        <p>
                            Temukan dan baca berbagai koleksi buku
                            digital dalam satu ruang.
                        </p>
                        <span class="feature-number">02</span>
                    </article>

                    <article class="feature-card feature-green">
                        <span class="feature-icon">
                            <i class="bi bi-people"></i>
                        </span>
                        <h3>Komunitas</h3>
                        <p>
                            Bagikan pengalaman, cerita, foto,
                            dan aktivitas literasimu.
                        </p>
                        <span class="feature-number">03</span>
                    </article>

                    <article class="feature-card feature-purple">
                        <span class="feature-icon">
                            <i class="bi bi-chat-square-text"></i>
                        </span>
                        <h3>Forum Diskusi</h3>
                        <p>
                            Bertukar gagasan dan berdiskusi
                            bersama sesama petualang.
                        </p>
                        <span class="feature-number">04</span>
                    </article>

                    <article class="feature-card feature-orange">
                        <span class="feature-icon">
                            <i class="bi bi-palette"></i>
                        </span>
                        <h3>Galeri Karya</h3>
                        <p>
                            Tampilkan karya dan kontribusi
                            untuk menginspirasi masyarakat.
                        </p>
                        <span class="feature-number">05</span>
                    </article>

                    <article class="feature-card feature-cyan">
                        <span class="feature-icon">
                            <i class="bi bi-robot"></i>
                        </span>
                        <h3>Teman Baca AI</h3>
                        <p>
                            Temukan teman untuk membantu memahami
                            bacaan dan mendapatkan rekomendasi buku.
                        </p>
                        <span class="feature-number">06</span>
                    </article>

                </div>
            </div>
        </section>

        {{-- STATUS LITERASI --}}
        <section class="landing-section status-section" id="status">
            <div class="landing-container">

                <div class="section-heading-center">
                    <span class="section-label">TINGKATKAN DIRIMU</span>
                    <h2>Empat Status, Satu Perjalanan</h2>
                    <p>
                        Kembangkan kemampuan literasi dan raih status
                        melalui perjalanan serta pengalamanmu.
                    </p>
                </div>

                <div class="landing-status-grid">

                    <article class="landing-status status-blue">
                        <span class="status-order">STATUS 01</span>
                        <div class="status-symbol">
                            <i class="bi bi-compass-fill"></i>
                        </div>
                        <h3>Penjelajah</h3>
                        <p>Menemukan dan mengakses informasi.</p>
                    </article>

                    <article class="landing-status status-green">
                        <span class="status-order">STATUS 02</span>
                        <div class="status-symbol">
                            <i class="bi bi-book-half"></i>
                        </div>
                        <h3>Cendekia</h3>
                        <p>Memahami dan mengolah pengetahuan.</p>
                    </article>

                    <article class="landing-status status-purple">
                        <span class="status-order">STATUS 03</span>
                        <div class="status-symbol">
                            <i class="bi bi-lightbulb-fill"></i>
                        </div>
                        <h3>Ksatria</h3>
                        <p>Berkarya dan mengembangkan gagasan.</p>
                    </article>

                    <article class="landing-status status-gold">
                        <span class="status-order">STATUS 04</span>
                        <div class="status-symbol">
                            <i class="bi bi-shield-fill-check"></i>
                        </div>
                        <h3>Panglima</h3>
                        <p>Memberi dampak bagi masyarakat.</p>
                    </article>

                </div>
            </div>
        </section>

        {{-- AJAKAN BERGABUNG --}}
        <section class="join-section">
            <div class="landing-container">
                <div class="join-card">
                    <div class="join-decoration">
                        <i class="bi bi-stars"></i>
                        <i class="bi bi-book-half"></i>
                    </div>

                    <span class="section-label">SAATNYA MEMULAI</span>
                    <h2>Petualangan Literasimu Dimulai di Sini.</h2>
                    <p>
                        Bergabunglah bersama PANGLIMA.
                        Jelajahi pengetahuan, kembangkan kemampuan,
                        dan jadilah bagian dari masyarakat yang literat.
                    </p>

                    @auth
                        <a href="{{ route('panglima.home') }}" class="btn btn-gold btn-large">
                            Masuk ke Beranda
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    @else
                        <a href="{{ url('/panglima/daftar') }}" class="btn btn-gold btn-large">
                            Daftar Menjadi Anggota
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    @endauth
                </div>
            </div>
        </section>
    </main>

    {{-- FOOTER --}}
    <footer class="landing-footer">
        <div class="landing-container footer-main">

            <div class="footer-brand">
                <a href="{{ url('/panglima') }}" class="landing-brand">
                    <span class="brand-mark">
                        <i class="bi bi-compass-fill"></i>
                    </span>
                    <span class="brand-text">
                        <strong>PANGLIMA</strong>
                        <small>Petualang Literasi Masyarakat</small>
                    </span>
                </a>

                <p>
                    Ruang digital untuk menjelajahi pengetahuan,
                    mengembangkan kreativitas, dan membangun budaya literasi.
                </p>
            </div>

            <div class="footer-info">
                <h4>Jelajahi</h4>
                <a href="#tentang">Tentang PANGLIMA</a>
                <a href="#fitur">Fitur</a>
                <a href="#status">Status Literasi</a>
            </div>

            <div class="footer-info">
                <h4>Akun</h4>
                @auth
                    <a href="{{ route('panglima.home') }}">Beranda Anggota</a>
                @else
                    <a href="{{ url('/panglima/login') }}">Login</a>
                    <a href="{{ url('/panglima/daftar') }}">Daftar Anggota</a>
                @endauth
            </div>

            <div class="footer-info">
                <h4>Pengelola</h4>
                <strong>Dinas Arsip dan Perpustakaan</strong>
                <span>Kabupaten Sumedang</span>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="landing-container">
                © {{ date('Y') }} PANGLIMA · Dinas Arsip dan Perpustakaan Kabupaten Sumedang
            </div>
        </div>
    </footer>

</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/panglima-landing.js') }}"></script>
@endpush
