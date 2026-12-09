<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restudy — Lacak Belajar & Istirahat Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --rs-black: #0d0d0d; --rs-dark: #1a1a1a; --rs-mid: #3d3d3d;
            --rs-muted: #8a8a8a; --rs-light: #f4f4f4; --rs-white: #ffffff;
            --rs-border: #e2e2e2; --rs-green: #2d6a4f; --rs-green-bg: #e8f5e9;
            --rs-warn: #b5451b; --rs-warn-bg: #fff3e0;
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: var(--rs-white); color: var(--rs-black); margin: 0; }

        /* ── NAVBAR ── */
        .rs-nav {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(8px);
            border-bottom: 1.5px solid var(--rs-border);
            padding: 0 32px; height: 58px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 100;
        }
        .rs-brand { display: flex; align-items: center; gap: 9px; text-decoration: none; }
        .rs-brand .b-icon {
            width: 34px; height: 34px; background: var(--rs-black); color: var(--rs-white);
            border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px;
        }
        .rs-brand .b-name { font-size: 15px; font-weight: 800; color: var(--rs-black); letter-spacing: -0.3px; }
        .rs-brand .b-tag {
            font-size: 9px; font-weight: 700; background: var(--rs-black); color: var(--rs-white);
            padding: 2px 5px; border-radius: 3px; letter-spacing: 0.5px;
        }
        .rs-nav-links { display: flex; gap: 10px; align-items: center; }
        .btn-nl {
            font-size: 13px; font-weight: 600; color: var(--rs-mid);
            border: 1.5px solid var(--rs-border); background: var(--rs-white);
            padding: 7px 16px; border-radius: 7px; text-decoration: none; transition: all .15s;
        }
        .btn-nl:hover { background: var(--rs-light); color: var(--rs-black); }
        .btn-np {
            font-size: 13px; font-weight: 700; color: var(--rs-white); background: var(--rs-black);
            border: none; padding: 8px 20px; border-radius: 7px; text-decoration: none; transition: background .15s;
        }
        .btn-np:hover { background: var(--rs-mid); color: var(--rs-white); }

        /* ── HERO ── */
        .rs-hero {
            background: var(--rs-white);
            padding: 80px 24px 72px;
            border-bottom: 1px solid var(--rs-border);
        }
        .hero-pill {
            display: inline-flex; align-items: center; gap: 7px;
            font-size: 11px; font-weight: 700; letter-spacing: 0.6px; text-transform: uppercase;
            background: var(--rs-green-bg); color: var(--rs-green);
            border: 1px solid #a5d6a7; padding: 5px 13px; border-radius: 20px; margin-bottom: 24px;
        }
        .rs-hero h1 {
            font-size: 48px; font-weight: 900; letter-spacing: -2px;
            line-height: 1.08; margin-bottom: 20px; color: var(--rs-black);
        }
        .rs-hero h1 em { font-style: normal; color: var(--rs-muted); font-weight: 400; }
        .rs-hero .hero-sub {
            font-size: 17px; color: var(--rs-muted); max-width: 560px;
            margin: 0 auto 36px; line-height: 1.65;
        }
        .hero-actions { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
        .btn-h1 {
            font-size: 14px; font-weight: 700; color: var(--rs-white); background: var(--rs-black);
            padding: 14px 30px; border-radius: 9px; text-decoration: none;
            display: inline-flex; align-items: center; gap: 8px; transition: background .15s;
        }
        .btn-h1:hover { background: var(--rs-mid); color: var(--rs-white); }
        .btn-h2 {
            font-size: 14px; font-weight: 600; color: var(--rs-black); background: var(--rs-white);
            border: 1.5px solid var(--rs-border); padding: 13px 24px; border-radius: 9px;
            text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: all .15s;
        }
        .btn-h2:hover { background: var(--rs-light); color: var(--rs-black); }

        /* ── MOCK UI PREVIEW ── */
        .rs-preview-wrap {
            margin: 56px auto 0; max-width: 720px;
        }
        .rs-preview-label {
            font-size: 10px; font-weight: 700; letter-spacing: 0.8px; text-transform: uppercase;
            color: var(--rs-muted); text-align: center; margin-bottom: 14px;
        }
        .rs-mock-window {
            border: 2px solid var(--rs-border); border-radius: 12px; overflow: hidden;
            box-shadow: 0 8px 40px rgba(0,0,0,0.08);
        }
        .rs-mock-bar {
            background: var(--rs-light); border-bottom: 1.5px solid var(--rs-border);
            padding: 10px 14px; display: flex; align-items: center; gap: 8px;
        }
        .rs-mock-bar .dot { width: 10px; height: 10px; border-radius: 50%; }
        .rs-mock-bar .url {
            font-size: 11px; color: var(--rs-muted); background: var(--rs-white);
            border: 1px solid var(--rs-border); padding: 3px 10px; border-radius: 4px;
            margin-left: 6px; flex: 1; max-width: 220px;
        }
        .rs-mock-body { background: var(--rs-white); padding: 20px; }

        /* mini beranda dalam mock */
        .mock-row { display: flex; gap: 10px; margin-bottom: 10px; }
        .mock-card {
            flex: 1; background: var(--rs-white); border: 1.5px solid var(--rs-border);
            border-radius: 8px; padding: 12px; min-width: 0;
        }
        .mock-card .mc-label { font-size: 9px; font-weight: 700; text-transform: uppercase; color: var(--rs-muted); letter-spacing: 0.5px; margin-bottom: 4px; }
        .mock-card .mc-val { font-size: 20px; font-weight: 800; color: var(--rs-black); letter-spacing: -0.5px; }
        .mock-card .mc-unit { font-size: 11px; color: var(--rs-muted); }
        .mock-progress { height: 5px; background: var(--rs-light); border-radius: 3px; margin-top: 7px; overflow: hidden; }
        .mock-progress .fill { height: 100%; background: var(--rs-black); border-radius: 3px; }
        .mock-timer {
            background: var(--rs-black); color: var(--rs-white);
            border-radius: 8px; padding: 14px; display: flex; align-items: center; gap: 12px;
        }
        .mock-timer .t-time { font-size: 24px; font-weight: 900; letter-spacing: -1px; }
        .mock-timer .t-label { font-size: 10px; color: rgba(255,255,255,0.6); }
        .mock-timer .t-btn {
            margin-left: auto; background: var(--rs-white); color: var(--rs-black);
            border: none; border-radius: 6px; padding: 7px 14px;
            font-size: 11px; font-weight: 700; cursor: default;
        }
        .mock-status {
            display: flex; align-items: center; gap: 8px;
            border: 1.5px solid var(--rs-border); border-radius: 8px; padding: 10px 12px;
        }
        .mock-status .dot-status { width: 8px; height: 8px; border-radius: 50%; background: var(--rs-green); }
        .mock-status .st-label { font-size: 11px; font-weight: 700; color: var(--rs-green); }
        .mock-status .st-desc { font-size: 10px; color: var(--rs-muted); margin-left: auto; }

        /* ── MASALAH ── */
        .rs-problem {
            background: var(--rs-light); padding: 72px 24px;
            border-bottom: 1px solid var(--rs-border);
        }
        .section-eyebrow {
            font-size: 10px; font-weight: 700; letter-spacing: 0.8px; text-transform: uppercase;
            color: var(--rs-muted); text-align: center; margin-bottom: 8px;
        }
        .section-title {
            font-size: 30px; font-weight: 800; color: var(--rs-black);
            text-align: center; letter-spacing: -0.5px; margin-bottom: 10px;
        }
        .section-sub { font-size: 14px; color: var(--rs-muted); text-align: center; margin-bottom: 40px; max-width: 500px; margin-left: auto; margin-right: auto; }
        .rs-problem-card {
            background: var(--rs-white); border: 1.5px solid var(--rs-border);
            border-radius: 10px; padding: 22px; height: 100%;
        }
        .rs-problem-card .pc-icon { font-size: 22px; margin-bottom: 10px; color: var(--rs-warn); }
        .rs-problem-card .pc-title { font-size: 14px; font-weight: 700; color: var(--rs-black); margin-bottom: 6px; }
        .rs-problem-card .pc-desc { font-size: 12px; color: var(--rs-muted); line-height: 1.6; }
        .rs-arrow {
            text-align: center; padding: 24px 0 12px;
            font-size: 28px; color: var(--rs-muted);
        }
        .rs-solution-card {
            background: var(--rs-black); color: var(--rs-white);
            border-radius: 10px; padding: 22px; height: 100%;
        }
        .rs-solution-card .sc-icon { font-size: 22px; margin-bottom: 10px; color: rgba(255,255,255,0.7); }
        .rs-solution-card .sc-title { font-size: 14px; font-weight: 700; margin-bottom: 6px; }
        .rs-solution-card .sc-desc { font-size: 12px; color: rgba(255,255,255,0.65); line-height: 1.6; }

        /* ── FITUR ── */
        .rs-features { padding: 72px 24px; background: var(--rs-white); border-bottom: 1px solid var(--rs-border); }
        .rs-feat-card {
            background: var(--rs-white); border: 1.5px solid var(--rs-border);
            border-radius: 10px; padding: 24px; height: 100%;
            transition: border-color .15s, transform .15s, box-shadow .15s;
        }
        .rs-feat-card:hover {
            border-color: var(--rs-black); transform: translateY(-3px);
            box-shadow: 0 6px 24px rgba(0,0,0,0.07);
        }
        .rs-feat-card .feat-icon {
            width: 44px; height: 44px; background: var(--rs-black); color: var(--rs-white);
            border-radius: 10px; display: flex; align-items: center; justify-content: center;
            font-size: 20px; margin-bottom: 16px;
        }
        .rs-feat-card .feat-num {
            font-size: 10px; font-weight: 700; color: var(--rs-muted); letter-spacing: 0.5px;
            text-transform: uppercase; margin-bottom: 4px;
        }
        .rs-feat-card .feat-title { font-size: 15px; font-weight: 700; color: var(--rs-black); margin-bottom: 8px; }
        .rs-feat-card .feat-desc { font-size: 12px; color: var(--rs-muted); line-height: 1.65; }
        .rs-feat-card .feat-tags { display: flex; gap: 6px; flex-wrap: wrap; margin-top: 14px; }
        .feat-tag {
            font-size: 10px; font-weight: 600; color: var(--rs-muted);
            background: var(--rs-light); border: 1px solid var(--rs-border);
            padding: 3px 8px; border-radius: 4px;
        }

        /* ── CARA KERJA ── */
        .rs-howto { padding: 72px 24px; background: var(--rs-light); border-bottom: 1px solid var(--rs-border); }
        .rs-step-row {
            display: flex; gap: 0; position: relative; margin-top: 48px;
            flex-wrap: wrap; justify-content: center;
        }
        .rs-step-col { flex: 1; min-width: 200px; max-width: 260px; text-align: center; padding: 0 16px; position: relative; }
        .rs-step-col:not(:last-child)::after {
            content: '';
            position: absolute; right: -1px; top: 28px;
            width: 2px; height: 2px;
            border-top: 2px dashed var(--rs-border);
            width: 32px; height: 0;
            right: -16px;
        }
        .step-circle {
            width: 56px; height: 56px; border-radius: 50%;
            background: var(--rs-black); color: var(--rs-white);
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; margin: 0 auto 16px;
        }
        .step-num-badge {
            font-size: 10px; font-weight: 800; letter-spacing: 0.5px;
            color: var(--rs-muted); margin-bottom: 8px;
        }
        .step-title { font-size: 14px; font-weight: 700; color: var(--rs-black); margin-bottom: 8px; }
        .step-desc { font-size: 12px; color: var(--rs-muted); line-height: 1.6; }
        .step-connector {
            display: flex; align-items: center; padding-top: 28px;
            color: var(--rs-border); font-size: 20px; padding-left: 0; padding-right: 0;
        }

        /* ── TESTIMONI / QUOTE ── */
        .rs-quote-band {
            padding: 56px 24px; background: var(--rs-black);
            border-bottom: 1px solid #222;
        }
        .rs-quote {
            max-width: 680px; margin: 0 auto; text-align: center; color: var(--rs-white);
        }
        .rs-quote blockquote {
            font-size: 22px; font-weight: 300; line-height: 1.55;
            letter-spacing: -0.3px; margin: 0 0 20px; color: rgba(255,255,255,0.9);
        }
        .rs-quote blockquote strong { font-weight: 800; color: var(--rs-white); }
        .rs-quote .q-attr { font-size: 12px; color: rgba(255,255,255,0.45); }

        /* ── STATUS DEMO ── */
        .rs-status-demo { padding: 72px 24px; background: var(--rs-white); border-bottom: 1px solid var(--rs-border); }
        .rs-status-row { display: flex; gap: 12px; flex-wrap: wrap; justify-content: center; margin-top: 36px; }
        .rs-status-item {
            flex: 1; min-width: 200px; max-width: 280px;
            border: 1.5px solid var(--rs-border); border-radius: 10px; padding: 22px;
        }
        .rs-status-item .si-badge {
            font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 5px;
            display: inline-block; margin-bottom: 12px; letter-spacing: 0.3px;
        }
        .si-badge.seimbang   { background: var(--rs-black); color: var(--rs-white); }
        .si-badge.istirahat  { background: #666; color: var(--rs-white); }
        .si-badge.risiko     { background: var(--rs-warn); color: var(--rs-white); }
        .rs-status-item .si-title { font-size: 14px; font-weight: 700; color: var(--rs-black); margin-bottom: 6px; }
        .rs-status-item .si-desc  { font-size: 12px; color: var(--rs-muted); line-height: 1.6; }
        .rs-status-item .si-cond  { font-size: 11px; color: var(--rs-muted); margin-top: 10px; padding-top: 10px; border-top: 1px solid var(--rs-border); }
        .rs-status-item .si-cond span { font-weight: 700; color: var(--rs-black); }

        /* ── CTA ── */
        .rs-cta {
            padding: 80px 24px; background: var(--rs-black); text-align: center;
        }
        .rs-cta .cta-eyebrow {
            font-size: 10px; font-weight: 700; letter-spacing: 0.8px; text-transform: uppercase;
            color: rgba(255,255,255,0.4); margin-bottom: 14px;
        }
        .rs-cta h2 { font-size: 36px; font-weight: 900; color: var(--rs-white); letter-spacing: -1px; margin-bottom: 12px; }
        .rs-cta p  { font-size: 15px; color: rgba(255,255,255,0.55); margin-bottom: 32px; max-width: 480px; margin-left: auto; margin-right: auto; }
        .btn-cta-primary {
            font-size: 15px; font-weight: 700; color: var(--rs-black); background: var(--rs-white);
            border: none; padding: 15px 36px; border-radius: 9px; text-decoration: none;
            display: inline-flex; align-items: center; gap: 9px; transition: opacity .15s;
        }
        .btn-cta-primary:hover { opacity: 0.88; color: var(--rs-black); }
        .cta-login-hint { font-size: 12px; color: rgba(255,255,255,0.35); margin-top: 16px; }
        .cta-login-hint a { color: rgba(255,255,255,0.6); text-decoration: underline; }

        /* ── FOOTER ── */
        .rs-footer {
            background: var(--rs-white); border-top: 1px solid var(--rs-border);
            padding: 20px 32px; font-size: 11px; color: var(--rs-muted);
            display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;
        }

        @media (max-width: 991px) {
            .rs-hero h1 { font-size: 36px; }
            .rs-status-row { flex-direction: column; align-items: center; }
            .rs-status-item { max-width: 100%; width: 100%; }
        }
        @media (max-width: 767px) {
            .rs-hero h1 { font-size: 28px; letter-spacing: -1px; }
            .rs-hero .hero-sub { font-size: 14px; }
            .rs-cta h2 { font-size: 24px; }
            .rs-nav .btn-nl { display: none; }
            .rs-step-col:not(:last-child)::after { display: none; }
            .rs-preview-wrap { display: none; }
            .section-title { font-size: 22px; }
            .rs-solution-card, .rs-problem-card { padding: 16px; }
            .rs-feat-card { padding: 18px 16px; }
            .rs-quote blockquote { font-size: 17px; }
            .rs-howto .row { gap: 8px; }
        }
        @media (max-width: 575px) {
            .rs-hero { padding: 48px 16px 40px; }
            .rs-hero h1 { font-size: 24px; }
            .rs-hero .hero-sub { font-size: 13px; }
            .hero-actions { flex-direction: column; align-items: stretch; }
            .hero-actions a { text-align: center; justify-content: center; }
            .btn-h1, .btn-h2 { width: 100%; }
            .rs-problem { padding: 48px 16px; }
            .rs-features { padding: 48px 16px; }
            .rs-howto { padding: 48px 16px; }
            .rs-quote-band { padding: 40px 16px; }
            .rs-cta { padding: 56px 16px; }
            .rs-cta h2 { font-size: 22px; }
            .section-title { font-size: 20px; }
            .rs-feat-card .feat-tags { display: none; }
            .rs-status-item { padding: 16px; }
            .btn-cta-primary { width: 100%; justify-content: center; }
            .rs-nav { padding: 0 16px; }
        }
    </style>
</head>
<body>

{{-- ══ NAVBAR ══ --}}
<nav class="rs-nav">
    <a href="{{ route('landing') }}" class="rs-brand">
        <div class="b-icon"><i class="bi bi-journals"></i></div>
        <div>
            <div class="d-flex align-items-center gap-1">
                <span class="b-name">RESTUDY</span>
                <span class="b-tag">FREE</span>
            </div>
        </div>
    </a>
    <div class="rs-nav-links">
        <a href="#fitur" class="btn-nl">Fitur</a>
        <a href="#cara-kerja" class="btn-nl">Cara Kerja</a>
        <a href="{{ route('login') }}" class="btn-nl">Masuk</a>
        <a href="{{ route('register') }}" class="btn-np">
            <i class="bi bi-person-plus me-1"></i>Daftar Gratis
        </a>
    </div>
</nav>

{{-- ══ HERO ══ --}}
<section class="rs-hero text-center">
    <div class="container">
        <div class="hero-pill">
            <i class="bi bi-patch-check-fill"></i>
            Gratis untuk Mahasiswa · Tidak Butuh Kartu Kredit
        </div>
        <h1>
            Kuliah Padat?<br>
            <em>Jangan Lupa Istirahat.</em>
        </h1>
        <p class="hero-sub">
            Restudy adalah aplikasi pelacak belajar untuk mahasiswa.
            Catat sesi belajar, pantau pola tidurmu, dan dapatkan
            evaluasi otomatis setiap minggu — semua dalam satu tempat.
        </p>
        <div class="hero-actions">
            <a href="{{ route('register') }}" class="btn-h1">
                <i class="bi bi-rocket-takeoff-fill"></i>
                Mulai Pakai Sekarang
            </a>
            <a href="#cara-kerja" class="btn-h2">
                <i class="bi bi-play-circle"></i>
                Lihat Cara Kerjanya
            </a>
        </div>

        {{-- Mock UI --}}
        <div class="rs-preview-wrap">
            <div class="rs-preview-label">— Tampilan Dasbor Restudy —</div>
            <div class="rs-mock-window">
                <div class="rs-mock-bar">
                    <span class="dot" style="background:#ff5f56;"></span>
                    <span class="dot" style="background:#ffbd2e;"></span>
                    <span class="dot" style="background:#27c93f;"></span>
                    <span class="url">127.0.0.1:8000/beranda</span>
                </div>
                <div class="rs-mock-body">
                    <div style="font-size:11px;font-weight:700;color:var(--rs-muted);margin-bottom:12px;text-transform:uppercase;letter-spacing:0.5px;">
                        BERANDA · Rabu, 10 Des 2026
                    </div>
                    <div class="mock-row">
                        <div class="mock-card">
                            <div class="mc-label">Belajar Hari Ini</div>
                            <div class="mc-val">2 <span class="mc-unit">Jam</span></div>
                            <div class="mock-progress"><div class="fill" style="width:50%;"></div></div>
                            <div style="font-size:9px;color:var(--rs-muted);margin-top:4px;">50% dari target 4j</div>
                        </div>
                        <div class="mock-card">
                            <div class="mc-label">Jeda Istirahat</div>
                            <div class="mc-val">35 <span class="mc-unit">Menit</span></div>
                            <div class="mock-progress"><div class="fill" style="width:39%;background:var(--rs-muted);"></div></div>
                            <div style="font-size:9px;color:var(--rs-muted);margin-top:4px;">39% dari target 90m</div>
                        </div>
                        <div class="mock-card">
                            <div class="mc-label">Tidur Semalam</div>
                            <div class="mc-val">7 <span class="mc-unit">Jam</span></div>
                            <div class="mock-progress"><div class="fill" style="width:88%;"></div></div>
                            <div style="font-size:9px;color:var(--rs-muted);margin-top:4px;">Cukup</div>
                        </div>
                    </div>
                    <div class="mock-timer mb-2">
                        <div>
                            <div class="t-label">SESI AKTIF</div>
                            <div class="t-time">00:47:12</div>
                        </div>
                        <div style="font-size:11px;color:rgba(255,255,255,0.6);">Algoritma & Pemrograman</div>
                        <button class="t-btn">⏸ Jeda</button>
                    </div>
                    <div class="mock-status">
                        <span class="dot-status"></span>
                        <span class="st-label">STATUS: SEIMBANG</span>
                        <span class="st-desc">Fokus 4/5 · Kelelahan 2/5</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ══ MASALAH ══ --}}
