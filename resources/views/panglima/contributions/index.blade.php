
@extends('layouts.app')

@section('title', 'Kontribusi Literasi | PANGLIMA')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/panglima-contributions.css') }}">
@endpush

@section('content')
@php
    $statusLabels = [
        'pending' => 'Menunggu Verifikasi',
        'revision' => 'Perlu Perbaikan',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
    ];

    $statusClasses = [
        'pending' => 'contribution-status-pending',
        'revision' => 'contribution-status-revision',
        'approved' => 'contribution-status-approved',
        'rejected' => 'contribution-status-rejected',
    ];
@endphp

<div class="container py-4 contribution-page">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="text-uppercase small fw-bold text-secondary mb-1">
                PANGLIMA · AKTIVITAS LITERASI
            </div>
            <h1 class="h3 fw-bold mb-1">Kontribusi Literasi</h1>
            <p class="text-muted mb-0">
                Bagikan kegiatan nyata yang telah kamu lakukan untuk mendukung literasi.
            </p>
        </div>

        <a href="{{ route('panglima.contributions.create') }}"
           class="btn btn-primary contribution-primary-btn">
            <i class="bi bi-plus-circle me-1"></i>
            Ajukan Kontribusi
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <section class="contribution-info mb-4">
        <div class="d-flex align-items-start gap-3">
            <div class="contribution-info-icon">
                <i class="bi bi-lightbulb-fill"></i>
            </div>
            <div>
                <strong>Kontribusimu berarti bagi gerakan literasi.</strong>
                <p class="mb-0 mt-1">
                    Ceritakan kegiatan yang telah dilakukan, sertakan foto dokumentasi
                    dan jurnal kegiatan sebagai bukti. Pengajuan akan diperiksa oleh admin
                    sebelum XP diberikan.
                </p>
            </div>
        </div>
    </section>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 fw-bold mb-0">Pengajuan Saya</h2>
        <span class="text-muted small">
            {{ $contributions->total() }} pengajuan
        </span>
    </div>

    <div class="row g-3">
        @forelse($contributions as $contribution)
            @php
                $status = $contribution->status;
                $statusLabel = $statusLabels[$status] ?? ucfirst($status);
                $statusClass = $statusClasses[$status] ?? 'contribution-status-default';
            @endphp

            <div class="col-12">
                <article class="contribution-card">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                        <div class="flex-grow-1">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                <span class="contribution-type">
                                    <i class="bi bi-award me-1"></i>
                                    {{ $contribution->contributionType->name ?? 'Kontribusi Literasi' }}
                                </span>

                                @if($contribution->literacyDomain)
                                    <span class="contribution-domain">
                                        <i class="bi bi-bookmark-star me-1"></i>
                                        {{ $contribution->literacyDomain->name }}
                                    </span>
                                @endif
                            </div>

                            <h3 class="h5 fw-bold mb-2">
                                {{ $contribution->title }}
                            </h3>

                            <p class="text-muted mb-2">
                                {{ \Illuminate\Support\Str::limit($contribution->description, 160) ?: 'Tidak ada deskripsi.' }}
                            </p>

                            <div class="small text-muted">
                                <i class="bi bi-calendar3 me-1"></i>
                                Diajukan {{ $contribution->created_at->format('d M Y, H:i') }}
                            </div>
                        </div>

                        <div class="text-md-end">
                            <span class="contribution-status {{ $statusClass }}">
                                {{ $statusLabel }}
                            </span>

                            @if($status === 'approved')
                                <div class="small fw-semibold text-success mt-2">
                                    <i class="bi bi-stars me-1"></i>
                                    {{ number_format($contribution->xp_awarded, 0, ',', '.') }} XP
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="contribution-card-footer">
                        <span class="small text-muted">
                            <i class="bi bi-paperclip me-1"></i>
                            Bukti foto dan jurnal kegiatan
                        </span>

                        <a href="{{ route('panglima.contributions.show', $contribution->id) }}"
                           class="btn btn-sm btn-outline-primary">
                            Lihat Detail
                            <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="contribution-empty">
                    <div class="contribution-empty-icon">
                        <i class="bi bi-journal-plus"></i>
                    </div>
                    <h3 class="h5 fw-bold">Belum Ada Kontribusi</h3>
                    <p class="text-muted mb-3">
                        Kegiatan literasi yang kamu ajukan akan tercatat di halaman ini.
                    </p>
                    <a href="{{ route('panglima.contributions.create') }}"
                       class="btn btn-primary contribution-primary-btn">
                        Mulai Ajukan Kontribusi
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $contributions->links() }}
    </div>
</div>

@endsection
