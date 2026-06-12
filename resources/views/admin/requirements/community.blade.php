<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Persyaratan {{ $communityName }} - ConnectVerse</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Page-specific styles only */
        .community-info {
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: var(--radius-card);
            padding: 16px 20px;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .community-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.2), rgba(14, 165, 233, 0.15));
            border: 1px solid rgba(59, 130, 246, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .community-meta h2 {
            margin: 0 0 4px 0;
            font-size: 16px;
            font-weight: 800;
            color: #e2e8f0;
        }

        .stats {
            margin-left: auto;
            text-align: center;
        }

        .stats .num {
            font-size: 22px;
            font-weight: 900;
            color: #60a5fa;
        }

        .stats .label {
            font-size: 10px;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }

        .q-text {
            color: #e2e8f0;
            font-weight: 600;
            max-width: 280px;
            line-height: 1.5;
        }

        .options-list {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .opt-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            color: #cbd5e1;
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.06);
            padding: 3px 9px;
            border-radius: 5px;
        }

        .opt-point {
            color: #38bdf8;
            font-weight: 800;
            font-size: 10px;
        }

        .max-point-badge {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 6px;
            background: rgba(59, 130, 246, 0.15);
            border: 1px solid rgba(59, 130, 246, 0.25);
            color: #60a5fa;
            font-weight: 800;
            font-size: 12px;
        }

        .type-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 5px;
            background: rgba(139, 92, 246, 0.14);
            border: 1px solid rgba(139, 92, 246, 0.25);
            color: #c4b5fd;
            font-weight: 700;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .action-btns {
            display: flex;
            gap: 6px;
        }

        .btn-sm {
            padding: 5px 12px;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            font-size: 11px;
            transition: 0.2s;
            border: none;
        }

        .btn-edit {
            background: rgba(59, 130, 246, 0.14);
            border: 1px solid rgba(59, 130, 246, 0.28);
            color: #93c5fd;
        }

        .btn-edit:hover {
            background: rgba(59, 130, 246, 0.30);
            color: white;
        }

        .btn-delete {
            background: rgba(220, 38, 38, 0.12);
            border: 1px solid rgba(220, 38, 38, 0.25);
            color: #fca5a5;
        }

        .btn-delete:hover {
            background: rgba(220, 38, 38, 0.35);
            color: white;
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
            <h1 class="title-main">Persyaratan Komunitas</h1>
            <div class="subtitle-main">Kelola semua persyaratan untuk <strong style="color:#bfdbfe;">{{ $communityName }}</strong></div>
        </div>
        <div style="display:flex; gap:10px; align-items:center;">
            <a href="/admin/requirements" class="btn-secondary" style="width: auto; padding: 10px 18px; font-size: 13px;">← Semua Komunitas</a>
            <a href="/admin/requirements/create?community={{ urlencode($communityName) }}" class="btn-primary" style="width: auto; padding: 10px 18px; font-size: 13px;">+ Tambah Persyaratan</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-success-compact">{{ session('success') }}</div>
    @endif

    <div class="community-info">
        <div class="community-icon">🏘️</div>
        <div class="community-meta">
            <h2>{{ $community->name }}</h2>
            @if($community->category)
                <span class="category-badge-sm">{{ $community->category }}</span>
            @endif
        </div>
        <div class="stats">
            <div class="num">{{ $requirements->count() }}</div>
            <div class="label">Total Persyaratan</div>
        </div>
    </div>

    <div class="table-container-compact">
        @if($requirements->count() > 0)
            <table class="table-compact">
                <thead>
                    <tr>
                        <th style="width: 40px;">#</th>
                        <th>Pertanyaan</th>
                        <th>Pilihan Jawaban & Poin</th>
                        <th style="width: 90px;">Max Point</th>
                        <th style="width: 80px;">Tipe</th>
                        <th style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($requirements as $index => $req)
                        @php
                            $maxPoint = 0;
                            $opts = is_array($req->options) ? $req->options : [];
                            foreach ($opts as $opt) {
                                $pt = is_array($opt) ? ($opt['point'] ?? 0) : ($opt->point ?? 0);
                                if ($pt > $maxPoint) $maxPoint = $pt;
                            }
                        @endphp
                        <tr>
                            <td style="color: #64748b; font-weight: 700; font-size: 12px;">{{ $index + 1 }}</td>
                            <td class="q-text">{{ $req->question }}</td>
                            <td>
                                <div class="options-list">
                                    @if(count($opts) > 0)
                                        @foreach($opts as $opt)
                                            @php
                                                $ansTxt = is_array($opt) ? ($opt['answer'] ?? '') : ($opt->answer ?? '');
                                                $ansPt = is_array($opt) ? ($opt['point'] ?? 0) : ($opt->point ?? 0);
                                            @endphp
                                            <div class="opt-item">
                                                <span>{{ $ansTxt }}</span>
                                                <span class="opt-point">({{ $ansPt }})</span>
                                            </div>
                                        @endforeach
                                    @else
                                        <span style="color: #64748b; font-style: italic; font-size: 11px;">Tidak ada opsi</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="max-point-badge">{{ $maxPoint }}</span>
                            </td>
                            <td>
                                <span class="type-badge">{{ $req->type ?? 'radio' }}</span>
                            </td>
                            <td>
                                <div class="action-btns">
                                    <a href="/admin/requirements/{{ $req->_id }}/edit" class="btn-sm btn-edit">✏️ Ubah</a>

                                    <form method="POST" action="/admin/requirements/{{ $req->_id }}" onsubmit="return confirm('Hapus requirement ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn-sm btn-delete" type="submit">🗑️</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty-state">
                <span>📝</span>
                Belum ada requirement untuk komunitas ini.<br>
                <a href="/admin/requirements/create?community={{ urlencode($communityName) }}" style="color: #60a5fa; font-weight: 700; margin-top: 6px; display: inline-block;">+ Tambah Requirement Pertama</a>
            </div>
        @endif
    </div>

</div>
    </div>
</div>
</body>
</html>
