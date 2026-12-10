<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --bg-dark: #0b1120;
            --bg-card: #111827;
            --accent-primary: #3b82f6;
            --accent-secondary: #8b5cf6;
            --text-muted-custom: #94a3b8;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background-color: var(--bg-dark);
            color: #f8fafc;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            overflow-x: hidden;
        }

        .login-container {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1.15fr 1fr;
        }

        /* Panel Kiri: Showcase Visual Perpustakaan Digital */
        .showcase-panel {
            position: relative;
            padding: 3.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background:
                radial-gradient(circle at 15% 20%, rgba(59, 130, 246, 0.28), transparent 45%),
                radial-gradient(circle at 85% 80%, rgba(139, 92, 246, 0.25), transparent 45%),
                linear-gradient(145deg, #0f172a 0%, #1e1b4b 100%);
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            overflow: hidden;
        }

        .grid-pattern {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 36px 36px;
            pointer-events: none;
        }

        .brand-badge {
            position: relative;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.6rem 1rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(10px);
            width: fit-content;
            font-weight: 600;
            font-size: 0.92rem;
        }

        .brand-badge i {
            color: #60a5fa;
            font-size: 1.15rem;
        }

        .showcase-content {
            position: relative;
            z-index: 2;
            max-width: 520px;
        }

        .showcase-title {
            font-size: clamp(2rem, 3.2vw, 3rem);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.02em;
            margin-bottom: 1rem;
        }

        .gradient-text {
            background: linear-gradient(90deg, #60a5fa, #a78bfa, #38bdf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .showcase-desc {
            color: var(--text-muted-custom);
            font-size: 1rem;
            line-height: 1.65;
            margin-bottom: 2rem;
        }

        .feature-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }

        .feature-item {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 1rem;
            padding: 1rem;
            transition: transform 0.25s ease, border-color 0.25s ease;
        }

        .feature-item:hover {
            transform: translateY(-3px);
            border-color: rgba(96, 165, 250, 0.45);
        }

        .feature-item i {
            font-size: 1.25rem;
            color: #60a5fa;
            display: inline-block;
            margin-bottom: 0.45rem;
        }

        .feature-item h6 {
            margin: 0 0 0.2rem;
            font-size: 0.9rem;
            font-weight: 700;
            color: #f1f5f9;
        }

        .feature-item p {
            margin: 0;
            font-size: 0.78rem;
            color: var(--text-muted-custom);
        }

        .showcase-footer {
            position: relative;
            z-index: 2;
            color: rgba(148, 163, 184, 0.75);
            font-size: 0.85rem;
        }

        /* Panel Kanan: Form Login */
        .form-panel {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2.5rem 1.5rem;
            background: radial-gradient(circle at 80% 15%, rgba(59, 130, 246, 0.12), transparent 40%), var(--bg-dark);
        }

        .auth-box {
            width: 100%;
            max-width: 420px;
            background: rgba(17, 24, 39, 0.85);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 1.5rem;
            padding: 2.25rem;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.45);
            backdrop-filter: blur(16px);
        }

        .auth-header h2 {
            font-weight: 700;
            font-size: 1.65rem;
            margin-bottom: 0.35rem;
        }

        .auth-header p {
            color: var(--text-muted-custom);
            font-size: 0.92rem;
            margin-bottom: 1.75rem;
        }

        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #cbd5e1;
            margin-bottom: 0.45rem;
        }

        .custom-input-group {
            position: relative;
            display: flex;
            align-items: center;
        }

        .custom-input-group .input-icon {
            position: absolute;
            left: 1rem;
            color: #64748b;
            font-size: 1.05rem;
            pointer-events: none;
            transition: color 0.2s ease;
        }

        .custom-input {
            width: 100%;
            background: rgba(15, 23, 42, 0.85);
            border: 1px solid rgba(148, 163, 184, 0.2);
            border-radius: 0.85rem;
            color: #f8fafc;
            padding: 0.8rem 2.75rem 0.8rem 2.75rem;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .custom-input.no-right-icon {
            padding-right: 1rem;
        }

        .custom-input::placeholder {
            color: #64748b;
        }

        .custom-input:focus {
            outline: none;
            border-color: var(--accent-primary);
            background: rgba(15, 23, 42, 1);
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.18);
        }

        .custom-input:focus ~ .input-icon,
        .custom-input-group:focus-within .input-icon {
            color: #60a5fa;
        }

        .toggle-eye-btn {
            position: absolute;
            right: 0.65rem;
            background: transparent;
            border: none;
            color: #94a3b8;
            padding: 0.35rem 0.5rem;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: color 0.2s ease, background 0.2s ease;
        }

        .toggle-eye-btn:hover {
            color: #f8fafc;
            background: rgba(255, 255, 255, 0.06);
        }

        .btn-gradient-login {
            width: 100%;
            border: none;
            border-radius: 0.85rem;
            padding: 0.85rem 1.25rem;
            font-weight: 700;
            font-size: 0.98rem;
            color: #fff;
            background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary));
            box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.45);
            transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
        }

        .btn-gradient-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 30px -5px rgba(139, 92, 246, 0.5);
            filter: brightness(1.06);
        }

        .btn-gradient-login:active {
            transform: translateY(0);
        }

        .alert-custom-error {
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.35);
            color: #fca5a5;
            border-radius: 0.85rem;
            padding: 0.85rem 1rem;
            font-size: 0.86rem;
            margin-bottom: 1.25rem;
        }

        @media (max-width: 991.98px) {
            .login-container {
                grid-template-columns: 1fr;
            }
            .showcase-panel {
                padding: 2rem 1.5rem;
                border-right: none;
                border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            }
            .feature-list {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 575.98px) {
            .feature-list {
                grid-template-columns: 1fr;
            }
            .auth-box {
                padding: 1.6rem;
                border-radius: 1.25rem;
            }
        }
    </style>
</head>
<body>

<div class="login-container">
    <!-- Panel Kiri -->
    <aside class="showcase-panel">
        <div class="grid-pattern"></div>

        <div class="brand-badge">
            <i class="bi bi-journal-bookmark-fill"></i>
            <span>Perpustakaan Digital</span>
        </div>

        <div class="showcase-content my-4">
            <h1 class="showcase-title">
                Jelajahi Ribuan Buku &amp; Referensi <span class="gradient-text">Tanpa Batas</span>
            </h1>
            <p class="showcase-desc">
                Akses koleksi e-book, jurnal, dan manajemen peminjaman dalam satu platform modern yang cepat dan terorganisir.
            </p>

            <div class="feature-list">
                <div class="feature-item">
                    <i class="bi bi-lightning-charge-fill"></i>
                    <h6>Akses Instan</h6>
                    <p>Cari dan baca koleksi digital kapan saja.</p>
                </div>
                <div class="feature-item">
                    <i class="bi bi-collection-fill"></i>
                    <h6>Katalog Terstruktur</h6>
                    <p>Kategori lengkap sesuai kebutuhan belajar.</p>
                </div>
                <div class="feature-item">
                    <i class="bi bi-bookmark-check-fill"></i>
                    <h6>Riwayat Terpantau</h6>
                    <p>Pantau status pinjaman dengan mudah.</p>
                </div>
                <div class="feature-item">
                    <i class="bi bi-shield-lock-fill"></i>
                    <h6>Akun Terlindungi</h6>
                    <p>Masuk aman dengan autentikasi sistem.</p>
                </div>
            </div>
        </div>

        <div class="showcase-footer">
            &copy; {{ date('Y') }} Perpustakaan Digital. Semua hak dilindungi.
        </div>
    </aside>

    <!-- Panel Kanan -->
    <main class="form-panel">
        <div class="auth-box">
            <div class="auth-header">
                <h2>Masuk ke Akun</h2>
                <p>Masukkan email dan password Anda untuk melanjutkan.</p>
            </div>

            @if ($errors->any())
                <div class="alert-custom-error">
                    <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle-fill me-1"></i> Gagal Masuk</div>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Alamat Email</label>
                    <div class="custom-input-group">
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="custom-input no-right-icon @error('email') border-danger @enderror"
                            placeholder="nama@perpustakaan.id"
                            required
                            autofocus
                        >
                        <i class="bi bi-envelope input-icon"></i>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <div class="custom-input-group">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="custom-input @error('password') border-danger @enderror"
                            placeholder="Masukkan password Anda"
                            required
                        >
                        <i class="bi bi-lock input-icon"></i>
                        <button type="button" class="toggle-eye-btn" id="togglePassword" aria-label="Tampilkan atau sembunyikan password">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-gradient-login">
                    <span>Masuk Sekarang</span>
                    <i class="bi bi-arrow-right-short fs-5 align-middle ms-1"></i>
                </button>
            </form>
        </div>
    </main>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        toggleBtn.addEventListener('click', function () {
            const isHidden = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isHidden ? 'text' : 'password');
            eyeIcon.classList.toggle('bi-eye', !isHidden);
            eyeIcon.classList.toggle('bi-eye-slash', isHidden);
        });
    });
</script>
</body>
</html>