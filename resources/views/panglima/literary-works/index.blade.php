
@extends('layouts.app')

@section('title', 'Karya Literasi')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/panglima-literary-works.css') }}">
@endpush

@section('content')
<div class="literary-page">

    <div class="literary-header">
        <div>
            <span class="literary-eyebrow">RUANG KREATIVITAS</span>
            <h1>Karya Literasi</h1>
            <p>
                Bagikan karya, gagasan, dan kreativitasmu untuk menginspirasi
                masyarakat melalui literasi.
            </p>
        </div>

        <a href="{{ route('panglima.literary-works.create') }}"
           class="btn-literary-primary">
            <i class="bi bi-plus-lg"></i>
            Unggah Karya
        </a>
    </div>

    <div class="literary-summary">
        <div class="literary-summary-icon">
            <i class="bi bi-journal-richtext"></i>
        </div>
        <div>
            <span>Total Karya Saya</span>
            <strong>{{ $works->total() }}</strong>
        </div>
    </div>

    @if (session('success'))
        <div class="literary-alert literary-alert-success">
            <i class="bi bi-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if ($works->count())
        <div class="literary-list">
            @foreach ($works as $work)
                <article class="literary-card">

                    <div class="literary-card-content">
                        <div class="literary-card-top">
                            <span class="literary-type">
                                {{ $work->workType->name ?? 'Karya Literasi' }}
                            </span>

                            @php
                                $statusLabels = [
                                    'pending' => 'Menunggu Verifikasi',
                                    'approved' => 'Disetujui',
                                    'revision' => 'Perlu Revisi',
                                    'rejected' => 'Ditolak',
                                ];

                                $statusClass = [
                                    'pending' => 'status-pending',
                                    'approved' => 'status-approved',
                                    'revision' => 'status-revision',
                                    'rejected' => 'status-rejected',
                                ];
                            @endphp

                            <span class="literary-status {{ $statusClass[$work->status] ?? '' }}">
                                {{ $statusLabels[$work->status] ?? ucfirst($work->status) }}
                            </span>
                        </div>

                        <h3>{{ $work->title }}</h3>

                        <p class="literary-description">
                            {{ $work->description ?: 'Tidak ada deskripsi karya.' }}
                        </p>

                        <div class="literary-meta">
                            <span>
                                <i class="bi bi-calendar3"></i>
                                {{ $work->created_at->format('d M Y') }}
                            </span>

                            @if ($work->status === 'approved')
                                <span class="literary-xp">
                                    <i class="bi bi-star-fill"></i>
                                    +{{ $work->xp_awarded }} XP
                                </span>
                            @endif
                        </div>

                        <a href="{{ route('panglima.literary-works.show', $work->id) }}"
                           class="literary-detail-link">
                            Lihat Detail
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>

                </article>
            @endforeach
        </div>

        <div class="literary-pagination">
            {{ $works->links() }}
        </div>

    @else
        <div class="literary-empty">
            <div class="literary-empty-icon">
                <i class="bi bi-journal-plus"></i>
            </div>

            <h3>Belum Ada Karya Literasi</h3>

            <p>
                Yuk, mulai perjalanan literasimu dengan mengirimkan
                karya pertama. Karya terbaikmu bisa menginspirasi orang lain!
            </p>

            <a href="{{ route('panglima.literary-works.create') }}"
               class="btn-literary-primary">
                <i class="bi bi-plus-lg"></i>
                Kirim Karya Pertama
            </a>
        </div>
    @endif

</div>
@endsection
