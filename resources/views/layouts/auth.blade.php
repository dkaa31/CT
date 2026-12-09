<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Restudy') — Manajemen Belajar & Istirahat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --rs-black: #0d0d0d; --rs-mid: #3d3d3d; --rs-muted: #8a8a8a;
            --rs-light: #f0f0f0; --rs-white: #ffffff; --rs-border: #e0e0e0;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--rs-light);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-size: 14px;
        }
        .rs-auth-wrap {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 16px;
        }
        .rs-auth-box {
            background: var(--rs-white);
            border: 1.5px solid var(--rs-border);
            border-radius: 14px;
            padding: 36px 40px;
            width: 100%;
            max-width: 460px;
        }
        .rs-auth-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 28px;
            text-decoration: none;
        }
        .rs-auth-logo .logo-icon {
            width: 38px; height: 38px;
            background: var(--rs-black);
            color: var(--rs-white);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
        }
        .rs-auth-logo .logo-text { font-size: 16px; font-weight: 800; color: var(--rs-black); letter-spacing: -0.3px; }
        .rs-auth-logo .logo-sub  { font-size: 11px; color: var(--rs-muted); font-weight: 400; display: block; }
        .rs-auth-logo .badge-lofi {
            font-size: 9px; font-weight: 700;
            background: var(--rs-black); color: var(--rs-white);
            padding: 1px 5px; border-radius: 2px; letter-spacing: 0.5px;
        }
        .rs-auth-box h1 {
            font-size: 22px; font-weight: 800;
            color: var(--rs-black); letter-spacing: -0.4px;
            margin-bottom: 4px;
        }
        .rs-auth-box .auth-desc {
            font-size: 13px; color: var(--rs-muted); margin-bottom: 24px;
        }
        .rs-form-group { margin-bottom: 16px; }
        .rs-form-group label {
            font-size: 11px; font-weight: 700;
            color: var(--rs-black); display: block; margin-bottom: 5px;
        }
        .rs-form-group .rs-input {
            width: 100%;
            border: 1.5px solid var(--rs-border);
            border-radius: 7px;
            padding: 10px 14px;
            font-size: 13px; color: var(--rs-black);
            outline: none; font-family: inherit;
            background: var(--rs-white);
            transition: border-color 0.15s;
        }
        .rs-form-group .rs-input:focus { border-color: var(--rs-black); }
        .rs-form-group .rs-input.is-invalid { border-color: #c62828; }
        .rs-form-group .error-msg {
            font-size: 11px; color: #c62828;
            margin-top: 4px; display: block;
        }
        .rs-form-group select.rs-input {
            appearance: none; -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 16 16'%3E%3Cpath fill='%238a8a8a' d='M7.247 11.14L2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            padding-right: 32px;
        }
        .btn-rs-primary {
            background: var(--rs-black); color: var(--rs-white);
            border: none; font-size: 13px; font-weight: 600;
            padding: 11px 20px; border-radius: 7px;
            transition: background 0.15s; cursor: pointer;
            width: 100%; display: flex; align-items: center; justify-content: center; gap: 6px;
        }
        .btn-rs-primary:hover { background: var(--rs-mid); }
        .rs-divider {
            border: none; border-top: 1px solid var(--rs-border);
            margin: 20px 0;
        }
        .rs-auth-link {
            font-size: 12px; color: var(--rs-muted);
            text-align: center;
        }
        .rs-auth-link a { color: var(--rs-black); font-weight: 600; text-decoration: none; }
        .rs-auth-link a:hover { text-decoration: underline; }
        .rs-alert-error {
            background: #fff5f5; border: 1.5px solid #ffcdd2;
            border-radius: 7px; padding: 10px 14px;
            font-size: 12px; color: #c62828; margin-bottom: 16px;
        }
        .rs-alert-success {
            background: #f1f8f4; border: 1.5px solid #a5d6a7;
            border-radius: 7px; padding: 10px 14px;
            font-size: 12px; color: #2d6a4f; margin-bottom: 16px;
        }
        .rs-auth-footer {
            text-align: center; padding: 16px;
            font-size: 11px; color: var(--rs-muted);
            border-top: 1px solid var(--rs-border);
        }
        @media (max-width: 480px) {
            .rs-auth-box { padding: 24px 20px; }
            .rs-auth-box h1 { font-size: 18px; }
        }
    </style>
</head>
<body>
    <div class="rs-auth-wrap">
        <div class="rs-auth-box">
            <a href="{{ route('landing') }}" class="rs-auth-logo">
                <div class="logo-icon"><i class="bi bi-journals"></i></div>
                <div>
                    <div class="d-flex align-items-center gap-1">
                        <span class="logo-text">RESTUDY</span>
                        <span class="badge-lofi">Lo-Fi</span>
                    </div>
                    <span class="logo-sub">Manajemen Belajar &amp; Istirahat Mahasiswa</span>
                </div>
            </a>
            @yield('content')
        </div>
    </div>
    <div class="rs-auth-footer">
        Restudy &bull; Blueprint Arsitektural Mahasiswa &bull; Wireframe Lo-Fi v1.0
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
