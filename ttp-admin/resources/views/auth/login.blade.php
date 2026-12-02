<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login Admin — PT. Tri Tunggal Perdana</title>
    <link rel="shortcut icon" href="{{ asset('assets/img/logo-fix.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #1a2a45 0%, #0d8ecf 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-card {
            background: #ffffff;
            border-radius: 22px;
            box-shadow: 0 24px 60px rgba(10, 20, 40, 0.35);
            overflow: hidden;
            max-width: 920px;
            width: 100%;
        }

        .login-brand-pane {
            background: linear-gradient(160deg, #1a2a45 0%, #24395c 60%, #0d8ecf 100%);
            color: #ffffff;
            padding: 44px 36px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .login-accent-bar {
            width: 56px;
            height: 5px;
            border-radius: 999px;
            background: #e5c010;
            margin: 16px 0;
        }

        .btn-login {
            background: #0d8ecf;
            border: none;
            color: #ffffff;
            font-weight: 700;
            padding: 12px;
            border-radius: 12px;
            transition: all 0.2s ease;
        }

        .btn-login:hover {
            background: #0a74aa;
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(13, 142, 207, 0.3);
        }
    </style>
</head>

<body>
    <div class="login-card row g-0">
        <div class="col-lg-5 login-brand-pane">
            <div>
                <img src="{{ asset('assets/img/logo-fix.png') }}" alt="PT. Tri Tunggal Perdana" class="bg-white p-2 rounded-3 mb-4" style="height: 54px;">
                <h2 class="fw-bold mb-1">Admin Portal</h2>
                <div class="login-accent-bar"></div>
                <p class="text-white-50 small mb-0" style="line-height: 1.6;">
                    Kelola katalog alat berat, spare part, kategori, promo diskon, dan pesanan pelanggan PT. Tri Tunggal Perdana secara terpusat.
                </p>
            </div>
            <div class="mt-4 pt-3 border-top border-white border-opacity-10 small text-white-50">
                <i class="fas fa-shield-halved text-warning me-2"></i>Terhubung ke database toko customer
            </div>
        </div>

        <div class="col-lg-7 p-4 p-md-5">
            <h4 class="fw-bold mb-1" style="color: #1a2a45;">Masuk ke Dashboard</h4>
            <p class="text-muted small mb-4">Gunakan akun admin yang terdaftar di sistem.</p>

            @if (session('success'))
                <div class="alert alert-success small rounded-3">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger small rounded-3">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold small" for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control form-control-lg rounded-3 fs-6" placeholder="adminttp@gmail.com" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small" for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control form-control-lg rounded-3 fs-6" placeholder="Masukkan password" required>
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label small text-muted" for="remember">Ingat sesi login</label>
                </div>
                <button type="submit" class="btn btn-login w-100">Masuk Dashboard</button>
            </form>
        </div>
    </div>
</body>

</html>
