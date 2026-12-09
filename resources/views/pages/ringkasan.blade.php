@extends('layouts.app')

@section('title', 'Ringkasan Mingguan')

@push('styles')
<style>
    /* ── PAGE HEADER ── */
    .rs-ring-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 24px;
    }
    .rs-ring-header .breadcrumb-label {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        color: var(--rs-muted);
        margin-bottom: 4px;
    }
    .rs-ring-header h1 {
        font-size: 26px;
        font-weight: 800;
        color: var(--rs-black);
        letter-spacing: -0.5px;
        margin: 0 0 4px;
    }
    .rs-ring-header .ring-desc {
        font-size: 13px;
        color: var(--rs-muted);
    }
    .rs-ring-header .header-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .rs-week-selector {
        font-size: 12px;
        font-weight: 600;
        color: var(--rs-black);
        border: 1.5px solid var(--rs-border);
        border-radius: 7px;
        padding: 7px 12px;
        background: var(--rs-white);
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* ── METRIK CARDS ── */
    .rs-metric-card {
        background: var(--rs-white);
        border: 1.5px solid var(--rs-border);
        border-radius: 10px;
        padding: 18px 20px;
        height: 100%;
    }
    .rs-metric-card .metric-label {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        color: var(--rs-muted);
        margin-bottom: 2px;
    }
    .rs-metric-card .metric-title {
        font-size: 12px;
        font-weight: 600;
        color: var(--rs-black);
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .rs-metric-card .metric-value {
        font-size: 32px;
        font-weight: 800;
        color: var(--rs-black);
        letter-spacing: -1px;
        line-height: 1;
        margin-bottom: 4px;
    }
    .rs-metric-card .metric-value .unit {
        font-size: 14px;
        font-weight: 500;
        letter-spacing: 0;
    }
    .rs-metric-card .metric-trend {
        font-size: 11px;
        color: #2d6a4f;
        font-weight: 600;
        margin-bottom: 8px;
    }
    .rs-metric-card .metric-sub {
        font-size: 11px;
        color: var(--rs-muted);
    }
    .rs-metric-card .metric-icon {
        font-size: 18px;
        color: var(--rs-muted);
    }
    .rs-metric-card .metric-pct {
        font-size: 11px;
        color: var(--rs-muted);
        margin-top: 6px;
        display: flex;
        justify-content: space-between;
    }

    /* ── BAR CHART ── */
    .rs-chart-card {
        background: var(--rs-white);
        border: 1.5px solid var(--rs-border);
        border-radius: 10px;
        padding: 20px 24px;
        margin-bottom: 16px;
    }
    .rs-chart-card .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 4px;
    }
    .rs-chart-card .chart-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--rs-black);
        margin-bottom: 2px;
    }
    .rs-chart-card .chart-desc {
        font-size: 11px;
        color: var(--rs-muted);
        margin-bottom: 16px;
    }
    .rs-chart-legend {
        display: flex;
        gap: 16px;
        font-size: 11px;
        color: var(--rs-muted);
        margin-bottom: 16px;
    }
    .rs-chart-legend .leg-item {
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .rs-chart-legend .leg-dot {
        width: 10px; height: 10px;
        border-radius: 2px;
        display: inline-block;
    }

    /* Bar chart container */
    .rs-bar-chart {
        display: flex;
        align-items: flex-end;
        gap: 0;
        height: 160px;
        padding-bottom: 0;
        border-bottom: 2px solid var(--rs-border);
        position: relative;
    }

    /* Target line */
    .rs-bar-chart .target-line {
        position: absolute;
        left: 0; right: 0;
        border-top: 2px dashed var(--rs-muted);
        display: flex;
        align-items: center;
    }
    .rs-bar-chart .target-line span {
        background: var(--rs-white);
        font-size: 10px;
        font-weight: 700;
        color: var(--rs-muted);
        padding: 0 4px;
        margin-left: 4px;
    }

    .rs-bar-group {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 2px;
        position: relative;
    }

    .rs-bar-group .bar-wrap {
        display: flex;
        align-items: flex-end;
        gap: 3px;
        height: 140px;
    }

    .rs-bar {
        width: 16px;
        border-radius: 3px 3px 0 0;
        transition: height 0.4s ease;
    }
    .rs-bar.belajar  { background: var(--rs-black); }
    .rs-bar.istirahat { background: var(--rs-muted); opacity: 0.6; }

    .rs-bar-group .bar-label {
        font-size: 11px;
        font-weight: 700;
        color: var(--rs-black);
        margin-top: 8px;
    }
    .rs-bar-group .bar-sub {
        font-size: 10px;
        color: var(--rs-muted);
        margin-top: 1px;
    }
    .rs-bar-group.today .bar-label {
        color: var(--rs-black);
    }
    .rs-bar-group.today .bar-wrap .rs-bar.belajar {
        background: var(--rs-black);
        outline: 2px solid var(--rs-black);
        outline-offset: 1px;
    }

    /* ── BOTTOM PANELS ── */
    .rs-panel-card {
        background: var(--rs-white);
        border: 1.5px solid var(--rs-border);
        border-radius: 10px;
        padding: 18px 20px;
        height: 100%;
    }
    .rs-panel-card .panel-title {
        font-size: 14px;
        font-weight: 700;
        color: var(--rs-black);
        margin-bottom: 2px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .rs-panel-card .panel-desc {
        font-size: 11px;
        color: var(--rs-muted);
        margin-bottom: 14px;
    }

    /* Fokus & Kelelahan mini chart */
    .rs-mini-chart {
        position: relative;
        height: 60px;
        margin-bottom: 12px;
    }
    .rs-mini-chart svg { width: 100%; height: 60px; }
    .rs-mini-chart .mc-label {
        font-size: 10px;
        font-weight: 700;
        color: var(--rs-muted);
        letter-spacing: 0.5px;
    }
    .rs-mini-chart-wrap {
        background: var(--rs-light);
        border-radius: 8px;
        padding: 10px 12px;
        margin-bottom: 10px;
    }
    .rs-mini-chart-wrap .mc-top {
        display: flex;
        justify-content: space-between;
        font-size: 10px;
        color: var(--rs-muted);
        margin-bottom: 6px;
    }
    .rs-mini-chart-wrap .mc-top .trend {
        font-weight: 700;
        color: #2d6a4f;
    }

    .rs-fokus-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 7px 0;
        border-bottom: 1px solid var(--rs-border);
        font-size: 12px;
    }
    .rs-fokus-row:last-child { border-bottom: none; }
    .rs-fokus-row .fr-label { color: var(--rs-muted); display: flex; align-items: center; gap: 6px; }
    .rs-fokus-row .fr-dot   { width: 7px; height: 7px; border-radius: 50%; background: var(--rs-black); }
    .rs-fokus-row .fr-value { font-weight: 700; color: var(--rs-black); }

    /* Gangguan bars */
    .rs-gangguan-bar {
        margin-bottom: 14px;
    }
    .rs-gangguan-bar .gb-header {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 5px;
    }
    .rs-gangguan-bar .gb-num {
        width: 20px; height: 20px;
        background: var(--rs-black);
        color: var(--rs-white);
        font-size: 10px;
        font-weight: 800;
        border-radius: 4px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .rs-gangguan-bar .gb-title {
        font-size: 13px;
        font-weight: 700;
        color: var(--rs-black);
        flex: 1;
    }
    .rs-gangguan-bar .gb-pct {
        font-size: 12px;
        font-weight: 800;
        color: var(--rs-black);
    }
    .rs-gangguan-bar .gb-sub {
        font-size: 11px;
        color: var(--rs-muted);
        margin: 2px 0 6px 28px;
    }
    .rs-gangguan-bar .gb-track {
        height: 6px;
        background: var(--rs-border);
        border-radius: 10px;
        overflow: hidden;
    }
    .rs-gangguan-bar .gb-fill {
        height: 100%;
        background: var(--rs-black);
        border-radius: 10px;
    }

    /* ── REKOMENDASI ── */
    .rs-rekomendasi {
        background: var(--rs-black);
        color: var(--rs-white);
        border-radius: 10px;
        padding: 18px 20px;
        display: flex;
        align-items: flex-start;
        gap: 14px;
        margin-top: 16px;
    }
    .rs-rekomendasi .reko-icon {
        width: 36px; height: 36px;
        background: rgba(255,255,255,0.15);
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
        margin-top: 2px;
    }
    .rs-rekomendasi .reko-label {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.8px;
        opacity: 0.7;
        margin-bottom: 4px;
    }
    .rs-rekomendasi .reko-text {
        font-size: 13px;
        line-height: 1.6;
        opacity: 0.9;
    }
    .rs-rekomendasi .reko-btn {
        margin-left: auto;
        flex-shrink: 0;
        background: var(--rs-white);
        color: var(--rs-black);
        border: none;
        border-radius: 7px;
        padding: 9px 14px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
        align-self: center;
        transition: opacity 0.15s;
    }
    .rs-rekomendasi .reko-btn:hover { opacity: 0.85; }

    /* ── BOTTOM NAV ── */
    .rs-bottom-nav {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 20px;
        background: var(--rs-white);
        border: 1.5px solid var(--rs-border);
        border-radius: 10px;
        margin-top: 16px;
    }
    .rs-bottom-nav .bn-links {
        display: flex;
        gap: 20px;
    }
    .rs-bottom-nav .bn-links a {
        font-size: 12px;
        font-weight: 500;
        color: var(--rs-muted);
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .rs-bottom-nav .bn-links a.active,
    .rs-bottom-nav .bn-links a:hover { color: var(--rs-black); font-weight: 700; }
    .rs-bottom-nav .bn-sync {
        font-size: 11px;
        color: #2d6a4f;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .bn-dot { width: 7px; height: 7px; background: #2d6a4f; border-radius: 50%; display: inline-block; }

    /* ── RESPONSIVE RINGKASAN ── */
    @media (max-width: 991.98px) {
        .rs-ring-header { flex-direction: column; gap: 12px; align-items: flex-start; }
        .rs-ring-header .header-actions { width: 100%; flex-wrap: wrap; }
        .rs-week-selector { flex: 1; justify-content: center; }
        .rs-chart-card .chart-header { flex-direction: column; gap: 8px; }
        .rs-chart-legend { flex-wrap: wrap; gap: 8px; }
    }
    @media (max-width: 767.98px) {
        .rs-bar-group .bar-label { font-size: 10px; }
        .rs-bar-group .bar-sub   { font-size: 9px; }
        .rs-bar { width: 12px; }
        .rs-bottom-nav { flex-direction: column; gap: 10px; align-items: flex-start; }
        .rs-bottom-nav .bn-links { flex-wrap: wrap; gap: 10px; }
        .rs-rekomendasi { flex-direction: column; gap: 12px; }
        .rs-rekomendasi .reko-btn { width: 100%; text-align: center; }
    }
    @media (max-width: 575.98px) {
        .rs-metric-card .metric-value { font-size: 24px; }
        .rs-bar-chart { height: 120px; }
        .rs-bar { width: 10px; }
        .rs-bar-group { gap: 1px; }
        .rs-bottom-nav { display: none; }
    }
</style>
@endpush

@section('content')

{{-- Flash success --}}
@if(session('success'))
<div style="background:#e8f5e9;border:1.5px solid #a5d6a7;border-radius:8px;padding:12px 16px;margin-bottom:16px;font-size:13px;color:#2d6a4f;display:flex;align-items:center;gap:8px;">
    <i class="bi bi-check-circle-fill"></i>
    {{ session('success') }}
</div>
@endif

{{-- ══ PAGE HEADER ══ --}}
<div class="rs-ring-header">
    <div>
        <div class="breadcrumb-label">
            <i class="bi bi-graph-up me-1"></i>ANALITIK &bull; SEMESTER {{ auth()->user()->semester ?? 1 }} {{ now()->month >= 7 && now()->month <= 12 ? 'GANJIL' : 'GENAP' }}
        </div>
        <h1>Ringkasan Mingguan</h1>
        <p class="ring-desc">Evaluasi ritme belajar terstruktur, kuantitas istirahat, dan indikator beban kognitif 7 hari.</p>
    </div>
    <div class="header-actions">
        <div class="rs-week-selector">
            <i class="bi bi-calendar3"></i>
            Minggu Ini ({{ $startDate->format('j M') }} – {{ $endDate->format('j M Y') }})
            <i class="bi bi-chevron-down"></i>
        </div>
        <button class="btn btn-rs-outline btn-sm" disabled title="Segera tersedia">
            <i class="bi bi-download me-1"></i>Unduh Rekap
        </button>
    </div>
</div>

{{-- ══ 3 METRIK UTAMA ══ --}}
<div class="row g-3 mb-4">

    {{-- Rata-rata Belajar --}}
    <div class="col-md-4">
        <div class="rs-metric-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="metric-label">Metrik Akademik</div>
                    <div class="metric-title"><i class="bi bi-book"></i> Rata-rata Belajar/Hari</div>
                </div>
                <i class="bi bi-book metric-icon"></i>
            </div>
            <div class="metric-value">{{ number_format($rataRataBelajar, 1) }} <span class="unit">Jam</span></div>
            @php
                $trenPositif = $trenBelajar >= 0;
                $pctCapaian = min(100, round(($rataRataBelajar / $targetBelajarJam) * 100));
            @endphp
            <div class="metric-trend" style="color:{{ $trenPositif ? 'var(--rs-success, #2d6a4f)' : 'var(--rs-warning, #d97706)' }};">
                <i class="bi bi-arrow-{{ $trenPositif ? 'up' : 'down' }}-right"></i>
                {{ $trenPositif ? '+' : '' }}{{ number_format(abs($trenBelajar), 1) }}j dari minggu lalu
            </div>
            <div class="metric-sub">Ambang Target Harian ({{ number_format($targetBelajarJam, 1) }}j)</div>
            <div class="metric-pct">
                <span>Capaian target</span>
                <span style="font-weight:700;color:var(--rs-black);">{{ $pctCapaian }}%</span>
            </div>
            <div class="rs-progress mt-1">
                <div class="fill" style="width:{{ $pctCapaian }}%;"></div>
            </div>
        </div>
    </div>

    {{-- Rata-rata Tidur --}}
    <div class="col-md-4">
        <div class="rs-metric-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="metric-label">Pemulihan Fisik</div>
                    <div class="metric-title"><i class="bi bi-moon-stars"></i> Rata-rata Tidur</div>
                </div>
                <i class="bi bi-moon-stars metric-icon"></i>
            </div>
            <div class="metric-value">{{ number_format($rataRataTidur, 1) }} <span class="unit">Jam</span></div>
            @php
                $tidurCukup = $rataRataTidur >= 6 && $rataRataTidur <= 9;
                $pctTidur   = min(100, round(($rataRataTidur / 8.0) * 100));
            @endphp
            <div class="metric-trend" style="color:var(--rs-muted);">
                <i class="bi bi-{{ $tidurCukup ? 'check-circle' : 'exclamation-triangle' }}"></i>
                {{ $rataRataTidur == 0 ? 'Belum ada catatan tidur' : ($tidurCukup ? 'Cukup' : 'Perlu diperbaiki') }}
            </div>
            <div class="metric-sub">Standar Mahasiswa (7–8 Jam)</div>
            <div class="metric-pct">
                <span>Capaian standar</span>
                <span style="font-weight:700;color:var(--rs-black);">{{ $pctTidur }}%</span>
            </div>
            <div class="rs-progress mt-1">
                <div class="fill muted" style="width:{{ $pctTidur }}%;"></div>
            </div>
        </div>
    </div>

    {{-- Indeks Keseimbangan --}}
    <div class="col-md-4">
        <div class="rs-metric-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="metric-label">Indeks Harmoni</div>
                    <div class="metric-title"><i class="bi bi-bar-chart"></i> Tingkat Keseimbangan</div>
                </div>
                <i class="bi bi-bar-chart metric-icon"></i>
            </div>
            <div class="metric-value" style="font-size:38px;">{{ $indeksKeseimbangan }}%</div>
            <div class="d-flex align-items-center gap-2 mb-1">
                @php
                    $statusClassMap = [
                        'SEIMBANG'          => 'seimbang',
                        'RISIKO KELELAHAN'  => 'risiko',
                        'KELEBIHAN BELAJAR' => 'risiko',
                        'KURANG BELAJAR'    => 'istirahat',
                        'BELUM ADA DATA'    => 'periksa',
                    ];
                    $statusClass = $statusClassMap[$statusMingguan] ?? 'periksa';
                @endphp
                <span class="rs-status-badge {{ $statusClass }}" style="font-size:10px;">{{ $statusMingguan }}</span>
            </div>
            <div class="metric-sub">Rasio Belajar : Istirahat</div>
            <div class="metric-pct">
                <span style="font-size:14px;font-weight:700;color:var(--rs-black);">{{ $rasio }}</span>
                <span>{{ $totalSesiSelesai }} sesi selesai</span>
            </div>
            <div class="rs-progress mt-1">
                <div class="fill" style="width:{{ $indeksKeseimbangan }}%;"></div>
            </div>
        </div>
    </div>
</div>

{{-- ══ BAR CHART 7 HARI ══ --}}
<div class="rs-chart-card">
    <div class="chart-header">
        <div>
            <div class="chart-title">Konsistensi 7 Hari Terakhir</div>
            <div class="chart-desc">Komparasi alokasi jam belajar fokus vs durasi istirahat/tidur per hari</div>
        </div>
        <div class="rs-chart-legend">
            <div class="leg-item"><span class="leg-dot" style="background:var(--rs-black);"></span> Jam Belajar</div>
            <div class="leg-item"><span class="leg-dot" style="background:var(--rs-muted);opacity:0.6;"></span> Jam Istirahat/Tidur</div>
            <div class="leg-item"><span style="font-size:10px;border-top:2px dashed var(--rs-muted);width:16px;display:inline-block;vertical-align:middle;margin-right:3px;"></span> Target Belajar ({{ number_format($targetBelajarJam, 1) }}j)</div>
        </div>
    </div>

    {{-- Chart: data asli dari controller --}}
    @php
        $maxVal  = max(4, ceil(max(
            collect($days)->max('belajar'),
            collect($days)->max('istirahat'),
            $targetBelajarJam
        )));
        $chartH  = 130;
        $targetH = ($targetBelajarJam / $maxVal) * $chartH;
    @endphp

    <div class="rs-bar-chart" style="height:{{ $chartH + 30 }}px; position:relative;">
        {{-- Target line --}}
        <div class="target-line" style="bottom:{{ $targetH + 30 }}px;">
            <span>Target: {{ number_format($targetBelajarJam, 1) }} Jam</span>
        </div>

        @foreach($days as $day)
        @php
            $bH = max(4, ($day['belajar']   / $maxVal) * $chartH);
            $iH = max(4, ($day['istirahat'] / $maxVal) * $chartH);
            $sub = $day['belajar'] . 'j / ' . $day['istirahat'] . 'j';
        @endphp
        <div class="rs-bar-group {{ $day['today'] ? 'today' : '' }}">
            <div class="bar-wrap">
                <div class="rs-bar belajar"   style="height:{{ $bH }}px;" title="{{ $day['belajar'] }} jam belajar"></div>
                <div class="rs-bar istirahat" style="height:{{ $iH }}px;" title="{{ $day['istirahat'] }} jam istirahat"></div>
            </div>
            <div class="bar-label">{{ $day['label'] }}</div>
            <div class="bar-sub">{{ $sub }}</div>
        </div>
        @endforeach
    </div>
</div>

{{-- ══ BOTTOM: FOKUS + GANGGUAN ══ --}}
<div class="row g-3">

    {{-- Pola Fokus & Kelelahan --}}
    <div class="col-md-6">
        <div class="rs-panel-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="panel-title"><i class="bi bi-graph-up-arrow"></i> Pola Fokus &amp; Kelelahan</div>
                    <div class="panel-desc">Korelasi kuantitatif tidur cukup (&gt;7j) terhadap skor konsentrasi tugas</div>
                </div>
                <i class="bi bi-bullseye" style="color:var(--rs-muted);font-size:16px;"></i>
            </div>

            {{-- Mini sparkline SVG: durasi tidur per hari --}}
            <div class="rs-mini-chart-wrap">
                <div class="mc-top">
                    <span>Indeks Konsentrasi Mingguan</span>
                    <span class="trend">{{ $fokusTidurCukup->count() }} hari tidur &gt; 7 jam</span>
                </div>
                <svg viewBox="0 0 300 50" preserveAspectRatio="none">
                    <polyline
                        points="{{ collect($days)->map(function ($d, $i) {
                            $x = $i * (300 / 6);
                            $y = 50 - (($d['tidur'] !== null ? min($d['tidur'], 10) : 0) / 10) * 45;
                            return $x . ',' . $y;
                        })->implode(' ') }}"
                        fill="none" stroke="var(--rs-black)" stroke-width="2.5"
                        stroke-linejoin="round" stroke-linecap="round"/>
                </svg>
                <div class="d-flex justify-content-between" style="font-size:10px;color:var(--rs-muted);margin-top:4px;">
                    <span>{{ \Carbon\Carbon::parse($days[0]['tanggal'])->translatedFormat('d M') }}</span>
                    <span>{{ count($days) }} hari terpantau</span>
                    <span>Hari Ini</span>
                </div>
            </div>

            <div class="rs-fokus-row">
                <div class="fr-label"><span class="fr-dot"></span> Tidur Nyenyak (lebih dari 7 Jam)</div>
                <div class="fr-value">
                    {{ $avgFokusCukup !== null ? 'Fokus Rata-rata ' . $avgFokusCukup . '/5.0' : 'Belum ada data' }}
                    <small style="color:var(--rs-muted);">({{ $fokusTidurCukup->count() }} hari)</small>
                </div>
            </div>
            <div class="rs-fokus-row">
                <div class="fr-label"><span class="fr-dot" style="background:var(--rs-muted);"></span> Tidur Singkat (kurang dari 6 Jam)</div>
                <div class="fr-value" style="color:{{ $avgFokusKurang !== null && $avgFokusKurang < 3 ? 'var(--rs-warning);' : 'inherit;' }}">
                    {{ $avgFokusKurang !== null ? 'Fokus Turun ke ' . $avgFokusKurang . '/5.0' : 'Belum ada data' }}
                    <small style="color:var(--rs-muted);">({{ $fokusTidurKurang->count() }} hari)</small>
                </div>
            </div>
            <div class="rs-fokus-row">
                <div class="fr-label"><span class="fr-dot" style="background:#2d6a4f;"></span> Total Sesi Belajar Selesai</div>
                <div class="fr-value" style="color:#2d6a4f;">{{ $totalSesiSelesai }} Sesi ({{ number_format($totalBelajarMenit / 60, 1) }} jam total)</div>
            </div>
        </div>
    </div>

    {{-- Gangguan Paling Sering --}}
    <div class="col-md-6">
        <div class="rs-panel-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="panel-title"><i class="bi bi-dash-circle"></i> Gangguan Paling Sering</div>
                    <div class="panel-desc">Dirangkum dari catatan harian 7 hari terakhir</div>
                </div>
                <i class="bi bi-dash-circle" style="color:var(--rs-muted);font-size:16px;"></i>
            </div>

            @forelse($gangguanTop as $index => $g)
                @php
                    $pctG = round(($g->total / $gangguanTotal) * 100);
                @endphp
                <div class="rs-gangguan-bar">
                    <div class="gb-header">
                        <div class="gb-num">{{ $index + 1 }}</div>
                        <div class="gb-title">{{ ucfirst($g->gangguan) }}</div>
                        <div class="gb-pct">{{ $pctG }}%</div>
                    </div>
                    <div class="gb-sub">Tercatat {{ $g->total }}x minggu ini</div>
                    <div class="gb-track"><div class="gb-fill" style="width:{{ $pctG }}%;"></div></div>
                </div>
            @empty
                <div style="text-align:center;padding:32px 12px;color:var(--rs-muted);font-size:13px;">
                    <i class="bi bi-emoji-smile" style="font-size:28px;display:block;margin-bottom:8px;"></i>
                    Belum ada gangguan yang dicatat minggu ini.
                </div>
            @endforelse

            <a href="{{ route('catat') }}" class="btn btn-rs-outline btn-sm w-100 mt-2">
                <i class="bi bi-pencil me-1"></i>Catat Hari Ini
            </a>
        </div>
    </div>

