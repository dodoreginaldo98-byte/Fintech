<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - SPPedia</title>

    <!-- Google Fonts: Lora (Judul) & Lato (Isi) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;600;700&family=Lora:wght@600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 & Font Awesome 6 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --sp-deep: #ffffff;       /* Latar sidebar putih bersih */
            --sp-deep-2: #f8fafc;     /* Abu-abu sangat muda untuk hover & kartu profil */
            --sp-teal: #2563eb;       /* Biru aksen utama mengikuti logo */
            --sp-mint: #eff6ff;       /* Biru sangat lembut untuk latar menu aktif */
            --sp-mist: #f8fafc;       /* Latar belakang halaman bersih */
            --sp-ink: #1e293b;        /* Warna teks utama gelap */
            --sp-border: #e2e8f0;     /* Garis pemisah tipis */
            --sidebar-width: 265px;
        }

        body {
            font-family: 'Lato', sans-serif;
            background-color: var(--sp-mist);
            color: var(--sp-ink);
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, .font-lora {
            font-family: 'Lora', serif;
        }

        /* Sidebar Putih Minimalis */
        .sp-sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background-color: var(--sp-deep);
            color: var(--sp-ink);
            border-right: 1px solid var(--sp-border);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .sp-sidebar.collapsed {
            margin-left: calc(var(--sidebar-width) * -1);
        }

        .sp-brand {
            padding: 1.25rem 1.35rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border-bottom: 1px solid var(--sp-border);
            flex-shrink: 0;
        }

        .sp-profile-card {
            margin: 1rem 1rem 0.5rem;
            padding: 0.75rem 0.85rem;
            background-color: var(--sp-deep-2);
            border: 1px solid var(--sp-border);
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-shrink: 0;
        }

        .sp-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background-color: var(--sp-teal);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            flex-shrink: 0;
        }

        .sp-menu-scroll {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 0.5rem 0.85rem 2rem;
        }

        .sp-menu-scroll::-webkit-scrollbar {
            width: 5px;
        }
        .sp-menu-scroll::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        .sp-menu-section {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #94a3b8;
            margin: 1.15rem 0.65rem 0.4rem;
            font-weight: 700;
        }

        .sp-nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.62rem 0.85rem;
            color: #475569;
            text-decoration: none;
            border-radius: 8px;
            font-size: 0.92rem;
            font-weight: 600;
            margin-bottom: 0.2rem;
            transition: all 0.2s ease;
        }

        .sp-nav-link i {
            width: 20px;
            text-align: center;
            font-size: 0.95rem;
            color: #64748b;
        }

        .sp-nav-link:hover {
            background-color: #f1f5f9;
            color: #0f172a;
        }

        .sp-nav-link:hover i {
            color: #0f172a;
        }

        .sp-nav-link.active {
            background-color: var(--sp-mint);
            color: var(--sp-teal);
            font-weight: 700;
        }

        .sp-nav-link.active i {
            color: var(--sp-teal);
        }

        /* Main Wrapper & Topbar */
        .sp-main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
        }

        .sp-main.expanded {
            margin-left: 0;
        }

        .sp-topbar {
            background-color: #ffffff;
            height: 64px;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .sp-content {
            padding: 1.5rem;
            flex: 1;
        }

        /* Custom Buttons & Tables */
        .btn-sp-teal {
            background-color: var(--sp-teal);
            border-color: var(--sp-teal);
            color: #ffffff;
        }

        .btn-sp-teal:hover {
            background-color: #006875;
            border-color: #006875;
            color: #ffffff;
        }

        .card-sp {
            background: #ffffff;
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(11, 46, 51, 0.04);
        }

        .table-sp thead th {
            background-color: #e0f2f4;
            color: var(--sp-ink);
            font-weight: 700;
            border-bottom: 2px solid #cbe7ea;
        }

        /* Responsive Mobile */
        @media (max-width: 991.98px) {
            .sp-sidebar {
                margin-left: calc(var(--sidebar-width) * -1);
            }
            .sp-sidebar.mobile-open {
                margin-left: 0;
            }
            .sp-main {
                margin-left: 0;
            }
            .sp-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(11, 46, 51, 0.5);
                z-index: 1035;
            }
            .sp-overlay.show {
                display: block;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

    <div class="sp-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar Sesuai Role -->
    <aside class="sp-sidebar" id="sidebar">
        <!-- Brand Logo Atas (Tetap / Tidak ikut ter-scroll) -->
        <div class="sp-brand">
            <img src="{{ asset('images/logo-sppedia.png') }}" alt="Logo SPPedia" style="width: 38px; height: 38px; object-fit: cover; border-radius: 9px;">
            <div>
                <div class="font-lora fw-bold fs-5 lh-1 text-dark">SPPedia</div>
                <small class="text-muted" style="font-size: 0.75rem;">Keuangan Sekolah</small>
            </div>
        </div>

        <!-- Kartu Profil & Badge Role (Tetap / Tidak ikut ter-scroll) -->
        <div class="sp-profile-card">
            <div class="sp-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="overflow-hidden">
                <div class="fw-bold text-truncate text-dark" style="font-size: 0.88rem;">
                    {{ auth()->user()->name }}
                </div>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle text-uppercase" style="font-size: 0.65rem;">
                    {{ auth()->user()->role }}
                </span>
            </div>
        </div>

        <!-- Daftar Menu Sidebar (Bisa di-scroll dan posisinya diingat) -->
        <div class="sp-menu-scroll" id="sidebarMenu">
            @if(auth()->user()->role === 'admin')
                @include('layouts.partials.sidebar-admin')
            @elseif(auth()->user()->role === 'bendahara')
                @include('layouts.partials.sidebar-bendahara')
            @elseif(auth()->user()->role === 'orangtua')
                @include('layouts.partials.sidebar-orangtua')
            @endif
        </div>
    </aside>

    <!-- Main Area -->
    <div class="sp-main" id="mainWrapper">
        <!-- Topbar Putih -->
        <header class="sp-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light border" id="btnToggleSidebar" type="button" title="Tampilkan/Sembunyikan Menu">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <span class="text-muted d-none d-md-inline small">
                    <i class="fa-regular fa-calendar me-1"></i> {{ format_tanggal(now()) }}
                </span>
            </div>

            <div class="d-flex align-items-center gap-3">
                <span class="fw-semibold text-dark d-none d-sm-inline">{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm px-3">
                        <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                    </button>
                </form>
            </div>
        </header>

        <!-- Konten Utama -->
        <main class="sp-content">
            <!-- Header Judul & Breadcrumb -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
                <div>
                    <h4 class="fw-bold mb-0 text-dark">@yield('page-title', 'Dashboard')</h4>
                </div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 small">
                        @yield('breadcrumb')
                    </ol>
                </nav>
            </div>

            <!-- Flash Messages -->
            @if(session('sukses'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i> {{ session('sukses') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
                    <i class="fa-solid fa-circle-exclamation me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 1. Toggle Sidebar (Desktop & Mobile)
            const sidebar = document.getElementById('sidebar');
            const mainWrapper = document.getElementById('mainWrapper');
            const btnToggle = document.getElementById('btnToggleSidebar');
            const overlay = document.getElementById('sidebarOverlay');

            if (btnToggle && sidebar) {
                btnToggle.addEventListener('click', function () {
                    if (window.innerWidth < 992) {
                        sidebar.classList.toggle('mobile-open');
                        if (overlay) overlay.classList.toggle('show');
                    } else {
                        sidebar.classList.toggle('collapsed');
                        if (mainWrapper) mainWrapper.classList.toggle('expanded');
                    }
                });
            }

            if (overlay) {
                overlay.addEventListener('click', function () {
                    sidebar.classList.remove('mobile-open');
                    overlay.classList.remove('show');
                });
            }

            // 2. Ingat & Kembalikan Posisi Scroll Sidebar
            const sidebarMenu = document.getElementById('sidebarMenu');
            if (sidebarMenu) {
                const savedScroll = sessionStorage.getItem('sppedia_sidebar_scroll');
                if (savedScroll !== null) {
                    sidebarMenu.scrollTop = parseInt(savedScroll, 10);
                } else {
                    const activeLink = sidebarMenu.querySelector('.sp-nav-link.active');
                    if (activeLink) {
                        activeLink.scrollIntoView({ block: 'center', behavior: 'instant' });
                    }
                }

                sidebarMenu.addEventListener('scroll', function () {
                    sessionStorage.setItem('sppedia_sidebar_scroll', sidebarMenu.scrollTop);
                });

                sidebarMenu.querySelectorAll('a.sp-nav-link').forEach(function (link) {
                    link.addEventListener('click', function () {
                        sessionStorage.setItem('sppedia_sidebar_scroll', sidebarMenu.scrollTop);
                    });
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>