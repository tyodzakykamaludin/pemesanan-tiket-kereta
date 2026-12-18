<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cari Tiket Kereta | Rail Nusantara</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .book-button{display:inline-block;background:#ea580c;color:#fff;text-decoration:none;border:0;border-radius:6px;padding:10px 12px;font:inherit;font-size:11px;font-weight:700;white-space:nowrap;cursor:pointer}.book-button:hover{background:#c94b0a}
        :root{font-family:Inter,Arial,sans-serif;color:#17283e;background:#f4f6f9;font-synthesis:none;font-optical-sizing:auto}*{box-sizing:border-box}body{margin:0}.topbar{height:70px;background:#fff;border-bottom:1px solid #e2e8f0}.nav{max-width:1120px;height:100%;margin:auto;padding:0 24px;display:flex;align-items:center;justify-content:space-between}.brand{display:flex;align-items:center;gap:10px;color:#0f294a;text-decoration:none;font-weight:700;font-size:18px}.brand-mark{height:34px;width:34px;border-radius:9px;background:#0f294a;color:#fff;display:grid;place-items:center;font-size:18px}.nav-actions{display:flex;align-items:center;gap:20px}.nav-actions a{font-size:14px;color:#334155;text-decoration:none}.nav-actions .register{border:1px solid #cbd5e1;border-radius:7px;padding:10px 14px}.hero{background:#0f294a;color:#fff;padding:42px 24px 76px}.hero-inner,.content{max-width:1072px;margin:auto}.eyebrow{text-transform:uppercase;letter-spacing:.12em;font-weight:600;font-size:11px;color:#cbd8e8}.hero h1{font-size:30px;letter-spacing:-.04em;margin:11px 0 8px}.hero p{margin:0;color:#d6dfeb;font-size:14px}.search{position:relative;margin-top:-40px;background:#fff;padding:18px;border:1px solid #e2e8f0;border-radius:10px;box-shadow:0 3px 10px #0f294a0b}.fields{display:grid;grid-template-columns:1.2fr 1.2fr 1fr .7fr auto;align-items:end;gap:12px}.field label{display:block;font-size:11px;color:#64748b;font-weight:600;margin:0 0 7px}.field input{width:100%;height:42px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;padding:0 11px;font:inherit;font-size:13px;color:#17283e}.submit{height:42px;border:0;border-radius:6px;background:#ea580c;color:#fff;font:inherit;font-size:13px;font-weight:700;padding:0 19px;cursor:pointer}.submit:hover{background:#c94b0a}.content{padding:30px 24px 60px}.section-head{display:flex;justify-content:space-between;align-items:end;margin:0 0 15px}.section-head h2{font-size:18px;letter-spacing:-.02em;margin:0}.muted{color:#64748b;font-size:12px}.ticket{background:#fff;border:1px solid #e2e8f0;border-radius:9px;margin-bottom:10px;padding:18px;display:grid;grid-template-columns:1.2fr 1.7fr 1fr .9fr auto;gap:18px;align-items:center}.train-name{font-size:14px;font-weight:700;color:#162a43}.train-meta,.route-label{font-size:11px;color:#64748b;margin-top:5px}.route{display:flex;align-items:center;gap:12px}.time{font-variant-numeric:tabular-nums;font-size:18px;font-weight:700;color:#132b48}.route-line{height:1px;min-width:38px;flex:1;background:#cbd5e1;position:relative}.route-line:after{content:'›';position:absolute;right:-1px;top:-11px;color:#64748b;font-size:18px}.price{text-align:right;font-variant-numeric:tabular-nums;font-size:16px;font-weight:700;color:#0f294a}.price small{display:block;font-size:11px;font-weight:400;color:#64748b;margin-top:5px}.book-button{display:inline-block;background:#ea580c;color:#fff;text-decoration:none;border:0;border-radius:6px;padding:10px 12px;font:inherit;font-size:11px;font-weight:700;white-space:nowrap;cursor:pointer}.book-button:hover{background:#c94b0a}.empty{background:#fff;border:1px solid #e2e8f0;border-radius:9px;padding:32px;text-align:center;color:#64748b;font-size:13px}.empty strong{display:block;color:#17283e;font-size:15px;margin-bottom:6px}.alert{max-width:1072px;margin:16px auto 0;padding:0 24px;color:#b42318;font-size:13px}.pagination{margin-top:16px}.pagination nav{display:flex;justify-content:center}.pagination a,.pagination span{padding:8px 11px;background:#fff;border:1px solid #e2e8f0;color:#334155;text-decoration:none;font-size:12px}@media(max-width:900px){.ticket{grid-template-columns:1fr 1.4fr .8fr auto}.ticket .price{grid-column:3;grid-row:2;text-align:left}.ticket .buy{grid-column:4;grid-row:2}}@media(max-width:760px){.hero{padding:32px 20px 65px}.hero h1{font-size:24px}.nav{padding:0 18px}.fields{grid-template-columns:1fr 1fr}.submit{width:100%}.content{padding:26px 18px}.ticket{grid-template-columns:1fr 1fr;gap:15px}.route{grid-column:1/-1;grid-row:2}.price{text-align:left}.ticket .price,.ticket .buy{grid-column:auto;grid-row:auto}.search{margin-left:14px;margin-right:14px}.section-head{align-items:start;gap:8px;flex-direction:column}}
    </style>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="topbar">
    <nav class="nav">
        <a class="brand" href="{{ route('home') }}"><span class="brand-mark">R</span>Rail Nusantara</a>
        <div class="nav-actions">
            @auth
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ auth()->user()->role === 'admin' ? url('/admin/schedules') : url('/pesanan') }}">{{ auth()->user()->role === 'admin' ? 'Panel Admin' : 'Pesanan Saya' }}</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" style="border:0;background:none;font:inherit;color:#334155;cursor:pointer">Keluar</button></form>
            @else
                <a href="{{ route('login') }}">Masuk</a>
                <a class="register" href="{{ route('register') }}">Daftar</a>
            @endauth
        </div>
    </nav>
