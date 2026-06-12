<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tolak Pengajuan - Panel Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }

        .reject-card {
            width: 100%;
            max-width: 460px;
            padding: 24px;
        }

        .applicant-summary {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: var(--radius-btn);
            padding: 12px;
            margin-bottom: 16px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .summary-item {
            display: flex;
            flex-direction: column;
        }

        .summary-lbl {
            font-size: 9px;
            color: #94a3b8;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }

        .summary-val {
            font-size: 13px;
            font-weight: 700;
            color: #cbd5e1;
            word-break: break-all;
        }

        .alert-error {
            background: rgba(220, 38, 38, 0.15);
            border: 1px solid rgba(220, 38, 38, 0.3);
            padding: 10px 12px;
            border-radius: var(--radius-btn);
            color: #fca5a5;
            margin-bottom: 12px;
            font-weight: 700;
            font-size: 12px;
        }
    </style>
</head>
<body>
<div class="admin-layout-wrapper">
    @include('partials.admin-sidebar')
    <div class="admin-content-area">
        <a href="/admin/requests/{{ $joinRequest->_id }}" class="back-btn-top">
    ← Kembali
</a>

<div class="form-container">

    <div class="reject-card glass-card">
        <h1 class="form-title" style="background: linear-gradient(to right, #f87171, #ef4444, #dc2626); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Tolak Pengajuan Masuk</h1>
        <div class="form-subtitle">Berikan alasan mengapa pendaftaran ditolak.</div>

        <div class="applicant-summary">
            <div class="summary-item">
                <span class="summary-lbl">Nama User</span>
                <span class="summary-val">{{ $user->name ?? 'Guest User' }}</span>
            </div>
            <div class="summary-item">
                <span class="summary-lbl">Email</span>
                <span class="summary-val">{{ $joinRequest->user_email }}</span>
            </div>
            <div class="summary-item">
                <span class="summary-lbl">Komunitas</span>
                <span class="summary-val" style="color: #60a5fa;">{{ $joinRequest->community_name }}</span>
            </div>
            <div class="summary-item">
                <span class="summary-lbl">Total Skor</span>
                <span class="summary-val" style="color: #38bdf8;">{{ $joinRequest->total_point }} Pts</span>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="/admin/requests/{{ $joinRequest->_id }}/reject">
            @csrf

            <div class="form-group">
                <label for="reject_reason">Alasan Penolakan <span style="color:#f87171;">*</span></label>
                <textarea
                    id="reject_reason"
                    name="reject_reason"
                    placeholder="Tuliskan alasan penolakan... (minimal 3 karakter)"
                    required
                >{{ old('reject_reason') }}</textarea>
            </div>

            <button type="submit" class="btn-danger" style="margin-bottom: 8px;">Tolak Pengajuan</button>
            <a href="/admin/requests/{{ $joinRequest->_id }}" class="btn-cancel" style="display: block;">Batal</a>
        </form>
    </div>

</div>
    </div>
</div>
</body>
</html>

