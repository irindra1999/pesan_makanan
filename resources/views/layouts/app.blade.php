<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Warung Makan - Pesan Makanan Online')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,600|inter:400,600" rel="stylesheet" />
    <!-- Custom CSS -->
<style>
:root {
    --color-primary: #7C3AED;
    --color-primary-hover: #6D28D9;
    --color-secondary: #06B6D4;
    --color-secondary-hover: #0891B2;
    --color-accent: #F59E0B;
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
    z-index: 1020;
    background: linear-gradient(135deg, rgba(255,255,255,0.95), rgba(248,250,252,0.9)) !important;
    backdrop-filter: blur(10px);
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
    transition: background 0.25s ease, box-shadow 0.25s ease, transform 0.25s ease;
}
.navbar::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;
    width: 100%;
    height: 2px;
    background: linear-gradient(90deg, var(--color-primary), var(--color-secondary), var(--color-accent));
    background-size: 200% 100%;
    animation: navbar-gradient-move 6s linear infinite;
}
@keyframes navbar-gradient-move {
    0% { background-position: 0% 50%; }
    100% { background-position: 100% 50%; }
}
.navbar.scrolled {
    background: linear-gradient(135deg, rgba(255,255,255,0.98), rgba(248,250,252,0.96)) !important;
    box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12);
}
.navbar-brand {
    font-weight: 700;
    font-size: 1.5rem;
}
.navbar-brand span {
    background: linear-gradient(90deg, var(--color-primary), var(--color-secondary));
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}
.navbar-brand .rounded-circle {
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}
.navbar-brand:hover .rounded-circle {
    transform: rotate(-6deg) scale(1.05);
    box-shadow: 0 6px 18px rgba(124, 58, 237, 0.35);
}
.nav-link {
    color: var(--color-neutral-900);
    border-radius: 999px;
    padding: 8px 14px;
    transition: all 0.25s ease;
}
.nav-link:hover {
    color: var(--color-primary);
    background: rgba(124, 58, 237, 0.08);
}
.nav-link.active {
    color: #fff !important;
    background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
    box-shadow: 0 6px 20px rgba(124, 58, 237, 0.25);
}
.nav-link::after {
    content: "";
    display: block;
    height: 2px;
    border-radius: 2px;
    background: linear-gradient(90deg, var(--color-primary), var(--color-secondary));
    transform: scaleX(0);
    transition: transform 0.25s ease;
    margin-top: 4px;
}
.nav-link:hover::after,
.nav-link.active::after {
    transform: scaleX(1);
}
.cart-icon-wrapper {
    padding: 8px;
    border-radius: 12px;
    transition: all 0.25s ease;
}
.cart-icon-wrapper:hover {
    background: rgba(124, 58, 237, 0.08);
    transform: translateY(-1px);
}
.btn-login-nav {
    padding: 8px 14px;
    border-radius: 999px;
    background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
    color: #fff !important;
    box-shadow: 0 8px 20px rgba(124, 58, 237, 0.25);
    transition: filter 0.25s ease, transform 0.25s ease;
}
.btn-login-nav:hover {
    filter: brightness(1.05);
    transform: translateY(-1px);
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
                    <i class="fas fa-utensils"></i>
                </div>
                <span>Warung Makan</span>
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
                            <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">Produk</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">Kategori</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">Pesanan</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('menu.*') ? 'active' : '' }}" href="{{ route('menu.index') }}">Menu</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('order.status') ? 'active' : '' }}" href="{{ route('order.status') }}">Cek Pesanan</a>
                        </li>
                    @endif
                </ul>
                
                <div class="d-flex align-items-center gap-3">
                    @if(!auth()->check() || !auth()->user()->is_admin)
                        <a href="{{ route('cart.index') }}" class="cart-icon-wrapper text-decoration-none text-dark" id="cart-link">
                            <i class="fas fa-shopping-cart fa-lg"></i>
                            <span class="cart-badge position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-light" id="cart-count" style="display: none; font-size: 0.6rem; padding: 0.35em 0.65em;">0</span>
                        </a>
                    @endif

                    @auth
                        <div class="dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center border" style="width: 35px; height: 35px;">
                                    <i class="fas fa-user text-muted"></i>
                                </div>
                                <span class="d-none d-lg-block">{{ auth()->user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm mt-2">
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
                        <a href="{{ route('login') }}" class="nav-link btn-login-nav">
                            Masuk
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
                    <h5><i class="fas fa-utensils"></i> Warung Makan</h5>
                    <p>Menyajikan makanan dan minuman berkualitas dengan harga terjangkau.</p>
                </div>
                <div class="col-md-4">
                    <h5>Menu</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}" class="text-light text-decoration-none">Beranda</a></li>
                        <li><a href="{{ route('menu.index') }}" class="text-light text-decoration-none">Daftar Menu</a></li>
                        <li><a href="{{ route('order.status') }}" class="text-light text-decoration-none">Cek Pesanan</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Kontak</h5>
                    <p>
                        <i class="fas fa-phone"></i> +6285714045209<br>
                        <i class="fas fa-envelope"></i> info@warungmakan.com
                    </p>
                </div>
            </div>
            <hr class="bg-light">
            <div class="text-center">
                <p>&copy; 2026 Warung Makan.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        function updateCartCount() {
            $.ajax({
                url: '{{ route("cart.count") }}',
                method: 'GET',
                success: function(response) {
                    if (response.count > 0) {
                        $('#cart-count').text(response.count).show();
                    } else {
                        $('#cart-count').hide();
                    }
                }
            });
        }
        
        $(document).ready(function() {
            updateCartCount();
        });
        
        function addToCart(productId, quantity = 1, notes = '') {
            $.ajax({
                url: '{{ route("cart.add") }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    product_id: productId,
                    quantity: quantity,
                    notes: notes
                },
                success: function(response) {
                    if (response.success) {
                        updateCartCount();
                        alert(response.message);
                    }
                },
                error: function() {
                    alert('Terjadi kesalahan saat menambahkan ke keranjang');
                }
            });
        }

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
