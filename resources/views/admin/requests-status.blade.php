<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan {{ ucfirst($status) }} - Panel Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .applicant-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .applicant-name {
            font-weight: 700;
            color: #f8fafc;
        }

        .applicant-email {
            font-size: 11px;
            color: #94a3b8;
        }

        .point-badge {
            font-size: 14px;
            font-weight: 800;
            color: #38bdf8;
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
            <h1 class="title-main">Kelola Pendaftaran: {{ ucfirst($status) }}</h1>
            <div class="subtitle-main">Lihat pengajuan dengan status {{ $status }}.</div>
        </div>
        <a href="/admin/requests" class="btn-secondary" style="width: auto; padding: 10px 18px; font-size: 13px;">
            ← Kembali
        </a>
    </div>

    <div class="table-container-compact">
        @if(count($requests) > 0)
            <table class="table-compact">
                <thead>
                    <tr>
                        <th>Nama User</th>
                        <th>Komunitas</th>
                        <th>Skor Persyaratan</th>
                        <th style="width: 100px; text-align: center;">Status</th>
                        <th>Tanggal Daftar</th>
                        @if($status === 'left')
                            <th>Alasan Keluar</th>
                            <th>Tanggal Keluar</th>
                        @elseif($status === 'rejected')
                            <th>Alasan Penolakan</th>
                            <th>Tanggal Ditolak</th>
                        @endif
                        <th style="text-align: center; width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($requests as $request)
                        <tr>
                            <td>
                                <div class="applicant-info">
                                    <span class="applicant-name">{{ $request->user->name ?? 'Guest User' }}</span>
                                    <span class="applicant-email">✉ {{ $request->user_email }}</span>
                                </div>
                            </td>
                            <td style="font-weight: 700; color: #cbd5e1;">
                                {{ $request->community_name }}
                            </td>
                            <td>
                                <span class="point-badge">{{ $request->total_point }} Pts</span>
                            </td>
                            <td style="text-align: center;">
                                @php $s = $request->status; @endphp
                                <span class="status-badge-compact {{ $s }}">
                                    @if($s == 'pending') ⏳ Menunggu
                                    @elseif($s == 'approved') ✅ Diterima
                                    @elseif($s == 'rejected') ❌ Ditolak
                                    @elseif($s == 'cancelled') 🚫 Dibatalkan
                                    @elseif($s == 'left') 🚪 Keluar
                                    @endif
                                </span>
                            </td>
                            <td style="color: #94a3b8; font-size: 12px;">
                                {{ $request->created_at ? \Carbon\Carbon::parse($request->created_at)->timezone('Asia/Jakarta')->format('Y-m-d H:i') : '-' }}
                            </td>
                            @if($status === 'left')
                                <td style="max-width: 200px; color: #fde68a; font-size: 12px; line-height: 1.4; word-break: break-word;">
                                    {{ $request->leave_reason ?? '-' }}
                                </td>
                                <td style="color: #94a3b8; font-size: 12px;">
                                    {{ $request->left_at ? \Carbon\Carbon::parse($request->left_at)->timezone('Asia/Jakarta')->format('Y-m-d H:i') : '-' }}
                                </td>
                            @elseif($status === 'rejected')
                                <td style="max-width: 200px; color: #fecaca; font-size: 12px; line-height: 1.4; word-break: break-word;">
                                    {{ $request->reject_reason ?? '-' }}
                                </td>
                                <td style="color: #94a3b8; font-size: 12px;">
                                    {{ $request->rejected_at ? \Carbon\Carbon::parse($request->rejected_at)->timezone('Asia/Jakarta')->format('Y-m-d H:i') : '-' }}
                                </td>
                            @endif
                            <td style="text-align: center;">
                                <a href="/admin/requests/{{ $request->_id }}" class="btn-secondary" style="display: inline-block;">
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty">
                Belum ada pengajuan pendaftaran dengan status {{ $status }} saat ini.
            </div>
        @endif
    </div>

</div>
    </div>
</div>
</body>
</html>

