@extends('layouts.app')

@section('title', 'Unggah Karya Literasi')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/panglima-literary-works.css') }}">
@endpush

@section('content')
<div class="literary-page">

    <div class="literary-header">
        <div>
            <span class="literary-eyebrow">RUANG KREATIVITAS</span>
            <h1>Unggah Karya Literasi</h1>
            <p>
                Bagikan hasil karya dan kreativitasmu kepada komunitas PANGLIMA.
            </p>
        </div>

        <a href="{{ route('panglima.literary-works.index') }}"
           class="btn-literary-primary">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>
    </div>

    <div class="literary-form-card">

        <div class="literary-form-heading">
            <i class="bi bi-journal-plus"></i>
            <div>
                <h3>Informasi Karya</h3>
                <p>Lengkapi informasi berikut sebelum mengirimkan karya.</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="literary-alert literary-alert-error">
                <strong>Periksa kembali data yang kamu masukkan.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('panglima.literary-works.store') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf

            <div class="literary-form-group">
                <label for="work_type_id">Jenis Karya <span>*</span></label>
                <select name="work_type_id"
                        id="work_type_id"
                        data-role="work-type"
                        required>
                    <option value="">Pilih jenis karya</option>

                    @foreach ($workTypes as $type)
                        <option value="{{ $type->id }}"
                                data-submission-type="{{ $type->submission_type }}"
                            {{ old('work_type_id') == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
            </div>


            {{-- DOMAIN LITERASI --}}
            <div class="literary-form-group">
                <label for="literacy_domain_id">
                    Domain Literasi <span>*</span>
                </label>

                <select name="literacy_domain_id"
                        id="literacy_domain_id"
                        required>
                    <option value="">Pilih domain literasi</option>

                    @foreach ($literacyDomains as $domain)
                        <option value="{{ $domain->id }}"
                            {{ old('literacy_domain_id') == $domain->id ? 'selected' : '' }}>
                            {{ $domain->name }}
                        </option>
                    @endforeach
                </select>

                <small>
                    Pilih bidang literasi yang paling sesuai dengan isi karyamu.
                    Domain akan diperiksa oleh admin saat verifikasi.
                </small>
            </div>



            <div class="literary-form-group">
                <label for="title">Judul Karya <span>*</span></label>
                <input type="text"
                       name="title"
                       id="title"
                       value="{{ old('title') }}"
                       maxlength="180"
                       placeholder="Masukkan judul karya"
                       required>
            </div>

            <div class="literary-form-group">
                <label for="description">Deskripsi Karya</label>
                <textarea name="description"
                          id="description"
                          rows="4"
                          placeholder="Ceritakan secara singkat tentang karya yang kamu buat...">{{ old('description') }}</textarea>
            </div>

            <div class="literary-upload-divider">
                <span>KARYA</span>
            </div>

            <p class="literary-form-help">
                Sumber karya akan menyesuaikan jenis karya yang kamu pilih.
            </p>

            {{-- SUMBER PDF --}}
            <div class="literary-form-group"
                 data-source-section="pdf"
                 hidden>
                <label for="file-pdf">Unggah Dokumen PDF <span>*</span></label>
                <input type="file"
                       name="file"
                       id="file-pdf"
                       data-source-input
                       accept=".pdf,application/pdf">
                <small>Format PDF, maksimal 20 MB.</small>
            </div>

            {{-- SUMBER GAMBAR --}}
            <div class="literary-form-group"
                 data-source-section="image"
                 hidden>
                <label for="file-image">Unggah Gambar Karya <span>*</span></label>
                <input type="file"
                       name="file"
                       id="file-image"
                       data-source-input
                       accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                       disabled>
                <small>Format JPG atau PNG, maksimal 20 MB.</small>
            </div>

            {{-- SUMBER YOUTUBE --}}
            <div class="literary-form-group"
                 data-source-section="youtube"
                 hidden>
                <label for="youtube_url">Tautan Video YouTube <span>*</span></label>
                <input type="url"
                       name="youtube_url"
                       id="youtube_url"
                       data-source-input
                       value="{{ old('youtube_url') }}"
                       placeholder="https://www.youtube.com/watch?v=..."
                       disabled>
                <small>
                    Cukup masukkan tautan video YouTube publik atau tidak publik (unlisted).
                    Tidak perlu mengunggah file video.
                </small>
            </div>

            {{-- SUMBER EKSTERNAL --}}
            <div class="literary-form-group"
                 data-source-section="external"
                 hidden>
                <label for="external_url">Tautan Publikasi Eksternal <span>*</span></label>
                <input type="url"
                       name="external_url"
                       id="external_url"
                       data-source-input
                       value="{{ old('external_url') }}"
                       placeholder="https://..."
                       disabled>
                <small>
                    Masukkan tautan artikel, jurnal, atau publikasi digital.
                </small>
            </div>

            <div class="literary-upload-divider">
                <span>SAMPUL KARYA</span>
            </div>

            <div class="literary-form-group">
                <label for="cover">Sampul atau Gambar Pratinjau</label>
                <input type="file"
                       name="cover"
                       id="cover"
                       accept=".jpg,.jpeg,.png,image/jpeg,image/png">
                <small>Opsional. Format JPG atau PNG, maksimal 5 MB.</small>
            </div>

            <div class="literary-form-notice">
                <i class="bi bi-info-circle"></i>
                <div>
                    <strong>Informasi verifikasi</strong>
                    <p>
                        Karya yang dikirim akan diperiksa oleh admin.
                        XP akan diberikan setelah karya disetujui.
                    </p>
                </div>
            </div>

            <div class="literary-form-actions">
                <a href="{{ route('panglima.literary-works.index') }}"
                   class="btn-literary-secondary">
                    Batal
                </a>

                <button type="submit" class="btn-literary-primary">
                    <i class="bi bi-send"></i>
                    Kirim Karya
                </button>
            </div>

        </form>
    </div>
</div>
@endsection

<script src="{{ asset('js/panglima-literary-works.js') }}" defer></script>