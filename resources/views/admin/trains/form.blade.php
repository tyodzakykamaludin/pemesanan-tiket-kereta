@extends('layouts.app')
@section('title', $train->exists ? 'Ubah Kereta' : 'Tambah Kereta')
@section('content')
<div class="admin-breadcrumb"><a href="{{ route('admin.trains.index') }}">Data kereta</a><span>/</span><span>{{ $train->exists ? 'Ubah kereta' : 'Tambah kereta' }}</span></div>
<div class="admin-form-heading">
    <div><span class="admin-form-eyebrow">MANAJEMEN ARMADA</span><h1>{{ $train->exists ? 'Ubah data kereta' : 'Tambah kereta baru' }}</h1><p>Lengkapi informasi kereta agar dapat digunakan pada jadwal perjalanan.</p></div>
    <a class="link-button" href="{{ route('admin.trains.index') }}">Kembali ke daftar</a>
</div>
<form class="surface admin-form-card" method="POST" action="{{ $train->exists ? route('admin.trains.update', $train) : route('admin.trains.store') }}">
    @csrf
    @if($train->exists) @method('PUT') @endif
    <div class="admin-form-card-heading"><div><h2>Informasi kereta</h2><p>Kolom bertanda <span aria-hidden="true">*</span> wajib diisi.</p></div><span class="admin-form-step">DETAIL ARMADA</span></div>
    <div class="admin-form-fields">
        <div class="admin-field">
            <label for="code">Kode kereta <span>*</span></label>
            <input id="code" name="code" type="text" maxlength="20" required pattern="[A-Za-z0-9-]+" autocomplete="off" placeholder="Contoh: KA1" value="{{ old('code', $train->code) }}" aria-describedby="code-help @error('code') code-error @enderror">
            <small id="code-help">Gunakan huruf, angka, atau tanda hubung. Contoh: KA1.</small>
            @error('code')<small class="admin-field-error" id="code-error">{{ $message }}</small>@enderror
        </div>
        <div class="admin-field">
            <label for="name">Nama kereta <span>*</span></label>
            <input id="name" name="name" type="text" maxlength="100" required autocomplete="off" placeholder="Contoh: Argo Semeru" value="{{ old('name', $train->name) }}" aria-describedby="name-help @error('name') name-error @enderror">
            <small id="name-help">Masukkan nama layanan kereta yang ditampilkan kepada penumpang.</small>
            @error('name')<small class="admin-field-error" id="name-error">{{ $message }}</small>@enderror
        </div>
        <div class="admin-field admin-field-wide">
            <label for="class">Kelas layanan <span>*</span></label>
            <select id="class" name="class" required aria-describedby="class-help @error('class') class-error @enderror">
                <option value="" disabled @selected(old('class', $train->class) === null || old('class', $train->class) === '')>Pilih kelas kereta</option>
                @foreach(['Ekonomi','Bisnis','Eksekutif'] as $class)
                    <option value="{{ $class }}" @selected(old('class', $train->class) === $class)>{{ $class }}</option>
                @endforeach
            </select>
            <small id="class-help">Pilih kelas layanan sesuai fasilitas kereta.</small>
            @error('class')<small class="admin-field-error" id="class-error">{{ $message }}</small>@enderror
        </div>
    </div>
    <div class="admin-form-footer"><a class="admin-cancel-link" href="{{ route('admin.trains.index') }}">Batal</a><button class="primary admin-save-button" type="submit">{{ $train->exists ? 'Simpan perubahan' : 'Simpan kereta' }}</button></div>
</form>
<style>
    .admin-breadcrumb{display:flex;align-items:center;gap:9px;margin:0 0 20px;color:#8a98a9;font-size:11px}.admin-breadcrumb a{color:#536a84;text-decoration:none}.admin-breadcrumb a:hover{color:#0f294a;text-decoration:underline}.admin-form-heading{display:flex;align-items:flex-end;justify-content:space-between;gap:20px;margin:0 auto 22px;max-width:820px}.admin-form-eyebrow{color:#ea580c;font-size:9px;font-weight:700;letter-spacing:.14em}.admin-form-heading h1{margin:7px 0 5px;color:#0f294a;font-size:25px;letter-spacing:-.04em}.admin-form-heading p{margin:0;color:#64748b;font-size:12px;line-height:1.6}.admin-form-card{max-width:820px;margin:0 auto;overflow:hidden;box-shadow:0 8px 24px rgba(15,41,74,.045)}.admin-form-card-heading{display:flex;justify-content:space-between;align-items:center;gap:15px;padding:22px 26px;border-bottom:1px solid #edf1f5;background:linear-gradient(115deg,#fff 55%,#f7f9fc)}.admin-form-card-heading h2{margin:0 0 5px;color:#17283e;font-size:14px}.admin-form-card-heading p{margin:0;color:#748398;font-size:11px}.admin-form-card-heading p span,.admin-field label span{color:#df5b35}.admin-form-step{padding:6px 9px;border:1px solid #dce5ee;border-radius:20px;color:#64788e;font-size:9px;font-weight:700;letter-spacing:.08em;white-space:nowrap}.admin-form-fields{display:grid;grid-template-columns:1fr 1fr;gap:21px 20px;padding:26px}.admin-field{min-width:0}.admin-field-wide{grid-column:1/-1}.admin-field label{display:block;margin-bottom:8px;color:#344a62;font-size:11px;font-weight:700}.admin-field input,.admin-field select{width:100%;height:44px;padding:0 12px;border:1px solid #d3dde7;border-radius:7px;background:#fff;color:#17283e;font:inherit;font-size:12px;transition:border-color .15s ease,box-shadow .15s ease}.admin-field input::placeholder{color:#a0acba}.admin-field input:focus,.admin-field select:focus{outline:0;border-color:#7890ad;box-shadow:0 0 0 3px rgba(15,41,74,.09)}.admin-field>small{display:block;margin-top:7px;color:#8492a3;font-size:10px;line-height:1.5}.admin-field>small.admin-field-error{color:#b42318}.admin-form-footer{display:flex;align-items:center;justify-content:flex-end;gap:16px;padding:17px 26px;border-top:1px solid #edf1f5;background:#fbfcfd}.admin-cancel-link{color:#64748b;font-size:11px;font-weight:600;text-decoration:none}.admin-cancel-link:hover{color:#0f294a}.admin-save-button{min-height:40px;height:auto;padding:0 17px;font-size:11px}
    @media(max-width:700px){.admin-form-heading{align-items:flex-start;flex-direction:column}.admin-form-heading h1{font-size:22px}.admin-form-heading>.link-button{align-self:flex-start}.admin-form-card-heading,.admin-form-fields{padding:19px}.admin-form-fields{grid-template-columns:1fr;gap:18px}.admin-field-wide{grid-column:auto}.admin-form-footer{padding:15px 19px}}
</style>
@endsection
