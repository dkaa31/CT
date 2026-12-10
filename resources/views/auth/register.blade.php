@extends('layouts.auth')

@section('title', 'Daftar')

@section('content')

<h1>Buat Akun Baru</h1>
<p class="auth-desc">Daftar sebagai mahasiswa untuk mulai melacak kebiasaan belajarmu.</p>

@if ($errors->any())
    <div class="rs-alert-error">
        <i class="bi bi-exclamation-circle me-1"></i>
        {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ route('register') }}">
    @csrf

    <div class="rs-form-group">
        <label for="name">Nama Lengkap</label>
        <input type="text" id="name" name="name"
            class="rs-input {{ $errors->has('name') ? 'is-invalid' : '' }}"
            value="{{ old('name') }}" placeholder="Contoh: Budi Santoso" required autofocus>
        @error('name')<span class="error-msg">{{ $message }}</span>@enderror
    </div>

    <div class="rs-form-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username"
            class="rs-input {{ $errors->has('username') ? 'is-invalid' : '' }}"
            value="{{ old('username') }}" placeholder="Contoh: budi.santoso" required
            minlength="3" maxlength="30" pattern="[a-zA-Z0-9._]+" autocomplete="username"
            autocapitalize="none" spellcheck="false">
        <span style="font-size:11px;color:#8a8a8a;display:block;margin-top:4px;">3–30 karakter: huruf kecil, angka, titik, atau garis bawah. Bisa dipakai untuk masuk selain email.</span>
        @error('username')<span class="error-msg">{{ $message }}</span>@enderror
    </div>

    <div class="rs-form-group">
        <label for="nim">NIM</label>
        <input type="text" id="nim" name="nim"
            class="rs-input {{ $errors->has('nim') ? 'is-invalid' : '' }}"
            value="{{ old('nim') }}" placeholder="Contoh: 1267050065" required>
        @error('nim')<span class="error-msg">{{ $message }}</span>@enderror
    </div>

    <div class="rs-form-group">
        <label for="semester">Semester Aktif</label>
        <select id="semester" name="semester"
            class="rs-input {{ $errors->has('semester') ? 'is-invalid' : '' }}" required>
            @foreach(range(1, 8) as $s)
                <option value="{{ $s }}" {{ old('semester', '1') == $s ? 'selected' : '' }}>
                    Semester {{ $s }} {{ $s == 1 ? '(Mahasiswa Baru)' : '' }}
                </option>
            @endforeach
        </select>
        @error('semester')<span class="error-msg">{{ $message }}</span>@enderror
    </div>

    <div class="rs-form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email"
            class="rs-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
            value="{{ old('email') }}" placeholder="mahasiswa@universitas.ac.id" required>
        @error('email')<span class="error-msg">{{ $message }}</span>@enderror
    </div>

    <div class="rs-form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password"
            class="rs-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
            placeholder="Minimal 8 karakter" required autocomplete="new-password">
        @error('password')<span class="error-msg">{{ $message }}</span>@enderror
    </div>

    <div class="rs-form-group">
        <label for="password_confirmation">Konfirmasi Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation"
            class="rs-input" placeholder="Ulangi password" required autocomplete="new-password">
    </div>

    <button type="submit" class="btn-rs-primary">
        Buat Akun &amp; Mulai Belajar
    </button>
</form>

<hr class="rs-divider">

<div class="rs-auth-link">
    Sudah punya akun?
    <a href="{{ route('login') }}">Masuk di sini</a>
</div>

@endsection
