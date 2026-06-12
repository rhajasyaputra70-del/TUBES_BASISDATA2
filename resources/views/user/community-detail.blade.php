<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $community->name }} - ConnectVerse</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .detail-box {
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 22px;
            padding: 30px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
        }

        .category-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 6px;
            background: rgba(59, 130, 246, 0.2);
            border: 1px solid rgba(59, 130, 246, 0.35);
            color: #bfdbfe;
            font-weight: 700;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
        }

        .title {
            font-size: 28px;
            font-weight: 800;
            background: linear-gradient(to right, #93c5fd, #60a5fa, #38bdf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin: 0 0 16px 0;
        }

        .section-label {
            color: #93c5fd;
            font-weight: 700;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 6px;
            margin-top: 20px;
        }

        .section-content {
            color: #e2e8f0;
            line-height: 1.7;
            font-size: 14px;
        }

        .meta-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-top: 22px;
            padding: 18px;
            background: rgba(255, 255, 255, 0.04);
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .meta-label {
            color: #94a3b8;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 3px;
        }

        .meta-value {
            font-size: 16px;
            font-weight: 800;
            color: #38bdf8;
        }

        .actions-box {
            margin-top: 24px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .btn-join {
            width: 100%;
            border: 0;
            padding: 14px;
            border-radius: 14px;
            background: linear-gradient(135deg, #2563eb, #0ea5e9);
            color: white;
            font-weight: 800;
            font-size: 15px;
            cursor: pointer;
            box-shadow: 0 10px 28px rgba(37, 99, 235, 0.30);
            transition: 0.3s;
            text-align: center;
            text-decoration: none;
        }

        .btn-join:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 32px rgba(37, 99, 235, 0.40);
        }

        .status-banner {
            padding: 14px;
            border-radius: 14px;
            font-weight: 700;
            font-size: 14px;
            text-align: center;
            border: 1px solid transparent;
        }

        .status-pending  { background: rgba(234,179,8,0.12); border-color: rgba(234,179,8,0.25); color: #fef08a; }
        .status-approved { background: rgba(22,163,74,0.12); border-color: rgba(22,163,74,0.25); color: #86efac; }
        .status-rejected { background: rgba(220,38,38,0.12); border-color: rgba(220,38,38,0.25); color: #fca5a5; }

        .joined-actions { display: flex; gap: 10px; }

        .btn-feedback {
            flex: 1;
            padding: 12px;
            border-radius: 12px;
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            color: #1e293b;
            font-weight: 800;
            font-size: 14px;
            text-decoration: none;
            text-align: center;
            transition: 0.3s;
        }
        .btn-feedback:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.25);
        }

        .btn-leave {
            flex: 1;
            padding: 12px;
            border-radius: 12px;
            background: rgba(220, 38, 38, 0.12);
            border: 1px solid rgba(220, 38, 38, 0.25);
            color: #fca5a5;
            font-weight: 800;
            font-size: 14px;
            text-decoration: none;
            text-align: center;
            transition: 0.3s;
        }
        .btn-leave:hover {
            background: #dc2626;
            color: white;
            transform: translateY(-1px);
        }

        @media (max-width: 500px) {
            .title { font-size: 24px; }
            .detail-box { padding: 22px; }
            .joined-actions { flex-direction: column; }
        }
    </style>
</head>
<body>
<div class="user-layout-wrapper">
    @include('partials.user-sidebar')
    <div class="user-content-area">
        <div style="width: 100%; max-width: 680px;">

    <a href="/user/communities" class="back-btn-user" style="margin-bottom: 20px; display: inline-flex;">← Kembali</a>

    <div class="detail-box">
        <span class="category-badge">{{ $community->category }}</span>
        <h1 class="title">{{ $community->name }}</h1>

        <div class="section-label">Deskripsi Lengkap</div>
        <div class="section-content">
            {{ $community->description }}
        </div>

        <div class="section-label">Tujuan Komunitas</div>
        <div class="section-content">
            {{ $community->purpose ?? 'Tujuan komunitas belum didefinisikan.' }}
        </div>

        <div class="meta-grid">
            <div>
                <div class="meta-label">Jumlah Persyaratan Masuk</div>
                <div class="meta-value">{{ $requirementsCount }} Soal</div>
            </div>
            <div>
                <div class="meta-label">Pembuat Komunitas</div>
                <div class="meta-value" style="font-size: 13px; font-weight: 600; color: #cbd5e1; word-break: break-all;">
                    {{ $community->created_by }}
                </div>
            </div>
        </div>

        <div class="actions-box">
            @if(!$request || $request->status == 'cancelled')
                <a href="/user/join/{{ $community->_id }}" class="btn-join">
                    Daftar &amp; Isi Form Pendaftaran
                </a>
            @elseif($request->status == 'pending')
                <div class="status-banner status-pending">
                    ⏳ Pendaftaran Anda sedang ditinjau oleh Admin (Skor: {{ $request->total_point }} Poin)
                </div>
            @elseif($request->status == 'rejected')
                <div class="status-banner status-rejected" style="margin-bottom: 4px;">
                    ❌ Pendaftaran Anda ditolak (Skor: {{ $request->total_point }} Poin)
                </div>
                @if($request->reject_reason)
                <div class="reject-detail-box" style="margin-bottom: 12px;">
                    <div class="reject-detail-title">⚠️ Alasan Penolakan</div>
                    <div class="reject-detail-reason">{{ $request->reject_reason }}</div>
                    @if($request->rejected_at)
                        <div class="reject-detail-date">Ditolak pada: {{ \Carbon\Carbon::parse($request->rejected_at)->timezone('Asia/Jakarta')->format('d M Y H:i') }}</div>
                    @endif
                </div>
                @endif
                <a href="/user/join/{{ $community->_id }}" class="btn-join">
                    Coba Daftar Ulang
                </a>
            @elseif($request->status == 'approved')
                <div class="status-banner status-approved">
                    ✅ Anda telah resmi bergabung sebagai anggota komunitas ini!
                </div>
                <div class="joined-actions">
                    <a href="/user/communities/{{ $community->_id }}/feedback" class="btn-feedback">
                        Beri Feedback &amp; Rating
                    </a>
                    <a href="/user/leave/{{ $request->_id }}" class="btn-leave">
                        Keluar Komunitas
                    </a>
                </div>
            @elseif($request->status == 'left')
                <div class="status-banner" style="background: rgba(148, 163, 184, 0.08); border-color: rgba(148,163,184,0.20); color: #cbd5e1; margin-bottom: 4px;">
                    🚪 Anda telah keluar dari komunitas ini.
                </div>
                <a href="/user/join/{{ $community->_id }}" class="btn-join">
                    Daftar Kembali
                </a>
            @endif
        </div>
    </div>

</div>
    </div>
</div>
</body>
</html>
