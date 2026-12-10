@extends('layouts.app')

@section('title', 'Timer Sesi')

@push('styles')
<style>
    /* ── HEADER SESI ── */
    .rs-timer-header {
        background: var(--rs-white);
        border: 1.5px solid var(--rs-border);
        border-radius: 10px;
        padding: 14px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
    }
    .rs-timer-header .modul-label {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        color: var(--rs-muted);
        margin-bottom: 2px;
    }
    .rs-timer-header .session-title {
        font-size: 18px;
        font-weight: 800;
        color: var(--rs-black);
        letter-spacing: -0.3px;
    }
    .rs-timer-header .focus-badge {
        background: #e8f5e9;
        color: #2d6a4f;
        font-size: 10px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 4px;
        letter-spacing: 0.5px;
        margin-left: 10px;
    }
    .rs-timer-header .sks-pill {
        font-size: 11px;
        font-weight: 600;
        color: var(--rs-muted);
        border: 1.5px solid var(--rs-border);
        padding: 5px 12px;
        border-radius: 6px;
    }

    /* ── META BAR ── */
    .rs-timer-meta {
        display: flex;
        gap: 24px;
        font-size: 11px;
        color: var(--rs-muted);
        margin-bottom: 20px;
        padding: 0 2px;
    }
    .rs-timer-meta .meta-item {
        display: flex;
        align-items: center;
        gap: 5px;
        font-weight: 600;
    }
    .rs-timer-meta .meta-item i { font-size: 12px; }

    /* ── MAIN LAYOUT ── */
    .rs-timer-layout {
        display: grid;
        grid-template-columns: 1fr 320px;
        gap: 20px;
        align-items: start;
    }

    /* ── CIRCULAR TIMER ── */
    .rs-timer-panel {
        background: var(--rs-white);
        border: 1.5px solid var(--rs-border);
        border-radius: 12px;
        padding: 32px 24px 24px;
    }

    .rs-timer-circle-wrap {
        display: flex;
        justify-content: center;
        margin-bottom: 24px;
    }

    .rs-timer-circle {
        position: relative;
        width: 220px;
        height: 220px;
    }

    .rs-timer-circle svg {
        transform: rotate(-90deg);
        position: absolute;
        top: 0; left: 0;
    }

    .rs-timer-circle .circle-bg {
        fill: none;
        stroke: var(--rs-border);
        stroke-width: 8;
    }

    .rs-timer-circle .circle-progress {
        fill: none;
        stroke: var(--rs-black);
        stroke-width: 8;
        stroke-linecap: round;
        transition: stroke-dashoffset 1s linear;
    }

    .rs-timer-circle .circle-inner {
        position: absolute;
        top: 50%; left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
    }

    .rs-timer-circle .circle-inner .timer-label {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: var(--rs-muted);
        margin-bottom: 2px;
    }

    .rs-timer-circle .circle-inner .timer-display {
        font-size: 36px;
        font-weight: 800;
        color: var(--rs-black);
        letter-spacing: -1px;
        font-variant-numeric: tabular-nums;
        line-height: 1;
    }

    .rs-timer-circle .circle-inner .timer-sub {
        font-size: 11px;
        color: var(--rs-muted);
        margin-top: 4px;
    }

    .rs-timer-circle .circle-inner .timer-intensity {
        font-size: 11px;
        color: #2d6a4f;
        font-weight: 600;
        margin-top: 2px;
    }

    /* ── BREAK ALERT ── */
    .rs-break-alert {
        background: var(--rs-light);
        border: 1.5px solid var(--rs-border);
        border-radius: 8px;
        padding: 12px 16px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 20px;
    }
    .rs-break-alert i { color: var(--rs-muted); font-size: 14px; margin-top: 1px; }
    .rs-break-alert .alert-title {
        font-size: 12px;
        font-weight: 700;
        color: var(--rs-black);
    }
    .rs-break-alert .alert-desc {
        font-size: 11px;
        color: var(--rs-muted);
        margin-top: 2px;
    }
    .rs-break-alert .alert-time {
        margin-left: auto;
        font-size: 11px;
        font-weight: 700;
        color: var(--rs-black);
        white-space: nowrap;
        flex-shrink: 0;
    }

    /* ── ACTION BUTTONS ── */
    .rs-timer-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 10px;
    }
    .rs-timer-actions-secondary {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    /* ── TIPS BANNER ── */
    .rs-tips-banner {
        background: var(--rs-light);
        border: 1.5px solid var(--rs-border);
        border-radius: 8px;
        padding: 12px 16px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-top: 16px;
        position: relative;
    }
    .rs-tips-banner i { color: var(--rs-muted); font-size: 16px; flex-shrink: 0; }
    .rs-tips-banner .tips-title { font-size: 12px; font-weight: 700; color: var(--rs-black); }
    .rs-tips-banner .tips-desc  { font-size: 11px; color: var(--rs-muted); margin-top: 2px; }
    .rs-tips-banner .btn-close-tips {
        position: absolute; top: 10px; right: 12px;
        background: none; border: none; cursor: pointer;
        color: var(--rs-muted); font-size: 14px; padding: 0;
    }

    /* ── SIDEBAR NOTES ── */
    .rs-notes-panel {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .rs-notes-card {
        background: var(--rs-white);
        border: 1.5px solid var(--rs-border);
        border-radius: 10px;
        padding: 16px;
    }

    .rs-notes-card .notes-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }

    .rs-notes-card .notes-header .notes-title {
        font-size: 13px;
        font-weight: 700;
        color: var(--rs-black);
    }

    .rs-notes-card .notes-header .notes-auto {
        font-size: 10px;
        color: #2d6a4f;
        font-weight: 600;
    }

    .rs-notes-card textarea {
        width: 100%;
        border: 1.5px solid var(--rs-border);
        border-radius: 6px;
        padding: 10px 12px;
        font-size: 12px;
        color: var(--rs-black);
        resize: none;
        outline: none;
        font-family: inherit;
        background: var(--rs-light);
        transition: border-color 0.15s;
    }
    .rs-notes-card textarea:focus { border-color: var(--rs-muted); background: var(--rs-white); }
    .rs-notes-card textarea::placeholder { color: var(--rs-muted); }

    .rs-notes-card .notes-sub-label {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.7px;
        text-transform: uppercase;
        color: var(--rs-muted);
        margin: 12px 0 8px;
    }

    /* ── CHECKLIST ── */
    .rs-checklist-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 5px 0;
        border-bottom: 1px solid var(--rs-border);
        font-size: 12px;
        color: var(--rs-black);
    }
    .rs-checklist-item:last-child { border-bottom: none; }
    .rs-checklist-item input[type=checkbox] { accent-color: var(--rs-black); width: 14px; height: 14px; cursor: pointer; }
    .rs-checklist-item label { cursor: pointer; margin: 0; flex: 1; }
    .rs-checklist-item label.checked { text-decoration: line-through; color: var(--rs-muted); }
    .rs-checklist-item .btn-hapus-item {
        background: none; border: none; padding: 2px 4px;
        color: var(--rs-muted); font-size: 11px; cursor: pointer; line-height: 1;
    }
    .rs-checklist-item .btn-hapus-item:hover { color: #c62828; }
    .rs-checklist-empty { font-size: 12px; color: var(--rs-muted); padding: 4px 0 8px; }
    .rs-checklist-add { display: flex; gap: 6px; margin-top: 8px; }
    .rs-checklist-add input {
        flex: 1; min-width: 0; font-size: 12px; padding: 6px 10px;
        border: 1.5px solid var(--rs-border); border-radius: 6px; outline: none;
        background: var(--rs-light);
    }
    .rs-checklist-add input:focus { border-color: var(--rs-muted); background: var(--rs-white); }
    .rs-checklist-add button {
        font-size: 12px; font-weight: 600; padding: 6px 12px; border-radius: 6px;
        border: 1.5px solid var(--rs-black); background: var(--rs-black); color: var(--rs-white); cursor: pointer;
    }

    /* ── BALANCE MINI ── */
    .rs-balance-mini .bm-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 6px;
        font-size: 12px;
    }
    .rs-balance-mini .bm-row .bm-label { color: var(--rs-black); font-weight: 500; }
    .rs-balance-mini .bm-row .bm-val   { color: var(--rs-black); font-weight: 700; }
    .rs-balance-mini .ideal-label {
        font-size: 10px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 3px;
        background: var(--rs-black);
        color: var(--rs-white);
        letter-spacing: 0.3px;
    }

    /* ── NEXT SESSION ── */
    .rs-next-session {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        background: var(--rs-light);
        border-radius: 7px;
        margin-top: 4px;
        cursor: pointer;
        transition: background 0.15s;
    }
    .rs-next-session:hover { background: var(--rs-border); }
    .rs-next-session .ns-icon {
        width: 28px; height: 28px;
        background: var(--rs-white);
        border: 1.5px solid var(--rs-border);
        border-radius: 6px;
        display: flex; align-items: center; justify-content: center;
        font-size: 13px; color: var(--rs-black);
    }
    .rs-next-session .ns-info .ns-title { font-size: 12px; font-weight: 700; color: var(--rs-black); }
    .rs-next-session .ns-info .ns-sub   { font-size: 10px; color: var(--rs-muted); }
    .rs-next-session .ns-arrow { margin-left: auto; color: var(--rs-muted); font-size: 14px; }

    /* ── RESPONSIVE TIMER ── */
    @media (max-width: 991.98px) {
        .rs-timer-layout { grid-template-columns: 1fr; }
        .rs-notes-panel { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    }
    @media (max-width: 767.98px) {
        .rs-timer-header { flex-direction: column; gap: 10px; align-items: flex-start; }
        .rs-timer-meta { flex-wrap: wrap; gap: 10px; }
        .rs-notes-panel { grid-template-columns: 1fr; }
        .rs-timer-circle { width: 180px; height: 180px; }
        .rs-timer-circle svg { width: 180px; height: 180px; }
        .rs-timer-circle .circle-inner .timer-display { font-size: 28px; }
    }
    @media (max-width: 575.98px) {
        .rs-timer-actions,
        .rs-timer-actions-secondary { grid-template-columns: 1fr; }
        .rs-timer-circle-wrap { margin-bottom: 16px; }
        .rs-timer-circle { width: 160px; height: 160px; }
        .rs-timer-circle svg { width: 160px; height: 160px; }
        .rs-timer-circle .circle-inner .timer-display { font-size: 24px; }
        .rs-break-alert { flex-direction: column; gap: 6px; }
        .rs-break-alert .alert-time { align-self: flex-start; }
    }
</style>
@endpush

@section('content')

{{-- Flash message --}}
@if(session('success'))
<div style="background:#e8f5e9;border:1.5px solid #a5d6a7;border-radius:8px;padding:12px 16px;margin-bottom:16px;font-size:13px;color:#2d6a4f;display:flex;align-items:center;gap:8px;">
    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
</div>
@endif

{{-- ══ FORM MULAI SESI ══ --}}
<div class="rs-timer-header">
    <div>
        <div class="modul-label">
            MODUL 01
            <span class="focus-badge" id="statusFokusLabel">
                <i class="bi bi-circle-fill" style="font-size:7px;vertical-align:middle;"></i> Siap Belajar
            </span>
        </div>
        <div class="session-title" id="judul-sesi">Sesi Belajar Mandiri</div>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <span class="sks-pill">
            Semester {{ auth()->user()->semester ?? '1' }}
        </span>
        {{-- Form input nama sesi --}}
        <div style="display:flex;gap:8px;align-items:center;">
            <input type="text" id="inputNamaSesi" class="rs-input"
                style="width:200px;padding:6px 10px;font-size:12px;"
                placeholder="Nama sesi (cth: Algoritma)" value="Sesi Belajar Mandiri">
            <input type="text" id="inputKodeMK" class="rs-input"
                style="width:90px;padding:6px 10px;font-size:12px;"
                placeholder="Kode MK">
        </div>
    </div>
</div>

{{-- ══ META BAR ══ --}}
<div class="rs-timer-meta">
    <div class="meta-item">
        <span>TARGET: 02:00:00</span>
    </div>
    <div class="meta-item">
        <span>LOOP_ID #CS101-W03</span>
    </div>
    <div class="meta-item">
        <span>ENERGI: <strong style="color:#0d0d0d;">85%</strong></span>
    </div>
</div>

{{-- ══ MAIN LAYOUT ══ --}}
<div class="rs-timer-layout">

    {{-- ── KIRI: Timer + Aksi ── --}}
    <div>
        <div class="rs-timer-panel">

            {{-- Circular Timer --}}
            <div class="rs-timer-circle-wrap">
                <div class="rs-timer-circle">
                    <svg width="220" height="220" viewBox="0 0 220 220">
                        <circle class="circle-bg" cx="110" cy="110" r="98"/>
                        <circle class="circle-progress" id="timerCircle"
                            cx="110" cy="110" r="98"
                            stroke-dasharray="615.75"
                            stroke-dashoffset="0"/>
                    </svg>
                    <div class="circle-inner">
                        <div class="timer-label">Waktu Berlalu</div>
                        <div class="timer-display" id="timerDisplay">00:00:00</div>
                        <div class="timer-sub">Siklus Pomodoro Mahasiswa</div>
                        <div class="timer-intensity">
                            Fokus Intensitas: <span id="intensityLabel">Stabil</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Break Alert --}}
            <div class="rs-break-alert">
                <div>
                    <div class="alert-title">Ambil jeda setelah 2 jam</div>
                    <div class="alert-desc">
                        Otak kognitif mahasiswa baru menyerap materi optimal dalam interval 90–120 menit.
                        <span id="breakCountdown">Sisa 2 jam 0 menit</span> menuju jeda istirahat peregangan.
                    </div>
                </div>
                <div class="alert-time">Sisa <span id="breakTimeLeft">120 mnt</span></div>
            </div>

            {{-- Tombol Utama --}}
            <div class="rs-timer-actions">
                <button class="btn btn-rs-outline" id="btnPause" onclick="pauseTimer()">
                    <i class="bi bi-pause-circle me-1"></i>Jeda Sesi
                </button>
                <button class="btn btn-rs-primary" id="btnFinish" onclick="finishSession()">
                    Selesai &amp; Simpan
                </button>
            </div>

            {{-- Tombol Sekunder --}}
            <div class="rs-timer-actions-secondary">
                <button class="btn btn-rs-outline btn-sm" onclick="addTime(5)">
                    +5 Menit Ekstensi
                </button>
                <button class="btn btn-rs-outline btn-sm" onclick="simpanJedaCepat()">
                    Ambil Jeda (10m)
                </button>
            </div>

            {{-- Tips Banner --}}
            <div class="rs-tips-banner" id="tipsBanner">
                <div>
                    <div class="tips-title">Tips Fokus Mahasiswa Baru:</div>
                    <div class="tips-desc">
                        Jauhkan notifikasi media sosial selama sesi berlangsung.
                        Simpan ponsel di luar jangkauan tangan untuk mencegah distraksi mikro.
                    </div>
                </div>
                <button class="btn-close-tips" onclick="document.getElementById('tipsBanner').style.display='none'">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

        </div>
    </div>

    {{-- ── KANAN: Catatan Cepat + Info ── --}}
    <div class="rs-notes-panel">

        {{-- Catatan Cepat --}}
        <div class="rs-notes-card">
            <div class="notes-header">
                <span class="notes-title">Catatan Cepat Sesi</span>
                <span class="notes-auto" title="Catatan dan checklist hanya tersimpan di browser ini">Tersimpan di browser ini</span>
            </div>

            <div class="notes-sub-label">IDE / Rangkuman Singkat</div>
            <textarea rows="3" placeholder="Tulis baris kode yang ingin ditanyakan ke dosen atau poin tugas praktikum..." id="quickNote"></textarea>

            <div class="notes-sub-label">Checklist Sesi</div>
            <div id="checklistList"></div>
            <div class="rs-checklist-empty" id="checklistEmpty">
                Belum ada item. Tulis poin yang ingin kamu selesaikan di sesi ini.
            </div>
            <form class="rs-checklist-add" onsubmit="tambahChecklist(event)">
                <input type="text" id="checklistInput" maxlength="120"
                    placeholder="Tambah item, lalu tekan Enter" autocomplete="off">
                <button type="submit">Tambah</button>
            </form>
        </div>

        {{-- Keseimbangan Hari Ini --}}
        <div class="rs-notes-card">
            <div class="notes-header">
                <span class="notes-title">Keseimbangan Hari Ini</span>
                <span class="ideal-label">Ideal 60:40</span>
            </div>
            <div class="rs-balance-mini">
                <div class="bm-row">
                    <span class="bm-label">Kuliah &amp; Belajar</span>
                    <span class="bm-val">4.5 Jam</span>
                </div>
                <div class="rs-progress mb-2">
                    <div class="fill" style="width:75%;"></div>
                </div>
                <div class="bm-row">
                    <span class="bm-label">Istirahat &amp; Rehat</span>
                    <span class="bm-val">2.8 Jam</span>
                </div>
                <div class="rs-progress mb-2">
                    <div class="fill muted" style="width:47%;"></div>
                </div>
            </div>
            <div class="rs-tips-banner" style="margin-top:8px;padding:10px 12px;">
                <div class="tips-desc" style="font-size:11px;">
                    Setelah sesi ini, luangkan 15 menit jalan santai keluar ruangan.
                </div>
            </div>
        </div>

        {{-- Riwayat Sesi Hari Ini --}}
        <div class="rs-notes-card">
            <div class="notes-sub-label mb-2">Riwayat Sesi Hari Ini</div>
            @forelse($riwayat as $s)
            <div style="display:flex;align-items:center;gap:8px;padding:7px 0;border-bottom:1px solid var(--rs-border);">
                <div style="width:28px;height:28px;border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:12px;flex-shrink:0;
                    {{ $s->tipe === 'jeda' ? 'background:var(--rs-light);border:1.5px solid var(--rs-border);color:var(--rs-muted)' : 'background:var(--rs-black);color:var(--rs-white)' }}">
                    <i class="bi bi-{{ $s->tipe === 'jeda' ? 'cup-hot' : 'book' }}"></i>
                </div>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:12px;font-weight:700;color:var(--rs-black);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        {{ $s->kode_mk ? '[' . $s->kode_mk . '] ' : '' }}{{ $s->nama_sesi }}
                    </div>
                    <div style="font-size:10px;color:var(--rs-muted);">
                        {{ $s->mulai_jam ? \Carbon\Carbon::parse($s->mulai_jam)->format('H:i') : '--' }}
                        –
                        {{ $s->selesai_jam ? \Carbon\Carbon::parse($s->selesai_jam)->format('H:i') : '--' }}
                    </div>
                </div>
                <div style="font-size:11px;font-weight:700;color:var(--rs-black);flex-shrink:0;">
                    {{ $s->durasi_format }}
                </div>
            </div>
            @empty
            <div style="font-size:12px;color:var(--rs-muted);text-align:center;padding:12px 0;">
                Belum ada sesi tercatat hari ini.
            </div>
            @endforelse

            {{-- Total hari ini --}}
            @if($riwayat->count() > 0)
            <div style="display:flex;justify-content:space-between;padding-top:8px;margin-top:4px;font-size:11px;">
                <span style="color:var(--rs-muted);">Total Belajar</span>
                <span style="font-weight:700;">
                    {{ intdiv($totalBelajarMenit, 60) }}j {{ $totalBelajarMenit % 60 }}m
                </span>
            </div>
            @endif
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
// ══ TIMER STATE ══
let elapsedSeconds = 0;
let targetSeconds  = 2 * 3600; // 2 jam default
let breakSeconds   = 2 * 3600;
let isRunning      = false;
let timerInterval  = null;
let waktuMulai     = null; // diset saat startTimer dipanggil

