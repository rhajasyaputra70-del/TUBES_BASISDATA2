<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - ConnectVerse</title>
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

         .register-card {
             width: 100%;
             max-width: 420px;
             padding: 30px;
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
        <form method="POST" action="/register" class="register-card glass-card">
            @csrf

            <div class="form-title" style="font-size: 26px;">ConnectVerse</div>
            <div class="form-subtitle">Buat akun baru dan pilih role sesuai kebutuhan.</div>

            <div class="form-group">
                <label for="name">Nama</label>
                <input type="text" id="name" name="name" placeholder="Masukkan nama" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Masukkan email" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password" required>
            </div>

            <div class="form-group">
                <label for="role">Daftar Sebagai</label>
                <select id="role" name="role" required>
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <button type="submit" class="btn-primary" style="margin-top: 8px;">Register</button>

            <div class="bottom-links">
                Sudah punya akun? <a href="/login">Login</a>
            </div>

            <a href="/" class="bottom-links" style="display: block; margin-top: 14px; text-decoration: none; font-weight: 600; font-size: 13px;">← Kembali ke Beranda</a>
        </form>
    </div>

</body>
</html>