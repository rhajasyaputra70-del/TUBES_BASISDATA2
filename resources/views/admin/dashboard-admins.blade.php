<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Admin - Panel Admin ConnectVerse</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .summary-bar {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
        }

        .summary-chip {
            padding: 6px 14px;
            border-radius: 50px;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            font-size: 12px;
            color: #94a3b8;
        }

        .summary-chip strong {
            color: #a78bfa;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .admin-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, #7c3aed, #a78bfa);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 13px;
            color: white;
            flex-shrink: 0;
            box-shadow: 0 0 0 2px rgba(167,139,250,0.25);
        }

        .admin-name {
            font-weight: 700;
            color: #f8fafc;
            font-size: 13px;
        }

        .you-label {
            display: inline-block;
            margin-left: 6px;
            font-size: 9px;
            font-weight: 700;
            padding: 1px 6px;
            border-radius: 50px;
            background: rgba(167, 139, 250, 0.18);
            border: 1px solid rgba(167, 139, 250, 0.35);
            color: #c4b5fd;
            vertical-align: middle;
        }

        .email-text {
            font-size: 13px;
            color: #94a3b8;
        }

        .role-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 50px;
            font-size: 10px;
            font-weight: 700;
            background: rgba(139, 92, 246, 0.15);
            border: 1px solid rgba(139, 92, 246, 0.3);
            color: #c4b5fd;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .empty {
            padding: 40px;
            text-align: center;
            color: #64748b;
            font-size: 14px;
        }
    </style>
</head>
<body>
<div class="admin-layout-wrapper">
    @include('partials.admin-sidebar')
    <div class="admin-content-area">
        <div class="page-container">

    <div class="header-row">
        <div>
            <h1 class="title-main">🛡 Semua Admin</h1>
            <div class="subtitle-main">Daftar semua akun dengan role admin di ConnectVerse.</div>
        </div>
        <a href="/admin/dashboard" class="btn-secondary" style="width: auto; padding: 10px 18px; font-size: 13px;">
            ← Kembali
        </a>
    </div>

    <div class="summary-bar">
        <div class="summary-chip">Total Admin: <strong>{{ count($admins) }}</strong></div>
    </div>

    <div class="table-container-compact">
        @if(count($admins) > 0)
            <table class="table-compact">
                <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Nama Admin</th>
                        <th>Email</th>
                        <th style="text-align:center; width: 120px;">Role</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($admins as $index => $admin)
                        <tr>
                            <td style="color:#64748b; font-size:12px; font-weight:600;">{{ $index + 1 }}</td>
                            <td>
                                <div class="admin-info">
                                    <div class="admin-avatar">{{ strtoupper(substr($admin->name, 0, 1)) }}</div>
                                    <div>
                                        <div class="admin-name">
                                            {{ $admin->name }}
                                            @if(auth()->user()->email === $admin->email)
                                                <span class="you-label">ANDA</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="email-text">{{ $admin->email }}</div>
                            </td>
                            <td style="text-align:center;">
                                <span class="role-badge">🛡 {{ $admin->role }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty">
                Belum ada akun admin yang terdaftar.
            </div>
        @endif
    </div>

</div>
    </div>
</div>
</body>
</html>

