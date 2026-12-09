@extends('layouts.app')

@section('title', 'Admin Dashboard')

@push('styles')
<style>
    .rs-admin-header { margin-bottom: 24px; }
    .rs-admin-header .breadcrumb-label {
        font-size: 10px; font-weight: 700; letter-spacing: 0.8px;
        text-transform: uppercase; color: var(--rs-muted); margin-bottom: 4px;
    }
    .rs-admin-header h1 {
        font-size: 24px; font-weight: 800; color: var(--rs-black);
        letter-spacing: -0.5px; margin: 0 0 4px;
    }
    .rs-admin-header p { font-size: 13px; color: var(--rs-muted); margin: 0; }

    .rs-stat-card {
        background: var(--rs-white);
        border: 1.5px solid var(--rs-border);
        border-radius: 10px; padding: 20px 22px;
        height: 100%;
    }
    .rs-stat-card .sc-label {
        font-size: 10px; font-weight: 700; letter-spacing: 0.8px;
        text-transform: uppercase; color: var(--rs-muted); margin-bottom: 2px;
    }
    .rs-stat-card .sc-num {
        font-size: 36px; font-weight: 800; color: var(--rs-black);
        letter-spacing: -1px; line-height: 1; margin: 6px 0 4px;
    }
    .rs-stat-card .sc-desc { font-size: 12px; color: var(--rs-muted); }
    .rs-stat-card .sc-icon {
        font-size: 20px; color: var(--rs-muted);
    }

    .rs-info-card {
        background: var(--rs-white);
        border: 1.5px solid var(--rs-border);
        border-radius: 10px; padding: 20px 22px;
    }
    .rs-info-card .ic-title {
        font-size: 14px; font-weight: 700; color: var(--rs-black);
        margin-bottom: 4px;
    }
    .rs-info-card .ic-desc { font-size: 12px; color: var(--rs-muted); margin-bottom: 16px; }

    .rs-admin-action-row {
        display: flex; gap: 10px; flex-wrap: wrap; margin-top: 8px;
    }
</style>
@endpush

@section('content')

{{-- Header --}}
<div class="rs-admin-header d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
        <div class="breadcrumb-label">
            <i class="bi bi-shield-check me-1"></i>ADMIN PANEL &bull; RESTUDY
        </div>
        <h1>Dashboard Admin</h1>
        <p>Selamat datang, <strong>{{ auth()->user()->name }}</strong>. Pantau aktivitas sistem di sini.</p>
    </div>
    <div>
        <span style="font-size:11px;font-weight:700;padding:5px 12px;border-radius:20px;background:#e8f5e9;color:#2d6a4f;">
            <i class="bi bi-circle-fill me-1" style="font-size:7px;"></i>Sistem Aktif
        </span>
    </div>
</div>

{{-- Statistik --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="rs-stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div class="sc-label">Total Mahasiswa</div>
                <i class="bi bi-people sc-icon"></i>
            </div>
            <div class="sc-num">{{ $totalMahasiswa }}</div>
            <div class="sc-desc">Akun mahasiswa terdaftar</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="rs-stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div class="sc-label">Semester 1</div>
                <i class="bi bi-mortarboard sc-icon"></i>
            </div>
            <div class="sc-num">{{ \App\Models\User::where('role','mahasiswa')->where('semester','1')->count() }}</div>
            <div class="sc-desc">Mahasiswa baru aktif</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="rs-stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div class="sc-label">Daftar Hari Ini</div>
                <i class="bi bi-person-plus sc-icon"></i>
            </div>
            <div class="sc-num">{{ \App\Models\User::where('role','mahasiswa')->whereDate('created_at', today())->count() }}</div>
            <div class="sc-desc">Registrasi baru hari ini</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="rs-stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div class="sc-label">Total Admin</div>
                <i class="bi bi-shield sc-icon"></i>
            </div>
            <div class="sc-num">{{ \App\Models\User::where('role','admin')->count() }}</div>
            <div class="sc-desc">Akun administrator</div>
        </div>
    </div>
</div>

{{-- Aksi Cepat --}}
<div class="row g-3">
    <div class="col-md-6">
        <div class="rs-info-card">
            <div class="ic-title"><i class="bi bi-people me-2"></i>Manajemen Mahasiswa</div>
            <div class="ic-desc">Lihat daftar seluruh mahasiswa yang terdaftar di sistem Restudy.</div>
            <div class="rs-admin-action-row">
                <a href="{{ route('admin.mahasiswa') }}" class="btn btn-rs-primary btn-sm">
                    <i class="bi bi-list-ul me-1"></i>Lihat Semua Mahasiswa
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="rs-info-card">
            <div class="ic-title"><i class="bi bi-info-circle me-2"></i>Informasi Sistem</div>
            <div class="ic-desc">Detail konfigurasi dan versi aplikasi Restudy yang sedang berjalan.</div>
            <div class="mt-2">
                <div style="font-size:12px;color:var(--rs-muted);display:flex;flex-direction:column;gap:4px;">
                    <span><strong style="color:var(--rs-black);">Versi:</strong> Restudy Lo-Fi v1.0</span>
                    <span><strong style="color:var(--rs-black);">Framework:</strong> Laravel {{ app()->version() }}</span>
                    <span><strong style="color:var(--rs-black);">Environment:</strong> {{ config('app.env') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
