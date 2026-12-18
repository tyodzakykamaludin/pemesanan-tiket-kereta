@extends('layouts.app')
@section('title', 'Kelola Jadwal')
@section('content')
<div class="page-head"><h1>Kelola jadwal</h1><p>Atur jadwal keberangkatan dan kapasitas kursi.</p></div>
<p><a class="primary" href="{{ route('admin.schedules.create') }}">Tambah jadwal</a> <a class="link-button" href="{{ route('admin.trains.index') }}">Kelola kereta</a></p>
<section class="surface"><div class="table-wrap"><table class="orders"><thead><tr><th>Kereta</th><th>Rute</th><th>Berangkat</th><th>Tiba</th><th>Harga</th><th>Kursi</th><th>Aksi</th></tr></thead><tbody>
@forelse($schedules as $schedule)<tr><td>{{ $schedule->train->code }} · {{ $schedule->train->name }}</td><td>{{ $schedule->origin }} → {{ $schedule->destination }}</td><td>{{ $schedule->departure_at->format('d/m/Y H:i') }}</td><td>{{ $schedule->arrival_at->format('d/m/Y H:i') }}</td><td>Rp {{ number_format((float)$schedule->price, 0, ',', '.') }}</td><td>{{ $schedule->available_seats }}/{{ $schedule->total_seats }}</td><td><a class="link-button" href="{{ route('admin.schedules.edit', $schedule) }}">Ubah</a> <form method="POST" action="{{ route('admin.schedules.destroy', $schedule) }}" style="display:inline" onsubmit="return confirm('Hapus jadwal ini?')">@csrf @method('DELETE')<button class="danger" type="submit">Hapus</button></form></td></tr>
@empty<tr><td colspan="7">Belum ada jadwal.</td></tr>@endforelse
</tbody></table></div>@include('components.pagination', ['paginator' => $schedules])</section>
@endsection
