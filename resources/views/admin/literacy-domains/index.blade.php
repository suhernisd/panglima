
@extends('layouts.app')

@section('title', 'Domain Literasi | PANGLIMA')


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
                    <span class="admin-eyebrow">BANK SOAL PANGLIMA</span>
                    <h1>Domain Literasi</h1>
                    <p>Kelola kategori utama literasi untuk Bank Soal PANGLIMA.</p>
                </div>

                <div class="admin-heading-icon">
                    <i class="bi bi-grid"></i>
                </div>
            </div>

            <section class="admin-welcome">
                <div>
                    <span>PENGELOLAAN BANK SOAL</span>
                    <h2>Domain Literasi</h2>
                    <p>
                        Domain menjadi kategori utama untuk mengelompokkan
                        topik, kelompok judul, dan soal.
                    </p>
                </div>
                <i class="bi bi-journal-bookmark"></i>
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
                        <h2>Daftar Domain Literasi</h2>
                        <p>Kelola domain yang tersedia dalam sistem.</p>
                    </div>

                    <a href="{{ route('admin.literacy-domains.create') }}"
                       class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>
                        Tambah Domain
                    </a>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-3 p-md-4">

                        @if($domains->count())
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="55">No.</th>
                                            <th>Domain Literasi</th>
                                            <th>Deskripsi</th>
                                            <th class="text-center">Urutan</th>
                                            <th class="text-center">Jumlah Topik</th>
                                            <th class="text-center">Status</th>
                                            <th width="120" class="text-center">Aksi</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach($domains as $domain)
                                            <tr>
                                                <td>{{ $domains->firstItem() + $loop->index }}</td>

                                                <td>
                                                    <strong class="text-dark">
                                                        @if($domain->icon)
                                                            <i class="bi {{ $domain->icon }} me-2"></i>
                                                        @endif
                                                        {{ $domain->name }}
                                                    </strong>
                                                </td>

                                                <td class="text-muted">
                                                    {{ Str::limit($domain->description, 65) ?: '-' }}
                                                </td>

                                                <td class="text-center">
                                                    {{ $domain->sort_order }}
                                                </td>

                                                <td class="text-center">
                                                    <span class="badge bg-info text-dark">
                                                        {{ $domain->question_topics_count }}
                                                    </span>
                                                </td>

                                                <td class="text-center">
                                                    @if($domain->is_active)
                                                        <span class="badge bg-success">Aktif</span>
                                                    @else
                                                        <span class="badge bg-secondary">Nonaktif</span>
                                                    @endif
                                                </td>

                                                <td>
                                                    <div class="d-flex justify-content-center gap-1">
                                                        <a href="{{ route('admin.literacy-domains.edit', $domain) }}"
                                                           class="btn btn-sm btn-outline-primary"
                                                           title="Edit">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>

                                                        <form action="{{ route('admin.literacy-domains.destroy', $domain) }}"
                                                              method="POST"
                                                              onsubmit="return confirm('Yakin ingin menghapus domain ini?')">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit"
                                                                    class="btn btn-sm btn-outline-danger"
                                                                    title="Hapus"
                                                                    @disabled($domain->question_topics_count > 0)>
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
                                    Menampilkan {{ $domains->firstItem() ?? 0 }}
                                    sampai {{ $domains->lastItem() ?? 0 }}
                                    dari {{ $domains->total() }} domain
                                </small>

                                {{ $domains->links() }}
                            </div>
                        @else
                            <div class="admin-empty">
                                <i class="bi bi-grid"></i>
                                <h3>Belum Ada Domain Literasi</h3>
                                <p>Tambahkan domain untuk mulai mengelompokkan Bank Soal.</p>

                                <a href="{{ route('admin.literacy-domains.create') }}"
                                   class="btn btn-primary mt-3">
                                    <i class="bi bi-plus-lg me-1"></i>
                                    Tambah Domain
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