<section class="rs-problem">
    <div class="container">
        <div class="section-eyebrow">Masalah Nyata Mahasiswa</div>
        <div class="section-title">Kenapa Belajar Keras Tapi Nilai Nggak Naik?</div>
        <p class="section-sub">Kebanyakan mahasiswa tidak sadar bahwa kualitas belajar lebih penting dari kuantitas. Restudy membantu kamu melihat polanya.</p>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <div class="rs-problem-card">
                    <div class="pc-icon"><i class="bi bi-moon-stars-fill"></i></div>
                    <div class="pc-title">Tidur Kurang, Belajar Lama</div>
                    <div class="pc-desc">Begadang semalaman untuk menyelesaikan tugas, tapi keesokan harinya tidak bisa fokus sama sekali di kelas.</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="rs-problem-card">
                    <div class="pc-icon"><i class="bi bi-clock-history"></i></div>
                    <div class="pc-title">Tidak Tahu Sudah Berapa Jam Belajar</div>
                    <div class="pc-desc">Duduk di depan laptop 6 jam tapi separuhnya scrolling medsos — tidak ada data nyata tentang waktu belajar efektif.</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="rs-problem-card">
                    <div class="pc-icon"><i class="bi bi-graph-down"></i></div>
                    <div class="pc-title">Tidak Ada Evaluasi Mingguan</div>
                    <div class="pc-desc">Tanpa rekap, pola buruk terulang terus: seminggu santai, seminggu panik — siklus prokrastinasi yang tidak disadari.</div>
                </div>
            </div>
        </div>

        <div class="rs-arrow"><i class="bi bi-arrow-down-circle-fill"></i></div>
        <p class="text-center" style="font-size:13px;font-weight:700;color:var(--rs-muted);margin-bottom:16px;">RESTUDY MENYELESAIKAN INI DENGAN</p>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="rs-solution-card">
                    <div class="sc-icon"><i class="bi bi-moon-stars-fill"></i></div>
                    <div class="sc-title">Lacak Tidur + Pantau Kelelahan</div>
                    <div class="sc-desc">Catat jam tidur dan bangun setiap hari. Sistem otomatis menghitung apakah kamu cukup istirahat.</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="rs-solution-card">
                    <div class="sc-icon"><i class="bi bi-stopwatch-fill"></i></div>
                    <div class="sc-title">Timer Sesi Belajar Real</div>
                    <div class="sc-desc">Catat setiap sesi belajar dengan timer built-in. Data tersimpan otomatis ke database per sesi.</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="rs-solution-card">
                    <div class="sc-icon"><i class="bi bi-bar-chart-line-fill"></i></div>
                    <div class="sc-title">Ringkasan 7 Hari Otomatis</div>
                    <div class="sc-desc">Setiap minggu, dapat laporan lengkap: total jam belajar, pola tidur, gangguan terbanyak, dan rekomendasi.</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ══ FITUR ══ --}}
