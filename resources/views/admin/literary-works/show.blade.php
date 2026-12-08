
@extends('layouts.app')

@section('title', 'Periksa Karya | PANGLIMA')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin-literary-works.css') }}">
@endpush
@stack('styles')

@section('content')
@php
    $labels = [
        'pending' => 'Menunggu Verifikasi',
        'revision' => 'Perlu Revisi',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
    ];

    $statusClasses = [
        'pending' => 'lwd-status-pending',
        'revision' => 'lwd-status-revision',
        'approved' => 'lwd-status-approved',
        'rejected' => 'lwd-status-rejected',
    ];

    $statusLabel = $labels[$work->status] ?? $work->status;
    $statusClass = $statusClasses[$work->status] ?? 'lwd-status-default';
@endphp

{{-- LAYOUT ADMIN SAMA SEPERTI DASHBOARD --}}
<main class="admin-dashboard">
    <div class="admin-container admin-layout">

        {{-- SIDEBAR ADMIN --}}
        @include('components.admin-navigation')

        {{-- KONTEN UTAMA --}}
        <div class="admin-content">

            <div class="admin-container lwd-page">

                {{-- HEADER --}}
                <div class="lwd-header">
                    <div>
                        <a href="{{ route('admin.literary-works.index') }}" class="lwd-back">
                            <i class="bi bi-arrow-left"></i>
                            Kembali ke daftar karya
                        </a>

                        <div class="lwd-heading">
                            <span class="lwd-eyebrow">PANGLIMA ADMINISTRATION</span>
                            <h1>Pemeriksaan Karya</h1>
                            <p>Periksa karya anggota dan berikan keputusan verifikasi.</p>
                        </div>
                    </div>

                    <div class="lwd-header-id">
                        <span>ID Pengajuan</span>
                        <strong>#{{ $work->id }}</strong>
                    </div>
                </div>

                {{-- NOTIFIKASI --}}
                @if(session('success'))
                    <div class="lwd-alert lwd-alert-success">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="lwd-alert lwd-alert-danger">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        <div>
                            <strong>Keputusan belum dapat diproses.</strong>
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <div class="lwd-layout">

                    {{-- KOLOM UTAMA --}}
                    <main class="lwd-main">

                        {{-- DETAIL KARYA --}}
                        <section class="lwd-card">

                            <div class="lwd-card-top">
                                <span class="lwd-status {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>

                                <span class="lwd-submitted">
                                    <i class="bi bi-calendar3"></i>
                                    {{ $work->created_at->format('d F Y, H:i') }}
                                </span>
                            </div>

                            <div class="lwd-work-heading">
                                <span class="lwd-category">
                                    <i class="bi bi-bookmark-star"></i>
                                    {{ $work->workType->name ?? 'Jenis karya' }}
                                </span>

                                <h2>{{ $work->title }}</h2>

                                <div class="lwd-author">
                                    <span class="lwd-avatar">
                                        {{ strtoupper(substr($work->user->name ?? 'A', 0, 1)) }}
                                    </span>
                                    <div>
                                        <strong>{{ $work->user->name ?? '-' }}</strong>
                                        <small>Anggota PANGLIMA</small>
                                    </div>
                                </div>
                            </div>

                            <div class="lwd-divider"></div>

                            <div class="lwd-section">
                                <h3><i class="bi bi-card-text"></i> Deskripsi Karya</h3>
                                <div class="lwd-description">
                                    {{ $work->description ?: 'Tidak ada deskripsi karya.' }}
                                </div>
                            </div>

                            <div class="lwd-divider"></div>

                            <div class="lwd-section">
                                <h3><i class="bi bi-file-earmark-richtext"></i> Konten Karya</h3>

                                @if($work->cover_path)
                                    <div class="lwd-cover">
                                        <img
                                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($work->cover_path) }}"
                                            alt="Sampul {{ $work->title }}"
                                        >
                                    </div>
                                @endif

                                @if($work->file_path)
                                    <div class="lwd-file">
                                        <div class="lwd-file-icon">
                                            <i class="bi bi-file-earmark-pdf"></i>
                                        </div>

                                        <div class="lwd-file-info">
                                            <strong>{{ $work->file_name ?: 'Berkas karya' }}</strong>
                                            <small>Dokumen karya anggota</small>
                                        </div>

                                        <a
                                            href="{{ route('panglima.literary-works.read', $work->id) }}"
                                            target="_blank"
                                            rel="noopener"
                                            class="lwd-file-action"
                                        >
                                            Buka <i class="bi bi-box-arrow-up-right"></i>
                                        </a>
                                    </div>
                                @elseif($work->youtube_url)
                                    <a
                                        href="{{ $work->youtube_url }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="lwd-content-link lwd-youtube"
                                    >
                                        <i class="bi bi-youtube"></i>
                                        Tonton Video Karya
                                        <i class="bi bi-arrow-up-right"></i>
                                    </a>
                                @elseif($work->external_url)
                                    <a
                                        href="{{ $work->external_url }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="lwd-content-link"
                                    >
                                        <i class="bi bi-link-45deg"></i>
                                        Buka Tautan Karya
                                        <i class="bi bi-arrow-up-right"></i>
                                    </a>
                                @else
                                    <div class="lwd-empty">
                                        Konten karya tidak tersedia.
                                    </div>
                                @endif
                            </div>
                        </section>

                        {{-- RIWAYAT REVISI --}}
                        <section class="lwd-card lwd-history-card">
                            <div class="lwd-card-heading">
                                <div>
                                    <span class="lwd-eyebrow">DOCUMENT HISTORY</span>
                                    <h3>Riwayat Pengajuan</h3>
                                    <p>Catatan perjalanan pengajuan dan revisi karya.</p>
                                </div>

                                <span class="lwd-history-count">
                                    {{ $work->revisions->count() }} Riwayat
                                </span>
                            </div>

                            @forelse($work->revisions as $revision)
                                <article class="lwd-revision">
                                    <div class="lwd-revision-top">
                                        <div class="lwd-revision-number">
                                            <span>{{ $revision->revision_number }}</span>
                                            <div>
                                                <strong>Pengajuan ke-{{ $revision->revision_number }}</strong>
                                                <small>
                                                    {{ $revision->created_at->format('d F Y, H:i') }}
                                                </small>
                                            </div>
                                        </div>

                                        <span class="lwd-status {{ $statusClasses[$revision->status] ?? 'lwd-status-default' }}">
                                            {{ $labels[$revision->status] ?? $revision->status }}
                                        </span>
                                    </div>

                                    <div class="lwd-revision-content">
                                        <h4>{{ $revision->title }}</h4>

                                        @if($revision->description)
                                            <p>{{ $revision->description }}</p>
                                        @endif

                                        @if($revision->file_path)
                                            <a
                                                href="{{ asset('storage/' . $revision->file_path) }}"
                                                target="_blank"
                                                rel="noopener"
                                                class="lwd-revision-link"
                                            >
                                                <i class="bi bi-file-earmark"></i>
                                                Lihat berkas versi ini
                                            </a>
                                        @elseif($revision->youtube_url)
                                            <a href="{{ $revision->youtube_url }}" target="_blank" rel="noopener noreferrer" class="lwd-revision-link">
                                                <i class="bi bi-youtube"></i>
                                                Lihat video
                                            </a>
                                        @elseif($revision->external_url)
                                            <a href="{{ $revision->external_url }}" target="_blank" rel="noopener noreferrer" class="lwd-revision-link">
                                                <i class="bi bi-link-45deg"></i>
                                                Lihat tautan
                                            </a>
                                        @endif
                                    </div>

                                    @if($revision->submission_notes)
                                        <div class="lwd-note lwd-note-member">
                                            <strong><i class="bi bi-chat-left-text"></i> Catatan anggota</strong>
                                            <p>{{ $revision->submission_notes }}</p>
                                        </div>
                                    @endif

                                    @if($revision->review_notes)
                                        <div class="lwd-note lwd-note-reviewer">
                                            <strong><i class="bi bi-clipboard-check"></i> Catatan pemeriksa</strong>
                                            <p>{{ $revision->review_notes }}</p>
                                        </div>
                                    @endif
                                </article>
                            @empty
                                <div class="lwd-empty-history">
                                    <i class="bi bi-clock-history"></i>
                                    <strong>Belum ada riwayat pengajuan</strong>
                                    <p>Riwayat revisi akan muncul di bagian ini.</p>
                                </div>
                            @endforelse
                        </section>

                    </main>

                    {{-- SIDEBAR INFORMASI DAN KEPUTUSAN --}}
                    <aside class="lwd-sidebar">

                        {{-- INFORMASI ANGGOTA --}}
                        <section class="lwd-card">
                            <div class="lwd-sidebar-heading">
                                <span class="lwd-icon-box">
                                    <i class="bi bi-person-badge"></i>
                                </span>
                                <h3>Informasi Anggota</h3>
                            </div>

                            <div class="lwd-member">
                                <span class="lwd-member-avatar">
                                    {{ strtoupper(substr($work->user->name ?? 'A', 0, 1)) }}
                                </span>
                                <div>
                                    <strong>{{ $work->user->name ?? '-' }}</strong>
                                    <small>Pengaju karya</small>
                                </div>
                            </div>

                            <div class="lwd-info-list">
                                <div>
                                    <span>Jenis karya</span>
                                    <strong>{{ $work->workType->name ?? '-' }}</strong>
                                </div>

                                <div>
                                    <span>Tanggal pengajuan</span>
                                    <strong>{{ $work->created_at->format('d/m/Y H:i') }}</strong>
                                </div>

                                <div>
                                    <span>Status pengajuan</span>
                                    <strong>{{ $statusLabel }}</strong>
                                </div>
                            </div>

                            <div class="lwd-xp-box">
                                <div>
                                    <span>Penghargaan XP</span>
                                    <small>Diberikan setelah karya disetujui</small>
                                </div>
                                <strong>
                                    {{ number_format($work->xp_awarded > 0 ? $work->xp_awarded : ($work->workType->xp_amount ?? 0)) }}
                                    <small>XP</small>
                                </strong>
                            </div>
                        </section>

                        {{-- FORM KEPUTUSAN --}}
                        @if($work->status === 'pending')
                            <section class="lwd-card lwd-decision-card">
                                <div class="lwd-decision-heading">
                                    <span class="lwd-icon-box">
                                        <i class="bi bi-clipboard2-check"></i>
                                    </span>
                                    <div>
                                        <h3>Keputusan Pemeriksaan</h3>
                                        <p>Tentukan hasil pemeriksaan karya ini.</p>
                                    </div>
                                </div>

                                <form
                                    id="lwd-decision-form"
                                    method="POST"
                                    action="{{ route('admin.literary-works.decision', $work->id) }}"
                                >
                                    @csrf

                                    <div class="lwd-form-group">
                                        <label for="decision">Hasil keputusan</label>

                                        <select
                                            name="decision"
                                            id="decision"
                                            class="form-select"
                                            required
                                        >
                                            <option value="">Pilih keputusan</option>
                                            <option value="approved" @selected(old('decision') === 'approved')>
                                                Setujui Karya
                                            </option>
                                            <option value="revision" @selected(old('decision') === 'revision')>
                                                Minta Revisi
                                            </option>
                                            <option value="rejected" @selected(old('decision') === 'rejected')>
                                                Tolak Karya
                                            </option>
                                        </select>
                                    </div>

                                    <div class="lwd-decision-info" id="lwd-decision-info">
                                        <i class="bi bi-info-circle"></i>
                                        <span>Pilih keputusan untuk melihat keterangannya.</span>
                                    </div>

                                    <div class="lwd-form-group">
                                        <label for="review_notes">
                                            Catatan pemeriksa
                                            <span class="lwd-required" id="lwd-note-required">*</span>
                                            <span class="lwd-optional" id="lwd-note-optional">Opsional</span>
                                        </label>

                                        <textarea
                                            name="review_notes"
                                            id="review_notes"
                                            class="form-control"
                                            rows="5"
                                            maxlength="2000"
                                            placeholder="Tuliskan catatan untuk anggota..."
                                        >{{ old('review_notes') }}</textarea>

                                        <small class="lwd-note-hint" id="lwd-note-hint">
                                            Catatan dapat dikosongkan jika karya disetujui.
                                        </small>
                                    </div>

                                    <button
                                        type="submit"
                                        id="lwd-submit"
                                        class="lwd-submit"
                                        disabled
                                    >
                                        <i class="bi bi-send-check"></i>
                                        <span>Proses Keputusan</span>
                                    </button>
                                </form>

                                <div class="lwd-decision-footnote">
                                    <i class="bi bi-shield-check"></i>
                                    Keputusan akan dicatat dalam riwayat pemeriksaan.
                                </div>
                            </section>
                        @else
                            {{-- RIWAYAT PEMERIKSAAN --}}
                            <section class="lwd-card">
                                <div class="lwd-sidebar-heading">
                                    <span class="lwd-icon-box">
                                        <i class="bi bi-clipboard-check"></i>
                                    </span>
                                    <h3>Riwayat Pemeriksaan</h3>
                                </div>

                                <div class="lwd-review-result">
                                    <span class="lwd-status {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>

                                    <div class="lwd-info-list">
                                        <div>
                                            <span>Pemeriksa</span>
                                            <strong>{{ $work->reviewer->name ?? '-' }}</strong>
                                        </div>

                                        <div>
                                            <span>Tanggal pemeriksaan</span>
                                            <strong>{{ $work->reviewed_at?->format('d/m/Y H:i') ?? '-' }}</strong>
                                        </div>

                                        @if($work->status === 'approved')
                                            <div>
                                                <span>XP diberikan</span>
                                                <strong class="lwd-xp-earned">
                                                    +{{ number_format($work->xp_awarded) }} XP
                                                </strong>
                                            </div>
                                        @endif
                                    </div>

                                    @if($work->review_notes)
                                        <div class="lwd-note lwd-note-reviewer">
                                            <strong>Catatan pemeriksa</strong>
                                            <p>{{ $work->review_notes }}</p>
                                        </div>
                                    @endif
                                </div>
                            </section>
                        @endif

                    </aside>
                </div>
            </div>

        </div>
    </div>
</main>
@endsection

@push('scripts')
<script src="{{ asset('js/panglima-literary-works.js') }}"></script>
@endpush
