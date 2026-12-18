@extends('layouts.app')

@section('title', 'Detail Tiket')

@section('content')
    <div class="page-head">
        <h1>Detail tiket</h1>
        <p>Periksa informasi perjalanan dan status pemesanan Anda.</p>
    </div>
    <section class="surface ticket">
        <div class="ticket-top">
            <div><div class="ticket-code">E-ticket kereta</div><h2>{{ $booking->schedule->train->name }}</h2><div class="muted">{{ $booking->schedule->train->class }} · {{ $booking->schedule->train->code }}</div></div>
            <div style="text-align:right"><span class="badge badge-{{ $booking->status }}">{{ ['pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi', 'cancelled' => 'Dibatalkan'][$booking->status] ?? ucfirst($booking->status) }}</span><div class="ticket-code" style="margin-top:12px">Kode booking<strong>{{ $booking->booking_code }}</strong></div></div>
        </div>
        <div class="route">
            <div class="station"><time>{{ $booking->schedule->departure_at->format('H:i') }}</time><div>{{ $booking->schedule->origin }}</div><div>{{ $booking->schedule->departure_at->locale('id')->translatedFormat('l, d F Y') }}</div></div>
            <div class="rail"><span>Perjalanan kereta</span></div>
            <div class="station"><time>{{ $booking->schedule->arrival_at->format('H:i') }}</time><div>{{ $booking->schedule->destination }}</div><div>{{ $booking->schedule->arrival_at->locale('id')->translatedFormat('l, d F Y') }}</div></div>
        </div>
        <div class="details">
            <div class="detail"><label>Nama penumpang</label><strong>{{ $booking->user->name }}</strong></div>
            <div class="detail"><label>Jumlah penumpang</label><strong>{{ $booking->seat_count }} orang</strong></div>
            <div class="detail"><label>Total pembayaran</label><strong>Rp {{ number_format((float) $booking->total_price, 0, ',', '.') }}</strong></div>
            <div class="detail"><label>Dipesan pada</label><strong>{{ $booking->created_at->format('d/m/Y H:i') }}</strong></div>
        </div>
        <div class="actions">
            <a class="link-button" href="{{ route('bookings.index') }}">Kembali ke pesanan</a>
            @if ($booking->status !== 'cancelled' && $booking->schedule->departure_at->isFuture())
                <form method="POST" action="{{ route('bookings.cancel', $booking) }}" onsubmit="return confirm('Batalkan pesanan ini?')">
                    @csrf
                    @method('PATCH')
                    <button class="danger" type="submit">Batalkan pesanan</button>
                </form>
            @endif
        </div>
        @if ($booking->status === 'pending')
            <div style="margin-top:24px;padding-top:18px;border-top:1px solid #edf1f5">
                <h3 style="font-size:14px">Bukti pembayaran</h3>
                @if ($booking->payment_proof)
                    <p class="muted">Bukti sudah diunggah dan menunggu verifikasi admin. Anda dapat mengganti berkas dengan mengunggah ulang.</p>
                @else
                    <p class="muted">Unggah gambar JPG, PNG, atau WebP maksimal 4 MB.</p>
                @endif
                <form method="POST" action="{{ route('bookings.payment-proof', $booking) }}" enctype="multipart/form-data">
                    @csrf
                    <label for="payment_proof">Pilih gambar bukti pembayaran</label><br>
                    <input id="payment_proof" type="file" name="payment_proof" accept="image/jpeg,image/png,image/webp" required>
                    @error('payment_proof')<div class="alert-error">{{ $message }}</div>@enderror
                    <button class="primary" type="submit" style="margin-top:10px">Unggah bukti</button>
                </form>
            </div>
        @elseif ($booking->payment_proof)
            <p class="muted" style="margin-top:20px">Bukti pembayaran telah dikirim untuk verifikasi.</p>
        @endif
    </section>
@endsection
