
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar PANGLIMA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
    <div class="card shadow border-0 rounded-4 p-4" style="max-width:480px;width:100%">
        <div class="text-center mb-4">
            <h2 class="fw-bold text-primary">PANGLIMA</h2>
            <p class="text-muted">Mulai Petualangan Literasimu!</p>
            <h5>Daftar Anggota</h5>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}">
        @csrf

        <!-- NAMA LENGKAP -->
        <div class="mb-3">
            <label for="name" class="form-label">Nama Lengkap</label>
            <input
                type="text"
                name="name"
                id="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name') }}"
                placeholder="Masukkan nama lengkap"
                required
            >

            @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- EMAIL -->
        <div class="mb-3">
            <label for="email" class="form-label">Alamat Email</label>
            <input
                type="email"
                name="email"
                id="email"
                class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email') }}"
                placeholder="nama@email.com"
                maxlength="150"
                autocomplete="email"
                required
            >

            @error('email')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

            <small class="text-muted">
                Gunakan email aktif dan satu email hanya untuk satu akun PANGLIMA.
            </small>
        </div>

        <!-- NOMOR HP -->
        <div class="mb-3">
            <label for="phone" class="form-label">Nomor HP</label>
            <input
                type="text"
                name="phone"
                id="phone"
                class="form-control @error('phone') is-invalid @enderror"
                value="{{ old('phone') }}"
                placeholder="08xxxxxxxxxx"
            >

            @error('phone')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- PASSWORD -->
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input
                type="password"
                name="password"
                id="password"
                class="form-control @error('password') is-invalid @enderror"
                placeholder="Minimal 10 karakter"
                required
            >

            @error('password')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- KONFIRMASI PASSWORD -->
        <div class="mb-3">
            <label for="password_confirmation" class="form-label">
                Konfirmasi Password
            </label>
            <input
                type="password"
                name="password_confirmation"
                id="password_confirmation"
                class="form-control"
                placeholder="Ulangi password"
                required
            >
        </div>

        <button type="submit" class="btn btn-primary w-100">
            Daftar PANGLIMA
        </button>
    </form>

       


        <p class="text-center mt-4 mb-0">
            Sudah punya akun?
            <a href="{{ route('panglima.login') }}">Login</a>
        </p>
    </div>
</div>

</body>
</html>
