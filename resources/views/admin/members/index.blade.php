@extends('layouts.app')

@section('title', 'Manajemen Anggota | PANGLIMA')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

@section('content')
<main class="admin-dashboard">
    <div class="admin-container admin-layout">

        @include('components.admin-navigation')

        <section class="admin-main-content">
            

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Tutup"></button>
                </div>
            @endif

            @if($errors->has('status'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ $errors->first('status') }}
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Tutup"></button>
                </div>
            @endif



            @if(session('temporary_password'))
                <div class="alert alert-success shadow-sm mb-4">
                    <h6 class="fw-bold">
                        <i class="bi bi-check-circle-fill me-1"></i>
                        Password Berhasil Direset
                    </h6>

                    <p class="mb-2">
                        Password sementara untuk
                        <strong>{{ session('temporary_password_user') }}</strong>:
                    </p>

                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <code id="temporaryPassword"
                            class="bg-white border rounded p-2 fs-6">
                            {{ session('temporary_password') }}
                        </code>

                        <button type="button"
                                class="btn btn-outline-success btn-sm"
                                onclick="copyTemporaryPassword()">
                            <i class="bi bi-clipboard"></i> Salin
                        </button>
                    </div>

                    <small class="d-block mt-2">
                        Sampaikan password ini kepada anggota.
                        Anggota wajib menggantinya saat login berikutnya.
                    </small>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show">
                    {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif



            <div class="mb-4">
                <h3 class="fw-bold mb-1">Manajemen Anggota</h3>
                <p class="text-muted mb-0">
                    Kelola akun dan informasi anggota PANGLIMA.
                </p>
            </div>

            {{-- PENCARIAN DAN FILTER --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <form action="{{ route('admin.members.index') }}"
                          method="GET"
                          class="row g-3 align-items-end">

                        <div class="col-md-6">
                            <label class="form-label">Cari Anggota</label>
                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                placeholder="Nama, email, atau nomor telepon..."
                                value="{{ request('search') }}"
                            >
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Status Akun</label>
                            <select name="status" class="form-select">
                                <option value="">Semua Status</option>
                                <option value="active"
                                    {{ request('status') === 'active' ? 'selected' : '' }}>
                                    Aktif
                                </option>
                                <option value="inactive"
                                    {{ request('status') === 'inactive' ? 'selected' : '' }}>
                                    Nonaktif
                                </option>
                            </select>
                        </div>

                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-primary flex-grow-1">
                                <i class="bi bi-search me-1"></i> Cari
                            </button>

                            <a href="{{ route('admin.members.index') }}"
                               class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            {{-- TABEL ANGGOTA --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-0">Daftar Anggota</h5>
                        <small class="text-muted">
                            Total {{ $members->total() }} anggota
                        </small>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">No.</th>
                                    <th>Anggota</th>
                                    <th>Kontak</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Tanggal Bergabung</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($members as $index => $member)
                                    <tr>
                                        <td class="ps-3">
                                            {{ $members->firstItem() + $index }}
                                        </td>

                                        <td>
                                            <div class="fw-semibold">
                                                {{ $member->name }}
                                            </div>

                                            <small class="text-muted d-block">
                                                ID Publik:
                                                @if($member->public_id)
                                                    <span class="text-primary fw-semibold">
                                                        {{ $member->public_id }}
                                                    </span>
                                                @else
                                                    <span class="text-danger">Belum dibuat</span>
                                                @endif
                                            </small>                                            


                                        </td>

                                        <td>
                                            <div>{{ $member->email }}</div>
                                            <small class="text-muted">
                                                {{ $member->phone ?: '-' }}
                                            </small>
                                        </td>

                                        <td>
                                            @foreach ($member->roles as $role)
                                                <span class="badge bg-light text-dark border">
                                                    {{ $role->display_name }}
                                                </span>
                                            @endforeach
                                        </td>

                                        <td>
                                            @if ($member->is_active)
                                                <span class="badge bg-success-subtle text-success">
                                                    Aktif
                                                </span>
                                            @else
                                                <span class="badge bg-danger-subtle text-danger">
                                                    Nonaktif
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            {{ $member->created_at?->format('d/m/Y') ?? '-' }}
                                        </td>


                                        <td class="text-center">
                                            <div class="dropdown">
                                                <button
                                                    class="btn btn-sm btn-outline-primary dropdown-toggle"
                                                    type="button"
                                                    data-bs-toggle="dropdown"
                                                    aria-expanded="false"
                                                >
                                                    <i class="bi bi-gear me-1"></i>
                                                    Aksi
                                                </button>

                                                <ul class="dropdown-menu dropdown-menu-end shadow-sm">

                                                    <li>
                                                        <a class="dropdown-item"
                                                        href="{{ route('admin.members.activity', $member->id) }}">
                                                            <i class="bi bi-clock-history me-2"></i>
                                                            Riwayat Aktivitas
                                                        </a>
                                                    </li>


                                                    <li>
                                                        @if(empty($member->public_id))
                                                            <form
                                                                action="{{ route('admin.members.public-id.generate', $member->id) }}"
                                                                method="POST"
                                                                onsubmit="return confirm('Buat ID Publik untuk anggota {{ addslashes($member->name) }}?')"
                                                            >
                                                                @csrf
                                                                <button type="submit" class="dropdown-item text-primary">
                                                                    <i class="bi bi-fingerprint me-2"></i>
                                                                    Buat ID Publik
                                                                </button>
                                                            </form>
                                                        @else
                                                            <span class="dropdown-item text-muted disabled">
                                                                <i class="bi bi-check-circle-fill me-2 text-success"></i>
                                                                ID Publik Sudah Dibuat
                                                            </span>
                                                        @endif
                                                    </li>

                                                    <li>
                                                        <a class="dropdown-item"
                                                        href="{{ route('admin.members.roles.edit', $member->id) }}">
                                                            <i class="bi bi-person-gear me-2"></i>
                                                            Atur Role
                                                        </a>
                                                    </li>

                                                    <li>
                                                        <form
                                                            action="{{ route('admin.members.password.reset', $member->id) }}"
                                                            method="POST"   
                                                            onsubmit="return confirm('Yakin ingin membuat password sementara baru untuk anggota ini? Password lama tidak akan berlaku lagi.')"

                                                        >
                                                            @csrf
                                                            <button type="submit" class="dropdown-item">
                                                                <i class="bi bi-key me-2"></i>
                                                                Reset Password
                                                            </button>
                                                        </form>
                                                    </li>

                                                    <li><hr class="dropdown-divider"></li>

                                                    <li>
                                                        <form
                                                            action="{{ route('admin.members.status', $member->id) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('Yakin ingin mengubah status akun ini?')"
                                                        >
                                                            @csrf
                                                            @method('PATCH')

                                                            <button type="submit" class="dropdown-item">
                                                                @if($member->is_active)
                                                                    <i class="bi bi-person-x me-2 text-danger"></i>
                                                                    Nonaktifkan Akun
                                                                @else
                                                                    <i class="bi bi-person-check me-2 text-success"></i>
                                                                    Aktifkan Akun
                                                                @endif
                                                            </button>
                                                        </form>
                                                    </li>

                                                </ul>
                                            </div>
                                        </td>


                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5">
                                            <i class="bi bi-people fs-1 text-muted"></i>
                                            <p class="fw-semibold mt-2 mb-1">
                                                Anggota tidak ditemukan
                                            </p>
                                            <small class="text-muted">
                                                Coba ubah kata kunci atau filter pencarian.
                                            </small>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if ($members->hasPages())
                    <div class="card-footer bg-white">
                        {{ $members->links() }}
                    </div>
                @endif
            </div>

        </section>
    </div>
</main>

@push('scripts')
<script>
function copyTemporaryPassword() {
    const password = document.getElementById('temporaryPassword')?.innerText;

    if (password) {
        navigator.clipboard.writeText(password)
            .then(() => alert('Password berhasil disalin.'));
    }
}
</script>
@endpush
@endsection
