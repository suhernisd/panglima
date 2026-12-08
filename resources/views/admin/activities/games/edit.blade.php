
@extends('layouts.app')

@section('title', 'Edit Game | PANGLIMA')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/activities.css') }}">
@endpush

@section('content')

@php
    $gameSetting = $activity->gameSetting;

    $packageStatus = $gameSetting?->package_status ?? 'not_uploaded';

    $packageLabels = [
        'not_uploaded' => 'Belum diunggah',
        'pending_scan' => 'Menunggu pemeriksaan',
        'quarantined' => 'Dalam karantina',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
    ];

    $packageLabel = $packageLabels[$packageStatus] ?? ucfirst($packageStatus);

    $canManagePackage = auth()->user()?->hasPermissionTo('games.package.manage') ?? false;

    $targetLevel = old('target_level', $activity->target_level);
    $xpTrack = old('xp_track', $activity->xp_track);
@endphp

<main class="admin-dashboard">
    <div class="admin-container admin-layout">

        {{-- SIDEBAR --}}
        @include('components.admin-navigation')

        <div class="admin-content">

            {{-- HEADER --}}
            <div class="admin-heading">
                <div>
                    <span class="admin-eyebrow">PENGELOLAAN AKTIVITAS</span>
                    <h1>Edit Game</h1>
                    <p>Kelola informasi dan pengaturan permainan PANGLIMA.</p>
                </div>

                <div class="admin-heading-icon">
                    <i class="bi bi-controller"></i>
                </div>
            </div>

            <div class="activity-page">

                {{-- NOTIFIKASI --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session('error') }}

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <strong>Periksa kembali data berikut:</strong>

                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif


                {{-- INFORMASI STATUS GAME --}}
                <div class="activity-panel mb-4">
                    <div class="p-4">

                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">

                            <div>
                                <span class="text-muted small">Nama Game</span>

                                <h5 class="mb-1">
                                    {{ $activity->title }}
                                </h5>

                                <span class="text-muted small">
                                    {{ $activity->slug }}
                                </span>
                            </div>

                            <div class="d-flex gap-2 flex-wrap">

                                @if($activity->status === 'published')
                                    <span class="activity-badge activity-badge-published">
                                        Terbit
                                    </span>
                                @else
                                    <span class="activity-badge activity-badge-draft">
                                        Draft
                                    </span>
                                @endif

                            </div>

                        </div>

                    </div>
                </div>


                {{-- ================================================= --}}
                {{-- FORM 1: EDIT INFORMASI DAN PENGATURAN GAME --}}
                {{-- ================================================= --}}

                <form action="{{ route('admin.activities.games.update', $activity) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')


                    {{-- INFORMASI GAME --}}
                    <div class="activity-panel mb-4">

                        <div class="activity-panel-header">
                            <h6>
                                <i class="bi bi-controller me-2"></i>
                                Informasi Game
                            </h6>
                        </div>

                        <div class="p-4">

                            {{-- NAMA GAME --}}
                            <div class="mb-3">
                                <label for="title" class="form-label fw-semibold">
                                    Nama Game <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                       name="title"
                                       id="title"
                                       class="form-control"
                                       value="{{ old('title', $activity->title) }}"
                                       required>
                            </div>


                            {{-- DOMAIN LITERASI --}}
                            <div class="mb-3">
                                <label for="literacy_domain_id" class="form-label fw-semibold">
                                    Domain Literasi <span class="text-danger">*</span>
                                </label>

                                <select name="literacy_domain_id"
                                        id="literacy_domain_id"
                                        class="form-select"
                                        required>

                                    @foreach($domains as $domain)
                                        <option value="{{ $domain->id }}"
                                            @selected(old('literacy_domain_id', $activity->literacy_domain_id) == $domain->id)>
                                            {{ $domain->name }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>


                            {{-- DESKRIPSI --}}
                            <div class="mb-3">
                                <label for="description" class="form-label fw-semibold">
                                    Deskripsi Game
                                </label>

                                <textarea name="description"
                                          id="description"
                                          rows="3"
                                          class="form-control">{{ old('description', $activity->description) }}</textarea>
                            </div>


                            {{-- PETUNJUK --}}
                            <div class="mb-3">
                                <label for="instructions" class="form-label fw-semibold">
                                    Petunjuk Permainan
                                </label>

                                <textarea name="instructions"
                                          id="instructions"
                                          rows="4"
                                          class="form-control">{{ old('instructions', $activity->instructions) }}</textarea>
                            </div>


                            {{-- COVER --}}
                            <div class="mb-3">
                                <label for="cover" class="form-label fw-semibold">
                                    Cover Game
                                </label>

                                @if($activity->cover)
                                    <div class="mb-3">

                                        <img src="{{ asset('storage/' . $activity->cover) }}"
                                             alt="Cover {{ $activity->title }}"
                                             style="width:180px; max-height:120px; object-fit:cover; border-radius:12px;">

                                        <div class="form-check mt-2">
                                            <input class="form-check-input"
                                                   type="checkbox"
                                                   name="remove_cover"
                                                   value="1"
                                                   id="remove_cover">

                                            <label class="form-check-label" for="remove_cover">
                                                Hapus cover saat disimpan
                                            </label>
                                        </div>

                                    </div>
                                @endif

                                <input type="file"
                                       name="cover"
                                       id="cover"
                                       class="form-control"
                                       accept=".jpg,.jpeg,.png,.webp">

                                <small class="text-muted">
                                    JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                                </small>
                            </div>

                        </div>
                    </div>


                    {{-- PANGKAT DAN XP --}}
                    <div class="activity-panel mb-4">

                        <div class="activity-panel-header">
                            <h6>
                                <i class="bi bi-award me-2"></i>
                                Pangkat dan Jalur XP
                            </h6>
                        </div>

                        <div class="p-4">

                            {{-- SASARAN PANGKAT --}}
                            <div class="mb-3">
                                <label for="target_level" class="form-label fw-semibold">
                                    Sasaran Pangkat Literasi
                                </label>

                                <select name="target_level"
                                        id="target_level"
                                        class="form-select"
                                        required>

                                    <option value="all" @selected($targetLevel === 'all')>
                                        Semua Pangkat
                                    </option>

                                    <option value="penjelajah" @selected($targetLevel === 'penjelajah')>
                                        Penjelajah
                                    </option>

                                    <option value="cendekia" @selected($targetLevel === 'cendekia')>
                                        Cendekia
                                    </option>

                                    <option value="ksatria" @selected($targetLevel === 'ksatria')>
                                        Ksatria
                                    </option>

                                    <option value="panglima" @selected($targetLevel === 'panglima')>
                                        Panglima
                                    </option>

                                </select>

                                <small class="text-muted">
                                    Sasaran merupakan rekomendasi, bukan syarat untuk memainkan Game.
                                </small>
                            </div>


                            {{-- JALUR XP --}}
                            <div class="mb-3">
                                <label for="xp_track" class="form-label fw-semibold">
                                    Jalur XP
                                </label>

                                <select name="xp_track"
                                        id="xp_track"
                                        class="form-select"
                                        required>

                                    <option value="penjelajah" @selected($xpTrack === 'penjelajah')>
                                        Penjelajah
                                    </option>

                                    <option value="cendekia" @selected($xpTrack === 'cendekia')>
                                        Cendekia
                                    </option>

                                    <option value="ksatria" @selected($xpTrack === 'ksatria')>
                                        Ksatria
                                    </option>

                                    <option value="panglima" @selected($xpTrack === 'panglima')>
                                        Panglima
                                    </option>

                                </select>
                            </div>

                        </div>
                    </div>


                    {{-- PENGATURAN PERMAINAN --}}
                    <div class="activity-panel mb-4">

                        <div class="activity-panel-header">
                            <h6>
                                <i class="bi bi-sliders me-2"></i>
                                Pengaturan Permainan
                            </h6>
                        </div>

                        <div class="p-4">

                            {{-- SKOR MAKSIMAL --}}
                            <div class="mb-3">
                                <label for="max_score" class="form-label fw-semibold">
                                    Skor Maksimal
                                </label>

                                <input type="number"
                                       name="max_score"
                                       id="max_score"
                                       class="form-control"
                                       value="{{ old('max_score', $activity->max_score) }}"
                                       min="1"
                                       required>

                                <small class="text-muted">
                                    Game Pilah Sampah: 30 objek × 5 poin = 150 poin.
                                </small>
                            </div>


                            {{-- BATAS WAKTU --}}
                            <div class="mb-3">
                                <label for="time_limit_seconds" class="form-label fw-semibold">
                                    Batas Waktu (Detik)
                                </label>

                                <input type="number"
                                       name="time_limit_seconds"
                                       id="time_limit_seconds"
                                       class="form-control"
                                       value="{{ old('time_limit_seconds', $activity->time_limit_seconds) }}"
                                       min="1"
                                       placeholder="Kosongkan jika tanpa batas waktu">
                            </div>


                            {{-- MAKSIMAL PERCOBAAN --}}
                            <div class="mb-3">
                                <label for="max_attempts" class="form-label fw-semibold">
                                    Maksimal Percobaan
                                </label>

                                <input type="number"
                                       name="max_attempts"
                                       id="max_attempts"
                                       class="form-control"
                                       value="{{ old('max_attempts', $activity->max_attempts) }}"
                                       min="1"
                                       placeholder="Kosongkan jika tidak dibatasi">
                            </div>

                        </div>
                    </div>


                    {{-- TOMBOL SIMPAN INFORMASI GAME --}}
                    <div class="d-flex justify-content-between flex-wrap gap-2 mb-4">

                        <a href="{{ route('admin.activities.games.index') }}"
                           class="btn btn-outline-secondary">

                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali

                        </a>

                        <button type="submit" class="btn btn-activity-primary">

                            <i class="bi bi-save me-1"></i>
                            Simpan Perubahan

                        </button>

                    </div>

                </form>


                {{-- ================================================= --}}
                {{-- PANEL 2: MANAJEMEN PAKET GAME --}}
                {{-- ================================================= --}}

                <div class="activity-panel mb-4">

                    <div class="activity-panel-header">
                        <h6>
                            <i class="bi bi-file-earmark-zip me-2"></i>
                            Manajemen Paket Game
                        </h6>
                    </div>

                    <div class="p-4">


                        {{-- STATUS PAKET --}}
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

                            <div>
                                <span class="fw-semibold">
                                    Status Paket Game
                                </span>

                                <div class="small text-muted">
                                    Status pemeriksaan dan persetujuan paket.
                                </div>
                            </div>

                            @if($packageStatus === 'approved')
                                <span class="activity-badge activity-badge-published">
                                    {{ $packageLabel }}
                                </span>

                            @elseif($packageStatus === 'rejected')
                                <span class="activity-badge activity-badge-other">
                                    {{ $packageLabel }}
                                </span>

                            @elseif($packageStatus === 'quarantined')
                                <span class="activity-badge activity-badge-draft">
                                    {{ $packageLabel }}
                                </span>

                            @else
                                <span class="activity-badge activity-badge-draft">
                                    {{ $packageLabel }}
                                </span>
                            @endif

                        </div>


                        {{-- INFORMASI PAKET --}}
                        @if($gameSetting?->package_path)

                            <div class="table-responsive mb-3">

                                <table class="table table-sm table-bordered align-middle mb-0">

                                    <tbody>

                                        <tr>
                                            <th style="width:180px;">Game Engine</th>
                                            <td>{{ $gameSetting->game_engine ?? '-' }}</td>
                                        </tr>

                                        <tr>
                                            <th>Versi Game</th>
                                            <td>{{ $gameSetting->game_version ?? '-' }}</td>
                                        </tr>

                                        <tr>
                                            <th>File Utama</th>
                                            <td>{{ $gameSetting->entry_file ?? 'index.html' }}</td>
                                        </tr>

                                        <tr>
                                            <th>Checksum SHA-256</th>
                                            <td>
                                                <code class="text-break">
                                                    {{ $gameSetting->package_checksum ?? '-' }}
                                                </code>
                                            </td>
                                        </tr>

                                        <tr>
                                            <th>Diunggah Oleh</th>
                                            <td>{{ $gameSetting->uploader?->name ?? '-' }}</td>
                                        </tr>

                                        <tr>
                                            <th>Waktu Upload</th>
                                            <td>
                                                {{ $gameSetting->uploaded_at?->format('d-m-Y H:i:s') ?? '-' }}
                                            </td>
                                        </tr>

                                    </tbody>

                                </table>

                            </div>

                        @else

                            <div class="alert alert-secondary">
                                <i class="bi bi-info-circle me-2"></i>
                                Belum ada paket game yang diunggah.
                            </div>

                        @endif


                        {{-- UPLOAD / GANTI PAKET --}}
                        @if($canManagePackage)

                            <hr class="my-4">

                            <h6 class="fw-semibold mb-3">
                                <i class="bi bi-cloud-arrow-up me-2"></i>
                                {{ $gameSetting?->package_path ? 'Ganti Paket Game' : 'Unggah Paket Game' }}
                            </h6>

                            <div class="alert alert-info">
                                <i class="bi bi-shield-lock me-2"></i>

                                Paket akan diperiksa melalui validasi awal dan disimpan
                                dalam karantina. Paket tidak langsung dijalankan atau
                                ditampilkan kepada anggota.
                            </div>

                            <form action="{{ route('admin.activities.games.package.upload', $activity) }}"
                                  method="POST"
                                  enctype="multipart/form-data">

                                @csrf

                                <div class="mb-3">

                                    <label for="package" class="form-label fw-semibold">
                                        File Paket Game (ZIP)
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input type="file"
                                           name="package"
                                           id="package"
                                           class="form-control"
                                           accept=".zip,application/zip"
                                           required>

                                    <small class="text-muted">
                                        Format ZIP, maksimal 50 MB.
                                        File index.html wajib berada langsung di root ZIP.
                                    </small>

                                </div>


                                {{-- CONTOH STRUKTUR ZIP --}}
                                <div class="mb-3">

                                    <div class="small text-muted fw-semibold">
                                        Struktur ZIP yang disarankan:
                                    </div>

                                    <pre class="bg-light p-3 rounded mt-2 small mb-0">pilah-sampah.zip
├── index.html
├── css/
│   └── style.css
├── js/
│   └── game.js
└── assets/
    └── gambar.png</pre>

                                </div>


                                @if($gameSetting?->package_path)
                                    <div class="alert alert-warning small">
                                        <i class="bi bi-exclamation-triangle me-2"></i>

                                        Mengunggah paket baru akan mengganti paket sebelumnya
                                        setelah penyimpanan berhasil. Paket baru akan kembali
                                        berstatus KARANTINA.
                                    </div>
                                @endif


                                <button type="submit"
                                        class="btn btn-activity-primary"
                                        onclick="return confirm('Unggah paket game ini? Paket akan masuk karantina untuk pemeriksaan awal.')">

                                    <i class="bi bi-cloud-arrow-up me-1"></i>
                                    Unggah Paket Game

                                </button>

                            </form>

                        @else

                            <div class="alert alert-secondary mb-0">
                                <i class="bi bi-lock me-2"></i>
                                Pengelolaan paket game hanya tersedia untuk Super Admin.
                            </div>

                        @endif


                        {{-- ================================================= --}}
                        {{-- PERSETUJUAN / PENOLAKAN PAKET --}}
                        {{-- ================================================= --}}

                        @if($gameSetting?->package_path)

                            @if($packageStatus === 'quarantined' && $canManagePackage)

                                <hr class="my-4">

                                <h6 class="fw-semibold mb-3">
                                    <i class="bi bi-shield-check me-2"></i>
                                    Pemeriksaan dan Persetujuan Paket
                                </h6>

                                <div class="alert alert-warning">
                                    <i class="bi bi-shield-exclamation me-2"></i>

                                    Paket masih dalam karantina. Pastikan kamu telah
                                    meninjau paket sebelum memberikan keputusan.
                                </div>


                                <div class="d-flex flex-wrap gap-2">

                                    {{-- SETUJUI --}}
                                    <form action="{{ route('admin.activities.games.package.approve', $activity) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah kamu yakin ingin menyetujui paket game ini?')">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn btn-success">

                                            <i class="bi bi-check-circle me-1"></i>
                                            Setujui Paket

                                        </button>

                                    </form>


                                    {{-- TOLAK --}}
                                    <form action="{{ route('admin.activities.games.package.reject', $activity) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah kamu yakin ingin menolak paket game ini?')">

                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden"
                                               name="reason"
                                               value="Paket tidak memenuhi hasil pemeriksaan Super Admin.">

                                        <button type="submit" class="btn btn-danger">

                                            <i class="bi bi-x-circle me-1"></i>
                                            Tolak Paket

                                        </button>

                                    </form>

                                </div>


                            @elseif($packageStatus === 'approved')

                                <div class="alert alert-success mt-3 mb-0">

                                    <i class="bi bi-check-circle-fill me-2"></i>

                                    <strong>Paket telah disetujui.</strong>

                                    <div class="small mt-1">
                                        Paket menunggu tahap persiapan publikasi
                                        pada origin game yang terisolasi.
                                    </div>

                                </div>


                            @elseif($packageStatus === 'rejected')

                                <div class="alert alert-danger mt-3 mb-0">

                                    <i class="bi bi-x-circle-fill me-2"></i>

                                    <strong>Paket telah ditolak.</strong>

                                    <div class="small mt-1">
                                        Unggah paket baru apabila ingin mengajukan
                                        pemeriksaan ulang.
                                    </div>

                                </div>

                            @endif

                        @endif

                    </div>
                </div>


            </div>
        </div>

    </div>
</main>

@endsection