const circumference = 2 * Math.PI * 98;

// ══ MULAI TIMER ══
function startTimer() {
    if (!waktuMulai) {
        waktuMulai = new Date().toTimeString().slice(0, 8);
    }
    isRunning = true;
    timerInterval = setInterval(() => {
        if (!isRunning) return;
        elapsedSeconds++;
        updateDisplay();
        updateCircle();
        updateBreakAlert();
        updateIntensity();
    }, 1000);
}

// ══ UPDATE DISPLAY ══
function updateDisplay() {
    const h = Math.floor(elapsedSeconds / 3600);
    const m = Math.floor((elapsedSeconds % 3600) / 60);
    const s = elapsedSeconds % 60;
    document.getElementById('timerDisplay').textContent =
        String(h).padStart(2,'0') + ':' +
        String(m).padStart(2,'0') + ':' +
        String(s).padStart(2,'0');
}

// ══ UPDATE LINGKARAN ══
function updateCircle() {
    const progress   = Math.min(elapsedSeconds / targetSeconds, 1);
    const offset     = circumference * (1 - progress);
    document.getElementById('timerCircle').style.strokeDashoffset = offset;
}

// ══ UPDATE BREAK ALERT ══
function updateBreakAlert() {
    const remaining = Math.max(breakSeconds - elapsedSeconds, 0);
    const rm = Math.floor(remaining / 60);
    const rh = Math.floor(rm / 60);
    const rmLeft = rm % 60;

    let label = '';
    if (rh > 0) label = `Sisa ${rh} jam ${rmLeft} menit`;
    else if (rm > 0) label = `Sisa ${rm} menit`;
    else label = 'Waktunya istirahat!';

    document.getElementById('breakCountdown').textContent = label;
    document.getElementById('breakTimeLeft').textContent  = rm > 0 ? `${rm} mnt` : '0 mnt';
}

