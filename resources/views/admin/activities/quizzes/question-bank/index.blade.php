
@extends('layouts.app')

@section('title', 'Bank Soal | PANGLIMA')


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
                    <h1>Bank Soal</h1>
                    <p>Pusat penyimpanan dan pengelolaan soal PANGLIMA.</p>
                </div>

                <div class="d-flex flex-wrap gap-2 mb-4">

                    <a href="{{ route('admin.literacy-domains.index') }}"
                    class="btn btn-outline-primary">
                        <i class="bi bi-book-half me-1"></i>
                        Domain Literasi
                    </a>

                    <a href="{{ route('admin.question-topics.index') }}"
                    class="btn btn-outline-primary">
                        <i class="bi bi-journal-text me-1"></i>
                        Topik Soal
                    </a>

                    <a href="{{ route('admin.question-groups.index') }}"
                    class="btn btn-outline-primary">
                        <i class="bi bi-folder2-open me-1"></i>
                        Kelompok Soal
                    </a>

                </div>
            </div>

            <div class="admin-welcome">
                <h4>Selamat Datang di Bank Soal</h4>
                <p class="mb-0">
                    Kelola kumpulan soal berdasarkan Domain Literasi,
                    Topik, dan Kelompok Soal. Soal yang tersimpan
                    dapat digunakan kembali untuk berbagai paket kuis
                    dan ujian.
                </p>
            </div>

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

                <div class="d-flex justify-content-between
                            align-items-center mb-3">
                    <div>
                        <h4 class="mb-1">Kelompok Soal</h4>
                        <small class="text-muted">
                            Pilih kelompok untuk melihat dan mengelola soal.
                        </small>
                    </div>

                    <span class="badge bg-primary">
                        {{ $questionGroups->total() }} Kelompok
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th width="60">No.</th>
                                <th>Nama Kelompok Soal</th>
                                <th class="text-center">Jumlah Soal</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($questionGroups as $group)
                                <tr>
                                    <td>
                                        {{ $questionGroups->firstItem() + $loop->index }}
                                    </td>

                                    <td>
                                        <div class="fw-semibold">
                                            <i class="bi bi-folder2-open me-1"></i>
                                            {{ $group->name }}
                                        </div>
                                    </td>

                                    <td class="text-center">
                                        <span class="badge bg-info">
                                            {{ $group->questions_count }} Soal
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <a href="{{ route(
                                            'admin.question-bank.questions.index',
                                            $group
                                        ) }}"
                                           class="btn btn-sm btn-primary">
                                            <i class="bi bi-eye me-1"></i>
                                            Lihat Soal
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <i class="bi bi-folder2-open fs-1 text-muted"></i>

                                        <p class="mt-2 mb-1 fw-semibold">
                                            Belum ada Kelompok Soal
                                        </p>

                                        <small class="text-muted">
                                            Buat kelompok soal terlebih dahulu
                                            sebelum menambahkan pertanyaan.
                                        </small>

                                        <div class="mt-3">
                                            <a href="{{ route('admin.question-groups.index') }}"
                                               class="btn btn-primary btn-sm">
                                                Kelola Kelompok Soal
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $questionGroups->links() }}
                </div>

            </section>

        </div>
    </div>
</main>
@endsection
