@extends('layouts.app')

@section('title', 'Edit Kategori Pengetahuan AI | PANGLIMA')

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
                    <span class="admin-eyebrow">MANAJEMEN PENGETAHUAN AI</span>
                    <h1>Edit Kategori</h1>
                    <p>Perbarui informasi kategori pengetahuan AI PANDU.</p>
                </div>

                <div class="admin-heading-icon">
                    <i class="bi bi-pencil-square"></i>
                </div>
            </div>

            <section class="admin-section">

                <div class="admin-section-heading">
                    <div>
                        <h2>Perbarui Informasi Kategori</h2>
                        <p>Ubah informasi kategori sesuai kebutuhan.</p>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-3 p-md-4">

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

                        <form action="{{ route('admin.ai-knowledge.categories.update', $category) }}"
                              method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold">
                                    Nama Kategori <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       name="name"
                                       id="name"
                                       class="form-control"
                                       value="{{ old('name', $category->name) }}"
                                       maxlength="150"
                                       required>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label fw-semibold">
                                    Deskripsi
                                </label>
                                <textarea name="description"
                                          id="description"
                                          class="form-control"
                                          rows="3">{{ old('description', $category->description) }}</textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="icon" class="form-label fw-semibold">
                                        Ikon Bootstrap
                                    </label>
                                    <input type="text"
                                           name="icon"
                                           id="icon"
                                           class="form-control"
                                           value="{{ old('icon', $category->icon) }}"
                                           placeholder="bi bi-journal-bookmark">
                                    <small class="text-muted">
                                        Contoh: bi bi-robot, bi bi-book, bi bi-building.
                                    </small>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="sort_order" class="form-label fw-semibold">
                                        Urutan Tampilan
                                    </label>
                                    <input type="number"
                                           name="sort_order"
                                           id="sort_order"
                                           class="form-control"
                                           value="{{ old('sort_order', $category->sort_order) }}"
                                           min="0">
                                </div>
                            </div>

                            <div class="border rounded-3 p-3 mb-4">
                                <div class="form-check form-switch">
                                    <input type="hidden" name="is_active" value="0">

                                    <input class="form-check-input"
                                           type="checkbox"
                                           role="switch"
                                           name="is_active"
                                           id="is_active"
                                           value="1"
                                           @checked((string) old('is_active', (int) $category->is_active) === '1')>

                                    <label class="form-check-label fw-semibold"
                                           for="is_active">
                                        Aktifkan kategori
                                    </label>
                                </div>

                                <small class="text-muted">
                                    Kategori aktif dapat dipilih ketika membuat materi pengetahuan.
                                </small>
                            </div>

                            <div class="d-flex justify-content-between flex-wrap gap-2">
                                <a href="{{ route('admin.ai-knowledge.categories.index') }}"
                                   class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left me-1"></i>
                                    Kembali
                                </a>

                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save me-1"></i>
                                    Perbarui Kategori
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

            </section>
        </div>
    </div>
</main>
@endsection
