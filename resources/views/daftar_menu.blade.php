<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SNACKER - Pesan Online | Kotabaru Cikampek</title>
    <meta name="description" content="Pesan makanan online dari SNACKER Kotabaru Cikampek. Ayam geprek, nasi goreng, seblak, cemilan, dan minuman segar.">
    <meta property="og:type" content="website">
    <meta property="og:title" content="SNACKER - Pesan Makanan Online | Kotabaru Cikampek">
    <meta property="og:description" content="Pilih 67+ menu makanan, cemilan, dan minuman favoritmu, lalu pesan langsung via WhatsApp.">
    <meta property="og:image" content="{{ asset('images/logo-snacker.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-snacker.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-snacker.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --bg-page: #f8f5f4;
            --bg-surface: #ffffff;
            --bg-subtle: #f2eceb;
            --border: #e6dedd;
            --border-strong: #d4c9c7;
            --text-primary: #181414;
            --text-secondary: #584e4d;
            --text-muted: #8a7f7e;
            --brand: #be1e24;
            --brand-hover: #99161b;
            --brand-soft: #fdf0f0;
            --brand-border: #f2c2c4;
            --wa-green: #16803c;
            --wa-green-hover: #126931;
            --danger: #dc2626;
            --danger-soft: #fef2f2;
            --danger-border: #fecaca;
            --shadow-xs: 0 1px 3px rgba(24, 20, 20, 0.05);
            --shadow-sm: 0 4px 12px rgba(24, 20, 20, 0.06);
            --shadow-md: 0 10px 24px rgba(24, 20, 20, 0.08);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-page);
            color: var(--text-primary);
            padding-bottom: 110px;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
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

        /* NAVBAR */
        .navbar-custom {
            background: var(--bg-surface);
            border-bottom: 1px solid var(--border);
            padding: 13px 0;
            position: sticky;
            top: 0;
            z-index: 100;
            transition: padding 0.24s ease, box-shadow 0.24s ease;
        }
        .navbar-custom.scrolled {
            padding: 9px 0;
            box-shadow: var(--shadow-sm);
        }
        .brand-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .brand-mark {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: #ffffff;
            border: 1px solid var(--border);
            padding: 2px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
            box-shadow: var(--shadow-xs);
        }
        .brand-mark img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }
        .brand-name {
            font-weight: 800;
            font-size: 20px;
            letter-spacing: -0.4px;
            color: var(--text-primary);
            line-height: 1.1;
        }
        .brand-sub {
            font-size: 11px;
            font-weight: 500;
            color: var(--text-muted);
        }
        .loc-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--bg-subtle);
            border: 1px solid var(--border);
            border-radius: 999px;
            padding: 6px 13px;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-secondary);
        }
        .loc-badge i { color: var(--brand); }

        /* HEADER */
        .page-header {
            padding-top: 22px;
            padding-bottom: 16px;
        }
        .page-title {
            font-size: 26px;
            font-weight: 800;
            color: var(--text-primary);
            letter-spacing: -0.5px;
            margin-bottom: 6px;
        }
        .page-subtitle {
            font-size: 14px;
            color: var(--text-secondary);
            margin: 0 0 10px;
        }
        .store-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .store-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-secondary);
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: 999px;
            padding: 4px 12px;
        }
        .store-pill i { color: var(--wa-green); }

        /* ORDER FORM PANEL */
        .order-panel {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: var(--shadow-sm);
        }
        .panel-title {
            font-size: 16px;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .panel-title i { color: var(--brand); }
        .order-panel .form-label {
            font-weight: 700;
            font-size: 12px;
            color: var(--text-secondary);
            margin-bottom: 6px;
        }
        .form-input {
            background: var(--bg-page) !important;
            border: 1px solid var(--border) !important;
            border-radius: 12px !important;
            color: var(--text-primary) !important;
            font-size: 14px;
            padding: 10px 14px !important;
            transition: border-color 0.2s, background-color 0.2s;
        }
        .form-input:focus {
            background: var(--bg-surface) !important;
            border-color: var(--brand) !important;
            box-shadow: 0 0 0 3px rgba(190, 30, 36, 0.12) !important;
        }
        .form-input::placeholder { color: var(--text-muted) !important; }
        .form-input.input-error {
            border-color: var(--danger) !important;
            background: var(--danger-soft) !important;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.14) !important;
            animation: inputShake 0.3s ease;
        }

        .btn-gps {
            background: var(--bg-subtle);
            border: 1px solid var(--border-strong);
            border-radius: 12px;
            padding: 10px 14px;
            font-weight: 700;
            font-size: 13px;
            color: var(--text-primary);
            width: 100%;
            transition: all 0.18s;
        }
        .btn-gps i { color: var(--brand); }
        .btn-gps:hover {
            background: #e9e0df;
            color: var(--text-primary);
        }

        /* PAYMENT METHOD */
        .pay-options {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            margin-top: 2px;
        }
        @media (max-width: 480px) {
            .pay-options {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        .pay-opt {
            padding: 11px 8px;
            border-radius: 12px;
            background: var(--bg-page);
            border: 1px solid var(--border);
            cursor: pointer;
            transition: all 0.18s;
            text-align: center;
            position: relative;
        }
        .pay-opt:hover {
            border-color: var(--border-strong);
            background: var(--bg-subtle);
        }
        .pay-opt.selected {
            border-color: var(--brand);
            background: var(--brand-soft);
        }
        .pay-opt .pay-icon {
            font-size: 18px;
            margin-bottom: 4px;
            color: var(--text-secondary);
        }
        .pay-opt.selected .pay-icon { color: var(--brand); }
        .pay-opt .pay-name {
            font-weight: 700;
            font-size: 12px;
            color: var(--text-primary);
            line-height: 1.2;
        }
        .pay-opt .pay-desc {
            font-size: 10px;
            color: var(--text-muted);
            margin-top: 2px;
        }
        .pay-opt .check-mark {
            position: absolute;
            top: 6px;
            right: 6px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: var(--brand);
            color: #ffffff;
            display: none;
            align-items: center;
            justify-content: center;
            font-size: 10px;
        }
        .pay-opt.selected .check-mark {
            display: flex;
            animation: popIn 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .bank-details {
            margin-top: 12px;
            padding: 12px;
            background: var(--bg-page);
            border: 1px dashed var(--border-strong);
            border-radius: 12px;
            display: none;
        }
        .bank-details.show {
            display: block;
            animation: fadeSlideDown 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .bank-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 12px;
            margin-bottom: 8px;
            background: var(--bg-surface);
            border-radius: 10px;
            border: 1px solid var(--border);
        }
        .bank-item:last-child { margin-bottom: 0; }
        .bank-item .bank-info { flex: 1; }
        .bank-item .bank-label {
            font-size: 11px;
            font-weight: 800;
            color: var(--brand);
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .bank-item .bank-number {
            font-size: 14px;
            font-weight: 800;
            color: var(--text-primary);
            letter-spacing: 0.5px;
            margin-top: 1px;
        }
        .bank-item .bank-holder {
            font-size: 11px;
            color: var(--text-muted);
        }
        .btn-copy {
            background: var(--brand-soft);
            border: 1px solid var(--brand-border);
            border-radius: 8px;
            padding: 6px 12px;
            color: var(--brand);
            font-weight: 700;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.15s;
        }
        .btn-copy:hover {
            background: var(--brand);
            border-color: var(--brand);
            color: #ffffff;
        }
        .btn-copy.copied {
            background: var(--wa-green);
            border-color: var(--wa-green);
            color: #ffffff;
            animation: popIn 0.22s ease;
        }
        .qris-box {
            text-align: center;
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 12px;
        }
        .qris-img {
            width: 100%;
            max-width: 240px;
            height: auto;
            border-radius: 10px;
            border: 1px solid var(--border);
            display: block;
            margin: 0 auto 10px;
        }
        .qris-meta {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 8px;
        }
        .qris-nmid {
            font-size: 11px;
            color: var(--text-muted);
            font-weight: 600;
            margin-bottom: 10px;
        }
        .btn-qris-dl {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            background: var(--brand-soft);
            border: 1px solid var(--brand-border);
            color: var(--brand);
            border-radius: 8px;
            padding: 6px 14px;
            font-size: 12px;
            font-weight: 700;
            transition: all 0.15s;
        }
        .btn-qris-dl:hover {
            background: var(--brand);
            border-color: var(--brand);
            color: #ffffff;
        }
        .pay-note {
            font-size: 12px;
            color: var(--text-secondary);
            margin-top: 10px;
            line-height: 1.45;
            padding: 10px 12px;
            background: var(--bg-page);
            border-radius: 10px;
            border: 1px solid var(--border);
        }

        /* STICKY SEARCH & CATEGORY TABS */
        .menu-toolbar {
            position: sticky;
            top: 64px;
            z-index: 90;
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 12px 14px;
            margin-bottom: 20px;
            box-shadow: var(--shadow-sm);
        }
        .search-box {
            position: relative;
            margin-bottom: 10px;
        }
        .search-box i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 14px;
        }
        .search-input {
            width: 100%;
            background: var(--bg-page);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 9px 14px 9px 38px;
            font-size: 14px;
            color: var(--text-primary);
            outline: none;
            transition: border-color 0.2s, background-color 0.2s;
        }
        .search-input:focus {
            background: var(--bg-surface);
            border-color: var(--brand);
        }
        .search-input::placeholder { color: var(--text-muted); }

        .cat-tabs {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: nowrap;
        }
        .cat-tab-list {
            display: flex;
            gap: 8px;
            flex: 1;
            min-width: 0;
            overflow-x: auto;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        .cat-tab-list::-webkit-scrollbar { display: none; }
        .item-count {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-secondary);
            background: var(--bg-subtle);
            padding: 5px 12px;
            border-radius: 999px;
            flex-shrink: 0;
            white-space: nowrap;
        }
        .cat-tab {
            border: 1px solid var(--border);
            border-radius: 999px;
            padding: 7px 16px;
            font-weight: 600;
            font-size: 13px;
            white-space: nowrap;
            background: var(--bg-surface);
            color: var(--text-secondary);
            cursor: pointer;
            transition: all 0.18s ease;
        }
        .cat-tab:hover:not(.active) {
            background: var(--bg-subtle);
            color: var(--text-primary);
        }
        .cat-tab.active {
            background: var(--brand);
            border-color: var(--brand);
            color: #ffffff;
        }

        /* CATEGORY SECTION */
        .menu-section {
            margin-bottom: 26px;
        }
        .section-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 1px solid var(--border);
        }
        .section-head h2 {
            font-size: 16px;
            font-weight: 800;
            color: var(--text-primary);
            margin: 0;
        }
        .section-count {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
        }

        /* FOOD CARD */
        .food-card {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: var(--shadow-xs);
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.22s ease, border-color 0.2s ease;
        }
        .food-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-sm);
            border-color: var(--border-strong);
        }
        .food-card.in-cart {
            border-color: var(--brand);
            box-shadow: 0 0 0 1px rgba(190, 30, 36, 0.16), var(--shadow-sm);
        }
        .food-photo-wrap {
            width: 100%;
            aspect-ratio: 4 / 3;
            overflow: hidden;
            background: var(--bg-subtle);
            border-bottom: 1px solid var(--border);
        }
        .food-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.3s ease;
        }
        .food-card:hover .food-photo {
            transform: scale(1.04);
        }
        .menu-item.anim-in {
            animation: fadeSlideUp 0.26s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .menu-item.reveal-pending {
            opacity: 0;
            transform: translateY(16px) scale(0.985);
        }
        .menu-item.reveal-visible {
            opacity: 1;
            transform: translateY(0) scale(1);
            transition: opacity 0.4s cubic-bezier(0.22, 1, 0.36, 1), transform 0.4s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .cat-badge {
            display: inline-block;
            align-self: flex-start;
            border-radius: 999px;
            padding: 3px 9px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 8px;
            border: 1px solid var(--border);
            background: var(--bg-page);
            color: var(--text-secondary);
        }
        .menu-item[data-category="makanan"] .cat-badge {
            background: #fdf0f0;
            border-color: #f2c2c4;
            color: #a61b20;
        }
        .menu-item[data-category="cemilan"] .cat-badge {
            background: #fef7e6;
            border-color: #f5dfb0;
            color: #a16207;
        }
        .menu-item[data-category="minuman"] .cat-badge {
            background: #eef9f4;
            border-color: #c5ead8;
            color: #047857;
        }

        .food-card .card-body {
            padding: 14px;
        }
        .food-name {
            font-weight: 700;
            font-size: 14px;
            color: var(--text-primary);
            line-height: 1.35;
            margin-bottom: 4px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 38px;
        }
        .food-price {
            font-weight: 800;
            font-size: 15px;
            color: var(--brand);
            margin-bottom: 10px;
        }

        /* QTY CONTROLS */
        .qty-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            background: var(--brand-soft);
            border: 1px solid var(--brand-border);
            border-radius: 10px;
            padding: 3px;
        }
        .btn-qty {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            border: none;
            font-weight: 700;
            font-size: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 0.15s;
        }
        .btn-minus {
            background: #ffffff;
            color: var(--brand);
            border: 1px solid var(--brand-border);
        }
        .btn-minus:hover { background: #fde4db; }
        .btn-plus-small {
            background: var(--brand);
            color: #ffffff;
        }
        .btn-plus-small:hover { background: var(--brand-hover); }
        .qty-num {
            font-weight: 800;
            font-size: 14px;
            color: var(--text-primary);
            min-width: 24px;
            text-align: center;
        }
        .btn-add-full {
            width: 100%;
            height: 36px;
            border-radius: 10px;
            border: 1px solid var(--brand-border);
            background: var(--brand-soft);
            color: var(--brand);
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.18s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }
        .btn-add-full:hover {
            background: var(--brand);
            border-color: var(--brand);
            color: #ffffff;
        }
        .btn-add-full:active,
        .btn-qty:active,
        .cat-tab:active,
        .pay-opt:active,
        .btn-checkout:active {
            transform: scale(0.96);
        }
        .qty-pop {
            animation: qtyPop 0.24s cubic-bezier(0.22, 1, 0.36, 1);
        }

        /* EMPTY SEARCH */
        .empty-state {
            display: none;
            text-align: center;
            padding: 40px 20px;
            background: var(--bg-surface);
            border: 1px dashed var(--border-strong);
            border-radius: 16px;
            color: var(--text-muted);
        }
        .empty-state.show { display: block; }

        /* CART FOOTER */
        .cart-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: var(--bg-surface);
            padding: 12px 0;
            border-top: 1px solid var(--border);
            box-shadow: 0 -6px 24px rgba(31, 26, 23, 0.08);
            z-index: 1000;
            transform: translateY(100%);
            transition: transform 0.34s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .cart-footer.show { transform: translateY(0); }
        .cart-summary-btn {
            background: transparent;
            border: none;
            padding: 4px 8px 4px 0;
            text-align: left;
            cursor: pointer;
            border-radius: 10px;
            transition: background-color 0.15s;
        }
        .cart-summary-btn:hover {
            background: var(--bg-page);
        }
        .cart-total-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .cart-detail-pill {
            font-size: 11px;
            font-weight: 700;
            color: var(--brand);
            background: var(--brand-soft);
            padding: 1px 7px;
            border-radius: 999px;
        }
        .cart-total-price {
            font-size: 20px;
            font-weight: 800;
            color: var(--text-primary);
        }
        .btn-checkout {
            background: var(--wa-green);
            border: none;
            border-radius: 12px;
            padding: 12px 22px;
            font-weight: 700;
            font-size: 14px;
            color: #ffffff;
            transition: background-color 0.2s, transform 0.15s;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            position: relative;
            overflow: hidden;
        }
        .cart-footer.show .btn-checkout::after {
            content: '';
            position: absolute;
            top: 0;
            left: -65%;
            width: 45%;
            height: 100%;
            background: linear-gradient(105deg, transparent 20%, rgba(255, 255, 255, 0.26) 50%, transparent 80%);
            transform: skewX(-20deg);
            animation: btnSheen 4.5s ease-in-out infinite;
            pointer-events: none;
        }
        .bag-bounce {
            display: inline-block;
            animation: bagBounce 0.38s cubic-bezier(0.22, 1, 0.36, 1);
        }

        /* FLOATING +1 & BACK TO TOP */
        .float-plus {
            position: fixed;
            pointer-events: none;
            z-index: 1200;
            font-weight: 800;
            font-size: 12px;
            color: #ffffff;
            background: var(--brand);
            padding: 3px 9px;
            border-radius: 999px;
            box-shadow: 0 4px 12px rgba(190, 30, 36, 0.32);
            animation: floatPlusUp 0.65s cubic-bezier(0.22, 1, 0.36, 1) forwards;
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
            box-shadow: var(--shadow-md);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            cursor: pointer;
            z-index: 950;
            opacity: 0;
            transform: translateY(12px) scale(0.88);
            pointer-events: none;
            transition: opacity 0.24s ease, transform 0.24s cubic-bezier(0.22, 1, 0.36, 1), bottom 0.3s ease, background-color 0.18s ease, color 0.18s ease;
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
        body.has-cart .back-top-btn {
            bottom: 88px;
        }
        .btn-checkout:hover {
            background: var(--wa-green-hover);
            transform: translateY(-1px);
            color: #ffffff;
        }

        /* CART MODAL */
        .modal-content {
            border-radius: 18px;
            border: 1px solid var(--border);
            background: var(--bg-surface);
        }
        .modal-header {
            border-bottom: 1px solid var(--border);
            padding: 16px 20px;
        }
        .modal-title {
            font-size: 16px;
            font-weight: 800;
            color: var(--text-primary);
        }
        .modal-body {
            padding: 16px 20px;
            max-height: 58vh;
            overflow-y: auto;
        }
        .cart-item-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid var(--border);
        }
        .cart-item-row:last-child { border-bottom: none; }
        .cart-item-name {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-primary);
        }
        .cart-item-sub {
            font-size: 12px;
            color: var(--text-muted);
        }
        .modal-footer {
            border-top: 1px solid var(--border);
            padding: 14px 20px;
            justify-content: space-between;
        }
        .btn-clear-cart {
            background: var(--danger-soft);
            border: 1px solid var(--danger-border);
            color: var(--danger);
            border-radius: 10px;
            padding: 8px 14px;
            font-size: 13px;
            font-weight: 700;
        }
        .btn-clear-cart:hover {
            background: #fee2e2;
            color: var(--danger);
        }

        /* ANIMATIONS */
        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeSlideDown {
            from { opacity: 0; transform: translateY(-6px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes popIn {
            0% { transform: scale(0.8); opacity: 0.4; }
            65% { transform: scale(1.08); opacity: 1; }
            100% { transform: scale(1); }
        }
        @keyframes qtyPop {
            0% { transform: scale(1); }
            45% { transform: scale(1.16); }
            100% { transform: scale(1); }
        }
        @keyframes inputShake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        @keyframes floatPlusUp {
            0% { opacity: 0; transform: translate(-50%, -15%) scale(0.72); }
            25% { opacity: 1; transform: translate(-50%, -65%) scale(1.08); }
            100% { opacity: 0; transform: translate(-50%, -185%) scale(0.95); }
        }
        @keyframes bagBounce {
            0% { transform: scale(1) rotate(0deg); }
            35% { transform: scale(1.25) rotate(-10deg); }
            70% { transform: scale(0.94) rotate(5deg); }
            100% { transform: scale(1) rotate(0deg); }
        }
        @keyframes btnSheen {
            0%, 72% { left: -65%; }
            100% { left: 135%; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        /* RESPONSIVE */
        @media (max-width: 576px) {
            .brand-mark { width: 38px; height: 38px; border-radius: 10px; }
            .brand-name { font-size: 17px; }
            .loc-badge { padding: 5px 10px; font-size: 11px; }
            .page-title { font-size: 21px; }
            .order-panel { padding: 16px 14px; border-radius: 16px; }
            .menu-toolbar { top: 60px; padding: 10px 12px; }
            .cat-tab { padding: 6px 13px; font-size: 12px; }
            .item-count { padding: 4px 10px; font-size: 11px; }
            .food-card .card-body { padding: 11px 12px 12px; }
            .food-name { font-size: 13px; min-height: 35px; }
            .food-price { font-size: 14px; }
            .cart-summary-btn { min-width: 0; flex: 1; }
            .cart-total-price { font-size: 18px; }
            .btn-checkout { padding: 10px 14px; font-size: 13px; flex-shrink: 0; white-space: nowrap; }
            .modal-footer { gap: 8px; flex-wrap: nowrap; }
            .back-top-btn { right: 14px; bottom: 16px; width: 38px; height: 38px; font-size: 15px; }
            body.has-cart .back-top-btn { bottom: 82px; }
            #cartModal .modal-dialog {
                margin: 0;
                display: flex;
                align-items: flex-end;
                min-height: 100%;
                max-width: 100%;
            }
            #cartModal .modal-content {
                border-radius: 20px 20px 0 0;
                border-bottom: none;
            }
            #cartModal.fade .modal-dialog {
                transform: translateY(36px);
                transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1);
            }
            #cartModal.show .modal-dialog {
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>

<!-- TOAST NOTIFICATIONS -->
@include('partials.toast')

<!-- NAVBAR -->
<nav class="navbar-custom" id="mainNavbar">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="#" class="brand-wrap" onclick="window.scrollTo({ top: 0, behavior: 'smooth' }); return false;">
            <span class="brand-mark"><img src="{{ asset('images/logo-snacker.png') }}" alt="Logo WAROENG SNACKER"></span>
            <div>
                <div class="brand-name">WAROENG SNACKER</div>
                <div class="brand-sub">Pesan Antar Online</div>
            </div>
        </a>
        <span class="loc-badge"><i class="bi bi-geo-alt-fill"></i> Kotabaru Cikampek</span>
    </div>
</nav>

<!-- HEADER -->
<div class="container page-header">
    <h1 class="page-title">Mau makan apa hari ini?</h1>
    <p class="page-subtitle">Pilih menu favoritmu, lengkapi data pengiriman, lalu kirim pesanan via WhatsApp.</p>
    <div class="store-meta">
        <span class="store-pill"><i class="bi bi-clock-fill"></i> Buka Setiap Hari</span>
        <span class="store-pill"><i class="bi bi-bicycle"></i> Siap Antar Area Kotabaru Cikampek</span>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="container">
    <!-- ORDER FORM (TOP) -->
    <div class="order-panel" id="orderFormPanel">
        <div class="panel-title">
            <i class="bi bi-receipt"></i>
            <span>Data Pemesan &amp; Pembayaran</span>
        </div>

        <div class="row g-3">
            <div class="col-12 col-lg-6">
                <div class="mb-3">
                    <label class="form-label" for="nama_cust">Nama Pemesan</label>
                    <input type="text" id="nama_cust" class="form-control form-input" placeholder="Masukkan nama lengkap" autocomplete="off" oninput="clearInputError(this)">
                </div>

                <button type="button" onclick="getLocation(this)" class="btn btn-gps mb-3">
                    <i class="bi bi-crosshair me-1"></i> Gunakan Lokasi GPS Otomatis
                </button>

                <div class="mb-3">
                    <label class="form-label" for="alamat_cust">Alamat Pengiriman</label>
                    <textarea id="alamat_cust" class="form-control form-input" placeholder="Alamat lengkap + patokan agar kurir mudah menemukan lokasi" rows="3" autocomplete="off" oninput="clearInputError(this)"></textarea>
                </div>

                <div>
                    <label class="form-label" for="catatan_cust">Catatan Pesanan (Opsional)</label>
                    <input type="text" id="catatan_cust" class="form-control form-input" placeholder="Misal: Seblak level 3, pisang bakar keju coklat, sambal dipisah" autocomplete="off">
                </div>
            </div>

            <!-- PAYMENT METHOD -->
            <div class="col-12 col-lg-6">
                <div class="pay-section mt-0">
                    <label class="form-label">Metode Pembayaran</label>
                    <div class="pay-options">
                        <div class="pay-opt" onclick="selectPayment('cod', this)">
                            <div class="check-mark"><i class="bi bi-check"></i></div>
                            <div class="pay-icon"><i class="bi bi-cash-stack"></i></div>
                            <div class="pay-name">COD</div>
                            <div class="pay-desc">Bayar tunai</div>
                        </div>
                        <div class="pay-opt" onclick="selectPayment('transfer', this)">
                            <div class="check-mark"><i class="bi bi-check"></i></div>
                            <div class="pay-icon"><i class="bi bi-bank"></i></div>
                            <div class="pay-name">Transfer</div>
                            <div class="pay-desc">SeaBank</div>
                        </div>
                        <div class="pay-opt" onclick="selectPayment('ewallet', this)">
                            <div class="check-mark"><i class="bi bi-check"></i></div>
                            <div class="pay-icon"><i class="bi bi-phone"></i></div>
                            <div class="pay-name">E-Wallet</div>
                            <div class="pay-desc">GoPay / DANA</div>
                        </div>
                        <div class="pay-opt" onclick="selectPayment('qris', this)">
                            <div class="check-mark"><i class="bi bi-check"></i></div>
                            <div class="pay-icon"><i class="bi bi-qr-code-scan"></i></div>
                            <div class="pay-name">QRIS</div>
                            <div class="pay-desc">Scan QR</div>
                        </div>
                    </div>

                    <!-- Bank Transfer Details -->
                    <div class="bank-details" id="bankDetails">
                        <div class="bank-item">
                            <div class="bank-info">
                                <div class="bank-label">SEABANK</div>
                                <div class="bank-number" id="seabank-num">901100350636</div>
                                <div class="bank-holder">a.n. Herni Yusnita</div>
                            </div>
                            <button type="button" class="btn-copy" onclick="copyNumber('901100350636', this)">Salin</button>
                        </div>
                    </div>

                    <!-- E-Wallet Details -->
                    <div class="bank-details" id="ewalletDetails">
                        <div class="bank-item">
                            <div class="bank-info">
                                <div class="bank-label">GOPAY</div>
                                <div class="bank-number">087741646989</div>
                                <div class="bank-holder">a.n. Herni Yusnita</div>
                            </div>
                            <button type="button" class="btn-copy" onclick="copyNumber('087741646989', this)">Salin</button>
                        </div>
                        <div class="bank-item">
                            <div class="bank-info">
                                <div class="bank-label">DANA</div>
                                <div class="bank-number">087741646989</div>
                                <div class="bank-holder">a.n. Herni Yusnita</div>
                            </div>
                            <button type="button" class="btn-copy" onclick="copyNumber('087741646989', this)">Salin</button>
                        </div>
                    </div>

                    <!-- QRIS Details -->
                    <div class="bank-details" id="qrisDetails">
                        <div class="qris-box">
                            <img src="{{ asset('images/qris-snacker.png') }}" alt="QRIS Snacker" class="qris-img">
                            <div class="qris-meta">Snacker</div>
                            <div class="qris-nmid">NMID: ID1026534147099</div>
                            <a href="{{ asset('images/qris-snacker.png') }}" download="QRIS-Snacker.png" class="btn-qris-dl">
                                <i class="bi bi-download"></i> Download QRIS
                            </a>
                        </div>
                    </div>

                    <div class="pay-note" id="payNote">
                        <i class="bi bi-info-circle me-1"></i>
                        <span id="payNoteText">Pilih metode pembayaran terlebih dahulu.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- STICKY TOOLBAR: SEARCH & TABS -->
    <div class="menu-toolbar">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="search" id="menuSearch" class="search-input" placeholder="Cari menu... (misal: ayam geprek, seblak, jus)" oninput="applyFilters()">
        </div>
        <div class="cat-tabs">
            <div class="cat-tab-list" id="categoryTabs">
                <button type="button" class="cat-tab active" onclick="filterMenu('semua', this)">Semua</button>
                <button type="button" class="cat-tab" onclick="filterMenu('makanan', this)">Makanan</button>
                <button type="button" class="cat-tab" onclick="filterMenu('cemilan', this)">Cemilan</button>
                <button type="button" class="cat-tab" onclick="filterMenu('minuman', this)">Minuman</button>
            </div>
            <span class="item-count" id="visibleCount">{{ count($dataMenu) }} menu</span>
        </div>
    </div>

    <!-- GROUPED MENU SECTIONS -->
    @php
        $categories = [
            'makanan' => 'Makanan',
            'cemilan' => 'Cemilan',
            'minuman' => 'Minuman',
        ];
    @endphp

    @foreach($categories as $catKey => $catLabel)
        <div class="menu-section" data-section="{{ $catKey }}">
            <div class="section-head">
                <h2>{{ $catLabel }}</h2>
                <span class="section-count" id="section-count-{{ $catKey }}"></span>
            </div>
            <div class="row g-3">
                @foreach($dataMenu as $index => $menu)
                    @if($menu['kategori'] === $catKey)
                    <div class="col-6 col-md-4 col-lg-3 menu-item" data-category="{{ $menu['kategori'] }}" data-name="{{ strtolower($menu['nama']) }}">
                        <div class="food-card h-100" id="card-{{ $index }}">
                            @if(!empty($menu['gambar_url']))
                                <div class="food-photo-wrap">
                                    <img src="{{ $menu['gambar_url'] }}" alt="{{ $menu['nama'] }}" class="food-photo" loading="lazy">
                                </div>
                            @endif
                            <div class="card-body d-flex flex-column">
                                <span class="cat-badge">{{ $menu['kategori'] }}</span>
                                <h3 class="food-name">{{ $menu['nama'] }}</h3>
                                <p class="food-price">Rp {{ number_format($menu['harga'], 0, ',', '.') }}</p>
                                <div class="mt-auto">
                                    <div class="qty-wrap" id="qty-wrap-{{ $index }}" style="display: none;">
                                        <button type="button" class="btn-qty btn-minus" onclick="updateQty('{{ addslashes($menu['nama']) }}', {{ $menu['harga'] }}, -1, {{ $index }})">
                                            <i class="bi bi-dash"></i>
                                        </button>
                                        <span class="qty-num" id="qty-{{ $index }}">0</span>
                                        <button type="button" class="btn-qty btn-plus-small" onclick="updateQty('{{ addslashes($menu['nama']) }}', {{ $menu['harga'] }}, 1, {{ $index }}, this)">
                                            <i class="bi bi-plus"></i>
                                        </button>
                                    </div>
                                    <button type="button" class="btn-add-full" id="btn-add-{{ $index }}" onclick="updateQty('{{ addslashes($menu['nama']) }}', {{ $menu['harga'] }}, 1, {{ $index }}, this)">
                                        <i class="bi bi-plus-lg"></i> Tambah
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                @endforeach
            </div>
        </div>
    @endforeach

    <div class="empty-state mt-3" id="emptyState">
        <i class="bi bi-search fs-3 d-block mb-2"></i>
        Menu yang kamu cari tidak ditemukan.
    </div>
</div>

<!-- BACK TO TOP -->
<button type="button" class="back-top-btn" id="backToTopBtn" onclick="window.scrollTo({ top: 0, behavior: 'smooth' })" aria-label="Kembali ke atas" title="Kembali ke atas">
    <i class="bi bi-arrow-up"></i>
</button>

<!-- CART FOOTER -->
<div class="cart-footer" id="cartBar">
    <div class="container d-flex justify-content-between align-items-center gap-2">
        <button type="button" class="cart-summary-btn" onclick="openCartModal()">
            <div class="cart-total-label">
                <span><i class="bi bi-bag-check-fill me-1" id="cartBagIcon"></i> <span id="totalItem">0</span> item</span>
                <span class="cart-detail-pill">Lihat Detail <i class="bi bi-chevron-up"></i></span>
            </div>
            <div class="cart-total-price" id="totalPrice">Rp 0</div>
        </button>
        <button type="button" onclick="sendWhatsApp()" class="btn-checkout">
            <i class="bi bi-whatsapp" style="font-size: 18px;"></i>
            <span>Pesan via WhatsApp</span>
        </button>
    </div>
</div>

<!-- CART SUMMARY MODAL -->
<div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cartModalLabel">
                    <i class="bi bi-bag-check-fill me-2 text-danger"></i>Ringkasan Pesanan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body" id="cartModalBody"></div>
            <div class="px-3 pb-3 pt-1 border-top d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted" id="modalPayLabel">Pembayaran: Belum dipilih</div>
                    <div class="fw-bold fs-5" id="modalTotalPrice">Rp 0</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-clear-cart" onclick="clearCart()">
                    <i class="bi bi-trash3 me-1"></i> Kosongkan
                </button>
                <button type="button" class="btn-checkout" onclick="sendWhatsApp()">
                    <i class="bi bi-whatsapp"></i>
                    <span>Kirim via WhatsApp</span>
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
let cart = {};
let activeCategory = 'semua';
let selectedPayment = null;
let cartModalInstance = null;
let cardRevealObserver = null;

document.addEventListener('DOMContentLoaded', () => {
    try {
        localStorage.removeItem('snacker_nama');
        localStorage.removeItem('snacker_alamat');
    } catch (e) {}
    document.getElementById('nama_cust').value = '';
    document.getElementById('alamat_cust').value = '';
    document.getElementById('catatan_cust').value = '';
    initScrollUI();
    initCardRevealObserver();
    applyFilters(false, false);
    cartModalInstance = new bootstrap.Modal(document.getElementById('cartModal'));
});

function initScrollUI() {
    const navbar = document.getElementById('mainNavbar');
    const backTopBtn = document.getElementById('backToTopBtn');
    const onScroll = () => {
        const y = window.scrollY || window.pageYOffset || 0;
        if (navbar) navbar.classList.toggle('scrolled', y > 24);
        if (backTopBtn) backTopBtn.classList.toggle('show', y > 360);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
}

function initCardRevealObserver() {
    if (!('IntersectionObserver' in window)) return;
    cardRevealObserver = new IntersectionObserver((entries) => {
        let batchIdx = 0;
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            const el = entry.target;
            el.style.transitionDelay = Math.min(batchIdx * 28, 160) + 'ms';
            el.classList.remove('reveal-pending');
            el.classList.add('reveal-visible');
            cardRevealObserver.unobserve(el);
            batchIdx++;
        });
    }, { threshold: 0.06, rootMargin: '0px 0px -20px 0px' });

    document.querySelectorAll('.menu-item').forEach((item) => {
        item.classList.add('reveal-pending');
        cardRevealObserver.observe(item);
    });
}

function clearInputError(el) {
    if (el && el.value.trim()) el.classList.remove('input-error');
}

function filterMenu(kategori, el) {
    activeCategory = kategori;
    document.querySelectorAll('.cat-tab').forEach(b => b.classList.remove('active'));
    el.classList.add('active');
    applyFilters(true);
}

function replayAnim(el, className) {
    if (!el) return;
    el.classList.remove(className);
    void el.offsetWidth;
    el.classList.add(className);
}

function applyFilters(animate = false, revealAll = true) {
    const query = (document.getElementById('menuSearch').value || '').trim().toLowerCase();
    let totalVisible = 0;

    document.querySelectorAll('.menu-section').forEach((section) => {
        const secCat = section.dataset.section;
        let sectionVisible = 0;

        section.querySelectorAll('.menu-item').forEach((item) => {
            const matchCat = activeCategory === 'semua' || item.dataset.category === activeCategory;
            const matchQuery = !query || (item.dataset.name || '').includes(query);
            const show = matchCat && matchQuery;

            item.style.display = show ? '' : 'none';
            if (show) {
                if (animate || revealAll) {
                    item.classList.remove('reveal-pending');
                    item.classList.add('reveal-visible');
                    item.style.transitionDelay = '';
                }
                if (animate) {
                    item.style.animationDelay = Math.min(totalVisible * 18, 220) + 'ms';
                    replayAnim(item, 'anim-in');
                } else {
                    item.style.animationDelay = '';
                }
                sectionVisible++;
                totalVisible++;
            } else {
                item.style.animationDelay = '';
                item.classList.remove('anim-in');
            }
        });

        section.style.display = sectionVisible > 0 ? '' : 'none';
        const secCountEl = document.getElementById(`section-count-${secCat}`);
        if (secCountEl) secCountEl.textContent = sectionVisible + ' menu';
    });

    document.getElementById('visibleCount').textContent = totalVisible + ' menu';
    document.getElementById('emptyState').classList.toggle('show', totalVisible === 0);
}

function spawnFloatPlus(triggerEl) {
    if (!triggerEl || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const rect = triggerEl.getBoundingClientRect();
    const badge = document.createElement('span');
    badge.className = 'float-plus';
    badge.textContent = '+1';
    badge.style.left = (rect.left + rect.width / 2) + 'px';
    badge.style.top = (rect.top + 4) + 'px';
    document.body.appendChild(badge);
    const cleanup = () => badge.remove();
    badge.addEventListener('animationend', cleanup, { once: true });
    setTimeout(cleanup, 750);
}

function updateQty(nama, harga, delta, id, triggerEl = null) {
    if (!cart[nama]) cart[nama] = { qty: 0, harga: harga, id: id };
    cart[nama].qty += delta;
    if (cart[nama].qty <= 0) delete cart[nama];

    if (delta > 0 && triggerEl) {
        spawnFloatPlus(triggerEl);
    }

    const currentQty = cart[nama] ? cart[nama].qty : 0;
    const cardEl = document.getElementById(`card-${id}`);
    const qtyWrap = document.getElementById(`qty-wrap-${id}`);
    const btnAdd = document.getElementById(`btn-add-${id}`);
    const qtyLabel = document.getElementById(`qty-${id}`);

    if (currentQty > 0) {
        cardEl.classList.add('in-cart');
        qtyWrap.style.display = 'flex';
        btnAdd.style.display = 'none';
        qtyLabel.textContent = currentQty;
        replayAnim(qtyLabel, 'qty-pop');
    } else {
        cardEl.classList.remove('in-cart');
        qtyWrap.style.display = 'none';
        btnAdd.style.display = 'flex';
    }
    renderFooter();
    renderCartModal();
}

function renderFooter() {
    const bar = document.getElementById('cartBar');
    let totalH = 0, totalI = 0;
    for (let key in cart) {
        totalI += cart[key].qty;
        totalH += cart[key].qty * cart[key].harga;
    }
    bar.classList.toggle('show', totalI > 0);
    document.body.classList.toggle('has-cart', totalI > 0);
    const totalItemEl = document.getElementById('totalItem');
    const totalPriceEl = document.getElementById('totalPrice');
    const bagIconEl = document.getElementById('cartBagIcon');
    totalItemEl.textContent = totalI;
    totalPriceEl.textContent = 'Rp ' + totalH.toLocaleString('id-ID');
    if (totalI > 0) {
        replayAnim(totalPriceEl, 'qty-pop');
        replayAnim(bagIconEl, 'bag-bounce');
    }
}

function openCartModal() {
    renderCartModal();
    if (cartModalInstance) cartModalInstance.show();
}

function renderCartModal() {
    const body = document.getElementById('cartModalBody');
    const keys = Object.keys(cart);
    if (!keys.length) {
        body.innerHTML = '<div class="text-center text-muted py-4">Keranjang masih kosong.</div>';
        document.getElementById('modalTotalPrice').textContent = 'Rp 0';
        const modalEl = document.getElementById('cartModal');
        if (cartModalInstance && modalEl.classList.contains('show')) cartModalInstance.hide();
        return;
    }

    let html = '';
    let total = 0;
    keys.forEach((nama) => {
        const item = cart[nama];
        const sub = item.qty * item.harga;
        total += sub;
        const safeName = nama.replace(/\\/g, '\\\\').replace(/'/g, "\\'");
        html += `
            <div class="cart-item-row">
                <div class="flex-grow-1">
                    <div class="cart-item-name">${escapeHtml(nama)}</div>
                    <div class="cart-item-sub">Rp ${item.harga.toLocaleString('id-ID')} &times; ${item.qty} = <strong>Rp ${sub.toLocaleString('id-ID')}</strong></div>
                </div>
                <div class="qty-wrap">
                    <button type="button" class="btn-qty btn-minus" onclick="updateQty('${safeName}', ${item.harga}, -1, ${item.id})">
                        <i class="bi bi-dash"></i>
                    </button>
                    <span class="qty-num">${item.qty}</span>
                    <button type="button" class="btn-qty btn-plus-small" onclick="updateQty('${safeName}', ${item.harga}, 1, ${item.id})">
                        <i class="bi bi-plus"></i>
                    </button>
                </div>
            </div>
        `;
    });

    const payNames = {
        cod: 'Pembayaran: COD (Bayar di Tempat)',
        transfer: 'Pembayaran: Transfer Bank (SeaBank)',
        ewallet: 'Pembayaran: E-Wallet (GoPay / DANA)',
        qris: 'Pembayaran: QRIS Snacker'
    };
    body.innerHTML = html;
    document.getElementById('modalPayLabel').textContent = payNames[selectedPayment] || 'Pembayaran: Belum dipilih';
    document.getElementById('modalTotalPrice').textContent = 'Rp ' + total.toLocaleString('id-ID');
}

function clearCart() {
    for (let key in cart) {
        const id = cart[key].id;
        document.getElementById(`card-${id}`)?.classList.remove('in-cart');
        const qtyWrap = document.getElementById(`qty-wrap-${id}`);
        const btnAdd = document.getElementById(`btn-add-${id}`);
        if (qtyWrap) qtyWrap.style.display = 'none';
        if (btnAdd) btnAdd.style.display = 'flex';
    }
    cart = {};
    renderFooter();
    renderCartModal();
    showToast('Keranjang Dikosongkan', 'Semua item telah dihapus dari pesanan.', 'info', 2500);
}

function escapeHtml(str) {
    return str.replace(/[&<>"']/g, (m) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[m]));
}

function getLocation(btn) {
    const alamatField = document.getElementById('alamat_cust');
    if (!navigator.geolocation) {
        showToast('GPS Tidak Didukung', 'Browser kamu tidak mendukung fitur lokasi GPS.', 'error');
        return;
    }
    const origHTML = btn.innerHTML;
    btn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i> Mengambil lokasi...';
    btn.disabled = true;
    navigator.geolocation.getCurrentPosition(
        (pos) => {
            const lat = pos.coords.latitude, lon = pos.coords.longitude;
            const link = `https://www.google.com/maps?q=${lat},${lon}`;
            const time = new Date().toLocaleTimeString('id-ID');
            alamatField.value = `LINK LOKASI (${time})\n${link}\n\nDetail tambahan:\n`;
            clearInputError(alamatField);
            btn.innerHTML = origHTML; btn.disabled = false;
            showToast('Lokasi Ditemukan', 'Link Google Maps berhasil diisi. Tambahkan patokan jika perlu.', 'success');
        },
        (err) => {
            const msgs = {
                1: 'Izin lokasi ditolak. Aktifkan GPS di pengaturan browser.',
                2: 'Lokasi tidak tersedia. Coba isi alamat secara manual.',
                3: 'Waktu pencarian habis. Coba lagi atau isi alamat manual.'
            };
            showToast('Gagal Mengambil Lokasi', msgs[err.code] || 'Gagal mengambil lokasi GPS.', 'warning');
            btn.innerHTML = origHTML; btn.disabled = false;
        },
        { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
    );
}

function selectPayment(method, el) {
    selectedPayment = method;
    document.querySelectorAll('.pay-opt').forEach(o => o.classList.remove('selected'));
    el.classList.add('selected');

    document.getElementById('bankDetails').classList.remove('show');
    document.getElementById('ewalletDetails').classList.remove('show');
    document.getElementById('qrisDetails').classList.remove('show');

    const noteText = document.getElementById('payNoteText');
    if (method === 'cod') {
        noteText.textContent = 'Pembayaran langsung ke kurir saat pesanan sampai.';
    } else if (method === 'transfer') {
        document.getElementById('bankDetails').classList.add('show');
        noteText.textContent = 'Transfer ke SeaBank sebelum pesanan diantar. Kirim bukti transfer via WhatsApp.';
    } else if (method === 'ewallet') {
        document.getElementById('ewalletDetails').classList.add('show');
        noteText.textContent = 'Transfer ke GoPay / DANA sebelum pesanan diantar. Kirim bukti transfer via WhatsApp.';
    } else if (method === 'qris') {
        document.getElementById('qrisDetails').classList.add('show');
        noteText.textContent = 'Scan atau download QRIS di atas untuk bayar. Kirim bukti pembayaran via WhatsApp.';
    }
}

function markCopied(btn) {
    if (!btn.dataset.origLabel) {
        btn.dataset.origLabel = btn.textContent;
    }
    const channelName = btn.closest('.bank-item')?.querySelector('.bank-label')?.textContent.trim() || '';
    const isEwallet = Boolean(btn.closest('#ewalletDetails'));
    const toastMsg = isEwallet
        ? `Nomor e-wallet ${channelName} siap ditempel.`
        : `Nomor rekening ${channelName} siap ditempel.`;

    btn.textContent = 'Tersalin!';
    btn.classList.add('copied');
    showToast('Nomor Disalin', toastMsg.replace(/\s+/g, ' ').trim(), 'success', 2200);

    if (btn._copyTimer) clearTimeout(btn._copyTimer);
    btn._copyTimer = setTimeout(() => {
        btn.textContent = btn.dataset.origLabel;
        btn.classList.remove('copied');
    }, 2000);
}

function fallbackCopy(num, btn) {
    const ta = document.createElement('textarea');
    ta.value = num;
    document.body.appendChild(ta);
    ta.select();
    document.execCommand('copy');
    document.body.removeChild(ta);
    markCopied(btn);
}

function copyNumber(num, btn) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(num)
            .then(() => markCopied(btn))
            .catch(() => fallbackCopy(num, btn));
        return;
    }
    fallbackCopy(num, btn);
}

function sendWhatsApp() {
    const namaEl = document.getElementById('nama_cust');
    const alamatEl = document.getElementById('alamat_cust');
    const catatanEl = document.getElementById('catatan_cust');
    const n = namaEl.value.trim();
    const a = alamatEl.value.trim();
    const catatan = catatanEl.value.trim();

    if (!n || !a) {
        if (!n) namaEl.classList.add('input-error');
        if (!a) alamatEl.classList.add('input-error');
        const targetEl = !n ? namaEl : alamatEl;
        const missingLabel = !n && !a ? 'nama dan alamat pengiriman' : (!n ? 'nama pemesan' : 'alamat pengiriman');

        if (cartModalInstance) cartModalInstance.hide();
        document.getElementById('orderFormPanel').scrollIntoView({ behavior: 'smooth', block: 'center' });
        setTimeout(() => targetEl.focus(), 350);
        showToast('Data Belum Lengkap', `Yuk isi ${missingLabel} dulu biar pesanan bisa langsung diproses!`, 'warning');
        return;
    }
    if (!Object.keys(cart).length) {
        showToast('Keranjang Kosong', 'Belum ada menu yang dipilih. Pilih minimal 1 menu dulu ya!', 'info');
        return;
    }
    if (!selectedPayment) {
        if (cartModalInstance) cartModalInstance.hide();
        document.querySelector('.pay-section').scrollIntoView({ behavior: 'smooth', block: 'center' });
        showToast('Pilih Metode Pembayaran', 'Pilih metode pembayaran terlebih dahulu (COD, Transfer, E-Wallet, atau QRIS).', 'warning');
        return;
    }

    let list = '', total = 0;
    for (let key in cart) {
        let sub = cart[key].qty * cart[key].harga;
        list += `- ${key} (${cart[key].qty}x) = Rp ${sub.toLocaleString('id-ID')}\n`;
        total += sub;
    }

    const payLabels = {
        'cod': 'Bayar di Tempat (COD)',
        'transfer': 'Transfer Bank (SeaBank - 901100350636)',
        'ewallet': 'E-Wallet (GoPay / DANA - 087741646989)',
        'qris': 'QRIS (Snacker)'
    };
    const payMethod = payLabels[selectedPayment] || 'Belum dipilih';

    const noteLine = catatan || 'Mohon segera diproses, terima kasih!';

    const noWA = '62895622101502';
    const msg = `*ORDER SNACKER - Cikampek*\n\n` +
                `*Nama:* ${n}\n*Alamat:*\n${a}\n\n` +
                `*Pesanan:*\n${list}\n` +
                `*TOTAL BAYAR:* Rp ${total.toLocaleString('id-ID')}\n` +
                `*Pembayaran:* ${payMethod}\n\n` +
                `*Catatan:* ${noteLine}`;

    if (cartModalInstance) cartModalInstance.hide();
    window.open(`https://wa.me/${noWA}?text=${encodeURIComponent(msg)}`);
}
</script>

</body>
</html>
