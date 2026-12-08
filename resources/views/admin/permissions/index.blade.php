
@extends('layouts.app')

@section('title', 'Manajemen Permission | PANGLIMA')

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
                    <h1>Manajemen Permission</h1>
                    <p>Kelola daftar hak akses yang tersedia dalam sistem PANGLIMA.</p>
                </div>

                <div class="admin-heading-icon">
                    <i class="bi bi-shield-check"></i>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <section class="admin-welcome mb-4">
                <div>
                    <span>HAK AKSES SISTEM</span>
                    <h2>Kontrol Permission</h2>
                    <p>Permission menentukan tindakan yang dapat dilakukan oleh setiap role pengguna.</p>
                </div>
                <i class="bi bi-key"></i>
            </section>

            <section class="admin-section">
                <div class="admin-section-heading d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
                    <div>
                        <h2>Daftar Permission</h2>
                        <p>{{ $permissions->total() }} permission terdaftar.</p>
                    </div>

                    <a href="{{ route('admin.permissions.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>
                        Tambah Permission
                    </a>
                </div>

                <div class="permission-card">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 55px;">No.</th>
                                    <th>Nama Permission</th>
                                    <th>Kode</th>
                                    <th>Route</th>
                                    <th>Modul</th>
                                    <th>Status</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($permissions as $index => $permission)
                                    <tr>
                                        <td class="text-muted">
                                            {{ $permissions->firstItem() + $index }}
                                        </td>

                                        <td>
                                            <div class="fw-semibold">
                                                {{ $permission->display_name }}
                                            </div>
                                            @if($permission->description)
                                                <small class="text-muted">
                                                    {{ $permission->description }}
                                                </small>
                                            @endif
                                        </td>

                                        <td>
                                            <code>{{ $permission->name }}</code>
                                        </td>

                                        <td>
                                            @if($permission->route_name)
                                                <code>{{ $permission->route_name }}</code>
                                            @else
                                                <span class="text-muted">Belum diatur</span>
                                            @endif
                                        </td>

                                        <td>
                                            <span class="badge bg-light text-dark border">
                                                {{ $permission->module?->display_name ?? 'Tanpa Modul' }}
                                            </span>
                                        </td>

                                        <td>
                                            @if($permission->is_coming_soon)
                                                <span class="badge bg-warning text-dark">
                                                    Segera
                                                </span>
                                            @else
                                                <span class="badge bg-success">
                                                    Aktif
                                                </span>
                                            @endif
                                        </td>

                                        <td class="text-end">
                                            <div class="d-inline-flex gap-1">
                                                <a
                                                    href="{{ route('admin.permissions.edit', $permission) }}"
                                                    class="btn btn-sm btn-outline-primary"
                                                    title="Edit Permission"
                                                >
                                                    <i class="bi bi-pencil"></i>
                                                </a>

                                                <form
                                                    action="{{ route('admin.permissions.destroy', $permission) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus permission ini?')"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="btn btn-sm btn-outline-danger"
                                                        title="Hapus Permission"
                                                    >
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5">
                                            <i class="bi bi-shield-x fs-1 text-muted"></i>
                                            <h5 class="mt-3">Belum Ada Permission</h5>
                                            <p class="text-muted mb-0">
                                                Tambahkan permission untuk mulai mengatur hak akses.
                                            </p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- PAGINATION PANGLIMA --}}
                    @if($permissions->hasPages())
                        <div class="panglima-pagination">
                            <div class="panglima-pagination-info">
                                Menampilkan
                                <strong>{{ $permissions->firstItem() }}</strong>
                                –
                                <strong>{{ $permissions->lastItem() }}</strong>
                                dari
                                <strong>{{ $permissions->total() }}</strong>
                                data
                            </div>

                            <div class="panglima-pagination-controls">
                                {{-- Previous --}}
                                @if($permissions->onFirstPage())
                                    <span class="panglima-page-button disabled">
                                        <i class="bi bi-chevron-left"></i>
                                        <span>Sebelumnya</span>
                                    </span>
                                @else
                                    <a href="{{ $permissions->previousPageUrl() }}"
                                       class="panglima-page-button">
                                        <i class="bi bi-chevron-left"></i>
                                        <span>Sebelumnya</span>
                                    </a>
                                @endif

                                {{-- Nomor halaman --}}
                                <span class="panglima-page-current">
                                    {{ $permissions->currentPage() }}
                                    <span>/</span>
                                    {{ $permissions->lastPage() }}
                                </span>

                                {{-- Next --}}
                                @if($permissions->hasMorePages())
                                    <a href="{{ $permissions->nextPageUrl() }}"
                                       class="panglima-page-button">
                                        <span>Berikutnya</span>
                                        <i class="bi bi-chevron-right"></i>
                                    </a>
                                @else
                                    <span class="panglima-page-button disabled">
                                        <span>Berikutnya</span>
                                        <i class="bi bi-chevron-right"></i>
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif

                </div>
            </section>
        </div>
    </div>
</main>
@endsection
