<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke Sistem - SPPedia</title>

    <!-- Google Fonts: Lora (Judul) & Lato (Isi) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;600;700&family=Lora:wght@600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 & Font Awesome 6 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --sp-blue: #1d4ed8;
            --sp-blue-accent: #2563eb;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Lato', sans-serif;
            margin: 0;
            padding: 1rem;
            min-height: 100vh;
            background: linear-gradient(135deg, #e2e8f0 0%, #f1f5f9 50%, #dbeafe 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        h1, h2, h3, .font-lora {
            font-family: 'Lora', serif;
        }

        /* Ukuran kontainer kompak agar pas di layar laptop 1366x768 / scaling 125%-150% */
        .login-wrapper {
            display: flex;
            width: 100%;
            max-width: 900px;
            min-height: 490px;
            background: #ffffff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.13);
            border: 1px solid rgba(255, 255, 255, 0.85);
        }

        /* ================= PANEL KIRI: GEDUNG SEKOLAH ================= */
        .login-hero {
            flex: 1.25;
            position: relative;
            background-image: url("{{ asset('images/gedung-sekolah.webp') }}");
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 1.35rem 1.75rem;
            color: #ffffff;
            overflow: hidden;
        }

        .login-hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(
                135deg,
                rgba(11, 29, 58, 0.62) 0%,
                rgba(23, 59, 112, 0.36) 50%,
                rgba(11, 29, 58, 0.68) 100%
            );
            z-index: 1;
        }

        .login-hero-bg-zoom {
            position: absolute;
            inset: 0;
            background-image: url("{{ asset('images/gedung-sekolah.webp') }}");
            background-size: cover;
            background-position: center;
            animation: slowZoom 22s ease-in-out infinite alternate;
            z-index: 0;
        }

        @keyframes slowZoom {
            0%   { transform: scale(1); }
            100% { transform: scale(1.05); }
        }

        .hero-layer {
            position: relative;
            z-index: 2;
        }

        .brand-badge-box {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            background: #ffffff;
            color: #0f172a;
            padding: 0.42rem 0.85rem;
            border-radius: 9px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.16);
            border-left: 4px solid var(--sp-blue-accent);
        }

        .brand-badge-box img {
            width: 26px;
            height: 26px;
            border-radius: 6px;
            object-fit: cover;
        }

        .hero-headline {
            max-width: 440px;
            animation: fadeSlideUp 0.7s ease-out both;
        }

        .hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.28);
            padding: 0.26rem 0.7rem;
            border-radius: 999px;
            font-size: 0.66rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            margin-bottom: 0.65rem;
        }

        .hero-title {
            font-size: clamp(1.35rem, 2.1vw, 1.85rem);
            font-weight: 700;
            line-height: 1.18;
            text-transform: uppercase;
            letter-spacing: 0.02em;
            margin-bottom: 0.55rem;
            text-shadow: 0 3px 10px rgba(0, 0, 0, 0.35);
        }

        .hero-subtitle {
            font-size: 0.8rem;
            line-height: 1.5;
            color: rgba(255, 255, 255, 0.92);
            margin-bottom: 0.95rem;
        }

        .hero-features {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
        }

        .hero-feature-chip {
            background: rgba(15, 23, 42, 0.48);
            backdrop-filter: blur(6px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            padding: 0.28rem 0.6rem;
            border-radius: 6px;
            font-size: 0.68rem;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }

        /* ================= PANEL KANAN: FORM LOGIN & DEMO AKSES ================= */
        .login-panel {
            flex: 0.92;
            min-width: 330px;
            max-width: 375px;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            z-index: 3;
        }

        .login-form-container {
            padding: 1.35rem 1.65rem 1rem;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-floating-custom {
            position: relative;
            margin-bottom: 0.7rem;
        }

        .form-control-modern {
            height: 38px;
            padding: 0.4rem 2.25rem 0.4rem 0.8rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            font-size: 0.84rem;
            color: #1e293b;
            background-color: #f8fafc;
            transition: all 0.2s ease;
        }

        .form-control-modern:focus {
            background-color: #ffffff;
            border-color: var(--sp-blue-accent);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
            outline: none;
        }

        .input-icon-right {
            position: absolute;
            right: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            cursor: pointer;
            transition: color 0.2s;
            background: none;
            border: none;
            padding: 0;
            font-size: 0.82rem;
        }

        .input-icon-right:hover {
            color: var(--sp-blue-accent);
        }

        .btn-login-primary {
            height: 39px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            border: none;
            border-radius: 8px;
            color: #ffffff;
            font-weight: 700;
            font-size: 0.8rem;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.24);
            transition: all 0.2s ease;
        }

        .btn-login-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.32);
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
            color: #ffffff;
        }

        .demo-quick-panel {
            background: linear-gradient(135deg, #1d4ed8, #1e3a8a);
            color: #ffffff;
            padding: 0.85rem 1.45rem 1rem;
            text-align: center;
        }

        .demo-role-btn {
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: #ffffff;
            border-radius: 7px;
            padding: 0.34rem 0.4rem;
            font-size: 0.7rem;
            font-weight: 700;
            transition: all 0.2s ease;
            flex: 1;
        }

        .demo-role-btn:hover {
            background: #ffffff;
            color: #1d4ed8;
            transform: translateY(-1px);
        }

        @keyframes fadeSlideUp {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 991.98px) {
            .login-wrapper {
                flex-direction: column;
                min-height: auto;
            }
            .login-hero {
                min-height: 230px;
                padding: 1.25rem;
            }
            .login-panel {
                min-width: 100%;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
@php
    $profilSekolah = \App\Models\PengaturanSekolah::first();
    $namaSekolah   = $profilSekolah->nama_sekolah ?? 'SMP XII Nusantara';
    $alamatSekolah = $profilSekolah->alamat ?? 'Sistem Informasi Manajemen Keuangan & Anggaran Sekolah';
@endphp

<div class="login-wrapper">
    <!-- PANEL KIRI: GAMBAR GEDUNG & IDENTITAS SEKOLAH -->
    <section class="login-hero">
        <div class="login-hero-bg-zoom"></div>

        <!-- Logo SPPedia Pojok Kiri Atas -->
        <div class="hero-layer">
            <div class="brand-badge-box">
                <img src="{{ asset('images/logo-sppedia.png') }}" alt="Logo SPPedia"
                     onerror="this.style.display='none'">
                <div>
                    <div class="font-lora fw-bold lh-1 text-primary" style="font-size: 0.95rem;">SPPedia</div>
                    <small class="text-muted fw-semibold d-block" style="font-size: 0.62rem;">Smart School Finance</small>
                </div>
            </div>
        </div>

        <!-- Judul Besar Nama Sekolah & Deskripsi -->
        <div class="hero-layer hero-headline my-auto py-2">
            <div class="hero-pill">
                <i class="fa-solid fa-building-columns"></i>
                <span>PORTAL KEUANGAN & ADMINISTRASI TERPADU</span>
            </div>

            <h1 class="hero-title">{{ $namaSekolah }}</h1>

            <p class="hero-subtitle">
                Transparansi pengelolaan pembayaran SPP, realisasi anggaran sekolah, laporan arus kas otomatis, serta layanan mandiri bagi orang tua siswa.
            </p>

            <div class="hero-features">
                <span class="hero-feature-chip">
                    <i class="fa-solid fa-shield-halved text-info"></i> Multi-Role Terintegrasi
                </span>
                <span class="hero-feature-chip">
                    <i class="fa-solid fa-chart-line text-warning"></i> Insight & Proyeksi Kas
                </span>
                <span class="hero-feature-chip">
                    <i class="fa-brands fa-whatsapp text-success"></i> Notifikasi Tagihan Otomatis
                </span>
            </div>
        </div>

        <!-- Footer Alamat Sekolah di Pojok Kiri Bawah -->
        <div class="hero-layer d-flex flex-wrap justify-content-between align-items-center gap-2 text-white-50" style="font-size: 0.68rem;">
            <span><i class="fa-solid fa-location-dot me-1"></i> {{ $alamatSekolah }}</span>
            <span>&copy; {{ date('Y') }} SPPedia</span>
        </div>
    </section>

    <!-- PANEL KANAN: FORM LOGIN INTERAKTIF -->
    <section class="login-panel">
        <div class="login-form-container">
            <div class="text-center mb-2">
                <h2 class="fw-bold text-primary mb-1" style="font-size: 1.25rem;">Masuk ke Akun Anda</h2>
                <p class="text-muted mb-0" style="font-size: 0.76rem;">Silakan masukkan email dan kata sandi yang terdaftar</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger border-0 shadow-sm py-1.5 px-2.5 rounded-3 mb-2" style="font-size: 0.76rem;">
                    <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $errors->first() }}
                </div>
            @endif

            @if(session('status'))
                <div class="alert alert-success border-0 shadow-sm py-1.5 px-2.5 rounded-3 mb-2" style="font-size: 0.76rem;">
                    <i class="fa-solid fa-circle-check me-1"></i> {{ session('status') }}
                </div>
            @endif

            <form action="{{ route('login.proses') }}" method="POST" id="formLogin">
                @csrf

                <div class="form-floating-custom">
                    <label for="email" class="form-label fw-bold text-secondary mb-1" style="font-size: 0.75rem;">Alamat Email</label>
                    <div class="position-relative">
                        <input type="email"
                               name="email"
                               id="email"
                               value="{{ old('email') }}"
                               class="form-control form-control-modern @error('email') is-invalid @enderror"
                               placeholder="nama@sppedia.test"
                               required
                               autofocus>
                        <span class="input-icon-right" style="pointer-events: none;">
                            <i class="fa-regular fa-envelope"></i>
                        </span>
                    </div>
                </div>

                <div class="form-floating-custom">
                    <label for="password" class="form-label fw-bold text-secondary mb-1" style="font-size: 0.75rem;">Kata Sandi</label>
                    <div class="position-relative">
                        <input type="password"
                               name="password"
                               id="password"
                               class="form-control form-control-modern @error('password') is-invalid @enderror"
                               placeholder="Masukkan kata sandi"
                               required>
                        <button type="button"
                                class="input-icon-right"
                                id="btnTogglePassword"
                                title="Tampilkan / Sembunyikan Kata Sandi">
                            <i class="fa-regular fa-eye" id="iconEye"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label text-muted" for="remember" style="font-size: 0.75rem;">
                            Ingat sesi saya
                        </label>
                    </div>
                    <span id="roleIndicatorBadge"></span>
                </div>

                <button type="submit" class="btn btn-login-primary w-100" id="btnSubmitLogin">
                    <span id="btnLoginText"><i class="fa-solid fa-right-to-bracket me-2"></i> Masuk ke Sistem</span>
                    <span id="btnLoginSpinner" class="d-none">
                        <span class="spinner-border spinner-border-sm me-2" role="status"></span> Memverifikasi...
                    </span>
                </button>
            </form>
        </div>

        <!-- PANEL AKSES CEPAT DEMO (1-KLIK ISI AKUN SAAT PRESENTASI) -->
        <div class="demo-quick-panel">
            <div class="fw-bold mb-1" style="font-size: 0.8rem;">Akses Cepat Demo Presentasi</div>
            <p class="text-white-50 mb-2" style="font-size: 0.68rem;">
                Pilih peran di bawah untuk mengisi kredensial uji coba otomatis
            </p>
            <div class="d-flex gap-2">
                <button type="button" class="demo-role-btn" onclick="isiAkunDemo('admin@sppedia.test', 'Admin')">
                    <i class="fa-solid fa-user-shield d-block mb-1"></i> Admin
                </button>
                <button type="button" class="demo-role-btn" onclick="isiAkunDemo('bendahara@sppedia.test', 'Bendahara')">
                    <i class="fa-solid fa-calculator d-block mb-1"></i> Bendahara
                </button>
                <button type="button" class="demo-role-btn" onclick="isiAkunDemo('ortu@sppedia.test', 'Orang Tua')">
                    <i class="fa-solid fa-users d-block mb-1"></i> Orang Tua
                </button>
            </div>
        </div>
    </section>
</div>

<script>
    const btnTogglePassword = document.getElementById('btnTogglePassword');
    const inputPassword     = document.getElementById('password');
    const iconEye           = document.getElementById('iconEye');

    if (btnTogglePassword && inputPassword) {
        btnTogglePassword.addEventListener('click', function () {
            const isPassword = inputPassword.type === 'password';
            inputPassword.type = isPassword ? 'text' : 'password';
            iconEye.className = isPassword ? 'fa-regular fa-eye-slash text-primary' : 'fa-regular fa-eye';
        });
    }

    function isiAkunDemo(email, namaRole) {
        const inputEmail = document.getElementById('email');
        const badgeRole  = document.getElementById('roleIndicatorBadge');

        inputEmail.value    = email;
        inputPassword.value = 'password';

        badgeRole.innerHTML = `<span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size: 0.68rem;">Akun ${namaRole} siap</span>`;

        inputEmail.focus();
        inputEmail.style.borderColor = '#2563eb';
        inputPassword.style.borderColor = '#2563eb';
    }

    const formLogin = document.getElementById('formLogin');
    if (formLogin) {
        formLogin.addEventListener('submit', function () {
            const btnText    = document.getElementById('btnLoginText');
            const btnSpinner = document.getElementById('btnLoginSpinner');
            const btnSubmit  = document.getElementById('btnSubmitLogin');

            btnText.classList.add('d-none');
            btnSpinner.classList.remove('d-none');
            btnSubmit.disabled = true;
        });
    }
</script>
</body>
</html>