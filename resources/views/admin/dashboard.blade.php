
@extends('layouts.app')

@section('title', 'Dashboard Admin | PANGLIMA')

@section('content')
<main class="admin-dashboard">
    <div class="admin-container admin-layout">

        @include('components.admin-navigation')

        <div class="admin-content">

            {{-- HEADER --}}
            <div class="admin-heading">
                <div>
                    <span class="admin-eyebrow">PANEL PENGELOLAAN</span>
                    <h1>Dashboard Admin</h1>
                    <p>Kelola seluruh aktivitas dan layanan PANGLIMA dari satu tempat.</p>
                </div>

                <div class="admin-heading-icon">
                    <i class="bi bi-speedometer2"></i>
                </div>
            </div>

            {{-- WELCOME --}}
            <section class="admin-welcome">
                <div>
                    <span>PORTAL ADMIN PANGLIMA</span>
                    <h2>Selamat datang, {{ auth()->user()->name }}!</h2>
                    <p>
                        Pantau perkembangan literasi dan kelola ekosistem
                        PANGLIMA melalui panel administrasi.
                    </p>
                </div>
                <i class="bi bi-shield-check"></i>
            </section>

            {{-- STATISTIK --}}
            <section class="admin-section">
                <div class="admin-section-heading">
                    <div>
                        <h2>Ringkasan Sistem</h2>
                        <p>Informasi umum pengelolaan PANGLIMA.</p>
                    </div>
                </div>

                <div class="admin-stat-grid">

                    <div class="admin-stat-card">
                        <div class="admin-stat-icon blue">
                            <i class="bi bi-people"></i>
                        </div>
                        <div>
                            <span>Total Anggota</span>
                            <strong>{{ number_format($statistics['members']) }}</strong>
                            <small>Seluruh akun terdaftar</small>
                        </div>
                    </div>

                    <div class="admin-stat-card">
                        <div class="admin-stat-icon gold">
                            <i class="bi bi-grid"></i>
                        </div>
                        <div>
                            <span>Total Modul</span>
                            <strong>{{ number_format($statistics['modules']) }}</strong>
                            <small>Modul dalam sistem</small>
                        </div>
                    </div>

                    <div class="admin-stat-card">
                        <div class="admin-stat-icon green">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div>
                            <span>Modul Aktif</span>
                            <strong>{{ number_format($statistics['active_modules']) }}</strong>
                            <small>Modul yang tersedia</small>
                        </div>
                    </div>

                    <div class="admin-stat-card">
                        <div class="admin-stat-icon purple">
                            <i class="bi bi-key"></i>
                        </div>
                        <div>
                            <span>Hak Akses</span>
                            <strong>{{ number_format($statistics['permissions']) }}</strong>
                            <small>Permission terdaftar</small>
                        </div>
                    </div>

                </div>
            </section>

            {{-- PENGELOLAAN MODUL --}}
            <section class="admin-section">
                <div class="admin-section-heading">
                    <div>
                        <h2>Pengelolaan Modul</h2>
                        <p>Modul-modul yang tersedia dalam sistem PANGLIMA.</p>
                    </div>
                </div>

                <div class="admin-module-grid">
                    @forelse($modules as $module)
                        <div class="admin-module-card">
                            <div class="admin-module-icon">
                                <i class="bi {{ $module->icon ?: 'bi-grid' }}"></i>
                            </div>

                            <div class="admin-module-info">
                                <h3>{{ $module->display_name }}</h3>
                                <p>{{ $module->description ?: 'Kelola pengaturan modul ini.' }}</p>
                            </div>

                            <span class="admin-module-status">
                                <i class="bi bi-circle-fill"></i> Aktif
                            </span>
                        </div>
                    @empty
                        <div class="admin-empty">
                            <i class="bi bi-grid-1x2"></i>
                            <h3>Belum ada modul</h3>
                            <p>Modul pengelolaan akan ditambahkan melalui administrasi sistem.</p>
                        </div>
                    @endforelse
                </div>
            </section>

            {{-- INFORMASI ADMIN --}}
            <section class="admin-info-panel">
                <div class="admin-info-icon">
                    <i class="bi bi-info-circle"></i>
                </div>
                <div>
                    <h3>Pengelolaan Terpusat</h3>
                    <p>
                        Pengaturan modul, hak akses, peran pengguna, dan
                        konfigurasi sistem dikelola melalui Portal Admin PANGLIMA.
                        Hak akses setiap pengguna mengikuti peran dan izin yang diberikan.
                    </p>
                </div>
            </section>
        </div>
    </div>
</main>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush
