
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Portal Admin PANGLIMA')</title>
    
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
        <link rel="stylesheet" href="{{ asset('css/panglima-global.css') }}">
    @endpush

    @stack('styles')
</head>
<body class="admin-body">

    <div class="admin-layout">

        <aside class="admin-sidebar">
            <div class="admin-brand">
                <div class="admin-brand-logo">P</div>
                <div>
                    <strong>PANGLIMA</strong>
                    <small>ADMIN PORTAL</small>
                </div>
            </div>

            <nav class="admin-navigation">
                <a href="{{ route('admin.dashboard') }}"
                   class="admin-nav-link active">
                    <span>▦</span>
                    Dashboard
                </a>

                <div class="admin-nav-label">PENGELOLAAN</div>

                <div class="admin-nav-placeholder">
                    Menu modul akan ditampilkan dari database.
                </div>
            </nav>

            <div class="admin-sidebar-footer">
                <span>Portal Admin</span>
                <small>Petualang Literasi Masyarakat</small>
            </div>
        </aside>

        <main class="admin-main">

            <header class="admin-header">
                <div>
                    <h2>@yield('page-heading', 'Dashboard')</h2>
                    <p>Panel Pengelolaan PANGLIMA</p>
                </div>

                <div class="admin-header-actions">
                    <span class="admin-user-name">
                        {{ auth()->user()->name }}
                    </span>

                    <a href="{{ route('panglima.home') }}">
                        Beranda Anggota
                    </a>
                </div>
            </header>

            <section class="admin-content">
                @yield('content')
            </section>

        </main>

    </div>

    @stack('scripts')
</body>
</html>
