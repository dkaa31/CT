@extends('layouts.app')

@section('title', 'Daftar Mahasiswa')

@push('styles')
<style>
    .rs-table-card {
        background: var(--rs-white);
        border: 1.5px solid var(--rs-border);
        border-radius: 10px; overflow: hidden;
    }
    .rs-table-card .tc-header {
        padding: 16px 20px;
        border-bottom: 1.5px solid var(--rs-border);
        display: flex; justify-content: space-between; align-items: center;
        flex-wrap: wrap; gap: 10px;
    }
    .rs-table-card .tc-title { font-size: 14px; font-weight: 700; color: var(--rs-black); }
    .rs-table-card .tc-count {
        font-size: 11px; font-weight: 700;
        background: var(--rs-light); color: var(--rs-muted);
        padding: 3px 8px; border-radius: 4px; border: 1px solid var(--rs-border);
    }
    table { width: 100%; border-collapse: collapse; }
    thead th {
        font-size: 10px; font-weight: 700; letter-spacing: 0.8px;
        text-transform: uppercase; color: var(--rs-muted);
        padding: 10px 16px; background: var(--rs-light);
        border-bottom: 1.5px solid var(--rs-border);
        text-align: left; white-space: nowrap;
    }
    tbody tr { border-bottom: 1px solid var(--rs-border); transition: background 0.1s; }
    tbody tr:last-child { border-bottom: none; }
    tbody tr:hover { background: var(--rs-light); }
    tbody td { font-size: 13px; color: var(--rs-black); padding: 12px 16px; }
    .rs-role-pill {
        font-size: 10px; font-weight: 700;
        padding: 2px 8px; border-radius: 4px;
        background: var(--rs-black); color: var(--rs-white);
    }
    .rs-sem-pill {
        font-size: 11px; font-weight: 600;
        color: var(--rs-muted);
    }
    .rs-empty-row td {
        text-align: center; padding: 32px;
        font-size: 13px; color: var(--rs-muted);
    }
    @media (max-width: 767px) {
        thead th:nth-child(4),
        tbody td:nth-child(4) { display: none; }
    }
    @media (max-width: 575px) {
        thead th:nth-child(3),
        tbody td:nth-child(3) { display: none; }
    }
</style>
@endpush

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <div style="font-size:10px;font-weight:700;letter-spacing:0.8px;text-transform:uppercase;color:var(--rs-muted);margin-bottom:4px;">
            <i class="bi bi-shield-check me-1"></i>ADMIN PANEL &bull; MANAJEMEN AKUN
        </div>
        <h1 style="font-size:24px;font-weight:800;color:var(--rs-black);letter-spacing:-0.5px;margin:0;">
            Daftar Mahasiswa
        </h1>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-rs-outline btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Dashboard
    </a>
</div>

<div class="rs-table-card">
    <div class="tc-header">
        <span class="tc-title"><i class="bi bi-people me-2"></i>Semua Mahasiswa Terdaftar</span>
        <span class="tc-count">{{ $mahasiswaList->count() }} mahasiswa</span>
    </div>

    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama &amp; NIM</th>
                    <th>Email</th>
                    <th>Semester</th>
                    <th>Bergabung</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mahasiswaList as $i => $mhs)
                <tr>
                    <td style="color:var(--rs-muted);font-weight:600;">{{ $i + 1 }}</td>
                    <td>
                        <div style="font-weight:700;">{{ $mhs->name }}</div>
                        <div style="font-size:11px;color:var(--rs-muted);">NIM: {{ $mhs->nim ?? '-' }}</div>
                    </td>
                    <td style="color:var(--rs-muted);">{{ $mhs->email }}</td>
                    <td><span class="rs-sem-pill">Sem {{ $mhs->semester ?? '-' }}</span></td>
                    <td style="color:var(--rs-muted);font-size:12px;">{{ $mhs->created_at->format('d M Y') }}</td>
                    <td><span class="rs-role-pill">Mahasiswa</span></td>
                </tr>
                @empty
                <tr class="rs-empty-row">
                    <td colspan="6">
                        <i class="bi bi-people" style="font-size:24px;display:block;margin-bottom:8px;"></i>
                        Belum ada mahasiswa yang terdaftar.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
