@extends('layouts.app')
@section('title', $schedule->exists ? 'Ubah Jadwal' : 'Tambah Jadwal')
@section('content')
<div class="admin-breadcrumb"><a href="{{ route('admin.schedules.index') }}">Data jadwal</a><span>/</span><span>{{ $schedule->exists ? 'Ubah jadwal' : 'Tambah jadwal' }}</span></div>
<div class="admin-form-heading">
    <div><span class="admin-form-eyebrow">MANAJEMEN PERJALANAN</span><h1>{{ $schedule->exists ? 'Ubah jadwal perjalanan' : 'Tambah jadwal perjalanan' }}</h1><p>Atur kereta, rute, waktu, harga, dan kapasitas perjalanan.</p></div>
    <a class="link-button" href="{{ route('admin.schedules.index') }}">Kembali ke daftar</a>
</div>
<form class="surface admin-schedule-form" method="POST" action="{{ $schedule->exists ? route('admin.schedules.update', $schedule) : route('admin.schedules.store') }}">
    @csrf
    @if($schedule->exists) @method('PUT') @endif
    <div class="admin-schedule-form-heading"><div><h2>Detail jadwal</h2><p>Pastikan waktu tiba setelah waktu keberangkatan.</p></div><span class="admin-form-step">JADWAL KERETA</span></div>
    <div class="admin-schedule-fields">
        <div class="admin-field admin-field-wide">
            <label for="train_id">Kereta <span>*</span></label>
            <select id="train_id" name="train_id" required aria-describedby="train-help @error('train_id') train-error @enderror">
                <option value="" disabled @selected(old('train_id', $schedule->train_id) === null || old('train_id', $schedule->train_id) === '')>Pilih kereta</option>
                @foreach($trains as $train)
                    <option value="{{ $train->id }}" @selected((string)old('train_id', $schedule->train_id) === (string)$train->id)>{{ $train->code }} — {{ $train->name }} ({{ $train->class }})</option>
                @endforeach
            </select>
            <small id="train-help">Pilih armada yang melayani perjalanan ini.</small>
            @error('train_id')<small class="admin-field-error" id="train-error">{{ $message }}</small>@enderror
        </div>
        <div class="admin-field">
            <label for="origin">Stasiun asal <span>*</span></label>
            <input id="origin" name="origin" type="text" maxlength="100" required autocomplete="off" placeholder="Contoh: Gambir" value="{{ old('origin', $schedule->origin) }}" aria-describedby="origin-help @error('origin') origin-error @enderror">
            <small id="origin-help">Stasiun tempat perjalanan dimulai.</small>
            @error('origin')<small class="admin-field-error" id="origin-error">{{ $message }}</small>@enderror
        </div>
        <div class="admin-field">
            <label for="destination">Stasiun tujuan <span>*</span></label>
            <input id="destination" name="destination" type="text" maxlength="100" required autocomplete="off" placeholder="Contoh: Yogyakarta" value="{{ old('destination', $schedule->destination) }}" aria-describedby="destination-help @error('destination') destination-error @enderror">
            <small id="destination-help">Stasiun tujuan akhir perjalanan.</small>
            @error('destination')<small class="admin-field-error" id="destination-error">{{ $message }}</small>@enderror
        </div>
        <div class="admin-schedule-divider"><span>WAKTU PERJALANAN</span></div>
        <div class="admin-field">
            <label for="departure_at">Waktu keberangkatan <span>*</span></label>
            <input id="departure_at" type="datetime-local" name="departure_at" required value="{{ old('departure_at', $schedule->departure_at?->format('Y-m-d\\TH:i')) }}" aria-describedby="departure-help @error('departure_at') departure-error @enderror">
            <small id="departure-help">Gunakan waktu keberangkatan setempat.</small>
            @error('departure_at')<small class="admin-field-error" id="departure-error">{{ $message }}</small>@enderror
        </div>
        <div class="admin-field">
            <label for="arrival_at">Waktu tiba <span>*</span></label>
            <input id="arrival_at" type="datetime-local" name="arrival_at" required value="{{ old('arrival_at', $schedule->arrival_at?->format('Y-m-d\\TH:i')) }}" aria-describedby="arrival-help @error('arrival_at') arrival-error @enderror">
            <small id="arrival-help">Harus setelah waktu keberangkatan.</small>
            @error('arrival_at')<small class="admin-field-error" id="arrival-error">{{ $message }}</small>@enderror
        </div>
        <div class="admin-schedule-divider"><span>HARGA & KAPASITAS</span></div>
        <div class="admin-field">
            <label for="price">Harga tiket <span>*</span></label>
            <div class="admin-price-field"><span>Rp</span><input id="price" type="number" name="price" min="0" max="9999999999.99" step="0.01" required placeholder="550000" value="{{ old('price', $schedule->price) }}" aria-describedby="price-help @error('price') price-error @enderror"></div>
            <small id="price-help">Harga untuk satu penumpang.</small>
            @error('price')<small class="admin-field-error" id="price-error">{{ $message }}</small>@enderror
        </div>
        <div class="admin-field">
            <label for="total_seats">Kapasitas kursi <span>*</span></label>
            <div class="admin-seat-field"><input id="total_seats" type="number" name="total_seats" min="1" max="65535" required placeholder="160" value="{{ old('total_seats', $schedule->total_seats) }}" aria-describedby="seats-help @error('total_seats') seats-error @enderror"><span>kursi</span></div>
            @if($schedule->exists)
                <small id="seats-help">{{ $schedule->total_seats - $schedule->available_seats }} kursi sudah dipesan. Kapasitas baru tidak boleh lebih kecil dari jumlah tersebut.</small>
            @else
                <small id="seats-help">Jumlah kursi yang tersedia untuk perjalanan ini.</small>
            @endif
            @error('total_seats')<small class="admin-field-error" id="seats-error">{{ $message }}</small>@enderror
        </div>
    </div>
    <div class="admin-schedule-footer"><a class="admin-cancel-link" href="{{ route('admin.schedules.index') }}">Batal</a><button class="primary admin-save-button" type="submit">{{ $schedule->exists ? 'Simpan perubahan' : 'Simpan jadwal' }}</button></div>
