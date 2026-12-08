@extends('layouts.app')

@section('title', $pageTitle . ' | PANGLIMA')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin/panglima-roles-permissions.css') }}">
@endpush

@section('content')
<main class="admin-dashboard">
    <div class="admin-container admin-layout">
        @include('components.admin-navigation')

        <div class="admin-content">
            <div class="admin-heading">
                <div>
                    <span class="admin-eyebrow">PENGELOLAAN AKSES</span>
                    <h1>{{ $pageTitle }}</h1>
                    <p>Atur identitas dan informasi role pengguna PANGLIMA.</p>
                </div>

                <div class="admin-heading-icon">
                    <i class="bi bi-shield-lock"></i>
                </div>
            </div>

            <div class="role-form-card">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="role-form-icon">
                        <i class="bi bi-person-badge"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">
                            Informasi Role
                        </h5>
                        <p class="text-muted small mb-0">
                            Lengkapi informasi role yang akan digunakan.
                        </p>
                    </div>
                </div>

                <form
                    action="{{ $role->exists
                        ? route('admin.roles.update', $role)
                        : route('admin.roles.store') }}"
                    method="POST"
                >
                    @csrf

                    @if($role->exists)
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label for="display_name" class="form-label">
                            Nama Role
                        </label>

                        <input
                            type="text"
                            name="display_name"
                            id="display_name"
                            class="form-control @error('display_name') is-invalid @enderror"
                            value="{{ old('display_name', $role->display_name) }}"
                            placeholder="Contoh: Pengelola Konten"
                            required
                        >

                        @error('display_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">
                            Kode Role
                        </label>

                        @if($role->exists && in_array($role->name, ['super_admin', 'admin', 'member'], true))
                            <div class="role-code">{{ $role->name }}</div>
                            <input type="hidden" name="name" value="{{ $role->name }}">
                            <div class="form-text">
                                Kode role utama PANGLIMA tidak dapat diubah.
                            </div>
                        @else
                            <input
                                type="text"
                                name="name"
                                id="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $role->name) }}"
                                placeholder="Contoh: pengelola_konten"
                                required
                            >

                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <div class="form-text">
                                Gunakan huruf kecil, angka, garis bawah, atau tanda hubung.
                            </div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">
                            Deskripsi
                        </label>

                        <textarea
                            name="description"
                            id="description"
                            rows="3"
                            class="form-control @error('description') is-invalid @enderror"
                            placeholder="Jelaskan fungsi dan tanggung jawab role ini..."
                        >{{ old('description', $role->description) }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-check form-switch mb-4">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            role="switch"
                            name="is_active"
                            id="is_active"
                            value="1"
                            @checked(old('is_active', $role->exists ? $role->is_active : true))
                        >

                        <label class="form-check-label fw-semibold" for="is_active">
                            Role Aktif
                        </label>

                        <div class="form-text">
                            Role nonaktif tidak dapat digunakan untuk memberikan akses.
                        </div>
                    </div>

                    <div class="d-flex justify-content-between flex-wrap gap-2 pt-3 border-top">
                        <a
                            href="{{ route('admin.roles.index') }}"
                            class="btn btn-outline-secondary"
                        >
                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>
                            Simpan Role
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
@endsection