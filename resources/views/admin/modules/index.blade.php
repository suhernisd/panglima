
@extends('layouts.app')

@section('title', 'Manajemen Modul')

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
                <h1>Manajemen Modul</h1>
                <p class="text-muted mb-0">
                    Kelola kelompok fitur yang digunakan untuk mengorganisasi permission PANGLIMA.
                </p>
            </div>

            <a href="{{ route('admin.modules.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                Tambah Modul
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="role-card">
                    <div class="d-flex align-items-center gap-3">
                        <div class="role-icon">
                            <i class="bi bi-grid-3x3-gap"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Total Modul</div>
                            <h3 class="mb-0">{{ $modules->total() }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="role-card">
                    <div class="d-flex align-items-center gap-3">
                        <div class="role-icon">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Modul Aktif</div>
                            <h3 class="mb-0">
                                {{ \App\Models\Module::where('is_active', true)->count() }}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="role-card">
                    <div class="d-flex align-items-center gap-3">
                        <div class="role-icon">
                            <i class="bi bi-key"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Total Permission</div>
                            <h3 class="mb-0">
                                {{ \App\Models\Permission::count() }}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="permission-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="mb-1">Daftar Modul</h5>
                    <p class="text-muted small mb-0">
                        Modul digunakan sebagai kelompok permission.
                    </p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th style="width: 65px;">Urutan</th>
                            <th>Modul</th>
                            <th>Nama Teknis</th>
                            <th class="text-center">Permission</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($modules as $module)
                            <tr>
                                <td>{{ $module->sort_order }}</td>

                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="role-icon">
                                            <i class="bi {{ $module->icon ?: 'bi-grid' }}"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">
                                                {{ $module->display_name }}
                                            </div>
                                            <small class="text-muted">
                                                {{ $module->description ?: 'Tidak ada deskripsi' }}
                                            </small>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <code>{{ $module->name }}</code>
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-light text-dark">
                                        {{ $module->permissions_count }}
                                    </span>
                                </td>

                                <td>
                                    @if($module->is_active)
                                        <span class="badge bg-success-subtle text-success">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.modules.edit', $module) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Edit modul">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('admin.modules.destroy', $module) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus modul ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Hapus modul">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="bi bi-grid display-5 text-muted"></i>
                                    <p class="text-muted mt-2 mb-0">
                                        Belum ada modul yang ditambahkan.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $modules->links() }}
            </div>
        </div>
        </div>

    </div>
</main>
@endsection
