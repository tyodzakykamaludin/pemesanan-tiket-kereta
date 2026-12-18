@extends('auth.layout')

@section('title', 'Masuk')

@section('content')
    <div class="eyebrow">Akun penumpang</div>
    <h1>Masuk ke akun</h1>
    <p class="intro">Gunakan email dan kata sandi yang terdaftar untuk melanjutkan.</p>

    @if ($errors->any())
        <div class="alert">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
            @error('email')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <label for="password">Kata sandi</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            @error('password')<div class="error">{{ $message }}</div>@enderror
        </div>
        <button class="submit" type="submit">Masuk</button>
    </form>
    <div class="foot">Belum memiliki akun? <a href="{{ route('register') }}">Daftar</a></div>
@endsection
