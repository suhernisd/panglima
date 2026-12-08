
@extends('layouts.app')

@section('title', 'Manajemen Role | PANGLIMA')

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
                    <h1>Manajemen Role</h1>
                    <p>Kelola peran dan hak akses pengguna PANGLIMA.</p>
                </div>

                <div class="admin-heading-icon">
                    <i class="bi bi-shield-lock"></i>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
            @endif

            <section class="admin-welcome mb-4">
                <div>
                    <span>ROLE & HAK AKSES</span>
                    <h2>Kontrol Akses PANGLIMA</h2>
                    <p>
                        Atur siapa yang dapat mengelola sistem,
                        menjalankan operasional, dan menggunakan fitur anggota.
                    </p>
                </div>
                <i class="bi bi-people"></i>
            </section>

            <section class="admin-section">

                <div class="admin-section-heading d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h2>Daftar Role</h2>
                        <p>{{ $roles->total() }} role terdaftar dalam sistem.</p>
                    </div>

                    <a href="{{ route('admin.roles.create') }}"
                       class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>
                        Tambah Role
                    </a>
                </div>

                <div class="row g-3">

                    @forelse($roles as $role)
                        <div class="col-12 col-md-6 col-xl-4">
                            <div class="role-card p-3 p-lg-4">

                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div class="role-icon {{ $role->name === 'super_admin' ? 'super' : '' }}">
                                        <i class="bi
                                            {{ $role->name === 'super_admin'
                                                ? 'bi-shield-fill-check'
                                                : ($role->name === 'admin'
                                                    ? 'bi-person-gear'
                                                    : ($role->name === 'member'
                                                        ? 'bi-person'
                                                        : 'bi-person-badge')) }}">
                                        </i>
                                    </div>

                                    @if($role->is_active)
                                        <span class="badge bg-success-subtle text-success">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">
                                            Nonaktif
                                        </span>
                                    @endif
                                </div>

                                <h5 class="fw-bold text-dark mb-1">
                                    {{ $role->display_name }}
                                </h5>

                                <div class="small text-muted mb-3">
                                    {{ $role->name }}
                                </div>

                                <p class="text-muted small mb-3">
                                    {{ $role->description ?: 'Belum ada deskripsi role.' }}
                                </p>

                                <div class="role-count d-flex justify-content-between align-items-center mb-3">
                                    <span class="small text-muted">
                                        Pengguna
                                    </span>
                                    <strong class="text-dark">
                                        {{ number_format($role->users_count) }}
                                    </strong>
                                </div>

                                <div class="role-actions d-flex flex-wrap gap-2">
                                    <a href="{{ route('admin.roles.permissions', $role) }}"
                                       class="btn btn-sm btn-primary flex-grow-1">
                                        <i class="bi bi-shield-check me-1"></i>
                                        Hak Akses
                                    </a>

                                    <a href="{{ route('admin.roles.edit', $role) }}"
                                       class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    @if(!in_array($role->name, ['super_admin', 'admin', 'member'], true))
                                        <form action="{{ route('admin.roles.destroy', $role) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus role ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>

                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="admin-empty">
                                <i class="bi bi-shield-lock"></i>
                                <h3>Belum Ada Role</h3>
                                <p>Tambahkan role untuk mengatur hak akses pengguna.</p>
                            </div>
                        </div>
                    @endforelse

                </div>

                @if($roles->hasPages())
                    <div class="mt-4">
                        {{ $roles->links() }}
                    </div>
                @endif

            </section>
        </div>
    </div>
</main>
@endsection
