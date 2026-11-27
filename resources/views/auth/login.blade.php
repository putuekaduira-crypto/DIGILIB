@extends('layouts.auth')

@section('title', 'Masuk')
@section('side_title', 'Selamat datang kembali')
@section('side_desc', 'Masuk untuk melanjutkan bacaanmu, membuka buku favorit, dan melihat riwayat peminjaman.')

@section('form')
    <h1>Masuk ke akun</h1>
    <p class="auth-sub">Belum punya akun? <a href="{{ route('register') }}">Daftar gratis</a></p>

    @if (session('status'))
        <div class="alert alert-ok"><i class="bi bi-check-circle-fill"></i> {{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-err"><i class="bi bi-exclamation-circle-fill"></i> {{ $errors->first() }}</div>
    @endif

    <form action="{{ route('login.proses') }}" method="POST" class="auth-form" novalidate>
        @csrf

        <div class="field">
            <label for="email">Email</label>
            <div class="input-wrap">
                <i class="bi bi-envelope"></i>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       placeholder="nama@email.com" autocomplete="email" required autofocus>
            </div>
        </div>

        <div class="field">
            <label for="password">Kata sandi</label>
            <div class="input-wrap">
                <i class="bi bi-lock"></i>
                <input type="password" id="password" name="password"
                       placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                <button type="button" class="eye" data-toggle-pass="password" aria-label="Tampilkan kata sandi">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
        </div>

        <label class="check">
            <input type="checkbox" name="remember" value="1">
            <span>Ingat saya di perangkat ini</span>
        </label>

        <button type="submit" class="btn-auth">Masuk</button>
    </form>
@endsection
