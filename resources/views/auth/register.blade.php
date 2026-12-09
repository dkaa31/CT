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
        <label for="name"><i class="bi bi-person me-1"></i>Nama Lengkap</label>
        <input type="text" id="name" name="name"
            class="rs-input {{ $errors->has('name') ? 'is-invalid' : '' }}"
            value="{{ old('name') }}" placeholder="Contoh: Budi Santoso" required autofocus>
        @error('name')<span class="error-msg">{{ $message }}</span>@enderror
    </div>

    <div class="rs-form-group">
        <label for="nim"><i class="bi bi-credit-card me-1"></i>NIM</label>
        <input type="text" id="nim" name="nim"
            class="rs-input {{ $errors->has('nim') ? 'is-invalid' : '' }}"
            value="{{ old('nim') }}" placeholder="Contoh: 1267050065" required>
        @error('nim')<span class="error-msg">{{ $message }}</span>@enderror
    </div>

    <div class="rs-form-group">
        <label for="semester"><i class="bi bi-mortarboard me-1"></i>Semester Aktif</label>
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
        <label for="email"><i class="bi bi-envelope me-1"></i>Email</label>
        <input type="email" id="email" name="email"
            class="rs-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
            value="{{ old('email') }}" placeholder="mahasiswa@universitas.ac.id" required>
        @error('email')<span class="error-msg">{{ $message }}</span>@enderror
    </div>

    <div class="rs-form-group">
        <label for="password"><i class="bi bi-lock me-1"></i>Password</label>
        <input type="password" id="password" name="password"
            class="rs-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
            placeholder="Minimal 8 karakter" required autocomplete="new-password">
        @error('password')<span class="error-msg">{{ $message }}</span>@enderror
    </div>

    <div class="rs-form-group">
        <label for="password_confirmation"><i class="bi bi-lock-fill me-1"></i>Konfirmasi Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation"
            class="rs-input" placeholder="Ulangi password" required autocomplete="new-password">
    </div>

    <button type="submit" class="btn-rs-primary">
        <i class="bi bi-person-plus"></i>
        Buat Akun &amp; Mulai Belajar
    </button>
</form>

<hr class="rs-divider">

<div class="rs-auth-link">
    Sudah punya akun?
    <a href="{{ route('login') }}">Masuk di sini</a>
</div>

@endsection
