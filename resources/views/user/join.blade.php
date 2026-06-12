<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gabung Komunitas - ConnectVerse</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .field {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 12px;
        }

        .field:last-of-type {
            margin-bottom: 16px;
        }

        .options-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        /* ---- Radio Option Cards ---- */
        .option-item {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 600;
            font-size: 13px;
            color: #cbd5e1;
            cursor: pointer;
            padding: 10px 14px;
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 10px;
            transition: background 0.2s, border-color 0.2s, transform 0.15s, box-shadow 0.2s;
            position: relative;
            user-select: none;
        }

        /* Hide native radio */
        .option-item input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
            pointer-events: none;
        }

        /* Custom radio circle */
        .option-item .radio-dot {
            flex-shrink: 0;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            border: 2px solid rgba(148, 163, 184, 0.4);
            background: rgba(255,255,255,0.03);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
            position: relative;
        }

        /* Inner dot (hidden by default) */
        .option-item .radio-dot::after {
            content: '';
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #38bdf8;
            opacity: 0;
            transform: scale(0.3);
            transition: opacity 0.2s, transform 0.2s;
        }

        /* Hover state */
        .option-item:hover {
            background: rgba(56, 189, 248, 0.06);
            border-color: rgba(56, 189, 248, 0.3);
            color: #e2e8f0;
            transform: translateY(-1px);
        }

        .option-item:hover .radio-dot {
            border-color: rgba(56, 189, 248, 0.6);
        }

        /* Active (press) state */
        .option-item:active {
            transform: translateY(0px);
        }

        /* Selected state — triggered via JS class */
        .option-item.selected {
            background: rgba(37, 99, 235, 0.15);
            border-color: rgba(56, 189, 248, 0.55);
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.12), 0 4px 16px rgba(37, 99, 235, 0.18);
            color: #f0f9ff;
            transform: translateY(-1px);
        }

        .option-item.selected .radio-dot {
            border-color: #38bdf8;
            background: rgba(56, 189, 248, 0.12);
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.18), 0 0 10px rgba(56, 189, 248, 0.3);
        }

        .option-item.selected .radio-dot::after {
            opacity: 1;
            transform: scale(1);
        }

        .empty-hint {
            color: #64748b;
            font-style: italic;
            font-size: 11px;
            margin: 0;
        }

        @media (max-width: 500px) {
            .field { padding: 10px; }
        }
    </style>
</head>
<body>
<div class="user-layout-wrapper">
    @include('partials.user-sidebar')
    <div class="user-content-area">
        <a href="/user/communities" class="back-btn-top">← Kembali</a>

<div class="form-center-container">

    <div class="form-page-header">
        <div class="form-title">Daftar {{ $community->name }}</div>
        <div class="form-subtitle">Isi persyaratan berikut. Hasil akan direview oleh admin.</div>
    </div>

    <form method="POST" action="/user/join/{{ $community->_id }}" class="form-card">
        @csrf

        @foreach($requirements as $requirement)
            <div class="field">
                <label class="form-label" style="margin-bottom: 8px;">{{ $requirement->question }}</label>

                @if(is_array($requirement->options) && count($requirement->options) > 0)
                    <div class="options-list">
                        @foreach($requirement->options as $opt)
                            @php
                                $optAnswer = is_array($opt) ? ($opt['answer'] ?? '') : ($opt->answer ?? '');
                            @endphp
                            <label class="option-item" onclick="selectOption(this)">
                                <input type="radio" name="answer_{{ $requirement->_id }}" value="{{ $optAnswer }}" required>
                                <span class="radio-dot"></span>
                                <span class="option-text">{{ $optAnswer }}</span>
                            </label>
                        @endforeach
                    </div>
                @else
                    <p class="empty-hint">Belum ada pilihan jawaban untuk pertanyaan ini.</p>
                @endif
            </div>
        @endforeach

        <button type="submit" class="btn-primary">Kirim Pendaftaran</button>
    </form>

</div>

<script>
    function selectOption(clickedLabel) {
        // Find all option-items in the same options-list group
        const group = clickedLabel.closest('.options-list');
        if (!group) return;
        group.querySelectorAll('.option-item').forEach(function(lbl) {
            lbl.classList.remove('selected');
        });
        clickedLabel.classList.add('selected');
    }

    // On page load, mark any already-checked (e.g. after validation fail)
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.option-item input[type="radio"]').forEach(function(radio) {
            if (radio.checked) {
                radio.closest('.option-item').classList.add('selected');
            }
        });
    });
</script>
    </div>
</div>
</body>
</html>