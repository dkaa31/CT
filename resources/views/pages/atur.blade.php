@extends('layouts.app')

@section('title', 'Pengaturan')

@push('styles')
<style>
    /* ── PAGE HEADER ── */
    .rs-atur-header {
        margin-bottom: 24px;
    }
    .rs-atur-header .breadcrumb-label {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        color: var(--rs-muted);
        margin-bottom: 4px;
    }
    .rs-atur-header h1 {
        font-size: 26px;
        font-weight: 800;
        color: var(--rs-black);
        letter-spacing: -0.5px;
        margin: 0 0 4px;
    }
    .rs-atur-header .atur-desc {
        font-size: 13px;
        color: var(--rs-muted);
    }
    .rs-storage-pill {
        font-size: 11px;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 20px;
        background: #e8f5e9;
        color: #2d6a4f;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .rs-storage-pill .pill-dot {
        width: 7px; height: 7px;
        background: #2d6a4f;
        border-radius: 50%;
        display: inline-block;
    }

    /* ── SETTING SECTION ── */
    .rs-setting-card {
        background: var(--rs-white);
        border: 1.5px solid var(--rs-border);
        border-radius: 12px;
        padding: 22px 24px;
        margin-bottom: 16px;
    }
    .rs-setting-card .sc-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 20px;
        padding-bottom: 14px;
        border-bottom: 1px solid var(--rs-border);
    }
    .rs-setting-card .sc-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--rs-black);
        margin: 0 0 2px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .rs-setting-card .sc-desc {
        font-size: 12px;
        color: var(--rs-muted);
        margin: 0;
    }
    .sc-badge {
        font-size: 10px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 4px;
        background: var(--rs-light);
        color: var(--rs-muted);
        border: 1px solid var(--rs-border);
        white-space: nowrap;
        flex-shrink: 0;
    }

    /* ── TOGGLE ROWS ── */
    .rs-toggle-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        padding: 14px 0;
        border-bottom: 1px solid var(--rs-border);
    }
    .rs-toggle-row:last-child { border-bottom: none; }
    .rs-toggle-row .tr-info { flex: 1; padding-right: 20px; }
    .rs-toggle-row .tr-title {
        font-size: 13px;
        font-weight: 700;
        color: var(--rs-black);
        margin-bottom: 3px;
    }
    .rs-toggle-row .tr-desc {
        font-size: 11px;
        color: var(--rs-muted);
        line-height: 1.4;
    }

    /* Custom toggle switch */
    .rs-toggle {
        position: relative;
        width: 44px;
        height: 24px;
        flex-shrink: 0;
    }
    .rs-toggle input { opacity: 0; width: 0; height: 0; }
    .rs-toggle .slider {
        position: absolute;
        cursor: pointer;
        top: 0; left: 0; right: 0; bottom: 0;
        background: var(--rs-border);
        border-radius: 24px;
        transition: 0.2s;
    }
    .rs-toggle .slider:before {
        position: absolute;
        content: "";
        height: 18px; width: 18px;
        left: 3px; bottom: 3px;
        background: var(--rs-white);
        border-radius: 50%;
        transition: 0.2s;
        box-shadow: 0 1px 3px rgba(0,0,0,0.2);
    }
    .rs-toggle input:checked + .slider { background: var(--rs-black); }
    .rs-toggle input:checked + .slider:before { transform: translateX(20px); }

    /* ── TARGET SECTION ── */
    .rs-select-wrap {
        position: relative;
    }
    .rs-select {
        width: 100%;
        border: 1.5px solid var(--rs-border);
        border-radius: 7px;
        padding: 10px 36px 10px 14px;
        font-size: 13px;
        font-weight: 600;
        color: var(--rs-black);
        background: var(--rs-white);
        outline: none;
        cursor: pointer;
        appearance: none;
        -webkit-appearance: none;
        font-family: inherit;
        transition: border-color 0.15s;
    }
    .rs-select:focus { border-color: var(--rs-black); }
    .rs-select-wrap::after {
        content: '\F282';
        font-family: 'bootstrap-icons';
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        pointer-events: none;
        color: var(--rs-muted);
        font-size: 14px;
    }
    .rs-input-label {
        font-size: 11px;
        font-weight: 700;
        color: var(--rs-black);
        display: block;
        margin-bottom: 5px;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .rs-input-hint {
        font-size: 10px;
        color: var(--rs-muted);
        margin-top: 4px;
        line-height: 1.4;
    }

    /* ── PROYEKSI 24 JAM ── */
    .rs-proyeksi {
        background: var(--rs-light);
        border: 1.5px solid var(--rs-border);
        border-radius: 8px;
        padding: 14px 16px;
        margin-top: 16px;
    }
    .rs-proyeksi .proy-label {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        color: var(--rs-muted);
        margin-bottom: 8px;
        display: flex;
        justify-content: space-between;
    }
    .rs-proyeksi-bar {
        display: flex;
        height: 20px;
        border-radius: 6px;
        overflow: hidden;
        margin: 8px 0;
    }
    .rs-proyeksi-bar .seg {
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        font-weight: 700;
        color: var(--rs-white);
        transition: width 0.4s ease;
        white-space: nowrap;
        overflow: hidden;
    }
    .rs-proyeksi-bar .seg.belajar   { background: var(--rs-black); }
    .rs-proyeksi-bar .seg.tidur     { background: var(--rs-mid); }
    .rs-proyeksi-bar .seg.sisa      { background: var(--rs-border); color: var(--rs-muted); }
    .rs-proyeksi .proy-legend {
        display: flex;
        gap: 14px;
        font-size: 10px;
        color: var(--rs-muted);
        flex-wrap: wrap;
    }
    .rs-proyeksi .proy-legend .pl-item {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .rs-proyeksi .proy-legend .pl-dot {
        width: 8px; height: 8px;
        border-radius: 2px;
        display: inline-block;
    }

    /* ── PRIVASI / MANAJEMEN DATA ── */
    .rs-data-row {
        background: var(--rs-light);
        border: 1.5px solid var(--rs-border);
        border-radius: 8px;
        padding: 14px 16px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 12px;
    }
    .rs-data-row .dr-icon {
        width: 32px; height: 32px;
        background: var(--rs-white);
        border: 1.5px solid var(--rs-border);
        border-radius: 7px;
        display: flex; align-items: center; justify-content: center;
        font-size: 15px;
        color: var(--rs-black);
        flex-shrink: 0;
    }
    .rs-data-row .dr-info { flex: 1; }
    .rs-data-row .dr-title {
        font-size: 13px;
        font-weight: 700;
        color: var(--rs-black);
        margin-bottom: 3px;
    }
    .rs-data-row .dr-desc {
        font-size: 11px;
        color: var(--rs-muted);
        line-height: 1.4;
    }

    .rs-danger-box {
        background: #fff5f5;
        border: 1.5px solid #ffcdd2;
        border-radius: 8px;
        padding: 14px 16px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-top: 4px;
    }
    .rs-danger-box .db-icon {
        font-size: 16px;
        color: #c62828;
        flex-shrink: 0;
        margin-top: 2px;
    }
    .rs-danger-box .db-title {
        font-size: 13px;
        font-weight: 700;
        color: #c62828;
        margin-bottom: 3px;
    }
    .rs-danger-box .db-desc {
        font-size: 11px;
        color: #b71c1c;
        line-height: 1.4;
    }
    .btn-danger-rs {
        background: #c62828;
        color: var(--rs-white);
        border: none;
        border-radius: 7px;
        padding: 10px 14px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
        flex-shrink: 0;
        transition: background 0.15s;
        align-self: center;
    }
    .btn-danger-rs:hover { background: #b71c1c; }

    /* ── SIDEBAR PROFIL ── */
    .rs-profil-card {
        background: var(--rs-white);
        border: 1.5px solid var(--rs-border);
        border-radius: 12px;
        padding: 18px;
        margin-bottom: 16px;
    }
    .rs-profil-card .profil-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 14px;
        padding-bottom: 10px;
        border-bottom: 1px solid var(--rs-border);
    }
    .rs-profil-card .profil-label {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        color: var(--rs-muted);
    }
    .rs-profil-card .aktif-badge {
        background: #e8f5e9;
        color: #2d6a4f;
        font-size: 10px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 4px;
    }
    .rs-profil-card .profil-avatar {
        width: 48px; height: 48px;
        background: var(--rs-black);
        color: var(--rs-white);
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 22px;
        margin-bottom: 10px;
    }
    .rs-profil-card .profil-name {
        font-size: 15px;
        font-weight: 800;
        color: var(--rs-black);
        margin-bottom: 1px;
    }
    .rs-profil-card .profil-nim {
        font-size: 11px;
        color: var(--rs-muted);
        margin-bottom: 2px;
    }
    .rs-profil-card .profil-faculty {
        font-size: 11px;
        font-weight: 600;
        color: var(--rs-black);
        margin-bottom: 12px;
    }
    .rs-profil-row {
        display: flex;
        justify-content: space-between;
        font-size: 12px;
        padding: 6px 0;
        border-bottom: 1px solid var(--rs-border);
    }
    .rs-profil-row:last-of-type { border-bottom: none; }
    .rs-profil-row .pr-label { color: var(--rs-muted); }
    .rs-profil-row .pr-value { font-weight: 700; color: var(--rs-black); }

    /* ── BLUEPRINT CARD ── */
    .rs-blueprint-card {
        background: var(--rs-white);
        border: 1.5px dashed var(--rs-border);
        border-radius: 12px;
        padding: 16px 18px;
    }
    .rs-blueprint-card .bp-title {
        font-size: 12px;
        font-weight: 700;
        color: var(--rs-black);
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 8px;
    }
    .rs-blueprint-card .bp-desc {
        font-size: 11px;
        color: var(--rs-muted);
        margin-bottom: 10px;
        line-height: 1.5;
    }
    .rs-blueprint-card ul {
        list-style: none;
        padding: 0; margin: 0;
        font-size: 11px;
        color: var(--rs-muted);
    }
    .rs-blueprint-card ul li {
        padding: 3px 0;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .rs-blueprint-card ul li::before {
        content: '•';
        color: var(--rs-black);
        font-weight: 700;
    }
    .rs-blueprint-card .bp-engine {
        display: flex;
        justify-content: space-between;
        margin-top: 12px;
        padding-top: 10px;
        border-top: 1px solid var(--rs-border);
        font-size: 10px;
        color: var(--rs-muted);
        font-weight: 600;
    }

    /* ── MODAL KONFIRMASI ── */
    .rs-modal-overlay {
        display: none;
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,0.5);
        z-index: 9998;
        align-items: center;
        justify-content: center;
    }
    .rs-modal-overlay.show { display: flex; }
    .rs-modal {
        background: var(--rs-white);
        border-radius: 12px;
        padding: 28px;
        max-width: 400px;
        width: 90%;
        box-shadow: 0 20px 60px rgba(0,0,0,0.2);
    }
    .rs-modal .modal-icon {
        width: 48px; height: 48px;
        background: #fce4ec;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 22px;
        margin-bottom: 14px;
    }
    .rs-modal h5 {
        font-size: 16px;
        font-weight: 800;
        color: var(--rs-black);
        margin-bottom: 8px;
    }
    .rs-modal p {
        font-size: 13px;
        color: var(--rs-muted);
        margin-bottom: 20px;
        line-height: 1.6;
    }
    .rs-modal .modal-actions {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
    }

    /* Toast */
    .rs-toast {
        position: fixed;
        bottom: 24px; right: 24px;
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

    /* ── RESPONSIVE PENGATURAN ── */
    @media (max-width: 991.98px) {
        .col-lg-4 { margin-top: 0; }
        .rs-setting-card .sc-header { flex-wrap: wrap; gap: 8px; }
    }
    @media (max-width: 767.98px) {
        .rs-atur-header h1 { font-size: 20px; }
        .rs-toggle-row { gap: 12px; }
        .rs-toggle-row .tr-info { padding-right: 10px; }
        .rs-danger-box { flex-direction: column; gap: 10px; }
        .rs-danger-box .btn-danger-rs { width: 100%; text-align: center; }
        .rs-modal { padding: 20px; }
        .rs-modal .modal-actions { flex-direction: column-reverse; }
        .rs-modal .modal-actions button { width: 100%; justify-content: center; }
        .rs-proyeksi-bar .seg { font-size: 10px; }
        .rs-data-row { flex-wrap: wrap; }
    }
    @media (max-width: 575.98px) {
        .rs-setting-card { padding: 14px 12px; }
        .rs-setting-card .sc-header { flex-direction: column; gap: 6px; }
        .rs-proyeksi-bar .seg { font-size: 9px; }
        .rs-profil-card { margin-top: 0; }
        .d-flex.justify-content-between.align-items-start.mb-4 { flex-direction: column; gap: 10px; }
        .rs-blueprint-card { display: none; }
    }
</style>
@endpush

@section('content')

{{-- ══ HEADER ══ --}}
<div class="d-flex justify-content-between align-items-start mb-4">
    <div class="rs-atur-header mb-0">
        <div class="breadcrumb-label">
            MODUL 04 &bull; KONFIGURASI SISTEM
        </div>
        <h1>Pengaturan Akun &amp; Aplikasi</h1>
        <p class="atur-desc">Kelola preferensi notifikasi, target belajar, dan data pribadimu.</p>
    </div>
    <div class="rs-storage-pill">
        <span class="pill-dot"></span>
        Database: {{ config('database.default') }} Aktif
    </div>
</div>

<div class="row g-4">

{{-- ══ KOLOM KIRI: Pengaturan ══ --}}
<div class="col-lg-8">

    {{-- ── PREFERENSI NOTIFIKASI ── --}}
    <div class="rs-setting-card">
        <div class="sc-header">
            <div>
                <div class="sc-title">
                    Preferensi Notifikasi
                </div>
                <p class="sc-desc">Pengaturan sinyal pengingat berkala untuk menjaga ritme istirahat</p>
            </div>
            <span class="sc-badge">3 Opsi</span>
        </div>

        <div class="rs-toggle-row">
            <div class="tr-info">
                <div class="tr-title">Pengingat Jeda Belajar (setiap 2 jam)</div>
                <div class="tr-desc">Memberikan sinyal visual untuk meregangkan badan dan minum air mineral.</div>
            </div>
            <label class="rs-toggle">
                <input type="checkbox" id="toggleJeda" {{ $pengaturan->notif_jeda ? 'checked' : '' }} onchange="simpanPengaturan()">
                <span class="slider"></span>
            </label>
        </div>

        <div class="rs-toggle-row">
            <div class="tr-info">
                <div class="tr-title">Pengingat Catat Kondisi Harian (pukul 21:00)</div>
                <div class="tr-desc">Ajakan mencatat tingkat kelelahan dan pencapaian sebelum istirahat malam.</div>
            </div>
            <label class="rs-toggle">
                <input type="checkbox" id="toggleCatat" {{ $pengaturan->notif_catat ? 'checked' : '' }} onchange="simpanPengaturan()">
                <span class="slider"></span>
            </label>
        </div>

        <div class="rs-toggle-row">
            <div class="tr-info">
                <div class="tr-title">Rangkuman Mingguan via Email Mahasiswa</div>
                <div class="tr-desc">Kirim laporan rasio waktu belajar terhadap istirahat setiap Minggu malam.</div>
            </div>
            <label class="rs-toggle">
                <input type="checkbox" id="toggleEmail" {{ $pengaturan->notif_email ? 'checked' : '' }} onchange="simpanPengaturan()">
                <span class="slider"></span>
            </label>
        </div>
    </div>

    {{-- ── TARGET & PREFERENSI BELAJAR ── --}}
    <div class="rs-setting-card">
        <div class="sc-header">
            <div>
                <div class="sc-title">
                    Target &amp; Preferensi Belajar
                </div>
                <p class="sc-desc">Parameter ambang batas evaluasi algoritma keseimbangan semester 1</p>
            </div>
            <span class="sc-badge">Target: <span id="labelSks">{{ $pengaturan->target_belajar_jam }}</span> Jam</span>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="rs-input-label">
                    Target Belajar Harian
                    <i class="bi bi-info-circle text-rs-muted" title="Rekomendasi 1 SKS = 1 jam tatap muka + 2 jam mandiri"></i>
                </label>
                <div class="rs-select-wrap">
                <select class="rs-select" id="targetBelajar" onchange="updateProyeksi()">
                    <option value="3" {{ $pengaturan->target_belajar_jam == 3 ? 'selected' : '' }}>3 Jam / hari</option>
                    <option value="4" {{ $pengaturan->target_belajar_jam == 4 ? 'selected' : '' }}>4 Jam / hari (Rekomendasi Smt 1)</option>
                    <option value="5" {{ $pengaturan->target_belajar_jam == 5 ? 'selected' : '' }}>5 Jam / hari</option>
                    <option value="6" {{ $pengaturan->target_belajar_jam == 6 ? 'selected' : '' }}>6 Jam / hari</option>
                </select>
                </div>
                <div class="rs-input-hint">Berdasarkan rasio 1 SKS = 1 jam tatap muka + 2 jam mandiri.</div>
            </div>
            <div class="col-md-6">
                <label class="rs-input-label">
                    Waktu Tidur Ideal
                </label>
                <div class="rs-select-wrap">
                    <select class="rs-select" id="targetTidur" onchange="updateProyeksi()">
                        <option value="6" {{ $pengaturan->target_tidur_jam == 6 ? 'selected' : '' }}>6 Jam / hari (Minimum)</option>
                        <option value="7" {{ $pengaturan->target_tidur_jam == 7 ? 'selected' : '' }}>7 Jam / hari (Optimal)</option>
                        <option value="8" {{ $pengaturan->target_tidur_jam == 8 ? 'selected' : '' }}>8 Jam / hari (Ideal)</option>
                    </select>
                </div>
                <div class="rs-input-hint">Standar kesehatan kognitif untuk konsolidasi memori materi kuliah.</div>
            </div>
        </div>

        {{-- Proyeksi 24 Jam --}}
        <div class="rs-proyeksi">
            <div class="proy-label">
                <span>PROYEKSI RASIO 24 JAM</span>
                <span id="proyeksiRasio">Belajar: 17% | Tidur: 29% | Sisa: 54%</span>
            </div>
            <div class="rs-proyeksi-bar" id="proyBar">
                <div class="seg belajar"  id="segBelajar"  style="width:17%;">Belajar (4j)</div>
                <div class="seg tidur"    id="segTidur"    style="width:29%;">Tidur (7j)</div>
                <div class="seg sisa"     id="segSisa"     style="width:54%;color:var(--rs-muted);">Waktu Fleksibel (13j)</div>
            </div>
            <div class="rs-proyeksi .proy-legend d-flex gap-3 flex-wrap mt-2" style="font-size:11px;color:var(--rs-muted);">
                <span style="display:flex;align-items:center;gap:4px;">
                    <span style="width:9px;height:9px;background:var(--rs-black);border-radius:2px;display:inline-block;"></span>
                    Belajar (<span id="legBelajar">4j</span>)
                </span>
                <span style="display:flex;align-items:center;gap:4px;">
                    <span style="width:9px;height:9px;background:var(--rs-mid);border-radius:2px;display:inline-block;"></span>
                    Tidur (<span id="legTidur">7j</span>)
                </span>
                <span style="display:flex;align-items:center;gap:4px;">
                    <span style="width:9px;height:9px;background:var(--rs-border);border-radius:2px;display:inline-block;"></span>
                    Waktu Fleksibel (<span id="legSisa">13j</span>)
                </span>
            </div>
        </div>
    </div>

    {{-- ── MANAJEMEN DATA & PRIVASI ── --}}
    <div class="rs-setting-card">
        <div class="sc-header">
            <div>
                <div class="sc-title">
                    Manajemen Data &amp; Privasi
                </div>
                <p class="sc-desc">Kendali penuh atas data pribadi yang tersimpan di akunmu</p>
            </div>
            <span class="sc-badge" style="color:#2d6a4f;border-color:#a5d6a7;background:#e8f5e9;">Ver: 1.0.4</span>
        </div>

        {{-- Penyimpanan Terisolasi --}}
        <div class="rs-data-row">
            <div class="dr-info">
                <div class="dr-title">Data Terhubung ke Akun</div>
                <div class="dr-desc">
                    Seluruh riwayat belajar, catatan harian, dan pengaturan tersimpan aman di server
                    dan hanya dapat diakses setelah login dengan akunmu.
                </div>
            </div>
        </div>

        {{-- Ekspor Data --}}
        <div class="d-flex justify-content-between align-items-center py-3" style="border-bottom:1px solid var(--rs-border);">
            <div>
                <div style="font-size:13px;font-weight:700;color:var(--rs-black);">Salinan Data Cadangan</div>
                <div style="font-size:11px;color:var(--rs-muted);">Unduh seluruh rekaman jadwal dan jurnal ke format terbuka.</div>
            </div>
            <button class="btn btn-rs-primary btn-sm" onclick="eksporData()">
                <i class="bi bi-download me-1"></i>Ekspor Data (CSV/JSON)
            </button>
        </div>

        {{-- Hapus Data --}}
        <div class="rs-danger-box mt-3">
            <i class="bi bi-exclamation-triangle-fill db-icon"></i>
            <div class="dr-info">
                <div class="db-title">Hapus Seluruh Arsip Belajar</div>
                <div class="db-desc">
                    Tindakan ini akan mengosongkan seluruh riwayat belajar dan catatan harian akunmu secara permanen.
                </div>
            </div>
            <button class="btn-danger-rs ms-3" onclick="konfirmasiHapus()">
                <i class="bi bi-trash3 me-1"></i>Hapus Semua Data
            </button>
        </div>
    </div>

</div>

{{-- ══ KOLOM KANAN: Profil + Blueprint ══ --}}
<div class="col-lg-4">

    {{-- Profil Mahasiswa --}}
    <div class="rs-profil-card">
        <div class="profil-header">
            <span class="profil-label">Profil Mahasiswa</span>
            <span class="aktif-badge">Aktif</span>
        </div>
        <div class="profil-avatar" id="profilAvatar">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <div class="profil-name" id="profilNamaDisplay">{{ auth()->user()->name }}</div>
        <div class="profil-nim" id="profilNimDisplay">NIM: {{ auth()->user()->nim ?? '-' }}</div>
        <div class="profil-faculty" id="profilProdiDisplay">{{ auth()->user()->prodi ?? 'Prodi belum diisi' }}</div>

        {{-- ── FORM EDIT (tersembunyi secara default) ── --}}
        <div id="profilForm" style="display:none;margin-top:12px;">
            <div style="display:flex;flex-direction:column;gap:10px;">

                <div>
                    <label class="rs-input-label">Nama Lengkap</label>
                    <input type="text" id="editNama" class="rs-select" style="font-weight:400;"
                        value="{{ auth()->user()->name }}" placeholder="Nama Lengkap">
                </div>

                <div>
                    <label class="rs-input-label">Username</label>
                    <input type="text" id="editUsername" class="rs-select" style="font-weight:400;"
                        value="{{ auth()->user()->username ?? '' }}" placeholder="Contoh: budi.santoso"
                        maxlength="30" autocapitalize="none" spellcheck="false">
                    <div class="rs-input-hint">3–30 karakter: huruf kecil, angka, titik, atau garis bawah. Bisa dipakai untuk masuk selain email.</div>
                </div>

                <div>
                    <label class="rs-input-label">NIM</label>
                    <input type="text" id="editNim" class="rs-select" style="font-weight:400;"
                        value="{{ auth()->user()->nim ?? '' }}" placeholder="Nomor Induk Mahasiswa">
                </div>

                <div>
                    <label class="rs-input-label">Program Studi</label>
                    <input type="text" id="editProdi" class="rs-select" style="font-weight:400;"
                        value="{{ auth()->user()->prodi ?? '' }}" placeholder="Contoh: Teknik Informatika">
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
                    <div>
                        <label class="rs-input-label">Semester</label>
                        <div class="rs-select-wrap">
                            <select class="rs-select" id="editSemester">
                                @for($i = 1; $i <= 14; $i++)
                                    <option value="{{ $i }}" {{ (auth()->user()->semester == $i) ? 'selected' : '' }}>
                                        Sem. {{ $i }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="rs-input-label">Beban SKS</label>
                        <input type="number" id="editSks" class="rs-select" style="font-weight:400;"
                            value="{{ auth()->user()->beban_sks ?? 20 }}"
                            min="1" max="160" placeholder="SKS">
                    </div>
                </div>

                <div>
                    <label class="rs-input-label">
                        Tanggal Mulai Kuliah
                    </label>
                    <input type="date" id="editTanggalMulai" class="rs-select" style="font-weight:400;"
                        value="{{ auth()->user()->tanggal_mulai_kuliah ? auth()->user()->tanggal_mulai_kuliah->format('Y-m-d') : '' }}">
                    <div class="rs-input-hint">Dipakai untuk menghitung pekan kuliah saat ini secara otomatis.</div>
                </div>

                <div>
                    <label class="rs-input-label">Email</label>
                    <input type="email" id="editEmail" class="rs-select" style="font-weight:400;"
                        value="{{ auth()->user()->email }}" placeholder="email@kampus.ac.id">
                </div>

                <div>
                    <label class="rs-input-label">
                        Password Baru
                        <span style="font-weight:400;color:var(--rs-muted);">(kosongkan jika tidak diganti)</span>
                    </label>
                    <input type="password" id="editPassword" class="rs-select" style="font-weight:400;"
                        placeholder="Min. 8 karakter">
                </div>
                <div>
                    <label class="rs-input-label">Konfirmasi Password Baru</label>
                    <input type="password" id="editPasswordConfirm" class="rs-select" style="font-weight:400;"
                        placeholder="Ulangi password baru">
                </div>

                <div style="display:flex;gap:8px;margin-top:4px;">
                    <button class="btn btn-rs-primary btn-sm flex-fill" onclick="simpanProfil()">
                        Simpan
                    </button>
                    <button class="btn btn-rs-outline btn-sm" onclick="toggleEditProfil(false)">
                        Batal
                    </button>
                </div>
            </div>
        </div>

        {{-- ── TAMPILAN STATIS (default) ── --}}
        <div id="profilStatik">
            <div class="rs-profil-row">
                <span class="pr-label">Semester:</span>
                <span class="pr-value" id="displaySemester">{{ auth()->user()->semester ?? '-' }}</span>
            </div>
            <div class="rs-profil-row">
                <span class="pr-label">Beban SKS:</span>
                <span class="pr-value" id="displaySks">{{ auth()->user()->beban_sks ?? 20 }} SKS</span>
            </div>
            <div class="rs-profil-row">
                <span class="pr-label">Pekan Kuliah:</span>
                <span class="pr-value" style="color:#2d6a4f;" id="displayPekan">
                    @if(auth()->user()->pekan_kuliah)
                        Pekan ke-{{ auth()->user()->pekan_kuliah }}
                    @else
                        <span style="color:var(--rs-muted);font-weight:400;">Isi tanggal mulai kuliah</span>
                    @endif
                </span>
            </div>
            <div class="rs-profil-row">
                <span class="pr-label">Target Belajar:</span>
                <span class="pr-value" id="profilTarget">{{ $pengaturan->target_belajar_jam }} Jam / hari</span>
            </div>

            <button class="btn btn-rs-outline w-100 mt-3 btn-sm" onclick="toggleEditProfil(true)">
                Edit Profil
            </button>
        </div>
    </div>

    {{-- Blueprint Lo-Fi --}}
    <div class="rs-blueprint-card">
        <div class="bp-title">
            Prinsip Blueprint Lo-Fi
        </div>
        <div class="bp-desc">
            Halaman ini memprioritaskan tata letak fungsional tanpa distraksi visual.
            Garis pembatas 1px hingga 2px merepresentasikan partisi arsitektural antarmuka sistem.
        </div>
        <ul>
            <li>Palet monokromatik terverifikasi</li>
            <li>Kontras tinggi rasio AA/AAA</li>
            <li>State interaktif langsung terlihat</li>
        </ul>
        <div class="bp-engine">
            <span>Engine: RestudyCore</span>
            <span>BUILD-2026.1</span>
        </div>
    </div>

</div>
</div>

{{-- ══ MODAL KONFIRMASI HAPUS ══ --}}
<div class="rs-modal-overlay" id="modalHapus">
    <div class="rs-modal">
        <div class="modal-icon">
            <i class="bi bi-trash3-fill" style="color:#c62828;"></i>
        </div>
        <h5>Hapus Semua Data?</h5>
        <p>
            Semua riwayat belajar, catatan harian, dan pengaturan akan
            dihapus permanen dari akunmu. Tindakan ini <strong>tidak dapat dibatalkan</strong>.
        </p>
        <div class="modal-actions">
            <button class="btn btn-rs-outline" onclick="tutupModal()">Batalkan</button>
            <button class="btn-danger-rs" onclick="hapusSemuaData()">
                <i class="bi bi-trash3 me-1"></i>Ya, Hapus Semua
            </button>
        </div>
    </div>
</div>

{{-- Toast --}}
<div class="rs-toast" id="toastMsg">
    <i class="bi bi-check-circle-fill" id="toastIcon"></i>
    <span id="toastText">Pengaturan tersimpan.</span>
</div>

{{-- Script profil inline agar tersedia sebelum @stack('scripts') --}}
<script>
function toggleEditProfil(show) {
    document.getElementById('profilForm').style.display   = show ? 'block' : 'none';
    document.getElementById('profilStatik').style.display = show ? 'none'  : 'block';
}

async function simpanProfil() {
    const password        = document.getElementById('editPassword').value;
    const passwordConfirm = document.getElementById('editPasswordConfirm').value;

    if (password && password !== passwordConfirm) {
        showToast('Konfirmasi password tidak cocok.', false); return;
    }
    if (password && password.length < 8) {
        showToast('Password minimal 8 karakter.', false); return;
    }

    try {
        const res = await fetch('{{ route("profil.update") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                name:                  document.getElementById('editNama').value,
                username:              document.getElementById('editUsername').value,
                nim:                   document.getElementById('editNim').value,
                prodi:                 document.getElementById('editProdi').value,
                semester:              document.getElementById('editSemester').value,
                beban_sks:             document.getElementById('editSks').value,
                tanggal_mulai_kuliah:  document.getElementById('editTanggalMulai').value || null,
                email:                 document.getElementById('editEmail').value,
                password:              password || null,
                password_confirmation: passwordConfirm || null,
            }),
        });

        const data = await res.json();
        if (!res.ok) {
            const firstError = data.errors
                ? Object.values(data.errors)[0][0]
                : (data.message || 'Gagal menyimpan.');
            showToast(firstError, false);
            return;
        }

        const nama  = document.getElementById('editNama').value;
        const nim   = document.getElementById('editNim').value;
        const prodi = document.getElementById('editProdi').value;
        const sks   = document.getElementById('editSks').value;
        const sem   = document.getElementById('editSemester').value;

        document.getElementById('profilNamaDisplay').textContent  = nama;
        document.getElementById('profilNimDisplay').textContent   = 'NIM: ' + (nim || '-');
        document.getElementById('profilProdiDisplay').textContent = prodi || 'Prodi belum diisi';
        document.getElementById('profilAvatar').textContent       = nama.charAt(0).toUpperCase();
        document.getElementById('displaySemester').textContent    = sem;
        document.getElementById('displaySks').textContent         = sks + ' SKS';

        const tglMulai = document.getElementById('editTanggalMulai').value;
        if (tglMulai) {
            const hari  = Math.floor((Date.now() - new Date(tglMulai)) / (1000 * 60 * 60 * 24));
            const pekan = Math.max(1, Math.floor(hari / 7) + 1);
            document.getElementById('displayPekan').textContent = 'Pekan ke-' + pekan;
        }

        document.getElementById('editPassword').value        = '';
        document.getElementById('editPasswordConfirm').value = '';

        showToast(data.message);
        toggleEditProfil(false);

    } catch (e) {
        showToast('Koneksi ke server gagal.', false);
    }
}
</script>

@endsection

@push('scripts')
<script>
// ══ PROYEKSI 24 JAM ══
let _initialLoad = true;
function updateProyeksi() {
    const belajar = parseInt(document.getElementById('targetBelajar').value);
    const tidur   = parseInt(document.getElementById('targetTidur').value);
    const sisa    = 24 - belajar - tidur;

    const pBelajar = Math.round((belajar / 24) * 100);
    const pTidur   = Math.round((tidur   / 24) * 100);
    const pSisa    = 100 - pBelajar - pTidur;

    document.getElementById('segBelajar').style.width = pBelajar + '%';
    document.getElementById('segTidur').style.width   = pTidur   + '%';
    document.getElementById('segSisa').style.width    = pSisa    + '%';

    document.getElementById('segBelajar').textContent = `Belajar (${belajar}j)`;
    document.getElementById('segTidur').textContent   = `Tidur (${tidur}j)`;
    document.getElementById('segSisa').textContent    = `Waktu Fleksibel (${sisa}j)`;

    document.getElementById('proyeksiRasio').textContent =
        `Belajar: ${pBelajar}% | Tidur: ${pTidur}% | Sisa: ${pSisa}%`;

    document.getElementById('legBelajar').textContent = belajar + 'j';
    document.getElementById('legTidur').textContent   = tidur   + 'j';
    document.getElementById('legSisa').textContent    = sisa    + 'j';

    document.getElementById('profilTarget').textContent = belajar + ' Jam / hari';
    document.getElementById('labelSks').textContent = belajar;

    if (_initialLoad) { _initialLoad = false; return; }
    simpanPengaturan();
}

// ══ SIMPAN KE SERVER (AJAX) ══
async function simpanPengaturan() {
    try {
        const res = await fetch('{{ route('atur.simpan') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                notif_jeda:     document.getElementById('toggleJeda').checked,
                notif_catat:    document.getElementById('toggleCatat').checked,
                notif_email:    document.getElementById('toggleEmail').checked,
                target_belajar: document.getElementById('targetBelajar').value,
                target_tidur:   document.getElementById('targetTidur').value,
            }),
        });
        const data = await res.json();
        if (!res.ok) {
            const pesan = data.message || 'Gagal menyimpan pengaturan.';
            showToast(pesan, false);
            return;
        }
        showToast(data.message);
    } catch (e) {
        showToast('Koneksi ke server gagal.', false);
    }
}

