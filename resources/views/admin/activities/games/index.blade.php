
@extends('layouts.app')

@section('title', 'Manajemen Game | PANGLIMA')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/activities.css') }}">
@endpush

@section('content')
<main class="admin-dashboard">
    <div class="admin-container admin-layout">

        {{-- SIDEBAR --}}
        @include('components.admin-navigation')

        {{-- KONTEN UTAMA --}}
        <div class="admin-content">

            {{-- HEADER HALAMAN --}}
            <div class="admin-heading">
                <div>
                    <span class="admin-eyebrow">PENGELOLAAN AKTIVITAS</span>
                    <h1>Manajemen Game</h1>
                    <p>Kelola permainan edukatif dan aktivitas literasi anggota PANGLIMA.</p>
                </div>

                <div class="admin-heading-icon">
                    <i class="bi bi-controller"></i>
                </div>
            </div>

            <div class="activity-page">

                {{-- NOTIFIKASI --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('info'))
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        {{ session('info') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Terjadi kesalahan:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- HEADER DAFTAR --}}
                <div class="activity-header">
                    <div>
                        <h4>Daftar Game</h4>
                        <p>Kelola permainan, pengaturan, paket, dan publikasi Game.</p>
                    </div>

                    <a href="{{ route('admin.activities.games.create') }}"
                       class="btn btn-activity-primary">
                        <i class="bi bi-plus-lg me-1"></i>
                        Buat Game
                    </a>
                </div>

                {{-- RINGKASAN --}}
                <div class="activity-summary">

                    <div class="activity-summary-card">
                        <div class="activity-summary-label">
                            <i class="bi bi-collection me-1"></i>
                            Total Game
                        </div>
                        <div class="activity-summary-value">
                            {{ $games->total() }}
                        </div>
                    </div>

                    <div class="activity-summary-card">
                        <div class="activity-summary-label">
                            <i class="bi bi-controller me-1"></i>
                            Game Ditampilkan
                        </div>
                        <div class="activity-summary-value">
                            {{ $games->count() }}
                        </div>
                    </div>

                    <div class="activity-summary-card">
                        <div class="activity-summary-label">
                            <i class="bi bi-file-earmark-text me-1"></i>
                            Halaman
                        </div>
                        <div class="activity-summary-value">
                            {{ $games->currentPage() }}
                        </div>
                    </div>

                </div>

                {{-- TABEL DAFTAR GAME --}}
                <div class="activity-panel">

                    <div class="activity-panel-header">
                        <h6>
                            <i class="bi bi-controller me-2"></i>
                            Daftar Game
                        </h6>

                        <span class="text-muted small">
                            {{ $games->total() }} Game
                        </span>
                    </div>

                    @if($games->isEmpty())

                        <div class="activity-empty">
                            <div class="activity-empty-icon">
                                <i class="bi bi-controller"></i>
                            </div>

                            <h6>Belum Ada Game</h6>

                            <p>
                                Mulai buat permainan edukatif untuk anggota PANGLIMA.
                            </p>

                            <a href="{{ route('admin.activities.games.create') }}"
                               class="btn btn-activity-primary">
                                <i class="bi bi-plus-lg me-1"></i>
                                Buat Game Pertama
                            </a>
                        </div>

                    @else

                        <div class="table-responsive">
                            <table class="activity-table">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Nama Game</th>
                                        <th>Domain Literasi</th>
                                        <th>Level</th>
                                        <th>Skor Maksimal</th>
                                        <th>Paket Game</th>
                                        <th>Status</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($games as $index => $game)
                                        <tr>
                                            <td>
                                                {{ $games->firstItem() + $index }}
                                            </td>

                                            <td>
                                                <div class="activity-title">
                                                    {{ $game->title }}
                                                </div>
                                                <div class="activity-slug">
                                                    {{ $game->slug }}
                                                </div>
                                            </td>

                                            <td>
                                                {{ $game->literacyDomain?->name ?? '-' }}
                                            </td>

                                            <td>
                                                <span class="activity-level">
                                                    {{ ucfirst($game->target_level) }}
                                                </span>
                                            </td>

                                            <td>
                                                {{ number_format($game->max_score, 0, ',', '.') }}
                                            </td>

                                            <td>
                                                @if($game->gameSetting?->package_status === 'approved')
                                                    <span class="activity-badge activity-badge-published">
                                                        <i class="bi bi-check-circle me-1"></i>
                                                        Disetujui
                                                    </span>
                                                @elseif($game->gameSetting?->package_status === 'pending_scan')
                                                    <span class="activity-badge activity-badge-draft">
                                                        Menunggu pemeriksaan
                                                    </span>
                                                @elseif($game->gameSetting?->package_status === 'rejected')
                                                    <span class="activity-badge activity-badge-other">
                                                        Ditolak
                                                    </span>
                                                @else
                                                    <span class="activity-badge activity-badge-draft">
                                                        Belum tersedia
                                                    </span>
                                                @endif
                                            </td>

                                            <td>
                                                @if($game->status === 'published')
                                                    <span class="activity-badge activity-badge-published">
                                                        <i class="bi bi-check-circle me-1"></i>
                                                        Dipublikasikan
                                                    </span>
                                                @else
                                                    <span class="activity-badge activity-badge-draft">
                                                        Draft
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="text-end">
                                                <div class="d-inline-flex align-items-center gap-1">

                                                    <a href="{{ route('admin.activities.games.edit', $game) }}"
                                                       class="activity-action activity-action-edit"
                                                       title="Edit Game">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>

                                                    @if($game->status === 'draft')
                                                        <form action="{{ route('admin.activities.games.publish', $game) }}"
                                                              method="POST"
                                                              class="m-0"
                                                              onsubmit="return confirm('Terbitkan Game ini sekarang?')">
                                                            @csrf
                                                            @method('PATCH')

                                                            <button type="submit"
                                                                    class="activity-action activity-action-edit"
                                                                    title="Publikasikan Game">
                                                                <i class="bi bi-send-check"></i>
                                                            </button>
                                                        </form>
                                                    @else
                                                        <form action="{{ route('admin.activities.games.unpublish', $game) }}"
                                                              method="POST"
                                                              class="m-0"
                                                              onsubmit="return confirm('Tarik publikasi Game ini?')">
                                                            @csrf
                                                            @method('PATCH')

                                                            <button type="submit"
                                                                    class="activity-action activity-action-edit"
                                                                    title="Tarik publikasi">
                                                                <i class="bi bi-arrow-counterclockwise"></i>
                                                            </button>
                                                        </form>
                                                    @endif

                                                    <form action="{{ route('admin.activities.games.destroy', $game) }}"
                                                          method="POST"
                                                          class="m-0"
                                                          onsubmit="return confirm('Yakin ingin menghapus Game ini?')">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                                class="activity-action activity-action-delete"
                                                                title="Hapus Game">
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

                        <div class="p-3">
                            {{ $games->links() }}
                        </div>

                    @endif

                </div>

            </div>
        </div>

    </div>
</main>
@endsection
