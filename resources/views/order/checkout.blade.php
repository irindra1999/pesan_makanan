@extends('layouts.app')

@section('title', 'Checkout - Warung Makan')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">
                <i class="fas fa-credit-card me-2"></i>Checkout Pesanan
            </h2>
            
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('cart.index') }}">Keranjang</a></li>
                    <li class="breadcrumb-item active">Checkout</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <!-- Order Summary -->
        <div class="col-md-4 order-md-2 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Ringkasan Pesanan</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @foreach($cartWithSubtotal as $item)
                            <li class="list-group-item d-flex justify-content-between lh-condensed">
                                <div>
                                    <h6 class="my-0">{{ $item['name'] }}</h6>
                                    <small class="text-muted">Jumlah: {{ $item['quantity'] }}</small>
                                    @if($item['notes'])
                                        <br><small class="text-muted">Catatan: {{ $item['notes'] }}</small>
                                    @endif
                                </div>
                                <span class="text-muted">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                            </li>
                        @endforeach
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Total</span>
                            <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
                        </li>
                    </ul>
                </div>
            </div>

            @if(session('order_notes'))
                <div class="card mt-3">
                    <div class="card-header">
                        <h6 class="mb-0">Catatan Pesanan</h6>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">{{ session('order_notes') }}</p>
                    </div>
                </div>
            @endif
        </div>

        <!-- Checkout Form -->
        <div class="col-md-8 order-md-1">
            <form id="checkout-form" method="POST" action="{{ route('order.store') }}" enctype="multipart/form-data">
                @csrf
                
                <!-- Customer Information -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Data Pemesan</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="customer_name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('customer_name') is-invalid @enderror" 
                                       id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required>
                                @error('customer_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="customer_phone" class="form-label">Nomor HP <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control @error('customer_phone') is-invalid @enderror" 
                                       id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}" required>
                                @error('customer_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="customer_address" class="form-label">Alamat Pengantaran <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('customer_address') is-invalid @enderror" 
                                      id="customer_address" name="customer_address" rows="3" required>{{ old('customer_address') }}</textarea>
                            @error('customer_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="notes" class="form-label">Catatan Tambahan (opsional)</label>
                            <textarea class="form-control" id="notes" name="notes" rows="2" 
                                      placeholder="Contoh: Tolong antar sebelum jam 12 siang, dll.">{{ old('notes', session('order_notes')) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Metode Pembayaran</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod" 
                                   {{ old('payment_method', 'cod') == 'cod' ? 'checked' : '' }}>
                            <label class="form-check-label" for="cod">
                                <strong>Bayar di Tempat (COD)</strong>
                                <br><small class="text-muted">Bayar saat makanan sampai di tempat Anda</small>
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" id="transfer" value="transfer" 
                                   {{ old('payment_method') == 'transfer' ? 'checked' : '' }}>
                            <label class="form-check-label" for="transfer">
                                <strong>Transfer Bank</strong>
                                <br><small class="text-muted">Transfer ke rekening BCA 1234567890 a.n. Warung Makan</small>
                            </label>
                        </div>

                        <!-- Payment Proof Upload -->
                        <div id="payment-proof-section" class="mt-3 {{ old('payment_method') != 'transfer' ? 'd-none' : '' }}">
                            <label for="payment_proof" class="form-label">Upload Bukti Transfer <span class="text-danger">*</span></label>
                            <input type="file" class="form-control @error('payment_proof') is-invalid @enderror" 
                                   id="payment_proof" name="payment_proof" accept="image/*">
                            <small class="text-muted">Format: JPG, PNG, GIF. Maksimal 2MB</small>
                            @error('payment_proof')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-check-circle me-2"></i>Buat Pesanan
                    </button>
                    <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali ke Keranjang
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Toggle payment proof upload
    document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const paymentProofSection = document.getElementById('payment-proof-section');
            const paymentProofInput = document.getElementById('payment_proof');
            
            if (this.value === 'transfer') {
                paymentProofSection.classList.remove('d-none');
                paymentProofInput.required = true;
            } else {
                paymentProofSection.classList.add('d-none');
                paymentProofInput.required = false;
            }
        });
    });

    // Form validation
    document.getElementById('checkout-form').addEventListener('submit', function(e) {
        const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
        const paymentProof = document.getElementById('payment_proof');
        
        if (paymentMethod === 'transfer' && !paymentProof.files.length) {
            e.preventDefault();
            alert('Silakan upload bukti transfer terlebih dahulu');
            return;
        }

        // Validate phone number (Indonesian format)
        const phone = document.getElementById('customer_phone').value;
        const phoneRegex = /^[0-9]{10,13}$/;
        if (!phoneRegex.test(phone.replace(/[^0-9]/g, ''))) {
            e.preventDefault();
            alert('Nomor HP tidak valid. Harap masukkan 10-13 digit angka.');
            return;
        }
    });

    // Auto-format phone number
    document.getElementById('customer_phone').addEventListener('input', function(e) {
        let value = e.target.value.replace(/[^0-9]/g, '');
        if (value.startsWith('0')) {
            value = value.substring(0, 13);
        } else if (value.startsWith('62')) {
            value = '0' + value.substring(2, 15);
        }
        e.target.value = value;
    });
</script>
@endpush