</div>

{{-- ══ REKOMENDASI ══ --}}
@php
    if ($hariTidurTerendah && $hariTidurTerendah->durasi_tidur_menit < 360) {
        $rekoText = 'Pada ' . $hariTidurTerendah->tanggal->translatedFormat('l') .
            ' jam tidurmu hanya ' . number_format($hariTidurTerendah->durasi_tidur_menit / 60, 1) .
            ' jam. Coba mulai tidur lebih awal dan hindari layar 30 menit sebelum tidur ' .
            'agar siklus kelelahan tidak berulang.';
    } elseif ($rataRataBelajar < $targetBelajarJam && $totalSesiSelesai > 0) {
        $rekoText = 'Rata-rata belajarmu ' . number_format($rataRataBelajar, 1) .
            ' jam/hari, masih di bawah target ' . $targetBelajarJam . ' jam. Coba tambahkan satu sesi Pomodoro (50 menit) ' .
            'setiap pagi setelah sarapan untuk mengejar target.';
    } elseif ($rataRataBelajar > 8) {
        $rekoText = 'Rata-rata belajarmu ' . number_format($rataRataBelajar, 1) .
            ' jam/hari — sangat tinggi. Sisipkan jeda istirahat rutin agar fokus dan ' .
            'kesehatan tetap terjaga.';
    } elseif ($totalSesiSelesai === 0) {
        $rekoText = 'Belum ada aktivitas tercatat minggu ini. Mulai catat sesi belajar dan ' .
            'catatan harian agar ringkasan ini menampilkan analisismu.';
    } else {
        $rekoText = 'Ritme belajarmu minggu ini sudah stabil: rata-rata ' .
            number_format($rataRataBelajar, 1) . ' jam/hari dengan tidur ' .
            number_format($rataRataTidur, 1) . ' jam. Pertahankan konsistensimu!';
    }
