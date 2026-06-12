<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - ConnectVerse</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        /* Dashboard-specific: main two-column grid */
        .main-container {
            flex: 1;
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 24px;
            padding: 0;
            overflow: hidden;
            box-sizing: border-box;
        }

        /* Hero Panel (Compact) */
        .hero {
            padding: 20px 24px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(10px);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .hero-left h1 {
            font-size: 24px;
            margin: 0 0 4px;
            font-weight: 800;
            color: #93c5fd;
        }

        .hero-left p {
            color: #94a3b8;
            font-size: 14px;
            margin: 0;
        }

        .hero-actions a {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            font-size: 13px;
            transition: 0.3s;
        }

        .hero-actions .primary {
            background: linear-gradient(135deg, #2563eb, #0ea5e9);
            color: white;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.25);
        }

        .hero-actions .primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 24px rgba(37, 99, 235, 0.35);
        }

        /* Left Column */
        .left-col {
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .panel {
            background: rgba(15, 23, 42, 0.4);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 24px;
            padding: 20px;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .panel-flex-grow { flex: 1; }

        .panel-title {
            font-size: 18px;
            font-weight: 800;
            color: #93c5fd;
            margin-bottom: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .comm-list {
            overflow-y: auto;
            flex: 1;
            padding-right: 4px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .comm-item {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: 0.3s;
        }

        .comm-item:hover {
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(147, 197, 253, 0.15);
        }

        .comm-info { display: flex; flex-direction: column; gap: 4px; }

        .comm-name {
            font-weight: 700;
            font-size: 15px;
            color: #f8fafc;
        }

        .comm-cat-badge {
            display: inline-block;
            align-self: flex-start;
            padding: 3px 8px;
            border-radius: 4px;
            background: rgba(59, 130, 246, 0.2);
            border: 1px solid rgba(59, 130, 246, 0.35);
            color: #bfdbfe;
            font-weight: 700;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .comm-actions { display: flex; gap: 8px; }

        .btn-action {
            padding: 8px 14px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
            font-size: 12px;
            transition: 0.2s;
            text-align: center;
        }

        .btn-feedback {
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            color: #1e293b;
        }

        .btn-feedback:hover {
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);
            transform: translateY(-1px);
        }

        .btn-leave {
            background: rgba(220, 38, 38, 0.12);
            border: 1px solid rgba(220, 38, 38, 0.3);
            color: #fca5a5;
        }

        .btn-leave:hover {
            background: #dc2626;
            color: white;
            transform: translateY(-1px);
        }

        /* Right Column */
        .right-col {
            display: flex;
            flex-direction: column;
            gap: 20px;
            overflow: hidden;
        }

        /* Stats Row */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        .stat-box {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 16px;
            padding: 12px;
            text-align: center;
            backdrop-filter: blur(10px);
        }

        .stat-lbl {
            font-size: 11px;
            color: #94a3b8;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .stat-val {
            font-size: 24px;
            font-weight: 800;
        }

        .val-total { color: #f8fafc; }
        .val-pending { color: #fbbf24; }
        .val-approved { color: #34d399; }
        .val-rejected { color: #f87171; }
        .val-cancelled { color: #94a3b8; }

        /* Recent Activity */
        .activity-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .activity-list {
            overflow-y: auto;
            flex: 1;
            padding-right: 4px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .activity-card {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.04);
            border-left: 4px solid #2563eb;
            border-radius: 12px;
            padding: 10px 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
        }

        .activity-desc { color: #cbd5e1; line-height: 1.4; }
        .activity-comm-name { font-weight: 700; color: #93c5fd; }

        .activity-status-badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            margin-left: 4px;
        }

        .status-badge-pending  { background: rgba(251,191,36,0.15); color: #fbbf24; }
        .status-badge-approved { background: rgba(52,211,153,0.15); color: #34d399; }
        .status-badge-rejected { background: rgba(248,113,113,0.15); color: #f87171; }
        .status-badge-cancelled{ background: rgba(148,163,184,0.15); color: #94a3b8; }

        .activity-time {
            font-size: 11px;
            color: #64748b;
            white-space: nowrap;
            margin-left: 10px;
        }

        /* Clickable Rejected Activity */
        .activity-card.clickable-rejected {
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .activity-card.clickable-rejected:hover {
            background: rgba(248, 113, 113, 0.08);
            border-color: rgba(248, 113, 113, 0.3);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(248, 113, 113, 0.1);
        }

        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(2, 6, 23, 0.7);
            backdrop-filter: blur(8px);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .modal-overlay.active {
            display: flex;
            opacity: 1;
        }
        .modal-content {
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 24px;
            width: 90%;
            max-width: 450px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            transform: translateY(20px);
            transition: transform 0.3s ease;
        }
        .modal-overlay.active .modal-content {
            transform: translateY(0);
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .modal-title { font-size: 18px; font-weight: 800; color: #f87171; }
        .modal-close {
            background: none;
            border: none;
            color: #94a3b8;
            font-size: 24px;
            cursor: pointer;
            transition: 0.2s;
            padding: 0;
            line-height: 1;
        }
        .modal-close:hover { color: white; }
        .modal-body { font-size: 14px; color: #cbd5e1; }
        .modal-body .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        .modal-body .detail-label { color: #94a3b8; }
        .modal-body .detail-value { font-weight: 600; color: white; text-align: right; }
        .modal-reason {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 12px;
            padding: 16px;
            margin-top: 16px;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .modal-reason-title {
            font-size: 12px;
            color: #94a3b8;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 700;
        }
        .modal-reason-text { color: #f8fafc; line-height: 1.5; }
    </style>
</head>
<body>

<style>
    /* Dashboard: override content area to support full-height grid */
    .user-content-area { padding: 0 !important; overflow: hidden !important; gap: 0 !important; }
    .main-container { height: 100%; }
</style>

<div class="user-layout-wrapper">
    @include('partials.user-sidebar')
    <div class="user-content-area">
        <div class="main-container" style="padding: 24px;">

    <!-- Left Column: Welcome & Joined Communities -->
    <div class="left-col">
        <div class="hero">
            <div class="hero-left">
                <h1>Halo, {{ auth()->user()->name }} 👋</h1>
                <p>Temukan komunitas impian Anda dan mulai berinteraksi.</p>
            </div>
            <div class="hero-actions">
                <a href="/user/communities" class="primary">Eksplor Komunitas</a>
            </div>
        </div>

        <div class="panel panel-flex-grow">
            <div class="panel-title">
                <span>Kelola Komunitas Anda</span>
                <span style="font-size: 12px; color: #94a3b8; font-weight: normal;">
                    {{ count($joinedRequests) }} Komunitas Diikuti
                </span>
            </div>

            <div class="comm-list">
                @forelse($joinedRequests as $req)
                    @php
                        $comm = $joinedCommunities->get($req->community_name);
                    @endphp
                    <div class="comm-item">
                        <div class="comm-info">
                            <span class="comm-name">{{ $req->community_name }}</span>
                            <span class="comm-cat-badge">{{ $comm->category ?? 'Umum' }}</span>
                        </div>
                        <div class="comm-actions">
                            @if($comm)
                                <a href="/user/communities/{{ $comm->_id }}/feedback" class="btn-action btn-feedback">
                                    ⭐ Beri Rating
                                </a>
                            @endif
                            <a href="/user/leave/{{ $req->_id }}" class="btn-action btn-leave">
                                Keluar
                            </a>
                        </div>
                    </div>
                @empty
                    <div style="flex: 1; display: flex; align-items: center; justify-content: center; color: #64748b; font-size: 14px; text-align: center; padding: 20px;">
                        Anda belum resmi bergabung dengan komunitas apa pun.<br>Silakan daftar melalui halaman Eksplorasi.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Right Column: Stats Grid & Recent Activities -->
    <div class="right-col">
        <!-- Compact Stats Grid -->
        <div class="stats-row">
            <div class="stat-box">
                <div class="stat-lbl">Pendaftaran</div>
                <div class="stat-val val-total">{{ $stats['total'] }}</div>
            </div>
            <div class="stat-box">
                <div class="stat-lbl">Menunggu</div>
                <div class="stat-val val-pending">{{ $stats['pending'] }}</div>
            </div>
            <div class="stat-box">
                <div class="stat-lbl">Diterima</div>
                <div class="stat-val val-approved">{{ $stats['approved'] }}</div>
            </div>
        </div>
<div class="stats-row" style="margin-top: -8px;">
    <div class="stat-box">
        <div class="stat-lbl">Ditolak</div>
        <div class="stat-val val-rejected">{{ $stats['rejected'] }}</div>
    </div>

    <div class="stat-box">
        <div class="stat-lbl">Dibatalkan</div>
        <div class="stat-val val-cancelled">{{ $stats['cancelled'] }}</div>
    </div>

    <div class="stat-box" style="background: rgba(255,255,255,0.01); border-color: transparent;">
    </div>
</div>

<!-- Recent Activities Panel -->
<div class="panel activity-container">
    <div class="panel-title">Aktivitas Terbaru</div>

    <div class="activity-list">
        @forelse($activities as $act)
            <div class="activity-card @if($act->status == 'rejected') clickable-rejected @endif" 
                @if($act->status == 'rejected')
                    onclick="openRejectModal('{{ addslashes($act->community_name) }}', '{{ $act->total_point ?? 0 }}', '{{ $act->rejected_at ? \Carbon\Carbon::parse($act->rejected_at)->format('d M Y, H:i') : '-' }}', '{{ htmlspecialchars(addslashes($act->reject_reason ?? '')) }}')"
                @endif
                style="border-left-color:
                @if($act->status == 'approved') #34d399
                @elseif($act->status == 'rejected') #f87171
                @elseif($act->status == 'cancelled') #94a3b8
                @else #fbbf24
                @endif">

                <div class="activity-desc">
                    Pendaftaran ke
                    <span class="activity-comm-name">
                        {{ $act->community_name }}
                    </span>
                    kini berstatus

                    <span class="activity-status-badge
                        @if($act->status == 'approved')
                            status-badge-approved
                        @elseif($act->status == 'rejected')
                            status-badge-rejected
                        @elseif($act->status == 'cancelled')
                            status-badge-cancelled
                        @else
                            status-badge-pending
                        @endif">
                        {{ $act->status == 'rejected' ? 'ditolak' : $act->status }}
                    </span>
                </div>

                <div class="activity-time">
                    @if($act->updated_at)
                        {{ \Carbon\Carbon::parse($act->updated_at)
                            ->timezone('Asia/Jakarta')
                            ->diffForHumans() }}
                    @else
                        {{ $act->created_at }}
                    @endif
                </div>
            </div>
        @empty
            <div style="flex:1;display:flex;align-items:center;justify-content:center;color:#64748b;font-size:14px;text-align:center;">
                Belum ada aktivitas pendaftaran.
            </div>
        @endforelse
    </div>
</div>

<!-- Reject Modal -->
<div class="modal-overlay" id="rejectModal" onclick="closeRejectModal(event)">
    <div class="modal-content" onclick="event.stopPropagation()">
        <div class="modal-header">
            <div class="modal-title">Detail Penolakan</div>
            <button class="modal-close" onclick="closeRejectModal()">&times;</button>
        </div>
        <div class="modal-body">
            <div class="detail-row">
                <span class="detail-label">Komunitas</span>
                <span class="detail-value" id="modalCommName">-</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Status</span>
                <span class="detail-value" style="color: #f87171;">Ditolak</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Total Poin</span>
                <span class="detail-value" id="modalTotalPoint">-</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Tanggal Penolakan</span>
                <span class="detail-value" id="modalRejectDate">-</span>
            </div>
            
            <div class="modal-reason">
                <div class="modal-reason-title">Alasan Penolakan dari Admin</div>
                <div class="modal-reason-text" id="modalRejectReason">
                    admin tidak memberikan alasan penolakan.
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function openRejectModal(commName, totalPoint, rejectDate, rejectReason) {
        document.getElementById('modalCommName').textContent = commName;
        document.getElementById('modalTotalPoint').textContent = totalPoint;
        document.getElementById('modalRejectDate').textContent = rejectDate;
        
        const reasonEl = document.getElementById('modalRejectReason');
        if (rejectReason && rejectReason.trim() !== '') {
            // Decode HTML entities if any
            const txt = document.createElement('textarea');
            txt.innerHTML = rejectReason;
            reasonEl.textContent = txt.value;
            reasonEl.style.color = '#f8fafc';
            reasonEl.style.fontStyle = 'normal';
        } else {
            reasonEl.textContent = 'admin tidak memberikan alasan penolakan.';
            reasonEl.style.color = '#94a3b8';
            reasonEl.style.fontStyle = 'italic';
        }
        
        document.getElementById('rejectModal').classList.add('active');
    }

    function closeRejectModal(e) {
        if (e && e.target !== e.currentTarget) return;
        document.getElementById('rejectModal').classList.remove('active');
    }
</script>


    </div>
    </div>
</div>
</body>
</html>