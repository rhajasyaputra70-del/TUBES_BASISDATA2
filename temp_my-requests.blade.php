<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Requests</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body{
            margin:0;
            font-family:Arial;
            min-height:100vh;
            background:
                radial-gradient(circle at top left, rgba(59,130,246,0.3), transparent 35%),
                #020617;
            color:white;
            padding:40px;
        }

        .top{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:35px;
        }

        .title{
            font-size:42px;
            font-weight:900;
        }

        .back{
            color:#93c5fd;
            text-decoration:none;
        }

        .card{
            padding:28px;
            border-radius:28px;
            background:rgba(255,255,255,0.08);
            backdrop-filter:blur(18px);
            border:1px solid rgba(255,255,255,0.1);
            margin-bottom:20px;
        }

        .community{
            font-size:28px;
            font-weight:900;
            color:#93c5fd;
        }

        .point{
            margin-top:10px;
            font-size:22px;
            color:#38bdf8;
            font-weight:900;
        }

        .status{
            display:inline-block;
            margin-top:14px;
            padding:10px 18px;
            border-radius:999px;
            font-weight:900;
        }

        .approved{
            background:#16a34a;
            color:white;
        }

        .rejected{
            background:#dc2626;
            color:white;
        }

        .pending{
            background:#eab308;
            color:#111827;
        }

        .empty{
            padding:45px;
            border-radius:28px;
            background:rgba(255,255,255,0.08);
            color:#bfdbfe;
        }
    </style>
</head>
<body>

<div class="top">
    <div>
        <div class="title">My Requests</div>
        <p style="color:#bfdbfe;">Pantau status pendaftaran komunitas kamu.</p>
    </div>

    <a href="/user/dashboard" class="back">← Dashboard</a>
</div>

@forelse($requests as $request)

    <div class="card">
        <div class="community">
            {{ $request->community_name }}
        </div>

        

        @if($request->status == 'approved')
            <div class="status approved">Approved</div>
        @elseif($request->status == 'rejected')
            <div class="status rejected">Rejected</div>
        @else
            <div class="status pending">Pending</div>
        @endif
    </div>

@empty

    <div class="empty">
        Kamu belum mengajukan pendaftaran komunitas.
    </div>

@endforelse

</body>
</html>