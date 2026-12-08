@extends('layouts.app')

@section('title', 'Edit Buku')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

@section('content')

@php
    $activeFile = $book->files
        ->where('is_active', true)
        ->where('file_type', 'pdf')
        ->sortByDesc('id')
        ->first();

    $keywords = is_array($book->keywords)
        ? implode(', ', $book->keywords)
        : '';
@endphp

<main class="admin-dashboard">
    <div class="admin-container admin-layout">

        @include('components.admin-navigation')

        <div class="admin-content">

            <div class="container-fluid py-3">

                {{-- HEADER --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold mb-1">Edit Buku</h4>
                        <p class="text-muted mb-0">
                            Perbarui informasi koleksi perpustakaan digital.
                        </p>
                    </div>

                    <a href="{{ route('admin.books.index') }}"
                       class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>

                {{-- VALIDASI --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Periksa kembali data berikut:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.books.update', $book) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="row g-4">

                        <div class="col-lg-8">

                            {{-- INFORMASI BUKU --}}
                            <div class="card border-0 shadow-sm mb-4">
                                <div class="card-header bg-white py-3">
                                    <h6 class="fw-bold mb-0">
                                        <i class="bi bi-book me-2"></i>
                                        Informasi Buku
                                    </h6>
                                </div>

                                <div class="card-body">

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">
                                            Judul Buku <span class="text-danger">*</span>
                                        </label>
                                        <input type="text"
                                               name="title"
                                               class="form-control"
                                               value="{{ old('title', $book->title) }}"
                                               required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Subjudul</label>
                                        <input type="text"
                                               name="subtitle"
                                               class="form-control"
                                               value="{{ old('subtitle', $book->subtitle) }}">
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Kategori</label>
                                            <select name="book_category_id"
                                                    class="form-select">
                                                <option value="">Pilih kategori</option>

                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->id }}"
                                                        @selected(old('book_category_id', $book->book_category_id) == $category->id)>
                                                        {{ $category->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">ISBN</label>
                                            <input type="text"
                                                   name="isbn"
                                                   class="form-control"
                                                   value="{{ old('isbn', $book->isbn) }}">
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Sinopsis</label>
                                        <textarea name="synopsis"
                                                  rows="5"
                                                  class="form-control">{{ old('synopsis', $book->synopsis) }}</textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Kata Kunci</label>
                                        <input type="text"
                                               name="keywords"
                                               class="form-control"
                                               value="{{ old('keywords', $keywords) }}"
                                               placeholder="Contoh: literasi, pendidikan, Sumedang">
                                        <small class="text-muted">
                                            Pisahkan dengan tanda koma.
                                        </small>
                                    </div>

                                </div>
                            </div>

                            {{-- DATA PENERBITAN --}}
                            <div class="card border-0 shadow-sm mb-4">
                                <div class="card-header bg-white py-3">
                                    <h6 class="fw-bold mb-0">
                                        <i class="bi bi-journal-text me-2"></i>
                                        Data Penerbitan
                                    </h6>
                                </div>

                                <div class="card-body">
                                    <div class="row">

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Penerbit</label>
                                            <input type="text"
                                                   name="publisher"
                                                   class="form-control"
                                                   value="{{ old('publisher', $book->publisher) }}">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Kota Terbit</label>
                                            <input type="text"
                                                   name="publication_city"
                                                   class="form-control"
                                                   value="{{ old('publication_city', $book->publication_city) }}">
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Tahun Terbit</label>
                                            <input type="number"
                                                   name="publication_year"
                                                   class="form-control"
                                                   value="{{ old('publication_year', $book->publication_year) }}"
                                                   min="1000"
                                                   max="2100">
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Edisi</label>
                                            <input type="text"
                                                   name="edition"
                                                   class="form-control"
                                                   value="{{ old('edition', $book->edition) }}">
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Cetakan</label>
                                            <input type="text"
                                                   name="printing"
                                                   class="form-control"
                                                   value="{{ old('printing', $book->printing) }}">
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Bahasa</label>
                                            <input type="text"
                                                   name="language"
                                                   class="form-control"
                                                   value="{{ old('language', $book->language) }}">
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Jumlah Halaman</label>
                                            <input type="number"
                                                   name="page_count"
                                                   class="form-control"
                                                   value="{{ old('page_count', $book->page_count) }}"
                                                   min="1">
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Dimensi Buku</label>
                                            <input type="text"
                                                   name="dimension"
                                                   class="form-control"
                                                   value="{{ old('dimension', $book->dimension) }}"
                                                   placeholder="Contoh: 14 x 21 cm">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Klasifikasi DDC</label>
                                            <input type="text"
                                                   name="ddc_classification"
                                                   class="form-control"
                                                   value="{{ old('ddc_classification', $book->ddc_classification) }}">
                                        </div>

                                    </div>
                                </div>
                            </div>

                            {{-- FILE DIGITAL --}}
                            <div class="card border-0 shadow-sm mb-4">
                                <div class="card-header bg-white py-3">
                                    <h6 class="fw-bold mb-0">
                                        <i class="bi bi-file-earmark-pdf me-2"></i>
                                        File Buku Digital
                                    </h6>
                                </div>

                                <div class="card-body">

                                    {{-- FILE LAMA --}}
                                    @if ($activeFile)
                                        <div class="alert alert-light border mb-3">
                                            <div class="d-flex align-items-start gap-2">
                                                <i class="bi bi-file-earmark-pdf text-danger fs-4"></i>

                                                <div>
                                                    <div class="fw-semibold">
                                                        {{ $activeFile->original_filename }}
                                                    </div>

                                                    <small class="text-muted">
                                                        {{ $activeFile->file_size
                                                            ? number_format($activeFile->file_size / 1048576, 2) . ' MB'
                                                            : 'Ukuran tidak tersedia' }}
                                                    </small>

                                                    <div class="mt-1">
                                                        <span class="badge bg-success">
                                                            PDF Aktif
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="alert alert-warning">
                                            <i class="bi bi-exclamation-circle me-1"></i>
                                            Belum ada file PDF aktif.
                                        </div>
                                    @endif

                                    {{-- UPLOAD PDF BARU --}}
                                    <div class="mb-3">
                                        <label class="form-label">
                                            {{ $activeFile ? 'Ganti File PDF' : 'Unggah PDF' }}
                                        </label>

                                        <input type="file"
                                               name="file"
                                               class="form-control"
                                               accept="application/pdf">

                                        <small class="text-muted">
                                            Format PDF, maksimal 50 MB.
                                            Kosongkan jika tidak ingin mengganti file.
                                        </small>
                                    </div>

                                    <hr>

                                    {{-- PENGATURAN FILE --}}
                                    <h6 class="fw-semibold mb-3">
                                        Pengaturan Akses PDF
                                    </h6>

                                    <div class="row">

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Jenis Akses</label>

                                            <select name="access_type"
                                                    class="form-select">

                                                <option value="registered"
                                                    @selected(old('access_type', $activeFile?->access_type ?? 'registered') == 'registered')>
                                                    Anggota terdaftar
                                                </option>

                                                <option value="open_access"
                                                    @selected(old('access_type', $activeFile?->access_type ?? 'registered') == 'open_access')>
                                                    Akses terbuka
                                                </option>

                                                <option value="restricted"
                                                    @selected(old('access_type', $activeFile?->access_type ?? 'registered') == 'restricted')>
                                                    Terbatas
                                                </option>

                                            </select>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">
                                                Maksimal Pembaca Bersamaan
                                            </label>

                                            <input type="number"
                                                   name="max_concurrent_access"
                                                   class="form-control"
                                                   value="{{ old('max_concurrent_access', $activeFile?->max_concurrent_access) }}"
                                                   min="1"
                                                   placeholder="Kosong = tanpa batas">
                                        </div>

                                    </div>

                                    {{-- IZIN UNDUH --}}
                                    <div class="border rounded p-3 mb-3">
                                        <div class="form-check form-switch">
                                            <input type="checkbox"
                                                   name="allow_download"
                                                   value="1"
                                                   class="form-check-input"
                                                   id="allowDownload"
                                                   @checked(old('allow_download', $activeFile?->allow_download ?? false))>

                                            <label class="form-check-label fw-semibold"
                                                   for="allowDownload">
                                                Izinkan anggota mengunduh file PDF
                                            </label>
                                        </div>

                                        <small class="text-muted d-block mt-2">
                                            Jika diaktifkan, anggota dapat mengunduh PDF.
                                            Jika tidak, PDF hanya dapat dibaca secara online.
                                        </small>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Pemegang Hak Cipta</label>

                                        <input type="text"
                                               name="rights_holder"
                                               class="form-control"
                                               value="{{ old('rights_holder', $activeFile?->rights_holder) }}">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Lisensi</label>

                                        <input type="text"
                                               name="license_name"
                                               class="form-control"
                                               value="{{ old('license_name', $activeFile?->license_name) }}"
                                               placeholder="Contoh: Hak cipta penerbit">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Catatan Lisensi</label>

                                        <textarea name="license_notes"
                                                  rows="3"
                                                  class="form-control">{{ old('license_notes', $activeFile?->license_notes) }}</textarea>
                                    </div>

                                </div>
                            </div>

                        </div>

                        {{-- SAMPUL --}}
                        <div class="col-lg-4">

                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white py-3">
                                    <h6 class="fw-bold mb-0">
                                        <i class="bi bi-image me-2"></i>
                                        Sampul Buku
                                    </h6>
                                </div>

                                <div class="card-body">

                                    <div class="text-center mb-3">
                                        <img id="coverPreview"
                                             src="{{ $book->cover_path
                                                ? asset('storage/' . $book->cover_path)
                                                : 'https://placehold.co/240x320?text=Cover+Buku' }}"
                                             class="img-fluid rounded border"
                                             style="max-height:320px; object-fit:contain;"
                                             alt="Pratinjau sampul">
                                    </div>

                                    <input type="file"
                                           name="cover"
                                           class="form-control"
                                           accept="image/jpeg,image/png,image/webp"
                                           onchange="previewCover(event)">

                                    <small class="text-muted d-block mt-2">
                                        JPG, PNG, atau WEBP. Maksimal 2 MB.
                                        Kosongkan jika tidak ingin mengganti sampul.
                                    </small>

                                </div>
                            </div>

                            {{-- STATUS --}}
                            <div class="card border-0 shadow-sm mt-3">
                                <div class="card-body">

                                    <div class="text-muted small mb-1">
                                        Status Buku
                                    </div>

                                    @if ($book->status === 'published')
                                        <span class="badge bg-success">
                                            Sudah Diterbitkan
                                        </span>
                                    @elseif ($book->status === 'archived')
                                        <span class="badge bg-secondary">
                                            Diarsipkan
                                        </span>
                                    @else
                                        <span class="badge bg-warning text-dark">
                                            Draf
                                        </span>
                                    @endif

                                    <small class="text-muted d-block mt-2">
                                        Pengubahan data tidak mengubah status penerbitan buku.
                                    </small>

                                </div>
                            </div>

                        </div>

                    </div>

                    {{-- TOMBOL --}}
                    <div class="d-flex justify-content-end gap-2 mt-3 mb-4">

                        <a href="{{ route('admin.books.index') }}"
                           class="btn btn-light border">
                            Batal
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

@push('scripts')
<script>
function previewCover(event) {
    const file = event.target.files[0];

    if (file) {
        document.getElementById('coverPreview').src =
            URL.createObjectURL(file);
    }
}
</script>
@endpush