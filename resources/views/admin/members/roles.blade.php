@extends('layouts.app')

@section('title', 'Edit Role Anggota | PANGLIMA')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

@section('content')
<main class="admin-dashboard">
    <div class="admin-container admin-layout">

        @include('components.admin-navigation')

        <section class="admin-main-content">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                <div>
                    <h3 class="fw-bold mb-1">Edit Role Anggota</h3>
                    <p class="text-muted mb-0">
                        Atur hak akses dan peran pengguna PANGLIMA.
                    </p>
                </div>

                <a href="{{ route('admin.members.index') }}"
                   class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i>
                    Kembali
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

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

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <div class="mb-4">
                        <h5 class="fw-bold mb-1">
                            {{ $user->name }}
                        </h5>
                        <div class="text-muted small">
                            {{ $user->email }}
                        </div>
                    </div>

                    <hr>

                    <form method="POST"
                          action="{{ route('admin.members.roles.update', $user->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Pilih Role
                            </label>

                            <p class="text-muted small">
                                Pilih satu atau beberapa role sesuai kewenangan pengguna.
                            </p>

                            <div class="row g-3">
                                @foreach($roles as $role)
                                    <div class="col-md-6">
                                        <label class="border rounded-3 p-3 d-flex gap-2 h-100">
                                            <input
                                                type="checkbox"
                                                name="roles[]"
                                                value="{{ $role->id }}"
                                                class="form-check-input mt-1"
                                                {{ in_array($role->id, old('roles', $user->roles->pluck('id')->toArray())) ? 'checked' : '' }}
                                            >

                                            <span>
                                                <strong class="d-block">
                                                    {{ $role->display_name ?? $role->name }}
                                                </strong>

                                                <small class="text-muted">
                                                    {{ $role->description ?? 'Tidak ada deskripsi role.' }}
                                                </small>
                                            </span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="alert alert-warning small mt-4">
                            <i class="bi bi-exclamation-triangle"></i>
                            Perubahan role akan memengaruhi hak akses pengguna.
                            Pastikan role yang diberikan sudah sesuai.
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.members.index') }}"
                               class="btn btn-light">
                                Batal
                            </a>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i>
                                Simpan Perubahan
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </section>
    </div>
</main>
@endsection
