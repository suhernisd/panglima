
@extends('layouts.app')

@section('title', 'Manajemen Kuis | PANGLIMA')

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
                    <h1>Tambah Kuis</h1>
                    <p>Buat paket kuis dan tentukan pengaturan pengerjaannya.</p>
                </div>

                <a href="{{ route('admin.activities.quizzes.index') }}"
                   class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali data yang diisi.</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="admin-section">

                <form action="{{ route('admin.activities.quizzes.store') }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf

                    {{-- INFORMASI KUIS --}}
                    <div class="mb-4">
                        <h5>Informasi Kuis</h5>
                        <p class="text-muted">
                            Informasi dasar paket kuis.
                        </p>
                    </div>

                    <div class="mb-3">
                        <label for="title" class="form-label">
                            Judul Kuis <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="title"
                               id="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title') }}"
                               maxlength="255"
                               required>

                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- COVER KUIS --}}
                    <div class="mb-4">
                        <label for="cover" class="form-label">
                            Cover Kuis
                        </label>

                        <input type="file"
                               name="cover"
                               id="cover"
                               class="form-control @error('cover') is-invalid @enderror"
                               accept=".jpg,.jpeg,.png,.webp">

                        @error('cover')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                            Cover akan ditampilkan pada halaman aktivitas anggota.
                        </small>

                        <div id="coverPreviewContainer" class="mt-3" style="display: none;">
                            <p class="small fw-semibold mb-2">Pratinjau Cover</p>
                            <img id="coverPreview"
                                 src="#"
                                 alt="Pratinjau cover kuis"
                                 class="img-thumbnail"
                                 style="width: 320px; max-width: 100%; aspect-ratio: 16 / 9; object-fit: cover;">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="literacy_domain_id" class="form-label">
                            Domain Literasi <span class="text-danger">*</span>
                        </label>

                        <select name="literacy_domain_id"
                                id="literacy_domain_id"
                                class="form-select @error('literacy_domain_id') is-invalid @enderror"
                                required>
                            <option value="">Pilih domain literasi</option>

                            @foreach ($domains as $domain)
                                <option value="{{ $domain->id }}"
                                    @selected(old('literacy_domain_id') == $domain->id)>
                                    {{ $domain->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('literacy_domain_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Kelompok soal yang dipilih nantinya harus berasal dari satu domain ini.
                        </small>
                    </div>

                    <div class="mb-3">
                        <label for="target_level" class="form-label">
                            Sasaran Status Anggota <span class="text-danger">*</span>
                        </label>

                        <select name="target_level"
                                id="target_level"
                                class="form-select @error('target_level') is-invalid @enderror"
                                required>
                            <option value="">Pilih sasaran status</option>

                            @foreach ([
                                'all' => 'Semua Status',
                                'penjelajah' => 'Penjelajah',
                                'cendekia' => 'Cendekia',
                                'ksatria' => 'Ksatria',
                                'panglima' => 'Panglima',
                            ] as $value => $label)
                                <option value="{{ $value }}"
                                    @selected(old('target_level') === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>

                        @error('target_level')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="xp_track" class="form-label">
                            Jalur XP <span class="text-danger">*</span>
                        </label>

                        <select name="xp_track"
                                id="xp_track"
                                class="form-select @error('xp_track') is-invalid @enderror"
                                required>
                            <option value="">Pilih jalur XP</option>

                            @foreach ([
                                'penjelajah' => 'Penjelajah',
                                'cendekia' => 'Cendekia',
                                'ksatria' => 'Ksatria',
                                'panglima' => 'Panglima',
                            ] as $value => $label)
                                <option value="{{ $value }}"
                                    @selected(old('xp_track') === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>

                        @error('xp_track')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Jalur XP menentukan progres XP yang menerima hasil kuis.
                            Jalur XP tidak harus sama dengan sasaran status anggota.
                        </small>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">
                            Deskripsi
                        </label>

                        <textarea name="description"
                                  id="description"
                                  class="form-control"
                                  rows="3">{{ old('description') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label for="instructions" class="form-label">
                            Petunjuk Pengerjaan
                        </label>

                        <textarea name="instructions"
                                  id="instructions"
                                  class="form-control"
                                  rows="4">{{ old('instructions') }}</textarea>
                    </div>

                    <hr>

                    {{-- PENGATURAN PENGERJAAN --}}
                    <div class="mb-3">
                        <h5>Pengaturan Pengerjaan</h5>
                        <p class="text-muted">
                            Atur jumlah soal, metode pemilihan, waktu, dan kesempatan pengerjaan.
                        </p>
                    </div>

                    <div class="mb-3">
                        <label for="question_limit" class="form-label">
                            Jumlah Soal per Pengerjaan <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="question_limit"
                               id="question_limit"
                               class="form-control @error('question_limit') is-invalid @enderror"
                               value="{{ old('question_limit', 10) }}"
                               min="1"
                               required>

                        @error('question_limit')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Jumlah total soal yang akan dikerjakan anggota dalam satu percobaan.
                        </small>
                    </div>

                    <div class="mb-3">
                        <label for="question_selection_method" class="form-label">
                            Metode Pemilihan Soal <span class="text-danger">*</span>
                        </label>

                        <select name="question_selection_method"
                                id="question_selection_method"
                                class="form-select @error('question_selection_method') is-invalid @enderror">
                            <option value="automatic"
                                @selected(old('question_selection_method', 'automatic') === 'automatic')>
                                Otomatis (Proporsional)
                            </option>

                            <option value="manual"
                                @selected(old('question_selection_method') === 'manual')>
                                Manual (Atur Jatah per Kelompok)
                            </option>
                        </select>

                        @error('question_selection_method')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Pembagian jatah per kelompok dilakukan setelah kelompok soal dipilih di halaman edit kuis.
                        </small>
                    </div>

                    <div class="mb-3">
                        <label for="time_limit_seconds" class="form-label">
                            Batas Waktu (Menit)
                        </label>

                        <input type="number"
                               id="time_limit_seconds"
                               name="time_limit_seconds"
                               class="form-control @error('time_limit_seconds') is-invalid @enderror"
                               value="{{ old('time_limit_seconds') }}"
                               min="1"
                               placeholder="Kosongkan jika tanpa batas waktu">

                        @error('time_limit_seconds')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Isi dalam satuan menit. Kosongkan jika tidak ada batas waktu.
                        </small>
                    </div>

                    <div class="mb-3">
                        <label for="max_attempts" class="form-label">
                            Maksimal Kesempatan Pengerjaan
                        </label>

                        <input type="number"
                               id="max_attempts"
                               name="max_attempts"
                               class="form-control @error('max_attempts') is-invalid @enderror"
                               value="{{ old('max_attempts') }}"
                               min="1"
                               placeholder="Kosongkan jika tidak dibatasi">

                        @error('max_attempts')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input type="hidden" name="scoring_enabled" value="0">

                            <input class="form-check-input"
                                   type="checkbox"
                                   name="scoring_enabled"
                                   id="scoring_enabled"
                                   value="1"
                                   @checked(old('scoring_enabled', '1') == '1')>

                            <label class="form-check-label" for="scoring_enabled">
                                Aktifkan penilaian
                            </label>
                        </div>

                        <small class="text-muted">
                            Jika diaktifkan, hasil pengerjaan akan menghasilkan nilai.
                        </small>
                    </div>

                    <div class="mb-3">
                        <label for="max_score" class="form-label">
                            Nilai Maksimal
                        </label>

                        <input type="number"
                               name="max_score"
                               id="max_score"
                               class="form-control @error('max_score') is-invalid @enderror"
                               value="{{ old('max_score', 100) }}"
                               min="1">

                        @error('max_score')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input type="hidden" name="shuffle_questions" value="0">

                            <input class="form-check-input"
                                   type="checkbox"
                                   name="shuffle_questions"
                                   id="shuffle_questions"
                                   value="1"
                                   @checked(old('shuffle_questions') == '1')>

                            <label class="form-check-label" for="shuffle_questions">
                                Acak urutan soal
                            </label>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="form-check">
                            <input type="hidden" name="shuffle_options" value="0">

                            <input class="form-check-input"
                                   type="checkbox"
                                   name="shuffle_options"
                                   id="shuffle_options"
                                   value="1"
                                   @checked(old('shuffle_options') == '1')>

                            <label class="form-check-label" for="shuffle_options">
                                Acak pilihan jawaban
                            </label>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-1"></i>
                        Setelah kuis dibuat, Anda dapat memilih kelompok soal
                        dan mengatur pembagian jumlah soal per kelompok pada halaman edit kuis.
                    </div>

                    {{-- TOMBOL --}}
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.activities.quizzes.index') }}"
                           class="btn btn-light">
                            Batal
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Simpan dan Lanjutkan
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const coverInput = document.getElementById('cover');
    const preview = document.getElementById('coverPreview');
    const previewContainer = document.getElementById('coverPreviewContainer');

    let previewUrl = null;

    coverInput?.addEventListener('change', function () {
        const file = this.files[0];

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        if (!file) {
            previewContainer.style.display = 'none';
            preview.removeAttribute('src');
            return;
        }

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Format gambar harus JPG, JPEG, PNG, atau WEBP.');
            this.value = '';
            previewContainer.style.display = 'none';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran gambar maksimal 2 MB.');
            this.value = '';
            previewContainer.style.display = 'none';
            return;
        }

        previewUrl = URL.createObjectURL(file);
        preview.src = previewUrl;
        previewContainer.style.display = 'block';
    });
});
</script>
@endpush
