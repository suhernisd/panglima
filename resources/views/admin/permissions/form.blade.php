
@extends('layouts.app')

@section('title', $pageTitle . ' | PANGLIMA')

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
                    <span class="admin-eyebrow">PENGELOLAAN AKSES</span>
                    <h1>{{ $pageTitle }}</h1>
                    <p>Atur identitas permission dan modul tempat hak akses digunakan.</p>
                </div>

                <div class="admin-heading-icon">
                    <i class="bi bi-key"></i>
                </div>
            </div>

            <div class="role-form-card">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="role-form-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Informasi Permission</h5>
                        <p class="text-muted small mb-0">
                            Lengkapi informasi hak akses yang akan digunakan.
                        </p>
                    </div>
                </div>

                <form
                    action="{{ $permission->exists
                        ? route('admin.permissions.update', $permission)
                        : route('admin.permissions.store') }}"
                    method="POST"
                >
                    @csrf

                    @if($permission->exists)
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label for="display_name" class="form-label">
                            Nama Permission
                        </label>

                        <input
                            type="text"
                            name="display_name"
                            id="display_name"
                            class="form-control @error('display_name') is-invalid @enderror"
                            value="{{ old('display_name', $permission->display_name) }}"
                            placeholder="Contoh: Mengelola Data Buku"
                            required
                        >

                        @error('display_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">
                            Kode Permission
                        </label>

                        <input
                            type="text"
                            name="name"
                            id="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $permission->name) }}"
                            placeholder="Contoh: books.manage"
                            required
                        >

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div class="form-text">
                            Gunakan huruf kecil, angka, titik, garis bawah, atau tanda hubung.
                            Contoh: <code>books.manage</code>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="route_name" class="form-label">
                            Nama Route
                        </label>

                        <input
                            type="text"
                            name="route_name"
                            id="route_name"
                            class="form-control @error('route_name') is-invalid @enderror"
                            value="{{ old('route_name', $permission->route_name) }}"
                            placeholder="Contoh: admin.books.index"
                        >

                        @error('route_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div class="form-text">
                            Isi dengan nama route Laravel untuk membuka halaman submenu.
                            Kosongkan jika submenu belum memiliki halaman.
                        </div>
                    </div>



                    <div class="mb-3">
                        <label for="icon" class="form-label">
                            Ikon Submenu
                        </label>

                        <input
                            type="text"
                            name="icon"
                            id="icon"
                            class="form-control @error('icon') is-invalid @enderror"
                            value="{{ old('icon', $permission->icon) }}"
                            placeholder="Contoh: bi bi-book"
                        >

                        @error('icon')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div class="form-text">
                            Gunakan nama class Bootstrap Icons.
                            Contoh: <code>bi bi-book</code>, <code>bi bi-tags</code>.
                        </div>

                        @if(old('icon', $permission->icon))
                            <div class="mt-2">
                                Pratinjau ikon:
                                <i class="{{ old('icon', $permission->icon) }} ms-2 fs-5"></i>
                            </div>
                        @endif
                    </div>


                    <div class="mb-3">
                        <label for="module_id" class="form-label">Module</label>
                        <select
                            name="module_id"
                            id="module_id"
                            class="form-select @error('module_id') is-invalid @enderror"
                            required
                        >
                            <option value="">Pilih Module</option>

                            @foreach ($modules as $module)
                                <option
                                    value="{{ $module->id }}"
                                    @selected(old('module_id', $permission->module_id) == $module->id)
                                >
                                    {{ $module->display_name }}
                                </option>
                            @endforeach
                        </select>

                        @error('module_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input
                                type="checkbox"
                                name="is_coming_soon"
                                id="is_coming_soon"
                                value="1"
                                class="form-check-input @error('is_coming_soon') is-invalid @enderror"
                                @checked(old('is_coming_soon', $permission->is_coming_soon))
                            >

                            <label for="is_coming_soon" class="form-check-label">
                                Tandai sebagai Segera
                            </label>

                            @error('is_coming_soon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-text">
                            Submenu tetap ditampilkan di sidebar, tetapi belum dapat dibuka.
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label">
                            Deskripsi
                        </label>

                        <textarea
                            name="description"
                            id="description"
                            rows="3"
                            class="form-control @error('description') is-invalid @enderror"
                            placeholder="Jelaskan fungsi permission ini..."
                        >{{ old('description', $permission->description) }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between flex-wrap gap-2 pt-3 border-top">
                        <a
                            href="{{ route('admin.permissions.index') }}"
                            class="btn btn-outline-secondary"
                        >
                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>
                            Simpan Permission
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
@endsection
