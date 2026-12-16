<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Menu - Admin SNACKER</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-snacker.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-snacker.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --bg-page: #f7f4ef;
            --bg-surface: #ffffff;
            --bg-subtle: #f1ece4;
            --border: #e6dfd5;
            --border-strong: #d5cbc0;
            --text-primary: #1f1a17;
            --text-secondary: #5e544b;
            --text-muted: #8c8177;
            --brand: #d94e28;
            --brand-hover: #bf411e;
            --brand-soft: #fdf0eb;
            --brand-border: #f5c6b5;
            --wa-green: #16803c;
            --danger: #dc2626;
            --danger-soft: #fef2f2;
            --danger-border: #fecaca;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-page);
            color: var(--text-primary);
            padding-bottom: 50px;
            min-height: 100vh;
        }
        .container {
            max-width: 1440px;
            padding-left: 20px;
            padding-right: 20px;
        }
        @media (max-width: 576px) {
            .container {
                padding-left: 12px;
                padding-right: 12px;
            }
        }
        .navbar-admin {
            background: var(--bg-surface);
            border-bottom: 1px solid var(--border);
            padding: 12px 0;
            position: sticky;
            top: 0;
            z-index: 100;
            transition: padding 0.24s ease, box-shadow 0.24s ease;
        }
        .navbar-admin.scrolled {
            padding: 8px 0;
            box-shadow: 0 4px 12px rgba(31, 26, 23, 0.06);
        }
        .brand-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--text-primary);
        }
        .brand-mark {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #ffffff;
            border: 1px solid var(--border);
            padding: 2px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(31, 26, 23, 0.08);
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .brand-mark img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }
        .brand-wrap:hover .brand-mark {
            transform: scale(1.04);
        }
        .brand-name {
            font-weight: 800;
            font-size: 18px;
            line-height: 1.1;
        }
        .brand-sub {
            font-size: 11px;
            color: var(--text-muted);
            font-weight: 600;
        }
        .btn-nav-outline {
            border: 1px solid var(--border-strong);
            background: var(--bg-surface);
            color: var(--text-primary);
            border-radius: 10px;
            padding: 7px 12px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.18s ease;
        }
        .btn-nav-outline:hover {
            background: var(--bg-subtle);
            color: var(--text-primary);
            transform: translateY(-1px);
        }
        .btn-logout {
            border: 1px solid var(--danger-border);
            background: var(--danger-soft);
            color: var(--danger);
            border-radius: 10px;
            padding: 7px 12px;
            font-size: 12px;
            font-weight: 700;
            transition: all 0.18s ease;
        }
        .btn-logout:hover {
            background: #fee2e2;
            transform: translateY(-1px);
        }

        .panel-card {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 18px;
            box-shadow: 0 4px 14px rgba(31, 26, 23, 0.05);
            position: relative;
            overflow: hidden;
            animation: fadeSlideUp 0.3s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .panel-card-accent::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #d94e28, #f59e0b, #d94e28);
            background-size: 200% 100%;
            animation: gradientShift 4s ease infinite;
        }
        .panel-title {
            font-size: 15px;
            font-weight: 800;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .panel-title i { color: var(--brand); }

        .stat-box {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 2px 8px rgba(31, 26, 23, 0.04);
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.22s ease, border-color 0.2s ease;
            animation: fadeSlideUp 0.32s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .stat-box:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(31, 26, 23, 0.08);
            border-color: var(--border-strong);
        }
        .stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }
        .stat-icon-total { background: var(--brand-soft); color: var(--brand); }
        .stat-icon-makanan { background: #fff1eb; color: #c2410c; }
        .stat-icon-cemilan { background: #fef7e6; color: #b45309; }
        .stat-icon-minuman { background: #eef9f4; color: #047857; }
        .stat-label {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .stat-val {
            font-size: 21px;
            font-weight: 800;
            color: var(--text-primary);
            line-height: 1.15;
            margin-top: 2px;
        }

        .form-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-secondary);
            margin-bottom: 5px;
        }
        .form-control, .form-select {
            background: var(--bg-page);
            border: 1px solid var(--border);
            border-radius: 10px;
            font-size: 14px;
            padding: 9px 12px;
            color: var(--text-primary);
        }
        .form-control:focus, .form-select:focus {
            background: var(--bg-surface);
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(217, 78, 40, 0.12);
        }
        .btn-brand {
            background: var(--brand);
            border: none;
            border-radius: 10px;
            padding: 10px 18px;
            font-weight: 700;
            font-size: 13px;
            color: #ffffff;
            transition: background-color 0.18s, transform 0.15s, box-shadow 0.18s;
        }
        .btn-brand:hover {
            background: var(--brand-hover);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 5px 14px rgba(217, 78, 40, 0.22);
        }
        .btn-brand:active,
        .btn-act:active,
        .status-pill:active,
        .filter-tab:active,
        .btn-upload-photo:active,
        .btn-logout:active,
        .btn-nav-outline:active {
            transform: scale(0.96);
        }

        .cat-pill {
            border-radius: 999px;
            padding: 3px 9px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            display: inline-block;
            border: 1px solid var(--border);
        }
        .cat-makanan { background: #fdf1ea; border-color: #f5d0bc; color: #b93815; }
        .cat-cemilan { background: #fef7e6; border-color: #f5dfb0; color: #a16207; }
        .cat-minuman { background: #eef9f4; border-color: #c5ead8; color: #047857; }

        .status-pill {
            border-radius: 999px;
            padding: 4px 10px;
            font-size: 11px;
            font-weight: 700;
            border: 1px solid transparent;
            cursor: pointer;
            transition: transform 0.15s ease, filter 0.15s ease;
        }
        .status-pill:hover { filter: brightness(0.96); }
        .status-on {
            background: #eef9f4;
            border-color: #bbf7d0;
            color: var(--wa-green);
        }
        .status-off {
            background: var(--danger-soft);
            border-color: var(--danger-border);
            color: var(--danger);
        }

        .menu-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 10px;
            border-radius: 12px;
            border-bottom: 1px solid var(--border);
            transition: background-color 0.18s ease;
            animation: fadeSlideUp 0.26s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .menu-row:hover {
            background-color: #faf7f3;
        }
        .menu-row:last-child { border-bottom: none; }
        .menu-row-main {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 1;
            min-width: 0;
        }
        .menu-row-info {
            flex: 1;
            min-width: 0;
        }
        .menu-row-title-line {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 3px;
        }
        .menu-row-name {
            font-weight: 700;
            font-size: 14px;
            color: var(--text-primary);
            word-break: break-word;
        }
        .menu-row-price {
            font-weight: 800;
            font-size: 13px;
            color: var(--brand);
        }
        .menu-row-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }
        .menu-row-edit-group {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .filter-tabs-scroll {
            display: flex;
            gap: 8px;
            overflow-x: auto;
            scrollbar-width: none;
            -ms-overflow-style: none;
            padding-bottom: 6px;
            margin-bottom: 6px;
        }
        .filter-tabs-scroll::-webkit-scrollbar { display: none; }
        @media (max-width: 576px) {
            .brand-mark { width: 36px; height: 36px; border-radius: 10px; }
            .brand-name { font-size: 16px; }
            .panel-card { padding: 14px; border-radius: 14px; }
            .stat-box { padding: 11px 12px; gap: 10px; }
            .stat-icon { width: 36px; height: 36px; }
            .stat-val { font-size: 18px; }
            .menu-row {
                flex-direction: column;
                align-items: stretch;
                gap: 10px;
                padding: 12px 0;
            }
            .menu-row:hover { background-color: transparent; }
            .menu-row-actions {
                width: 100%;
                justify-content: space-between;
                padding-top: 2px;
            }
        }
        .btn-act {
            border: 1px solid var(--border-strong);
            background: var(--bg-surface);
            color: var(--text-secondary);
            border-radius: 8px;
            padding: 5px 10px;
            font-size: 12px;
            font-weight: 700;
            transition: all 0.15s ease;
        }
        .btn-act:hover {
            background: var(--bg-subtle);
            color: var(--text-primary);
        }
        .btn-del {
            border-color: var(--danger-border);
            background: var(--danger-soft);
            color: var(--danger);
        }
        .btn-del:hover {
            background: #fee2e2;
            color: var(--danger);
        }

        .filter-tab {
            border: 1px solid var(--border);
            background: var(--bg-surface);
            color: var(--text-secondary);
            border-radius: 999px;
            padding: 6px 14px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            transition: all 0.18s ease;
        }
        .filter-tab:hover:not(.active) {
            background: var(--bg-subtle);
            color: var(--text-primary);
        }
        .filter-tab.active {
            background: var(--brand);
            border-color: var(--brand);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(217, 78, 40, 0.22);
        }
        .modal-content {
            border-radius: 16px;
            border: 1px solid var(--border);
        }
        .btn-upload-photo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            width: 100%;
            border: 1.5px dashed var(--border-strong);
            background: var(--bg-page);
            color: var(--text-primary);
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .btn-upload-photo:hover {
            border-color: var(--brand);
            background: var(--brand-soft);
            color: var(--brand);
        }
        .photo-preview-box {
            display: none;
            align-items: center;
            gap: 10px;
            margin-top: 8px;
            padding: 8px 10px;
            background: var(--bg-page);
            border: 1px solid var(--border);
            border-radius: 10px;
        }
        .photo-preview-box.show {
            display: flex;
            animation: popIn 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .photo-preview-img {
            width: 52px;
            height: 52px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid var(--border);
            flex-shrink: 0;
        }
        .menu-thumb-sm {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid var(--border);
            flex-shrink: 0;
            transition: transform 0.2s ease;
        }
        .menu-row:hover .menu-thumb-sm {
            transform: scale(1.06);
        }
        .alert-anim {
            animation: fadeSlideDown 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        }

        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeSlideDown {
            from { opacity: 0; transform: translateY(-6px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .back-top-btn {
            position: fixed;
            right: 18px;
            bottom: 20px;
            width: 42px;
            height: 42px;
            border-radius: 999px;
            border: 1px solid var(--border-strong);
            background: var(--bg-surface);
            color: var(--text-primary);
            box-shadow: 0 10px 24px rgba(31, 26, 23, 0.09);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            cursor: pointer;
            z-index: 950;
            opacity: 0;
            transform: translateY(12px) scale(0.88);
            pointer-events: none;
            transition: opacity 0.24s ease, transform 0.24s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.18s ease, color 0.18s ease;
        }
        .back-top-btn.show {
            opacity: 1;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }
        .back-top-btn:hover {
            background: var(--brand);
            border-color: var(--brand);
            color: #ffffff;
        }
        @keyframes popIn {
            0% { opacity: 0.4; transform: scale(0.92); }
            70% { opacity: 1; transform: scale(1.03); }
            100% { transform: scale(1); }
        }
        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body>

@include('partials.toast')

<nav class="navbar-admin" id="adminNavbar">
    <div class="container d-flex justify-content-between align-items-center gap-2">
        <a href="{{ route('admin.menus.index') }}" class="brand-wrap">
            <span class="brand-mark"><img src="{{ asset('images/logo-snacker.png') }}" alt="Logo SNACKER"></span>
            <div>
                <div class="brand-name">Admin SNACKER</div>
                <div class="brand-sub">Kelola Menu &amp; Harga</div>
            </div>
        </a>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('menu.index') }}" target="_blank" rel="noopener" class="btn-nav-outline">
                <i class="bi bi-box-arrow-up-right"></i> <span class="d-none d-sm-inline">Web Pembeli</span>
            </a>
            <form method="POST" action="{{ route('admin.logout') }}" class="m-0">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="bi bi-box-arrow-right"></i> Keluar
                </button>
            </form>
        </div>
    </div>
</nav>

<div class="container mt-4">
    @if($dbError)
        <div class="alert alert-warning rounded-4 border-warning-subtle mb-3 alert-anim">
            <div class="fw-bold mb-1"><i class="bi bi-database-exclamation me-1"></i> Database Belum Terhubung</div>
            <div class="small">{{ $dbError }}</div>
        </div>
    @endif

    <!-- STATS -->
    <div class="row g-2 mb-3">
        <div class="col-6 col-md-3">
            <div class="stat-box" style="animation-delay: 0ms;">
                <div class="stat-icon stat-icon-total"><i class="bi bi-grid-fill"></i></div>
                <div>
                    <div class="stat-label">Total Menu</div>
                    <div class="stat-val">{{ $counts['total'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-box" style="animation-delay: 40ms;">
                <div class="stat-icon stat-icon-makanan">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/>
                    </svg>
                </div>
                <div>
                    <div class="stat-label">Makanan</div>
                    <div class="stat-val">{{ $counts['makanan'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-box" style="animation-delay: 80ms;">
                <div class="stat-icon stat-icon-cemilan">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 2a10 10 0 1 0 10 10 4 4 0 0 1-5-5 4 4 0 0 1-5-5"/><path d="M8.5 8.5v.01"/><path d="M16 15.5v.01"/><path d="M12 12v.01"/><path d="M11 17v.01"/><path d="M7 14v.01"/>
                    </svg>
                </div>
                <div>
                    <div class="stat-label">Cemilan</div>
                    <div class="stat-val">{{ $counts['cemilan'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-box" style="animation-delay: 120ms;">
                <div class="stat-icon stat-icon-minuman"><i class="bi bi-cup-straw"></i></div>
                <div>
                    <div class="stat-label">Minuman</div>
                    <div class="stat-val">{{ $counts['minuman'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 align-items-start">
        <!-- ADD MENU FORM -->
        <div class="col-12 col-lg-4">
            <div class="panel-card panel-card-accent" style="animation-delay: 100ms;">
                <div class="panel-title">
                    <i class="bi bi-plus-circle-fill"></i>
                    <span>Tambah Menu Baru</span>
                </div>
                <form method="POST" action="{{ route('admin.menus.store', [], false) }}" enctype="multipart/form-data" autocomplete="off" class="js-lock-submit" data-loading-text="Menyimpan...">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="addNama">Nama Menu</label>
                        <input type="text" id="addNama" name="nama" class="form-control" value="{{ old('nama') }}" placeholder="Contoh: Ayam Bakar Madu" autocomplete="off" required maxlength="120">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="addHarga">Harga (Rp)</label>
                        <input type="number" id="addHarga" name="harga" class="form-control" value="{{ old('harga') }}" placeholder="Contoh: 15000" min="100" step="1" autocomplete="off" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="addKategori">Kategori</label>
                        <select id="addKategori" name="kategori" class="form-select" required>
                            <option value="" disabled @selected(!old('kategori'))>-- Pilih Kategori --</option>
                            <option value="makanan" @selected(old('kategori') === 'makanan')>Makanan</option>
                            <option value="cemilan" @selected(old('kategori') === 'cemilan')>Cemilan</option>
                            <option value="minuman" @selected(old('kategori') === 'minuman')>Minuman</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="addGambar">Foto Menu (Opsional)</label>
                        <input type="file" id="addGambar" name="gambar" accept="image/*" hidden onchange="previewMenuImage(this, 'addPreviewBox', 'addPreviewImg', 'addPreviewName')">
                        <button type="button" class="btn-upload-photo" onclick="document.getElementById('addGambar').click()">
                            <i class="bi bi-camera-fill"></i> Pilih Foto Menu
                        </button>
                        <div class="photo-preview-box" id="addPreviewBox">
                            <img src="" alt="Preview foto menu" class="photo-preview-img" id="addPreviewImg">
                            <div class="small fw-semibold text-truncate flex-grow-1" id="addPreviewName"></div>
                            <button type="button" class="btn-act btn-del" onclick="clearAddPhoto()">Hapus</button>
                        </div>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="addTersedia" name="tersedia" value="1" @checked(old('tersedia'))>
                        <label class="form-check-label small fw-semibold" for="addTersedia">
                            Tampilkan di web pembeli (Tersedia)
                        </label>
                    </div>
                    <button type="submit" class="btn btn-brand w-100" @disabled($dbError)>
                        <i class="bi bi-plus-lg me-1"></i> Simpan Menu
                    </button>
                </form>
            </div>
        </div>

        <!-- MENU LIST -->
        <div class="col-12 col-lg-8">
            <div class="panel-card">
                <div class="panel-title justify-content-between flex-wrap">
                    <span class="d-flex align-items-center gap-2">
                        <i class="bi bi-list-ul"></i>
                        <span>Daftar Menu ({{ $menus->count() }})</span>
                    </span>
                    <span class="small fw-semibold text-muted">
                        Tersedia: {{ $counts['tersedia'] }} &bull; Habis: {{ $counts['habis'] }}
                    </span>
                </div>

                <!-- SEARCH & FILTER -->
                <form method="GET" action="{{ route('admin.menus.index') }}" class="d-flex gap-2 mb-3">
                    <input type="hidden" name="kategori" value="{{ $activeKategori }}">
                    <input type="search" name="q" class="form-control" value="{{ $searchQuery }}" placeholder="Cari nama menu...">
                    <button type="submit" class="btn btn-brand flex-shrink-0">Cari</button>
                </form>

                <div class="filter-tabs-scroll">
                    @foreach(['semua' => 'Semua', 'makanan' => 'Makanan', 'cemilan' => 'Cemilan', 'minuman' => 'Minuman'] as $key => $label)
                        <a href="{{ route('admin.menus.index', ['kategori' => $key, 'q' => $searchQuery]) }}"
                           class="filter-tab {{ $activeKategori === $key ? 'active' : '' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                @forelse($menus as $menu)
                    @php
                        $gambarUrl = \App\Models\Menu::resolveImageUrl($menu->gambar);
                    @endphp
                    <div class="menu-row" style="animation-delay: {{ min($loop->index * 16, 220) }}ms;">
                        <div class="menu-row-main">
                            @if($gambarUrl)
                                <img src="{{ $gambarUrl }}" alt="{{ $menu->nama }}" class="menu-thumb-sm" loading="lazy">
                            @endif
                            <div class="menu-row-info">
                                <div class="menu-row-title-line">
                                    <span class="cat-pill cat-{{ $menu->kategori }}">{{ $menu->kategori }}</span>
                                    <span class="menu-row-name">{{ $menu->nama }}</span>
                                </div>
                                <div class="menu-row-price">Rp {{ number_format($menu->harga, 0, ',', '.') }}</div>
                            </div>
                        </div>
                        <div class="menu-row-actions">
                            <form method="POST" action="{{ route('admin.menus.toggle', $menu, false) }}" class="m-0 js-lock-submit" data-loading-text="Memproses...">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="status-pill {{ $menu->tersedia ? 'status-on' : 'status-off' }}" title="Klik untuk ubah status">
                                    {{ $menu->tersedia ? 'Tersedia' : 'Habis' }}
                                </button>
                            </form>
                            <div class="menu-row-edit-group">
                                <button type="button" class="btn-act"
                                        data-id="{{ $menu->id }}"
                                        data-nama="{{ $menu->nama }}"
                                        data-harga="{{ $menu->harga }}"
                                        data-kategori="{{ $menu->kategori }}"
                                        data-tersedia="{{ $menu->tersedia ? '1' : '0' }}"
                                        data-gambar-url="{{ $gambarUrl ?? '' }}"
                                        onclick="openEditModal(this)">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>
                                <button type="button" class="btn-act btn-del"
                                        data-id="{{ $menu->id }}"
                                        data-nama="{{ $menu->nama }}"
                                        onclick="openDeleteModal(this)">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted py-4 small">
                        Belum ada menu yang cocok.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- EDIT MODAL -->
<div class="modal fade" id="editMenuModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="editMenuForm" enctype="multipart/form-data" class="modal-content js-lock-submit" data-loading-text="Menyimpan...">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Menu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label" for="editNama">Nama Menu</label>
                    <input type="text" id="editNama" name="nama" class="form-control" required maxlength="120">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="editHarga">Harga (Rp)</label>
                    <input type="number" id="editHarga" name="harga" class="form-control" min="100" step="1" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="editKategori">Kategori</label>
                    <select id="editKategori" name="kategori" class="form-select" required>
                        <option value="makanan">Makanan</option>
                        <option value="cemilan">Cemilan</option>
                        <option value="minuman">Minuman</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="editGambar">Foto Menu (Opsional)</label>
                    <input type="file" id="editGambar" name="gambar" accept="image/*" hidden onchange="previewMenuImage(this, 'editPreviewBox', 'editPreviewImg', 'editPreviewName')">
                    <button type="button" class="btn-upload-photo" onclick="document.getElementById('editGambar').click()">
                        <i class="bi bi-camera-fill"></i> Pilih / Ganti Foto Menu
                    </button>
                    <div class="photo-preview-box" id="editPreviewBox">
                        <img src="" alt="Preview foto menu" class="photo-preview-img" id="editPreviewImg">
                        <div class="small fw-semibold text-truncate flex-grow-1" id="editPreviewName"></div>
                    </div>
                    <div class="form-check mt-2" id="editRemoveWrap" style="display: none;">
                        <input class="form-check-input" type="checkbox" id="editHapusGambar" name="hapus_gambar" value="1">
                        <label class="form-check-label small text-danger fw-semibold" for="editHapusGambar">
                            Hapus foto menu saat ini
                        </label>
                    </div>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="editTersedia" name="tersedia" value="1">
                    <label class="form-check-label small fw-semibold" for="editTersedia">
                        Menu tersedia untuk pembeli
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-brand">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- DELETE MODAL -->
<div class="modal fade" id="deleteMenuModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <form method="POST" id="deleteMenuForm" class="modal-content js-lock-submit" data-loading-text="Menghapus...">
            @csrf
            @method('DELETE')
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Hapus Menu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body small">
                Yakin ingin menghapus menu <strong id="deleteMenuName"></strong>?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger btn-sm fw-bold">Ya, Hapus</button>
            </div>
        </form>
    </div>
</div>

<button type="button" class="back-top-btn" id="adminBackToTopBtn" onclick="window.scrollTo({ top: 0, behavior: 'smooth' })" aria-label="Kembali ke atas" title="Kembali ke atas">
    <i class="bi bi-arrow-up"></i>
</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const editModal = new bootstrap.Modal(document.getElementById('editMenuModal'));
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteMenuModal'));
    const baseAdminMenusUrl = @json('/' . config('snacker.admin_path') . '/menus');

    function previewMenuImage(input, boxId, imgId, nameId) {
        const file = input.files && input.files[0];
        if (!file) return;
        const box = document.getElementById(boxId);
        const img = document.getElementById(imgId);
        const nameEl = document.getElementById(nameId);
        img.src = URL.createObjectURL(file);
        nameEl.textContent = file.name;
        box.classList.add('show');
        if (boxId === 'editPreviewBox') {
            document.getElementById('editHapusGambar').checked = false;
        }
    }

    function clearAddPhoto() {
        document.getElementById('addGambar').value = '';
        document.getElementById('addPreviewImg').src = '';
        document.getElementById('addPreviewName').textContent = '';
        document.getElementById('addPreviewBox').classList.remove('show');
    }

    function openEditModal(btn) {
        const { id, nama, harga, kategori, tersedia, gambarUrl } = btn.dataset;
        document.getElementById('editMenuForm').action = `${baseAdminMenusUrl}/${id}`;
        document.getElementById('editNama').value = nama;
        document.getElementById('editHarga').value = harga;
        document.getElementById('editKategori').value = kategori;
        document.getElementById('editTersedia').checked = tersedia === '1';
        document.getElementById('editGambar').value = '';
        document.getElementById('editHapusGambar').checked = false;

        const previewBox = document.getElementById('editPreviewBox');
        const removeWrap = document.getElementById('editRemoveWrap');
        if (gambarUrl) {
            document.getElementById('editPreviewImg').src = gambarUrl;
            document.getElementById('editPreviewName').textContent = 'Foto menu saat ini';
            previewBox.classList.add('show');
            removeWrap.style.display = 'block';
        } else {
            document.getElementById('editPreviewImg').src = '';
            document.getElementById('editPreviewName').textContent = '';
            previewBox.classList.remove('show');
            removeWrap.style.display = 'none';
        }
        editModal.show();
    }

    @if(session('success'))
        showToast('Berhasil', @json(session('success')), 'success', 3400);
    @endif

    @if(session('info'))
        showToast('Informasi', @json(session('info')), 'info', 3400);
    @endif

    @if(session('warning'))
        showToast('Perhatian', @json(session('warning')), 'warning', 4200);
    @endif

    @if($errors->any())
        showToast('Gagal Menyimpan', @json($errors->first()), 'error', 4800);
    @endif

    document.querySelectorAll('form.js-lock-submit').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (form.dataset.submitting === '1') {
                e.preventDefault();
                return;
            }
            form.dataset.submitting = '1';
            const btn = form.querySelector('button[type="submit"]');
            if (btn) {
                btn.disabled = true;
                const loadingText = form.dataset.loadingText;
                if (loadingText && !btn.classList.contains('status-pill')) {
                    btn.innerHTML = `<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>${loadingText}`;
                }
            }
        });
    });

    function openDeleteModal(btn) {
        const { id, nama } = btn.dataset;
        document.getElementById('deleteMenuForm').action = `${baseAdminMenusUrl}/${id}`;
        document.getElementById('deleteMenuName').textContent = nama;
        deleteModal.show();
    }

    (function initAdminScrollUI() {
        const navbar = document.getElementById('adminNavbar');
        const backTopBtn = document.getElementById('adminBackToTopBtn');
        const onScroll = () => {
            const y = window.scrollY || window.pageYOffset || 0;
            if (navbar) navbar.classList.toggle('scrolled', y > 24);
            if (backTopBtn) backTopBtn.classList.toggle('show', y > 320);
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    })();
</script>
</body>
</html>
