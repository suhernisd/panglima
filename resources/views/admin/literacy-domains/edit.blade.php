
@extends('layouts.app')

@section('title', 'Edit Domain Literasi | PANGLIMA')


@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush


@section('content')
<main class="admin-dashboard">
    <div class="admin-container admin-layout">

        @include('components.admin-navigation')

        <div class="admin-content">

            <div class="admin-heading">
                <div>
                    <span class="admin-eyebrow">BANK SOAL PANGLIMA</span>
                    <h1>Edit Domain Literasi</h1>
                    <p>Perbarui informasi domain literasi.</p>
                </div>

                <div class="admin-heading-icon">
                    <i class="bi bi-pencil-square"></i>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-3 p-md-4">

                    <form action="{{ route('admin.literacy-domains.update', $literacyDomain) }}"
                          method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nama Domain Literasi
                            </label>

                            <input type="text"
                                   name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $literacyDomain->name) }}"
                                   required>

                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Ikon Bootstrap
                            </label>

                            <input type="text"
                                   name="icon"
                                   class="form-control @error('icon') is-invalid @enderror"
                                   value="{{ old('icon', $literacyDomain->icon) }}"
                                   placeholder="Contoh: bi-book">

                            @error('icon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Deskripsi
                            </label>

                            <textarea name="description"
                                      rows="3"
                                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $literacyDomain->description) }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Urutan Tampilan
                            </label>

                            <input type="number"
                                   name="sort_order"
                                   class="form-control @error('sort_order') is-invalid @enderror"
                                   value="{{ old('sort_order', $literacyDomain->sort_order) }}"
                                   min="0">

                            @error('sort_order')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check form-switch mb-4">
                            <input type="hidden" name="is_active" value="0">

                            <input class="form-check-input"
                                   type="checkbox"
                                   name="is_active"
                                   value="1"
                                   id="is_active"
                                   @checked(old('is_active', $literacyDomain->is_active))>

                            <label class="form-check-label fw-semibold"
                                   for="is_active">
                                Aktif
                            </label>
                        </div>

                        <div class="d-flex gap-2 flex-wrap">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i>
                                Simpan Perubahan
                            </button>

                            <a href="{{ route('admin.literacy-domains.index') }}"
                               class="btn btn-light">
                                Kembali
                            </a>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</main>
@endsection
