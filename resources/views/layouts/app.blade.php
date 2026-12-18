<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Pemesanan Tiket') | Rail Nusantara</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box}body{margin:0;background:#f4f6f9;color:#17283e;font-family:Inter,Arial,sans-serif}.topbar{height:68px;background:#fff;border-bottom:1px solid #e2e8f0}.nav{height:100%;max-width:1080px;margin:auto;padding:0 24px;display:flex;align-items:center;justify-content:space-between}.brand{color:#0f294a;text-decoration:none;font-size:17px;font-weight:700;display:flex;gap:10px;align-items:center}.mark{width:33px;height:33px;display:grid;place-items:center;border-radius:8px;background:#0f294a;color:#fff}.navlinks{display:flex;align-items:center;gap:18px}.navlinks a,.navlinks button{font:inherit;color:#334155;font-size:13px;text-decoration:none;background:none;border:0;cursor:pointer}.navlinks .active{color:#0f294a;font-weight:700}.container{max-width:1032px;margin:0 auto;padding:34px 24px 60px}.page-head{margin-bottom:20px}.page-head h1{font-size:24px;letter-spacing:-.04em;color:#0f294a;margin:0 0 6px}.page-head p{margin:0;color:#64748b;font-size:13px}.alert-success{padding:12px 14px;border:1px solid #b7dfc5;background:#f2fbf5;color:#24613a;border-radius:7px;font-size:13px;margin-bottom:16px}.alert-error{padding:12px 14px;border:1px solid #fecaca;background:#fff7f7;color:#b42318;border-radius:7px;font-size:13px;margin-bottom:16px}.surface{background:#fff;border:1px solid #e2e8f0;border-radius:9px}.table-wrap{overflow-x:auto}.orders{width:100%;border-collapse:collapse}.orders th{text-align:left;padding:13px 16px;background:#f8fafc;color:#64748b;font-size:10px;text-transform:uppercase;letter-spacing:.07em;font-weight:700}.orders td{padding:15px 16px;border-top:1px solid #edf1f5;font-size:12px;vertical-align:middle}.orders strong{font-size:13px;color:#17283e}.muted{font-size:11px;color:#64748b;margin-top:4px}.money{font-weight:700;font-variant-numeric:tabular-nums;color:#0f294a;white-space:nowrap}.badge{display:inline-block;padding:5px 9px;border-radius:20px;font-size:10px;font-weight:700;text-transform:capitalize}.badge-pending{background:#fff4d6;color:#855a00}.badge-confirmed{background:#e6f5ec;color:#21643c}.badge-cancelled{background:#feeceb;color:#a12a22}.link-button{display:inline-block;padding:8px 11px;border:1px solid #cbd5e1;border-radius:6px;color:#0f294a;text-decoration:none;font-size:11px;font-weight:600;white-space:nowrap}.empty{padding:42px 20px;text-align:center}.empty h2{font-size:15px;color:#17283e;margin:0 0 7px}.empty p{font-size:12px;color:#64748b;margin:0 0 17px}.primary{display:inline-block;padding:10px 14px;border:0;border-radius:6px;background:#ea580c;color:#fff;text-decoration:none;font:inherit;font-size:12px;font-weight:700;cursor:pointer}.ticket{padding:22px}.ticket-top{display:flex;align-items:flex-start;justify-content:space-between;border-bottom:1px dashed #cbd5e1;padding-bottom:18px}.ticket-top h2{margin:5px 0;font-size:18px;color:#0f294a}.ticket-code{color:#64748b;font-size:10px;text-transform:uppercase;letter-spacing:.08em}.ticket-code strong{display:block;margin-top:5px;font-size:14px;color:#17283e;letter-spacing:.04em}.route{display:grid;grid-template-columns:1fr 1.2fr 1fr;gap:15px;align-items:center;padding:25px 0}.station:last-child{text-align:right}.station time{font-size:24px;font-weight:700;letter-spacing:-.04em;color:#0f294a;font-variant-numeric:tabular-nums}.station div{font-size:12px;color:#64748b;margin-top:5px}.rail{height:1px;background:#cbd5e1;position:relative;text-align:center;color:#64748b;font-size:10px}.rail span{position:relative;top:-8px;padding:0 8px;background:#fff}.details{display:grid;grid-template-columns:repeat(4,1fr);border-top:1px solid #edf1f5;padding-top:18px;gap:14px}.detail label{display:block;font-size:10px;color:#64748b;margin-bottom:6px}.detail strong{font-size:12px}.actions{display:flex;gap:10px;align-items:center;margin-top:20px}.danger{background:#fff;border:1px solid #d7a6a2;color:#a12a22;border-radius:6px;padding:9px 12px;font:inherit;font-size:11px;font-weight:600;cursor:pointer}.pagination{padding:14px}.pagination nav{display:flex;justify-content:center;gap:3px}.pagination a,.pagination span{padding:8px 11px;background:#fff;border:1px solid #e2e8f0;color:#334155;text-decoration:none;font-size:11px}@media(max-width:700px){.nav{padding:0 16px}.navlinks{gap:11px}.navlinks a,.navlinks button{font-size:11px}.container{padding:25px 15px}.orders th,.orders td{padding:12px}.details{grid-template-columns:1fr 1fr}.route{grid-template-columns:1fr .7fr 1fr}.station time{font-size:20px}.ticket{padding:17px}}
    </style>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>
<header class="topbar"><nav class="nav">
    <a class="brand" href="{{ route('home') }}"><span class="mark">R</span>Rail Nusantara</a>
    <div class="navlinks">
        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('schedules.index') }}">Cari Tiket</a>
        @auth
            @if (auth()->user()->role === 'admin')<a href="{{ route('admin.schedules.index') }}">Panel Admin</a><a href="{{ route('admin.bookings.index') }}">Pesanan</a>@endif
            @if (auth()->user()->role === 'user')<a class="active" href="{{ route('bookings.index') }}">Pesanan Saya</a>@endif
            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Keluar</button></form>
        @else
            <a href="{{ route('login') }}">Masuk</a>
        @endauth
    </div>
</nav></header>
<main class="container">
    @if (session('success'))<div class="alert-success">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="alert-error">{{ $errors->first() }}</div>@endif
    @yield('content')
</main>
@stack('scripts')
</body>
</html>