// ══ UPDATE INTENSITAS ══
function updateIntensity() {
    const label = document.getElementById('intensityLabel');
    if (elapsedSeconds < 1200)       label.textContent = 'Pemanasan';
    else if (elapsedSeconds < 4200)  label.textContent = 'Stabil';
    else if (elapsedSeconds < 6000)  label.textContent = 'Tinggi';
    else                             label.textContent = 'Perlu Jeda';
}

// ══ PAUSE / RESUME ══
function pauseTimer() {
    const btn = document.getElementById('btnPause');
    if (isRunning) {
        isRunning = false;
        btn.innerHTML = '<i class="bi bi-play-circle me-1"></i>Lanjut Sesi';
        btn.classList.add('btn-rs-primary');
        btn.classList.remove('btn-rs-outline');
    } else {
        isRunning = true;
        btn.innerHTML = '<i class="bi bi-pause-circle me-1"></i>Jeda Sesi';
        btn.classList.remove('btn-rs-primary');
        btn.classList.add('btn-rs-outline');
    }
}

// ══ TAMBAH WAKTU ══
function addTime(minutes) {
    targetSeconds += minutes * 60;
    breakSeconds  += minutes * 60;
}

// ══ SELESAI — Simpan ke Database via AJAX ══
function finishSession() {
    isRunning = false;
    clearInterval(timerInterval);

    const durMenit = Math.max(1, Math.floor(elapsedSeconds / 60));
    const namaSesi = document.getElementById('inputNamaSesi')?.value || 'Sesi Belajar Mandiri';
    const kodeMK   = document.getElementById('inputKodeMK')?.value || null;
    const catatan  = document.getElementById('quickNote')?.value || null;

    const btn = document.getElementById('btnFinish');
    btn.disabled = true;
    btn.innerHTML = 'Menyimpan...';

    fetch('{{ route("sesi.store") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
        },
        body: JSON.stringify({
            nama_sesi:     namaSesi,
            kode_mk:       kodeMK,
            durasi_menit:  durMenit,
            target_menit:  Math.floor(targetSeconds / 60),
            tipe:          'belajar',
            catatan_cepat: catatan,
            mulai_jam:     waktuMulai,
            selesai_jam:   new Date().toTimeString().slice(0, 8),
        })
    })
    .then(r => {
        if (!r.ok) throw new Error('HTTP ' + r.status);
        return r.json();
    })
    .then(data => {
        if (data.success) {
            showToastTimer('Sesi ' + durMenit + ' menit berhasil disimpan!');
            setTimeout(() => window.location.href = '{{ route("timer") }}', 1800);
        } else {
            throw new Error(data.message || 'Gagal menyimpan');
        }
    })
    .catch(err => {
        btn.disabled = false;
        btn.innerHTML = 'Selesai &amp; Simpan';
        showToastTimer('Gagal menyimpan: ' + err.message);
    });
}

