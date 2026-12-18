<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Rail Nusantara</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box}body{margin:0;background:#f4f6f9;color:#17283e;font-family:Inter,Arial,sans-serif}.nav{height:68px;background:#fff;border-bottom:1px solid #e2e8f0;display:flex;align-items:center;padding:0 max(calc((100% - 1060px)/2),24px)}.brand{color:#0f294a;text-decoration:none;font-size:17px;font-weight:700;display:flex;gap:10px;align-items:center}.mark{width:33px;height:33px;display:grid;place-items:center;border-radius:8px;background:#0f294a;color:#fff}.wrap{min-height:calc(100vh - 68px);display:flex;align-items:center;justify-content:center;padding:36px 18px}.panel{width:100%;max-width:430px;background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:30px}.eyebrow{color:#64748b;text-transform:uppercase;letter-spacing:.1em;font-size:10px;font-weight:700}.panel h1{font-size:24px;letter-spacing:-.04em;margin:9px 0 7px;color:#0f294a}.intro{font-size:13px;color:#64748b;line-height:1.6;margin:0 0 22px}.field{margin:0 0 16px}.field label{display:block;font-size:12px;font-weight:600;margin:0 0 7px}.field input{width:100%;height:43px;border:1px solid #cbd5e1;border-radius:6px;padding:0 11px;font:inherit;font-size:13px}.field input:focus{outline:2px solid #b8c9dc;border-color:#0f294a}.error{font-size:11px;color:#b42318;margin-top:5px}.alert{border:1px solid #fecaca;background:#fff7f7;color:#b42318;border-radius:6px;padding:10px 12px;font-size:12px;margin-bottom:16px}.submit{height:44px;width:100%;border:0;border-radius:6px;background:#ea580c;color:#fff;font:inherit;font-weight:700;font-size:13px;cursor:pointer}.submit:hover{background:#c94b0a}.foot{border-top:1px solid #e2e8f0;margin-top:20px;padding-top:17px;text-align:center;color:#64748b;font-size:12px}.foot a{color:#0f294a;font-weight:600;text-decoration:none}.back{display:inline-block;margin-top:17px;color:#64748b;text-decoration:none;font-size:12px}@media(max-width:480px){.panel{padding:24px 20px}.nav{padding:0 18px}}
    </style>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        .auth-aside{isolation:isolate;background-image:none!important;background-color:#17324c}
        .auth-aside::after{content:"";position:absolute;inset:0;z-index:1;pointer-events:none;background:linear-gradient(180deg,rgba(9,30,50,.08) 0%,rgba(8,26,44,.82) 100%)}
        .auth-aside-image{position:absolute;inset:0;z-index:0;width:100%;height:100%;object-fit:cover;object-position:center 42%;opacity:1;transition:opacity .55s ease}
        .auth-aside-image.is-fading{opacity:0}
        .auth-aside-content,.auth-aside-caption{z-index:2}
        @media(max-width:760px){.auth-aside-image{object-position:center 40%}}
        @media(prefers-reduced-motion:reduce){.auth-aside-image{transition:none}}
    </style>
</head>
<body>
<main class="auth-page">
    <div class="auth-shell">
        <aside class="auth-aside" aria-label="Informasi layanan Rail Nusantara">
            @if(request()->routeIs('login'))
                <img class="auth-aside-image" id="login-rotating-image" src="{{ asset('images/pramugari 1.jpg') }}" alt="" aria-hidden="true">
            @endif
            <div class="auth-aside-content">
                <span class="auth-aside-label">Perjalanan antarkota</span>
                <h2>Perjalanan dimulai dari rencana yang tepat.</h2>
                <p>Masuk untuk mencari jadwal, memesan tiket, dan mengelola perjalanan Anda.</p>
            </div>
            <span class="auth-aside-caption">Layanan pemesanan perjalanan kereta</span>
        </aside>
        <section class="panel">@yield('content')</section>
    </div>
</main>
@if(request()->routeIs('login'))
<script>
    (() => {
        const image = document.getElementById('login-rotating-image');
        if (!image) return;

        const images = [
            @json(asset('images/pramugari 1.jpg')),
            @json(asset('images/pramugari 2.jpg')),
            @json(asset('images/pramugari 3.jpg')),
        ];
        images.slice(1).forEach((src) => { const preload = new Image(); preload.src = src; });

        let current = 0;
        window.setInterval(() => {
            image.classList.add('is-fading');
            window.setTimeout(() => {
                current = (current + 1) % images.length;
                image.src = images[current];
                image.classList.remove('is-fading');
            }, 550);
        }, 6000);
    })();
</script>
@endif
</body>
</html>
