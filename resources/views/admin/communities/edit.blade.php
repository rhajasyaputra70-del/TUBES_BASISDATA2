<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Komunitas - ConnectVerse</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="admin-layout-wrapper">
    @include('partials.admin-sidebar')
    <div class="admin-content-area">
        <a href="/admin/communities" class="back-link">← Kembali</a>

<div class="form-center-container">

    <div class="form-page-header">
        <div class="form-title">Ubah Komunitas</div>
        <div class="form-subtitle">Ubah informasi komunitas seleksi ConnectVerse Anda.</div>
    </div>

    <div class="form-card">
        <div class="form-card-title">Modifikasi Detail Komunitas</div>

        <form method="POST" action="/admin/communities/{{ $community->_id }}/update">
            @csrf

            <div class="form-group">
                <label>Nama Komunitas</label>
                <input type="text" name="name" value="{{ $community->name }}" required>
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <input type="text" name="category" value="{{ $community->category }}" required>
            </div>

            <div class="form-group">
                <label>Deskripsi Komunitas</label>
                <textarea name="description" required>{{ $community->description }}</textarea>
            </div>

            <div class="form-group">
                <label>Tujuan Komunitas</label>
                <textarea name="purpose" required>{{ $community->purpose ?? '' }}</textarea>
            </div>

            <button type="submit" class="btn-primary">Simpan Perubahan</button>
            <a href="/admin/communities" class="btn-cancel" style="display: block; margin-top: 8px;">Batal</a>
        </form>
    </div>

</div>
    </div>
</div>
</body>
</html>
