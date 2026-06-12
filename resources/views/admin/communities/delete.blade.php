<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Komunitas - ConnectVerse</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<div class="admin-layout-wrapper">
    @include('partials.admin-sidebar')

    <div class="admin-content-area">
        <a href="/admin/communities" class="back-link">← Kembali</a>

        <div class="page-container" style="max-width: 600px; margin: 0 auto; width: 100%; padding-top: 10px;">

            <div class="form-title" style="text-align: left; margin-bottom: 4px;">Hapus Komunitas</div>
            <div class="form-subtitle" style="text-align: left; margin-bottom: 16px; font-size: 13px;">Pastikan Anda benar-benar ingin menghapus komunitas berikut.</div>

            <div class="glass-card" style="padding: 16px 20px; margin-bottom: 16px;">
                <h2 style="font-size: 18px; color: #93c5fd; margin: 0 0 6px 0; font-weight: 800;">{{ $community->name }}</h2>
                <span class="category-badge-small" style="margin-bottom: 12px;">{{ $community->category }}</span>
                
                <div style="margin-bottom: 10px; margin-top: 8px;">
                    <strong style="color: #bfdbfe; font-size: 11px; text-transform: uppercase;">Deskripsi</strong>
                    <div style="color: #cbd5e1; font-size: 13px; margin-top: 2px;">{{ \Illuminate\Support\Str::limit($community->description, 120) }}</div>
                </div>

                <div style="margin-bottom: 10px;">
                    <strong style="color: #bfdbfe; font-size: 11px; text-transform: uppercase;">Tujuan Komunitas</strong>
                    <div style="color: #cbd5e1; font-size: 13px; margin-top: 2px;">{{ \Illuminate\Support\Str::limit($community->purpose, 120) }}</div>
                </div>

                <div style="display: flex; gap: 24px; margin-top: 12px; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 12px;">
                    <div>
                        <strong style="color: #bfdbfe; font-size: 11px; text-transform: uppercase;">Jumlah Persyaratan</strong>
                        <div style="font-size: 16px; font-weight: 700; color: #f8fafc;">{{ $requirementsCount }}</div>
                    </div>
                    <div>
                        <strong style="color: #bfdbfe; font-size: 11px; text-transform: uppercase;">Jumlah Pendaftar</strong>
                        <div style="font-size: 16px; font-weight: 700; color: #f8fafc;">{{ $requestsCount }}</div>
                    </div>
                </div>
            </div>

            <div class="reject-detail-box" style="margin-bottom: 16px; background: rgba(220, 38, 38, 0.08); border: 1px solid rgba(220, 38, 38, 0.20); border-radius: 12px; padding: 12px 16px;">
                <div class="reject-detail-title" style="font-weight: 800; font-size: 13px; color: #fca5a5; margin-bottom: 4px; display: flex; align-items: center; gap: 6px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                    Perhatian!
                </div>
                <div style="color: #fca5a5; font-size: 12px; line-height: 1.4;">
                    Data komunitas yang dihapus tidak dapat dikembalikan. Seluruh persyaratan dan data terkait komunitas ini juga akan terhapus.
                </div>
            </div>

            <div style="display: flex; gap: 12px;">
                <a href="/admin/communities" class="btn-secondary" style="flex: 1; padding: 8px;">Batal</a>
                <form method="POST" action="/admin/communities/{{ $community->_id }}" style="flex: 1;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger" style="width: 100%; padding: 8px;">Hapus Komunitas</button>
                </form>
            </div>

        </div>
    </div>
</div>

</body>
</html>
