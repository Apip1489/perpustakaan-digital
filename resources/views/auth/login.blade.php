<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Perpustakaan Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --paper-bg: #f6f3ec;
            --paper-elevated: #fffdf9;
            --ink-primary: #1b2420;
            --ink-secondary: #58635d;
            --ink-muted: #7c8781;
            --border-warm: #e2dbd0;
            --brand-primary: #b84a27;       /* Terracotta / bata hangat */
            --brand-primary-hover: #9c3c1e;
            --brand-accent: #1f4e46;        /* Hijau pinus gelap */
            --brand-accent-soft: #e6efe9;
            --danger-bg: #fdf0ed;
            --danger-border: #e5a99c;
            --danger-text: #992915;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background-color: var(--paper-bg);
            color: var(--ink-primary);
            font-family: "Plus Jakarta Sans", system-ui, -apple-system, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .login-layout {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1.05fr 1fr;
        }

        /* Kolom Kiri: Editorial / Ruang Baca */
        .editorial-side {
            background-color: var(--brand-accent);
            color: #f4f1ea;
            padding: 3rem 3.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
        }

        .brand-mark {
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            font-weight: 700;
            font-size: 0.95rem;
            letter-spacing: 0.01em;
            color: #f4f1ea;
            text-decoration: none;
        }

        .brand-mark-box {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background-color: var(--brand-primary);
            color: #fff;
            display: grid;
            place-items: center;
            font-size: 1.05rem;
        }

        .editorial-body {
            max-width: 460px;
            margin: 2.5rem 0;
        }

        .editorial-kicker {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #d9b89c;
            margin-bottom: 0.85rem;
        }

        .editorial-title {
            font-family: "Fraunces", Georgia, serif;
            font-size: clamp(2rem, 3.1vw, 2.85rem);
            font-weight: 700;
            line-height: 1.15;
            letter-spacing: -0.02em;
            margin-bottom: 1.15rem;
            color: #fffdf9;
        }

        .editorial-copy {
            color: #d3ddd8;
            font-size: 0.98rem;
            line-height: 1.7;
            margin-bottom: 2rem;
        }

        .shelf-highlights {
            list-style: none;
            padding: 0;
            margin: 0;
            border-top: 1px solid rgba(255, 255, 255, 0.14);
        }

        .shelf-highlights li {
            display: flex;
            align-items: baseline;
            gap: 0.85rem;
            padding: 0.9rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.14);
            font-size: 0.9rem;
            color: #edf2ef;
        }

        .shelf-highlights .num {
            font-family: "Fraunces", Georgia, serif;
            font-weight: 700;
            color: #e89b7e;
            font-size: 1rem;
        }

        .editorial-foot {
            font-size: 0.82rem;
            color: #a8b9b0;
        }

        /* Kolom Kanan: Form Masuk */
        .form-side {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2.5rem 1.5rem;
            background-color: var(--paper-bg);
        }

        .form-card {
            width: 100%;
            max-width: 410px;
            background-color: var(--paper-elevated);
            border: 1px solid var(--border-warm);
            border-radius: 16px;
            padding: 2.25rem;
            box-shadow: 0 12px 28px -12px rgba(27, 36, 32, 0.12);
        }

        .form-title {
            font-family: "Fraunces", Georgia, serif;
            font-size: 1.65rem;
            font-weight: 700;
            color: var(--ink-primary);
            margin-bottom: 0.3rem;
        }

        .form-subtitle {
            color: var(--ink-secondary);
            font-size: 0.9rem;
            margin-bottom: 1.6rem;
        }

        .field-label {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--ink-primary);
            margin-bottom: 0.4rem;
        }

        .field-wrap {
            position: relative;
        }

        .field-input {
            width: 100%;
            height: 46px;
            padding: 0 2.75rem 0 0.95rem;
            font-size: 0.94rem;
            color: var(--ink-primary);
            background-color: #ffffff;
            border: 1.5px solid var(--border-warm);
            border-radius: 10px;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .field-input.no-toggle {
            padding-right: 0.95rem;
        }

        .field-input::placeholder {
            color: #9ca6a0;
        }

        .field-input:focus {
            outline: none;
            border-color: var(--brand-accent);
            box-shadow: 0 0 0 3px rgba(31, 78, 70, 0.12);
        }

        .field-input.is-invalid-custom {
            border-color: var(--danger-text);
        }

        .btn-eye {
            position: absolute;
            top: 50%;
            right: 0.45rem;
            transform: translateY(-50%);
            width: 34px;
            height: 34px;
            border: none;
            border-radius: 7px;
            background: transparent;
            color: var(--ink-secondary);
            display: grid;
            place-items: center;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .btn-eye:hover {
            background-color: var(--paper-bg);
            color: var(--ink-primary);
        }

        .form-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 1.4rem;
            font-size: 0.84rem;
        }

        .check-label {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            color: var(--ink-secondary);
            cursor: pointer;
            user-select: none;
        }

        .check-label input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--brand-primary);
            cursor: pointer;
        }

        .btn-submit-main {
            width: 100%;
            height: 48px;
            border: none;
            border-radius: 10px;
            background-color: var(--brand-primary);
            color: #ffffff;
            font-weight: 700;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            cursor: pointer;
            box-shadow: 0 3px 0 #7e2e15;
            transition: background-color 0.15s ease, transform 0.1s ease, box-shadow 0.1s ease;
        }

        .btn-submit-main:hover {
            background-color: var(--brand-primary-hover);
        }

        .btn-submit-main:active {
            transform: translateY(2px);
            box-shadow: 0 1px 0 #7e2e15;
        }

        .btn-secondary-ghost {
            margin-top: 0.75rem;
            width: 100%;
            height: 42px;
            border: 1.5px solid var(--border-warm);
            border-radius: 10px;
            background-color: transparent;
            color: var(--ink-secondary);
            font-weight: 600;
            font-size: 0.86rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            cursor: pointer;
            transition: border-color 0.15s ease, color 0.15s ease, background-color 0.15s ease;
        }

        .btn-secondary-ghost:hover {
            border-color: var(--ink-secondary);
            color: var(--ink-primary);
            background-color: var(--paper-bg);
        }

        .error-box {
            background-color: var(--danger-bg);
            border: 1px solid var(--danger-border);
            color: var(--danger-text);
            border-radius: 10px;
            padding: 0.75rem 0.9rem;
            font-size: 0.84rem;
            margin-bottom: 1.25rem;
        }

        .card-note {
            margin-top: 1.5rem;
            padding-top: 1.1rem;
            border-top: 1px solid var(--border-warm);
            font-size: 0.8rem;
            color: var(--ink-muted);
            text-align: center;
        }

        @media (max-width: 991.98px) {
            .login-layout {
                grid-template-columns: 1fr;
            }
            .editorial-side {
                padding: 2rem 1.5rem;
            }
            .editorial-body {
                margin: 1.5rem 0;
            }
        }

        @media (max-width: 575.98px) {
            .form-card {
                padding: 1.65rem 1.35rem;
                border-radius: 14px;
            }
        }
    </style>
