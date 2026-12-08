
@extends('layouts.app')

@section('title', 'Atur Permission Role | PANGLIMA')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin/panglima-roles-permissions.css') }}">
@endpush

@section('content')
@php
    $selectedPermissions = old(
        'permissions',
        $role->permissions->pluck('id')->all()
    );
@endphp

<main class="admin-dashboard role-management">
    <div class="admin-container admin-layout">
        @include('components.admin-navigation')

        <div class="admin-content">
            <div class="admin-heading">
                <div>
                    <span class="admin-eyebrow">PENGELOLAAN AKSES</span>
                    <h1>Permission Role</h1>
                    <p>Atur hak akses yang dimiliki oleh role pengguna.</p>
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

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali data yang dikirim.</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="admin-welcome mb-4">
                <div>
                    <span>ROLE YANG DIATUR</span>
                    <h2>{{ $role->display_name }}</h2>
                    <p>{{ $role->description ?: 'Atur permission untuk role ini.' }}</p>
                </div>
                <i class="bi bi-person-lock"></i>
            </section>

            <section class="admin-section">
                <div class="admin-section-heading mb-3">
                    <h2>Daftar Hak Akses</h2>
                    <p>Pilih permission yang boleh digunakan oleh role ini.</p>
                </div>

                <form
                    action="{{ route('admin.roles.permissions.update', $role) }}"
                    method="POST"
                >
                    @csrf
                    @method('PUT')

                    @forelse($modules as $module)
                        <div class="permission-module">
                            <div class="permission-module-header">
                                <div class="fw-bold">
                                    @if($module->icon)
                                        <i class="{{ $module->icon }} me-2"></i>
                                    @else
                                        <i class="bi bi-grid me-2"></i>
                                    @endif
                                    {{ $module->display_name }}
                                </div>

                                @if($module->description)
                                    <small class="text-muted">
                                        {{ $module->description }}
                                    </small>
                                @endif
                            </div>

                            <div>
                                @forelse($module->permissions as $permission)
                                    <label class="permission-item d-flex align-items-start gap-3">
                                        <input
                                            type="checkbox"
                                            class="form-check-input mt-1"
                                            name="permissions[]"
                                            value="{{ $permission->id }}"
                                            @checked(in_array($permission->id, $selectedPermissions))
                                            @disabled($role->name === 'super_admin')
                                        >

                                        <span class="flex-grow-1">
                                            <span class="d-block fw-semibold">
                                                {{ $permission->display_name }}
                                            </span>

                                            <small class="text-muted d-block">
                                                <code>{{ $permission->name }}</code>
                                            </small>

                                            @if($permission->description)
                                                <small class="text-muted d-block mt-1">
                                                    {{ $permission->description }}
                                                </small>
                                            @endif
                                        </span>
                                    </label>
                                @empty
                                    <div class="p-3 text-muted small">
                                        Belum ada permission pada modul ini.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    @empty
                        <div class="permission-card text-center py-5">
                            <i class="bi bi-folder-x fs-1 text-muted"></i>
                            <h5 class="mt-3">Belum Ada Modul Aktif</h5>
                            <p class="text-muted mb-0">
                                Tambahkan modul dan permission terlebih dahulu.
                            </p>
                        </div>
                    @endforelse

                    <div class="d-flex justify-content-between flex-wrap gap-2 pt-3">
                        <a href="{{ route('admin.roles.index') }}"
                           class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali
                        </a>

                        @if($role->name !== 'super_admin')
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i>
                                Simpan Hak Akses
                            </button>
                        @else
                            <span class="text-muted small align-self-center">
                                Permission Super Admin tidak dapat diubah.
                            </span>
                        @endif
                    </div>
                </form>
            </section>
        </div>
    </div>
</main>
@endsection
