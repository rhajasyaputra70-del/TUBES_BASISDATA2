<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Masuk - Panel Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="admin-layout-wrapper">
    @include('partials.admin-sidebar')
    <div class="admin-content-area">
        <div class="page-container">
    <div class="header-row">
        <div>
            <h1 class="title-main">Persetujuan Pendaftaran</h1>
            <div class="subtitle-main">Kelola pendaftaran user ke berbagai komunitas.</div>
        </div>
        <a href="/admin/dashboard" class="btn-secondary" style="width: auto; padding: 10px 18px; font-size: 13px;">← Kembali</a>
    </div>

    @if(session('success'))
        <div class="alert-success-compact">{{ session('success') }}</div>
    @endif

    <div class="table-container-compact">
        @if(count($requests) > 0)
            <table class="table-compact">
                <thead>
                    <tr>
                        <th>Nama User</th>
                        <th>Komunitas</th>
                        <th>Skor Persyaratan</th>
                        <th>Status</th>
                        <th style="text-align: center; width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($requests as $request)
                        <tr>
                            <td>
                                <div style="display:flex; flex-direction:column; gap:2px;">
                                    <span style="font-weight:700; color:#f8fafc;">{{ $request->user->name ?? 'Guest User' }}</span>
                                    <span style="font-size:11px; color:var(--color-text-muted);">✉ {{ $request->user_email }}</span>
                                </div>
                            </td>
                            <td style="font-weight: 700; color: #cbd5e1;">{{ $request->community_name }}</td>
                            <td>
                                <span style="font-size:14px; font-weight:800; color:var(--color-primary);">{{ $request->total_point }} Point</span>
                            </td>
                            <td>
                                @if($request->status == 'pending')
                                    <span class="status-badge-compact pending">⏳ Menunggu</span>
                                @elseif($request->status == 'approved')
                                    <span class="status-badge-compact approved">✅ Diterima</span>
                                @elseif($request->status == 'rejected')
                                    <span class="status-badge-compact rejected">❌ Ditolak</span>
                                @elseif($request->status == 'cancelled')
                                    <span class="status-badge-compact cancelled">🚫 Dibatalkan</span>
                                @else
                                    <span class="status-badge-compact pending">{{ ucfirst($request->status) }}</span>
                                @endif
                            </td>
                            <td style="text-align: center;">
                                <a href="/admin/requests/{{ $request->_id }}" class="btn-secondary" style="width: auto; padding: 6px 12px; font-size: 12px; display: inline-block;">
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty-state">
                <span>📭</span>
                Belum ada pengajuan pendaftaran masuk komunitas saat ini.
            </div>
        @endif
    </div>

</div>
    </div>
</div>
</body>
</html>