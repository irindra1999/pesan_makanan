<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Pengumuman SKL - Cek Kelulusan Online')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,600|inter:400,600" rel="stylesheet" />
    <!-- Custom CSS -->
<style>
:root {
    --color-primary: #2563EB;         /* Biru utama */
    --color-primary-hover: #1D4ED8;   /* Biru lebih gelap saat hover */
    --color-secondary: #3B82F6;       /* Biru terang */
    --color-secondary-hover: #2563EB; 
    --color-accent: #60A5FA;          /* Biru soft */

    --color-neutral-100: #F8FAFC;
    --color-neutral-300: #CBD5E1;
    --color-neutral-900: #0F172A;
}

/* ===============================
   BACKGROUND GRADIENT GLOBAL
   =============================== */
body {
    background: linear-gradient(
        135deg,
        #EEF2FF 0%,
        #F8FAFC 35%,
        #ECFEFF 70%,
        #E0F2FE 100%
    );
    color: var(--color-neutral-900);
    min-height: 100vh;
    font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif;
}

/* Pagination Fix for Mobile */
.pagination svg {
    width: 1.25rem !important;
    height: 1.25rem !important;
}
.pagination .page-link {
    padding: 0.5rem 0.75rem;
}
@media (max-width: 576px) {
    .pagination {
        flex-wrap: wrap;
        justify-content: center;
    }
    .pagination .page-item {
        margin: 2px;
    }
}

/* ===============================
   HERO SECTION (GRADIENT KUAT)
   =============================== */
.hero-section {
    position: relative;
    overflow: hidden;
    background: linear-gradient(
        135deg,
        var(--color-primary) 0%,
        var(--color-secondary) 100%
    );
    color: white;
    padding: 80px 0;
    -webkit-mask-image: linear-gradient(to bottom, rgba(0,0,0,1) 90%, rgba(0,0,0,0) 100%);
    mask-image: linear-gradient(to bottom, rgba(0,0,0,1) 90%, rgba(0,0,0,0) 100%);
}
.hero-section::before {
    content: "";
    position: absolute;
    width: 800px;
    height: 800px;
    left: -200px;
    top: -300px;
    background: radial-gradient(closest-side, rgba(255,255,255,0.25), transparent 70%);
    transform: rotate(20deg);
}
.hero-section::after {
    content: "";
    position: absolute;
    width: 700px;
    height: 700px;
    right: -250px;
    bottom: -350px;
    background: radial-gradient(closest-side, rgba(255,255,255,0.18), transparent 70%);
    transform: rotate(-10deg);
}

.animate-float {
    animation: float 3s ease-in-out infinite;
}
@keyframes float {
    0% { transform: translateY(0); }
    50% { transform: translateY(-6px); }
    100% { transform: translateY(0); }
}

/* ===============================
   NAVBAR
   =============================== */
.navbar {
    backdrop-filter: blur(10px);
    background: linear-gradient(
        135deg,
        rgba(255,255,255,0.95),
        rgba(248,250,252,0.9)
    ) !important;
    border-bottom: 1px solid rgba(0,0,0,0.05);
}

.navbar-brand {
    font-weight: 700;
    font-size: 1.5rem;
    color: var(--color-primary) !important;
    font-family: 'Instrument Sans', system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif;
}

h1, h2, h3 {
    font-family: 'Instrument Sans', system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif;
}

/* ===============================
   CARD
   =============================== */
.food-card {
    background: linear-gradient(
        180deg,
        #ffffff 0%,
        #F8FAFC 100%
    );
    border: none;
    border-radius: 16px;
    transition: all 0.3s ease;
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.12);
}
.food-card::after {
    content: "";
    position: absolute;
    left: 16px;
    right: 16px;
    bottom: 0;
    height: 3px;
    border-radius: 3px;
    background: linear-gradient(90deg, var(--color-primary), var(--color-secondary), var(--color-accent));
    opacity: 0.12;
}

.food-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 18px 36px rgba(15, 23, 42, 0.18);
}

.category-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 12px;
    background: rgba(124, 58, 237, 0.08);
    color: var(--color-primary);
    border: 1px solid rgba(124, 58, 237, 0.18);
}

