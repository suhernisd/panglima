
@extends('layouts.app')

@section('title', 'Jenis Kontribusi | PANGLIMA')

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
                    <span class="admin-eyebrow">PENGELOLAAN PANGLIMA</span>
                    <h1>Jenis Kontribusi</h1>
                    <p>Kelola jenis kegiatan dan perolehan XP kontribusi anggota.</p>
                </div>

                <div class="admin-heading-icon">
                    <i class="bi bi-tags"></i>
                </div>
            </div>

            <section class="admin-welcome">
                <div>
                    <span>PENGELOLAAN KONTRIBUSI</span>
                    <h2>Jenis Kontribusi Literasi</h2>
                    <p>
                        Atur jenis kontribusi, jalur XP, serta besaran
                        penghargaan berdasarkan kelengkapan bukti.
                    </p>
                </div>
                <i class="bi bi-journal-check"></i>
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
                        <h2>Daftar Jenis Kontribusi</h2>
                        <p>Atur jenis kontribusi dan perolehan XP anggota.</p>
                    </div>

                    <a href="{{ route('admin.contribution-types.create') }}"
                       class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>
                        Tambah Jenis
                    </a>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-3 p-md-4">

                        @if($contributionTypes->count())
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="55">No.</th>
                                            <th>Jenis Kontribusi</th>
                                            <th>Jalur XP</th>
                                            <th class="text-center">XP Foto</th>
                                            <th class="text-center">XP + Jurnal</th>
                                            <th class="text-center">Pengajuan</th>
                                            <th class="text-center">Status</th>
                                            <th width="120" class="text-center">Aksi</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach($contributionTypes as $type)
                                            <tr>
                                                <td>
                                                    {{ $contributionTypes->firstItem() + $loop->index }}
                                                </td>

                                                <td>
                                                    <strong class="text-dark">
                                                        {{ $type->name }}
                                                    </strong>
                                                    @if($type->description)
                                                        <div class="small text-muted">
                                                            {{ Str::limit($type->description, 65) }}
                                                        </div>
                                                    @endif
                                                </td>

                                                <td>
                                                    <span class="badge bg-primary">
                                                        {{ ucfirst($type->xp_track) }}
                                                    </span>
                                                </td>

                                                <td class="text-center">
                                                    <strong>{{ number_format($type->xp_amount) }} XP</strong>
                                                </td>

                                                <td class="text-center">
                                                    <strong>{{ number_format($type->xp_amount_with_journal) }} XP</strong>
                                                </td>

                                                <td class="text-center">
                                                    <span class="badge bg-info text-dark">
                                                        {{ $type->submissions_count }}
                                                    </span>
                                                </td>

                                                <td class="text-center">
                                                    @if($type->is_active)
                                                        <span class="badge bg-success">Aktif</span>
                                                    @else
                                                        <span class="badge bg-secondary">Nonaktif</span>
                                                    @endif
                                                </td>

                                                <td>
                                                    <div class="d-flex justify-content-center gap-1">
                                                        <a href="{{ route('admin.contribution-types.edit', $type) }}"
                                                           class="btn btn-sm btn-outline-primary"
                                                           title="Edit">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>

                                                        <form action="{{ route('admin.contribution-types.destroy', $type) }}"
                                                              method="POST"
                                                              onsubmit="return confirm('Yakin ingin menghapus jenis kontribusi ini?')">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit"
                                                                    class="btn btn-sm btn-outline-danger"
                                                                    title="Hapus"
                                                                    @disabled($type->submissions_count > 0)>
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
                                    Menampilkan {{ $contributionTypes->firstItem() ?? 0 }}
                                    sampai {{ $contributionTypes->lastItem() ?? 0 }}
                                    dari {{ $contributionTypes->total() }} jenis kontribusi
                                </small>

                                {{ $contributionTypes->links() }}
                            </div>
                        @else
                            <div class="admin-empty">
                                <i class="bi bi-tags"></i>
                                <h3>Belum Ada Jenis Kontribusi</h3>
                                <p>Tambahkan jenis kontribusi untuk mulai mengelola pengajuan anggota.</p>

                                <a href="{{ route('admin.contribution-types.create') }}"
                                   class="btn btn-primary mt-3">
                                    <i class="bi bi-plus-lg me-1"></i>
                                    Tambah Jenis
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
