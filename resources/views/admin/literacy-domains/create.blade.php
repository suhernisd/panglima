
@extends('layouts.app')

@section('title', 'Tambah Domain Literasi | PANGLIMA')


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
                    <h1>Tambah Domain Literasi</h1>
                    <p>Tambahkan kategori utama literasi baru.</p>
                </div>

                <div class="admin-heading-icon">
                    <i class="bi bi-plus-circle"></i>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-3 p-md-4">

                    <form action="{{ route('admin.literacy-domains.store') }}"
                          method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nama Domain Literasi
                            </label>

                            <input type="text"
                                   name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}"
                                   placeholder="Contoh: Literasi Baca"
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
                                   value="{{ old('icon') }}"
                                   placeholder="Contoh: bi-book">

                            <small class="text-muted">
                                Isi nama ikon Bootstrap Icons tanpa awalan bi.
                                Contoh: bi-book, bi-laptop, bi-cash-coin.
                            </small>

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
                                      class="form-control @error('description') is-invalid @enderror"
                                      placeholder="Deskripsi domain literasi...">{{ old('description') }}</textarea>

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
                                   value="{{ old('sort_order', 0) }}"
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
                                   @checked(old('is_active', 1))>

                            <label class="form-check-label fw-semibold"
                                   for="is_active">
                                Aktif
                            </label>
                        </div>

                        <div class="d-flex gap-2 flex-wrap">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i>
                                Simpan Domain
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
