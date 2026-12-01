<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Informasi UKS</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #0f766e 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            border: none;
            border-radius: 20px;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.3);
        }

        .brand-badge {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: #0d9488;
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .btn-uks {
            background-color: #0d9488;
            border-color: #0d9488;
            color: #fff;
            font-weight: 600;
            border-radius: 10px;
            padding: 0.65rem 1rem;
        }

        .btn-uks:hover {
            background-color: #0f766e;
            border-color: #0f766e;
            color: #fff;
        }

        .form-control {
            border-radius: 10px;
            padding: 0.65rem 0.9rem;
        }

        .form-control:focus {
            border-color: #0d9488;
            box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.15);
        }
    </style>
</head>
<body>
    <div class="card login-card p-4 p-md-5 bg-white">
        <div class="text-center mb-4">
            <div class="brand-badge mb-3">
                <i class="bi bi-heart-pulse-fill"></i>
            </div>
            <h4 class="fw-bold mb-1">UKS Care Login</h4>
            <p class="text-muted small mb-0">Masuk untuk mengelola kunjungan & obat UKS</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success py-2 small">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger py-2 small">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label small fw-semibold">Username</label>
                <input type="text" name="username" class="form-control" value="{{ old('username') }}" placeholder="petugas_uks" required autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label small text-muted" for="remember">Ingat saya</label>
            </div>

            <button type="submit" class="btn btn-uks w-100">Masuk</button>
        </form>
    </div>
</body>
</html>