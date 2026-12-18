@extends('auth.layout')

@section('title', 'Buat akun')

@section('content')
    <div class="eyebrow">Akun penumpang</div>
    <h1>Buat akun baru</h1>
    <p class="intro">Daftar untuk memesan tiket dan melihat riwayat perjalanan Anda.</p>

    @if ($errors->any())
        <div class="alert">Periksa kembali data yang Anda masukkan.</div>
    @endif

    <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <div class="field">
            <label for="name">Nama lengkap</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required autofocus>
            @error('name')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
            @error('email')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <label for="password">Kata sandi</label>
            <input id="password" name="password" type="password" autocomplete="new-password" required>
            @error('password')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <label for="password_confirmation">Ulangi kata sandi</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
        </div>
        <button class="submit" type="submit">Daftar</button>
    </form>
    <div class="foot">Sudah memiliki akun? <a href="{{ route('login') }}">Masuk</a></div>
    <a class="back" href="{{ route('login') }}">Kembali ke masuk</a>
@endsection