/* ===============================
   BUTTONS
   =============================== */
.btn-primary {
    background: linear-gradient(
        135deg,
        var(--color-primary),
        var(--color-primary-hover)
    );
    border: none;
}

.btn-primary:hover {
    filter: brightness(1.05);
}

.btn-secondary {
    background: linear-gradient(
        135deg,
        var(--color-secondary),
        var(--color-secondary-hover)
    );
    border: none;
    color: white;
}

.btn-warning {
    background: linear-gradient(
        135deg,
        var(--color-accent),
        #FBBF24
    );
    border: none;
}

.btn-primary {
    border-radius: 999px;
    padding: 10px 18px;
    box-shadow: 0 8px 20px rgba(124, 58, 237, 0.25);
}
.btn-outline-primary {
    border-radius: 999px;
    border-width: 2px;
    border-color: var(--color-primary);
    color: var(--color-primary);
    background: transparent;
    transition: all 0.25s ease;
}
.btn-outline-primary:hover {
    color: #fff;
    background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
    box-shadow: 0 8px 20px rgba(124, 58, 237, 0.25);
}

/* ===============================
   FOOTER
   =============================== */
.footer {
    background: linear-gradient(
        135deg,
        #020617,
        var(--color-neutral-900)
    );
    color: white;
    padding: 60px 0;
    margin-top: 100px;
}

/* Navbar Enhancements */
.navbar {
    position: sticky;
    top: 0;
    z-index: 1050;
    background: linear-gradient(135deg, rgba(255,255,255,0.98), rgba(248,250,252,0.95)) !important;
    backdrop-filter: blur(15px);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    padding: 12px 0;
}

.navbar-brand {
    font-weight: 800;
    font-size: 1.4rem;
    letter-spacing: -0.5px;
}

