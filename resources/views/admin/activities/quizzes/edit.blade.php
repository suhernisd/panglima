
@extends('layouts.app')

@section('title', 'Edit Kuis | PANGLIMA')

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
                    <h1>Edit Kuis</h1>
                    <p>Kelola informasi, cover, kelompok soal, dan pengaturan pengerjaan kuis.</p>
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

            @php
                $setting = $activity->quizSetting;

                $selectedGroupIds = array_map(
                    'intval',
                    old('question_group_ids', $selectedQuestionGroupIds ?? [])
                );

                $currentMethod = old(
                    'question_selection_method',
                    $setting?->question_selection_method ?? 'automatic'
                );

                $currentQuestionLimit = old(
                    'question_limit',
                    $setting?->question_limit ?? 10
                );

                $savedGroupLimits = old(
                    'group_question_limits',
                    $groupQuestionLimits ?? []
                );
            @endphp

            <form action="{{ route('admin.activities.quizzes.update', $activity) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                {{-- INFORMASI KUIS --}}
                <div class="admin-section mb-4">
                    <h5>Informasi Kuis</h5>
                    <p class="text-muted">Informasi dasar paket kuis.</p>

                    <div class="mb-3">
                        <label for="title" class="form-label">
                            Judul Kuis <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="title"
                               id="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $activity->title) }}"
                               maxlength="255"
                               required>

                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- COVER KUIS --}}
                    <div class="mb-4">
                        <label for="cover" class="form-label">Cover Kuis</label>

                        <div class="mb-3">
                            <img
                                id="coverPreview"
                                src="{{ $activity->cover ? asset('storage/' . $activity->cover) : '' }}"
                                alt="Cover {{ $activity->title }}"
                                class="img-thumbnail img-fluid"
                                style="max-width: 320px; {{ $activity->cover ? '' : 'display: none;' }}"
                            >

                            <p id="noCoverText"
                               class="text-muted small"
                               style="{{ $activity->cover ? 'display: none;' : '' }}">
                                Belum ada cover yang tersimpan.
                            </p>
                        </div>

                        <input type="file"
                               name="cover"
                               id="cover"
                               class="form-control @error('cover') is-invalid @enderror"
                               accept=".jpg,.jpeg,.png,.webp">

                        @error('cover')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted d-block mt-1">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                            Kosongkan jika tidak ingin mengganti cover.
                        </small>

                        @if ($activity->cover)
                            <div class="form-check mt-3">
                                <input type="checkbox"
                                       name="remove_cover"
                                       id="remove_cover"
                                       value="1"
                                       class="form-check-input"
                                       @checked(old('remove_cover') == '1')>

                                <label for="remove_cover" class="form-check-label text-danger">
                                    Hapus cover saat ini
                                </label>
                            </div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="literacy_domain_id" class="form-label">
                            Domain Literasi <span class="text-danger">*</span>
                        </label>

                        <select name="literacy_domain_id"
                                id="literacy_domain_id"
                                class="form-select @error('literacy_domain_id') is-invalid @enderror"
                                required>
                            @foreach ($domains as $domain)
                                <option value="{{ $domain->id }}"
                                    @selected(old('literacy_domain_id', $activity->literacy_domain_id) == $domain->id)>
                                    {{ $domain->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('literacy_domain_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Semua kelompok soal dalam satu kuis harus berasal dari satu domain literasi.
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
                            @foreach ([
                                'all' => 'Semua Status',
                                'penjelajah' => 'Penjelajah',
                                'cendekia' => 'Cendekia',
                                'ksatria' => 'Ksatria',
                                'panglima' => 'Panglima',
                            ] as $value => $label)
                                <option value="{{ $value }}"
                                    @selected(old('target_level', $activity->target_level) === $value)>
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
                            @foreach ([
                                'penjelajah' => 'Penjelajah',
                                'cendekia' => 'Cendekia',
                                'ksatria' => 'Ksatria',
                                'panglima' => 'Panglima',
                            ] as $value => $label)
                                <option value="{{ $value }}"
                                    @selected(old('xp_track', $activity->xp_track) === $value)>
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
                        <label for="description" class="form-label">Deskripsi</label>

                        <textarea name="description"
                                  id="description"
                                  class="form-control"
                                  rows="3">{{ old('description', $activity->description) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="instructions" class="form-label">Petunjuk Pengerjaan</label>

                        <textarea name="instructions"
                                  id="instructions"
                                  class="form-control"
                                  rows="4">{{ old('instructions', $activity->instructions) }}</textarea>
                    </div>
                </div>

                {{-- KELOMPOK SOAL --}}
                <div class="admin-section mb-4">
                    <h5>Kelompok Soal</h5>
                    <p class="text-muted">
                        Pilih satu atau beberapa kelompok soal. Semua soal aktif
                        dari kelompok terpilih akan dihubungkan dengan paket kuis.
                    </p>

                    @if ($questionGroups->isNotEmpty())
                        <div class="row">
                            @foreach ($questionGroups as $group)
                                @php
                                    $availableCount = (int) ($group->active_questions_count ?? 0);
                                    $isSelected = in_array((int) $group->id, $selectedGroupIds);
                                    $groupQuota = $savedGroupLimits[$group->id] ?? 0;
                                @endphp

                                <div class="col-md-6 mb-3">
                                    <div class="quiz-group-card">

                                        <div class="form-check">
                                            <input type="checkbox"
                                                   class="form-check-input question-group-checkbox"
                                                   name="question_group_ids[]"
                                                   id="group_{{ $group->id }}"
                                                   value="{{ $group->id }}"
                                                   data-group-id="{{ $group->id }}"
                                                   data-available="{{ $availableCount }}"
                                                   @checked($isSelected)>

                                            <label class="form-check-label fw-semibold"
                                                   for="group_{{ $group->id }}">
                                                {{ $group->title }}
                                            </label>
                                        </div>

                                        @if ($group->topic)
                                            <small class="text-muted d-block mt-2">
                                                Topik: {{ $group->topic->name }}
                                            </small>
                                        @endif

                                        @if ($group->description)
                                            <small class="text-muted d-block mt-1">
                                                {{ $group->description }}
                                            </small>
                                        @endif

                                        <div class="quiz-group-count mt-2">
                                            <i class="bi bi-collection"></i>
                                            {{ $availableCount }} soal aktif tersedia
                                        </div>

                                        <div class="manual-quota {{ $currentMethod === 'manual' ? '' : 'd-none' }}"
                                             id="quota_container_{{ $group->id }}">
                                            <label for="quota_{{ $group->id }}"
                                                   class="form-label small">
                                                Jatah soal dari kelompok ini
                                            </label>

                                            <input type="number"
                                                   name="group_question_limits[{{ $group->id }}]"
                                                   id="quota_{{ $group->id }}"
                                                   class="form-control form-control-sm group-quota-input"
                                                   min="0"
                                                   max="{{ $availableCount }}"
                                                   value="{{ $groupQuota }}"
                                                   data-group-id="{{ $group->id }}">

                                            <small class="text-muted">
                                                Maksimal {{ $availableCount }} soal.
                                            </small>
                                        </div>

                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="quota-summary mt-2">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <span class="fw-semibold">Ringkasan pembagian soal</span>
                                <span id="quota_summary_text" class="text-muted">
                                    Pilih kelompok soal terlebih dahulu.
                                </span>
                            </div>
                        </div>

                    @else
                        <div class="alert alert-warning">
                            Belum ada kelompok soal aktif pada domain ini.
                            Silakan buat kelompok soal terlebih dahulu di Bank Soal.
                        </div>
                    @endif

                    @error('question_group_ids')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror

                    @error('group_question_limits')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror
                </div>

                {{-- PENGATURAN KUIS --}}
                <div class="admin-section mb-4">
                    <h5>Pengaturan Pengerjaan</h5>

                    <div class="mb-3">
                        <label for="question_limit" class="form-label">
                            Jumlah Soal per Pengerjaan <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="question_limit"
                               id="question_limit"
                               class="form-control @error('question_limit') is-invalid @enderror"
                               min="1"
                               value="{{ $currentQuestionLimit }}"
                               required>

                        @error('question_limit')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Jumlah total soal yang dikerjakan anggota dalam satu percobaan,
                            bukan jumlah soal per kelompok.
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
                                @selected($currentMethod === 'automatic')>
                                Otomatis (Proporsional)
                            </option>

                            <option value="manual"
                                @selected($currentMethod === 'manual')>
                                Manual (Atur Jatah per Kelompok)
                            </option>
                        </select>

                        @error('question_selection_method')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Otomatis membagi jumlah soal berdasarkan ketersediaan soal aktif.
                            Manual memungkinkan admin menentukan jatah setiap kelompok.
                        </small>
                    </div>

                    <div class="mb-3">
                        <label for="time_limit_seconds" class="form-label">
                            Batas Waktu (Detik)
                        </label>

                        <input type="number"
                               name="time_limit_seconds"
                               id="time_limit_seconds"
                               class="form-control @error('time_limit_seconds') is-invalid @enderror"
                               min="1"
                               value="{{ old('time_limit_seconds', $setting?->time_limit_seconds) }}">

                        @error('time_limit_seconds')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Kosongkan jika tidak ada batas waktu.
                        </small>
                    </div>

                    <div class="mb-3">
                        <label for="max_attempts" class="form-label">
                            Maksimal Percobaan
                        </label>

                        <input type="number"
                               name="max_attempts"
                               id="max_attempts"
                               class="form-control @error('max_attempts') is-invalid @enderror"
                               min="1"
                               value="{{ old('max_attempts', $setting?->max_attempts) }}">

                        @error('max_attempts')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Kosongkan jika peserta boleh mengerjakan tanpa batas.
                        </small>
                    </div>

                    <hr>

                    <div class="form-check mb-3">
                        <input type="hidden" name="shuffle_questions" value="0">

                        <input type="checkbox"
                               name="shuffle_questions"
                               id="shuffle_questions"
                               value="1"
                               class="form-check-input"
                               @checked(old('shuffle_questions', $setting?->shuffle_questions ?? false))>

                        <label for="shuffle_questions" class="form-check-label">
                            Acak urutan soal
                        </label>
                    </div>

                    <div class="form-check mb-3">
                        <input type="hidden" name="shuffle_options" value="0">

                        <input type="checkbox"
                               name="shuffle_options"
                               id="shuffle_options"
                               value="1"
                               class="form-check-input"
                               @checked(old('shuffle_options', $setting?->shuffle_options ?? false))>

                        <label for="shuffle_options" class="form-check-label">
                            Acak pilihan jawaban
                        </label>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mb-4">
                    <a href="{{ route('admin.activities.quizzes.index') }}"
                       class="btn btn-light">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const methodSelect = document.getElementById('question_selection_method');
    const questionLimitInput = document.getElementById('question_limit');
    const groupCheckboxes = document.querySelectorAll('.question-group-checkbox');
    const quotaInputs = document.querySelectorAll('.group-quota-input');
    const summaryText = document.getElementById('quota_summary_text');

    // PREVIEW COVER
    const coverInput = document.getElementById('cover');
    const coverPreview = document.getElementById('coverPreview');
    const noCoverText = document.getElementById('noCoverText');

    const savedCoverUrl = @json(
        $activity->cover ? asset('storage/' . $activity->cover) : null
    );

    let previewUrl = null;

    coverInput.addEventListener('change', function () {
        const file = this.files[0];

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        if (!file) {
            coverPreview.src = savedCoverUrl || '';
            coverPreview.style.display = savedCoverUrl ? 'block' : 'none';
            noCoverText.style.display = savedCoverUrl ? 'none' : 'block';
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
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran gambar maksimal 2 MB.');
            this.value = '';
            return;
        }

        previewUrl = URL.createObjectURL(file);
        coverPreview.src = previewUrl;
        coverPreview.style.display = 'block';
        noCoverText.style.display = 'none';
    });

    // PENGATURAN KELOMPOK SOAL
    function updateQuotaVisibility() {
        const isManual = methodSelect.value === 'manual';

        groupCheckboxes.forEach(function (checkbox) {
            const container = document.getElementById(
                'quota_container_' + checkbox.dataset.groupId
            );

            if (container) {
                container.classList.toggle('d-none', !isManual);
            }
        });

        updateQuotaSummary();
    }

    function updateQuotaSummary() {
        if (!summaryText) {
            return;
        }

        let selectedCount = 0;
        let totalAvailable = 0;
        let totalQuota = 0;

        groupCheckboxes.forEach(function (checkbox) {
            if (!checkbox.checked) {
                return;
            }

            selectedCount++;
            totalAvailable += Number(checkbox.dataset.available || 0);

            const quotaInput = document.querySelector(
                '.group-quota-input[data-group-id="' + checkbox.dataset.groupId + '"]'
            );

            if (quotaInput) {
                totalQuota += Number(quotaInput.value || 0);
            }
        });

        if (selectedCount === 0) {
            summaryText.textContent = 'Pilih kelompok soal terlebih dahulu.';
            summaryText.className = 'text-muted';
            return;
        }

        if (methodSelect.value === 'manual') {
            const target = Number(questionLimitInput.value || 0);
            const difference = totalQuota - target;

            if (difference === 0) {
                summaryText.textContent =
                    totalQuota + ' dari ' + target + ' soal. Pembagian sudah sesuai.';
                summaryText.className = 'text-success';
            } else {
                summaryText.textContent =
                    totalQuota + ' dari ' + target + ' soal. ' +
                    (difference > 0
                        ? 'Kelebihan ' + difference + ' soal.'
                        : 'Masih kurang ' + Math.abs(difference) + ' soal.');

                summaryText.className = 'text-danger';
            }
        } else {
            summaryText.textContent =
                selectedCount + ' kelompok dipilih, tersedia ' +
                totalAvailable + ' soal aktif untuk ' +
                questionLimitInput.value + ' soal per pengerjaan.';

            summaryText.className =
                totalAvailable >= Number(questionLimitInput.value)
                    ? 'text-muted'
                    : 'text-danger';
        }
    }

    methodSelect.addEventListener('change', updateQuotaVisibility);

    groupCheckboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', updateQuotaSummary);
    });

    quotaInputs.forEach(function (input) {
        input.addEventListener('input', updateQuotaSummary);
    });

    questionLimitInput.addEventListener('input', updateQuotaSummary);

    updateQuotaVisibility();
});
</script>
@endpush