<section class="rs-features" id="fitur">
    <div class="container">
        <div class="section-eyebrow">Modul Lengkap</div>
        <div class="section-title">4 Fitur Inti Restudy</div>
        <p class="section-sub">Setiap fitur saling terhubung — data dari timer masuk ke ringkasan, catatan harian mempengaruhi status keseimbangan.</p>

        <div class="row g-3 mt-2">
            <div class="col-sm-6 col-lg-3">
                <div class="rs-feat-card">
                    <div class="feat-icon"><i class="bi bi-stopwatch-fill"></i></div>
                    <div class="feat-num">Modul 01</div>
                    <div class="feat-title">Timer Belajar & Jeda</div>
                    <div class="feat-desc">Start timer saat mulai belajar, stop saat selesai. Setiap sesi tersimpan ke database lengkap dengan nama mata kuliah dan durasi.</div>
                    <div class="feat-tags">
                        <span class="feat-tag">Real-time</span>
                        <span class="feat-tag">Auto-save</span>
                        <span class="feat-tag">Riwayat sesi</span>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="rs-feat-card">
                    <div class="feat-icon"><i class="bi bi-journal-text"></i></div>
                    <div class="feat-num">Modul 02</div>
                    <div class="feat-title">Catatan Harian</div>
                    <div class="feat-desc">Isi form singkat setiap malam: jam tidur dan bangun, skor fokus, skor kelelahan, dan apa yang mengganggu belajarmu hari ini.</div>
                    <div class="feat-tags">
                        <span class="feat-tag">Pola tidur</span>
                        <span class="feat-tag">Skor fokus</span>
                        <span class="feat-tag">Gangguan</span>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="rs-feat-card">
                    <div class="feat-icon"><i class="bi bi-graph-up-arrow"></i></div>
                    <div class="feat-num">Modul 03</div>
                    <div class="feat-title">Ringkasan Mingguan</div>
                    <div class="feat-desc">Bar chart 7 hari, rata-rata belajar vs target, indeks keseimbangan, dan gangguan terbanyak minggu ini — semua dari data nyata.</div>
                    <div class="feat-tags">
                        <span class="feat-tag">Bar chart</span>
                        <span class="feat-tag">7 hari</span>
                        <span class="feat-tag">Rekomendasi</span>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="rs-feat-card">
                    <div class="feat-icon"><i class="bi bi-sliders"></i></div>
                    <div class="feat-num">Modul 04</div>
                    <div class="feat-title">Pengaturan Target</div>
                    <div class="feat-desc">Atur sendiri target belajar harian (3–6 jam) dan target tidur (6–8 jam). Semua chart dan rekomendasi menyesuaikan targetmu.</div>
                    <div class="feat-tags">
                        <span class="feat-tag">Target custom</span>
                        <span class="feat-tag">Ekspor data</span>
                        <span class="feat-tag">Profil</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ══ CARA KERJA ══ --}}
