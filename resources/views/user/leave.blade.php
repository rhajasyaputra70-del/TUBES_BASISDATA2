<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keluar Komunitas - ConnectVerse</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .leave-header-icon {
            width: 48px;
            height: 48px;
            border-radius: 13px;
            background: rgba(220, 38, 38, 0.18);
            border: 1px solid rgba(220, 38, 38, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
            font-size: 22px;
        }

        .community-badge {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(59, 130, 246, 0.08);
            border: 1px solid rgba(59, 130, 246, 0.18);
            border-radius: var(--radius-btn);
            padding: 10px 14px;
            margin-bottom: 14px;
        }

        .community-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3b82f6, #0ea5e9);
            flex-shrink: 0;
            box-shadow: 0 0 6px rgba(59, 130, 246, 0.5);
        }

        .community-badge-label {
            font-size: 9px;
            color: #64748b;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }

        .community-badge-name {
            font-size: 14px;
            font-weight: 900;
            color: #93c5fd;
        }

        .warning-box {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            background: rgba(234, 179, 8, 0.08);
            border: 1px solid rgba(234, 179, 8, 0.2);
            border-radius: var(--radius-btn);
            padding: 10px 13px;
            margin-bottom: 16px;
            font-size: 12px;
            color: #fde68a;
            line-height: 1.5;
        }

        .error-msg {
            font-size: 11px;
            color: #fca5a5;
            margin-top: 4px;
            font-weight: 700;
        }
    </style>
</head>
<body>
<div class="user-layout-wrapper">
    @include('partials.user-sidebar')
    <div class="user-content-area">
        <a href="/user/my-requests" class="back-btn-top">← Kembali</a>

<div class="form-center-container">

    <div class="form-card">
        <div class="leave-header-icon">🚪</div>

        <h1 class="form-title" style="text-align: left; background: linear-gradient(to right, #f8fafc, #93c5fd, #38bdf8); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 4px;">
            Keluar dari Komunitas
        </h1>
        <p class="form-subtitle" style="text-align: left; margin-bottom: 16px;">
            Tindakan ini tidak dapat dibatalkan. Anda akan kehilangan status keanggotaan di komunitas ini.
        </p>

        <div class="community-badge">
            <div class="community-dot"></div>
            <div>
                <div class="community-badge-label">Komunitas yang ditinggalkan</div>
                <div class="community-badge-name">{{ $joinRequest->community_name }}</div>
            </div>
        </div>

        <div class="warning-box">
            <span style="font-size: 15px; flex-shrink: 0;">⚠️</span>
            <span>
                Jika Anda keluar, status pendaftaran akan berubah menjadi <strong>Keluar</strong>.
                Untuk bergabung kembali, Anda perlu mendaftar ulang dan menunggu persetujuan admin.
            </span>
        </div>

        @if($errors->any())
            <div class="alert-error-compact" style="margin-bottom: 14px;">
                {{ $errors->first('leave_reason') }}
            </div>
        @endif

        <form method="POST" action="/user/leave/{{ $joinRequest->_id }}">
            @csrf

            <div class="form-group">
                <label for="leave_reason" class="form-label">Alasan Keluar <span style="color:#f87171;">*</span></label>
                <textarea
                    id="leave_reason"
                    name="leave_reason"
                    class="form-input"
                    placeholder="Tuliskan alasan Anda keluar dari komunitas ini... (minimal 5 karakter)"
                    required
                >{{ old('leave_reason') }}</textarea>
                @error('leave_reason')
                    <div class="error-msg">{{ $message }}</div>
                @enderror
            </div>

            <button
                type="submit"
                class="btn-danger"
                onclick="return confirm('Apakah Anda yakin ingin keluar dari komunitas {{ $joinRequest->community_name }}?')"
                style="margin-bottom: 8px;"
            >
                🚪 Konfirmasi Keluar
            </button>
            <a href="/user/my-requests" class="btn-cancel">Batal</a>
        </form>
    </div>

</div>
    </div>
</div>
</body>
</html>
