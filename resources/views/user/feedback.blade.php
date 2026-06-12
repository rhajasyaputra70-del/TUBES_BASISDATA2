<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beri Ulasan - ConnectVerse</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .rating-group {
            display: flex;
            justify-content: space-between;
            gap: 6px;
            margin-bottom: 14px;
        }

        .rating-group input[type="radio"] {
            display: none;
        }

        .rating-label {
            flex: 1;
            padding: 8px 4px;
            text-align: center;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 10px;
            color: #94a3b8;
            font-weight: 800;
            font-size: 13px;
            cursor: pointer;
            transition: 0.2s;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 2px;
        }

        .rating-label span.star {
            color: rgba(255,255,255,0.15);
            font-size: 14px;
            transition: 0.2s;
        }

        .rating-group input[type="radio"]:checked + .rating-label {
            background: linear-gradient(135deg, #2563eb, #0ea5e9);
            border-color: #38bdf8;
            color: white;
            box-shadow: 0 6px 15px rgba(37, 99, 235, 0.25);
            transform: translateY(-1px);
        }

        .rating-group input[type="radio"]:checked + .rating-label span.star {
            color: #fbbf24;
        }

        .rating-label:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #e2e8f0;
        }

        .community-context {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: var(--radius-btn);
            padding: 10px 14px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .community-context-name {
            font-weight: 800;
            font-size: 14px;
            color: #93c5fd;
        }

        .community-context-cat {
            font-size: 11px;
            color: #64748b;
            margin-top: 1px;
        }
    </style>
</head>
<body>
<div class="user-layout-wrapper">
    @include('partials.user-sidebar')
    <div class="user-content-area">
        <a href="/user/communities" class="back-btn-top">← Kembali</a>

<div class="form-center-container">

    <div class="form-card">
        <h1 class="form-title">Beri Ulasan & Rating</h1>
        <div class="form-subtitle">Bagikan pengalaman Anda di komunitas ini.</div>

        <div class="community-context">
            <span style="font-size: 22px;">🏘️</span>
            <div>
                <div class="community-context-name">{{ $community->name }}</div>
                <div class="community-context-cat">{{ $community->category }}</div>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert-error-compact" style="margin-bottom: 14px;">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="/user/communities/{{ $community->_id }}/feedback">
            @csrf

            <div class="form-group">
                <label class="form-label">Seberapa puas Anda dengan komunitas ini?</label>
                <div class="rating-group">
                    @for($score = 1; $score <= 5; $score++)
                        @php
                            $isChecked = $existingFeedback && $existingFeedback->rating == $score;
                            if (!$existingFeedback && $score == 5) {
                                $isChecked = true;
                            }
                        @endphp
                        <input type="radio" name="rating" id="rating-{{ $score }}" value="{{ $score }}" {{ $isChecked ? 'checked' : '' }}>
                        <label for="rating-{{ $score }}" class="rating-label">
                            <span>{{ $score }}</span>
                            <span class="star">★</span>
                        </label>
                    @endfor
                </div>
            </div>

            <div class="form-group">
                <label for="feedback_text" class="form-label">Feedback & Review Tertulis</label>
                <textarea
                    id="feedback_text"
                    name="feedback"
                    class="form-input"
                    placeholder="Tuliskan ulasan Anda secara objektif (kegiatan, mentoring, keaktifan anggota, dll)..."
                    required
                >{{ $existingFeedback ? $existingFeedback->feedback : old('feedback') }}</textarea>
            </div>

            <button type="submit" class="btn-primary" style="margin-top: 8px;">
                {{ $existingFeedback ? 'Perbarui Ulasan & Rating' : 'Kirim Ulasan & Rating' }}
            </button>
        </form>
    </div>

</div>
    </div>
</div>
</body>
</html>