<section class="rs-howto" id="cara-kerja">
    <div class="container">
        <div class="section-eyebrow">Alur Penggunaan</div>
        <div class="section-title">Mulai dalam 4 Langkah</div>
        <p class="section-sub">Tidak perlu setup rumit. Daftar, langsung pakai.</p>

        <div class="row g-0 justify-content-center align-items-start mt-4">
            <div class="col-6 col-md-3 text-center px-3 mb-4">
                <div class="step-circle">
                    <i class="bi bi-person-plus-fill"></i>
                </div>
                <div class="step-num-badge">LANGKAH 01</div>
                <div class="step-title">Daftar Akun</div>
                <div class="step-desc">Input nama, NIM, semester, dan email. Selesai dalam 30 detik, gratis selamanya.</div>
            </div>
            <div class="col-6 col-md-3 text-center px-3 mb-4">
                <div class="step-circle">
                    <i class="bi bi-stopwatch"></i>
                </div>
                <div class="step-num-badge">LANGKAH 02</div>
                <div class="step-title">Jalankan Timer</div>
                <div class="step-desc">Buka halaman Timer, isi nama sesi dan mata kuliah, lalu tekan Mulai. Timer berjalan, data terekam.</div>
            </div>
            <div class="col-6 col-md-3 text-center px-3 mb-4">
                <div class="step-circle">
                    <i class="bi bi-pencil-square"></i>
                </div>
                <div class="step-num-badge">LANGKAH 03</div>
                <div class="step-title">Isi Catatan Harian</div>
                <div class="step-desc">Setiap malam, isi logbook: tidur jam berapa, bangun jam berapa, seberapa fokus dan lelah hari ini.</div>
            </div>
            <div class="col-6 col-md-3 text-center px-3 mb-4">
                <div class="step-circle">
                    <i class="bi bi-bar-chart-line"></i>
                </div>
                <div class="step-num-badge">LANGKAH 04</div>
                <div class="step-title">Baca Ringkasan</div>
                <div class="step-desc">Lihat ringkasan 7 hari: sudah seimbang? kurang belajar? Dapat rekomendasi otomatis berdasarkan datamu.</div>
            </div>
        </div>

        {{-- Visual alur --}}
        <div class="text-center mt-2">
            <div style="display:inline-flex;align-items:center;gap:8px;flex-wrap:wrap;justify-content:center;font-size:12px;font-weight:600;color:var(--rs-muted);">
                <span style="background:var(--rs-white);border:1.5px solid var(--rs-border);border-radius:6px;padding:6px 14px;color:var(--rs-black);">
                    <i class="bi bi-clock me-1"></i>Daftar (30 detik)
                </span>
                <i class="bi bi-arrow-right"></i>
                <span style="background:var(--rs-white);border:1.5px solid var(--rs-border);border-radius:6px;padding:6px 14px;color:var(--rs-black);">
                    <i class="bi bi-stopwatch me-1"></i>Catat sesi belajar
                </span>
                <i class="bi bi-arrow-right"></i>
                <span style="background:var(--rs-white);border:1.5px solid var(--rs-border);border-radius:6px;padding:6px 14px;color:var(--rs-black);">
                    <i class="bi bi-journal me-1"></i>Isi logbook harian
                </span>
                <i class="bi bi-arrow-right"></i>
                <span style="background:var(--rs-black);border:1.5px solid var(--rs-black);border-radius:6px;padding:6px 14px;color:var(--rs-white);">
                    <i class="bi bi-graph-up me-1"></i>Lihat insight mingguanmu
                </span>
            </div>
        </div>
    </div>
