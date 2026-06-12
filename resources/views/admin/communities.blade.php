<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Komunitas - ConnectVerse</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .communities-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 16px;
        }

        .community-card-item {
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .community-card-item h2 {
            font-size: 18px;
            color: #93c5fd;
            margin: 0 0 4px 0;
            font-weight: 800;
        }

        .community-desc {
            color: var(--color-text-blue-light);
            line-height: 1.5;
            font-size: 13px;
            margin-bottom: 16px;
            flex-grow: 1;
        }

        .btn-row-card {
            display: flex;
            gap: 8px;
            margin-top: 12px;
        }

        .btn-row-card a, .btn-row-card button {
            padding: 8px 12px;
            font-size: 12px;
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
            <h1 class="title-main">Manajemen Komunitas</h1>
            <div class="subtitle-main">Buat, update, dan hapus komunitas ConnectVerse.</div>
        </div>

        <div style="display: flex; gap: 12px; align-items: center;">
            <a href="/admin/dashboard" class="btn-secondary" style="width: auto; padding: 10px 18px; font-size: 13px;">← Kembali</a>
            <a href="/admin/communities/create" class="btn-primary" style="width: auto; padding: 10px 18px; font-size: 13px;">+ Buat Komunitas</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-success-compact">
            {{ session('success') }}
        </div>
    @endif

    <div class="communities-grid">
        @forelse($communities as $community)
            <div class="community-card-item glass-card">
                <div>
                    <h2>{{ $community->name }}</h2>
                    <span class="category-badge-small" style="margin-bottom: 12px;">{{ $community->category }}</span>
                    <div class="community-desc">{{ $community->description }}</div>
                </div>

                <div class="btn-row-card">
                    <a href="/admin/communities/{{ $community->_id }}/edit" class="btn-secondary">Ubah Detail</a>

                    <a href="/admin/communities/{{ $community->_id }}/delete" class="btn-danger" style="flex: 1;">Hapus</a>
                </div>
            </div>
        @empty
            <div style="grid-column: 1/-1; padding: 32px; text-align: center; border-radius: var(--radius-card); background: var(--glass-bg); color: var(--color-text-muted); font-size: 14px;">
                Belum ada komunitas. Silakan buat komunitas baru dengan tombol di atas.
            </div>
        @endforelse
    </div>

</div>

</div>
</body>
</html>