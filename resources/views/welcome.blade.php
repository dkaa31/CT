<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restudy — Lacak Belajar & Istirahat Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --rs-black: #0d0d0d; --rs-mid: #3d3d3d; --rs-muted: #8a8a8a;
            --rs-light: #f4f4f4; --rs-white: #ffffff; --rs-border: #e2e2e2;
            --rs-warn: #b5451b;
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: var(--rs-white); color: var(--rs-black); margin: 0; }
        .rs-wrap { max-width: 1040px; margin: 0 auto; padding: 0 24px; }

        /* ── NAVBAR ── */
        .rs-nav {
            background: rgba(255,255,255,0.95); backdrop-filter: blur(8px);
            border-bottom: 1.5px solid var(--rs-border);
            position: sticky; top: 0; z-index: 100;
        }
        .rs-nav .rs-wrap { height: 58px; display: flex; align-items: center; justify-content: space-between; }
        .rs-brand { display: flex; align-items: center; gap: 9px; text-decoration: none; }
        .rs-brand .b-icon {
            width: 32px; height: 32px; background: var(--rs-black); color: var(--rs-white);
            border-radius: 7px; display: flex; align-items: center; justify-content: center;
            font-size: 15px; font-weight: 900;
        }
        .rs-brand .b-name { font-size: 15px; font-weight: 800; color: var(--rs-black); letter-spacing: -0.3px; }
        .rs-nav-links { display: flex; gap: 8px; align-items: center; }
        .btn-nl {
            font-size: 13px; font-weight: 600; color: var(--rs-mid);
            padding: 7px 12px; border-radius: 7px; text-decoration: none;
        }
        .btn-nl:hover { background: var(--rs-light); color: var(--rs-black); }
        .btn-np {
            font-size: 13px; font-weight: 700; color: var(--rs-white); background: var(--rs-black);
            padding: 8px 18px; border-radius: 7px; text-decoration: none;
        }
        .btn-np:hover { background: var(--rs-mid); color: var(--rs-white); }

        /* ── HERO ── */
        .rs-hero { padding: 88px 0 72px; border-bottom: 1px solid var(--rs-border); }
        .rs-hero h1 {
            font-size: 48px; font-weight: 900; letter-spacing: -2px; line-height: 1.08;
            margin: 0 0 20px; max-width: 760px;
        }
        .rs-hero h1 em { font-style: normal; color: var(--rs-muted); font-weight: 400; }
        .rs-hero p { font-size: 17px; color: var(--rs-mid); max-width: 600px; line-height: 1.65; margin: 0 0 32px; }
        .hero-actions { display: flex; gap: 12px; flex-wrap: wrap; }
        .btn-h1, .btn-h2 {
            font-size: 14px; padding: 13px 26px; border-radius: 9px; text-decoration: none;
            display: inline-flex; align-items: center; justify-content: center;
        }
        .btn-h1 { font-weight: 700; color: var(--rs-white); background: var(--rs-black); }
        .btn-h1:hover { background: var(--rs-mid); color: var(--rs-white); }
        .btn-h2 { font-weight: 600; color: var(--rs-black); border: 1.5px solid var(--rs-border); }
        .btn-h2:hover { background: var(--rs-light); color: var(--rs-black); }

        /* ── SECTION HEADINGS ── */
        .rs-section { padding: 72px 0; border-bottom: 1px solid var(--rs-border); }
        .rs-section.alt { background: var(--rs-light); }
        .rs-h2 { font-size: 28px; font-weight: 800; letter-spacing: -0.5px; margin: 0 0 8px; }
        .rs-lead { font-size: 15px; color: var(--rs-muted); margin: 0 0 40px; max-width: 600px; }

        /* ── FITUR UTAMA (besar) ── */
        .rs-feature {
            display: grid; grid-template-columns: 1fr 1fr; gap: 48px;
            padding: 40px 0; border-top: 1.5px solid var(--rs-border);
        }
        .rs-feature:first-of-type { border-top: none; padding-top: 0; }
        .rs-feature .f-page {
            font-size: 11px; font-weight: 700; letter-spacing: 0.8px; text-transform: uppercase;
            color: var(--rs-muted); margin-bottom: 10px;
        }
        .rs-feature h3 { font-size: 30px; font-weight: 800; letter-spacing: -0.8px; line-height: 1.15; margin: 0 0 14px; }
        .rs-feature .f-desc { font-size: 15px; color: var(--rs-mid); line-height: 1.7; margin: 0; }
        .rs-feature .f-list-title {
            font-size: 11px; font-weight: 700; letter-spacing: 0.8px; text-transform: uppercase;
            color: var(--rs-muted); margin-bottom: 8px;
        }
        .rs-feature ul { list-style: none; padding: 0; margin: 0; }
        .rs-feature li {
            font-size: 14px; color: var(--rs-black); padding: 11px 0;
            border-bottom: 1px solid var(--rs-border);
        }
        .rs-feature li:last-child { border-bottom: none; }
        .rs-feature li small { display: block; font-size: 12px; color: var(--rs-muted); margin-top: 2px; }

        /* ── LAINNYA (list) ── */
        .rs-more { display: grid; grid-template-columns: repeat(3, 1fr); gap: 40px; }
        .rs-more h4 { font-size: 15px; font-weight: 800; margin: 0 0 12px; }
        .rs-more ul, .rs-more ol { padding-left: 18px; margin: 0; }
        .rs-more li { font-size: 13px; color: var(--rs-mid); line-height: 1.6; margin-bottom: 8px; }
        .rs-more li strong { color: var(--rs-black); }
        .rs-more .status-name { font-weight: 700; color: var(--rs-black); }
        .rs-more .status-name.risiko { color: var(--rs-warn); }

        /* ── FOOTER ── */
        .rs-footer { padding: 32px 0; font-size: 12px; color: var(--rs-muted); }
        .rs-footer .rs-wrap { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .rs-footer a { color: var(--rs-black); font-weight: 600; }

        @media (max-width: 767px) {
            .rs-hero { padding: 56px 0 48px; }
            .rs-hero h1 { font-size: 30px; letter-spacing: -1px; }
            .rs-hero p { font-size: 15px; }
            .rs-section { padding: 48px 0; }
            .rs-h2 { font-size: 22px; }
            .rs-lead { margin-bottom: 24px; }
            .rs-feature { grid-template-columns: 1fr; gap: 20px; padding: 32px 0; }
            .rs-feature h3 { font-size: 24px; }
            .rs-more { grid-template-columns: 1fr; gap: 28px; }
            .rs-nav .btn-nl.anchor { display: none; }
        }
        @media (max-width: 575px) {
            .rs-wrap { padding: 0 16px; }
            .hero-actions a { width: 100%; }
        }
    </style>
</head>
<body>

{{-- ══ NAVBAR ══ --}}
<nav class="rs-nav">
    <div class="rs-wrap">
        <a href="{{ route('landing') }}" class="rs-brand">
            <div class="b-icon">R</div>
            <span class="b-name">RESTUDY</span>
        </a>
        <div class="rs-nav-links">
            <a href="#fitur" class="btn-nl anchor">Fitur</a>
            <a href="#lainnya" class="btn-nl anchor">Lainnya</a>
            <a href="{{ route('login') }}" class="btn-nl">Masuk</a>
            <a href="{{ route('register') }}" class="btn-np">Daftar</a>
        </div>
    </div>
</nav>

{{-- ══ HERO ══ --}}
<header class="rs-hero">
    <div class="rs-wrap">
        <h1>
            Catat jam belajar dan tidurmu.<br>
            <em>Lihat ringkasannya tiap 7 hari.</em>
        </h1>
        <p>
            Restudy mencatat sesi belajar lewat timer, menyimpan catatan harian
            berisi jam tidur, skor fokus, skor kelelahan, dan gangguan,
            lalu merangkum 7 hari terakhir dalam satu halaman. Gratis untuk mahasiswa.
        </p>
        <div class="hero-actions">
            <a href="{{ route('register') }}" class="btn-h1">Buat Akun</a>
            <a href="{{ route('login') }}" class="btn-h2">Masuk</a>
        </div>
    </div>
</header>

{{-- ══ FITUR UTAMA ══ --}}
<section class="rs-section" id="fitur">
    <div class="rs-wrap">
        <h2 class="rs-h2">Fitur Utama</h2>
        <p class="rs-lead">Timer dan Catatan Harian mengumpulkan data. Ringkasan menampilkannya kembali.</p>

        <article class="rs-feature">
            <div>
                <div class="f-page">Halaman Timer</div>
                <h3>Timer Belajar dan Jeda</h3>
                <p class="f-desc">
                    Timer berjalan saat halaman dibuka. Isi nama sesi dan kode mata kuliah,
                    lalu tekan Selesai &amp; Simpan saat sesi selesai.
                    Jeda 10 menit bisa dicatat dengan satu tombol.
                </p>
            </div>
            <div>
                <div class="f-list-title">Yang tersimpan per sesi</div>
                <ul>
                    <li>Nama sesi dan kode mata kuliah</li>
                    <li>Jam mulai, jam selesai, dan durasi</li>
                    <li>Jenis: belajar atau jeda</li>
                    <li>Catatan cepat <small>Opsional, ditulis selama sesi berjalan</small></li>
                </ul>
            </div>
        </article>

        <article class="rs-feature">
            <div>
                <div class="f-page">Halaman Catat</div>
                <h3>Catatan Harian</h3>
                <p class="f-desc">
                    Satu form per hari. Restudy menghitung total tidurmu dari jam tidur
                    dan jam bangun, lalu memberi status harian dari skor fokus dan kelelahan.
                </p>
            </div>
            <div>
                <div class="f-list-title">Isi form</div>
                <ul>
                    <li>Jam tidur dan jam bangun</li>
                    <li>Skor fokus <small>1 (sangat sulit fokus) sampai 5 (sangat fokus)</small></li>
                    <li>Skor kelelahan <small>1 (sangat bugar) sampai 5 (sangat lelah)</small></li>
                    <li>Gangguan utama hari itu</li>
                    <li>Catatan tambahan <small>Opsional, maksimal 500 karakter</small></li>
                </ul>
            </div>
        </article>

        <article class="rs-feature">
            <div>
                <div class="f-page">Halaman Ringkasan</div>
                <h3>Ringkasan 7 Hari</h3>
                <p class="f-desc">
                    Data dari Timer dan Catatan Harian selama 7 hari terakhir
                    dirangkum dalam satu halaman, dibandingkan dengan target belajarmu.
                </p>
            </div>
            <div>
                <div class="f-list-title">Yang ditampilkan</div>
                <ul>
                    <li>Grafik 7 hari</li>
                    <li>Rata-rata jam belajar per hari dibanding target</li>
                    <li>Rata-rata jam tidur per hari</li>
                    <li>Indeks keseimbangan</li>
                    <li>Gangguan yang paling sering dicatat</li>
                    <li>Satu saran yang dihitung dari datamu</li>
                </ul>
            </div>
        </article>
    </div>
</section>

{{-- ══ LAINNYA ══ --}}
<section class="rs-section alt" id="lainnya">
    <div class="rs-wrap">
        <h2 class="rs-h2">Lainnya</h2>
        <p class="rs-lead">Aturan status, pengaturan, dan urutan pemakaian.</p>

        <div class="rs-more">
            <div>
                <h4>Status harian</h4>
                <ul>
                    <li><span class="status-name risiko">Risiko Kelelahan</span>: tidur kurang dari 6 jam dan kelelahan ≥ 4. Diperiksa paling awal.</li>
                    <li><span class="status-name">Istirahat Sekarang</span>: fokus ≤ 2 dan kelelahan ≥ 3.</li>
                    <li><span class="status-name">Seimbang</span>: tidak memenuhi dua kondisi di atas.</li>
                </ul>
            </div>
            <div>
                <h4>Halaman Atur</h4>
                <ul>
                    <li>Target belajar harian: 3–6 jam</li>
                    <li>Target tidur: 6–8 jam</li>
                    <li>Ubah profil: nama, NIM, prodi, semester, SKS, email, tanggal mulai kuliah, password</li>
                    <li>Ekspor semua data ke JSON</li>
                    <li>Hapus semua data</li>
                </ul>
            </div>
            <div>
                <h4>Cara pakai</h4>
                <ol>
                    <li><strong>Daftar</strong> dengan nama, NIM, semester, email, dan password.</li>
                    <li><strong>Jalankan Timer</strong> setiap kali belajar.</li>
                    <li><strong>Isi Catatan Harian</strong> sekali sehari.</li>
                    <li><strong>Baca Ringkasan</strong> untuk melihat 7 hari terakhir.</li>
                </ol>
            </div>
        </div>
    </div>
</section>

{{-- ══ FOOTER ══ --}}
<footer class="rs-footer">
    <div class="rs-wrap">
        <div><strong style="color:var(--rs-black);">Restudy</strong> &middot; Pelacak belajar dan istirahat mahasiswa</div>
        <div>Belum punya akun? <a href="{{ route('register') }}">Daftar</a> &middot; <a href="{{ route('login') }}">Masuk</a></div>
    </div>
</footer>

</body>
</html>
