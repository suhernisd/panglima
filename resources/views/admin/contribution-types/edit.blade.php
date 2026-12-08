
@extends('layouts.app')

@section('title', 'Edit Jenis Kontribusi | PANGLIMA')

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
                    <span class="admin-eyebrow">PENGELOLAAN PANGLIMA</span>
                    <h1>Edit Jenis Kontribusi</h1>
                    <p>Perbarui informasi dan pengaturan XP kontribusi.</p>
                </div>
                <div class="admin-heading-icon">
                    <i class="bi bi-tags"></i>
                </div>
            </div>

            <section class="admin-section">
                <div class="admin-section-heading">
                    <h2>Informasi Jenis Kontribusi</h2>
                    <p>Perubahan XP berlaku untuk pengajuan berikutnya.</p>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-3 p-md-4">

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <strong>Periksa kembali isian berikut:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('admin.contribution-types.update', $contributionType) }}"
                              method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="name" class="form-label">
                                    Nama Jenis Kontribusi
                                </label>
                                <input type="text"
                                       name="name"
                                       id="name"
                                       class="form-control"
                                       value="{{ old('name', $contributionType->name) }}"
                                       maxlength="120"
                                       required>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">
                                    Deskripsi
                                </label>
                                <textarea name="description"
                                          id="description"
                                          class="form-control"
                                          rows="3">{{ old('description', $contributionType->description) }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label for="xp_track" class="form-label">
                                    Jalur XP
                                </label>
                                <select name="xp_track"
                                        id="xp_track"
                                        class="form-select"
                                        required>
                                    @foreach([
                                        'penjelajah' => 'Penjelajah',
                                        'cendekia' => 'Cendekia',
                                        'ksatria' => 'Ksatria',
                                        'panglima' => 'Panglima',
                                    ] as $value => $label)
                                        <option value="{{ $value }}"
                                            @selected(old('xp_track', $contributionType->xp_track) === $value)>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="xp_amount" class="form-label">
                                        XP Foto Saja
                                    </label>
                                    <input type="number"
                                           name="xp_amount"
                                           id="xp_amount"
                                           class="form-control"
                                           min="0"
                                           value="{{ old('xp_amount', $contributionType->xp_amount) }}"
                                           required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="xp_amount_with_journal" class="form-label">
                                        XP Foto + Jurnal PDF
                                    </label>
                                    <input type="number"
                                           name="xp_amount_with_journal"
                                           id="xp_amount_with_journal"
                                           class="form-control"
                                           min="0"
                                           value="{{ old('xp_amount_with_journal', $contributionType->xp_amount_with_journal) }}"
                                           required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="sort_order" class="form-label">
                                    Urutan Tampilan
                                </label>
                                <input type="number"
                                       name="sort_order"
                                       id="sort_order"
                                       class="form-control"
                                       min="0"
                                       value="{{ old('sort_order', $contributionType->sort_order) }}">
                            </div>

                            <input type="hidden" name="requires_evidence" value="1">

                            <div class="form-check mb-4">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox"
                                       name="is_active"
                                       id="is_active"
                                       value="1"
                                       class="form-check-input"
                                       @checked(old('is_active', $contributionType->is_active ? '1' : '0') == '1')>
                                <label for="is_active" class="form-check-label">
                                    Jenis kontribusi aktif
                                </label>
                            </div>

                            <div class="d-flex gap-2 flex-wrap">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save me-1"></i>
                                    Simpan Perubahan
                                </button>

                                <a href="{{ route('admin.contribution-types.index') }}"
                                   class="btn btn-outline-secondary">
                                    Batal
                                </a>
                            </div>
                        </form>

                    </div>
                </div>
            </section>
        </div>
    </div>
</main>
@endsection
