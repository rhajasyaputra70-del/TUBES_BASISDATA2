<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pendaftar - Panel Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            padding: 80px 20px 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .detail-wrapper-card {
            padding: 30px;
            max-width: 800px;
            width: 100%;
        }

        .header-detail {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding-bottom: 16px;
            margin-bottom: 20px;
        }

        .score-pill-box {
            padding: 8px 16px;
            border-radius: var(--radius-btn);
            background: rgba(56, 189, 248, 0.12);
            border: 1px solid rgba(56, 189, 248, 0.3);
            color: #38bdf8;
            font-weight: 800;
            font-size: 15px;
            white-space: nowrap;
        }

        .profile-grid-info {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: var(--radius-card);
            padding: 18px;
            margin-bottom: 24px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .info-cell {
            display: flex;
            flex-direction: column;
        }

        .info-cell-label {
            color: #94a3b8;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }

        .info-cell-val {
            font-size: 14px;
            font-weight: 600;
            color: #f8fafc;
        }

        .section-header {
            font-size: 16px;
            font-weight: 800;
            color: #93c5fd;
            margin-bottom: 16px;
            border-left: 4px solid #2563eb;
            padding-left: 10px;
        }

        .answers-grid {
            display: flex;
            flex-direction: column;
            gap: 16px;
            margin-bottom: 24px;
        }

        .answer-item-card {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: var(--radius-card);
            padding: 16px;
        }

        .question-text-title {
            font-weight: 700;
            font-size: 14px;
            color: #dbeafe;
            margin-bottom: 10px;
        }

        .answer-details-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(255,255,255,0.03);
            padding: 10px 14px;
            border-radius: var(--radius-btn);
            border: 1px solid rgba(255,255,255,0.04);
            margin-bottom: 10px;
        }

        .answer-text-val {
            font-weight: 600;
            color: #34d399;
            font-size: 13px;
        }

        .points-pill {
            font-size: 12px;
            font-weight: 700;
            color: #38bdf8;
            background: rgba(56, 189, 248, 0.1);
            padding: 3px 8px;
            border-radius: 6px;
        }

        .rubric-container {
            border-top: 1px dashed rgba(255,255,255,0.08);
            padding-top: 10px;
        }

        .rubric-header-lbl {
            font-size: 10px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            margin-bottom: 6px;
            letter-spacing: 0.5px;
        }

        .rubric-badge-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .rubric-badge-item {
            font-size: 11px;
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(255,255,255,0.04);
            padding: 3px 8px;
            border-radius: 6px;
            color: #cbd5e1;
        }

        .rubric-badge-item.selected {
            background: rgba(52, 211, 153, 0.1);
            border-color: rgba(52, 211, 153, 0.3);
            color: #34d399;
            font-weight: 700;
        }

        .action-decision-box {
            display: flex;
            gap: 12px;
            border-top: 1px solid rgba(255,255,255,0.08);
            padding-top: 20px;
        }

        .action-decision-box a, .action-decision-box button {
            padding: 12px;
            font-size: 14px;
        }

        .status-badge-banner {
            display: block;
            width: 100%;
            padding: 12px;
            border-radius: var(--radius-btn);
            font-weight: 800;
            font-size: 14px;
            text-align: center;
            border: 1px solid transparent;
        }

        @media (max-width: 640px) {
            .profile-grid-info { grid-template-columns: 1fr; }
            .action-decision-box { flex-direction: column; }
        }
    </style>
</head>
<body>
<div class="admin-layout-wrapper">
    @include('partials.admin-sidebar')
    <div class="admin-content-area">
        <a href="/admin/requests" class="back-btn-top">
    ← Kembali
</a>

<div class="detail-wrapper-card glass-card">
    <div class="header-detail">
        <div>
            <h1 class="title-main" style="font-size: 24px;">Detail Pendaftar</h1>
            <div class="subtitle-main">Review jawaban seleksi sebelum mengambil keputusan.</div>
        </div>
        <div class="score-pill-box">
            Skor: {{ $joinRequest->total_point }} Poin
        </div>
    </div>

    <!-- Applicant Profile Card -->
    <div class="profile-grid-info">
        <div class="info-cell">
            <span class="info-cell-label">Nama Lengkap</span>
            <span class="info-cell-val">{{ $user->name ?? 'Guest User' }}</span>
        </div>
        <div class="info-cell">
            <span class="info-cell-label">Komunitas Tujuan</span>
            <span class="info-cell-val" style="color: #60a5fa;">{{ $joinRequest->community_name }}</span>
        </div>
        <div class="info-cell">
            <span class="info-cell-label">Email</span>
            <span class="info-cell-val">{{ $joinRequest->user_email }}</span>
        </div>
        <div class="info-cell">
            <span class="info-cell-label">Tanggal Mendaftar</span>
            <span class="info-cell-val">
                {{ \Carbon\Carbon::parse($joinRequest->created_at)->timezone('Asia/Jakarta')->format('Y-m-d H:i') }}
            </span>
        </div>
        @if($joinRequest->status == 'left')
            <div class="info-cell" style="grid-column: span 2;">
                <span class="info-cell-label" style="color: #d8b4fe;">Tanggal Keluar</span>
                <span class="info-cell-val">
                    {{ $joinRequest->left_at ? \Carbon\Carbon::parse($joinRequest->left_at)->timezone('Asia/Jakarta')->format('Y-m-d H:i') : '-' }}
                </span>
            </div>
            <div class="info-cell" style="grid-column: span 2;">
                <span class="info-cell-label" style="color: #fbbf24;">Alasan Keluar</span>
                <span class="info-cell-val" style="color: #fde68a; font-weight: normal; font-size: 13px; background: rgba(234, 179, 8, 0.05); padding: 10px; border-radius: 8px; border: 1px solid rgba(234, 179, 8, 0.15); margin-top: 4px; display: block; line-height: 1.4;">
                    {{ $joinRequest->leave_reason ?? '-' }}
                </span>
            </div>
        @elseif($joinRequest->status == 'rejected')
            <div class="info-cell" style="grid-column: span 2;">
                <span class="info-cell-label" style="color: #fca5a5;">Tanggal Ditolak</span>
                <span class="info-cell-val">
                    {{ $joinRequest->rejected_at ? \Carbon\Carbon::parse($joinRequest->rejected_at)->timezone('Asia/Jakarta')->format('Y-m-d H:i') : '-' }}
                </span>
            </div>
            <div class="info-cell" style="grid-column: span 2;">
                <span class="info-cell-label" style="color: #f87171;">Alasan Penolakan</span>
                <span class="info-cell-val" style="color: #fecaca; font-weight: normal; font-size: 13px; background: rgba(220, 38, 38, 0.05); padding: 10px; border-radius: 8px; border: 1px solid rgba(220, 38, 38, 0.15); margin-top: 4px; display: block; line-height: 1.4;">
                    {{ $joinRequest->reject_reason ?? '-' }}
                </span>
            </div>
        @endif
    </div>

    <div class="section-header">Jawaban Seleksi & Persyaratan</div>

    <div class="answers-grid">
        @foreach($requirements as $req)
            @php
                $userAns = $answers->firstWhere('question', $req->question);
            @endphp
            <div class="answer-item-card">
                <div class="question-text-title">❓ {{ $req->question }}</div>

                <div class="answer-details-row">
                    <div>
                        <span style="font-size: 10px; color: #94a3b8; display: block; font-weight: 700; text-transform: uppercase; margin-bottom: 2px;">Jawaban User:</span>
                        <span class="answer-text-val">{{ $userAns ? $userAns->answer : 'Tidak menjawab' }}</span>
                    </div>
                    @if($userAns)
                        <div class="points-pill">
                            +{{ $userAns->earned_point }} Poin
                        </div>
                    @endif
                </div>

                <!-- Rubric showing point values of all options -->
                <div class="rubric-container">
                    <div class="rubric-header-lbl">Panduan Nilai Kategori Pilihan:</div>
                    <div class="rubric-badge-list">
                        @if(is_array($req->options))
                            @foreach($req->options as $opt)
                                @php
                                    $optAnsText = is_array($opt) ? ($opt['answer'] ?? '') : ($opt->answer ?? '');
                                    $optPoints = is_array($opt) ? ($opt['point'] ?? 0) : ($opt->point ?? 0);
                                    $isSelected = $userAns && strtolower(trim($userAns->answer)) === strtolower(trim($optAnsText));
                                  @endphp
                                <span class="rubric-badge-item {{ $isSelected ? 'selected' : '' }}">
                                    {{ $optAnsText }} ({{ $optPoints }} pts)
                                </span>
                            @endforeach
                        @else
                            <span style="color: #64748b; font-style: italic; font-size: 11px;">Tidak ada kriteria point.</span>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Actions Box -->
    <div style="margin-top: 20px;">
        @if($joinRequest->status == 'pending')
            <div class="action-decision-box">
                <a href="/admin/requests/{{ $joinRequest->_id }}/reject-form" class="btn-danger" style="text-decoration: none; display: flex; align-items: center; justify-content: center;">❌ Tolak</a>

                <form method="POST" action="/admin/requests/{{ $joinRequest->_id }}/approve" style="flex: 1; margin: 0;">
                    @csrf
                    <button class="btn-primary" onclick="return confirm('Apakah Anda yakin ingin MENYETUJUI pendaftar ini?')">✅ Terima</button>
                </form>
            </div>
        @elseif($joinRequest->status == 'approved')
            <div class="status-badge-banner status-badge-approved" style="background: rgba(22, 163, 74, 0.12); border-color: rgba(22, 163, 74, 0.25); color: #86efac;">
                ✅ Pendaftaran ini telah disetujui
            </div>
        @elseif($joinRequest->status == 'rejected')
            <div class="status-badge-banner status-badge-rejected" style="background: rgba(220, 38, 38, 0.12); border-color: rgba(220, 38, 38, 0.25); color: #fca5a5;">
                ❌ Pendaftaran ini telah ditolak oleh admin
            </div>
        @elseif($joinRequest->status == 'cancelled')
            <div class="status-badge-banner status-badge-cancelled" style="background: rgba(148, 163, 184, 0.12); border-color: rgba(148, 163, 184, 0.25); color: #cbd5e1;">
                🚫 Pendaftaran ini dibatalkan oleh pendaftar
            </div>
        @elseif($joinRequest->status == 'left')
            <div class="status-badge-banner" style="background: rgba(168, 85, 247, 0.12); border-color: rgba(168, 85, 247, 0.25); color: #d8b4fe;">
                🚪 Pendaftar telah keluar dari komunitas ini
            </div>
        @endif
    </div>
</div>
    </div>
</div>
</body>
</html>