// ══ EKSPOR DATA (dari database) ══
function eksporData() {
    window.location.href = '{{ route('atur.ekspor') }}';
}

// ══ KONFIRMASI HAPUS ══
function konfirmasiHapus() {
    document.getElementById('modalHapus').classList.add('show');
}
function tutupModal() {
    document.getElementById('modalHapus').classList.remove('show');
}
async function hapusSemuaData() {
    tutupModal();
    showToast('Menghapus data...');
    try {
        const res = await fetch('{{ route('atur.hapus') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
        });
        const data = await res.json();
        showToast(data.message, data.success);
        if (data.success) setTimeout(() => window.location.reload(), 1500);
    } catch (e) {
        showToast('Koneksi ke server gagal.', false);
    }
}

// ══ TOAST ══
function showToast(msg, ok = true) {
    const toast = document.getElementById('toastMsg');
    const text  = document.getElementById('toastText');
    text.textContent = msg;
    toast.style.background = ok ? 'var(--rs-black)' : '#c62828';
    document.getElementById('toastIcon').className = ok ? 'bi bi-check-circle-fill' : 'bi bi-exclamation-circle-fill';
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 2500);
}

// ══ INIT ══
document.addEventListener('DOMContentLoaded', () => {
    updateProyeksi();
});
</script>
@endpush
