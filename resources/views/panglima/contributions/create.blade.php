
@extends('layouts.app')

@section('title', 'Ajukan Kontribusi | PANGLIMA')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/panglima-contributions.css') }}">
@endpush

@section('content')
<div class="container py-4 contribution-page">

    <div class="mb-4">
        <a href="{{ route('panglima.contributions.index') }}"
           class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Kontribusi Saya
        </a>

        <div class="mt-3">
            <div class="text-uppercase small fw-bold text-secondary mb-1">
                PANGLIMA · KONTRIBUSI LITERASI
            </div>
            <h1 class="h3 fw-bold mb-1">Ajukan Kontribusi</h1>
            <p class="text-muted mb-0">
                Dokumentasikan kegiatan literasi yang telah kamu lakukan.
            </p>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong><i class="bi bi-exclamation-circle me-1"></i>
                Pengajuan belum dapat dikirim.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('panglima.contributions.store') }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf

        <div class="contribution-form-card mb-4">
            <div class="contribution-form-heading">
                <span class="contribution-form-icon">
                    <i class="bi bi-pencil-square"></i>
                </span>
                <div>
                    <h2 class="h5 fw-bold mb-1">Informasi Kegiatan</h2>
                    <p class="text-muted small mb-0">
                        Lengkapi informasi kontribusi yang kamu lakukan.
                    </p>
                </div>
            </div>

            <div class="mb-3">
                <label for="contribution_type_id" class="form-label fw-semibold">
                    Jenis Kontribusi <span class="text-danger">*</span>
                </label>
                <select name="contribution_type_id"
                        id="contribution_type_id"
                        class="form-select @error('contribution_type_id') is-invalid @enderror"
                        required>
                    <option value="">Pilih jenis kontribusi</option>
                    @foreach($contributionTypes as $type)
                        <option value="{{ $type->id }}"
                            @selected(old('contribution_type_id') == $type->id)>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
                @error('contribution_type_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="literacy_domain_id" class="form-label fw-semibold">
                    Bidang Literasi <span class="text-danger">*</span>
                </label>
                <select name="literacy_domain_id"
                        id="literacy_domain_id"
                        class="form-select @error('literacy_domain_id') is-invalid @enderror"
                        required>
                    <option value="">Pilih bidang literasi</option>
                    @foreach($literacyDomains as $domain)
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
                <label for="title" class="form-label fw-semibold">
                    Judul Kegiatan <span class="text-danger">*</span>
                </label>
                <input type="text"
                       name="title"
                       id="title"
                       maxlength="180"
                       value="{{ old('title') }}"
                       class="form-control @error('title') is-invalid @enderror"
                       placeholder="Contoh: Gerakan Membaca Bersama di Desa"
                       required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-0">
                <label for="description" class="form-label fw-semibold">
                    Cerita atau Deskripsi Kegiatan
                </label>
                <textarea name="description"
                          id="description"
                          rows="5"
                          class="form-control @error('description') is-invalid @enderror"
                          placeholder="Ceritakan waktu, tempat, peserta, dan kegiatan literasi yang dilakukan...">{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="contribution-form-card mb-4">
            <div class="contribution-form-heading">
                <span class="contribution-form-icon">
                    <i class="bi bi-folder-check"></i>
                </span>
                <div>
                    <h2 class="h5 fw-bold mb-1">Bukti Kegiatan</h2>
                    <p class="text-muted small mb-0">
                        Foto dan jurnal kegiatan wajib disertakan.
                    </p>
                </div>
            </div>

            <div class="contribution-upload-box mb-4">
                <label for="photo_evidence" class="form-label fw-semibold">
                    <i class="bi bi-images me-1"></i>
                    Foto Kegiatan <span class="text-danger">*</span>
                </label>

                <input type="file"
                       name="photo_evidence[]"
                       id="photo_evidence"
                       class="form-control @error('photo_evidence') is-invalid @enderror"
                       accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                       multiple
                       required>

                <div class="form-text">
                    JPG, JPEG, atau PNG. Minimal 1 dan maksimal 5 foto.
                    Maksimal 10 MB per foto.
                </div>

                @error('photo_evidence')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror

                @error('photo_evidence.*')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror

                <div id="photo-preview" class="contribution-photo-preview"></div>
            </div>

            <div class="contribution-upload-box">
                <label for="journal_evidence" class="form-label fw-semibold">
                    <i class="bi bi-file-earmark-pdf me-1"></i>
                    Jurnal Kegiatan <span class="text-danger">*</span>
                </label>

                <input type="file"
                       name="journal_evidence"
                       id="journal_evidence"
                       class="form-control @error('journal_evidence') is-invalid @enderror"
                       accept=".pdf,application/pdf"
                       required>

                <div class="form-text">
                    Wajib PDF. Maksimal 20 MB.
                </div>

                @error('journal_evidence')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror

                <div id="journal-preview" class="small text-muted mt-2"></div>
            </div>
        </div>

        <div class="contribution-info mb-4">
            <div class="d-flex gap-3">
                <i class="bi bi-info-circle-fill fs-4 text-warning"></i>
                <div>
                    <strong>Informasi verifikasi</strong>
                    <p class="small text-muted mb-0 mt-1">
                        Pengajuan akan diperiksa oleh admin. XP diberikan setelah
                        kontribusi disetujui. Jika ada perbaikan, kamu dapat
                        mengirimkan revisi melalui halaman detail pengajuan.
                    </p>
                </div>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-end gap-2 mb-4">
            <a href="{{ route('panglima.contributions.index') }}"
               class="btn btn-light border px-4">
                Batal
            </a>

            <button type="submit" class="btn btn-primary contribution-primary-btn px-4">
                <i class="bi bi-send me-1"></i>
                Kirim Pengajuan
            </button>
        </div>
    </form>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const photoInput = document.getElementById('photo_evidence');
    const photoPreview = document.getElementById('photo-preview');
    const journalInput = document.getElementById('journal_evidence');
    const journalPreview = document.getElementById('journal-preview');

    photoInput?.addEventListener('change', function () {
        photoPreview.innerHTML = '';

        const files = Array.from(this.files || []);

        if (files.length > 5) {
            alert('Maksimal 5 foto kegiatan.');
            this.value = '';
            return;
        }

        files.forEach(function (file) {
            if (!file.type.startsWith('image/')) return;

            const image = document.createElement('img');
            image.src = URL.createObjectURL(file);
            image.alt = 'Pratinjau foto kegiatan';
            photoPreview.appendChild(image);
        });
    });

    journalInput?.addEventListener('change', function () {
        const file = this.files?.[0];

        journalPreview.textContent = file
            ? 'Jurnal dipilih: ' + file.name
            : '';
    });
});
</script>
@endpush
