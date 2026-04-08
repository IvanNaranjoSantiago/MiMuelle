<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MiMuelle — Acceso</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1a3a5c 0%, #0d2035 100%);
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
        }
        .login-card {
            background: #fff;
            border-radius: 16px;
            padding: 2.5rem;
            width: 100%; max-width: 420px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .login-logo { color: #1a3a5c; font-size: 2.5rem; font-weight: 800; }
        .login-logo span { color: #f0a500; }
        .btn-muelle { background: #1a3a5c; color: #fff; border: none; }
        .btn-muelle:hover { background: #0d2035; color: #fff; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center mb-4">
            <div class="login-logo">
                <i class="bi bi-box-seam"></i>
                Mi<span>Muelle</span>
            </div>
            <p class="text-muted mt-1">Centro Logístico — Acceso al sistema</p>
        </div>

        @if($errors->any())
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-circle"></i>
            {{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">
                    <i class="bi bi-envelope"></i> Correo electrónico
                </label>
                <input type="email" name="email" id="email"
                    class="form-control form-control-lg @error('email') is-invalid @enderror"
                    value="{{ old('email') }}"
                    placeholder="usuario@mimuelle.com"
                    autocomplete="email" required autofocus>
            </div>
            <div class="mb-4">
                <label for="password" class="form-label fw-semibold">
                    <i class="bi bi-lock"></i> Contraseña
                </label>
                <input type="password" name="password" id="password"
                    class="form-control form-control-lg"
                    placeholder="••••••••"
                    autocomplete="current-password" required>
            </div>
            <button type="submit" class="btn btn-muelle btn-lg w-100">
                <i class="bi bi-box-arrow-in-right"></i> Entrar al sistema
            </button>
        </form>
    </div>
</body>
</html>
