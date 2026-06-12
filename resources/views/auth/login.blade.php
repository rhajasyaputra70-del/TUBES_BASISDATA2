<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ConnectVerse</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .auth-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
            width: 100%;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            padding: 30px;
        }

        .error-message {
            background: rgba(220, 38, 38, 0.15);
            border: 1px solid rgba(220, 38, 38, 0.3);
            padding: 10px 14px;
            border-radius: var(--radius-btn);
            color: #fca5a5;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 16px;
        }

        .bottom-links {
            margin-top: 16px;
            text-align: center;
            font-size: 13px;
            color: var(--color-text-blue-light);
        }

        .bottom-links a {
            color: #93c5fd;
            font-weight: 700;
            text-decoration: none;
            transition: color 0.2s;
        }

        .bottom-links a:hover {
            color: white;
        }
    </style>
</head>
<body>

    <div class="auth-wrapper">
        <form method="POST" action="/login" class="login-card glass-card">
            @csrf

            <div class="form-title" style="font-size: 26px;">ConnectVerse</div>
            <div class="form-subtitle">Masuk untuk mengakses dashboard sesuai role akunmu.</div>

            @if(session('error'))
                <div class="error-message">{{ session('error') }}</div>
            @endif

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Masukkan email" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn-primary" style="margin-top: 8px;">Login</button>

            <div class="bottom-links">
                Belum punya akun? <a href="/register">Register</a>
            </div>

            <a href="/" class="bottom-links" style="display: block; margin-top: 14px; text-decoration: none; font-weight: 600; font-size: 13px;">← Kembali ke Beranda</a>
        </form>
    </div>

</body>
</html>