@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<section class="py-5 dashboard-section">
    <div class="container">
        <h3 class="mb-4">Dashboard Admin</h3>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card food-card">
                    <div class="card-body">
                        <h5 class="card-title">Produk</h5>
                        <p class="card-text">Kelola daftar produk dan stok.</p>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-primary">Kelola Produk</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card food-card">
                    <div class="card-body">
                        <h5 class="card-title">Pesanan</h5>
                        <p class="card-text">Pantau dan proses pesanan pelanggan.</p>
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-primary">Kelola Pesanan</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card food-card">
                    <div class="card-body">
                        <h5 class="card-title">Kategori</h5>
                        <p class="card-text">Tambah dan atur kategori produk.</p>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-primary">Kelola Kategori</a>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</section>
@endsection
