<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Persyaratan - ConnectVerse</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .btn-add-opt {
            padding: 7px 12px;
            border: 1px dashed rgba(255,255,255,0.25);
            background: rgba(255,255,255,0.06);
            color: #93c5fd;
            font-weight: 700;
            border-radius: 8px;
            cursor: pointer;
            margin-bottom: 14px;
            font-size: 11px;
            display: inline-block;
            transition: 0.2s;
        }

        .btn-add-opt:hover {
            background: rgba(255,255,255,0.12);
            color: white;
            border-color: rgba(255,255,255,0.4);
        }

        @media (max-width: 500px) {
            .btn-add-opt { width: 100%; text-align: center; }
        }
    </style>
</head>
<body>
<div class="admin-layout-wrapper">
    @include('partials.admin-sidebar')
    <div class="admin-content-area">
        <a href="{{ $selectedCommunity ? '/admin/requirements/community/' . urlencode($selectedCommunity) : '/admin/requirements' }}" class="back-btn-top">
    ← Kembali
</a>

<div class="form-center-container">

    <div class="form-page-header">
        <div class="form-title">Buat Persyaratan</div>
        <div class="form-subtitle">Buat pertanyaan seleksi baru untuk komunitas ConnectVerse.</div>
    </div>

    <div class="form-card">
        <form method="POST" action="/admin/requirements">
            @csrf

            <div class="form-group">
                <label class="form-label">Nama Komunitas</label>
                <select name="community_name" class="form-input" required>
                    <option value="" disabled {{ !$selectedCommunity ? 'selected' : '' }}>Pilih Komunitas...</option>
                    @foreach($communities as $community)
                        <option value="{{ $community->name }}" {{ $selectedCommunity == $community->name ? 'selected' : '' }}>{{ $community->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Pertanyaan</label>
                <input type="text" name="question" class="form-input" placeholder="Contoh: Mengapa Anda ingin bergabung dengan komunitas ini?" required>
            </div>

            <input type="hidden" name="type" value="radio">

            <div class="form-group">
                <label class="form-label">Pilihan Jawaban & Poin</label>
                <div id="options-container" style="margin-bottom: 8px;">
                    <!-- Dynamic option rows will be added here -->
                </div>

                <button type="button" class="btn-add-opt" onclick="addOptionRow()">
                    + Tambah Pilihan Jawaban
                </button>
            </div>

            <button type="submit" class="btn-primary">Buat Persyaratan</button>
            <a href="{{ $selectedCommunity ? '/admin/requirements/community/' . urlencode($selectedCommunity) : '/admin/requirements' }}" class="btn-cancel" style="margin-top: 8px;">Batal</a>
        </form>
    </div>

</div>

<script>
    const container = document.getElementById('options-container');

    function addOptionRow(answer = '', point = 0) {
        const row = document.createElement('div');
        row.style.display = 'flex';
        row.style.gap = '8px';
        row.style.marginBottom = '8px';
        row.className = 'option-row';

        row.innerHTML = `
            <input type="text" name="option_answer[]" class="form-input" value="${answer}" placeholder="Teks pilihan" required style="flex: 2; margin-bottom: 0;">
            <input type="number" name="option_point[]" class="form-input" value="${point}" placeholder="Poin" required min="0" style="flex: 1; margin-bottom: 0;">
            <button type="button" onclick="removeOptionRow(this)" style="background: rgba(220,38,38,0.15); border: 1px solid rgba(220,38,38,0.25); color: #fca5a5; padding: 8px; border-radius: 8px; cursor: pointer; font-weight: 800; font-size: 12px; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; transition: 0.2s;">🗑</button>
        `;
        container.appendChild(row);
    }

    function removeOptionRow(btn) {
        if (container.children.length > 1) {
            btn.parentElement.remove();
        } else {
            alert('Minimal harus memiliki 1 pilihan jawaban.');
        }
    }

    // Initialize with 2 empty rows
    addOptionRow('', 0);
    addOptionRow('', 0);
</script>
    </div>
</div>
</body>
</html>
