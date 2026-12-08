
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
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h2 class="mb-1">Kelompok Judul</h2>
                    <p class="text-muted mb-0">
                        Kelola kelompok soal berdasarkan judul atau sumber bacaan.
                    </p>
                </div>

                <a href="{{ route('admin.question-groups.create') }}"
                   class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>
                    Tambah Kelompok
                </a>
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

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    @if($groups->count())
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th width="50">No.</th>
                                        <th>Kelompok Judul</th>
                                        <th>Topik</th>
                                        <th>Domain Literasi</th>
                                        <th class="text-center">Jumlah Soal</th>
                                        <th class="text-center">Status</th>
                                        <th width="170">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($groups as $group)
                                        <tr>
                                            <td>
                                                {{ $groups->firstItem() + $loop->index }}
                                            </td>
                                            <td>
                                                <div class="fw-semibold">
                                                    {{ $group->title }}
                                                </div>
                                                @if($group->description)
                                                    <small class="text-muted">
                                                        {{ Str::limit($group->description, 70) }}
                                                    </small>
                                                @endif
                                            </td>
                                            <td>
                                                {{ $group->topic?->name ?? '-' }}
                                            </td>
                                            <td>
                                                {{ $group->topic?->literacyDomain?->name ?? '-' }}
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-info text-dark">
                                                    {{ $group->questions_count }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                @if($group->is_active)
                                                    <span class="badge bg-success">Aktif</span>
                                                @else
                                                    <span class="badge bg-secondary">Nonaktif</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex gap-1">
                                                    <a href="{{ route('admin.question-groups.edit', $group) }}"
                                                       class="btn btn-sm btn-outline-primary"
                                                       title="Edit">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>

                                                    <form action="{{ route('admin.question-groups.destroy', $group) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Yakin ingin menghapus kelompok judul ini?')">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                                class="btn btn-sm btn-outline-danger"
                                                                title="Hapus">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            {{ $groups->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-folder2-open fs-1 text-muted"></i>
                            <h5 class="mt-3">Belum Ada Kelompok Judul</h5>
                            <p class="text-muted">
                                Silakan tambahkan kelompok judul untuk mulai menyusun Bank Soal.
                            </p>
                            <a href="{{ route('admin.question-groups.create') }}"
                               class="btn btn-primary">
                                Tambah Kelompok Judul
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