</section>

{{-- ══ STATUS SYSTEM ══ --}}
<section class="rs-status-demo">
    <div class="container">
        <div class="section-eyebrow">Sistem Status Otomatis</div>
        <div class="section-title">Restudy Membaca Polamu</div>
        <p class="section-sub">Setiap hari, algoritma mengevaluasi data tidur, fokus, dan kelelahan kamu — lalu memberi status yang jujur.</p>

        <div class="rs-status-row">
            <div class="rs-status-item">
                <div class="si-badge seimbang">✓ SEIMBANG</div>
                <div class="si-title">Ritme Idealmu</div>
                <div class="si-desc">Tidur dan belajarmu seimbang. Fokus terjaga, kelelahan rendah. Pertahankan pola ini.</div>
                <div class="si-cond"><span>Kondisi:</span> Tidur 6–9j · Fokus ≥ 3 · Kelelahan ≤ 3</div>
            </div>
            <div class="rs-status-item">
                <div class="si-badge istirahat">⚠ ISTIRAHAT SEKARANG</div>
                <div class="si-title">Kamu Butuh Jeda</div>
                <div class="si-desc">Fokus sangat rendah dan kelelahan mulai menumpuk. Lanjut belajar malah kontraproduktif.</div>
                <div class="si-cond"><span>Kondisi:</span> Fokus ≤ 2 · Kelelahan ≥ 3</div>
            </div>
            <div class="rs-status-item" style="border-color:#ffcdd2;background:#fff5f5;">
                <div class="si-badge risiko">⚡ RISIKO KELELAHAN</div>
                <div class="si-title">Sinyal Bahaya</div>
                <div class="si-desc">Tidur kurang dari 6 jam plus kelelahan tinggi — kombinasi berbahaya untuk fungsi kognitif.</div>
                <div class="si-cond"><span>Kondisi:</span> Tidur &lt; 6j · Kelelahan ≥ 4</div>
            </div>
        </div>
    </div>
