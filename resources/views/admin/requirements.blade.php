<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Persyaratan - ConnectVerse</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .req-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 22px;
        }

        .req-list-item {
            display: grid;
            grid-template-columns: 1.6fr 0.45fr 0.8fr;
            align-items: center;
            gap: 18px;
            padding: 18px 22px;
            border-radius: 18px;
            background: rgba(15, 23, 42, 0.48);
            backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 14px 34px rgba(0,0,0,0.18);
            transition: 0.25s ease;
        }

        .req-list-item:hover {
            transform: translateY(-2px);
            border-color: rgba(147, 197, 253, 0.22);
            box-shadow: 0 18px 44px rgba(37, 99, 235, 0.16);
        }

        .community-info h2 {
            font-size: 20px;
            color: #93c5fd;
            margin: 0 0 8px 0;
            font-weight: 900;
        }

        .category-badge-sm {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 9px;
            background: rgba(59, 130, 246, 0.18);
            border: 1px solid rgba(59, 130, 246, 0.28);
            color: #bfdbfe;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .req-count {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .req-count .num {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: linear-gradient(135deg, rgba(59,130,246,.25), rgba(14,165,233,.16));
            border: 1px solid rgba(59,130,246,.32);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #60a5fa;
            font-size: 22px;
            font-weight: 900;
        }

        .req-count .label {
            font-size: 12px;
            color: #94a3b8;
            font-weight: 800;
            text-transform: uppercase;
        }

        .req-actions {
            display: flex;
            gap: 10px;
        }

        .req-actions a {
            flex: 1;
            text-align: center;
            padding: 11px 14px;
            border-radius: 12px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 900;
            transition: .25s;
            border: 1px solid transparent;
        }

        .btn-lihat {
            background: rgba(59, 130, 246, 0.14);
            border-color: rgba(59, 130, 246, 0.32);
            color: #93c5fd;
        }

        .btn-lihat:hover {
            background: rgba(59, 130, 246, 0.28);
            color: white;
        }

        .btn-tambah {
            background: rgba(22, 163, 74, 0.12);
            border-color: rgba(22, 163, 74, 0.30);
            color: #86efac;
        }

        .btn-tambah:hover {
            background: rgba(22, 163, 74, 0.26);
            color: white;
        }

        @media (max-width: 900px) {
            .req-list-item {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .req-count {
                justify-content: flex-start;
            }

            .req-actions {
                width: 100%;
            }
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
            <h1 class="title-main">Manajemen Persyaratan</h1>
            <div class="subtitle-main">Kelola pertanyaan seleksi dan sistem poin per komunitas.</div>
        </div>

        <div style="display:flex; gap:10px; align-items:center;">
            <a href="/admin/dashboard" class="btn-secondary" style="width:auto; padding:10px 18px; font-size:13px;">
                ← Kembali
            </a>

            <a href="/admin/requirements/create" class="btn-primary" style="width:auto; padding:10px 18px; font-size:13px;">
                + Buat Persyaratan
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-success-compact">
            {{ session('success') }}
        </div>
    @endif

    <div class="req-list">

        @forelse($communities as $community)

            @php
                $count = $requirementCounts[$community->name] ?? 0;
            @endphp

            <div class="req-list-item">

                <div class="community-info">
                    <h2>{{ $community->name }}</h2>

                    @if($community->category)
                        <span class="category-badge-sm">
                            {{ $community->category }}
                        </span>
                    @endif
                </div>

                <div class="req-count">
                    <div class="num">
                        {{ $count }}
                    </div>
                    <div class="label">
                        Persyaratan
                    </div>
                </div>

                <div class="req-actions">
                    <a href="/admin/requirements/community/{{ urlencode($community->name) }}" class="btn-lihat">
                        📋 Lihat
                    </a>

                    <a href="/admin/requirements/create?community={{ urlencode($community->name) }}" class="btn-tambah">
                        + Tambah
                    </a>
                </div>

            </div>

        @empty

            <div class="empty-state">
                <span>📭</span>
                Belum ada komunitas. Buat komunitas terlebih dahulu sebelum menambahkan persyaratan.
            </div>

        @endforelse

    </div>

</div>
    </div>
</div>
</body>
</html>