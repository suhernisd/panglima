@extends('layouts.app')

@section('title', 'Perpustakaan Digital | PANGLIMA')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/panglima-digital-library.css') }}">
@endpush
@stack('styles')

@section('content')
<div class="dl-page">

    {{-- HEADER --}}
    <header class="dl-header">
        <div class="dl-header-inner">
            <a href="{{ route('panglima.digital-library.landing') }}" class="dl-brand">
                <span class="dl-brand-icon"><i class="bi bi-book-half"></i></span>
                <span>
                    <strong>PERPUSTAKAAN DIGITAL</strong>
                    <small>DISARPUS SUMEDANG</small>
                </span>
            </a>

            <form action="{{ route('panglima.digital-library.landing') }}"
                  method="GET" class="dl-header-search">
                <i class="bi bi-search"></i>
                <input type="search" name="q"
                       value="{{ request('q') }}"
                       placeholder="Cari judul buku, penulis, atau topik...">
                <button type="submit">Cari</button>
            </form>

            <div class="dl-header-actions">
                <a href="#teman-baca" class="dl-ai-shortcut">
                    <i class="bi bi-stars"></i>
                    <span>Teman Baca AI</span>
                </a>

                @auth
                    <a href="{{ route('panglima.home') }}" class="dl-profile">
                        <span class="dl-profile-icon"><i class="bi bi-person"></i></span>
                        <span class="dl-profile-name">{{ auth()->user()->name }}</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="dl-login-button">Masuk</a>
                @endauth
            </div>
        </div>
    </header>

    <div class="dl-layout">

        {{-- SIDEBAR KIRI --}}
        <aside class="dl-sidebar">
            <div class="dl-sidebar-section">
                <div class="dl-sidebar-title">PERPUSTAKAAN</div>

                <a href="{{ route('panglima.digital-library.landing') }}"
                   class="dl-side-link active">
                    <i class="bi bi-grid"></i>
                    <span>Jelajahi Buku</span>
                </a>

                @auth
                    <a href="{{ route('panglima.home') }}" class="dl-side-link">
                        <i class="bi bi-bookmark"></i>
                        <span>Buku Saya</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="dl-side-link">
                        <i class="bi bi-bookmark"></i>
                        <span>Buku Saya</span>
                    </a>
                @endauth

                <a href="#koleksi-terbaru" class="dl-side-link">
                    <i class="bi bi-clock-history"></i>
                    <span>Buku Terbaru</span>
                </a>

                <a href="#teman-baca" class="dl-side-link">
                    <i class="bi bi-stars"></i>
                    <span>Teman Baca AI</span>
                </a>
            </div>

            <div class="dl-sidebar-section">
                <div class="dl-sidebar-title">KATEGORI BUKU</div>

                @forelse($categories as $category)
                    <a href="#kategori-{{ $category->id }}" class="dl-side-link">
                        <i class="bi {{ $category->icon ?: 'bi-book' }}"></i>
                        <span>{{ $category->name }}</span>
                        <small>{{ $category->books_count }}</small>
                    </a>
                @empty
                    <p class="dl-sidebar-empty">
                        Kategori belum tersedia.
                    </p>
                @endforelse
            </div>

            <div class="dl-sidebar-section">
                <div class="dl-sidebar-title">SUMBER KOLEKSI</div>

                <div class="dl-source-link">
                    <i class="bi bi-building"></i>
                    <span>Koleksi Pemda</span>
                </div>

                <div class="dl-source-link">
                    <i class="bi bi-pen"></i>
                    <span>Karya Anggota</span>
                </div>
            </div>

            <div class="dl-sidebar-note">
                <i class="bi bi-lightbulb"></i>
                <strong>Terus tumbuh dengan membaca.</strong>
                <p>Temukan pengetahuan baru dari setiap halaman buku.</p>
            </div>
        </aside>

        {{-- KONTEN UTAMA --}}

        <main class="dl-main">

            <div class="dl-page-heading">
                <div>
                    <div class="dl-breadcrumb">
                        PANGLIMA <i class="bi bi-chevron-right"></i> Perpustakaan
                    </div>
                    <h1>Jelajahi Buku</h1>
                    <p>Temukan bacaan menarik dan mulailah petualangan literasimu.</p>
                </div>
            </div>

            {{-- PENCARIAN MOBILE --}}
            <form action="{{ route('panglima.digital-library.landing') }}"
                method="GET" class="dl-mobile-search">
                <i class="bi bi-search"></i>
                <input type="search" name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari buku atau penulis...">
                <button type="submit"><i class="bi bi-arrow-right"></i></button>
            </form>

            {{-- RAK BUKU TERBARU --}}
            <section class="dl-shelf-section" id="koleksi-terbaru">
                <div class="dl-shelf-heading">
                    <div>
                        <span class="dl-shelf-label">KOLEKSI DIGITAL</span>
                        {{-- <h2>Buku Terbaru</h2> 
                        <p>Buku-buku terbaru yang tersedia di perpustakaan.</p>--}}
                    </div>

                    @if($latestBooks->count() > 4)
                        <div class="dl-shelf-arrows">
                            <button type="button" data-shelf-prev="shelf-latest"
                                    aria-label="Buku sebelumnya">
                                <i class="bi bi-chevron-left"></i>
                            </button>
                            <button type="button" data-shelf-next="shelf-latest"
                                    aria-label="Buku berikutnya">
                                <i class="bi bi-chevron-right"></i>
                            </button>
                        </div>
                    @endif
                </div>

                @if($latestBooks->isNotEmpty())
                    <div class="dl-book-shelf" id="shelf-latest">
                        @foreach($latestBooks as $book)
                            @php
                                $authors = $book->authors->pluck('name')->implode(', ');
                                $coverUrl = $book->cover_path
                                    ? \Illuminate\Support\Facades\Storage::url($book->cover_path)
                                    : null;
                            @endphp

                        <article class="dl-shelf-book">
                            <a href="{{ route('panglima.digital-library.show', $book->slug) }}"
                            class="dl-book-detail-link">

                                <div class="dl-shelf-cover">
                                    @if($coverUrl)
                                        <img src="{{ $coverUrl }}"
                                            alt="Sampul {{ $book->title }}">
                                    @else
                                        <div class="dl-shelf-cover-placeholder">
                                            <i class="bi bi-book-half"></i>
                                            <span>PANGLIMA</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="dl-shelf-book-info">
                                    <span class="dl-shelf-category">
                                        {{ $book->category->name ?? 'Koleksi Umum' }}
                                    </span>
                                    <h3>{{ $book->title }}</h3>
                                    <p>{{ $authors ?: 'Penulis belum dicantumkan' }}</p>
                                </div>

                            </a>
                        </article>


                        @endforeach
                    </div>
                @else
                    <div class="dl-shelf-empty">
                        <i class="bi bi-bookshelf"></i>
                        <div>
                            <strong>Belum ada buku digital</strong>
                            <p>Buku yang sudah diterbitkan akan muncul berjajar di rak ini.</p>
                        </div>
                    </div>
                @endif
            </section>

            {{-- RAK KATEGORI --}}
            @foreach($categories as $category)
                @if($category->published_books_count ?? $category->books_count)
                    <section class="dl-shelf-section">
                        <div class="dl-shelf-heading">
                            <div>
                                <span class="dl-shelf-label">KATEGORI BACAAN</span>
                                <h2>
                                    <i class="bi {{ $category->icon ?: 'bi-book' }}"></i>
                                    {{ $category->name }}
                                </h2>
                                <p>{{ $category->description ?: 'Jelajahi buku dalam kategori ini.' }}</p>
                            </div>
                        </div>

                        <div class="dl-category-shelf-note">
                            Koleksi kategori ini akan ditampilkan setelah rak buku per kategori diaktifkan.
                        </div>
                    </section>
                @endif
            @endforeach

        </main>


        {{-- SIDEBAR KANAN --}}
        <aside class="dl-rightbar">

            <section class="dl-right-card dl-my-books">
                <div class="dl-right-card-heading">
                    <h3>Buku Saya</h3>
                    <i class="bi bi-bookmark-star"></i>
                </div>

                <div class="dl-right-empty">
                    <i class="bi bi-book"></i>
                    <p>Buku yang sedang kamu pinjam akan tampil di sini.</p>
                </div>

                @auth
                    <a href="{{ route('panglima.home') }}" class="dl-right-link">
                        Lihat buku saya <i class="bi bi-arrow-right"></i>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="dl-right-link">
                        Masuk untuk meminjam <i class="bi bi-arrow-right"></i>
                    </a>
                @endauth
            </section>

            <section class="dl-right-card dl-ai-card" id="teman-baca">
                <div class="dl-ai-card-icon">
                    <i class="bi bi-stars"></i>
                </div>

                <span class="dl-ai-label">ASISTEN LITERASI</span>
                <h3>Teman Baca AI</h3>
                <p>
                    Teman berdiskusi untuk memahami isi buku, menjelaskan
                    istilah, dan menemukan wawasan baru.
                </p>

                <span class="dl-ai-status">
                    <i class="bi bi-clock"></i> Segera hadir
                </span>
            </section>

            <section class="dl-right-card dl-reading-tip">
                <div class="dl-right-card-heading">
                    <h3>Catatan Literasi</h3>
                    <i class="bi bi-lightbulb"></i>
                </div>
                <p>
                    Membaca bukan sekadar menyelesaikan halaman,
                    tetapi membuka kesempatan untuk memahami dunia
                    dari sudut pandang yang berbeda.
                </p>
            </section>

        </aside>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/panglima-digital-library.js') }}"></script>
@endpush