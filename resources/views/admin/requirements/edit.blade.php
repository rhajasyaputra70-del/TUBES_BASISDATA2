<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Persyaratan - ConnectVerse</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
"        * { box-sizing: border-box; margin: 0; padding: 0; }\n\n        body {\n            margin: 0;\n            font-family: Arial, Helvetica, sans-serif;\n            min-height: 100vh;\n            background:\n                radial-gradient(circle at top left, rgba(59,130,246,0.3), transparent 35%),\n                radial-gradient(circle at bottom right, rgba(14,165,233,0.2), transparent 35%),\n                linear-gradient(135deg, #020617, #0f172a, #1e3a8a);\n            color: white;\n            padding: 20px;\n            display: flex;\n            align-items: center;\n            justify-content: center;\n            position: relative;\n        }\n\n        .back {\n            position: absolute;\n            top: 24px;\n            left: 24px;\n            color: #93c5fd;\n            text-decoration: none;\n            font-weight: 800;\n            font-size: 13px;\n            transition: 0.3s;\n            display: inline-flex;\n            align-items: center;\n            gap: 6px;\n        }\n\n        .back:hover {\n            color: #38bdf8;\n            transform: translateX(-4px);\n        }\n\n        .container {\n            width: 100%;\n            max-width: 520px;\n            display: flex;\n            flex-direction: column;\n            gap: 12px;\n        }\n\n        .page-header {\n            text-align: center;\n        }\n\n        .title {\n            font-size: 22px;\n            font-weight: 900;\n            background: linear-gradient(to right, #93c5fd, #60a5fa, #38bdf8);\n            -webkit-background-clip: text;\n            -webkit-text-fill-color: transparent;\n            margin-bottom: 2px;\n        }\n\n        .subtitle {\n            color: #94a3b8;\n            font-size: 12px;\n        }\n\n        .form-box {\n            background: rgba(255, 255, 255, 0.07);\n            backdrop-filter: blur(20px);\n            border: 1px solid rgba(255, 255, 255, 0.10);\n            border-radius: 16px;\n            padding: 20px;\n            box-shadow: 
<truncated 3199 bytes>

        .btn-add-opt:hover {
            background: rgba(255,255,255,0.12);
            color: white;
            border-color: rgba(255,255,255,0.4);
        }

        @media (max-width: 500px) {
            body { padding: 16px; }
            .back { position: static; margin-bottom: 10px; }
            .title { font-size: 20px; }
            .form-box { padding: 16px; }
        }
    </style>
</head>
<body>
<div class="admin-layout-wrapper">
    @include('partials.admin-sidebar')
    <div class="admin-content-area">
        <a href="/admin/requirements/community/{{ urlencode($requirement->community_name) }}" class="back">
    ← Kembali
</a>

<div class="container">

    <div class="page-header">
        <div class="title">Ubah Persyaratan</div>
        <div class="subtitle">Ubah informasi pertanyaan seleksi komunitas Anda.</div>
    </div>

    <div class="form-box">
        <form method="POST" action="/admin/requirements/{{ $requirement->_id }}/update">
            @csrf

            <label>Nama Komunitas</label>
            <select name="community_name" required>
                @foreach($communities as $community)
                    <option value="{{ $community->name }}" {{ $community->name == $requirement->community_name ? 'selected' : '' }}>
                        {{ $community->name }}
                    </option>
                @endforeach
            </select>

            <label>Pertanyaan</label>
            <input type="text" name="question" value="{{ $requirement->question }}" required>

            <input type="hidden" name="type" value="radio">

            <label>Pilihan Jawaban & Poin</label>
            <div id="options-container" style="margin-bottom: 8px;">
                <!-- Dynamic option rows will be added here -->
            </div>

            <button type="button" class="btn-add-opt" onclick="addOptionRow()">
                + Tambah Pilihan Jawaban
            </button>

            <button type="submit" class="btn-submit">Simpan Perubahan</button>
            <a href="/admin/requirements/community/{{ urlencode($requirement->community_name) }}" class="btn-cancel">Batal</a>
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
            <input type="text" name="option_answer[]" value="${answer.replace(/"/g, '&quot;')}" placeholder="Teks pilihan" required style="flex: 2; margin-bottom: 0; padding: 8px 10px; font-size: 13px; border-radius: 8px;">
            <input type="number" name="option_point[]" value="${point}" placeholder="Poin" required min="0" style="flex: 1; margin-bottom: 0; padding: 8px 10px; font-size: 13px; border-radius: 8px;">
            <button type="button" onclick="removeOptionRow(this)" style="background: rgba(220,38,38,0.15); border: 1px solid rgba(220,38,38,0.25); color: #fca5a5; padding: 8px; border-radius: 8px; cursor: pointer; font-weight: 800; font-size: 12px; width: 36px; flex-shrink: 0; box-sizing: border-box; text-align: center; transition: 0.2s;">🗑</button>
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

    // Populate existing options
    const existingOptions = @json($requirement->options ?? []);
    if (existingOptions && existingOptions.length > 0) {
        existingOptions.forEach(opt => {
            const answer = opt.answer || '';
            const point = opt.point || 0;
            addOptionRow(answer, point);
        });
    } else {
        // Fallback
        addOptionRow('', 0);
        addOptionRow('', 0);
    }
</script>
    </div>
</div>
</body>
</html>