</head>
<body>

<div class="login-layout">
    <aside class="editorial-side">
        <a href="/" class="brand-mark">
            <span class="brand-mark-box"><i class="bi bi-book"></i></span>
            <span>Perpustakaan Digital</span>
        </a>

        <div class="editorial-body">
            <span class="editorial-kicker">Portal Anggota &amp; Pustakawan</span>
            <h1 class="editorial-title">Satu tempat untuk membaca dan mengelola koleksi.</h1>
            <p class="editorial-copy">
                Masuk dengan akun terdaftar untuk memeriksa daftar pinjaman aktif, mencari buku referensi, dan melanjutkan bacaan Anda.
            </p>

            <ul class="shelf-highlights">
                <li>
                    <span class="num">01</span>
                    <span>Katalog buku &amp; e-book tersusun per subjek dan tahun terbit.</span>
                </li>
                <li>
                    <span class="num">02</span>
                    <span>Pengingat jatuh tempo dan status peminjaman tampil jelas.</span>
                </li>
                <li>
                    <span class="num">03</span>
                    <span>Akses cepat dari desktop maupun perangkat mobile.</span>
                </li>
            </ul>
        </div>

        <div class="editorial-foot">
            &copy; {{ date('Y') }} Perpustakaan Digital
        </div>
    </aside>

    <main class="form-side">
        <div class="form-card">
            <h2 class="form-title">Masuk</h2>
            <p class="form-subtitle">Gunakan email dan password akun perpustakaan Anda.</p>

            @if ($errors->any())
                <div class="error-box" role="alert">
                    <div class="fw-bold mb-1">Periksa kembali data masuk:</div>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" id="loginForm">
                @csrf

                <div class="mb-3">
                    <label for="email" class="field-label">Email</label>
                    <div class="field-wrap">
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="field-input no-toggle @error('email') is-invalid-custom @enderror"
                            placeholder="nama@domain.com"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="field-label">Password</label>
                    <div class="field-wrap">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="field-input @error('password') is-invalid-custom @enderror"
                            placeholder="Masukkan password"
                            required
                        >
                        <button
                            type="button"
                            class="btn-eye"
                            id="togglePassword"
                            aria-label="Tampilkan atau sembunyikan password"
                        >
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="form-meta">
                    <label class="check-label">
                        <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                        <span>Ingat sesi saya</span>
                    </label>
                </div>

                <button type="submit" class="btn-submit-main" id="submitBtn">
                    <span>Masuk ke Sistem</span>
                    <i class="bi bi-arrow-right"></i>
                </button>

                <button type="button" class="btn-secondary-ghost" id="clearFormBtn">
                    <i class="bi bi-arrow-counterclockwise"></i>
                    <span>Bersihkan Isian</span>
                </button>
            </form>

            <div class="card-note">
                Mengalami kendala akun? Hubungi petugas perpustakaan setempat.
            </div>
        </div>
    </main>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        const clearBtn = document.getElementById('clearFormBtn');
        const emailInput = document.getElementById('email');

        toggleBtn.addEventListener('click', function () {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            eyeIcon.classList.toggle('bi-eye', !isPassword);
            eyeIcon.classList.toggle('bi-eye-slash', isPassword);
        });

        clearBtn.addEventListener('click', function () {
            emailInput.value = '';
            passwordInput.value = '';
            emailInput.focus();
        });
    });
</script>
</body>
</html>