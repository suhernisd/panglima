
@extends('layouts.app')

@section('title', 'Edit Topik | PANGLIMA')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush


@section('content')
<main class="admin-dashboard">
    <div class="admin-container admin-layout">
        @include('components.admin-navigation')

        <div class="admin-content">
            <div class="mb-4">
                <a href="{{ route('admin.question-topics.index') }}"
                   class="text-decoration-none">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>

                <h2 class="mt-3 mb-1">Edit Topik</h2>
                <p class="text-muted mb-0">
                    Perbarui informasi topik literasi.
                </p>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('admin.question-topics.update', $questionTopic) }}"
                          method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Domain Literasi <span class="text-danger">*</span>
                            </label>

                            <select name="literacy_domain_id"
                                    class="form-select @error('literacy_domain_id') is-invalid @enderror"
                                    required>
                                <option value="">Pilih Domain Literasi</option>

                                @foreach($literacyDomains as $domain)
                                    <option value="{{ $domain->id }}"
                                        @selected(old('literacy_domain_id', $questionTopic->literacy_domain_id) == $domain->id)>
                                        {{ $domain->name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('literacy_domain_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nama Topik <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="name"
                                   value="{{ old('name', $questionTopic->name) }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   required>

                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Deskripsi</label>

                            <textarea name="description"
                                      rows="4"
                                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $questionTopic->description) }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Status</label>

                            <select name="is_active" class="form-select" required>
                                <option value="1" @selected(old('is_active', $questionTopic->is_active ? '1' : '0') == '1')>Aktif</option>
                                <option value="0" @selected(old('is_active', $questionTopic->is_active ? '1' : '0') == '0')>Nonaktif</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.question-topics.index') }}"
                               class="btn btn-light">Batal</a>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