.navbar-brand span {
    background: linear-gradient(90deg, var(--color-primary), var(--color-secondary));
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.nav-link {
    color: #475569;
    font-weight: 600;
    font-size: 0.95rem;
    padding: 8px 16px !important;
    border-radius: 12px;
    transition: all 0.2s ease;
    margin: 0 2px;
}

.nav-link:hover {
    color: var(--color-primary);
    background: rgba(37, 99, 235, 0.05);
}

.nav-link.active {
    color: var(--color-primary) !important;
    background: rgba(37, 99, 235, 0.1);
}

.navbar-toggler {
    padding: 8px;
    border-radius: 10px;
    background: rgba(0,0,0,0.03);
    transition: all 0.2s ease;
}

.navbar-toggler:hover {
    background: rgba(0,0,0,0.06);
}

/* Dropdown styling */
.dropdown-menu {
    border-radius: 16px !important;
    padding: 8px !important;
    border: 1px solid rgba(0,0,0,0.05) !important;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
    min-width: 200px;
}

.dropdown-item {
    border-radius: 10px;
    padding: 10px 15px;
    font-weight: 500;
    transition: all 0.2s ease;
}

.dropdown-item:hover {
    background: rgba(37, 99, 235, 0.05);
    color: var(--color-primary);
    transform: translateX(3px);
}

/* Mobile Responsiveness Fixes */
@media (max-width: 991.98px) {
    .navbar {
        padding: 10px 0;
    }

    .navbar-collapse {
        background: white;
        margin-top: 15px;
        padding: 15px;
        border-radius: 20px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.12);
        border: 1px solid rgba(0,0,0,0.04);
        max-height: 80vh;
        overflow-y: auto;
    }
    
    .navbar-nav {
        margin-bottom: 15px;
        gap: 5px;
    }
    
    .nav-link {
        padding: 12px 15px !important;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .nav-link::before {
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        width: 20px;
        opacity: 0.5;
    }

    /* Icon mapping for mobile menu */
    .nav-link[href*="dashboard"]::before { content: "\f3fd"; }
    .nav-link[href*="students"]::before { content: "\f501"; }
    .nav-link[href*="settings"]::before { content: "\f013"; }
    .nav-link[href*="subjects"]::before { content: "\f02d"; }
    .nav-link[href*="announcement"]::before { content: "\f017"; }
    
    .d-flex.align-items-center.gap-3 {
        flex-direction: column;
        padding-top: 15px;
        border-top: 1px solid rgba(0,0,0,0.05);
        gap: 12px !important;
    }
    
    .dropdown, .dropdown-toggle {
        width: 100%;
    }
    
    .dropdown-toggle {
        background: rgba(0,0,0,0.02);
        padding: 12px 15px !important;
        border-radius: 12px;
        justify-content: space-between !important;
    }
    
    .dropdown-menu {
        position: static !important;
        width: 100%;
        margin-top: 8px !important;
        background: rgba(0,0,0,0.015);
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
    }
    
    .btn-login-nav {
        width: 100%;
        text-align: center;
        padding: 14px;
        font-weight: 700;
        border-radius: 14px;
    }
}

/* ===============================
   DASHBOARD SECTION
   =============================== */
.dashboard-section {
    background:
        radial-gradient(800px circle at 10% 10%, rgba(124, 58, 237, 0.18), transparent 40%),
        radial-gradient(700px circle at 90% 20%, rgba(6, 182, 212, 0.18), transparent 45%),
        radial-gradient(700px circle at 20% 85%, rgba(245, 158, 11, 0.18), transparent 45%),
        linear-gradient(135deg, #F8FAFC 0%, #ECFEFF 50%, #E0F2FE 100%);
}
</style>


    
    @stack('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ auth()->check() && auth()->user()->is_admin ? route('admin.dashboard') : route('home') }}">
                <div class="bg-primary bg-opacity-10 p-2 rounded-circle text-primary">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <span>Pengumuman SKL</span>
            </a>
            
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto align-items-center">
                    @if(auth()->check() && auth()->user()->is_admin)
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.students.*') ? 'active' : '' }}" href="{{ route('admin.students.index') }}">Data Siswa</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.index') }}">Pengaturan Sekolah</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.subjects.*') ? 'active' : '' }}" href="{{ route('admin.subjects.index') }}">Mata Pelajaran</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.announcement.*') ? 'active' : '' }}" href="{{ route('admin.announcement.index') }}">Waktu Pengumuman</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#alur">Alur</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#bantuan">Bantuan</a>
                        </li>
                    @endif
                </ul>
                
                <div class="d-flex align-items-center gap-3">
                    @auth
                        <div class="dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center border" style="width: 35px; height: 35px;">
                                    <i class="fas fa-user text-muted"></i>
                                </div>
                                <span class="d-none d-lg-block">{{ auth()->user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm mt-2">
                                @if(auth()->user()->is_admin)
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('admin.profile') }}">
                                        <i class="fas fa-user-cog"></i> Profil Akun
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                @endif
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button class="dropdown-item text-danger d-flex align-items-center gap-2" type="submit">
                                            <i class="fas fa-sign-out-alt"></i> Keluar
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn-login-nav text-decoration-none">
                            <i class="fas fa-sign-in-alt me-1"></i> Admin Login
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5><i class="fas fa-graduation-cap"></i> Pengumuman SKL</h5>
                    <p>Sistem Informasi Pengumuman Surat Keterangan Lulus (SKL) Online.</p>
                </div>
                <div class="col-md-4">
                    <h5>Tautan</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}" class="text-light text-decoration-none">Beranda</a></li>
                        <li><a href="#alur" class="text-light text-decoration-none">Alur Pengecekan</a></li>
                        <li><a href="#bantuan" class="text-light text-decoration-none">Pusat Bantuan</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Kontak</h5>
                    <p>
                        <i class="fas fa-phone"></i> +62 812 3456 7890<br>
                        <i class="fas fa-envelope"></i> smkn1tegalbuleud@yahoo.co.id
                    </p>
                </div>
            </div>
            <hr class="bg-light">
            <div class="text-center">
                <p>&copy; {{ date('Y') }} Teknik Jaringan Komputer dan Telekomunikasi.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Navbar dynamic effect on scroll
        (function() {
            const navbar = document.querySelector('.navbar');
            const onScroll = () => {
                if (!navbar) return;
                if (window.scrollY > 8) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            };
            document.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
        })();
    </script>
    
    @stack('scripts')
</body>
</html>
