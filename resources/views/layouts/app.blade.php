<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Restudy') — Manajemen Belajar & Istirahat</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --rs-black:   #0d0d0d;
            --rs-dark:    #1a1a1a;
            --rs-mid:     #3d3d3d;
            --rs-muted:   #8a8a8a;
            --rs-light:   #f0f0f0;
            --rs-white:   #ffffff;
            --rs-border:  #e0e0e0;
            --rs-success: #2d6a4f;
            --rs-warning: #b5451b;
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: var(--rs-light);
            color: var(--rs-black);
            font-size: 14px;
            -webkit-text-size-adjust: 100%;
        }

        /* ══ NAVBAR ══ */
        .rs-navbar {
            background: var(--rs-white);
            border-bottom: 1.5px solid var(--rs-border);
            min-height: 56px;
            position: sticky; top: 0; z-index: 1030;
            padding: 0 16px;
        }
        .rs-navbar .brand-logo {
            font-size: 14px; font-weight: 800; letter-spacing: -0.3px;
            color: var(--rs-black); text-decoration: none;
            display: flex; align-items: center; gap: 8px;
        }
        .rs-navbar .badge-lofi {
            font-size: 9px; font-weight: 700;
            background: var(--rs-black); color: var(--rs-white);
            padding: 1px 5px; border-radius: 2px; letter-spacing: 0.5px;
        }
        .rs-nav-links .nav-link {
            font-size: 13px; font-weight: 500; color: var(--rs-muted);
            padding: 7px 13px; border-radius: 6px;
            transition: all 0.15s ease; text-decoration: none; white-space: nowrap;
        }
        .rs-nav-links .nav-link:hover  { color: var(--rs-black); background: var(--rs-light); }
        .rs-nav-links .nav-link.active { color: var(--rs-white); background: var(--rs-black); font-weight: 600; }

        /* Hamburger */
        .rs-toggler {
            background: none; border: 1.5px solid var(--rs-border);
            border-radius: 6px; width: 36px; height: 36px;
            display: none; align-items: center; justify-content: center;
            font-size: 16px; color: var(--rs-black); cursor: pointer; padding: 0; flex-shrink: 0;
        }
        /* Mobile drawer */
        .rs-mobile-menu {
            display: none; background: var(--rs-white);
            border-top: 1px solid var(--rs-border); padding: 10px 16px 14px;
            position: absolute; top: 100%; left: 0; right: 0; z-index: 1029;
            box-shadow: 0 8px 24px rgba(0,0,0,0.08);
        }
        .rs-mobile-menu.open { display: block; }
        .rs-mobile-menu .nav-link {
            display: block; font-size: 14px; font-weight: 500; color: var(--rs-muted);
            padding: 10px 12px; border-radius: 7px; text-decoration: none; transition: all 0.15s;
        }
        .rs-mobile-menu .nav-link:hover  { color: var(--rs-black); background: var(--rs-light); }
        .rs-mobile-menu .nav-link.active { color: var(--rs-white); background: var(--rs-black); font-weight: 700; }

        /* User badge */
        .rs-user-badge {
            font-size: 11px; color: var(--rs-muted); text-align: right; line-height: 1.3;
        }
        .rs-user-badge strong { display: block; font-size: 11px; color: var(--rs-black); }
        .rs-avatar {
            width: 32px; height: 32px; background: var(--rs-black); color: var(--rs-white);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 700; flex-shrink: 0;
        }

        /* ══ PAGE ══ */
        .rs-page { min-height: calc(100vh - 56px); padding: 24px 0 48px; }

        /* ══ CARDS ══ */
        .rs-card {
            background: var(--rs-white); border: 1.5px solid var(--rs-border);
            border-radius: 10px; padding: 18px 20px;
        }

        /* ══ LABEL ══ */
        .rs-label {
            font-size: 10px; font-weight: 700; letter-spacing: 0.8px;
            text-transform: uppercase; color: var(--rs-muted);
        }

        /* ══ STATUS BADGE ══ */
        .rs-status-badge {
            font-size: 11px; font-weight: 700; padding: 4px 10px;
            border-radius: 5px; letter-spacing: 0.3px; white-space: nowrap;
        }
        .rs-status-badge.seimbang  { background: var(--rs-black); color: var(--rs-white); }
        .rs-status-badge.istirahat { background: var(--rs-mid);   color: var(--rs-white); }
        .rs-status-badge.risiko    { background: var(--rs-warning); color: var(--rs-white); }
        .rs-status-badge.periksa   { background: #c0392b; color: var(--rs-white); }

        /* ══ PROGRESS ══ */
        .rs-progress { height: 5px; border-radius: 10px; background: var(--rs-border); overflow: hidden; }
        .rs-progress .fill { height: 100%; border-radius: 10px; background: var(--rs-black); transition: width 0.4s ease; }
        .rs-progress .fill.muted { background: var(--rs-muted); }

        /* ══ BUTTONS ══ */
        .btn-rs-primary {
            background: var(--rs-black); color: var(--rs-white); border: none;
            font-size: 13px; font-weight: 600; padding: 9px 18px; border-radius: 7px;
            transition: background 0.15s; cursor: pointer;
            display: inline-flex; align-items: center; gap: 5px; text-decoration: none;
        }
        .btn-rs-primary:hover { background: var(--rs-mid); color: var(--rs-white); }
        .btn-rs-outline {
            background: transparent; color: var(--rs-black);
            border: 1.5px solid var(--rs-border); font-size: 13px; font-weight: 500;
            padding: 8px 16px; border-radius: 7px; transition: all 0.15s; cursor: pointer;
            display: inline-flex; align-items: center; gap: 5px; text-decoration: none;
        }
        .btn-rs-outline:hover { background: var(--rs-light); border-color: var(--rs-muted); color: var(--rs-black); }
        .btn-sm { padding: 6px 12px !important; font-size: 12px !important; }

        /* ══ FOOTER ══ */
        .rs-footer {
            border-top: 1px solid var(--rs-border); background: var(--rs-white);
            padding: 12px 0; font-size: 11px; color: var(--rs-muted);
        }

        /* ══ UTILITY ══ */
        .text-rs-muted { color: var(--rs-muted) !important; }
        .text-rs-black { color: var(--rs-black) !important; }
        .bg-rs-light   { background: var(--rs-light) !important; }

        /* ══ RESPONSIVE ══ */
        @media (max-width: 991.98px) {
            .rs-navbar { position: relative; }
            .rs-nav-links { display: none !important; }
            .rs-user-badge { display: none; }
            .rs-toggler { display: flex; }
            .rs-page { padding: 16px 0 40px; }
        }
        @media (max-width: 575.98px) {
            body { font-size: 13px; }
            .rs-page { padding: 12px 0 32px; }
            .rs-card { padding: 14px 16px; }
            .btn-rs-primary, .btn-rs-outline { font-size: 12px; padding: 8px 14px; }
            .rs-status-badge { font-size: 10px; padding: 3px 7px; }
            .rs-footer .footer-right { display: none; }
            h1 { font-size: 20px !important; }
        }
    </style>

    @stack('styles')
</head>
<body>

    @include('partials.navbar')

    <main class="rs-page">
        <div class="container-fluid px-3 px-md-4 px-lg-3">
            <div class="row justify-content-center">
                <div class="col-12 col-xl-11">
                    @yield('content')
                </div>
            </div>
        </div>
    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