</header>
<section class="hero">
    <div class="hero-inner">
        <div class="eyebrow">Pemesanan perjalanan kereta</div>
        <h1>Cari jadwal perjalanan</h1>
        <p>Pilih stasiun keberangkatan, tujuan, dan tanggal perjalanan Anda.</p>
    </div>
</section>
@if ($errors->any())<div class="alert">{{ $errors->first() }}</div>@endif
<main>
    <form id="search-form" class="search" method="GET" action="{{ route('schedules.index') }}">
        <div class="fields">
            <div class="field"><label for="origin">Stasiun asal</label><input id="origin" name="origin" value="{{ old('origin', $filters['origin'] ?? '') }}" placeholder="Contoh: Gambir"></div>
            <div class="field"><label for="destination">Stasiun tujuan</label><input id="destination" name="destination" value="{{ old('destination', $filters['destination'] ?? '') }}" placeholder="Contoh: Yogyakarta"></div>
            <div class="field"><label for="date">Tanggal berangkat</label><input id="date" type="date" name="date" min="{{ now()->toDateString() }}" value="{{ old('date', $filters['date'] ?? '') }}"></div>
            <div class="field"><label for="passengers">Penumpang</label><input id="passengers" type="number" name="passengers" min="1" max="10" value="{{ old('passengers', $filters['passengers'] ?? 1) }}"></div>
            <button class="submit" type="submit">Cari Tiket</button>
        </div>
    </form>
    <section class="content">
        <div class="section-head"><h2>{{ request()->hasAny(['origin','destination','date']) ? 'Hasil pencarian' : 'Jadwal tersedia' }}</h2><span class="muted">{{ $schedules->count() }} jadwal ditampilkan</span></div>
        @forelse ($schedules as $schedule)
            <article class="schedule-card">
                <div><div class="train-name">{{ $schedule->train->name }}</div><div class="train-meta">{{ $schedule->train->class }} · {{ $schedule->train->code }}</div></div>
                <div class="schedule-route">
                    <div class="schedule-point">
                        <span class="time-caption">Berangkat</span>
                        <time class="schedule-time" datetime="{{ $schedule->departure_at->toIso8601String() }}">{{ $schedule->departure_at->format('H:i') }}</time>
                        <span class="station-label">{{ $schedule->origin }}</span>
                    </div>
                    <div class="route-line-wrap" aria-label="Durasi perjalanan {{ $schedule->departure_at->diff($schedule->arrival_at)->format('%h jam %i menit') }}">
                        <span class="route-line"></span>
                        <span class="route-duration">{{ $schedule->departure_at->diff($schedule->arrival_at)->format('%h jam %i menit') }}</span>
                    </div>
                    <div class="schedule-point schedule-arrival">
                        <span class="time-caption">Tiba</span>
                        <time class="schedule-time" datetime="{{ $schedule->arrival_at->toIso8601String() }}">{{ $schedule->arrival_at->format('H:i') }}</time>
                        <span class="station-label">{{ $schedule->destination }}</span>
                    </div>
                </div>
                <div><div class="train-name">{{ $schedule->departure_at->locale('id')->translatedFormat('D, d M Y') }}</div><div class="train-meta">{{ $schedule->available_seats }} kursi tersedia</div></div>
                <div class="price">Rp {{ number_format((float) $schedule->price, 0, ',', '.') }}<small>per penumpang</small></div>
                <div class="buy">
                    @auth
                        @if (auth()->user()->role === 'user')
                            <form method="POST" action="{{ route('bookings.store', $schedule) }}">@csrf<input type="hidden" name="seat_count" value="{{ $filters['passengers'] ?? 1 }}"><button class="book-button" type="submit">Pesan</button></form>
                        @else
                            <span class="muted">Admin</span>
                        @endif
                    @else
                        <a class="book-button" href="{{ route('login') }}">Pesan</a>
                    @endauth
                </div>
            </article>
        @empty
            <div class="empty search-empty" role="status" aria-live="polite">
                <strong>Jadwal belum ditemukan</strong>
                <p>Periksa nama stasiun, ubah tanggal keberangkatan, atau kurangi jumlah penumpang. Pencarian ini belum membuat pesanan.</p>
                <div class="empty-actions">
                    <a class="book-button" href="{{ route('schedules.index') }}">Lihat semua jadwal</a>
                    <a class="empty-edit" href="#search-form">Ubah kriteria pencarian</a>
                </div>
            </div>
        @endforelse
        @include('components.pagination', ['paginator' => $schedules])
    </section>
</main>
</body>
</html>
