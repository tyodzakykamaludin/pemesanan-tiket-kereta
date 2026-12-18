@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <section class="dashboard-intro">
        <div>
            <div class="welcome-label">Rail Nusantara</div>
            <h1>Selamat datang, {{ auth()->user()->name }}</h1>
            <p>Kelola rencana perjalanan kereta Anda dari sini.</p>
        </div>
    </section>

    <section class="home-hero" aria-label="Kereta melintasi kawasan pegunungan">
        <img class="home-hero-image" id="home-rotating-image" src="{{ asset('images/kereta 1.jpg') }}" alt="" aria-hidden="true">
        <div class="home-hero-copy">
            <div class="home-hero-kicker">Perjalanan antarkota</div>
            <h2>Berangkat dengan rencana yang jelas.</h2>
            <p>Periksa jadwal, pilih perjalanan, dan simpan tiket Anda dalam satu akun.</p>
            <a class="home-hero-button" href="{{ route('schedules.index') }}">Cari jadwal kereta</a>
        </div>
        <div class="home-hero-caption">Perjalanan kereta di Indonesia</div>
    </section>

    <section class="home-shortcuts" aria-label="Layanan perjalanan">
        <a class="shortcut" href="{{ route('schedules.index') }}">
            <span class="shortcut-number">01</span>
            <span><strong>Cari jadwal</strong><small>Pilih asal, tujuan, dan tanggal perjalanan.</small></span>
        </a>
        @if (auth()->user()->role === 'user')
            <a class="shortcut" href="{{ route('bookings.index') }}">
                <span class="shortcut-number">02</span>
                <span><strong>Pesanan saya</strong><small>Lihat status dan detail tiket yang sudah dipesan.</small></span>
            </a>
        @endif
    </section>

    <section class="upcoming-section">
        <div class="upcoming-heading">
            <div><span class="section-kicker">Informasi perjalanan</span><h2>Keberangkatan berikutnya</h2></div>
            <a href="{{ route('schedules.index') }}">Lihat semua jadwal</a>
        </div>
        @forelse ($upcomingSchedules as $schedule)
            <article class="upcoming-row">
                <div class="upcoming-time">{{ $schedule->departure_at->format('H:i') }}<small>WIB</small></div>
                <div class="upcoming-route"><strong>{{ $schedule->origin }}</strong><span class="route-separator" aria-hidden="true"></span><strong>{{ $schedule->destination }}</strong></div>
                <div class="upcoming-train">{{ $schedule->train->name }}<small>{{ $schedule->train->class }} &middot; {{ $schedule->train->code }}</small></div>
                <div class="upcoming-date">{{ $schedule->departure_at->locale('id')->translatedFormat('D, d M Y') }}</div>
            </article>
        @empty
            <div class="upcoming-empty">Jadwal keberangkatan belum tersedia.</div>
        @endforelse
    </section>
@endsection

@push('styles')
<style>
    .home-hero{isolation:isolate;background-image:none!important;background-color:#18324c}
    .home-hero::before{content:"";position:absolute;inset:0;z-index:1;pointer-events:none;background:linear-gradient(90deg,rgba(8,25,43,.78) 0%,rgba(8,25,43,.51) 48%,rgba(8,25,43,.06) 100%)}
    .home-hero-image{position:absolute;inset:0;z-index:0;width:100%;height:100%;max-width:none;object-fit:cover;object-position:center 56%;opacity:1;transition:opacity .65s ease}
    .home-hero-image.is-fading{opacity:0}
    .home-hero-copy,.home-hero-caption{z-index:2}
    @media(max-width:700px){.home-hero-image{object-position:center 58%}}
    @media(prefers-reduced-motion:reduce){.home-hero-image{transition:none}}
</style>
@endpush

@push('scripts')
<script>
    (() => {
        const image = document.getElementById('home-rotating-image');
        if (!image || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        const images = [
            @json(asset('images/kereta 1.jpg')),
            @json(asset('images/kereta 2.jpg')),
            @json(asset('images/kereta 3.jpg')),
        ];
        images.slice(1).forEach((src) => { const preload = new Image(); preload.src = src; });

        let current = 0;
        window.setInterval(() => {
            image.classList.add('is-fading');
            window.setTimeout(() => {
                current = (current + 1) % images.length;
                image.src = images[current];
                image.classList.remove('is-fading');
            }, 650);
        }, 7000);
    })();
</script>
@endpush
