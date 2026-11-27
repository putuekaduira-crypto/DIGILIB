@extends('layouts.auth')

@section('title', 'Daftar')
@section('side_title', 'Bergabung dengan DIGILIB')
@section('side_desc', 'Buat akun anggota gratis untuk mengakses e-reader, menyimpan favorit, dan mengunduh dokumen riset.')

@section('form')
    <h1>Buat akun anggota</h1>
    <p class="auth-sub">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>

    @if ($errors->any())
        <div class="alert alert-err">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <form action="{{ route('register.proses') }}" method="POST" class="auth-form" novalidate>
        @csrf

        <div class="field">
            <label for="name">Nama lengkap</label>
            <div class="input-wrap">
                <i class="bi bi-person"></i>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                       placeholder="Nama sesuai identitas" autocomplete="name" required autofocus>
            </div>
        </div>

        <div class="field">
            <label for="email">Email</label>
            <div class="input-wrap">
                <i class="bi bi-envelope"></i>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       placeholder="nama@email.com" autocomplete="email" required>
            </div>
        </div>

        <div class="field-row">
            <div class="field">
                <label for="password">Kata sandi</label>
                <div class="input-wrap">
                    <i class="bi bi-lock"></i>
                    <input type="password" id="password" name="password"
                           placeholder="Minimal 8 karakter" autocomplete="new-password" required>
                    <button type="button" class="eye" data-toggle-pass="password" aria-label="Tampilkan kata sandi">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <div class="field">
                <label for="password_confirmation">Ulangi kata sandi</label>
                <div class="input-wrap">
                    <i class="bi bi-lock-fill"></i>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           placeholder="Ketik ulang" autocomplete="new-password" required>
                    <button type="button" class="eye" data-toggle-pass="password_confirmation" aria-label="Tampilkan kata sandi">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>
        </div>

        <label class="check">
            <input type="checkbox" name="terms" value="1" {{ old('terms') ? 'checked' : '' }} required>
            <span>Saya setuju dengan ketentuan penggunaan perpustakaan digital.</span>
        </label>

        <button type="submit" class="btn-auth">Buat Akun Gratis</button>
    </form>
@endsection
