@extends('layouts.app')
@section('title', 'Kelola Pesanan')
@section('content')
<div class="page-head"><h1>Kelola pesanan</h1><p>Verifikasi bukti pembayaran dan perbarui status pemesanan.</p></div>
<p><a class="link-button" href="{{ route('admin.schedules.index') }}">Kelola jadwal</a> <a class="link-button" href="{{ route('admin.trains.index') }}">Kelola kereta</a></p>
<section class="surface"><div class="table-wrap"><table class="orders"><thead><tr><th>Kode</th><th>Pemesan</th><th>Perjalanan</th><th>Kursi</th><th>Total</th><th>Bukti</th><th>Status / aksi</th></tr></thead><tbody>
@forelse($bookings as $booking)<tr>
<td>{{ $booking->booking_code }}</td><td>{{ $booking->user->name }}<div class="muted">{{ $booking->user->email }}</div></td>
<td>{{ $booking->schedule->origin }} → {{ $booking->schedule->destination }}<div class="muted">{{ $booking->schedule->train->name }} · {{ $booking->schedule->departure_at->format('d/m/Y H:i') }}</div></td>
<td>{{ $booking->seat_count }}</td><td>Rp {{ number_format((float)$booking->total_price, 0, ',', '.') }}</td>
<td>@if($booking->payment_proof)<a class="link-button" href="{{ route('admin.bookings.proof', $booking) }}" target="_blank" rel="noopener">Lihat bukti</a>@else<span class="muted">Belum ada</span>@endif</td>
<td><span class="badge badge-{{ $booking->status }}">{{ $booking->status }}</span>@if($booking->status === 'pending')<div style="margin-top:8px;display:flex;gap:6px"><form method="POST" action="{{ route('admin.bookings.status', $booking) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="confirmed"><button class="primary" type="submit">Konfirmasi</button></form><form method="POST" action="{{ route('admin.bookings.status', $booking) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="cancelled"><button class="danger" type="submit">Batalkan</button></form></div>@endif</td>
</tr>@empty<tr><td colspan="7">Belum ada pesanan.</td></tr>@endforelse
</tbody></table></div>@include('components.pagination', ['paginator' => $bookings])</section>
@endsection
