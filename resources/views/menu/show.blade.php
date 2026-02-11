@extends('layouts.app')

@section('title', $product->name . ' - Warung Makan')

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Product Image -->
        <div class="col-md-6 mb-4">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid rounded" alt="{{ $product->name }}" style="max-height: 400px; object-fit: cover; width: 100%;">
            @else
                <div class="bg-secondary rounded d-flex align-items-center justify-content-center" style="height: 400px;">
                    <i class="fas fa-utensils fa-5x text-white"></i>
                </div>
            @endif
        </div>

        <!-- Product Details -->
        <div class="col-md-6 mb-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('menu.index') }}">Menu</a></li>
                    <li class="breadcrumb-item active">{{ $product->name }}</li>
                </ol>
            </nav>

            <h1 class="mb-3">{{ $product->name }}</h1>
            <span class="category-badge mb-3 d-inline-block">{{ $product->category->name }}</span>
            
            <div class="mb-3">
                <h3 class="text-primary fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</h3>
            </div>

            <div class="mb-4">
                <h5>Deskripsi</h5>
                <p>{{ $product->description ?? 'Tidak ada deskripsi tersedia.' }}</p>
            </div>

            <div class="mb-4">
                @if($product->stock > 0)
                    <h6>Stok: <span class="badge bg-success">{{ $product->stock }} tersedia</span></h6>
                @else
                    <h6>Stok: <span class="badge bg-danger">Habis</span></h6>
                @endif
            </div>

            <!-- Add to Cart Form -->
            <form id="add-to-cart-form" class="mb-4">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="quantity" class="form-label">Jumlah</label>
                        <input type="number" id="quantity" class="form-control" value="1" min="1" max="{{ $product->stock }}" @if($product->stock <= 0) disabled @endif>
                    </div>
                    <div class="col-md-8">
                        <label for="notes" class="form-label">Catatan (opsional)</label>
                        <input type="text" id="notes" class="form-control" placeholder="Contoh: Tidak pedas, tambah es..." @if($product->stock <= 0) disabled @endif>
                    </div>
                </div>
                <div class="mt-3">
                    @if($product->stock > 0)
                        <button type="button" onclick="addToCartWithDetails()" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-cart-plus me-2"></i>Tambah ke Keranjang
                        </button>
                    @else
                        <button type="button" class="btn btn-secondary btn-lg w-100" disabled>Stok Habis</button>
                    @endif
                </div>
            </form>

            <div class="d-flex gap-2">
                <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Menu
                </a>
                <a href="{{ route('menu.index', ['category' => $product->category->slug]) }}" class="btn btn-outline-primary">
                    Lihat {{ $product->category->name }}
                </a>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->isNotEmpty())
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="mb-4">Menu Terkait</h3>
            <div class="row">
                @foreach($relatedProducts as $relatedProduct)
                    <div class="col-md-3 mb-4">
                        <div class="card h-100 food-card">
                            @if($relatedProduct->image)
                                <img src="{{ asset('storage/' . $relatedProduct->image) }}" class="card-img-top" alt="{{ $relatedProduct->name }}" style="height: 150px; object-fit: cover;">
                            @else
                                <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height: 150px;">
                                    <i class="fas fa-utensils fa-2x text-white"></i>
                                </div>
                            @endif
                            <div class="card-body">
                                <h6 class="card-title">{{ $relatedProduct->name }}</h6>
                                <p class="card-text text-muted small">{{ Str::limit($relatedProduct->description, 50) }}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-primary fw-bold">Rp {{ number_format($relatedProduct->price, 0, ',', '.') }}</span>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('menu.show', $relatedProduct->slug) }}" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($relatedProduct->stock > 0)
                                            <button onclick="addToCart({{ $relatedProduct->id }}, 1)" class="btn btn-primary btn-sm">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        @else
                                            <button class="btn btn-secondary btn-sm" disabled>Habis</button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    function addToCartWithDetails() {
        const productId = {{ $product->id }};
        const quantity = document.getElementById('quantity').value;
        const notes = document.getElementById('notes').value;
        
        if (quantity > {{ $product->stock }}) {
            alert('Jumlah melebihi stok yang tersedia!');
            return;
        }
        
        addToCart(productId, quantity, notes);
        
        // Reset form
        document.getElementById('quantity').value = 1;
        document.getElementById('notes').value = '';
    }
</script>
@endpush
