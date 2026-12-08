<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#102b4e">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <title>@yield('title', 'PANGLIMA | Petualang Literasi Masyarakat')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('css/panglima-global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/panglima-interactions.css') }}">
    <link rel="stylesheet" href="{{ asset('css/panglima-typography.css') }}">
    <link rel="stylesheet" href="{{ asset('css/panglima-ai-pandu.css') }}">

    @stack('styles')
</head>
<body>

    @auth
        @include('components.main-navigation')
    @endauth

    @yield('content')


    {{-- FOOTER GLOBAL PANGLIMA --}}
    <footer class="panglima-footer">
        <div class="panglima-footer-inner">
            <span class="panglima-footer-copy">
                &copy; {{ date('Y') }} PANGLIMA
                <span class="footer-separator">|</span>
                Disarpus Kabupaten Sumedang
            </span>

            <span class="panglima-footer-credit">
                Created with <i class="bi bi-heart-fill"></i> by
                <strong>Dena Suhernis</strong>
            </span>
        </div>
    </footer>

    @auth
        @unless (request()->routeIs(
            'panglima.books.read',
            'panglima.literary-works.read',
            'panglima.ai-exam.*'
        ))
            @include('components.ai-pandu')
        @endunless
    @endauth

    @auth
        @unless (request()->routeIs(
            'panglima.books.read',
            'panglima.literary-works.read',
            'panglima.ai-exam.*'
        ))
            @include('components.ai-pandu')
        @endunless
    @endauth

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('js/panglima-global.js') }}"></script>
    <script src="{{ asset('js/panglima-interactions.js') }}" defer></script>
    <script src="{{ asset('js/panglima-ai-pandu.js') }}" defer></script>

    @stack('scripts')

</body>
</html>
