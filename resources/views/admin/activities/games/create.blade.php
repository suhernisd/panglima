
@extends('layouts.app')

@section('title', 'Buat Game | PANGLIMA')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/activities.css') }}">
@endpush

@section('content')
<main class="admin-dashboard">
    <div class="admin-container admin-layout">

        {{-- SIDEBAR --}}
        @include('components.admin-navigation')

        {{-- KONTEN UTAMA --}}
        <div class="admin-content">

            <div class="admin-heading">
                <div>
                    <span class="admin-eyebrow">PENGELOLAAN AKTIVITAS</span>
                    <h1>Buat Game</h1>
                    <p>Tambahkan permainan edukatif baru ke dalam PANGLIMA.</p>
                </div>

                <div class="admin-heading-icon">
                    <i class="bi bi-controller"></i>
                </div>
            </div>

            <div class="activity-page">

                {{-- VALIDASI --}}
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show">
                        <strong>Periksa kembali data yang dimasukkan.</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form action="{{ route('admin.activities.games.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    {{-- INFORMASI GAME --}}
                    <div class="activity-panel mb-4">

                        <div class="activity-panel-header">
                            <h6>
                                <i class="bi bi-controller me-2"></i>
                                Informasi Game
                            </h6>
                        </div>

                        <div class="p-4">

                            <div class="mb-3">
                                <label for="title" class="form-label fw-semibold">
                                    Nama Game <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                       name="title"
                                       id="title"
                                       class="form-control @error('title') is-invalid @enderror"
                                       value="{{ old('title') }}"
                                       placeholder="Contoh: Pilah Sampah"
                                       required>

                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="literacy_domain_id" class="form-label fw-semibold">
                                    Domain Literasi <span class="text-danger">*</span>
                                </label>

                                <select name="literacy_domain_id"
                                        id="literacy_domain_id"
                                        class="form-select @error('literacy_domain_id') is-invalid @enderror"
                                        required>

                                    <option value="">Pilih domain literasi</option>

                                    @foreach($domains as $domain)
                                        <option value="{{ $domain->id }}"
                                            @selected(old('literacy_domain_id') == $domain->id)>
                                            {{ $domain->name }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('literacy_domain_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label fw-semibold">
                                    Deskripsi Game
                                </label>

                                <textarea name="description"
                                          id="description"
                                          rows="3"
                                          class="form-control"
                                          placeholder="Jelaskan gambaran permainan ini...">{{ old('description') }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label for="instructions" class="form-label fw-semibold">
                                    Petunjuk Permainan
                                </label>

                                <textarea name="instructions"
                                          id="instructions"
                                          rows="4"
                                          class="form-control"
                                          placeholder="Tuliskan cara bermain dan aturan permainan...">{{ old('instructions') }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label for="cover" class="form-label fw-semibold">
                                    Cover Game
                                </label>

                                <input type="file"
                                       name="cover"
                                       id="cover"
                                       class="form-control @error('cover') is-invalid @enderror"
                                       accept=".jpg,.jpeg,.png,.webp">

                                <small class="text-muted">
                                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                                </small>

                                @error('cover')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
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

                            <div class="mb-3">
                                <label for="target_level" class="form-label fw-semibold">
                                    Sasaran Pangkat Literasi <span class="text-danger">*</span>
                                </label>

                                <select name="target_level"
                                        id="target_level"
                                        class="form-select"
                                        required>

                                    <option value="all" @selected(old('target_level', 'all') === 'all')>
                                        Semua Pangkat
                                    </option>

                                    <option value="penjelajah" @selected(old('target_level') === 'penjelajah')>
                                        Penjelajah
                                    </option>

                                    <option value="cendekia" @selected(old('target_level') === 'cendekia')>
                                        Cendekia
                                    </option>

                                    <option value="ksatria" @selected(old('target_level') === 'ksatria')>
                                        Ksatria
                                    </option>

                                    <option value="panglima" @selected(old('target_level') === 'panglima')>
                                        Panglima
                                    </option>
                                </select>

                                <small class="text-muted">
                                    Sasaran hanya menjadi rekomendasi permainan, bukan syarat akses.
                                </small>
                            </div>

                            <div class="mb-3">
                                <label for="xp_track" class="form-label fw-semibold">
                                    Jalur XP <span class="text-danger">*</span>
                                </label>

                                <select name="xp_track"
                                        id="xp_track"
                                        class="form-select"
                                        required>

                                    <option value="">Pilih jalur XP</option>

                                    <option value="penjelajah" @selected(old('xp_track') === 'penjelajah')>
                                        Penjelajah
                                    </option>

                                    <option value="cendekia" @selected(old('xp_track') === 'cendekia')>
                                        Cendekia
                                    </option>

                                    <option value="ksatria" @selected(old('xp_track') === 'ksatria')>
                                        Ksatria
                                    </option>

                                    <option value="panglima" @selected(old('xp_track') === 'panglima')>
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

                            <div class="mb-3">
                                <label for="max_score" class="form-label fw-semibold">
                                    Skor Maksimal <span class="text-danger">*</span>
                                </label>

                                <input type="number"
                                       name="max_score"
                                       id="max_score"
                                       class="form-control"
                                       value="{{ old('max_score', 150) }}"
                                       min="1"
                                       required>

                                <small class="text-muted">
                                    Untuk Game Pilah Sampah: 30 objek × 5 poin = 150 poin.
                                </small>
                            </div>

                            <div class="mb-3">
                                <label for="time_limit_seconds" class="form-label fw-semibold">
                                    Batas Waktu (Detik)
                                </label>

                                <input type="number"
                                       name="time_limit_seconds"
                                       id="time_limit_seconds"
                                       class="form-control"
                                       value="{{ old('time_limit_seconds') }}"
                                       min="1"
                                       placeholder="Kosongkan jika tanpa batas waktu">
                            </div>

                            <div class="mb-3">
                                <label for="max_attempts" class="form-label fw-semibold">
                                    Maksimal Percobaan
                                </label>

                                <input type="number"
                                       name="max_attempts"
                                       id="max_attempts"
                                       class="form-control"
                                       value="{{ old('max_attempts') }}"
                                       min="1"
                                       placeholder="Kosongkan jika tidak dibatasi">
                            </div>

                        </div>
                    </div>

                    {{-- INFORMASI PAKET --}}
                    <div class="activity-panel mb-4">

                        <div class="activity-panel-header">
                            <h6>
                                <i class="bi bi-file-earmark-zip me-2"></i>
                                Paket Game
                            </h6>
                        </div>

                        <div class="p-4">
                            <div class="alert alert-info mb-0">
                                <i class="bi bi-info-circle me-2"></i>

                                Paket Game tidak diunggah pada tahap ini.
                                Setelah aktivitas dibuat, pengelolaan paket ZIP
                                akan tersedia melalui halaman edit dan dibatasi
                                untuk Super Admin.
                            </div>
                        </div>

                    </div>

                    {{-- TOMBOL --}}
                    <div class="d-flex justify-content-between flex-wrap gap-2">

                        <a href="{{ route('admin.activities.games.index') }}"
                           class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-activity-primary">
                            <i class="bi bi-save me-1"></i>
                            Simpan Game
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>
</main>
@endsection
