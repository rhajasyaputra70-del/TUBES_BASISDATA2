<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Pengguna - Panel Admin ConnectVerse</title>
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
            color: #38bdf8;
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2563eb, #38bdf8);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 13px;
            color: white;
            flex-shrink: 0;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-name {
            font-weight: 700;
            color: #f8fafc;
            font-size: 13px;
        }

        .user-email {
            font-size: 11px;
            color: #64748b;
            margin-top: 2px;
        }

        .role-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 50px;
            font-size: 10px;
            font-weight: 700;
            background: rgba(56, 189, 248, 0.12);
            border: 1px solid rgba(56, 189, 248, 0.25);
            color: #7dd3fc;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .join-count {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 700;
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.22);
            color: #86efac;
        }

        .last-community {
            font-size: 11px;
            color: #64748b;
            margin-top: 3px;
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
            <h1 class="title-main">👤 Pengguna Terdaftar</h1>
            <div class="subtitle-main">Daftar pengguna yang telah disetujui (approved) ke dalam setidaknya satu komunitas.</div>
        </div>
        <a href="/admin/dashboard" class="btn-secondary" style="width: auto; padding: 10px 18px; font-size: 13px;">
            ← Kembali
        </a>
    </div>

    <div class="summary-bar">
        <div class="summary-chip">Total Pengguna: <strong>{{ count($userData) }}</strong></div>
    </div>

    <div class="table-container-compact">
        @if(count($userData) > 0)
            <table class="table-compact">
                <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Nama User</th>
                        <th>Email</th>
                        <th style="text-align:center; width: 100px;">Role</th>
                        <th style="text-align:center; width: 140px;">Total Bergabung</th>
                        <th>Status Terakhir</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($userData as $index => $user)
                        <tr>
                            <td style="color:#64748b; font-size:12px; font-weight:600;">{{ $index + 1 }}</td>
                            <td>
                                <div class="user-info">
                                    <div class="user-avatar">{{ strtoupper(substr($user['name'], 0, 1)) }}</div>
                                    <div>
                                        <div class="user-name">{{ $user['name'] }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div style="font-size:13px; color:#cbd5e1;">{{ $user['email'] }}</div>
                            </td>
                            <td style="text-align:center;">
                                <span class="role-badge">{{ $user['role'] }}</span>
                            </td>
                            <td style="text-align:center;">
                                <span class="join-count">🗂 {{ $user['join_count'] }} pengajuan</span>
                            </td>
                            <td>
                                @if($user['last_status'])
                                    @php $s = $user['last_status']; @endphp
                                    <span class="status-badge-compact {{ $s }}">
                                        @if($s == 'pending') ⏳ Menunggu
                                        @elseif($s == 'approved') ✅ Diterima
                                        @elseif($s == 'rejected') ❌ Ditolak
                                        @elseif($s == 'cancelled') 🚫 Dibatalkan
                                        @elseif($s == 'left') 🚪 Keluar
                                        @endif
                                    </span>
                                    @if($user['last_community'])
                                        <div class="last-community">di {{ $user['last_community'] }}</div>
                                    @endif
                                @else
                                    <span class="status-badge-compact cancelled" style="text-transform: none;">Belum ada</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty">
                Belum ada akun user yang terdaftar.
            </div>
        @endif
    </div>

</div>
    </div>
</div>
</body>
</html>
