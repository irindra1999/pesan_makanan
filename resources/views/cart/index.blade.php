@extends('layouts.app')

@section('title', 'Keranjang Belanja - Warung Makan')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">
                <i class="fas fa-shopping-cart me-2"></i>Keranjang Belanja
            </h2>
            
            @if(count($enrichedCart) > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Item</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                                <th>Catatan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($enrichedCart as $item)
                                <tr id="cart-item-{{ $item['id'] }}">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($item['image'])
                                                <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
                                            @else
                                                <div class="bg-secondary rounded d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                                    <i class="fas fa-utensils text-white"></i>
                                                </div>
                                            @endif
                                            <div class="ms-3">
                                                <h6 class="mb-0">{{ $item['name'] }}</h6>
                                                <small class="text-muted">{{ $item['category'] }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                                    <td>
                                        <div class="input-group input-group-sm" style="width: 120px;">
                                            <button class="btn btn-outline-secondary" onclick="updateQuantity({{ $item['id'] }}, -1)">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <input type="number" class="form-control text-center" value="{{ $item['quantity'] }}" 
                                                   id="quantity-{{ $item['id'] }}" min="1" max="{{ $item['stock'] }}">
                                            <button class="btn btn-outline-secondary" onclick="updateQuantity({{ $item['id'] }}, 1)">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                        <small class="text-muted d-block mt-1">Stok: {{ $item['stock'] }}</small>
                                    </td>
                                    <td class="fw-bold">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm" 
                                               id="notes-{{ $item['id'] }}" 
                                               value="{{ $item['notes'] ?? '' }}" 
                                               placeholder="Catatan..."
                                               onchange="updateNotes({{ $item['id'] }}, this.value)">
                                    </td>
                                    <td>
                                        <button onclick="removeFromCart({{ $item['id'] }})" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="3" class="text-end">Total:</th>
                                <th class="text-primary fw-bold" id="cart-total">Rp {{ number_format($total, 0, ',', '.') }}</th>
                                <th></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="row mt-4">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Informasi Tambahan</h5>
                                <div class="mb-3">
                                    <label for="order-notes" class="form-label">Catatan Pesanan (opsional)</label>
                                    <textarea class="form-control" id="order-notes" rows="3" placeholder="Contoh: Tolong antar sebelum jam 12 siang, dll." onchange="updateOrderNotes(this.value)">{{ session('order_notes') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Ringkasan Pesanan</h5>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Total Item:</span>
                                    <span class="fw-bold" id="total-items">{{ count($enrichedCart) }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-3">
                                    <span>Total Harga:</span>
                                    <span class="fw-bold text-primary" id="summary-total">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                                <div class="d-grid gap-2">
                                    <a href="{{ route('order.checkout') }}" class="btn btn-primary btn-lg">
                                        <i class="fas fa-credit-card me-2"></i>Lanjutkan ke Pembayaran
                                    </a>
                                    <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-plus me-2"></i>Tambah Menu Lain
                                    </a>
                                    <button onclick="clearCart()" class="btn btn-outline-danger">
                                        <i class="fas fa-trash me-2"></i>Kosongkan Keranjang
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-shopping-cart fa-5x text-muted mb-4"></i>
                    <h4 class="text-muted mb-3">Keranjang Belanja Kosong</h4>
                    <p class="text-muted mb-4">Silakan tambahkan menu ke dalam keranjang untuk melanjutkan pemesanan.</p>
                    <a href="{{ route('menu.index') }}" class="btn btn-primary">
                        <i class="fas fa-utensils me-2"></i>Lihat Menu
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function updateQuantity(productId, change) {
        const quantityInput = document.getElementById(`quantity-${productId}`);
        const currentQuantity = parseInt(quantityInput.value);
        const newQuantity = currentQuantity + change;
        
        if (newQuantity < 1) return;
        
        fetch(`/cart/update/${productId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                quantity: newQuantity
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || 'Gagal memperbarui jumlah');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan');
        });
    }

    function updateNotes(productId, notes) {
        fetch(`/cart/update/${productId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                notes: notes
            })
        })
        .then(response => response.json())
        .then(data => {
            if (!data.success) {
                alert(data.message || 'Gagal memperbarui catatan');
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }

    function updateOrderNotes(notes) {
        fetch('{{ route('cart.update-order-notes') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                order_notes: notes
            })
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }

    function removeFromCart(productId) {
        if (confirm('Apakah Anda yakin ingin menghapus item ini?')) {
            fetch(`/cart/remove/${productId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Gagal menghapus item');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan');
            });
        }
    }

    function clearCart() {
        if (confirm('Apakah Anda yakin ingin mengosongkan keranjang?')) {
            fetch('/cart/clear', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Gagal mengosongkan keranjang');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan');
            });
        }
    }

    // Simpan catatan pesanan ke session saat checkout
    document.addEventListener('DOMContentLoaded', function() {
        const checkoutButton = document.querySelector('a[href="{{ route('order.checkout') }}"]');
        if (checkoutButton) {
            checkoutButton.addEventListener('click', function(e) {
                e.preventDefault();
                const orderNotes = document.getElementById('order-notes').value;
                
                fetch('/cart/update-order-notes', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        order_notes: orderNotes
                    })
                })
                .then(() => {
                    window.location.href = '{{ route('order.checkout') }}';
                })
                .catch(error => {
                    console.error('Error:', error);
                    window.location.href = '{{ route('order.checkout') }}';
                });
            });
        }
    });
</script>
@endpush