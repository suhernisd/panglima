@extends('layouts.app')

@section('title', 'Edit Materi Pengetahuan | PANGLIMA')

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
                    <h1>Edit Materi Pengetahuan</h1>
                    <p class="text-muted mb-0">
                        Periksa dan perbarui informasi dalam basis pengetahuan AI PANDU.
                    </p>
                </div>

                <div class="admin-heading-icon">
                    <i class="bi bi-pencil-square"></i>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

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

            {{-- STATUS MATERI --}}
            <div class="role-form-card mb-4">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                    <div>
                        <h5 class="fw-bold mb-1">Status Materi</h5>
                        <p class="text-muted small mb-0">
                            Informasi status pengolahan dan publikasi materi.
                        </p>
                    </div>

                    <div class="d-flex gap-2 flex-wrap">
                        @if($document->publication_status === 'published')
                            <span class="badge bg-success">Diterbitkan</span>
                        @elseif($document->publication_status === 'archived')
                            <span class="badge bg-secondary">Diarsipkan</span>
                        @else
                            <span class="badge bg-warning text-dark">Draf</span>
                        @endif

                        @if($document->processing_status === 'processed')
                            <span class="badge bg-info text-dark">Sudah Diproses</span>
                        @elseif($document->processing_status === 'failed')
                            <span class="badge bg-danger">Gagal Diproses</span>
                        @else
                            <span class="badge bg-secondary">
                                {{ ucfirst($document->processing_status) }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="row g-3 small text-muted">
                    <div class="col-md-4">
                        <strong>Sumber Materi</strong><br>
                        {{ $document->source_type === 'upload' ? 'Unggahan File' : 'Input Manual' }}
                    </div>

                    <div class="col-md-4">
                        <strong>Dibuat</strong><br>
                        {{ $document->created_at?->format('d-m-Y H:i') ?? '-' }}
                    </div>

                    <div class="col-md-4">
                        <strong>Terakhir Diperbarui</strong><br>
                        {{ $document->updated_at?->format('d-m-Y H:i') ?? '-' }}
                    </div>
                </div>

            </div>

            {{-- FORM EDIT --}}
            <div class="role-form-card">

                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="role-form-icon">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Informasi Materi</h5>
                        <p class="text-muted small mb-0">
                            Perbarui identitas, sumber dokumen, dan isi pengetahuan.
                        </p>
                    </div>
                </div>

                <form action="{{ route('admin.ai-knowledge.documents.update', $document) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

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
                                    @selected(old('category_id', $document->category_id) == $category->id)>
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
                               value="{{ old('title', $document->title) }}"
                               required>

                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- DESKRIPSI --}}
                    <div class="mb-3">
                        <label for="description" class="form-label">
                            Ringkasan Materi
                        </label>

                        <textarea name="description"
                                  id="description"
                                  rows="3"
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $document->description) }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- FILE SUMBER --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            Dokumen Sumber
                        </label>

                        @if($document->source_type === 'upload' && $document->original_filename)
                            <div class="alert alert-light border d-flex align-items-center gap-3">
                                <i class="bi bi-file-earmark-pdf fs-2 text-danger"></i>

                                <div>
                                    <strong>{{ $document->original_filename }}</strong>
                                    <div class="small text-muted">
                                        Format: {{ strtoupper($document->file_type ?? '-') }}
                                        &bull;
                                        {{ $document->file_size ? number_format($document->file_size / 1048576, 2) . ' MB' : '-' }}
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-light border">
                                <i class="bi bi-pencil-square me-1"></i>
                                Materi ini dibuat melalui input manual.
                            </div>
                        @endif

                        <label for="document_file" class="form-label">
                            Ganti Dokumen (Opsional)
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
                            Format yang didukung: PDF, DOCX, TXT. Maksimal 20 MB.
                            Kosongkan jika tidak ingin mengganti dokumen sumber.
                        </div>
                    </div>

                    {{-- ISI PENGETAHUAN --}}
                    <div class="mb-3">
                        <label for="content" class="form-label">
                            Isi Pengetahuan <span class="text-danger">*</span>
                        </label>

                        <textarea name="content"
                                  id="content"
                                  rows="18"
                                  class="form-control @error('content') is-invalid @enderror">{{ old('content', $document->content) }}</textarea>

                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div class="form-text">
                            Isi ini merupakan teks yang akan digunakan sebagai sumber pengetahuan AI PANDU.
                            Admin dapat memperbaiki hasil ekstraksi dokumen di sini.
                        </div>
                    </div>

                    <div class="alert alert-info small">
                        <i class="bi bi-info-circle me-1"></i>
                        Jika isi atau dokumen sumber diperbarui, sistem akan membuat ulang
                        potongan pengetahuan (chunks). Materi yang sebelumnya diterbitkan
                        akan kembali menjadi Draf dan harus diterbitkan kembali.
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
                            Simpan Perubahan
                        </button>

                    </div>

                </form>
            </div>

        </div>
    </div>
</main>
@endsection
