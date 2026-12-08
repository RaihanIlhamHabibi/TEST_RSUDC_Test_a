<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk &middot; {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        body {
            min-height: 100vh; margin: 0;
            display: grid; place-items: center;
            background: radial-gradient(1200px 600px at 10% 10%, #134e4a 0%, #0f172a 55%, #020617 100%);
            color: #e2e8f0;
        }
        .login-card { width: 100%; max-width: 430px; background: #fff; color: #0f172a; border-radius: 22px; padding: 38px 34px; box-shadow: 0 30px 70px -30px rgba(0,0,0,.7); }
        .logo { width: 58px; height: 58px; border-radius: 17px; background: linear-gradient(135deg, #14b8a6, #0f766e); display: grid; place-items: center; font-size: 28px; color: #fff; }
        .form-control { border-radius: 12px; padding: .7rem .9rem; }
        .btn-brand { background: linear-gradient(135deg, #14b8a6, #0f766e); border: 0; border-radius: 12px; padding: .75rem; font-weight: 600; color: #fff; }
        .btn-brand:hover { filter: brightness(1.05); color: #fff; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center mb-4">
            <div class="logo mx-auto mb-3"><i class="bi bi-box-seam"></i></div>
            <h4 class="fw-bold mb-1">SIMPEL RT</h4>
            <p class="text-secondary mb-0 small">Sistem Informasi Manajemen Perlengkapan Rumah Tangga RSUD</p>
        </div>

        @if (session('error'))
            <div class="alert alert-danger d-flex align-items-center gap-2 py-2">
                <i class="bi bi-exclamation-triangle-fill"></i><div>{{ session('error') }}</div>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" value="{{ old('email', 'admin@simplert.test') }}"
                       class="form-control @error('email') is-invalid @enderror" placeholder="nama@rsud.go.id" required autofocus>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Kata Sandi</label>
                <input type="password" name="password" value="password"
                       class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" required>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label small" for="remember">Ingat saya</label>
            </div>
            <button type="submit" class="btn btn-brand w-100">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
            </button>
        </form>

        <div class="alert alert-light border mt-4 mb-0 small">
            <div class="fw-semibold mb-1"><i class="bi bi-info-circle me-1"></i>Akun demo</div>
            Email: <code>admin@simplert.test</code><br>
            Kata sandi: <code>password</code>
        </div>
    </div>
</body>
</html>
