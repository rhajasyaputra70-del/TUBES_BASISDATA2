<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Komunitas - ConnectVerse</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="admin-layout-wrapper">
    @include('partials.admin-sidebar')
    <div class="admin-content-area">
        <a href="/admin/communities" class="back-link">← Kembali</a>

<div class="form-center-container">

    <div class="form-page-header">
        <div class="form-title">Buat Komunitas</div>
        <div class="form-subtitle">Buat komunitas baru untuk platform seleksi ConnectVerse.</div>
    </div>

    <div class="form-card">
        <div class="form-card-title">Detail Komunitas Baru</div>

        <form method="POST" action="/admin/communities">
            @csrf

            <div class="form-group">
                <label>Nama Komunitas</label>
                <input type="text" name="name" placeholder="Contoh: Pilates, Mobile Legend Dev, Photography" required>
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <input type="text" name="category" placeholder="Contoh: Sport, Gaming, Art, Technology" required>
            </div>

            <div class="form-group">
                <label>Deskripsi Komunitas</label>
                <textarea name="description" placeholder="Jelaskan secara singkat mengenai komunitas ini..." required></textarea>
            </div>

            <div class="form-group">
                <label>Tujuan Komunitas</label>
                <textarea name="purpose" placeholder="Sebutkan tujuan utama dibentuknya komunitas ini..." required></textarea>
            </div>

            <button type="submit" class="btn-primary">Buat Komunitas</button>
            <a href="/admin/communities" class="btn-cancel" style="display: block; margin-top: 8px;">Batal</a>
        </form>
    </div>

</div>
    </div>
</div>
</body>
</html>