// ══ SIMPAN JEDA CEPAT ══
function simpanJedaCepat() {
    fetch('{{ route("sesi.jeda") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
        },
        body: JSON.stringify({ durasi_menit: 10 })
    })
    .then(r => r.json())
    .then(() => showToastTimer('Jeda 10 menit tersimpan.'))
    .catch(() => {});
}

// ══ TOAST TIMER ══
function showToastTimer(msg) {
    const existing = document.getElementById('toastTimer');
    if (existing) existing.remove();
    const t = document.createElement('div');
    t.id = 'toastTimer';
    t.style.cssText = 'position:fixed;bottom:24px;right:24px;background:#0d0d0d;color:#fff;padding:12px 20px;border-radius:8px;font-size:13px;font-weight:600;display:flex;align-items:center;gap:8px;z-index:9999;box-shadow:0 4px 20px rgba(0,0,0,0.15);';
    t.innerHTML = '<i class="bi bi-check-circle-fill"></i> ' + msg;
    document.body.appendChild(t);
    setTimeout(() => t.remove(), 3000);
}

// ══ CHECKLIST (diisi sendiri oleh user, disimpan per akun di browser) ══
const CHECKLIST_KEY = 'restudy_checklist_{{ auth()->id() }}';
let checklistItems = [];

function muatChecklist() {
    try {
        const parsed = JSON.parse(localStorage.getItem(CHECKLIST_KEY) || '[]');
        checklistItems = Array.isArray(parsed) ? parsed : [];
    } catch (e) {
        checklistItems = [];
    }
}

