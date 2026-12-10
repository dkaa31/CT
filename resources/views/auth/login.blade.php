@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')

<h1>Selamat Datang</h1>
<p class="auth-desc">Masuk ke akun Restudy untuk melanjutkan sesi belajarmu.</p>

{{-- Error --}}
@if ($errors->any())
    <div class="rs-alert-error">
        <i class="bi bi-exclamation-circle me-1"></i>
        {{ $errors->first() }}
    </div>
@endif

{{-- Session Status --}}
@if (session('status'))
    <div class="rs-alert-success">
        <i class="bi bi-check-circle me-1"></i>
        {{ session('status') }}
    </div>
@endif

<form method="POST" action="{{ route('login') }}">
    @csrf

    <div class="rs-form-group">
        <label for="login">Email atau Username</label>
        <input type="text" id="login" name="login" class="rs-input {{ $errors->has('login') ? 'is-invalid' : '' }}"
            value="{{ old('login') }}" placeholder="email@kampus.ac.id atau username" required autofocus
            autocomplete="username" autocapitalize="none" spellcheck="false">
        @error('login')
            <span class="error-msg">{{ $message }}</span>
        @enderror
    </div>

    <div class="rs-form-group">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <label for="password" class="mb-0">Password</label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" style="font-size:11px;color:#8a8a8a;text-decoration:none;">Lupa password?</a>
            @endif
        </div>
        <input type="password" id="password" name="password" class="rs-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
            placeholder="Masukkan password" required autocomplete="current-password">
        @error('password')
            <span class="error-msg">{{ $message }}</span>
        @enderror
    </div>

    <div class="d-flex align-items-center gap-2 mb-16" style="margin-bottom:16px;">
        <input type="checkbox" id="remember" name="remember" style="accent-color:#0d0d0d;width:14px;height:14px;cursor:pointer;">
        <label for="remember" style="font-size:12px;color:#8a8a8a;cursor:pointer;margin:0;">Ingat saya di perangkat ini</label>
    </div>

    <button type="submit" class="btn-rs-primary">
        Masuk ke Restudy
    </button>
</form>

<hr class="rs-divider">

<div class="rs-auth-link">
    Belum punya akun?
    <a href="{{ route('register') }}">Daftar sebagai Mahasiswa</a>
</div>

@endsection
