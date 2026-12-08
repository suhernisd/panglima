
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
                    <h1>Daftar Soal</h1>
                    <p>
                        Bank Soal / {{ $questionGroup->title }}
                    </p>
                </div>

                <a href="{{ route('admin.question-bank.questions.create', $questionGroup) }}"
                   class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>
                    Tambah Soal
                </a>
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

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="mb-1">{{ $questionGroup->title }}</h4>
                        <small class="text-muted">
                            Daftar pertanyaan dalam kelompok soal ini.
                        </small>
                    </div>

                    <a href="{{ route('admin.question-bank.index') }}"
                       class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>
                        Kembali ke Bank Soal
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th width="60">No.</th>
                                <th>Pertanyaan</th>
                                <th class="text-center">Tipe</th>
                                <th class="text-center">Poin</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($questions as $question)
                                <tr>
                                    <td>
                                        {{ $questions->firstItem() + $loop->index }}
                                    </td>

                                    <td>
                                        {{ \Illuminate\Support\Str::limit(strip_tags($question->question), 100) }}
                                    </td>

                                    <td class="text-center">
                                        <span class="badge bg-info">
                                            Pilihan Ganda
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        {{ $question->points }}
                                    </td>

                                    <td class="text-center">
                                        @if($question->is_active)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-secondary">Nonaktif</span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">

                                            <a href="{{ route('admin.question-bank.questions.edit', [$questionGroup, $question]) }}"
                                               class="btn btn-sm btn-warning"
                                               title="Edit">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <form action="{{ route('admin.question-bank.questions.destroy', [$questionGroup, $question]) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus soal ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-sm btn-danger"
                                                        title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="bi bi-journal-text fs-1 text-muted"></i>
                                        <p class="fw-semibold mt-2 mb-1">
                                            Belum ada soal
                                        </p>
                                        <small class="text-muted">
                                            Tambahkan pertanyaan pertama untuk kelompok ini.
                                        </small>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $questions->links() }}
                </div>

            </section>

        </div>
    </div>
</main>
@endsection
