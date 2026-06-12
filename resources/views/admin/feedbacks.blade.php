<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ulasan Pengguna - ConnectVerse</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .section-title-compact {
            font-size: 16px;
            font-weight: 800;
            color: #93c5fd;
            margin: 24px 0 14px;
            border-left: 4px solid #2563eb;
            padding-left: 10px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 12px;
        }

        .summary-card {
            padding: 16px;
        }

        .comm-name-text {
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 4px;
            color: #f8fafc;
        }

        .rating-box {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 8px;
        }

        .stars-gold {
            color: #fbbf24;
            font-size: 14px;
        }

        .rating-num {
            font-size: 20px;
            font-weight: 900;
            color: #38bdf8;
        }

        .feedback-count {
            margin-top: 6px;
            color: #94a3b8;
            font-size: 12px;
        }

        .user-email-text {
            font-weight: 700;
            color: #60a5fa;
            font-size: 13px;
        }

        .rating-badge-item {
            display: inline-flex;
            align-items: center;
            background: rgba(251, 191, 36, 0.12);
            border: 1px solid rgba(251, 191, 36, 0.25);
            color: #fbbf24;
            padding: 3px 8px;
            border-radius: 6px;
            font-weight: 800;
            font-size: 11px;
        }

        .feedback-text {
            line-height: 1.5;
            color: #cbd5e1;
            font-style: italic;
            font-size: 13px;
        }

        .feedback-date {
            color: #64748b;
            font-size: 12px;
        }

        .empty-state {
            padding: 32px;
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
            <h1 class="title-main">Ulasan & Rating Pengguna</h1>
            <div class="subtitle-main">Tinjauan feedback dan rating rata-rata dari seluruh anggota komunitas.</div>
        </div>

        <a href="/admin/dashboard" class="btn-secondary" style="width: auto; padding: 10px 18px; font-size: 13px;">← Kembali</a>
    </div>

    <div class="section-title-compact">Ringkasan Rating Komunitas</div>
    <div class="summary-grid">
        @forelse($communityStats as $stat)
            <div class="summary-card glass-card">
                <div class="comm-name-text">{{ $stat['name'] }}</div>
                <span class="category-badge-small" style="margin-bottom: 8px;">{{ $stat['category'] }}</span>
                
                <div class="rating-box">
                    <span class="rating-num">{{ $stat['avg_rating'] }}</span>
                    <div class="stars-gold">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= round($stat['avg_rating']))
                                ★
                            @else
                                ☆
                            @endif
                        @endfor
                    </div>
                </div>
                
                <div class="feedback-count">
                    {{ $stat['feedback_count'] }} Feedback
                </div>
            </div>
        @empty
            <div style="grid-column:1/-1; padding:24px; text-align:center; color:#bfdbfe; font-size: 13px;">
                Belum ada data komunitas untuk dinilai.
            </div>
        @endforelse
    </div>

    <div class="section-title-compact">Daftar Ulasan Pengguna</div>
    <div class="table-container-compact">
        @if(count($feedbacks) > 0)
            <table class="table-compact">
                <thead>
                    <tr>
                        <th style="width: 25%;">User</th>
                        <th style="width: 20%;">Komunitas</th>
                        <th style="width: 15%; text-align: center;">Rating</th>
                        <th style="width: 30%;">Feedback</th>
                        <th style="width: 10%;">Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($feedbacks as $feedback)
                        <tr>
                            <td class="user-email-text">{{ $feedback->user_email }}</td>
                            <td style="font-weight:700; color: #f8fafc;">{{ $feedback->community_name }}</td>
                            <td style="text-align: center;">
                                <div class="rating-badge-item">
                                    ⭐ {{ $feedback->rating }} / 5
                                </div>
                            </td>
                            <td class="feedback-text">
                                "{{ $feedback->feedback }}"
                            </td>
                            <td class="feedback-date">
                                {{ $feedback->created_at }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty-state">
                Belum ada feedback yang dikirimkan oleh pengguna saat ini.
            </div>
        @endif
    </div>

</div>
    </div>
</div>
</body>
</html>

