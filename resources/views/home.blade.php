@extends('layouts.app')

@section('title', 'Beranda - Warung Makan')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Nikmati Makanan dan Minuman Favoritmu</h1>
                <p class="lead mb-4">Pesan makanan dan minuman favoritmu dengan mudah dan cepat. Kami siap mengantarkan ke tempatmu!</p>
                <a href="{{ route('menu.index') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-utensils me-2"></i>Lihat Menu
                </a>
            </div>
            <div class="col-lg-6">
                <div class="text-center">
                    <i class="fas fa-hamburger animate-float" style="font-size: 200px; opacity: 0.8;"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">Kategori Menu</h2>
        <div class="row">
            @foreach($categories as $category)
                <div class="col-md-3 mb-4">
                    <div class="card text-center h-100 food-card">
                        <div class="card-body">
                            <i class="fas fa-{{ $category->icon ?? 'utensils' }} fa-3x text-primary mb-3"></i>
                            <h5 class="card-title">{{ $category->name }}</h5>
                            <p class="card-text">{{ $category->description ?? 'Berbagai pilihan ' . $category->name }}</p>
                            <a href="{{ route('menu.index', ['category' => $category->slug]) }}" class="btn btn-outline-primary btn-sm">
                                Lihat Menu
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>


<!-- How to Order Section -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">Cara Pesan</h2>
        <div class="row">
            <div class="col-md-3 text-center mb-4">
                <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                    <i class="fas fa-utensils fa-2x"></i>
                </div>
                <h5>1. Pilih Menu</h5>
                <p class="text-muted">Pilih makanan dan minuman favoritmu dari menu kami</p>
            </div>
            <div class="col-md-3 text-center mb-4">
                <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                    <i class="fas fa-shopping-cart fa-2x"></i>
                </div>
                <h5>2. Tambah ke Keranjang</h5>
                <p class="text-muted">Tambahkan menu pilihanmu ke keranjang belanja</p>
            </div>
            <div class="col-md-3 text-center mb-4">
                <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                    <i class="fas fa-credit-card fa-2x"></i>
                </div>
                <h5>3. Pesan & Bayar</h5>
                <p class="text-muted">Isi data pemesanan dan pilih metode pembayaran</p>
            </div>
            <div class="col-md-3 text-center mb-4">
                <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                    <i class="fas fa-shipping-fast fa-2x"></i>
                </div>
                <h5>4. Diantarkan</h5>
                <p class="text-muted">Pesananmu akan segera kami antarkan ke tempatmu</p>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Auto-refresh cart count every 30 seconds
    setInterval(updateCartCount, 30000);
</script>
@endpush
