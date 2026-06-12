    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Beranda Admin - ConnectVerse</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            /* Specific page styling tweaks */
            .welcome-panel {
                padding: 20px 24px;
                border-radius: var(--radius-card);
                background: linear-gradient(135deg, rgba(37, 99, 235, 0.2), rgba(14, 165, 233, 0.1));
                border: 1px solid rgba(59, 130, 246, 0.15);
                backdrop-filter: var(--glass-blur);
            }

            .welcome-panel h2 {
                font-size: 28px;
                margin: 0 0 8px 0;
                font-weight: 800;
                color: #93c5fd;
            }

            .welcome-panel p {
                color: #cbd5e1;
                line-height: 1.6;
                font-size: 13px;
                margin: 0;
            }
        </style>
    </head>
    <body>

    <div class="admin-layout-wrapper">
        @include('partials.admin-sidebar')

<div class="admin-content-area">

            <div>
                <h1 class="title-main">Beranda Admin</h1>
                <div class="subtitle-main">Halo, {{ auth()->user()->name }} — Panel administrasi ConnectVerse.</div>
            </div>

            <!-- Welcome Panel (di atas card statistik) -->
            <div class="welcome-panel">
                <h2>Kelola Platform Komunitas</h2>
                <p>
                    Selamat datang di pusat administrasi ConnectVerse. Kelola komunitas, atur mekanisme seleksi anggota, tinjau permohonan pendaftaran, dan pantau perkembangan platform melalui sistem yang terintegrasi dan mudah digunakan.
                </p>
            </div>

            <!-- Compact stats - Row 1 -->
            <div class="stats-grid-row">
                <a href="/admin/dashboard/users" class="stat-card-compact glass-card">
                    <div class="title">Total Pengguna</div>
                    <div class="value" style="color: #38bdf8;">{{ $totalUsers }}</div>
                </a>
                <a href="/admin/dashboard/admins" class="stat-card-compact glass-card">
                    <div class="title">Total Admin</div>
                    <div class="value" style="color: #a78bfa;">{{ $totalAdmins }}</div>
                </a>
                <a href="/admin/dashboard/communities" class="stat-card-compact glass-card">
                    <div class="title">Komunitas</div>
                    <div class="value" style="color: #f8fafc;">{{ $totalCommunities }}</div>
                </a>
                <a href="/admin/requests" class="stat-card-compact glass-card">
                    <div class="title">Menunggu</div>
                    <div class="value" style="color: #fbbf24;">{{ $pending }}</div>
                </a>
                <a href="/admin/requests/status/approved" class="stat-card-compact glass-card">
                    <div class="title">Diterima</div>
                    <div class="value" style="color: #34d399;">{{ $approved }}</div>
                </a>
            </div>

            <!-- Compact stats - Row 2 -->
            <div class="stats-grid-row">
                <a href="/admin/requests/status/rejected" class="stat-card-compact glass-card">
                    <div class="title">Ditolak</div>
                    <div class="value" style="color: #f87171;">{{ $rejected }}</div>
                </a>
                <a href="/admin/requests/status/cancelled" class="stat-card-compact glass-card">
                    <div class="title">Dibatalkan</div>
                    <div class="value" style="color: #94a3b8;">{{ $cancelled }}</div>
                </a>
                <a href="/admin/requests/status/left" class="stat-card-compact glass-card">
                    <div class="title">Keluar</div>
                    <div class="value" style="color: #c4b5fd;">{{ $left }}</div>
                </a>
                <div class="stat-card-compact glass-card">
                    <div class="title">Ulasan</div>
                    <div class="value" style="color: #f59e0b;">{{ $feedback }}</div>
                </div>
            </div>

        </div>

    </div>

    </body>
    </html>