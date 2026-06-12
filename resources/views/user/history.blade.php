<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pendaftaran - ConnectVerse</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .history-date {
            font-size: 12px;
            color: #64748b;
        }

        .community-name-cell {
            font-weight: 700;
            color: #e2e8f0;
            font-size: 13px;
        }

        .leave-note {
            font-size: 11px;
            color: #a5b4fc;
            margin-top: 4px;
            line-height: 1.5;
        }
    </style>
</head>
<body>
<div class="user-layout-wrapper">
    @include('partials.user-sidebar')
    <div class="user-content-area">
        <div class="header-row">
    <div>
        <h1 class="title-main" style="font-size: 24px;">📋 Riwayat Pendaftaran</h1>
        <div class="subtitle-main">Seluruh riwayat pendaftaran komunitas Anda sejak awal akun terdaftar.</div>
    </div>
    <a href="/user/dashboard" class="btn-secondary" style="width: auto; padding: 9px 18px; font-size: 13px;">← Kembali</a>
</div>

<div class="table-container-compact">
    @if(count($requests) > 0)
        <table class="table-compact">
            <thead>
                <tr>
                    <th style="width: 25%;">Komunitas</th>
                    <th style="width: 14%;">Tanggal Daftar</th>
                    <th style="width: 14%; text-align: center;">Status</th>
                    <th style="width: 22%;">Alasan Keluar</th>
                    <th style="width: 14%;">Tanggal Keluar</th>
                    <th style="width: 11%;">Terakhir Update</th>
                </tr>
            </thead>
            <tbody>
                @foreach($requests as $request)
                    <tr>
                        <td class="community-name-cell">{{ $request->community_name }}</td>
                        <td class="history-date">{{ $request->created_at }}</td>
                        <td style="text-align: center;">
                            @if($request->status == 'approved')
                                <span class="status-badge-compact approved">✅ Diterima</span>
                            @elseif($request->status == 'rejected')
                                <span class="status-badge-compact rejected">❌ Ditolak</span>
                            @elseif($request->status == 'cancelled')
                                <span class="status-badge-compact cancelled">🚫 Dibatalkan</span>
                            @elseif($request->status == 'left')
                                <span class="status-badge-compact left">🚪 Keluar</span>
                            @else
                                <span class="status-badge-compact pending">⏳ Menunggu</span>
                            @endif
                        </td>
                        <td>
                            @if($request->leave_reason)
                                <div class="leave-note">{{ $request->leave_reason }}</div>
                            @else
                                <span style="color:#475569;">—</span>
                            @endif
                        </td>
                        <td class="history-date">
                            @if($request->left_at)
                                {{ \Carbon\Carbon::parse($request->left_at)->timezone('Asia/Jakarta')->format('Y-m-d H:i') }}
                            @else
                                <span style="color:#475569;">—</span>
                            @endif
                        </td>
                        <td class="history-date">
                            @if($request->updated_at)
                                {{ \Carbon\Carbon::parse($request->updated_at)->timezone('Asia/Jakarta')->format('Y-m-d H:i') }}
                            @else
                                {{ $request->created_at }}
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty-state">
            <span>📭</span>
            Anda belum memiliki riwayat pendaftaran komunitas apa pun.
        </div>
    @endif
</div>
    </div>
</div>
</body>
</html>
