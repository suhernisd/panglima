
@extends('layouts.app')

@section('title', 'Buat Diskusi Baru - PANGLIMA')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/panglima-forums.css') }}">
@endpush

@section('content')
<div class="container py-4">

    {{-- Breadcrumb --}}
    <div class="pf-breadcrumb mb-4">
        <a href="{{ route('panglima.home') }}">Beranda</a>
        <i class="bi bi-chevron-right"></i>
        <a href="{{ route('panglima.forums.index') }}">Forum Literasi</a>
        <i class="bi bi-chevron-right"></i>
        <span>Buat Diskusi</span>
    </div>

    {{-- Header --}}
    <div class="pf-form-header mb-4">
        <div>
            <span class="pf-section-label">FORUM LITERASI PANGLIMA</span>
            <h1>Buat Diskusi Baru</h1>
            <p>
                Bagikan gagasan, pengalaman, dan pertanyaanmu
                bersama komunitas literasi PANGLIMA.
            </p>
        </div>
    </div>

    <div class="row g-4">

        {{-- Form --}}
        <div class="col-lg-8">

            <div class="pf-form-card">

                <form action="{{ route('panglima.forums.store.general') }}"
                      method="POST">
                    @csrf

                    {{-- Kategori --}}
                    <div class="mb-4">
                        <label for="forum_id" class="pf-form-label">
                            Kategori Diskusi
                            <span class="text-danger">*</span>
                        </label>

                        <select name="forum_id"
                                id="forum_id"
                                class="form-select pf-form-control @error('forum_id') is-invalid @enderror"
                                required>

                            <option value="">Pilih kategori diskusi</option>

                            @foreach($forums as $forum)
                                <option value="{{ $forum->id }}"
                                    {{ old('forum_id') == $forum->id ? 'selected' : '' }}>
                                    {{ $forum->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('forum_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Pilih kategori yang paling sesuai dengan topik diskusimu.
                        </small>
                    </div>

                    {{-- Judul --}}
                    <div class="mb-4">
                        <label for="title" class="pf-form-label">
                            Judul Diskusi
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="title"
                               id="title"
                               class="form-control pf-form-control @error('title') is-invalid @enderror"
                               value="{{ old('title') }}"
                               maxlength="200"
                               placeholder="Tuliskan judul diskusimu..."
                               required>

                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Isi --}}
                    <div class="mb-4">
                        <label for="body" class="pf-form-label">
                            Isi Diskusi
                            <span class="text-danger">*</span>
                        </label>

                        <textarea name="body"
                                  id="body"
                                  rows="9"
                                  class="form-control pf-form-control pf-form-textarea @error('body') is-invalid @enderror"
                                  placeholder="Ceritakan gagasan atau pertanyaanmu..."
                                  required>{{ old('body') }}</textarea>

                        @error('body')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Pemberitahuan --}}
                    <div class="pf-form-notice mb-4">
                        <i class="bi bi-info-circle"></i>
                        <div>
                            <strong>Jaga diskusi tetap positif.</strong>
                            <p>
                                Gunakan bahasa yang santun, saling menghargai,
                                dan hindari konten yang melanggar aturan komunitas.
                            </p>
                        </div>
                    </div>

                    {{-- Tombol --}}
                    <div class="pf-form-actions">
                        <a href="{{ route('panglima.forums.index') }}"
                           class="pf-btn pf-btn-cancel">
                            Batal
                        </a>

                        <button type="submit"
                                class="pf-btn pf-btn-submit">
                            <i class="bi bi-send"></i>
                            Terbitkan Diskusi
                        </button>
                    </div>

                </form>

            </div>
        </div>

        {{-- Sidebar --}}
        <div class="col-lg-4">
            <div class="pf-form-sidebar">
                <div class="pf-sidebar-icon">
                    <i class="bi bi-chat-square-heart"></i>
                </div>

                <h4>Mulai Percakapan Bermakna</h4>

                <p>
                    Forum PANGLIMA menjadi ruang untuk bertukar
                    pengetahuan, pengalaman, dan inspirasi.
                </p>

                <div class="pf-tip-item">
                    <i class="bi bi-check-circle-fill"></i>
                    Gunakan judul yang jelas.
                </div>

                <div class="pf-tip-item">
                    <i class="bi bi-check-circle-fill"></i>
                    Pilih kategori yang sesuai.
                </div>

                <div class="pf-tip-item">
                    <i class="bi bi-check-circle-fill"></i>
                    Sampaikan gagasan dengan santun.
                </div>

                <div class="pf-tip-item">
                    <i class="bi bi-check-circle-fill"></i>
                    Hargai pendapat anggota lain.
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
