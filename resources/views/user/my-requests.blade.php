<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permohonan Saya - ConnectVerse</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .request-card {
            padding: 16px 20px;
            margin-bottom: 12px;
            transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .card-top {
            display: flex;
            align-items: baseline;
            gap: 10px;
            margin-bottom: 12px;
        }

        .req-community-name {
            font-size: 16px;
            font-weight: 800;
            color: #93c5fd;
            line-height: 1.2;
        }

        .points-chip {
            font-size: 11px;
            font-weight: 700;
            color: #38bdf8;
            background: rgba(56, 189, 248, 0.1);
            border: 1px solid rgba(56, 189, 248, 0.2);
            padding: 3px 10px;
            border-radius: 20px;
            white-space: nowrap;
        }

        .card-bottom {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-action-cancel {
            padding: 5px 14px;
            border: 1px solid rgba(220,38,38,0.28);
            border-radius: 20px;
            background: rgba(220,38,38,0.12);
            color: #fca5a5;
            font-weight: 700;
            cursor: pointer;
            font-size: 12px;
            transition: background 0.2s ease, color 0.2s ease;
            font-family: var(--font-family);
        }
        .btn-action-cancel:hover { background: #dc2626; color: white; }

        .btn-action-leave {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 5px 14px;
            border-radius: 20px;
            background: rgba(99,102,241,0.12);
            border: 1px solid rgba(99,102,241,0.28);
            color: #c4b5fd;
            font-weight: 700;
            font-size: 12px;
            text-decoration: none;
            transition: background 0.2s ease, color 0.2s ease;
            white-space: nowrap;
        }
        .btn-action-leave:hover { background: rgba(99,102,241,0.28); color: white; }

        .leave-info-box {
            margin-top: 10px;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 12px;
            line-height: 1.5;
            background: rgba(99,102,241,0.07);
            border: 1px solid rgba(99,102,241,0.15);
            color: #a5b4fc;
        }
    </style>
</head>
<body>
<div class="user-layout-wrapper">
    @include('partials.user-sidebar')
    <div class="user-content-area">
        <div class="page-container">
    <div class="header-row">
        <div>
            <h1 class="title-main" style="font-size: 24px;">📬 Pendaftaran Saya</h1>
            <div class="subtitle-main">Pantau status pendaftaran komunitas aktif Anda.</div>
        </div>
        <a href="/user/dashboard" class="btn-secondary" style="width: auto; padding: 9px 18px; font-size: 13px;">← Kembali</a>
    </div>

    @if(session('success'))
        <div class="alert-success-compact">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert-error-compact">{{ session('error') }}</div>
    @endif

    @forelse($requests as $request)
        <div class="request-card glass-card">
            <div class="card-top">
                <div class="req-community-name">{{ $request->community_name }}</div>
                <div class="points-chip">{{ $request->total_point }} Poin</div>
            </div>

            <div class="card-bottom">
                @if($request->status == 'approved')
                    <span class="status-badge-compact approved">✅ Diterima</span>
                    <a href="/user/leave/{{ $request->_id }}" class="btn-action-leave">🚪 Keluar dari Komunitas</a>

                @elseif($request->status == 'rejected')
                    <span class="status-badge-compact rejected">❌ Ditolak</span>

                @elseif($request->status == 'cancelled')
                    <span class="status-badge-compact cancelled">🚫 Dibatalkan</span>

                @elseif($request->status == 'left')
                    <span class="status-badge-compact left">🚪 Keluar</span>

                @else
                    <span class="status-badge-compact pending">⏳ Menunggu</span>
                    <form method="POST" action="/user/requests/{{ $request->_id }}/cancel"
                          style="display:inline-block; margin:0;"
                          onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pendaftaran ini?')">
                        @csrf
                        <button class="btn-action-cancel" type="submit">Batalkan</button>
                    </form>
                @endif
            </div>

            @if($request->status == 'left' && $request->leave_reason)
                <div class="leave-info-box">
                    <strong>Alasan Keluar:</strong> {{ $request->leave_reason }}
                    @if($request->left_at)
                        &nbsp;·&nbsp; {{ \Carbon\Carbon::parse($request->left_at)->timezone('Asia/Jakarta')->format('d M Y') }}
                    @endif
                </div>
            @endif
        </div>
    @empty
        <div class="empty-state">
            <span>📭</span>
            Kamu belum mengajukan pendaftaran komunitas apa pun.
        </div>
    @endforelse
</div>
    </div>
</div>
</body>
</html>