</section>

{{-- ══ QUOTE BAND ══ --}}
<section class="rs-quote-band">
    <div class="rs-quote">
        <blockquote>
            "Mahasiswa yang tidur <strong>7–8 jam</strong> menunjukkan performa akademik
            lebih tinggi dibanding yang begadang — bukan karena rajin, tapi karena otak
            mereka <strong>punya waktu mengonsolidasi memori.</strong>"
        </blockquote>
        <div class="q-attr">— Disarikan dari penelitian neurosains kognitif, dipakai sebagai dasar sistem Restudy</div>
    </div>
</section>

{{-- ══ CTA ══ --}}
<section class="rs-cta">
    <div class="container">
        <div class="cta-eyebrow">Siap Mulai?</div>
        <h2>Daftar Sekarang,<br>Lacak Belajarmu Hari Ini</h2>
        <p>Tidak butuh kartu kredit. Tidak ada iklan. Data tersimpan di akun pribadimu.</p>
        <a href="{{ route('register') }}" class="btn-cta-primary">
            <i class="bi bi-rocket-takeoff-fill"></i>
            Buat Akun Gratis
        </a>
        <div class="cta-login-hint">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
        </div>
    </div>
</section>

{{-- ══ FOOTER ══ --}}
<footer class="rs-footer">
    <div>
        <strong style="color:var(--rs-black);">Restudy</strong>
        &nbsp;·&nbsp; Pelacak Belajar &amp; Istirahat Mahasiswa
    </div>
    <div style="display:flex;gap:16px;">
        <a href="{{ route('register') }}" style="color:var(--rs-muted);text-decoration:none;">Daftar</a>
        <a href="{{ route('login') }}"    style="color:var(--rs-muted);text-decoration:none;">Masuk</a>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