</form>
@endsection

@push('styles')
<style>
    .admin-breadcrumb{display:flex;align-items:center;gap:9px;margin:0 0 20px;color:#8a98a9;font-size:11px}.admin-breadcrumb a{color:#536a84;text-decoration:none}.admin-breadcrumb a:hover{color:#0f294a;text-decoration:underline}.admin-form-heading{display:flex;align-items:flex-end;justify-content:space-between;gap:20px;max-width:900px;margin:0 auto 22px}.admin-form-eyebrow{color:#ea580c;font-size:9px;font-weight:700;letter-spacing:.14em}.admin-form-heading h1{margin:7px 0 5px;color:#0f294a;font-size:25px;letter-spacing:-.04em}.admin-form-heading p{margin:0;color:#64748b;font-size:12px;line-height:1.6}.admin-schedule-form{max-width:900px;margin:0 auto;overflow:hidden;box-shadow:0 8px 24px rgba(15,41,74,.045)}.admin-schedule-form-heading{display:flex;align-items:center;justify-content:space-between;gap:15px;padding:22px 26px;border-bottom:1px solid #edf1f5;background:linear-gradient(115deg,#fff 55%,#f7f9fc)}.admin-schedule-form-heading h2{margin:0 0 5px;color:#17283e;font-size:14px}.admin-schedule-form-heading p{margin:0;color:#748398;font-size:11px}.admin-schedule-form-heading .admin-form-step{padding:6px 9px;border:1px solid #dce5ee;border-radius:20px;color:#64788e;font-size:9px;font-weight:700;letter-spacing:.08em;white-space:nowrap}.admin-schedule-fields{display:grid;grid-template-columns:1fr 1fr;gap:21px 20px;padding:26px}.admin-schedule-fields .admin-field{min-width:0}.admin-schedule-fields .admin-field-wide,.admin-schedule-divider{grid-column:1/-1}.admin-schedule-fields .admin-field label{display:block;margin-bottom:8px;color:#344a62;font-size:11px;font-weight:700}.admin-schedule-fields .admin-field label span{color:#df5b35}.admin-schedule-fields input,.admin-schedule-fields select{width:100%;height:44px;padding:0 12px;border:1px solid #d3dde7;border-radius:7px;background:#fff;color:#17283e;font:inherit;font-size:12px;transition:border-color .15s ease,box-shadow .15s ease}.admin-schedule-fields input::placeholder{color:#a0acba}.admin-schedule-fields input:focus,.admin-schedule-fields select:focus{outline:0;border-color:#7890ad;box-shadow:0 0 0 3px rgba(15,41,74,.09)}.admin-schedule-fields .admin-field>small{display:block;margin-top:7px;color:#8492a3;font-size:10px;line-height:1.5}.admin-schedule-fields .admin-field>small.admin-field-error{color:#b42318}.admin-schedule-divider{display:flex;align-items:center;gap:12px;margin:2px 0;color:#71839a;font-size:9px;font-weight:700;letter-spacing:.1em}.admin-schedule-divider::after{content:"";height:1px;flex:1;background:#e9eef3}.admin-price-field,.admin-seat-field{display:flex;align-items:center;overflow:hidden;border:1px solid #d3dde7;border-radius:7px;background:#fff}.admin-price-field:focus-within,.admin-seat-field:focus-within{border-color:#7890ad;box-shadow:0 0 0 3px rgba(15,41,74,.09)}.admin-schedule-fields .admin-price-field input,.admin-schedule-fields .admin-seat-field input{border:0;border-radius:0;box-shadow:none}.admin-price-field>span,.admin-seat-field>span{padding:0 12px;color:#64748b;font-size:11px;white-space:nowrap}.admin-price-field>span{height:42px;display:flex;align-items:center;border-right:1px solid #e8edf2;background:#f8fafc}.admin-schedule-footer{display:flex;align-items:center;justify-content:flex-end;gap:16px;padding:17px 26px;border-top:1px solid #edf1f5;background:#fbfcfd}.admin-cancel-link{color:#64748b;font-size:11px;font-weight:600;text-decoration:none}.admin-cancel-link:hover{color:#0f294a}.admin-save-button{min-height:40px;height:auto;padding:0 17px;font-size:11px}
    @media(max-width:700px){.admin-form-heading{align-items:flex-start;flex-direction:column}.admin-form-heading h1{font-size:22px}.admin-form-heading>.link-button{align-self:flex-start}.admin-schedule-form-heading,.admin-schedule-fields{padding:19px}.admin-schedule-fields{grid-template-columns:1fr;gap:18px}.admin-schedule-fields .admin-field-wide,.admin-schedule-divider{grid-column:auto}.admin-schedule-footer{padding:15px 19px}}
</style>
@endpush
