@extends('layouts.app')

@section('title', 'Pengaturan | PANGLIMA')

@push('styles')
<style>
.account-settings {
    --setting-navy: #102b4e;
    --setting-blue: #2878d0;
    --setting-gold: #f4c66a;
    max-width: 1180px;
    margin: 0 auto;
    padding: 28px 20px 60px;
    color: #243449;
}

.settings-heading {
    margin-bottom: 25px;
}

.settings-heading h1 {
    color: var(--setting-navy);
    font-size: clamp(1.5rem, 3vw, 2rem);
    font-weight: 800;
    letter-spacing: -.6px;
    margin-bottom: 7px;
}

.settings-heading p {
    color: #718096;
    margin: 0;
    font-size: .94rem;
}

.settings-profile-card {
    background: linear-gradient(120deg, #102b4e, #1d5288);
    border-radius: 20px;
    padding: 25px 28px;
    color: white;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 25px;
    box-shadow: 0 12px 30px rgba(16,43,78,.13);
}

.settings-profile-info {
    display: flex;
    align-items: center;
    gap: 17px;
    min-width: 0;
}

.settings-avatar {
    width: 68px;
    height: 68px;
    border-radius: 50%;
    background: rgba(255,255,255,.16);
    border: 3px solid rgba(255,255,255,.35);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.7rem;
    font-weight: 800;
    flex-shrink: 0;
    overflow: hidden;
}

.settings-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.settings-profile-info h3 {
    font-size: 1.15rem;
    font-weight: 750;
    margin: 0 0 5px;
    overflow-wrap: anywhere;
}

.settings-profile-info p {
    color: rgba(255,255,255,.75);
    margin: 0;
    font-size: .88rem;
    overflow-wrap: anywhere;
}

.profile-progress {
    min-width: 190px;
    max-width: 240px;
    width: 100%;
}

.profile-progress-label {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    font-size: .8rem;
    margin-bottom: 9px;
}

.profile-progress .progress {
    height: 8px;
    background: rgba(255,255,255,.2);
    border-radius: 20px;
}

.profile-progress .progress-bar {
    background: var(--setting-gold);
    border-radius: 20px;
}

.settings-panel {
    background: #fff;
    border: 1px solid #e8edf3;
    border-radius: 18px;
    box-shadow: 0 5px 20px rgba(20,40,70,.045);
    overflow: hidden;
}

.settings-tabs {
    display: flex;
    gap: 7px;
    padding: 12px;
    border-bottom: 1px solid #edf0f4;
    background: #fbfcfe;
}

.settings-tabs .nav-link {
    border: 0;
    border-radius: 11px;
    padding: 12px 19px;
    color: #64748b;
    font-weight: 650;
    font-size: .9rem;
    display: flex;
    align-items: center;
    gap: 9px;
    transition: .2s ease;
}

.settings-tabs .nav-link:hover {
    background: #eef4fb;
    color: var(--setting-blue);
}

.settings-tabs .nav-link.active {
    color: #fff;
    background: var(--setting-navy);
    box-shadow: 0 4px 12px rgba(16,43,78,.15);
}

.settings-content {
    padding: 28px;
}

.settings-section-title {
    color: var(--setting-navy);
    font-size: 1.08rem;
    font-weight: 750;
    margin-bottom: 5px;
}

.settings-section-description {
    color: #8290a2;
    font-size: .86rem;
    margin-bottom: 23px;
}

.settings-form-label {
    color: #34445a;
    font-size: .86rem;
    font-weight: 650;
    margin-bottom: 8px;
}

.settings-form-control,
.settings-form-select {
    min-height: 46px;
    border: 1px solid #dfe6ee;
    border-radius: 10px;
    font-size: .9rem;
    padding: 10px 13px;
    box-shadow: none !important;
}

.settings-form-control:focus,
.settings-form-select:focus {
    border-color: var(--setting-blue);
}

.settings-form-control:disabled {
    background: #f3f6f9;
    color: #718096;
}

.settings-field {
    margin-bottom: 19px;
}

.settings-divider {
    border: 0;
    border-top: 1px solid #edf0f4;
    margin: 27px 0;
}

.settings-subheading {
    font-size: .97rem;
    font-weight: 750;
    color: var(--setting-navy);
    margin-bottom: 17px;
}

.settings-submit {
    background: var(--setting-navy);
    border: 0;
    border-radius: 10px;
    padding: 11px 22px;
    color: white;
    font-size: .9rem;
    font-weight: 650;
}

.settings-submit:hover {
    background: #1d5288;
    color: white;
}

.settings-secondary {
    border-radius: 10px;
    padding: 10px 19px;
    font-size: .9rem;
    font-weight: 600;
}

.settings-security-card {
    background: #f7f9fc;
    border: 1px solid #e8edf3;
    border-radius: 14px;
    padding: 17px;
    display: flex;
    gap: 13px;
    margin-bottom: 25px;
}

.settings-security-icon {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    background: #e6f0fc;
    color: var(--setting-blue);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
}

.settings-security-card strong {
    display: block;
    color: var(--setting-navy);
    font-size: .9rem;
    margin-bottom: 3px;
}

.settings-security-card span {
    display: block;
    color: #78879a;
    font-size: .82rem;
    line-height: 1.5;
}

.settings-alert {
    border-radius: 11px;
    font-size: .9rem;
}

@media (max-width: 768px) {
    .account-settings {
        padding: 20px 13px 40px;
    }

    .settings-profile-card {
        align-items: flex-start;
        flex-direction: column;
        padding: 21px;
        border-radius: 16px;
    }

    .profile-progress {
        max-width: none;
    }

    .settings-tabs {
        padding: 9px;
        gap: 5px;
    }

    .settings-tabs .nav-link {
        flex: 1;
        justify-content: center;
        padding: 11px 7px;
        font-size: .79rem;
        gap: 6px;
    }

    .settings-content {
        padding: 20px 16px;
    }

    .settings-profile-info h3 {
        font-size: 1rem;
    }
}

@media (max-width: 380px) {
    .settings-tabs .nav-link {
        font-size: .72rem;
    }
}
</style>
@endpush

@section('content')
@php
    $activeTab = request('tab') === 'akun' ? 'akun' : 'member';
@endphp

<main class="account-settings">

    <div class="settings-heading">
        <h1>Pengaturan</h1>
        <p>Kelola informasi keanggotaan dan keamanan akun PANGLIMA Anda.</p>
    </div>

    {{-- KARTU IDENTITAS --}}
    <section class="settings-profile-card">

        <div class="settings-profile-info">
            <div class="settings-avatar">
                @if($user->profile_photo_url ?? false)
                    <img src="{{ $user->profile_photo_url }}" alt="Foto profil">
                @else
                    {{ strtoupper(substr($user->name ?? 'P', 0, 1)) }}
                @endif
            </div>

            <div>
                <h3>{{ $user->name }}</h3>
                <p>{{ $user->email }}</p>
                <p class="mt-1">
                    <i class="bi bi-shield-check me-1"></i>
                    Anggota PANGLIMA
                </p>
            </div>
        </div>

        <div class="profile-progress">
            <div class="profile-progress-label">
                <span>Kelengkapan Profil</span>
                <strong>{{ $persentaseProfil }}%</strong>
            </div>

            <div class="progress">
                <div class="progress-bar"
                     role="progressbar"
                     style="width: {{ $persentaseProfil }}%"
                     aria-valuenow="{{ $persentaseProfil }}"
                     aria-valuemin="0"
                     aria-valuemax="100">
                </div>
            </div>

            <small class="d-block mt-2" style="color:rgba(255,255,255,.75)">
                {{ $jumlahTerisi }} dari {{ $totalKolom }} data terisi
            </small>
        </div>

    </section>

    @if(session('success'))
        <div class="alert alert-success settings-alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger settings-alert">
            <strong>Periksa kembali data Anda.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="settings-panel">

        {{-- TAB NAVIGATION --}}
        <ul class="nav settings-tabs" role="tablist">

            <li class="nav-item" role="presentation">
                <a class="nav-link {{ $activeTab === 'member' ? 'active' : '' }}"
                   href="{{ route('profile.edit', ['tab' => 'member']) }}">
                    <i class="bi bi-person-vcard"></i>
                    Data Member
                </a>
            </li>

            <li class="nav-item" role="presentation">
                <a class="nav-link {{ $activeTab === 'akun' ? 'active' : '' }}"
                   href="{{ route('profile.edit', ['tab' => 'akun']) }}">
                    <i class="bi bi-shield-lock"></i>
                    Pengaturan Akun
                </a>
            </li>

        </ul>

        <div class="settings-content">

            {{-- TAB DATA MEMBER --}}
            @if($activeTab === 'member')

                <div>
                    <h4 class="settings-section-title">Data Keanggotaan</h4>
                    <p class="settings-section-description">
                        Lengkapi informasi berikut agar layanan literasi dapat diberikan dengan lebih baik.
                    </p>
                </div>

                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <h5 class="settings-subheading">
                        <i class="bi bi-person-lines-fill me-2"></i>
                        Identitas Anggota
                    </h5>

                    <div class="row">
                        <div class="col-md-6 settings-field">
                            <label class="settings-form-label">Nama Lengkap</label>
                            <input type="text"
                                   class="form-control settings-form-control"
                                   value="{{ $user->name }}"
                                   disabled>
                        </div>

                        <div class="col-md-6 settings-field">
                            <label class="settings-form-label">Email</label>
                            <input type="email"
                                   class="form-control settings-form-control"
                                   value="{{ $user->email }}"
                                   disabled>
                        </div>

                        <div class="col-md-6 settings-field">
                            <label class="settings-form-label">NIK</label>
                            <input type="text"
                                   name="nik"
                                   class="form-control settings-form-control @error('nik') is-invalid @enderror"
                                   value="{{ old('nik', $user->memberProfile?->nik) }}"
                                   maxlength="16"
                                   inputmode="numeric"
                                   pattern="[0-9]{16}"
                                   placeholder="Masukkan 16 digit NIK"
                                   required>
                            @error('nik')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">
                                NIK digunakan untuk identifikasi anggota.
                            </small>
                        </div>

                        <div class="col-md-6 settings-field">
                            <label class="settings-form-label">Jenis Kelamin</label>
                            <select name="jenis_kelamin"
                                    class="form-select settings-form-select @error('jenis_kelamin') is-invalid @enderror">
                                <option value="">Pilih jenis kelamin</option>
                                <option value="Laki-laki" @selected(old('jenis_kelamin', $user->memberProfile?->jenis_kelamin) == 'Laki-laki')>Laki-laki</option>
                                <option value="Perempuan" @selected(old('jenis_kelamin', $user->memberProfile?->jenis_kelamin) == 'Perempuan')>Perempuan</option>
                            </select>
                            @error('jenis_kelamin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 settings-field">
                            <label class="settings-form-label">Tahun Lahir</label>
                            <input type="number"
                                   name="tahun_lahir"
                                   class="form-control settings-form-control @error('tahun_lahir') is-invalid @enderror"
                                   value="{{ old('tahun_lahir', $user->memberProfile?->tahun_lahir) }}"
                                   min="1900"
                                   max="{{ date('Y') }}"
                                   placeholder="Contoh: 2000">
                            @error('tahun_lahir')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr class="settings-divider">

                    <h5 class="settings-subheading">
                        <i class="bi bi-geo-alt me-2"></i>
                        Domisili
                    </h5>

                    <div class="row">
                        <div class="col-md-6 settings-field">
                            <label for="kecamatan_id" class="settings-form-label">Kecamatan</label>
                            <select name="kecamatan_id"
                                    id="kecamatan_id"
                                    class="form-select settings-form-select @error('kecamatan_id') is-invalid @enderror">
                                <option value="">Pilih Kecamatan</option>
                                @foreach($kecamatans as $kecamatan)
                                    <option value="{{ $kecamatan->id }}"
                                        @selected(old('kecamatan_id', $user->memberProfile?->kecamatan_id) == $kecamatan->id)>
                                        {{ $kecamatan->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kecamatan_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 settings-field">
                            <label for="desa_id" class="settings-form-label">Desa / Kelurahan</label>
                            <select name="desa_id"
                                    id="desa_id"
                                    class="form-select settings-form-select @error('desa_id') is-invalid @enderror">
                                <option value="">Pilih Desa/Kelurahan</option>
                                @foreach($desas as $desa)
                                    <option value="{{ $desa->id }}"
                                        @selected(old('desa_id', $user->memberProfile?->desa_id) == $desa->id)>
                                        {{ $desa->nama }} ({{ ucfirst($desa->jenis) }})
                                    </option>
                                @endforeach
                            </select>
                            @error('desa_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr class="settings-divider">

                    <h5 class="settings-subheading">
                        <i class="bi bi-mortarboard me-2"></i>
                        Pendidikan dan Pekerjaan
                    </h5>

                    <div class="row">
                        <div class="col-md-6 settings-field">
                            <label class="settings-form-label">Pendidikan Terakhir</label>
                            <select name="pendidikan_terakhir"
                                    class="form-select settings-form-select @error('pendidikan_terakhir') is-invalid @enderror">
                                <option value="">Pilih pendidikan</option>
                                @foreach(['Tidak Sekolah','SD','SMP','SMA/SMK','D1','D2','D3','D4/S1','S2','S3'] as $pendidikan)
                                    <option value="{{ $pendidikan }}"
                                        @selected(old('pendidikan_terakhir', $user->memberProfile?->pendidikan_terakhir) == $pendidikan)>
                                        {{ $pendidikan }}
                                    </option>
                                @endforeach
                            </select>
                            @error('pendidikan_terakhir')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 settings-field">
                            <label class="settings-form-label">Pekerjaan</label>
                            <select name="pekerjaan"
                                    class="form-select settings-form-select @error('pekerjaan') is-invalid @enderror">
                                <option value="">Pilih pekerjaan</option>
                                @foreach([
                                    'Pelajar','Mahasiswa','ASN','TNI','Polri','Guru',
                                    'Dosen','Karyawan Swasta','Wirausaha','Petani',
                                    'Nelayan','Ibu Rumah Tangga','Pensiunan',
                                    'Belum Bekerja','Lainnya'
                                ] as $pekerjaan)
                                    <option value="{{ $pekerjaan }}"
                                        @selected(old('pekerjaan', $user->memberProfile?->pekerjaan) == $pekerjaan)>
                                        {{ $pekerjaan }}
                                    </option>
                                @endforeach
                            </select>
                            @error('pekerjaan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <button type="submit" class="btn settings-submit">
                            <i class="bi bi-check2-circle me-2"></i>
                            Simpan Data Member
                        </button>

                        <a href="{{ route('panglima.home') }}"
                           class="btn btn-outline-secondary settings-secondary">
                            Kembali
                        </a>
                    </div>
                </form>

            {{-- TAB PENGATURAN AKUN --}}
            @else

                <div>
                    <h4 class="settings-section-title">Pengaturan Akun</h4>
                    <p class="settings-section-description">
                        Kelola informasi login dan jaga keamanan akun PANGLIMA Anda.
                    </p>
                </div>

                <div class="settings-security-card">
                    <div class="settings-security-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div>
                        <strong>Akun Anda terlindungi</strong>
                        <span>
                            Gunakan password yang kuat dan jangan membagikannya kepada siapa pun.
                        </span>
                    </div>
                </div>

                <h5 class="settings-subheading">
                    <i class="bi bi-person-circle me-2"></i>
                    Informasi Login
                </h5>

                <div class="row">
                    <div class="col-md-6 settings-field">
                        <label class="settings-form-label">Nama Akun</label>
                        <input type="text"
                               class="form-control settings-form-control"
                               value="{{ $user->name }}"
                               disabled>
                    </div>

                    <div class="col-md-6 settings-field">
                        <label class="settings-form-label">Email Login</label>
                        <input type="email"
                               class="form-control settings-form-control"
                               value="{{ $user->email }}"
                               disabled>
                    </div>
                </div>

                <hr class="settings-divider">

                <h5 class="settings-subheading">
                    <i class="bi bi-key me-2"></i>
                    Ganti Password
                </h5>

                <form action="{{ route('profile.account.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="settings-field">
                        <label class="settings-form-label">Password Lama</label>

                        <div class="input-group">
                            <input type="password"
                                name="current_password"
                                id="current_password"
                                autocomplete="current-password"
                                class="form-control settings-form-control @error('current_password') is-invalid @enderror"
                                placeholder="Masukkan password saat ini"
                                required>

                            <button class="btn btn-outline-secondary"
                                    type="button"
                                    onclick="togglePassword('current_password', this)"
                                    aria-label="Tampilkan password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>

                        @error('current_password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="settings-field">
                        <label class="settings-form-label">Password Baru</label>

                        <div class="input-group">
                            <input type="password"
                                name="password"
                                id="password"
                                autocomplete="new-password"
                                class="form-control settings-form-control @error('password') is-invalid @enderror"
                                placeholder="Masukkan password baru"
                                required>

                            <button class="btn btn-outline-secondary"
                                    type="button"
                                    onclick="togglePassword('password', this)"
                                    aria-label="Tampilkan password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>

                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="settings-field">
                        <label class="settings-form-label">Konfirmasi Password Baru</label>

                        <div class="input-group">
                            <input type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                autocomplete="new-password"
                                class="form-control settings-form-control"
                                placeholder="Ulangi password baru"
                                required>

                            <button class="btn btn-outline-secondary"
                                    type="button"
                                    onclick="togglePassword('password_confirmation', this)"
                                    aria-label="Tampilkan konfirmasi password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn settings-submit">
                            <i class="bi bi-lock me-2"></i>
                            Perbarui Password
                        </button>
                    </div>
                </form>

            @endif

        </div>
    </section>

</main>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const kecamatanSelect = document.getElementById('kecamatan_id');
    const desaSelect = document.getElementById('desa_id');

    // Script hanya berjalan pada tab Data Member.
    if (!kecamatanSelect || !desaSelect) {
        return;
    }

    const urlTemplate = @json(route('profile.desas', ['kecamatan' => '__ID__']));
    const selectedDesaId = @json(old('desa_id', $user->memberProfile?->desa_id));

    async function loadDesas(kecamatanId, selectedId = null) {
        desaSelect.innerHTML = '<option value="">Memuat desa/kelurahan...</option>';
        desaSelect.disabled = true;

        if (!kecamatanId) {
            desaSelect.innerHTML = '<option value="">Pilih Desa/Kelurahan</option>';
            desaSelect.disabled = false;
            return;
        }

        try {
            const url = urlTemplate.replace('__ID__', encodeURIComponent(kecamatanId));

            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Gagal mengambil data wilayah.');
            }

            const data = await response.json();

            desaSelect.innerHTML = '<option value="">Pilih Desa/Kelurahan</option>';

            if (data.length === 0) {
                desaSelect.innerHTML = '<option value="">Tidak ada desa/kelurahan</option>';
                return;
            }

            data.forEach(function (desa) {
                const option = document.createElement('option');

                option.value = desa.id;
                option.textContent = desa.nama + ' (' +
                    desa.jenis.charAt(0).toUpperCase() +
                    desa.jenis.slice(1) + ')';

                if (selectedId !== null && String(desa.id) === String(selectedId)) {
                    option.selected = true;
                }

                desaSelect.appendChild(option);
            });

        } catch (error) {
            console.error(error);
            desaSelect.innerHTML = '<option value="">Gagal memuat data wilayah</option>';
        } finally {
            desaSelect.disabled = false;
        }
    }

    kecamatanSelect.addEventListener('change', function () {
        loadDesas(this.value);
    });

    if (kecamatanSelect.value) {
        loadDesas(kecamatanSelect.value, selectedDesaId);
    }
});


function togglePassword(inputId, button) {
    const input = document.getElementById(inputId);
    const icon = button.querySelector('i');

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}

</script>
@endpush
