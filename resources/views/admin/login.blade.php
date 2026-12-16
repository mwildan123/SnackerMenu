<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - SNACKER</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='16' fill='%23d94e28'/%3E%3Ctext x='50%25' y='54%25' dominant-baseline='middle' text-anchor='middle' font-family='Arial, sans-serif' font-weight='800' font-size='34' fill='%23ffffff'%3ES%3C/text%3E%3C/svg%3E">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --bg-page: #f7f4ef;
            --bg-surface: #ffffff;
            --bg-subtle: #f1ece4;
            --border: #e6dfd5;
            --text-primary: #1f1a17;
            --text-secondary: #5e544b;
            --text-muted: #8c8177;
            --brand: #d94e28;
            --brand-hover: #bf411e;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background:
                radial-gradient(circle at 18% 15%, rgba(217, 78, 40, 0.08), transparent 45%),
                radial-gradient(circle at 85% 85%, rgba(217, 119, 6, 0.07), transparent 45%),
                var(--bg-page);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }
        body::before,
        body::after {
            content: '';
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
        }
        body::before {
            width: 340px;
            height: 340px;
            top: -90px;
            left: -80px;
            background: radial-gradient(circle, rgba(217, 78, 40, 0.14), transparent 68%);
            animation: floatBlob 8s ease-in-out infinite alternate;
        }
        body::after {
            width: 380px;
            height: 380px;
            bottom: -110px;
            right: -90px;
            background: radial-gradient(circle, rgba(245, 158, 11, 0.14), transparent 68%);
            animation: floatBlob 10s ease-in-out infinite alternate-reverse;
        }
        .login-card {
            width: 100%;
            max-width: 410px;
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: 22px;
            padding: 28px 26px;
            box-shadow: 0 14px 34px rgba(31, 26, 23, 0.09);
            position: relative;
            z-index: 1;
            overflow: hidden;
            animation: cardEnter 0.36s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #d94e28, #f59e0b, #d94e28);
            background-size: 200% 100%;
            animation: gradientShift 4s ease infinite;
        }
        .login-card.has-error {
            animation: cardEnter 0.3s ease, shakeCard 0.36s ease 0.12s;
        }
        .brand-head {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }
        .brand-mark {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, #d94e28, #ea6a38);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            box-shadow: 0 6px 16px rgba(217, 78, 40, 0.25);
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .login-card:hover .brand-mark {
            transform: rotate(-6deg) scale(1.05);
        }
        .brand-title {
            font-weight: 800;
            font-size: 20px;
            line-height: 1.15;
        }
        .brand-sub {
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 600;
        }
        .form-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-secondary);
            margin-bottom: 6px;
        }
        .form-control {
            background: var(--bg-page);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 10px 14px;
            font-size: 14px;
            color: var(--text-primary);
        }
        .form-control:focus {
            background: var(--bg-surface);
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(217, 78, 40, 0.12);
        }
        .pass-wrap {
            position: relative;
        }
        .pass-wrap .form-control {
            padding-right: 42px;
        }
        .btn-eye {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: var(--text-muted);
            padding: 4px 8px;
            cursor: pointer;
        }
        .btn-eye:hover { color: var(--text-primary); }
        .btn-login {
            width: 100%;
            background: var(--brand);
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 700;
            font-size: 14px;
            color: #ffffff;
            transition: background-color 0.18s, transform 0.15s, box-shadow 0.18s;
        }
        .btn-login:hover {
            background: var(--brand-hover);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(217, 78, 40, 0.24);
        }
        .btn-login:active {
            transform: scale(0.97);
        }
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 18px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-secondary);
            text-decoration: none;
            transition: color 0.15s, transform 0.15s;
        }
        .back-link:hover {
            color: var(--brand);
            transform: translateX(-2px);
        }
        @keyframes cardEnter {
            from { opacity: 0; transform: translateY(14px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes floatBlob {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(22px, 18px) scale(1.08); }
        }
        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        @keyframes shakeCard {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-6px); }
            75% { transform: translateX(6px); }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body>
    @include('partials.toast')

    <div class="login-card {{ $errors->any() ? 'has-error' : '' }}">
        <div class="brand-head">
            <span class="brand-mark"><i class="bi bi-shield-lock-fill"></i></span>
            <div>
                <div class="brand-title">Admin SNACKER</div>
                <div class="brand-sub">Masuk untuk kelola daftar menu</div>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label" for="username">Username</label>
                <input type="text" id="username" name="username" class="form-control" value="{{ old('username') }}" placeholder="Masukkan username admin" required autofocus>
            </div>

            <div class="mb-4">
                <label class="form-label" for="password">Password</label>
                <div class="pass-wrap">
                    <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
                    <button type="button" class="btn-eye" onclick="togglePass()" aria-label="Lihat password">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-login">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Admin
            </button>
        </form>

        <div class="text-center">
            <a href="{{ route('menu.index') }}" class="back-link">
                <i class="bi bi-arrow-left"></i> Kembali ke Menu Pembeli
            </a>
        </div>
    </div>

    <script>
        function togglePass() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eyeIcon');
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            icon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
        }

        @if(session('success'))
            showToast('Berhasil Keluar', @json(session('success')), 'success', 3200);
        @endif

        @if($errors->any())
            showToast('Login Gagal', @json($errors->first()), 'error', 4500);
        @endif
    </script>
</body>
</html>
