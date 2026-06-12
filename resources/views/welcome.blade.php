<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ConnectVerse</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .welcome-navbar {
            width: 100%;
            padding: 16px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255,255,255,0.08);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
        }

        .welcome-brand {
            font-size: 24px;
            font-weight: 800;
            background: linear-gradient(to right, #93c5fd, #60a5fa, #38bdf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.5px;
        }

        .welcome-nav-links {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .welcome-nav-links a {
            color: #bfdbfe;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: color 0.3s;
        }

        .welcome-nav-links a:hover {
            color: white;
        }

        .welcome-btn-nav {
            padding: 8px 16px;
            border-radius: var(--radius-btn);
            background: var(--gradient-btn);
            color: white !important;
            box-shadow: 0 8px 20px rgba(37,99,235,0.25);
            transition: all 0.3s;
        }

        .welcome-btn-nav:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 24px rgba(37,99,235,0.35);
        }

        .welcome-hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 100px 20px 40px;
            text-align: center;
        }

        .welcome-hero-box {
            max-width: 700px;
            padding: 40px 30px;
            border-radius: var(--radius-card);
        }

        .welcome-badge {
            display: inline-block;
            padding: 6px 14px;
            background: rgba(59,130,246,0.15);
            border: 1px solid rgba(147,197,253,0.25);
            color: #bfdbfe;
            border-radius: 99px;
            font-weight: 700;
            font-size: 12px;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .welcome-hero-box h1 {
            font-size: 40px;
            margin: 0;
            line-height: 1.15;
            letter-spacing: -1px;
            font-weight: 800;
        }

        .welcome-hero-box h1 span {
            background: linear-gradient(to right, #93c5fd, #60a5fa, #38bdf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .welcome-desc {
            margin: 16px auto 28px;
            max-width: 550px;
            font-size: 15px;
            line-height: 1.7;
            color: #bfdbfe;
        }

        .welcome-actions {
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .welcome-actions a {
            padding: 12px 24px;
            font-size: 14px;
        }

        @media (max-width: 640px) {
            .welcome-navbar { padding: 12px 20px; }
            .welcome-hero-box h1 { font-size: 32px; }
            .welcome-desc { font-size: 14px; }
        }
    </style>
</head>
<body>

    <div class="welcome-navbar">
        <div class="welcome-brand">ConnectVerse</div>

        <div class="welcome-nav-links">
            <a href="/">Beranda</a>
            <a href="/login">Login</a>
            <a href="/register" class="welcome-btn-nav">Register</a>
        </div>
    </div>

    <div class="welcome-hero">
        <div class="welcome-hero-box glass-card">
            <div class="welcome-badge">Platform Komunitas Berbasis Seleksi & Point</div>

            <h1>Temukan Komunitas <span>Terbaik</span> Untukmu</h1>

            <p class="welcome-desc">
                ConnectVerse membantu user bergabung ke komunitas berkualitas melalui sistem persyaratan,
                penilaian point, dan approval dari admin.
            </p>

            <div class="welcome-actions">
                <a href="/register" class="btn-primary" style="width: auto;">Mulai Sekarang</a>
                <a href="/login" class="btn-secondary" style="width: auto;">Masuk Akun</a>
            </div>
        </div>
    </div>

</body>
</html>