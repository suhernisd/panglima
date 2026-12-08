
@extends('layouts.app')

@section('title', 'Materi Pengetahuan AI | PANGLIMA')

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
                    <span class="admin-eyebrow">LAYANAN AI PANDU</span>
                    <h1>Materi Pengetahuan AI</h1>
                    <p class="text-muted mb-0">
                        Kelola informasi dan materi yang menjadi sumber pengetahuan AI PANDU.
                    </p>
                </div>

                <div class="admin-heading-icon">
                    <i class="bi bi-journal-text"></i>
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

            <div class="role-form-card mb-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h5 class="fw-bold mb-1">Basis Pengetahuan AI PANDU</h5>
                        <p class="text-muted small mb-0">
                            Materi dapat digunakan AI PANDU setelah diterbitkan.
                        </p>
                    </div>

                    <a href="{{ route('admin.ai-knowledge.documents.create') }}"
                       class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>
                        Tambah Materi
                    </a>
                </div>
            </div>

            <div class="role-form-card mb-4">
                <form method="GET"
                      action="{{ route('admin.ai-knowledge.documents.index') }}">
                    <div class="row g-3 align-items-end">

                        <div class="col-md-6">
                            <label for="search" class="form-label">Cari Materi</label>
                            <input type="text"
                                   name="search"
                                   id="search"
                                   class="form-control"
                                   value="{{ request('search') }}"
                                   placeholder="Masukkan judul materi...">
                        </div>

                        <div class="col-md-4">
                            <label for="status" class="form-label">Status Publikasi</label>
                            <select name="status" id="status" class="form-select">
                                <option value="">Semua Status</option>
                                <option value="draft" @selected(request('status') === 'draft')>
                                    Draf
                                </option>
                                <option value="published" @selected(request('status') === 'published')>
                                    Diterbitkan
                                </option>
                                <option value="archived" @selected(request('status') === 'archived')>
                                    Diarsipkan
                                </option>
                            </select>
                        </div>

                        <div class="col-md-2 d-flex gap-2">
                            <button type="submit" class="btn btn-primary flex-fill">
                                <i class="bi bi-search"></i> Cari
                            </button>
                            <a href="{{ route('admin.ai-knowledge.documents.index') }}"
                               class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </a>
                        </div>

                    </div>
                </form>
            </div>

            <div class="role-form-card">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th width="5%">No.</th>
                                <th>Judul Materi</th>
                                <th>Kategori</th>
                                <th>Sumber</th>
                                <th>Status</th>
                                <th width="25%">Tindakan</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($documents as $document)
                                <tr>
                                    <td>
                                        {{ $documents->firstItem() + $loop->index }}
                                    </td>

                                    <td>
                                        <strong>{{ $document->title }}</strong>

                                        @if($document->description)
                                            <div class="text-muted small">
                                                {{ \Illuminate\Support\Str::limit($document->description, 90) }}
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $document->category?->name ?? '-' }}
                                    </td>

                                    <td>
                                        <span class="badge bg-light text-dark">
                                            {{ $document->source_type === 'upload' ? 'Unggahan' : 'Manual' }}
                                        </span>
                                    </td>

                                    <td>
                                        @if($document->publication_status === 'published')
                                            <span class="badge bg-success">Diterbitkan</span>
                                        @elseif($document->publication_status === 'archived')
                                            <span class="badge bg-secondary">Diarsipkan</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Draf</span>
                                        @endif

                                        @if($document->processing_status !== 'processed')
                                            <div class="small text-danger mt-1">
                                                Belum diproses
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        
                                     
                                        <div class="d-flex align-items-center gap-1 flex-wrap">

                                            {{-- Edit --}}
                                            <a href="{{ route('admin.ai-knowledge.documents.edit', $document) }}"
                                            class="btn btn-sm btn-outline-primary"
                                            title="Edit materi">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            {{-- Terbitkan --}}
                                            @if($document->publication_status === 'draft' || $document->publication_status === 'archived')
                                                <form action="{{ route('admin.ai-knowledge.documents.publish', $document) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Terbitkan materi ini agar dapat digunakan AI PANDU?')">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="btn btn-sm btn-outline-success"
                                                            title="Terbitkan materi">
                                                        <i class="bi bi-send-check"></i>
                                                    </button>
                                                </form>
                                            @endif

                                            {{-- Arsipkan --}}
                                            @if($document->publication_status === 'published')
                                                <form action="{{ route('admin.ai-knowledge.documents.archive', $document) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Arsipkan materi ini? Materi tidak lagi digunakan AI PANDU.')">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="btn btn-sm btn-outline-secondary"
                                                            title="Arsipkan materi">
                                                        <i class="bi bi-archive"></i>
                                                    </button>
                                                </form>
                                            @endif

                                            {{-- Hapus --}}
                                            <form action="{{ route('admin.ai-knowledge.documents.destroy', $document) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus materi ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger"
                                                        title="Hapus materi">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>

                                        </div>
                                    

                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="bi bi-journal-x fs-1 text-muted"></i>
                                        <h6 class="fw-bold mt-3">Belum Ada Materi Pengetahuan</h6>
                                        <p class="text-muted small mb-3">
                                            Mulai tambahkan materi untuk membangun basis pengetahuan AI PANDU.
                                        </p>

                                        <a href="{{ route('admin.ai-knowledge.documents.create') }}"
                                           class="btn btn-primary btn-sm">
                                             <i class="bi bi-plus-lg me-1"></i>
                                            Tambah Materi Pertama
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($documents->hasPages())
                    <div class="mt-3">
                        {{ $documents->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</main>
@endsection
