<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Community</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body{
            margin:0;
            padding:40px;
            font-family:Arial, Helvetica, sans-serif;
            min-height:100vh;
            background:linear-gradient(135deg,#020617,#0f172a,#1e3a8a);
            color:white;
        }

        .back{
            color:#93c5fd;
            text-decoration:none;
            font-weight:800;
        }

        .title{
            font-size:52px;
            font-weight:900;
            margin-top:20px;
            margin-bottom:10px;
        }

        .subtitle{
            color:#bfdbfe;
            margin-bottom:35px;
            font-size:18px;
        }

        .form-box{
            max-width:850px;
            padding:35px;
            border-radius:30px;
            background:rgba(255,255,255,.10);
            backdrop-filter:blur(18px);
            border:1px solid rgba(255,255,255,.14);
            box-shadow:0 25px 60px rgba(0,0,0,.30);
        }

        .field{
            margin-bottom:25px;
        }

        label{
            display:block;
            margin-bottom:10px;
            font-size:18px;
            font-weight:800;
            color:#dbeafe;
        }

        input,
        textarea,
        select{
            width:100%;
            padding:16px;
            border:none;
            border-radius:16px;
            font-size:15px;
            outline:none;
            color:#111827;
            box-sizing:border-box;
        }

        textarea{
            min-height:130px;
            resize:none;
        }

        button{
            padding:16px 28px;
            border:none;
            border-radius:16px;
            background:linear-gradient(135deg,#2563eb,#0ea5e9);
            color:white;
            font-weight:900;
            cursor:pointer;
            box-shadow:0 15px 35px rgba(37,99,235,.35);
        }
    </style>
</head>
<body>

<a href="/user/communities" class="back">
    ← Back to Communities
</a>

<div class="title">
    Join {{ $community->name }}
</div>

<div class="subtitle">
    Isi persyaratan komunitas ini. Hasil akan direview oleh admin.
</div>

<form method="POST" action="/user/join/{{ $community->_id }}" class="form-box">

    @csrf

    @foreach($requirements as $requirement)

        <div class="field">

            <label>
                {{ $requirement->question }}
            </label>

            @if($requirement->type == 'textarea')

                <textarea
                    name="answer_{{ $requirement->_id }}"
                    required
                ></textarea>

            @elseif($requirement->type == 'radio')

                <select
                    name="answer_{{ $requirement->_id }}"
                    required
                >
                    <option value="">Pilih Jawaban</option>
                    <option value="Ya">Ya</option>
                    <option value="Tidak">Tidak</option>
                </select>

            @else

                <input
                    type="text"
                    name="answer_{{ $requirement->_id }}"
                    required
                >

            @endif

        </div>

    @endforeach

    <button type="submit">
        Submit Join Request
    </button>

</form>

</body>
</html>