<?php
// login.php - Halaman Login Apotek Sehat Mandiri
require_once 'includes/session.php';

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Apotek Sehat Mandiri</title>
    <meta name="description" content="Halaman login sistem manajemen stok obat Apotek Sehat Mandiri">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* ===== RESET & BASE ===== */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #233548;
            font-family: 'Plus Jakarta Sans', Arial, sans-serif;
            background:
                radial-gradient(ellipse at 18% 82%, rgba(15, 159, 154, .18) 0%, transparent 52%),
                radial-gradient(ellipse at 78% 14%, rgba(37, 99, 235, .12) 0%, transparent 46%),
                radial-gradient(ellipse at 62% 88%, rgba(249, 115, 22, .08) 0%, transparent 40%),
                linear-gradient(180deg, #f9fffd 0%, #eef7f5 42%, #f6f8fc 100%);
            overflow: hidden;
        }

        /* ===== ANIMATED BG PARTICLES ===== */
        .bg-particles {
            position: fixed;
            inset: 0;
            z-index: 0;
            overflow: hidden;
            pointer-events: none;
        }

        .bg-particles span {
            position: absolute;
            display: block;
            border-radius: 50%;
            opacity: 0;
            animation: floatUp linear infinite;
        }

        .bg-particles span:nth-child(1) {
            width: 80px; height: 80px;
            left: 10%; bottom: -80px;
            background: rgba(15, 159, 154, .08);
            animation-duration: 18s; animation-delay: 0s;
        }
        .bg-particles span:nth-child(2) {
            width: 50px; height: 50px;
            left: 30%; bottom: -50px;
            background: rgba(37, 99, 235, .07);
            animation-duration: 14s; animation-delay: 2s;
        }
        .bg-particles span:nth-child(3) {
            width: 120px; height: 120px;
            left: 60%; bottom: -120px;
            background: rgba(249, 115, 22, .06);
            animation-duration: 22s; animation-delay: 4s;
        }
        .bg-particles span:nth-child(4) {
            width: 40px; height: 40px;
            left: 80%; bottom: -40px;
            background: rgba(15, 159, 154, .09);
            animation-duration: 16s; animation-delay: 1s;
        }
        .bg-particles span:nth-child(5) {
            width: 65px; height: 65px;
            left: 48%; bottom: -65px;
            background: rgba(37, 99, 235, .06);
            animation-duration: 20s; animation-delay: 6s;
        }
        .bg-particles span:nth-child(6) {
            width: 90px; height: 90px;
            left: 88%; bottom: -90px;
            background: rgba(15, 159, 154, .05);
            animation-duration: 24s; animation-delay: 3s;
        }

        @keyframes floatUp {
            0%   { transform: translateY(0) rotate(0deg) scale(1); opacity: 0; }
            10%  { opacity: 1; }
            90%  { opacity: 1; }
            100% { transform: translateY(-110vh) rotate(720deg) scale(.4); opacity: 0; }
        }

        /* ===== LOGIN CONTAINER ===== */
        .login-container {
            position: relative;
            z-index: 1;
            display: flex;
            width: min(980px, calc(100% - 32px));
            min-height: 580px;
            border-radius: 24px;
            overflow: hidden;
            background: rgba(255, 255, 255, .94);
            border: 1px solid rgba(220, 233, 230, .9);
            box-shadow:
                0 32px 80px rgba(15, 36, 52, .14),
                0 6px 20px rgba(15, 36, 52, .06);
            animation: containerIn .7s cubic-bezier(.22, 1, .36, 1) both;
        }

        @keyframes containerIn {
            from { opacity: 0; transform: translateY(30px) scale(.97); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* ===== LEFT HERO PANEL ===== */
        .login-hero {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            width: 46%;
            padding: 40px 36px;
            color: #fff;
            background:
                linear-gradient(135deg, rgba(255, 255, 255, .13), rgba(255, 255, 255, 0) 46%),
                linear-gradient(135deg, #0f766e 0%, #164e63 58%, #f97316 130%);
            overflow: hidden;
        }

        .login-hero::after {
            content: "";
            position: absolute;
            inset: auto -14% -62% 38%;
            height: 230px;
            background: repeating-linear-gradient(135deg, rgba(255, 255, 255, .18) 0 1px, transparent 1px 16px);
            transform: rotate(-8deg);
            pointer-events: none;
        }

        .hero-top { position: relative; z-index: 1; }

        .hero-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 48px;
        }

        .hero-brand-mark {
            display: grid;
            place-items: center;
            width: 46px;
            height: 46px;
            border-radius: 12px;
            color: #073b3a;
            background: linear-gradient(135deg, #c6fff8, #7dd3fc 62%, #fed7aa);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, .7), 0 12px 24px rgba(5, 150, 145, .25);
            font-size: .9rem;
            font-weight: 800;
        }

        .hero-brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.15;
        }

        .hero-brand-text strong {
            font-size: 1rem;
            font-weight: 800;
            color: #fff;
        }

        .hero-brand-text small {
            margin-top: 3px;
            color: #bff7ee;
            font-size: .72rem;
            font-weight: 600;
        }

        .hero-kicker-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 18px;
            padding: 7px 14px;
            border: 1px solid rgba(255, 255, 255, .26);
            border-radius: 999px;
            color: #cffafe;
            background: rgba(255, 255, 255, .12);
            font-size: .73rem;
            font-weight: 800;
            letter-spacing: .02em;
        }

        .hero-kicker-tag .dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            background: #4ade80;
            box-shadow: 0 0 8px rgba(74, 222, 128, .5);
            animation: pulse-dot 2s ease-in-out infinite;
        }

        @keyframes pulse-dot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50%      { opacity: .6; transform: scale(.8); }
        }

        .hero-heading {
            font-size: clamp(1.8rem, 3.2vw, 2.6rem);
            font-weight: 800;
            line-height: 1.08;
            color: #fff;
            position: relative;
            z-index: 1;
        }

        .hero-desc {
            margin-top: 16px;
            color: rgba(255, 255, 255, .78);
            font-size: .92rem;
            line-height: 1.65;
            max-width: 340px;
            position: relative;
            z-index: 1;
        }

        .hero-bottom {
            position: relative;
            z-index: 1;
        }

        .hero-stats {
            display: flex;
            gap: 22px;
        }

        .hero-stat {
            padding: 14px 18px;
            border: 1px solid rgba(255, 255, 255, .18);
            border-radius: 12px;
            background: rgba(11, 35, 48, .28);
            backdrop-filter: blur(12px);
        }

        .hero-stat-value {
            display: block;
            font-size: 1.4rem;
            font-weight: 800;
            color: #fff;
        }

        .hero-stat-label {
            display: block;
            margin-top: 4px;
            color: #bff7ee;
            font-size: .7rem;
            font-weight: 700;
        }

        /* ===== RIGHT FORM PANEL ===== */
        .login-form-panel {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            flex: 1;
            padding: 48px 42px;
        }

        .form-wrapper {
            width: 100%;
            max-width: 370px;
            animation: formIn .6s cubic-bezier(.22, 1, .36, 1) .2s both;
        }

        @keyframes formIn {
            from { opacity: 0; transform: translateX(20px); }
            to   { opacity: 1; transform: translateX(0); }
        }

        .form-header {
            margin-bottom: 32px;
        }

        .form-greeting {
            color: #0f9f9a;
            font-size: .78rem;
            font-weight: 800;
            letter-spacing: .06em;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .form-title {
            color: #102033;
            font-size: 1.65rem;
            font-weight: 800;
            line-height: 1.15;
        }

        .form-subtitle {
            margin-top: 8px;
            color: #6a7b8d;
            font-size: .88rem;
            font-weight: 500;
            line-height: 1.5;
        }

        /* ===== FORM FIELDS ===== */
        .field-group {
            margin-bottom: 20px;
        }

        .field-group label {
            display: block;
            margin-bottom: 8px;
            color: #2d4354;
            font-size: .84rem;
            font-weight: 800;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper .icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            align-items: center;
            justify-content: center;
            width: 22px;
            height: 22px;
            border-radius: 6px;
            color: #0f766e;
            background: rgba(15, 159, 154, .1);
            font-size: .62rem;
            font-weight: 800;
            pointer-events: none;
            transition: background .2s ease;
        }

        .input-wrapper input {
            width: 100%;
            min-height: 48px;
            padding: 12px 14px 12px 48px;
            color: #233548;
            background: #fbfffd;
            border: 1.5px solid #d7e5e2;
            border-radius: 10px;
            font-family: inherit;
            font-size: .92rem;
            outline: none;
            transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
        }

        .input-wrapper input:focus {
            background: #fff;
            border-color: #0f9f9a;
            box-shadow: 0 0 0 4px rgba(15, 159, 154, .13);
        }

        .input-wrapper input:focus ~ .icon {
            background: rgba(15, 159, 154, .18);
        }

        .input-wrapper input::placeholder {
            color: #a1b5c2;
            font-weight: 500;
        }

        /* ===== PASSWORD TOGGLE ===== */
        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 8px;
            background: transparent;
            color: #6a7b8d;
            cursor: pointer;
            font-size: .72rem;
            font-weight: 800;
            transition: background .2s, color .2s;
        }

        .toggle-password:hover {
            background: rgba(15, 159, 154, .1);
            color: #0f766e;
        }

        /* ===== REMEMBER & FORGOT ===== */
        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 26px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-size: .82rem;
            font-weight: 600;
            color: #405467;
        }

        .remember-me input[type="checkbox"] {
            appearance: none;
            width: 18px;
            height: 18px;
            border: 2px solid #c5d6d3;
            border-radius: 5px;
            cursor: pointer;
            transition: border-color .2s, background .2s;
            position: relative;
        }

        .remember-me input[type="checkbox"]:checked {
            background: linear-gradient(135deg, #0f9f9a, #2563eb);
            border-color: #0f9f9a;
        }

        .remember-me input[type="checkbox"]:checked::after {
            content: "✓";
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            color: #fff;
            font-size: .68rem;
            font-weight: 800;
        }

        /* ===== SUBMIT BUTTON ===== */
        .btn-login {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            min-height: 50px;
            padding: 14px 20px;
            border: none;
            border-radius: 12px;
            color: #fff;
            cursor: pointer;
            font-family: inherit;
            font-size: .95rem;
            font-weight: 800;
            letter-spacing: .01em;
            background:
                linear-gradient(135deg, #0f766e 0%, #164e63 58%, #f97316 180%);
            box-shadow:
                0 14px 36px rgba(15, 118, 110, .25),
                inset 0 1px 0 rgba(255, 255, 255, .15);
            transition: transform .2s ease, box-shadow .2s ease, filter .2s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-login::before {
            content: "";
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,.18), transparent);
            transition: left .5s ease;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow:
                0 18px 46px rgba(15, 118, 110, .3),
                inset 0 1px 0 rgba(255, 255, 255, .15);
            filter: saturate(1.08);
        }

        .btn-login:hover::before {
            left: 100%;
        }

        .btn-login:active {
            transform: translateY(0) scale(.98);
        }

        .btn-login .arrow {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 22px;
            height: 22px;
            border-radius: 6px;
            background: rgba(255, 255, 255, .18);
            font-size: .72rem;
            transition: transform .2s ease;
        }

        .btn-login:hover .arrow {
            transform: translateX(3px);
        }

        /* ===== ERROR ALERT ===== */
        .login-error {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            padding: 13px 16px;
            border-radius: 10px;
            color: #9f1239;
            background: #ffe4e6;
            border: 1px solid #fecdd3;
            font-size: .84rem;
            font-weight: 700;
            animation: shakeIn .4s ease;
        }

        .login-error .err-icon {
            display: grid;
            place-items: center;
            flex-shrink: 0;
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: rgba(225, 29, 72, .12);
            font-size: .72rem;
            font-weight: 800;
        }

        @keyframes shakeIn {
            0%   { transform: translateX(-10px); opacity: 0; }
            30%  { transform: translateX(6px); }
            60%  { transform: translateX(-3px); }
            100% { transform: translateX(0); opacity: 1; }
        }

        /* ===== FOOTER TEXT ===== */
        .login-footer {
            margin-top: 32px;
            text-align: center;
            color: #89a4af;
            font-size: .76rem;
            font-weight: 600;
        }

        .login-footer strong {
            color: #0f766e;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            body { padding: 16px; }

            .login-container {
                flex-direction: column;
                min-height: auto;
                border-radius: 20px;
            }

            .login-hero {
                width: 100%;
                padding: 30px 28px 26px;
                min-height: auto;
            }

            .hero-heading { font-size: 1.6rem; }
            .hero-desc { display: none; }
            .hero-stats { display: none; }
            .hero-brand { margin-bottom: 22px; }

            .login-form-panel {
                padding: 32px 24px;
            }

            .form-title { font-size: 1.35rem; }
        }

        @media (max-width: 480px) {
            .login-hero { padding: 24px 20px 22px; }
            .login-form-panel { padding: 28px 20px; }
            .form-options { flex-direction: column; gap: 12px; align-items: flex-start; }
        }

        /* ===== LOADING STATE ===== */
        .btn-login.loading {
            pointer-events: none;
            opacity: .85;
        }

        .btn-login.loading::after {
            content: "";
            width: 18px; height: 18px;
            border: 2.5px solid rgba(255,255,255,.3);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin .6s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <!-- Animated Background Particles -->
    <div class="bg-particles">
        <span></span><span></span><span></span>
        <span></span><span></span><span></span>
    </div>

    <div class="login-container">
        <!-- Left Hero Panel -->
        <div class="login-hero">
            <div class="hero-top">
                <div class="hero-brand">
                    <div class="hero-brand-mark">AS</div>
                    <div class="hero-brand-text">
                        <strong>Apotek Sehat Mandiri</strong>
                        <small>Manajemen Stok Obat</small>
                    </div>
                </div>
                <div class="hero-kicker-tag">
                    <span class="dot"></span>
                    Sistem Aktif &bull; v2.0
                </div>
                <h1 class="hero-heading">Kelola Stok Obat dengan Mudah & Akurat</h1>
                <p class="hero-desc">
                    Pantau persediaan, catat transaksi pembelian & penjualan, serta dapatkan notifikasi stok menipis secara real-time.
                </p>
            </div>
            <div class="hero-bottom">
                <div class="hero-stats">
                    <div class="hero-stat">
                        <span class="hero-stat-value">24/7</span>
                        <span class="hero-stat-label">Monitoring</span>
                    </div>
                    <div class="hero-stat">
                        <span class="hero-stat-value">100%</span>
                        <span class="hero-stat-label">Aman</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Form Panel -->
        <div class="login-form-panel">
            <div class="form-wrapper">
                <div class="form-header">
                    <div class="form-greeting">SELAMAT DATANG</div>
                    <h2 class="form-title">Masuk ke Akun Anda</h2>
                    <p class="form-subtitle">Silakan masukkan username dan password untuk mengakses sistem.</p>
                </div>

                <?php if ($error): ?>
                <div class="login-error" id="login-error">
                    <span class="err-icon">✕</span>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
                <?php endif; ?>

                <form action="proses_login.php" method="POST" id="loginForm">
                    <div class="field-group">
                        <label for="username">Username</label>
                        <div class="input-wrapper">
                            <input
                                type="text"
                                id="username"
                                name="username"
                                placeholder="Masukkan username Anda"
                                autocomplete="username"
                                required
                                autofocus
                            >
                            <span class="icon">U</span>
                        </div>
                    </div>

                    <div class="field-group">
                        <label for="password">Password</label>
                        <div class="input-wrapper">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Masukkan password Anda"
                                autocomplete="current-password"
                                required
                            >
                            <span class="icon">P</span>
                            <button type="button" class="toggle-password" id="togglePassword" aria-label="Tampilkan password">
                                👁
                            </button>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="remember-me">
                            <input type="checkbox" name="remember" id="remember">
                            Ingat saya
                        </label>
                    </div>

                    <button type="submit" class="btn-login" id="btnLogin">
                        <span>Masuk ke Dashboard</span>
                        <span class="arrow">→</span>
                    </button>
                </form>

                <div class="login-footer">
                    &copy; 2026 <strong>Apotek Sehat Mandiri</strong><br>
                    Kelompok 7 &bull; Pemrograman Web &bull; Universitas Indo Global Mandiri
                </div>
            </div>
        </div>
    </div>

    <script>
    // Toggle Password Visibility
    const toggleBtn = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    toggleBtn.addEventListener('click', () => {
        const isPassword = passwordInput.type === 'password';
        passwordInput.type = isPassword ? 'text' : 'password';
        toggleBtn.textContent = isPassword ? '🔒' : '👁';
    });

    // Loading state on submit
    const form = document.getElementById('loginForm');
    const btnLogin = document.getElementById('btnLogin');

    form.addEventListener('submit', () => {
        btnLogin.classList.add('loading');
        btnLogin.querySelector('span:first-child').textContent = 'Memverifikasi...';
        btnLogin.querySelector('.arrow').style.display = 'none';
    });

    // Auto-hide error after 5 seconds
    const errorEl = document.getElementById('login-error');
    if (errorEl) {
        setTimeout(() => {
            errorEl.style.transition = 'opacity .4s ease, transform .4s ease';
            errorEl.style.opacity = '0';
            errorEl.style.transform = 'translateY(-8px)';
            setTimeout(() => errorEl.remove(), 400);
        }, 5000);
    }
    </script>
</body>
</html>
