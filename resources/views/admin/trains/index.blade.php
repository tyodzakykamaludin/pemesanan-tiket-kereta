@extends('layouts.app')
@section('title', 'Kelola Kereta')
@section('content')
<div class="page-head"><h1>Kelola kereta</h1><p>Tambah, ubah, atau hapus data kereta.</p></div>
<p><a class="primary" href="{{ route('admin.trains.create') }}">Tambah kereta</a> <a class="link-button" href="{{ route('admin.schedules.index') }}">Kelola jadwal</a></p>
<section class="surface"><div class="table-wrap"><table class="orders"><thead><tr><th>Kode</th><th>Nama</th><th>Kelas</th><th>Jadwal</th><th>Aksi</th></tr></thead><tbody>
@forelse($trains as $train)<tr><td>{{ $train->code }}</td><td>{{ $train->name }}</td><td>{{ $train->class }}</td><td>{{ $train->schedules_count }}</td><td><a class="link-button" href="{{ route('admin.trains.edit', $train) }}">Ubah</a> <form method="POST" action="{{ route('admin.trains.destroy', $train) }}" style="display:inline" onsubmit="return confirm('Hapus data kereta ini?')">@csrf @method('DELETE')<button class="danger" type="submit">Hapus</button></form></td></tr>
@empty<tr><td colspan="5">Belum ada data kereta.</td></tr>@endforelse
</tbody></table></div>@include('components.pagination', ['paginator' => $trains])</section>
@endsection
