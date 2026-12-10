@extends('layouts.app')

@section('title', 'Beranda')

@push('styles')
<style>
    /* ── HEADER SECTION ── */
    .rs-page-header {
        margin-bottom: 20px;
    }
    .rs-semester-badge {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: var(--rs-muted);
    }
    .rs-semester-badge .dot {
        display: inline-block;
        width: 6px; height: 6px;
        background: #2d6a4f;
        border-radius: 50%;
        margin-right: 5px;
        vertical-align: middle;
    }
    .rs-greeting {
        font-size: 26px;
        font-weight: 800;
        letter-spacing: -0.5px;
        color: var(--rs-black);
        margin: 2px 0 4px;
    }
    .rs-greeting .role-tag {
        font-size: 14px;
        font-weight: 400;
        color: var(--rs-muted);
    }
    .rs-date-info {
        font-size: 12px;
        color: var(--rs-muted);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .rs-date-info .week-badge {
        background: var(--rs-black);
        color: var(--rs-white);
        font-size: 10px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 4px;
        letter-spacing: 0.3px;
    }
    .rs-sks-box {
        text-align: right;
    }
    .rs-sks-box .sks-label {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        color: var(--rs-muted);
    }
    .rs-sks-box .sks-value {
        font-size: 18px;
        font-weight: 800;
        color: var(--rs-black);
    }

    /* ── INDEKS KESEIMBANGAN ── */
    .rs-balance-card {
        background: var(--rs-white);
        border: 1.5px solid var(--rs-border);
        border-radius: 10px;
        padding: 16px 20px;
        margin-bottom: 16px;
    }
    .rs-balance-bar {
        display: flex;
        height: 28px;
        border-radius: 6px;
        overflow: hidden;
        margin: 10px 0 6px;
    }
    .rs-balance-bar .seg-belajar {
        background: var(--rs-black);
        display: flex;
        align-items: center;
        padding: 0 10px;
        font-size: 11px;
        font-weight: 700;
        color: var(--rs-white);
        letter-spacing: 0.3px;
    }
    .rs-balance-bar .seg-istirahat {
        background: var(--rs-mid);
        display: flex;
        align-items: center;
        justify-content: flex-end;
        padding: 0 10px;
        font-size: 11px;
        font-weight: 700;
        color: var(--rs-white);
        letter-spacing: 0.3px;
        flex: 1;
    }
    .rs-balance-bar .seg-rekom {
        background: var(--rs-muted);
        display: flex;
        align-items: center;
        padding: 0 8px;
        font-size: 10px;
        color: var(--rs-white);
        white-space: nowrap;
    }
    .rs-balance-meta {
        display: flex;
        justify-content: space-between;
        font-size: 11px;
        color: var(--rs-muted);
    }
    .rs-balance-meta .meta-item {
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .rs-balance-meta .meta-dot {
        width: 8px; height: 8px;
        border-radius: 2px;
        display: inline-block;
    }

    /* ── ALOKASI CARDS ── */
    .rs-alloc-card {
        background: var(--rs-white);
        border: 1.5px solid var(--rs-border);
        border-radius: 10px;
        padding: 18px 20px;
        height: 100%;
    }
    .rs-alloc-card .alloc-label {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        color: var(--rs-muted);
        margin-bottom: 2px;
    }
    .rs-alloc-card .alloc-title {
        font-size: 14px;
        font-weight: 700;
        color: var(--rs-black);
        margin-bottom: 10px;
    }
    .rs-alloc-card .alloc-time {
        font-size: 32px;
        font-weight: 800;
        color: var(--rs-black);
        letter-spacing: -1px;
        line-height: 1;
        margin-bottom: 4px;
    }
    .rs-alloc-card .alloc-time span {
        font-size: 14px;
        font-weight: 500;
        letter-spacing: 0;
    }
    .rs-alloc-card .alloc-target {
        font-size: 11px;
        color: var(--rs-muted);
        margin-bottom: 10px;
    }
    .rs-alloc-card .alloc-progress-label {
        display: flex;
        justify-content: space-between;
        font-size: 11px;
        color: var(--rs-muted);
        margin-bottom: 4px;
    }
    .rs-alloc-card .icon-box {
        width: 32px; height: 32px;
        background: var(--rs-light);
        border-radius: 7px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        color: var(--rs-black);
    }

    /* ── MODUL SESI ── */
    .rs-session-card {
        background: var(--rs-white);
        border: 1.5px solid var(--rs-border);
        border-radius: 10px;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 16px;
    }
    .rs-session-card .session-icon {
        width: 44px; height: 44px;
        background: var(--rs-black);
        color: var(--rs-white);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .rs-session-card .session-info {
        flex: 1;
    }
    .rs-session-card .session-info .s-label {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        color: var(--rs-muted);
    }
    .rs-session-card .session-info .s-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--rs-black);
        margin: 1px 0 2px;
    }
    .rs-session-card .session-info .s-desc {
        font-size: 12px;
        color: var(--rs-muted);
    }
    .rs-session-card .session-actions {
        display: flex;
        gap: 8px;
        align-items: center;
        flex-shrink: 0;
    }

    /* ── RIWAYAT SESI ── */
    .rs-activity-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    .rs-activity-header h6 {
        font-size: 14px;
        font-weight: 700;
        color: var(--rs-black);
        margin: 0;
    }
    .rs-activity-header a {
        font-size: 12px;
        color: var(--rs-muted);
        text-decoration: none;
        font-weight: 500;
    }
    .rs-activity-header a:hover { color: var(--rs-black); }

    .rs-activity-item {
        background: var(--rs-white);
        border: 1.5px solid var(--rs-border);
        border-radius: 8px;
        padding: 12px 16px;
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 8px;
        transition: border-color 0.15s;
    }
    .rs-activity-item:hover { border-color: var(--rs-muted); }

    .rs-activity-item .act-icon {
        width: 36px; height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        flex-shrink: 0;
    }
    .rs-activity-item .act-icon.study  { background: var(--rs-black); color: var(--rs-white); }
    .rs-activity-item .act-icon.break  { background: var(--rs-light); color: var(--rs-muted); border: 1.5px solid var(--rs-border); }
    .rs-activity-item .act-icon.book   { background: var(--rs-light); color: var(--rs-black); border: 1.5px solid var(--rs-border); }

    .rs-activity-item .act-info { flex: 1; min-width: 0; }
    .rs-activity-item .act-info .act-title {
        font-size: 13px;
        font-weight: 600;
        color: var(--rs-black);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .rs-activity-item .act-info .act-sub {
        font-size: 11px;
        color: var(--rs-muted);
        margin-top: 1px;
    }
    .rs-activity-item .act-meta {
        text-align: right;
        flex-shrink: 0;
    }
    .rs-activity-item .act-meta .act-duration {
        font-size: 13px;
        font-weight: 700;
        color: var(--rs-black);
    }
    .rs-activity-item .act-meta .act-time {
        font-size: 11px;
        color: var(--rs-muted);
    }

    .rs-activity-item .act-badge {
        font-size: 9px;
        font-weight: 700;
        padding: 2px 6px;
        border-radius: 3px;
        letter-spacing: 0.5px;
        margin-right: 6px;
        vertical-align: middle;
    }
    .rs-activity-item .act-badge.jeda {
        background: var(--rs-light);
        color: var(--rs-muted);
        border: 1px solid var(--rs-border);
    }

    .rs-empty-hint {
        text-align: center;
        padding: 20px;
        font-size: 12px;
        color: var(--rs-muted);
        border: 1.5px dashed var(--rs-border);
        border-radius: 8px;
    }

    /* ── RESPONSIVE BERANDA ── */
    @media (max-width: 991.98px) {
        .rs-sks-box { display: none; }
        .rs-greeting { font-size: 20px; }
        .rs-balance-bar .seg-rekom { display: none; }
        .rs-session-card { flex-wrap: wrap; gap: 10px; }
        .rs-session-card .session-actions { width: 100%; justify-content: flex-end; }
    }
    @media (max-width: 767.98px) {
        .rs-alloc-card .alloc-time { font-size: 28px; }
        .rs-session-card .session-info { min-width: 0; }
        .rs-quick-stats { overflow-x: auto; -webkit-overflow-scrolling: touch; }
    }
    @media (max-width: 575.98px) {
        .rs-page-header { flex-direction: column; gap: 8px; }
        .rs-greeting { font-size: 18px; }
        .rs-balance-bar { height: 36px; }
        .rs-balance-bar .seg-belajar,
        .rs-balance-bar .seg-istirahat { font-size: 10px; padding: 0 6px; }
        .rs-alloc-card .alloc-time { font-size: 24px; }
        .rs-activity-item { flex-wrap: wrap; gap: 6px; }
        .rs-activity-item .act-info .act-title { font-size: 12px; }
        .rs-activity-item .act-meta {
            width: 100%; text-align: left;
            border-top: 1px solid var(--rs-border);
            padding-top: 6px; display: flex; gap: 10px; align-items: center;
        }
        .rs-session-card .session-actions { flex-direction: column; width: 100%; }
        .rs-session-card .session-actions a { width: 100%; justify-content: center; text-align: center; }
        .rs-balance-meta { flex-direction: column; gap: 4px; }
    }
</style>
@endpush

@section('content')

{{-- ══ HEADER ══ --}}
<div class="rs-page-header d-flex justify-content-between align-items-start">
    <div>
        <div class="rs-semester-badge">
            <span class="dot"></span>
            SEMESTER 1 GASAL &bull; BLUEPRINT HARIAN
        </div>
        <div class="rs-greeting">
            Halo, {{ auth()->user()->name }}
            <span class="role-tag">(Mhs. Semester {{ auth()->user()->semester ?? '1' }})</span>
        </div>
        <div class="rs-date-info">
            <i class="bi bi-calendar3"></i>
            {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
            <span class="week-badge">
    @if(auth()->user()->pekan_kuliah)
        Pekan ke-{{ auth()->user()->pekan_kuliah }} Perkuliahan
    @else
        Pekan {{ ceil(\Carbon\Carbon::now()->dayOfYear / 7) }}
    @endif
</span>
        </div>
    </div>
    <div class="rs-sks-box">
        <div class="sks-label">Beban Bebas SKS</div>
        <div class="sks-value">21 SKS Aktif &nbsp;<i class="bi bi-building-fill-gear" style="font-size:16px;"></i></div>
    </div>
</div>

{{-- ══ INDEKS RASIO KESEIMBANGAN ══ --}}
<div class="rs-balance-card">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <span class="rs-label">
                <span style="display:inline-block;width:7px;height:7px;background:#0d0d0d;border-radius:50%;margin-right:5px;vertical-align:middle;"></span>
                INDEKS RASIO KESEIMBANGAN
            </span>
        </div>
        <span class="rs-status-badge {{ $catatanHariIni ? $catatanHariIni->status_class : 'seimbang' }}">
            <i class="bi bi-bar-chart-fill me-1"></i>STATUS HARI INI: {{ $catatanHariIni ? $catatanHariIni->status_harian : 'SEIMBANG' }}
        </span>
    </div>

    <div class="rs-balance-bar mt-2">
        <div class="seg-belajar" style="width:50%;">
            BELAJAR (50%) &nbsp;&nbsp; 3.75 Jam
        </div>
        <div class="seg-rekom">
            1.25 Jam Rekom.
        </div>
        <div class="seg-istirahat">
            ISTIRAHAT (50%)
        </div>
    </div>

    <div class="rs-balance-meta">
        <div class="meta-item">
            <span class="meta-dot" style="background:var(--rs-black);"></span>
            <span>Fokus Belajar &amp; Praktikum</span>
            <span class="ms-2" style="color:#2d6a4f;font-size:10px;">Pola aktivitasmu terjaga dengan baik hari ini</span>
        </div>
        <div class="meta-item">
            <span class="meta-dot" style="background:var(--rs-mid);"></span>
            <span>Jeda &amp; Pemulihan Energi</span>
        </div>
    </div>
</div>

{{-- ══ ALOKASI AKADEMIK + PEMULIHAN MENTAL ══ --}}
<div class="row g-3 mb-3">

    {{-- Waktu Belajar --}}
    <div class="col-md-6">
        <div class="rs-alloc-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="alloc-label">Alokasi Akademik</div>
                    <div class="alloc-title">Waktu Belajar Hari Ini</div>
                </div>
                <div class="icon-box"><i class="bi bi-book-fill"></i></div>
            </div>
            <div class="alloc-time">
                {{ intdiv($totalBelajarMenit, 60) }} <span>Jam</span> {{ $totalBelajarMenit % 60 }} <span>Menit</span>
            </div>
            <div class="alloc-target">
                <i class="bi bi-flag me-1"></i>Target Harian: {{ intdiv($targetBelajarMenit, 60) }} Jam
                @if($totalBelajarMenit < $targetBelajarMenit)
                    (Kurang {{ $targetBelajarMenit - $totalBelajarMenit }} menit)
                @else
                    (Tercapai!)
                @endif
            </div>
            <div class="alloc-progress-label">
                <span>Capaian Target Belajar</span>
                <span style="font-weight:700;color:var(--rs-black);">{{ $pctBelajar }}%</span>
            </div>
            <div class="rs-progress">
                <div class="fill" style="width:{{ $pctBelajar }}%;"></div>
            </div>
        </div>
    </div>

    {{-- Waktu Istirahat --}}
    <div class="col-md-6">
        <div class="rs-alloc-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="alloc-label">Pemulihan Mental</div>
                    <div class="alloc-title">Waktu Istirahat</div>
                </div>
                <div class="icon-box"><i class="bi bi-moon-stars-fill"></i></div>
            </div>
            <div class="alloc-time">
                {{ intdiv($totalIstirahatMenit, 60) }} <span>Jam</span> {{ $totalIstirahatMenit % 60 }} <span>Menit</span>
            </div>
            <div class="alloc-target">
                <i class="bi bi-clock-history me-1"></i>Rekomendasi jeda: {{ intdiv($targetIstirahatMenit, 60) }} Jam {{ $targetIstirahatMenit % 60 }} Menit
            </div>
            <div class="alloc-progress-label">
                <span>Alokasi Istirahat Terpenuhi</span>
                <span style="font-weight:700;color:var(--rs-black);">{{ $pctIstirahat }}%</span>
            </div>
            <div class="rs-progress">
                <div class="fill muted" style="width:{{ $pctIstirahat }}%;"></div>
            </div>
        </div>
    </div>

</div>

{{-- ══ MODUL SESI BELAJAR MANDIRI ══ --}}
<div class="rs-session-card">
    <div class="session-icon">
        <i class="bi bi-stopwatch-fill"></i>
    </div>
    <div class="session-info">
        <div class="s-label">Modul Pengatur Fokus</div>
        <div class="s-title">Sesi Belajar Mandiri</div>
        <div class="s-desc">Mulai sesi fokus belajar sekarang dengan interval timer otomatis.</div>
    </div>
    <div class="session-actions">
        <a href="#" class="btn btn-rs-outline btn-sm">
            <i class="bi bi-pause-circle me-1"></i>Ambil Jeda (10m)
        </a>
        <a href="{{ route('timer') }}" class="btn btn-rs-primary btn-sm">
            <i class="bi bi-play-fill me-1"></i>Mulai Belajar
        </a>
    </div>
</div>

{{-- ══ AKTIVITAS TERKINI & RIWAYAT SESI ══ --}}
<div class="rs-activity-header">
    <h6><i class="bi bi-clock-history me-2"></i>Aktivitas Terkini &amp; Riwayat Sesi</h6>
    <a href="{{ route('catat') }}">Lihat Semua Catatan &rarr;</a>
</div>

@forelse($riwayatHariIni as $sesi)
<div class="rs-activity-item">
    <div class="act-icon {{ $sesi->tipe === 'jeda' ? 'break' : 'study' }}">
        <i class="bi bi-{{ $sesi->tipe === 'jeda' ? 'cup-hot' : 'code-slash' }}"></i>
    </div>
    <div class="act-info">
        <div class="act-title">
            @if($sesi->kode_mk)
                <span style="font-size:10px;background:var(--rs-light);border:1px solid var(--rs-border);padding:1px 5px;border-radius:3px;font-weight:700;margin-right:6px;color:var(--rs-muted);">{{ $sesi->kode_mk }}</span>
            @endif
            {{ $sesi->nama_sesi }}
        </div>
        <div class="act-sub">
            {{ $sesi->tipe === 'jeda' ? 'Istirahat & Pemulihan' : 'Sesi Belajar' }}
            @if($sesi->catatan_cepat)
                &bull; {{ Str::limit($sesi->catatan_cepat, 40) }}
            @endif
        </div>
    </div>
    <div class="act-meta">
        <div class="act-duration">{{ $sesi->durasi_format }}</div>
        <div class="act-time">
            {{ $sesi->mulai_jam ? \Carbon\Carbon::parse($sesi->mulai_jam)->format('H:i') : '--' }}
            –
            {{ $sesi->selesai_jam ? \Carbon\Carbon::parse($sesi->selesai_jam)->format('H:i') : '--' }}
        </div>
    </div>
</div>
@empty
<div class="rs-empty-hint">
    <i class="bi bi-plus-circle me-1"></i>
    Belum ada sesi tercatat hari ini. Tekan <strong>"Mulai Belajar"</strong> untuk mencatat sesi baru.
</div>
@endforelse

@if($riwayatHariIni->count() > 0)
<div class="rs-empty-hint" style="margin-top:8px;">
    <i class="bi bi-info-circle me-1"></i>
    Semua sesi tersimpan di database. Lihat ringkasan mingguan di halaman
    <a href="{{ route('ringkasan') }}" style="color:var(--rs-black);font-weight:600;">Ringkasan</a>.
</div>
@endif

@endsection
