<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eksplorasi Komunitas - ConnectVerse</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .communities-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .community-card {
            position: relative;
            overflow: hidden;
            padding: 22px;
            border-radius: 20px;
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
            transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .community-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 24px 55px rgba(37, 99, 235, 0.14);
            border-color: rgba(56, 189, 248, 0.2);
        }

        .card-glow {
            position: absolute;
            width: 150px;
            height: 150px;
            background: rgba(59, 130, 246, 0.2);
            border-radius: 50%;
            filter: blur(40px);
            right: -40px;
            top: -40px;
            pointer-events: none;
        }

        .card-icon {
            width: 46px;
            height: 46px;
            border-radius: 13px;
            background: linear-gradient(135deg, #2563eb, #38bdf8);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 14px;
            box-shadow: 0 10px 22px rgba(37, 99, 235, 0.3);
            position: relative;
            z-index: 2;
        }

        .card-name {
            font-size: 20px;
            font-weight: 900;
            color: #f8fafc;
            margin-bottom: 6px;
            position: relative;
            z-index: 2;
            line-height: 1.2;
        }

        .card-category {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 5px;
            background: rgba(59, 130, 246, 0.2);
            border: 1px solid rgba(59, 130, 246, 0.35);
            color: #bfdbfe;
            font-weight: 700;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
            position: relative;
            z-index: 2;
        }

        .card-desc {
            color: #94a3b8;
            line-height: 1.6;
            font-size: 13px;
            min-height: 52px;
            position: relative;
            z-index: 2;
            margin-bottom: 16px;
        }

        .card-action-area {
            position: relative;
            z-index: 2;
        }

        .btn-join {
            display: block;
            width: 100%;
            padding: 11px;
            border-radius: 11px;
            background: linear-gradient(135deg, #2563eb, #0ea5e9);
            color: white;
            text-decoration: none;
            font-weight: 800;
            font-size: 13px;
            text-align: center;
            box-shadow: 0 8px 22px rgba(37, 99, 235, 0.3);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-join:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 32px rgba(37, 99, 235, 0.42);
        }

        .btn-view {
            display: block;
            width: 100%;
            padding: 10px;
            border-radius: 11px;
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #e2e8f0;
            text-decoration: none;
            font-weight: 700;
            font-size: 13px;
            text-align: center;
            transition: background 0.2s ease;
        }
        .btn-view:hover { background: rgba(255, 255, 255, 0.13); }

        .btn-rating {
            display: block;
            width: 100%;
            padding: 10px;
            border-radius: 11px;
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            color: #1e293b;
            text-decoration: none;
            font-weight: 900;
            font-size: 13px;
            text-align: center;
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.22);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-rating:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(245, 158, 11, 0.35);
        }

        .status-area {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .status-pill {
            display: block;
            width: 100%;
            padding: 10px;
            border-radius: 11px;
            font-weight: 800;
            font-size: 13px;
            text-align: center;
            border: 1px solid transparent;
        }

        .status-pill.pending   { background: rgba(234,179,8,0.15); border-color: rgba(234,179,8,0.3); color: #fef08a; }
        .status-pill.approved  { background: rgba(22,163,74,0.15); border-color: rgba(22,163,74,0.3); color: #86efac; }
        .status-pill.rejected  { background: rgba(220,38,38,0.15); border-color: rgba(220,38,38,0.3); color: #fca5a5; }

        .score-note {
            text-align: center;
            font-size: 12px;
            color: #64748b;
        }
    </style>
</head>
<body>
<div class="user-layout-wrapper">
    @include('partials.user-sidebar')
    <div class="user-content-area">
        <div class="header-row">
    <div>
        <h1 class="title-main" style="font-size: 26px;">🌐 Eksplorasi Komunitas</h1>
        <div class="subtitle-main">Temukan komunitas terbaik, kumpulkan poin persyaratan, dan bergabunglah bersama kami.</div>
    </div>
    <a href="/user/dashboard" class="btn-secondary" style="width: auto; padding: 9px 18px; font-size: 13px;">← Kembali</a>
</div>

@if(session('success'))
    <div class="alert-success-compact">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert-error-compact">{{ session('error') }}</div>
@endif

<div class="communities-grid">
    @forelse($communities as $community)
        @php $request = $myRequests->get($community->name); @endphp

        <div class="community-card">
            <div>
                <div class="card-glow"></div>

                <div class="card-icon">
                    @if(strtolower($community->category) == 'sport') 🧘
                    @elseif(strtolower($community->category) == 'gaming') 🎮
                    @elseif(strtolower($community->category) == 'art') 📸
                    @else 🌐
                    @endif
                </div>

                <div class="card-name">{{ $community->name }}</div>
                <div class="card-category">{{ $community->category }}</div>
                <div class="card-desc">{{ $community->description }}</div>
            </div>

            <div class="card-action-area">
                @if(!$request || $request->status == 'cancelled')
                    <a href="/user/communities/{{ $community->_id }}" class="btn-join">Gabung Komunitas →</a>

                @elseif($request->status == 'pending')
                    <div class="status-area">
                        <span class="status-pill pending">⏳ Menunggu Persetujuan</span>
                        <div class="score-note">Skor seleksi Anda: <strong style="color:#38bdf8;">{{ $request->total_point }} Point</strong></div>
                        <a href="/user/communities/{{ $community->_id }}" class="btn-view">Lihat Detail</a>
                    </div>

                @elseif($request->status == 'rejected')
                    <div class="status-area">
                        <span class="status-pill rejected">❌ Ditolak</span>
                        <div class="score-note">Skor seleksi Anda: <strong>{{ $request->total_point }} Point</strong></div>
                        <a href="/user/communities/{{ $community->_id }}" class="btn-view">Lihat Detail</a>
                    </div>

                @elseif($request->status == 'approved')
                    <div class="status-area">
                        <span class="status-pill approved">✅ Tergabung</span>
                        <a href="/user/communities/{{ $community->_id }}" class="btn-view">Lihat Detail</a>
                        <a href="/user/communities/{{ $community->_id }}/feedback" class="btn-rating">⭐ Beri Ulasan</a>
                    </div>
                @endif
            </div>
        </div>

    @empty
        <div class="empty-state" style="grid-column: 1 / -1;">
            <span>🏘️</span>
            Belum ada komunitas tersedia saat ini.
        </div>
    @endforelse
</div>
    </div>
</div>
</body>
</html>