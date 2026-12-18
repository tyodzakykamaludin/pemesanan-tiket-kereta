@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
    <div class="page-head">
        <h1>Pesanan Saya</h1>
        <p>Riwayat pemesanan dan status perjalanan Anda.</p>
    </div>

    @if ($bookings->isEmpty())
        <section class="surface empty">
            <h2>Belum ada pesanan</h2>
            <p>Pesanan tiket yang Anda buat akan tercatat di halaman ini.</p>
            <a class="primary" href="{{ route('schedules.index') }}">Cari jadwal kereta</a>
        </section>
    @else
        <section class="surface table-wrap">
            <table class="orders">
                <thead><tr><th>Kode booking</th><th>Perjalanan</th><th>Keberangkatan</th><th>Penumpang</th><th>Total</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @foreach ($bookings as $booking)
                    <tr>
                        <td><strong>{{ $booking->booking_code }}</strong><div class="muted">Dibuat {{ $booking->created_at->format('d/m/Y') }}</div></td>
                        <td><strong>{{ $booking->schedule->origin }}</strong><div class="muted">ke {{ $booking->schedule->destination }} · {{ $booking->schedule->train->name }}</div></td>
                        <td><strong>{{ $booking->schedule->departure_at->locale('id')->translatedFormat('d M Y') }}</strong><div class="muted">{{ $booking->schedule->departure_at->format('H:i') }} WIB</div></td>
                        <td>{{ $booking->seat_count }} orang</td>
                        <td class="money">Rp {{ number_format((float) $booking->total_price, 0, ',', '.') }}</td>
                        <td><span class="badge badge-{{ $booking->status }}">{{ ['pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi', 'cancelled' => 'Dibatalkan'][$booking->status] ?? ucfirst($booking->status) }}</span></td>
                        <td><a class="link-button" href="{{ route('bookings.show', $booking) }}">Detail tiket</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            @include('components.pagination', ['paginator' => $bookings])
        </section>
    @endif
@endsection