@endphp
<div class="rs-rekomendasi">
    <div class="reko-icon"><i class="bi bi-lightbulb-fill"></i></div>
    <div>
        <div class="reko-label"><i class="bi bi-stars me-1"></i>REKOMENDASI BERBASIS DATA MINGGUAN &nbsp;&bull;&nbsp; Prioritas Tinggi</div>
        <div class="reko-text">{{ $rekoText }}</div>
    </div>
    <button class="reko-btn" onclick="window.location.href='{{ route('atur') }}'">
        Terapkan Pengingat &rarr;
    </button>
</div>

{{-- ══ BOTTOM NAV ══ --}}
<div class="rs-bottom-nav">
    <div class="bn-links">
        <a href="{{ route('beranda') }}"><i class="bi bi-house"></i> Beranda</a>
        <a href="{{ route('catat') }}"><i class="bi bi-pencil"></i> Catat</a>
        <a href="{{ route('ringkasan') }}" class="active"><i class="bi bi-graph-up"></i> Ringkasan</a>
        <a href="{{ route('atur') }}"><i class="bi bi-gear"></i> Atur</a>
    </div>
    <div class="bn-sync">
        <span class="bn-dot"></span>
        Sinkronisasi Otomatis Cloud Kampus Aktif
    </div>
</div>

@endsection