function simpanChecklist() {
    localStorage.setItem(CHECKLIST_KEY, JSON.stringify(checklistItems));
}

function renderChecklist() {
    const list = document.getElementById('checklistList');
    list.replaceChildren();

    checklistItems.forEach((item, index) => {
        const row = document.createElement('div');
        row.className = 'rs-checklist-item';

        const cb = document.createElement('input');
        cb.type = 'checkbox';
        cb.id = 'cl-' + index;
        cb.checked = item.selesai;
        cb.addEventListener('change', () => {
            checklistItems[index].selesai = cb.checked;
            simpanChecklist();
            renderChecklist();
        });

        const label = document.createElement('label');
        label.htmlFor = cb.id;
        label.textContent = item.teks;
        if (item.selesai) label.classList.add('checked');

        const hapus = document.createElement('button');
        hapus.type = 'button';
        hapus.className = 'btn-hapus-item';
        hapus.title = 'Hapus item';
        hapus.setAttribute('aria-label', 'Hapus item: ' + item.teks);
        hapus.innerHTML = '<i class="bi bi-x-lg"></i>';
        hapus.addEventListener('click', () => {
            checklistItems.splice(index, 1);
            simpanChecklist();
            renderChecklist();
        });

        row.append(cb, label, hapus);
        list.appendChild(row);
    });

    document.getElementById('checklistEmpty').style.display = checklistItems.length ? 'none' : 'block';
}

