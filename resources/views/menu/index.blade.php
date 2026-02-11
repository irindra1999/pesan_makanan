@extends('layouts.app')

@section('title', 'Menu - Warung Makan')

@section('content')
<div class="container py-5">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Daftar Menu</h1>
            <p class="text-muted">Pilih makanan dan minuman favoritmu</p>
        </div>
        <div class="col-md-4">
            <form method="GET" action="{{ route('menu.index') }}" class="d-flex">
                <input type="text" name="search" class="form-control me-2" placeholder="Cari menu..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i>
                </button>
            </form>
        </div>
    </div>

    <div class="row">
        <!-- Sidebar Categories -->
        <div class="col-md-3 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Kategori</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('menu.index') }}" class="list-group-item list-group-item-action {{ !request('category') ? 'active' : '' }}">
                        Semua Kategori
                    </a>
                    @foreach($categories as $category)
                        <a href="{{ route('menu.index', ['category' => $category->slug]) }}" 
                           class="list-group-item list-group-item-action {{ request('category') == $category->slug ? 'active' : '' }}">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="col-md-9">
            @if($products->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-utensils fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Menu tidak ditemukan</h5>
                    <p class="text-muted">Coba kata kunci lain atau lihat semua menu</p>
                    <a href="{{ route('menu.index') }}" class="btn btn-primary">Lihat Semua Menu</a>
                </div>
            @else
                <div class="row">
                    @foreach($products as $product)
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 food-card position-relative">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                                @else
                                    <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                                        <i class="fas fa-utensils fa-3x text-white"></i>
                                    </div>
                                @endif
                                @if($product->stock <= 0)
                                    <span class="badge bg-danger position-absolute top-0 start-0 m-2">Habis</span>
                                @endif
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6 class="card-title mb-0">{{ $product->name }}</h6>
                                        <span class="category-badge">{{ $product->category->name }}</span>
                                    </div>
                                    <p class="card-text text-muted small flex-grow-1">{{ Str::limit($product->description, 80) }}</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-primary fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('menu.show', $product->slug) }}" class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if($product->stock > 0)
                                                <button onclick="addToCart({{ $product->id }}, 1)" class="btn btn-primary btn-sm">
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

                <!-- Pagination -->
                <div class="d-flex justify-content-center">
                    {{ $products->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
