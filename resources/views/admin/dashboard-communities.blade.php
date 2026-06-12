<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Komunitas - Panel Admin ConnectVerse</title>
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

        .community-name {
            font-weight: 700;
            color: #f8fafc;
            font-size: 14px;
        }

        .community-by {
            font-size: 11px;
            color: #64748b;
            margin-top: 2px;
        }

        .desc-text {
            color: #94a3b8;
            font-size: 13px;
            line-height: 1.5;
            max-width: 280px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .count-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 700;
        }

        .count-req {
            background: rgba(168, 85, 247, 0.12);
            border: 1px solid rgba(168, 85, 247, 0.25);
            color: #c4b5fd;
        }

        .count-app {
            background: rgba(34, 197, 94, 0.12);
            border: 1px solid rgba(34, 197, 94, 0.25);
            color: #86efac;
        }

        .actions {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .actions a {
            padding: 6px 12px;
            font-size: 12px;
            width: auto;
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
            <h1 class="title-main">🏘 Semua Komunitas</h1>
            <div class="subtitle-main">Daftar semua komunitas yang terdaftar di platform ConnectVerse.</div>
        </div>
        <a href="/admin/dashboard" class="btn-secondary" style="width: auto; padding: 10px 18px; font-size: 13px;">
            ← Kembali
        </a>
    </div>

    <div class="summary-bar">
        <div class="summary-chip">Total Komunitas: <strong>{{ count($communityData) }}</strong></div>
    </div>

    <div class="table-container-compact">
        @if(count($communityData) > 0)
            <table class="table-compact">
                <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Nama Komunitas</th>
                        <th style="width: 120px;">Kategori</th>
                        <th>Deskripsi</th>
                        <th style="text-align:center; width: 120px;">Persyaratan</th>
                        <th style="text-align:center; width: 120px;">Pendaftar</th>
                        <th style="text-align:center; width: 180px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($communityData as $index => $community)
                        <tr>
                            <td style="color:#64748b; font-size:12px; font-weight:600;">{{ $index + 1 }}</td>
                            <td>
                                <div class="community-name">{{ $community['name'] }}</div>
                                @if($community['created_by'])
                                    <div class="community-by">oleh {{ $community['created_by'] }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="category-badge-small">{{ $community['category'] ?? 'Umum' }}</span>
                            </td>
                            <td>
                                <div class="desc-text">{{ $community['description'] ?? $community['purpose'] ?? '-' }}</div>
                            </td>
                            <td style="text-align:center;">
                                <span class="count-badge count-req">
                                    📋 {{ $community['requirement_count'] }}
                                </span>
                            </td>
                            <td style="text-align:center;">
                                <span class="count-badge count-app">
                                    👥 {{ $community['applicant_count'] }}
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="/admin/communities/{{ $community['id'] }}/edit" class="btn-secondary">✏️ Ubah</a>
                                    <a href="/admin/requirements/community/{{ urlencode($community['name']) }}" class="btn-primary">📋 Syarat</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty">
                Belum ada komunitas yang terdaftar.
            </div>
        @endif
    </div>

</div>
    </div>
</div>
</body>
</html>

