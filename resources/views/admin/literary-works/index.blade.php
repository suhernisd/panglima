
@extends('layouts.app')

@section('title', 'Verifikasi Karya | PANGLIMA')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin-literary-works.css') }}">
@endpush

@section('content')

@php
    $statuses = [
        'pending' => [
            'label' => 'Menunggu Verifikasi',
            'short' => 'Menunggu',
            'icon' => 'bi-hourglass-split',
            'class' => 'pending',
        ],
        'revision' => [
            'label' => 'Perlu Revisi',
            'short' => 'Revisi',
            'icon' => 'bi-pencil-square',
            'class' => 'revision',
        ],
        'approved' => [
            'label' => 'Disetujui',
            'short' => 'Disetujui',
            'icon' => 'bi-check-circle',
            'class' => 'approved',
        ],
        'rejected' => [
            'label' => 'Ditolak',
            'short' => 'Ditolak',
            'icon' => 'bi-x-circle',
            'class' => 'rejected',
        ],
    ];
@endphp

{{-- LAYOUT ADMIN SAMA SEPERTI DASHBOARD --}}
<main class="admin-dashboard">
    <div class="admin-container admin-layout">

        {{-- SIDEBAR --}}
        @include('components.admin-navigation')

        {{-- KONTEN UTAMA --}}
        <div class="admin-content">

            {{-- KONTEN VERIFIKASI KARYA --}}
            <div class="lw-page">
                <div class="lw-container">

                    {{-- HEADER --}}
                    <header class="lw-heading">
                        <div class="lw-heading-content">
                            <div class="lw-eyebrow">
                                <i class="bi bi-shield-check"></i>
                                PANEL PENGELOLAAN PANGLIMA
                            </div>

                            <h1>Verifikasi Karya</h1>

                            <p>
                                Kelola, periksa, dan berikan apresiasi terhadap karya literasi anggota.
                            </p>
                        </div>

                        <div class="lw-heading-icon">
                            <i class="bi bi-journal-check"></i>
                        </div>
                    </header>

                    {{-- NOTIFIKASI --}}
                    @if(session('success'))
                        <div class="lw-alert">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    {{-- STATISTIK --}}
                    <section class="lw-stats">
                        @foreach($statuses as $key => $status)
                            <div class="lw-stat-card {{ $status['class'] }}">
                                <div class="lw-stat-top">
                                    <span>{{ $status['label'] }}</span>

                                    <div class="lw-stat-icon">
                                        <i class="bi {{ $status['icon'] }}"></i>
                                    </div>
                                </div>

                                <div class="lw-stat-number">
                                    {{ $counts[$key] ?? 0 }}
                                </div>

                                <div class="lw-stat-caption">
                                    Total pengajuan
                                </div>
                            </div>
                        @endforeach
                    </section>

                    {{-- DAFTAR KARYA --}}
                    <section class="lw-content">

                        <div class="lw-section-heading">
                            <div>
                                <h2>Daftar Pengajuan</h2>
                                <p>Periksa pengajuan karya yang dikirimkan anggota.</p>
                            </div>

                            <div class="lw-total">
                                <i class="bi bi-collection"></i>
                                {{ $works->total() }} karya
                            </div>
                        </div>

                        {{-- FILTER --}}
                        <form method="GET"
                              action="{{ route('admin.literary-works.index') }}"
                              class="lw-filter">

                            <div class="lw-search">
                                <label for="lw-search">Cari karya atau anggota</label>

                                <div class="lw-input-wrap">
                                    <i class="bi bi-search"></i>

                                    <input
                                        id="lw-search"
                                        type="text"
                                        name="search"
                                        value="{{ request('search') }}"
                                        placeholder="Masukkan judul atau nama anggota..."
                                    >
                                </div>
                            </div>

                            <div class="lw-filter-field">
                                <label for="lw-type">Jenis Karya</label>

                                <select id="lw-type" name="work_type_id">
                                    <option value="">Semua jenis</option>

                                    @foreach($workTypes as $type)
                                        <option value="{{ $type->id }}"
                                            @selected(request('work_type_id') == $type->id)>
                                            {{ $type->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="lw-filter-field">
                                <label for="lw-status">Status</label>

                                <select id="lw-status" name="status">
                                    <option value="">Semua status</option>

                                    @foreach($statuses as $key => $status)
                                        <option value="{{ $key }}"
                                            @selected(request('status') === $key)>
                                            {{ $status['label'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="lw-filter-actions">
                                <button type="submit" class="lw-btn-search">
                                    <i class="bi bi-search"></i>
                                    <span>Cari</span>
                                </button>

                                <a href="{{ route('admin.literary-works.index') }}"
                                   class="lw-btn-reset"
                                   title="Reset filter">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                </a>
                            </div>
                        </form>

                        {{-- TABEL DESKTOP --}}
                        <div class="lw-table-wrap">
                            <table class="lw-table">
                                <thead>
                                    <tr>
                                        <th>KARYA</th>
                                        <th>ANGGOTA</th>
                                        <th>JENIS KARYA</th>
                                        <th>TANGGAL PENGAJUAN</th>
                                        <th>STATUS</th>
                                        <th class="text-end">AKSI</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($works as $work)
                                        @php
                                            $status = $statuses[$work->status] ?? [
                                                'label' => $work->status,
                                                'class' => 'pending',
                                            ];
                                        @endphp

                                        <tr>
                                            <td>
                                                <div class="lw-work-title">
                                                    {{ $work->title }}
                                                </div>

                                                <div class="lw-work-id">
                                                    ID Pengajuan #{{ $work->id }}
                                                </div>
                                            </td>

                                            <td>
                                                <div class="lw-member">
                                                    <div class="lw-avatar">
                                                        <x-user-avatar size="sm" />
                                                    </div>

                                                    <span>{{ $work->user->name ?? '-' }}</span>
                                                </div>
                                            </td>

                                            <td>{{ $work->workType->name ?? '-' }}</td>

                                            <td>
                                                <div class="lw-date">
                                                    {{ $work->created_at->format('d M Y') }}
                                                </div>

                                                <div class="lw-time">
                                                    {{ $work->created_at->format('H:i') }} WIB
                                                </div>
                                            </td>

                                            <td>
                                                <span class="lw-status {{ $status['class'] }}">
                                                    {{ $status['label'] }}
                                                </span>
                                            </td>

                                            <td class="text-end">
                                                <a href="{{ route('admin.literary-works.show', $work->id) }}"
                                                   class="lw-btn-detail">
                                                    Periksa
                                                    <i class="bi bi-arrow-right"></i>
                                                </a>
                                            </td>
                                        </tr>

                                    @empty
                                        <tr>
                                            <td colspan="6">
                                                <div class="lw-empty">
                                                    <div class="lw-empty-icon">
                                                        <i class="bi bi-inbox"></i>
                                                    </div>

                                                    <h3>Belum ada pengajuan karya</h3>

                                                    <p>
                                                        Pengajuan karya anggota akan muncul di halaman ini.
                                                    </p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{-- KARTU MOBILE --}}
                        <div class="lw-mobile-list">
                            @forelse($works as $work)
                                @php
                                    $status = $statuses[$work->status] ?? [
                                        'label' => $work->status,
                                        'class' => 'pending',
                                    ];
                                @endphp

                                <article class="lw-mobile-card">
                                    <div class="lw-mobile-card-top">
                                        <span class="lw-status {{ $status['class'] }}">
                                            {{ $status['label'] }}
                                        </span>

                                        <span class="lw-mobile-id">#{{ $work->id }}</span>
                                    </div>

                                    <h3>{{ $work->title }}</h3>

                                    <div class="lw-mobile-member">
                                        <div class="lw-avatar">
                                            {{ strtoupper(substr($work->user->name ?? 'A', 0, 1)) }}
                                        </div>

                                        <span>{{ $work->user->name ?? '-' }}</span>
                                    </div>

                                    <div class="lw-mobile-meta">
                                        <span>
                                            <i class="bi bi-book"></i>
                                            {{ $work->workType->name ?? '-' }}
                                        </span>

                                        <span>
                                            <i class="bi bi-calendar3"></i>
                                            {{ $work->created_at->format('d M Y, H:i') }}
                                        </span>
                                    </div>

                                    <a href="{{ route('admin.literary-works.show', $work->id) }}"
                                       class="lw-mobile-action">
                                        Periksa Karya
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                </article>

                            @empty
                                <div class="lw-empty">
                                    <div class="lw-empty-icon">
                                        <i class="bi bi-inbox"></i>
                                    </div>

                                    <h3>Belum ada pengajuan karya</h3>

                                    <p>
                                        Pengajuan karya anggota akan muncul di halaman ini.
                                    </p>
                                </div>
                            @endforelse
                        </div>

                        {{-- PAGINATION --}}
                        @if($works->hasPages())
                            <div class="lw-pagination">
                                {{ $works->links() }}
                            </div>
                        @endif

                    </section>
                </div>
            </div>

        </div>
    </div>
</main>

@endsection
