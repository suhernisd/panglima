@extends('layouts.app')

@section('title', 'Kategori Pengetahuan AI | PANGLIMA')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

@section('content')
<main class="admin-dashboard">
    <div class="admin-container admin-layout">

        @include('components.admin-navigation')

        <div class="admin-content">

            <div class="admin-heading">
                <div>
                    <span class="admin-eyebrow">KECERDASAN BUATAN PANGLIMA</span>
                    <h1>Kategori Pengetahuan AI</h1>
                    <p>Kelola pengelompokan sumber pengetahuan untuk AI PANDU.</p>
                </div>

                <div class="admin-heading-icon">
                    <i class="bi bi-diagram-3"></i>
                </div>
            </div>

            <section class="admin-welcome">
                <div>
                    <span>MANAJEMEN PENGETAHUAN AI</span>
                    <h2>Bangun Basis Pengetahuan PANGLIMA</h2>
                    <p>
                        Kategori membantu mengelompokkan informasi resmi,
                        panduan layanan, literasi, dan pengetahuan PANGLIMA
                        agar dapat ditemukan oleh AI PANDU.
                    </p>
                </div>
                <i class="bi bi-robot"></i>
            </section>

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

            <section class="admin-section">

                <div class="admin-section-heading d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h2>Daftar Kategori Pengetahuan</h2>
                        <p>Kelola kategori yang digunakan untuk mengorganisasi materi AI.</p>
                    </div>

                    <a href="{{ route('admin.ai-knowledge.categories.create') }}"
                       class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>
                        Tambah Kategori
                    </a>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-3 p-md-4">

                        @if($categories->count())
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="55">No.</th>
                                            <th>Kategori</th>
                                            <th>Deskripsi</th>
                                            <th class="text-center">Urutan</th>
                                            <th class="text-center">Jumlah Materi</th>
                                            <th class="text-center">Status</th>
                                            <th width="120" class="text-center">Aksi</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach($categories as $category)
                                            <tr>
                                                <td>
                                                    {{ $categories->firstItem() + $loop->index }}
                                                </td>

                                                <td>
                                                    <strong class="text-dark">
                                                        @if($category->icon)
                                                            <i class="bi {{ $category->icon }} me-2"></i>
                                                        @endif
                                                        {{ $category->name }}
                                                    </strong>
                                                    <div class="small text-muted">
                                                        {{ $category->slug }}
                                                    </div>
                                                </td>

                                                <td class="text-muted">
                                                    {{ Str::limit($category->description, 65) ?: '-' }}
                                                </td>

                                                <td class="text-center">
                                                    {{ $category->sort_order }}
                                                </td>

                                                <td class="text-center">
                                                    <span class="badge bg-info text-dark">
                                                        {{ $category->documents_count }}
                                                    </span>
                                                </td>

                                                <td class="text-center">
                                                    @if($category->is_active)
                                                        <span class="badge bg-success">Aktif</span>
                                                    @else
                                                        <span class="badge bg-secondary">Nonaktif</span>
                                                    @endif
                                                </td>

                                                <td>
                                                    <div class="d-flex justify-content-center gap-1">
                                                        <a href="{{ route('admin.ai-knowledge.categories.edit', $category) }}"
                                                           class="btn btn-sm btn-outline-primary"
                                                           title="Edit">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>

                                                        <form action="{{ route('admin.ai-knowledge.categories.destroy', $category) }}"
                                                              method="POST"
                                                              onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit"
                                                                    class="btn btn-sm btn-outline-danger"
                                                                    title="Hapus"
                                                                    @disabled($category->documents_count > 0)>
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

                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4">
                                <small class="text-muted">
                                    Menampilkan {{ $categories->firstItem() ?? 0 }}
                                    sampai {{ $categories->lastItem() ?? 0 }}
                                    dari {{ $categories->total() }} kategori
                                </small>

                                {{ $categories->links() }}
                            </div>
                        @else
                            <div class="admin-empty">
                                <i class="bi bi-diagram-3"></i>
                                <h3>Belum Ada Kategori Pengetahuan</h3>
                                <p>
                                    Tambahkan kategori pertama untuk mulai
                                    membangun basis pengetahuan AI PANDU.
                                </p>

                                <a href="{{ route('admin.ai-knowledge.categories.create') }}"
                                   class="btn btn-primary mt-3">
                                    <i class="bi bi-plus-lg me-1"></i>
                                    Tambah Kategori
                                </a>
                            </div>
                        @endif

                    </div>
                </div>
            </section>

        </div>
    </div>
</main>
@endsection