function tambahChecklist(event) {
    event.preventDefault();
    const input = document.getElementById('checklistInput');
    const teks = input.value.trim();
    if (!teks) return;

    checklistItems.push({ teks, selesai: false });
    simpanChecklist();
    renderChecklist();
    input.value = '';
    input.focus();
}

// ══ AUTO-SAVE CATATAN & INIT ══
document.addEventListener('DOMContentLoaded', () => {
    const NOTE_KEY = 'restudy_quicknote_{{ auth()->id() }}';
    const note = document.getElementById('quickNote');
    const legacyNote = localStorage.getItem('restudy_quicknote');
    if (legacyNote !== null) {
        if (localStorage.getItem(NOTE_KEY) === null) localStorage.setItem(NOTE_KEY, legacyNote);
        localStorage.removeItem('restudy_quicknote');
    }
    const saved = localStorage.getItem(NOTE_KEY);
    if (saved) note.value = saved;
    note.addEventListener('input', () => {
        localStorage.setItem(NOTE_KEY, note.value);
    });

    muatChecklist();
    renderChecklist();

    // Set initial circle
    document.getElementById('timerCircle').style.strokeDasharray = circumference;
    document.getElementById('timerCircle').style.strokeDashoffset = circumference;

    startTimer();
});
</script>
@endpush
