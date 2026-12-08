{{-- =====================================================
     HEADER GLOBAL PANGLIMA
===================================================== --}}
<header class="top-header">

    <a class="top-header-brand" href="{{ route('panglima.home') }}">
        <span class="brand-mark">
            <i class="bi bi-shield-fill-check"></i>
        </span>
        <span class="brand-text">
            <strong>PANGLIMA</strong>
            <small>Petualang Literasi Masyarakat</small>
        </span>
    </a>

    <nav class="top-header-nav" aria-label="Navigasi cepat">
        <a href="{{ route('panglima.home') }}" class="top-nav-item" title="Beranda">
            <i class="bi bi-house-door-fill"></i>
        </a>
        <a href="{{ route('panglima.digital-library.landing') }}" class="top-nav-item" title="Perpustakaan">
            <i class="bi bi-book-half"></i>
        </a>
        <a href="{{ route('panglima.games.index') }}"
        class="top-nav-item {{ request()->routeIs('panglima.games.*') ? 'active' : '' }}"
        title="Game Literasi">
            <i class="bi bi-controller"></i>
        </a>
        <a href="{{ route('panglima.forums.index') }}" class="top-nav-item" title="Forum">
            <i class="bi bi-chat-square-text"></i>
        </a>
        <a href="{{ route('panglima.forums.index') }}" class="top-nav-item" title="Komunitas">
            <i class="bi bi-people"></i>
        </a>
    </nav>

    <div class="top-header-actions">
        <button class="icon-button" type="button" aria-label="Pencarian">
            <i class="bi bi-search"></i>
        </button>

        <button class="icon-button" type="button" aria-label="Notifikasi">
            <i class="bi bi-bell"></i>
        </button>


        <div class="header-account dropdown">
            <button
                type="button"
                class="account-menu-toggle"
                id="accountMenuToggle"
                aria-label="Menu akun"
                aria-expanded="false"
                aria-controls="accountDropdown">

                <x-user-avatar size="sm" />
                <i class="bi bi-chevron-down"></i>
            </button>

            <div class="account-dropdown" id="accountDropdown">

                <a href="{{ route('profile.show') }}" class="account-dropdown-item">
                    <i class="bi bi-person"></i>
                    <span>Profil</span>
                </a>

                @if(auth()->user()->hasPermissionTo('admin.access'))
                    <a href="{{ route('admin.dashboard') }}" class="account-dropdown-item">
                        <i class="bi bi-speedometer2"></i>
                        <span>Portal Admin</span>
                    </a>
                @endif

                <div class="account-dropdown-divider"></div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="account-dropdown-item logout">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Keluar</span>
                    </button>
                </form>

            </div>
        </div>


        <button
            type="button"
            id="menuToggle"
            class="menu-toggle"
            aria-label="Buka menu"
            aria-expanded="false"
            aria-controls="leftSidebar">
            <i class="bi bi-list"></i>
        </button>
    </div>
</header>


{{-- =====================================================
     OVERLAY SIDEBAR
===================================================== --}}
<div class="sidebar-overlay" id="sidebarOverlay"></div>


{{-- =====================================================
     LEFT SIDEBAR GLOBAL
===================================================== --}}
<aside class="left-sidebar global-sidebar" id="leftSidebar">

    <nav class="main-nav" aria-label="Navigasi utama">

        <a class="nav-link {{ request()->routeIs('panglima.home') ? 'active' : '' }}"
           href="{{ route('panglima.home') }}">
            <i class="bi bi-house-door-fill"></i>
            <span>Beranda</span>
        </a>

        <a class="nav-link {{ request()->routeIs('panglima.literacy-journey') ? 'active' : '' }}"
        href="{{ route('panglima.literacy-journey') }}">
            <i class="bi bi-compass"></i>
            <span>Jelajah Literasi</span>
        </a>

        <a class="nav-link {{ request()->routeIs('panglima.games.*') ? 'active' : '' }}"
        href="{{ route('panglima.games.index') }}">
            <i class="bi bi-controller"></i>
            <span>Game Literasi</span>
        </a>

        <a class="nav-link" href="{{ route('panglima.quizzes.index') }}">
            <i class="bi bi-patch-check"></i>
            <span>Kuis</span>
        </a>

        <a class="nav-link" href="{{ route('panglima.literary-works.gallery') }}">
            <i class="bi bi-palette"></i>
            <span>Galeri Karya</span>
        </a>

        <a class="nav-link" href="{{ route('panglima.forums.index') }}">
            <i class="bi bi-people"></i>
            <span>Komunitas</span>
        </a>

        <a class="nav-link" href="{{ route('panglima.forums.index') }}">
            <i class="bi bi-chat-square-text"></i>
            <span>Forum Diskusi</span>
        </a>

        <a class="nav-link" href="{{ route('panglima.leaderboard') }}">
            <i class="bi bi-trophy"></i>
            <span>Papan Peringkat</span>
        </a>

        <a class="nav-link" href="{{ route('panglima.digital-library.landing') }}">
            <i class="bi bi-book-half"></i>
            <span>Perpustakaan Digital</span>
        </a>

        <a class="nav-link {{ request()->routeIs('panglima.contributions.*') ? 'active' : '' }}"
        href="{{ route('panglima.contributions.index') }}">
            <i class="bi bi-hand-thumbs-up"></i>
            <span>Kontribusi Literasi</span>
        </a>

        <a class="nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}"
        href="{{ route('profile.edit') }}">
            <i class="bi bi-gear"></i>
            <span>Pengaturan Akun</span>
        </a>

    </nav>


    {{-- KARTU STATUS LITERASI --}}
    <div class="sidebar-level-card level-blue">
        <div class="sidebar-card-heading">
            <span class="eyebrow">STATUS LITERASI</span>
            <i class="bi bi-stars"></i>
        </div>

        <div class="level-identity">
            <span class="mini-level-icon blue">
                <i class="bi bi-compass-fill"></i>
            </span>

            <div>
                <strong>Penjelajah</strong>
                <small>Awali perjalanan literasimu</small>
            </div>
        </div>

        <p class="sidebar-note">
            Selesaikan aktivitas literasi untuk membuka status berikutnya.
        </p>
    </div>


    {{-- FOOTER SIDEBAR --}}
    <div class="sidebar-footer">
        <i class="bi bi-book-half"></i>
        <span>Disarpus Kabupaten Sumedang</span>
        <small>Platform Pengembangan Literasi</small>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-link">
                <i class="bi bi-box-arrow-right"></i>
                Keluar
            </button>
        </form>
    </div>

</aside>
