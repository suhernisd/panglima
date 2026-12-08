
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login PANGLIMA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container min-vh-100 d-flex align-items-center justify-content-center">
    <div class="card shadow border-0 rounded-4 p-4" style="max-width:430px;width:100%">
        <div class="text-center mb-4">
            <h2 class="fw-bold text-primary">PANGLIMA</h2>
            <p class="text-muted">Petualang Literasi Masyarakat</p>
            <h5>Selamat Datang Kembali!</h5>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email"
                    class="form-control form-control-lg"
                    value="{{ old('email') }}" required autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label">Kata Sandi</label>
                <input type="password" name="password"
                    class="form-control form-control-lg" required>
            </div>

            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox"
                    name="remember" value="1" id="remember">
                <label class="form-check-label" for="remember">
                    Ingat saya
                </label>
            </div>

            <button class="btn btn-primary btn-lg w-100">
                Masuk
            </button>
        </form>

        <p class="text-center mt-4 mb-0">
            Belum punya akun?
            <a href="{{ route('register') }}">Daftar sekarang</a>
        </p>
    </div>
</div>

</body>
</html>
