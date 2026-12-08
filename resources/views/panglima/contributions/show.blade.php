
@extends('layouts.app')

@section('title', 'Detail Kontribusi | PANGLIMA')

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

    $status = $contribution->status;
    $statusLabel = $statusLabels[$status] ?? ucfirst($status);
    $statusClass = $statusClasses[$status] ?? 'contribution-status-default';

    $evidence = $contribution->evidence ?? [];
    $photos = $evidence['photos'] ?? [];
    $journal = $evidence['journal'] ?? null;
@endphp

<div class="container py-4 contribution-page">

    <div class="mb-4">
        <a href="{{ route('panglima.contributions.index') }}"
           class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Kontribusi Saya
        </a>

        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mt-3">
            <div>
                <div class="text-uppercase small fw-bold text-secondary mb-1">
                    PANGLIMA · KONTRIBUSI LITERASI
                </div>
                <h1 class="h3 fw-bold mb-1">Detail Kontribusi</h1>
                <p class="text-muted mb-0">
                    Informasi pengajuan dan hasil pemeriksaan kontribusimu.
                </p>
            </div>

            <span class="contribution-status {{ $statusClass }}">
                {{ $statusLabel }}
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Perbaikan belum dapat dikirim.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="contribution-detail-card mb-4">
        <div class="d-flex flex-wrap gap-2 mb-3">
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

        <h2 class="h4 fw-bold mb-3">{{ $contribution->title }}</h2>

        <div class="contribution-detail-meta">
            <span>
                <i class="bi bi-calendar3 me-1"></i>
                Diajukan {{ $contribution->created_at->format('d M Y, H:i') }}
            </span>

            @if($contribution->reviewed_at)
                <span>
                    <i class="bi bi-clipboard-check me-1"></i>
                    Diperiksa {{ $contribution->reviewed_at->format('d M Y, H:i') }}
                </span>
            @endif
        </div>

        <hr>

        <h3 class="h6 fw-bold">Deskripsi Kegiatan</h3>
        <div class="text-muted contribution-description">
            {{ $contribution->description ?: 'Tidak ada deskripsi kegiatan.' }}
        </div>

        @if($status === 'approved')
            <div class="contribution-xp-result mt-4">
                <i class="bi bi-stars"></i>
                <div>
                    <small>XP yang diperoleh</small>
                    <strong>
                        +{{ number_format($contribution->xp_awarded, 0, ',', '.') }} XP
                    </strong>
                </div>
            </div>
        @endif

        @if($contribution->reviewer)
            <div class="contribution-review-note mt-4">
                <strong>
                    <i class="bi bi-person-check me-1"></i>
                    Catatan pemeriksa
                </strong>
                <div class="small text-muted mt-2">
                    {{ $contribution->review_notes ?: 'Tidak ada catatan pemeriksaan.' }}
                </div>
            </div>
        @elseif($status === 'pending')
            <div class="contribution-pending-note mt-4">
                <i class="bi bi-hourglass-split me-2"></i>
                Pengajuanmu sedang menunggu pemeriksaan admin.
            </div>
        @endif
    </div>

    {{-- BUKTI PENGAJUAN TERAKHIR --}}
    <div class="contribution-detail-card mb-4">
        <h2 class="h5 fw-bold mb-3">
            <i class="bi bi-folder-check me-2"></i>
            Bukti Kegiatan
        </h2>

        <h3 class="h6 fw-semibold mb-3">
            <i class="bi bi-images me-1"></i>
            Foto Kegiatan
        </h3>

        @if(count($photos))
            <div class="row g-3 mb-4">
                @foreach($photos as $photo)
                    @if(!empty($photo['path']))
                        <div class="col-6 col-md-4 col-lg-3">
                            <a href="{{ Storage::disk('public')->url($photo['path']) }}"
                               target="_blank"
                               rel="noopener">
                                <img
                                    src="{{ Storage::disk('public')->url($photo['path']) }}"
                                    alt="{{ $photo['name'] ?? 'Foto kegiatan' }}"
                                    class="contribution-evidence-photo"
                                >
                            </a>
                            <div class="small text-muted mt-1 text-truncate">
                                {{ $photo['name'] ?? 'Foto kegiatan' }}
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @else
            <p class="text-muted small">Belum ada foto kegiatan.</p>
        @endif

        <hr>

        <h3 class="h6 fw-semibold mb-3">
            <i class="bi bi-file-earmark-pdf me-1"></i>
            Jurnal Kegiatan
        </h3>

        @if(!empty($journal['path']))
            <div class="contribution-journal-file">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-file-earmark-pdf-fill text-danger fs-2"></i>
                    <div class="flex-grow-1 min-width-0">
                        <strong class="d-block text-break">
                            {{ $journal['name'] ?? 'Jurnal kegiatan.pdf' }}
                        </strong>
                        <small class="text-muted">Dokumen jurnal kegiatan PDF</small>
                    </div>
                </div>

                <a href="{{ Storage::disk('public')->url($journal['path']) }}"
                   target="_blank"
                   rel="noopener"
                   class="btn btn-sm btn-outline-primary">
                    Buka PDF
                    <i class="bi bi-box-arrow-up-right ms-1"></i>
                </a>
            </div>
        @else
            <p class="text-muted small">Belum ada jurnal kegiatan.</p>
        @endif
    </div>

    {{-- RIWAYAT REVISI --}}
    @if($contribution->revisions->isNotEmpty())
        <div class="contribution-detail-card mb-4">
            <h2 class="h5 fw-bold mb-3">
                <i class="bi bi-clock-history me-2"></i>
                Riwayat Pengajuan dan Revisi
            </h2>

            <div class="contribution-history">
                @foreach($contribution->revisions as $revision)
                    @php
                        $revisionEvidence = $revision->evidence ?? [];
                        $revisionPhotos = $revisionEvidence['photos'] ?? [];
                        $revisionJournal = $revisionEvidence['journal'] ?? null;
                    @endphp

                    <div class="contribution-history-item">
                        <div class="d-flex justify-content-between flex-wrap gap-2">
                            <strong>Pengajuan ke-{{ $revision->revision_number }}</strong>
                            <small class="text-muted">
                                {{ $revision->created_at->format('d M Y, H:i') }}
                            </small>
                        </div>

                        <div class="small text-muted mt-2">
                            Status:
                            {{ $statusLabels[$revision->status] ?? ucfirst($revision->status) }}
                        </div>

                        @if($revision->description)
                            <p class="small mt-2 mb-2">
                                {{ $revision->description }}
                            </p>
                        @endif

                        <div class="small text-muted">
                            {{ count($revisionPhotos) }} foto kegiatan
                            @if(!empty($revisionJournal['path']))
                                · Jurnal PDF tersedia
                            @else
                                · Jurnal belum tersedia
                            @endif
                        </div>

                        @if($revision->review_notes)
                            <div class="contribution-review-note mt-2">
                                <strong class="small">Catatan pemeriksa</strong>
                                <p class="small text-muted mb-0 mt-1">
                                    {{ $revision->review_notes }}
                                </p>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- FORM REVISI --}}
    @if($status === 'revision')
        <div class="contribution-detail-card mb-4" id="form-revisi">
            <div class="d-flex align-items-start gap-3 mb-3">
                <div class="contribution-form-icon">
                    <i class="bi bi-pencil-square"></i>
                </div>
                <div>
                    <h2 class="h5 fw-bold mb-1">Perbaiki Pengajuan</h2>
                    <p class="text-muted small mb-0">
                        Perhatikan catatan pemeriksa, kemudian kirimkan perbaikan.
                    </p>
                </div>
            </div>

            <form action="{{ route('panglima.contributions.resubmit', $contribution->id) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="revision_domain" class="form-label fw-semibold">
                        Bidang Literasi <span class="text-danger">*</span>
                    </label>
                    <select name="literacy_domain_id"
                            id="revision_domain"
                            class="form-select"
                            required>
                        @foreach($literacyDomains as $domain)
                            <option value="{{ $domain->id }}"
                                @selected(old('literacy_domain_id', $contribution->literacy_domain_id) == $domain->id)>
                                {{ $domain->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="revision_description" class="form-label fw-semibold">
                        Deskripsi Kegiatan
                    </label>
                    <textarea name="description"
                              id="revision_description"
                              rows="4"
                              class="form-control">{{ old('description', $contribution->description) }}</textarea>
                </div>

                <div class="contribution-upload-box mb-3">
                    <label for="revision_photos" class="form-label fw-semibold">
                        Ganti Foto Kegiatan
                    </label>
                    <input type="file"
                           name="photo_evidence[]"
                           id="revision_photos"
                           class="form-control"
                           accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                           multiple>
                    <div class="form-text">
                        Maksimal 5 foto, JPG/JPEG/PNG, 10 MB per foto.
                        Jika tidak diunggah, foto sebelumnya tetap digunakan.
                    </div>
                </div>

                <div class="contribution-upload-box mb-3">
                    <label for="revision_journal" class="form-label fw-semibold">
                        Ganti Jurnal Kegiatan
                    </label>
                    <input type="file"
                           name="journal_evidence"
                           id="revision_journal"
                           class="form-control"
                           accept=".pdf,application/pdf">
                    <div class="form-text">
                        PDF maksimal 20 MB. Jika tidak diunggah, jurnal sebelumnya tetap digunakan.
                    </div>
                </div>

                <button type="submit" class="btn btn-primary contribution-primary-btn">
                    <i class="bi bi-send me-1"></i>
                    Kirim Perbaikan
                </button>
            </form>
        </div>
    @endif

</div>

@endsection
