@extends('layouts.app')

@section('title', 'Tambah Materi Pengetahuan | PANGLIMA')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin/panglima-roles-permissions.css') }}">
@endpush

@section('content')
<main class="admin-dashboard role-management">
    <div class="admin-container admin-layout">

        @include('components.admin-navigation')

        <div class="admin-content">

            <div class="admin-heading">
                <div>
                    <span class="admin-eyebrow">LAYANAN AI PANDU</span>
                    <h1>Tambah Materi Pengetahuan</h1>
                    <p class="text-muted mb-0">
                        Tambahkan informasi baru sebagai sumber pengetahuan AI PANDU.
                    </p>
                </div>

                <div class="admin-heading-icon">
                    <i class="bi bi-journal-plus"></i>
                </div>
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali isian berikut:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="role-form-card">

                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="role-form-icon">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Informasi Materi</h5>
                        <p class="text-muted small mb-0">
                            Lengkapi identitas dan pilih cara memasukkan materi.
                        </p>
                    </div>
                </div>

                <form action="{{ route('admin.ai-knowledge.documents.store') }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf

                    {{-- KATEGORI --}}
                    <div class="mb-3">
                        <label for="category_id" class="form-label">
                            Kategori Pengetahuan <span class="text-danger">*</span>
                        </label>

                        <select name="category_id"
                                id="category_id"
                                class="form-select @error('category_id') is-invalid @enderror"
                                required>
                            <option value="">Pilih kategori</option>

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected(old('category_id') == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- JUDUL --}}
                    <div class="mb-3">
                        <label for="title" class="form-label">
                            Judul Materi <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="title"
                               id="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title') }}"
                               placeholder="Contoh: Mengenal Portal PANGLIMA"
                               required>

                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- RINGKASAN --}}
                    <div class="mb-4">
                        <label for="description" class="form-label">
                            Ringkasan Materi
                        </label>

                        <textarea name="description"
                                  id="description"
                                  rows="3"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Tuliskan ringkasan singkat materi...">{{ old('description') }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- METODE INPUT --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Cara Memasukkan Materi
                        </label>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="border rounded-3 p-3 d-flex gap-2 h-100 w-100"
                                       for="method_manual"
                                       style="cursor:pointer;">
                                    <input class="form-check-input mt-1"
                                           type="radio"
                                           name="input_method"
                                           id="method_manual"
                                           value="manual"
                                           @checked(old('input_method', 'manual') === 'manual')>
                                    <span>
                                        <strong class="d-block">
                                            <i class="bi bi-pencil-square me-1"></i>
                                            Input Manual
                                        </strong>
                                        <small class="text-muted">
                                            Menulis atau menempelkan isi pengetahuan secara langsung.
                                        </small>
                                    </span>
                                </label>
                            </div>

                            <div class="col-md-6">
                                <label class="border rounded-3 p-3 d-flex gap-2 h-100 w-100"
                                       for="method_upload"
                                       style="cursor:pointer;">
                                    <input class="form-check-input mt-1"
                                           type="radio"
                                           name="input_method"
                                           id="method_upload"
                                           value="upload"
                                           @checked(old('input_method') === 'upload')>
                                    <span>
                                        <strong class="d-block">
                                            <i class="bi bi-cloud-arrow-up me-1"></i>
                                            Upload Dokumen
                                        </strong>
                                        <small class="text-muted">
                                            Mengambil isi materi dari dokumen PDF, DOCX, atau TXT.
                                        </small>
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>

                    {{-- INPUT MANUAL --}}
                    <div id="manual-section" class="mb-3">
                        <label for="content" class="form-label">
                            Isi Pengetahuan <span class="text-danger">*</span>
                        </label>

                        <textarea name="content"
                                  id="content"
                                  rows="16"
                                  class="form-control @error('content') is-invalid @enderror"
                                  placeholder="Tuliskan materi pengetahuan secara lengkap dan terstruktur...">{{ old('content') }}</textarea>

                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div class="form-text">
                            Gunakan bahasa yang jelas, faktual, dan mudah dipahami.
                        </div>
                    </div>

                    {{-- UPLOAD DOKUMEN --}}
                    <div id="upload-section" class="mb-3" hidden>
                        <label for="document_file" class="form-label">
                            Pilih Dokumen <span class="text-danger">*</span>
                        </label>

                        <input type="file"
                               name="document_file"
                               id="document_file"
                               class="form-control @error('document_file') is-invalid @enderror"
                               accept=".pdf,.docx,.txt">

                        @error('document_file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div class="form-text">
                            Format yang didukung PDF, DOCX, dan TXT. Maksimal 20 MB.
                            Sistem akan mengekstrak teks dari dokumen secara otomatis.
                        </div>

                        <div class="alert alert-info small mt-3 mb-0">
                            <i class="bi bi-info-circle me-1"></i>
                            PDF hasil scan yang hanya berupa gambar belum dapat dibaca
                            karena fitur OCR belum tersedia.
                        </div>
                    </div>

                    <div class="alert alert-info small">
                        <i class="bi bi-info-circle me-1"></i>
                        Materi akan disimpan sebagai Draf. Admin dapat memeriksa hasil
                        ekstraksi atau isi materi, kemudian menerbitkannya agar dapat
                        digunakan oleh AI PANDU.
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-between flex-wrap gap-2">
                        <a href="{{ route('admin.ai-knowledge.documents.index') }}"
                           class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>
                            Simpan sebagai Draf
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const manualRadio = document.getElementById('method_manual');
    const uploadRadio = document.getElementById('method_upload');

    const manualSection = document.getElementById('manual-section');
    const uploadSection = document.getElementById('upload-section');

    const contentInput = document.getElementById('content');
    const fileInput = document.getElementById('document_file');

    function updateInputMethod() {
        const isUpload = uploadRadio.checked;

        manualSection.hidden = isUpload;
        uploadSection.hidden = !isUpload;

        contentInput.required = !isUpload;
        fileInput.required = isUpload;

        if (isUpload) {
            contentInput.disabled = true;
        } else {
            contentInput.disabled = false;
            fileInput.value = '';
        }
    }

    manualRadio.addEventListener('change', updateInputMethod);
    uploadRadio.addEventListener('change', updateInputMethod);

    updateInputMethod();
});
</script>
@endpush
