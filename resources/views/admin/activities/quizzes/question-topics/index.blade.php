
@extends('layouts.app')

@section('title', 'Manajemen Topik | PANGLIMA')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush


@section('content')
<main class="admin-dashboard">
    <div class="admin-container admin-layout">

        @include('components.admin-navigation')

        <div class="admin-content">

            {{-- HEADER --}}
            <div class="admin-heading">
                <div>
                    <span class="admin-eyebrow">BANK SOAL PANGLIMA</span>
                    <h1>Manajemen Topik</h1>
                    <p>
                        Kelola topik untuk mengelompokkan materi
                        dan soal dalam Bank Soal PANGLIMA.
                    </p>
                </div>

                <div class="admin-heading-icon">
                    <i class="bi bi-tags"></i>
                </div>
            </div>

            {{-- INFORMASI HALAMAN --}}
            <section class="admin-welcome">
                <div>
                    <span>PENGELOLAAN BANK SOAL</span>
                    <h2>Kelola Topik Literasi</h2>
                    <p>
                        Topik digunakan untuk mengelompokkan berbagai
                        judul atau materi soal berdasarkan domain literasi.
                    </p>
                </div>

                <i class="bi bi-journal-bookmark"></i>
            </section>

            {{-- NOTIFIKASI --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4"
                     role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-4"
                     role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    {{ session('error') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Close"></button>
                </div>
            @endif

            {{-- DAFTAR TOPIK --}}
            <section class="admin-section">

                <div class="admin-section-heading d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h2>Daftar Topik</h2>
                        <p>
                            Daftar topik yang digunakan dalam penyusunan Bank Soal.
                        </p>
                    </div>

                    <a href="{{ route('admin.question-topics.create') }}"
                       class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>
                        Tambah Topik
                    </a>
                </div>

                <div class="card border-0 shadow-sm"
                     style="border-radius: 15px;">

                    <div class="card-body p-3 p-md-4">

                        @if($topics->count())

                            <div class="table-responsive">

                                <table class="table table-hover align-middle mb-0">

                                    <thead class="table-light">
                                        <tr>
                                            <th width="55">No.</th>
                                            <th>Nama Topik</th>
                                            <th>Domain Literasi</th>
                                            <th>Deskripsi</th>
                                            <th class="text-center">Kelompok Judul</th>
                                            <th class="text-center">Status</th>
                                            <th width="120" class="text-center">Aksi</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach($topics as $topic)
                                            <tr>
                                                <td>
                                                    {{ $topics->firstItem() + $loop->index }}
                                                </td>

                                                <td>
                                                    <strong class="text-dark">
                                                        {{ $topic->name }}
                                                    </strong>
                                                </td>

                                                <td>
                                                    {{ $topic->literacyDomain?->name ?? '-' }}
                                                </td>

                                                <td>
                                                    <span class="text-muted">
                                                        {{ Str::limit($topic->description, 65) ?: '-' }}
                                                    </span>
                                                </td>

                                                <td class="text-center">
                                                    <span class="badge bg-info text-dark">
                                                        {{ $topic->groups_count }}
                                                    </span>
                                                </td>

                                                <td class="text-center">
                                                    @if($topic->is_active)
                                                        <span class="badge bg-success">
                                                            <i class="bi bi-check-circle me-1"></i>
                                                            Aktif
                                                        </span>
                                                    @else
                                                        <span class="badge bg-secondary">
                                                            Nonaktif
                                                        </span>
                                                    @endif
                                                </td>

                                                <td>
                                                    <div class="d-flex justify-content-center gap-1">

                                                        <a href="{{ route('admin.question-topics.edit', $topic) }}"
                                                           class="btn btn-sm btn-outline-primary"
                                                           title="Edit Topik">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>

                                                        <form action="{{ route('admin.question-topics.destroy', $topic) }}"
                                                              method="POST"
                                                              onsubmit="return confirm('Yakin ingin menghapus topik ini?')">

                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit"
                                                                    class="btn btn-sm btn-outline-danger"
                                                                    title="Hapus Topik"
                                                                    @disabled($topic->groups_count > 0)>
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

                            {{-- PAGINATION --}}
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4">

                                <small class="text-muted">
                                    Menampilkan {{ $topics->firstItem() ?? 0 }}
                                    sampai {{ $topics->lastItem() ?? 0 }}
                                    dari {{ $topics->total() }} topik
                                </small>

                                {{ $topics->links() }}

                            </div>

                        @else

                            {{-- DATA KOSONG --}}
                            <div class="admin-empty">
                                <i class="bi bi-tags"></i>

                                <h3>Belum Ada Topik</h3>

                                <p>
                                    Belum ada topik yang dibuat.
                                    Tambahkan topik untuk mulai menyusun Bank Soal PANGLIMA.
                                </p>

                                <a href="{{ route('admin.question-topics.create') }}"
                                   class="btn btn-primary mt-3">
                                    <i class="bi bi-plus-lg me-1"></i>
                                    Tambah Topik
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
