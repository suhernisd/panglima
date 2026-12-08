
@extends('layouts.app')

@section('title', $pageTitle)

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin/panglima-roles-permissions.css') }}">
@endpush

@section('content')
<main class="admin-dashboard role-management">
    <div class="admin-container">

        <div class="admin-heading">
            <div>
                <h1>{{ $pageTitle }}</h1>
                <p class="text-muted mb-0">
                    Lengkapi informasi modul yang akan digunakan untuk mengelompokkan permission.
                </p>
            </div>

            <a href="{{ route('admin.modules.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali
            </a>
        </div>

        <div class="role-form-card">
            <form method="POST"
                  action="{{ $module->exists
                    ? route('admin.modules.update', $module)
                    : route('admin.modules.store') }}">

                @csrf

                @if($module->exists)
                    @method('PUT')
                @endif

                <div class="mb-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="role-form-icon">
                            <i class="bi bi-grid-3x3-gap"></i>
                        </div>
                        <div>
                            <h5 class="mb-1">Informasi Modul</h5>
                            <p class="text-muted small mb-0">
                                Identitas dan pengaturan modul PANGLIMA.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label for="display_name" class="form-label">
                            Nama Tampilan <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="display_name"
                               id="display_name"
                               class="form-control @error('display_name') is-invalid @enderror"
                               value="{{ old('display_name', $module->display_name) }}"
                               placeholder="Contoh: Perpustakaan Digital"
                               required>

                        @error('display_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="name" class="form-label">
                            Nama Teknis <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="name"
                               id="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $module->name) }}"
                               placeholder="Contoh: digital-library"
                               required>

                        <small class="text-muted">
                            Gunakan huruf kecil, angka, tanda hubung, atau garis bawah.
                        </small>

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="icon" class="form-label">
                            Ikon Bootstrap
                        </label>

                        <input type="text"
                               name="icon"
                               id="icon"
                               class="form-control @error('icon') is-invalid @enderror"
                               value="{{ old('icon', $module->icon) }}"
                               placeholder="Contoh: bi-book">

                        <small class="text-muted">
                            Isi nama ikon Bootstrap Icons, misalnya bi-book.
                        </small>

                        @error('icon')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="sort_order" class="form-label">
                            Urutan Tampilan <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="sort_order"
                               id="sort_order"
                               class="form-control @error('sort_order') is-invalid @enderror"
                               value="{{ old('sort_order', $module->sort_order ?? 0) }}"
                               min="0"
                               required>

                        @error('sort_order')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label">
                            Deskripsi Modul
                        </label>

                        <textarea name="description"
                                  id="description"
                                  rows="4"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Jelaskan fungsi dan cakupan modul ini...">{{ old('description', $module->description) }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input type="checkbox"
                                   name="is_active"
                                   id="is_active"
                                   value="1"
                                   class="form-check-input"
                                   @checked(old('is_active', $module->exists ? $module->is_active : true))>

                            <label for="is_active" class="form-check-label fw-semibold">
                                Modul Aktif
                            </label>

                            <div class="text-muted small">
                                Modul nonaktif tidak digunakan dalam pengelompokan permission aktif.
                            </div>
                        </div>
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.modules.index') }}"
                       class="btn btn-outline-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>
                        {{ $module->exists ? 'Simpan Perubahan' : 'Simpan Modul' }}
                    </button>
                </div>

            </form>
        </div>

    </div>
</main>
@endsection
