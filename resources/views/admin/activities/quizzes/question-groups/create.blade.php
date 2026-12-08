
@extends('layouts.app')

@section('title', 'Manajemen Group Soal | PANGLIMA')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush


@section('content')
<main class="admin-dashboard">
    <div class="admin-container admin-layout">
        @include('components.admin-navigation')

        <div class="admin-content">
            <div class="mb-4">
                <a href="{{ route('admin.question-groups.index') }}"
                   class="text-decoration-none">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>

                <h2 class="mt-3 mb-1">Tambah Kelompok Judul</h2>
                <p class="text-muted mb-0">
                    Buat kelompok soal berdasarkan judul atau sumber bacaan.
                </p>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('admin.question-groups.store') }}"
                          method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Topik <span class="text-danger">*</span>
                            </label>

                            <select name="question_topic_id"
                                    class="form-select @error('question_topic_id') is-invalid @enderror"
                                    required>
                                <option value="">Pilih Topik</option>
                                @foreach($topics as $topic)
                                    <option value="{{ $topic->id }}"
                                        @selected(old('question_topic_id') == $topic->id)>
                                        {{ $topic->literacyDomain?->name }}
                                        — {{ $topic->name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('question_topic_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nama Kelompok Judul <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="title"
                                   value="{{ old('title') }}"
                                   class="form-control @error('title') is-invalid @enderror"
                                   placeholder="Contoh: Legenda Sangkuriang"
                                   required>

                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Deskripsi / Sumber Bacaan
                            </label>

                            <textarea name="description"
                                      rows="4"
                                      class="form-control @error('description') is-invalid @enderror"
                                      placeholder="Tuliskan keterangan atau sumber bacaan yang menjadi dasar soal.">{{ old('description') }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">
                                    Target Level
                                </label>

                                <select name="target_level" class="form-select">
                                    <option value="">Semua Level</option>
                                    <option value="penjelajah" @selected(old('target_level') == 'penjelajah')>Penjelajah</option>
                                    <option value="cendekia" @selected(old('target_level') == 'cendekia')>Cendekia</option>
                                    <option value="ksatria" @selected(old('target_level') == 'ksatria')>Ksatria</option>
                                    <option value="panglima" @selected(old('target_level') == 'panglima')>Panglima</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">
                                    Tingkat Kesulitan
                                </label>

                                <select name="difficulty" class="form-select">
                                    <option value="">Tidak ditentukan</option>
                                    <option value="mudah" @selected(old('difficulty') == 'mudah')>Mudah</option>
                                    <option value="sedang" @selected(old('difficulty') == 'sedang')>Sedang</option>
                                    <option value="sulit" @selected(old('difficulty') == 'sulit')>Sulit</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Status</label>

                            <select name="is_active" class="form-select" required>
                                <option value="1" @selected(old('is_active', '1') == '1')>Aktif</option>
                                <option value="0" @selected(old('is_active') == '0')>Nonaktif</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.question-groups.index') }}"
                               class="btn btn-light">
                                Batal
                            </a>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i>
                                Simpan Kelompok
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
