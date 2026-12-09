@extends('layouts.app')

@section('title', 'Catat Kondisi Harian')

@push('styles')
<style>
    /* ── FORM HEADER ── */
    .rs-form-header {
        margin-bottom: 24px;
    }
    .rs-form-header .form-breadcrumb {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        color: var(--rs-muted);
        margin-bottom: 4px;
    }
    .rs-form-header h1 {
        font-size: 26px;
        font-weight: 800;
        color: var(--rs-black);
        letter-spacing: -0.5px;
        margin: 0 0 4px;
    }
    .rs-form-header .form-desc {
        font-size: 13px;
        color: var(--rs-muted);
    }
    .rs-form-header .date-badge {
        background: var(--rs-white);
        border: 1.5px solid var(--rs-border);
        border-radius: 7px;
        padding: 8px 14px;
        font-size: 12px;
        font-weight: 600;
        color: var(--rs-black);
        text-align: right;
    }
    .rs-form-header .date-badge .week {
        font-size: 10px;
        color: var(--rs-muted);
        font-weight: 400;
    }
    .rs-form-header .draft-pill {
        font-size: 10px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 4px;
        background: var(--rs-light);
        border: 1px solid var(--rs-border);
        color: var(--rs-muted);
        letter-spacing: 0.4px;
    }

    /* ── SECTION CARD ── */
    .rs-section-card {
        background: var(--rs-white);
        border: 1.5px solid var(--rs-border);
        border-radius: 12px;
        padding: 22px 24px;
        margin-bottom: 16px;
    }
    .rs-section-card .section-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--rs-border);
    }
    .rs-section-card .section-num {
        width: 26px; height: 26px;
        background: var(--rs-black);
        color: var(--rs-white);
        border-radius: 6px;
        display: flex; align-items: center; justify-content: center;
        font-size: 12px;
        font-weight: 800;
        flex-shrink: 0;
        margin-right: 10px;
    }
    .rs-section-card .section-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--rs-black);
        margin: 0 0 2px;
    }
    .rs-section-card .section-desc {
        font-size: 11px;
        color: var(--rs-muted);
        margin: 0;
    }
    .rs-section-card .section-icon {
        font-size: 18px;
        color: var(--rs-muted);
    }

    /* ── INPUT FIELDS ── */
    .rs-input-group {
        margin-bottom: 16px;
    }
    .rs-input-group label {
        font-size: 11px;
        font-weight: 700;
        color: var(--rs-black);
        display: block;
        margin-bottom: 5px;
    }
    .rs-input-group .input-hint {
        font-size: 10px;
        color: var(--rs-muted);
        margin-top: 4px;
    }
    .rs-input {
        width: 100%;
        border: 1.5px solid var(--rs-border);
        border-radius: 7px;
        padding: 10px 14px;
        font-size: 13px;
        color: var(--rs-black);
        outline: none;
        font-family: inherit;
        background: var(--rs-white);
        transition: border-color 0.15s;
        appearance: none;
        -webkit-appearance: none;
    }
    .rs-input:focus { border-color: var(--rs-black); }

    /* ── SLEEP CALCULATION ── */
    .rs-sleep-calc {
        background: var(--rs-light);
        border: 1.5px solid var(--rs-border);
        border-radius: 8px;
        padding: 12px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 4px;
    }
    .rs-sleep-calc .calc-left {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        color: var(--rs-muted);
    }
    .rs-sleep-calc .calc-left strong { color: var(--rs-black); font-size: 14px; }
    .rs-sleep-calc .calc-badge {
        font-size: 11px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 5px;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .rs-sleep-calc .calc-badge.ok     { background: #e8f5e9; color: #2d6a4f; }
    .rs-sleep-calc .calc-badge.warn   { background: #fff3e0; color: #b5451b; }
    .rs-sleep-calc .calc-badge.danger { background: #fce4ec; color: #c62828; }

    /* ── SKALA RATING ── */
    .rs-scale {
        display: flex;
        gap: 8px;
        margin: 10px 0;
    }
    .rs-scale .scale-btn {
        flex: 1;
        border: 1.5px solid var(--rs-border);
        border-radius: 8px;
        padding: 10px 6px;
        text-align: center;
        cursor: pointer;
        transition: all 0.15s;
        background: var(--rs-white);
    }
    .rs-scale .scale-btn:hover {
        border-color: var(--rs-muted);
        background: var(--rs-light);
    }
    .rs-scale .scale-btn.selected {
        border-color: var(--rs-black);
        background: var(--rs-black);
        color: var(--rs-white);
    }
    .rs-scale .scale-btn .scale-num {
        font-size: 18px;
        font-weight: 800;
        display: block;
        line-height: 1;
    }
    .rs-scale .scale-btn .scale-label {
        font-size: 9px;
        font-weight: 600;
        display: block;
        margin-top: 3px;
        letter-spacing: 0.3px;
        line-height: 1.2;
    }

    .rs-scale-footer {
        display: flex;
        justify-content: space-between;
        font-size: 10px;
        color: var(--rs-muted);
        margin-top: 4px;
    }
    .rs-scale-status {
        text-align: center;
        font-size: 11px;
        font-weight: 700;
        color: #2d6a4f;
        margin-top: 6px;
    }

    /* ── GANGGUAN DROPDOWN ── */
    .rs-gangguan-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 14px;
        border: 1.5px solid var(--rs-border);
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.15s;
        background: var(--rs-white);
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 500;
        color: var(--rs-black);
    }
    .rs-gangguan-item:hover { border-color: var(--rs-muted); background: var(--rs-light); }
    .rs-gangguan-item.selected { border-color: var(--rs-black); background: var(--rs-black); color: var(--rs-white); }
    .rs-gangguan-item .gangguan-icon {
        font-size: 15px;
        flex-shrink: 0;
        width: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--rs-muted);
    }
    .rs-gangguan-item.selected .gangguan-icon { color: var(--rs-white); }
    .rs-gangguan-item .gangguan-check {
        margin-left: auto;
        font-size: 14px;
        display: none;
    }
    .rs-gangguan-item.selected .gangguan-check { display: block; }

    /* ── TEXTAREA ── */
    .rs-textarea {
        width: 100%;
        border: 1.5px solid var(--rs-border);
        border-radius: 7px;
        padding: 12px 14px;
        font-size: 13px;
        color: var(--rs-black);
        resize: vertical;
        outline: none;
        font-family: inherit;
        background: var(--rs-light);
        transition: border-color 0.15s;
        min-height: 100px;
    }
    .rs-textarea:focus { border-color: var(--rs-black); background: var(--rs-white); }
    .rs-textarea::placeholder { color: var(--rs-muted); }

    .rs-char-count {
        text-align: right;
        font-size: 10px;
        color: var(--rs-muted);
        margin-top: 4px;
    }

    /* ── FORM FOOTER ── */
    .rs-form-footer {
        background: var(--rs-white);
        border: 1.5px solid var(--rs-border);
        border-radius: 10px;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 4px;
    }
    .rs-form-footer .autosave-hint {
        font-size: 11px;
        color: var(--rs-muted);
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .rs-form-footer .btn-group {
        display: flex;
        gap: 10px;
    }

    /* ── SUCCESS TOAST ── */
    .rs-toast {
        position: fixed;
        bottom: 24px;
        right: 24px;
        background: var(--rs-black);
        color: var(--rs-white);
        padding: 12px 20px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        display: none;
        align-items: center;
        gap: 8px;
        z-index: 9999;
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    }
    .rs-toast.show { display: flex; }

    /* ── RESPONSIVE CATAT ── */
    @media (max-width: 991.98px) {
        .rs-form-header { flex-direction: column; gap: 12px; align-items: flex-start; }
        .rs-form-header .date-badge { width: 100%; text-align: left; }
    }
    @media (max-width: 767.98px) {
        .rs-section-card { padding: 16px 14px; }
        .rs-scale { gap: 6px; }
        .rs-sleep-time-row { flex-direction: column; gap: 8px; }
        .rs-sleep-time-row .arrow-sep { display: none; }
    }
    @media (max-width: 575.98px) {
        .rs-section-card { padding: 14px 12px; }
        .rs-scale { gap: 4px; }
        .rs-scale .scale-btn { padding: 7px 3px; }
        .rs-scale .scale-btn .scale-num { font-size: 14px; }
        .rs-scale .scale-btn .scale-label { font-size: 8px; }
        .rs-form-footer { flex-direction: column; gap: 10px; align-items: stretch; }
        .rs-form-footer .btn-group { flex-direction: column; }
        .rs-form-footer .btn-group a,
        .rs-form-footer .btn-group button { width: 100%; justify-content: center; text-align: center; }
        .rs-gangguan-item { font-size: 12px; padding: 8px 12px; }
        .rs-sleep-calc { flex-direction: column; gap: 8px; align-items: flex-start; }
    }
</style>
@endpush

@section('content')

{{-- Success message --}}
@if(session('success'))
<div style="background:#e8f5e9;border:1.5px solid #a5d6a7;border-radius:8px;padding:12px 16px;margin-bottom:16px;font-size:13px;color:#2d6a4f;display:flex;align-items:center;gap:8px;">
    <i class="bi bi-check-circle-fill"></i>
    {{ session('success') }}
</div>
@endif

{{-- ══ FORM HEADER ══ --}}
<div class="rs-form-header d-flex justify-content-between align-items-start">
    <div>
        <div class="form-breadcrumb">
            <i class="bi bi-journal-bookmark me-1"></i>
            FORM // LOG-01 &bull; MODUL LOGGING HARIAN MAHASISWA
        </div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <span style="background:var(--rs-light);border:1px solid var(--rs-border);border-radius:4px;padding:2px 7px;font-size:10px;font-weight:700;color:var(--rs-muted);">
                <i class="bi bi-journal-check me-1"></i>JURNAL EVALUASI DIRI
            </span>
        </div>
        <h1>Catat Kondisi Harian</h1>
        <p class="form-desc">Evaluasi pola tidur, energi, dan fokusmu untuk menjaga keseimbangan belajar semester awal.</p>
    </div>
    <div class="date-badge">
        <div class="week">SEMESTER: {{ auth()->user()->semester ?? '1' }} (GANJIL) &bull; HARI INI:</div>
        <div style="font-size:14px;font-weight:700;">
            {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMM') }}
        </div>
        <div class="d-flex align-items-center justify-content-end gap-2 mt-1">
            @if($catatan)
                <span class="draft-pill" style="background:#e8f5e9;color:#2d6a4f;border-color:#a5d6a7;">
                    <i class="bi bi-check-circle me-1"></i>TERSIMPAN
                </span>
            @else
                <span class="draft-pill">BELUM DICATAT</span>
            @endif
        </div>
    </div>
</div>

<form id="catatForm" method="POST" action="{{ route('catat.store') }}">
    @csrf

{{-- ══ SECTION 01: DURASI & POLA TIDUR ══ --}}
<div class="rs-section-card">
    <div class="section-header">
        <div class="d-flex align-items-center">
            <div class="section-num">01</div>
            <div>
                <div class="section-title">Durasi &amp; Pola Tidur</div>
                <div class="section-desc">Catat interval pemulihan fisik sebelum memulai perkuliahan</div>
            </div>
        </div>
        <i class="bi bi-moon-stars section-icon"></i>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="rs-input-group">
                <label><i class="bi bi-moon me-1"></i>Jam Tidur Semalam <span style="font-weight:400;color:var(--rs-muted);">(Mulai terlelap)</span></label>
                <input type="time" class="rs-input" id="jamTidur" name="jam_tidur"
            value="{{ old('jam_tidur', $catatan?->jam_tidur ? \Carbon\Carbon::parse($catatan->jam_tidur)->format('H:i') : '23:00') }}"
            onchange="hitungTidur()" required>
                <div class="input-hint"><i class="bi bi-info-circle me-1"></i>Rekomendasi mahasiswa: Sebelum pukul 00:00 WIB</div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="rs-input-group">
                <label><i class="bi bi-sunrise me-1"></i>Jam Bangun Pagi Ini <span style="font-weight:400;color:var(--rs-muted);">(Awal aktivitas)</span></label>
                <input type="time" class="rs-input" id="jamBangun" name="jam_bangun"
            value="{{ old('jam_bangun', $catatan?->jam_bangun ? \Carbon\Carbon::parse($catatan->jam_bangun)->format('H:i') : '06:00') }}"
            onchange="hitungTidur()" required>
                <div class="input-hint"><i class="bi bi-info-circle me-1"></i>Waktu ideal persiapan kelas pagi (07:30 WIB)</div>
            </div>
        </div>
    </div>

    <div class="rs-sleep-calc" id="sleepCalc">
        <div class="calc-left">
            <i class="bi bi-arrow-repeat" style="font-size:16px;"></i>
            <span>KALKULASI OTOMATIS &nbsp; Total Waktu Tidur:
                <strong id="totalTidur">7 Jam</strong>
            </span>
        </div>
        <span class="calc-badge ok" id="sleepBadge">
            <i class="bi bi-check-circle-fill"></i>
            <span id="sleepStatus">Target Terpenuhi &nbsp; 7h 0m</span>
        </span>
    </div>
</div>

{{-- ══ SECTION 02: TINGKAT FOKUS ══ --}}
<div class="rs-section-card">
    <div class="section-header">
        <div class="d-flex align-items-center">
            <div class="section-num">02</div>
            <div>
                <div class="section-title">Tingkat Fokus Belajar</div>
                <div class="section-desc">Berapa besar konsentrasi yang kamu rasakan saat menyerap materi hari ini?</div>
            </div>
        </div>
        <i class="bi bi-bullseye section-icon"></i>
    </div>

    <div class="rs-scale" id="scaleFokus">
        @php $savedFokus = old('fokus', $catatan?->fokus ?? 4); @endphp
        <div class="scale-btn {{ $savedFokus == 1 ? 'selected' : '' }}" onclick="pilihSkala('fokus', 1)">
            <span class="scale-num">1</span>
            <span class="scale-label">Sangat Sulit</span>
        </div>
        <div class="scale-btn {{ $savedFokus == 2 ? 'selected' : '' }}" onclick="pilihSkala('fokus', 2)">
            <span class="scale-num">2</span>
            <span class="scale-label">Kurang</span>
        </div>
        <div class="scale-btn {{ $savedFokus == 3 ? 'selected' : '' }}" onclick="pilihSkala('fokus', 3)">
            <span class="scale-num">3</span>
            <span class="scale-label">Cukup</span>
        </div>
        <div class="scale-btn {{ $savedFokus == 4 ? 'selected' : '' }}" onclick="pilihSkala('fokus', 4)">
            <span class="scale-num">4</span>
            <span class="scale-label">Fokus Baik</span>
        </div>
        <div class="scale-btn {{ $savedFokus == 5 ? 'selected' : '' }}" onclick="pilihSkala('fokus', 5)">
            <span class="scale-num">5</span>
            <span class="scale-label">Sangat Fokus</span>
        </div>
    </div>
    <div class="rs-scale-footer">
        <span>1 = Sangat Sulit Fokus (Terganggu)</span>
        <span>5 = Sangat Fokus (Flow State)</span>
    </div>
    <div class="rs-scale-status" id="statusFokus">
        Status: Terpilih Tingkat 4 (Produktif)
    </div>
    <input type="hidden" id="nilaiSkalFokus" name="fokus" value="{{ old('fokus', $catatan?->fokus ?? 4) }}">
</div>

{{-- ══ SECTION 03: TINGKAT KELELAHAN ══ --}}
<div class="rs-section-card">
    <div class="section-header">
        <div class="d-flex align-items-center">
            <div class="section-num">03</div>
            <div>
                <div class="section-title">Tingkat Kelelahan Fisik &amp; Mental</div>
                <div class="section-desc">Kapasitas energi tubuhmu untuk menjalani beban kuliah semester ini</div>
            </div>
        </div>
        <i class="bi bi-battery-half section-icon"></i>
    </div>

    <div class="rs-scale" id="scaleLelah">
        @php $savedLelah = old('kelelahan', $catatan?->kelelahan ?? 1); @endphp
        <div class="scale-btn {{ $savedLelah == 1 ? 'selected' : '' }}" onclick="pilihSkala('lelah', 1)">
            <span class="scale-num">1</span>
            <span class="scale-label">Sangat Bugar</span>
        </div>
        <div class="scale-btn {{ $savedLelah == 2 ? 'selected' : '' }}" onclick="pilihSkala('lelah', 2)">
            <span class="scale-num">2</span>
            <span class="scale-label">Energi Cukup</span>
        </div>
        <div class="scale-btn {{ $savedLelah == 3 ? 'selected' : '' }}" onclick="pilihSkala('lelah', 3)">
            <span class="scale-num">3</span>
            <span class="scale-label">Sedang</span>
        </div>
        <div class="scale-btn {{ $savedLelah == 4 ? 'selected' : '' }}" onclick="pilihSkala('lelah', 4)">
            <span class="scale-num">4</span>
            <span class="scale-label">Lelah</span>
        </div>
        <div class="scale-btn {{ $savedLelah == 5 ? 'selected' : '' }}" onclick="pilihSkala('lelah', 5)">
            <span class="scale-num">5</span>
            <span class="scale-label">Sangat Lelah</span>
        </div>
    </div>
    <div class="rs-scale-footer">
        <span>1 = Sangat Bugar (Prima)</span>
        <span>5 = Sangat Lelah (Burnout)</span>
    </div>
    <div class="rs-scale-status" id="statusLelah">
        Status: Terpilih Tingkat 1 (Prima)
    </div>
    <input type="hidden" id="nilaiSkalaLelah" name="kelelahan" value="{{ old('kelelahan', $catatan?->kelelahan ?? 1) }}">
</div>

{{-- ══ SECTION 04: FAKTOR HAMBATAN ══ --}}
<div class="rs-section-card">
    <div class="section-header">
        <div class="d-flex align-items-center">
            <div class="section-num">04</div>
            <div>
                <div class="section-title">Faktor Hambatan Terbesar</div>
                <div class="section-desc">Identifikasi pemicu penurunan fokus atau rasa lelah hari ini</div>
            </div>
        </div>
        <i class="bi bi-exclamation-triangle section-icon"></i>
    </div>

    <label class="rs-label mb-2 d-block">Penyebab Gangguan Utama</label>

    <div id="gangguanList">
        <div class="rs-gangguan-item selected" onclick="pilihGangguan(this, 'Media Sosial & Notifikasi HP')">
            <span class="gangguan-icon"><i class="bi bi-phone"></i></span>
            <span>Media Sosial &amp; Notifikasi HP</span>
            <i class="bi bi-check-circle-fill gangguan-check"></i>
        </div>
        <div class="rs-gangguan-item" onclick="pilihGangguan(this, 'Ngantuk / Kurang Tidur')">
            <span class="gangguan-icon"><i class="bi bi-moon-stars"></i></span>
            <span>Ngantuk / Kurang Tidur</span>
            <i class="bi bi-check-circle-fill gangguan-check"></i>
        </div>
        <div class="rs-gangguan-item" onclick="pilihGangguan(this, 'Lingkungan Bising')">
            <span class="gangguan-icon"><i class="bi bi-volume-up"></i></span>
            <span>Lingkungan Bising</span>
            <i class="bi bi-check-circle-fill gangguan-check"></i>
        </div>
        <div class="rs-gangguan-item" onclick="pilihGangguan(this, 'Tugas Menumpuk / Deadline')">
            <span class="gangguan-icon"><i class="bi bi-clipboard-check"></i></span>
            <span>Tugas Menumpuk / Deadline</span>
            <i class="bi bi-check-circle-fill gangguan-check"></i>
        </div>
        <div class="rs-gangguan-item" onclick="pilihGangguan(this, 'Game Online / Hiburan')">
            <span class="gangguan-icon"><i class="bi bi-controller"></i></span>
            <span>Game Online / Hiburan</span>
            <i class="bi bi-check-circle-fill gangguan-check"></i>
        </div>
        <div class="rs-gangguan-item" onclick="pilihGangguan(this, 'Tidak Ada Hambatan')">
            <span class="gangguan-icon"><i class="bi bi-check-circle"></i></span>
            <span>Tidak Ada Hambatan</span>
            <i class="bi bi-check-circle-fill gangguan-check"></i>
        </div>
    </div>
    <input type="hidden" id="nilaiGangguan" name="gangguan" value="{{ old('gangguan', $catatan?->gangguan ?? 'Media Sosial & Notifikasi HP') }}">
    <div class="input-hint mt-2">
        <i class="bi bi-lightbulb me-1"></i>
        Wireframe tip: Digunakan untuk analitik rekomendasi istirahat di dashboard mingguan.
    </div>
</div>

{{-- ══ SECTION 05: CATATAN TAMBAHAN ══ --}}
<div class="rs-section-card">
    <div class="section-header">
        <div class="d-flex align-items-center">
            <div class="section-num">05</div>
            <div>
                <div class="section-title">Catatan Tambahan <span style="font-weight:400;color:var(--rs-muted);">(Opsional)</span></div>
                <div class="section-desc">Tulis refleksi singkat atau pencapaian belajar yang ingin diingat</div>
            </div>
        </div>
        <i class="bi bi-text-left section-icon"></i>
    </div>

    <label style="font-size:12px;font-weight:600;color:var(--rs-black);display:block;margin-bottom:6px;">
        Refleksi Belajar Hari Ini
    </label>
    <textarea
        class="rs-textarea"
        id="catatanTambahan"
        name="catatan"
        maxlength="500"
        placeholder="Tuliskan catatan singkat hari ini... (misal: Selesai tugas Algoritma Modul 2, namun perlu perbaiki jam tidur karena besok ada praktikum pagi)"
        oninput="updateCharCount(this)">{{ old('catatan', $catatan?->catatan) }}</textarea>
    <div class="d-flex justify-content-between align-items-center mt-1">
        <span style="font-size:10px;color:var(--rs-muted);">Format teks bebas &bull; Bersifat privat</span>
        <span class="rs-char-count"><span id="charCount">0</span> / 500 karakter</span>
    </div>
</div>

{{-- ══ FORM FOOTER ══ --}}
<div class="rs-form-footer">
    <div class="autosave-hint">
        <i class="bi bi-database-check text-rs-muted"></i>
        Data tersimpan aman di database &bull; Privat per akun
    </div>
    <div class="btn-group">
        <a href="{{ route('beranda') }}" class="btn btn-rs-outline">
            <i class="bi bi-x me-1"></i>Batal
        </a>
        <button type="submit" class="btn btn-rs-primary">
            <i class="bi bi-check-lg me-1"></i>Simpan Catatan Harian
        </button>
    </div>
</div>

</form>

{{-- (Toast tidak dipakai karena form submit ke server) --}}

@endsection

@push('scripts')
<script>
// ══ HITUNG DURASI TIDUR ══
function hitungTidur() {
    const tidur  = document.getElementById('jamTidur').value;
    const bangun = document.getElementById('jamBangun').value;

    if (!tidur || !bangun) return;

    const [th, tm] = tidur.split(':').map(Number);
    const [bh, bm] = bangun.split(':').map(Number);

    let tidurMenit  = th * 60 + tm;
    let bangunMenit = bh * 60 + bm;

    // Jika bangun < tidur → melewati tengah malam
    if (bangunMenit <= tidurMenit) bangunMenit += 24 * 60;

    const durMenit = bangunMenit - tidurMenit;
    const jam = Math.floor(durMenit / 60);
    const mnt = durMenit % 60;

    document.getElementById('totalTidur').textContent = `${jam} Jam`;

    const badge  = document.getElementById('sleepBadge');
    const status = document.getElementById('sleepStatus');

    if (durMenit >= 420) { // 7 jam atau lebih
        badge.className = 'calc-badge ok';
        badge.innerHTML = `<i class="bi bi-check-circle-fill"></i><span>Target Terpenuhi &nbsp; ${jam}h ${mnt}m</span>`;
    } else if (durMenit >= 360) { // 6 jam atau lebih
        badge.className = 'calc-badge warn';
        badge.innerHTML = `<i class="bi bi-exclamation-circle-fill"></i><span>Kurang Sedikit &nbsp; ${jam}h ${mnt}m</span>`;
    } else { // <6 jam
        badge.className = 'calc-badge danger';
        badge.innerHTML = `<i class="bi bi-x-circle-fill"></i><span>Risiko Kelelahan &nbsp; ${jam}h ${mnt}m</span>`;
    }
}

// ══ PILIH SKALA ══
const labelFokus = ['','Sangat Sulit (Terganggu)','Kurang Fokus','Cukup Fokus','Produktif','Flow State'];
const labelLelah = ['','Prima','Stabil','Sedang','Lelah','Burnout'];

function pilihSkala(tipe, nilai) {
    const scaleId  = tipe === 'fokus' ? 'scaleFokus' : 'scaleLelah';
    const statusId = tipe === 'fokus' ? 'statusFokus' : 'statusLelah';
    const hiddenId = tipe === 'fokus' ? 'nilaiSkalFokus' : 'nilaiSkalaLelah';

    document.querySelectorAll(`#${scaleId} .scale-btn`).forEach((btn, i) => {
        btn.classList.toggle('selected', i + 1 === nilai);
    });

    const labels = tipe === 'fokus' ? labelFokus : labelLelah;
    document.getElementById(statusId).textContent =
        `Status: Terpilih Tingkat ${nilai} (${labels[nilai]})`;

    document.getElementById(hiddenId).value = nilai;
}

// ══ PILIH GANGGUAN ══
function pilihGangguan(el, nilai) {
    document.querySelectorAll('#gangguanList .rs-gangguan-item').forEach(i => i.classList.remove('selected'));
    el.classList.add('selected');
    document.getElementById('nilaiGangguan').value = nilai;
}

// ══ CHAR COUNT ══
function updateCharCount(el) {
    document.getElementById('charCount').textContent = el.value.length;
}


// ══ GANGGUAN — tandai selected dari DB ══
document.addEventListener('DOMContentLoaded', () => {
    hitungTidur();

    // Hitung char count jika ada data tersimpan
    const catatan = document.getElementById('catatanTambahan');
    if (catatan && catatan.value) {
        document.getElementById('charCount').textContent = catatan.value.length;
    }

    // Tandai gangguan yang sudah tersimpan
    const savedGangguan = document.getElementById('nilaiGangguan').value;
    document.querySelectorAll('#gangguanList .rs-gangguan-item').forEach(item => {
        const teks = item.querySelector('span:last-of-type')?.textContent?.trim();
        if (teks && savedGangguan.includes(teks.replace('&amp;', '&'))) {
            item.classList.add('selected');
        } else {
            item.classList.remove('selected');
        }
    });

    // Update label status skala dari nilai tersimpan
    const fokusVal = parseInt(document.getElementById('nilaiSkalFokus').value);
    const lelahVal = parseInt(document.getElementById('nilaiSkalaLelah').value);
    if (fokusVal) {
        document.getElementById('statusFokus').textContent =
            'Status: Terpilih Tingkat ' + fokusVal + ' (' + labelFokus[fokusVal] + ')';
    }
    if (lelahVal) {
        document.getElementById('statusLelah').textContent =
            'Status: Terpilih Tingkat ' + lelahVal + ' (' + labelLelah[lelahVal] + ')';
    }
});
</script>
@endpush
