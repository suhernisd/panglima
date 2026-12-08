@extends('layouts.app')

@section('title', 'Edit Soal | PANGLIMA')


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
                    <h1>Edit Soal</h1>
                    <p>Bank Soal / {{ $questionGroup->title }}</p>
                </div>

                <a href="{{ route('admin.question-bank.questions.index', $questionGroup) }}"
                   class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali
                </a>
            </div>

            <section class="admin-section">

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">

                        <div class="alert alert-info">
                            <i class="bi bi-folder2-open me-2"></i>
                            Kelompok Soal:
                            <strong>{{ $questionGroup->title }}</strong>
                        </div>

                        <form action="{{ route('admin.question-bank.questions.update', [$questionGroup, $question]) }}"
                              method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Pertanyaan <span class="text-danger">*</span>
                                </label>

                                <textarea name="question"
                                          class="form-control @error('question') is-invalid @enderror"
                                          rows="4"
                                          required>{{ old('question', $question->question) }}</textarea>

                                @error('question')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <input type="hidden"
                                   name="question_type"
                                   value="single_choice">

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Pilihan Jawaban
                                    <span class="text-danger">*</span>
                                </label>

                                <small class="text-muted d-block mb-2">
                                    Centang tepat satu jawaban yang benar.
                                </small>

                                <div id="options-container">

                                    @php
                                        $existingOptions = old('options');

                                        if ($existingOptions === null) {
                                            $existingOptions = $question->options
                                                ->sortBy('sort_order')
                                                ->values()
                                                ->map(function ($option) {
                                                    return [
                                                        'option_text' => $option->option_text,
                                                        'is_correct' => $option->is_correct,
                                                    ];
                                                })
                                                ->toArray();
                                        }
                                    @endphp

                                    @foreach($existingOptions as $index => $option)
                                        <div class="option-item border rounded p-3 mb-2">
                                            <div class="d-flex gap-2 align-items-start">

                                                <div class="flex-grow-1">
                                                    <label class="form-label">
                                                        Pilihan {{ $index + 1 }}
                                                    </label>

                                                    <input type="text"
                                                           name="options[{{ $index }}][option_text]"
                                                           class="form-control @error('options.' . $index . '.option_text') is-invalid @enderror"
                                                           value="{{ $option['option_text'] ?? '' }}"
                                                           placeholder="Tuliskan pilihan jawaban..."
                                                           required>

                                                    @error('options.' . $index . '.option_text')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="pt-4">
                                                    <div class="form-check">
                                                        <input type="checkbox"
                                                               name="options[{{ $index }}][is_correct]"
                                                               value="1"
                                                               class="form-check-input"
                                                               {{ !empty($option['is_correct']) ? 'checked' : '' }}>

                                                        <label class="form-check-label">
                                                            Benar
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="pt-4">
                                                    <button type="button"
                                                            class="btn btn-outline-danger btn-sm remove-option">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>

                                            </div>
                                        </div>
                                    @endforeach

                                </div>

                                @error('options')
                                    <div class="text-danger small mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <button type="button"
                                        class="btn btn-outline-primary btn-sm mt-2"
                                        id="add-option">
                                    <i class="bi bi-plus-circle me-1"></i>
                                    Tambah Pilihan
                                </button>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">
                                        Poin <span class="text-danger">*</span>
                                    </label>

                                    <input type="number"
                                           name="points"
                                           class="form-control @error('points') is-invalid @enderror"
                                           value="{{ old('points', $question->points) }}"
                                           min="1"
                                           required>

                                    @error('points')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">
                                        Urutan Soal
                                    </label>

                                    <input type="number"
                                           name="sort_order"
                                           class="form-control"
                                           value="{{ old('sort_order', $question->sort_order) }}"
                                           min="0">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Pembahasan / Penjelasan
                                </label>

                                <textarea name="explanation"
                                          class="form-control"
                                          rows="3">{{ old('explanation', $question->explanation) }}</textarea>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    Status Soal
                                </label>

                                <select name="is_active"
                                        class="form-select"
                                        required>
                                    <option value="1"
                                        {{ old('is_active', (string) $question->is_active) == '1' ? 'selected' : '' }}>
                                        Aktif
                                    </option>

                                    <option value="0"
                                        {{ old('is_active', (string) $question->is_active) == '0' ? 'selected' : '' }}>
                                        Nonaktif
                                    </option>
                                </select>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.question-bank.questions.index', $questionGroup) }}"
                                   class="btn btn-light">
                                    Batal
                                </a>

                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save me-1"></i>
                                    Simpan Perubahan
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </section>

        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('options-container');
    const addButton = document.getElementById('add-option');

    let optionIndex = {{ count($existingOptions) }};

    addButton.addEventListener('click', function () {
        const item = document.createElement('div');

        item.className = 'option-item border rounded p-3 mb-2';

        item.innerHTML = `
            <div class="d-flex gap-2 align-items-start">
                <div class="flex-grow-1">
                    <label class="form-label">Pilihan ${optionIndex + 1}</label>
                    <input type="text"
                           name="options[${optionIndex}][option_text]"
                           class="form-control"
                           placeholder="Tuliskan pilihan jawaban..."
                           required>
                </div>

                <div class="pt-4">
                    <div class="form-check">
                        <input type="checkbox"
                               name="options[${optionIndex}][is_correct]"
                               value="1"
                               class="form-check-input">
                        <label class="form-check-label">Benar</label>
                    </div>
                </div>

                <div class="pt-4">
                    <button type="button"
                            class="btn btn-outline-danger btn-sm remove-option">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        `;

        container.appendChild(item);
        optionIndex++;
    });

    container.addEventListener('click', function (event) {
        const button = event.target.closest('.remove-option');

        if (!button) return;

        if (container.querySelectorAll('.option-item').length <= 2) {
            alert('Minimal harus tersedia dua pilihan jawaban.');
            return;
        }

        button.closest('.option-item').remove();
    });
});
</script>
@endsection
