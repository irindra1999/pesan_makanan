@extends('layouts.app')

@section('title', 'Status Pesanan - Warung Makan')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">
                <i class="fas fa-search me-2"></i>Cek Status Pesanan
            </h2>
            
            <!-- Search Form -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" action="{{ route('order.status') }}">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="order_number" class="form-label">Nomor Pesanan</label>
                                <input type="text" class="form-control" id="order_number" name="order_number" 
                                       value="{{ request('order_number') }}" placeholder="Contoh: ORD-20241201-0001" required>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Nomor HP</label>
                                <input type="tel" class="form-control" id="phone" name="phone" 
                                       value="{{ request('phone') }}" placeholder="Contoh: 081234567890" required>
                            </div>
                        </div>
                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-2"></i>Cek Status
                            </button>
                            @if(request('order_number'))
                                <a href="{{ route('order.status') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-2"></i>Reset
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <!-- Order Status Result -->
            @if(isset($order))
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Detail Pesanan #{{ $order->order_number }}</h5>
                        <span class="badge bg-{{ 
                            $order->status == 'pending' ? 'warning' : 
                            ($order->status == 'processing' ? 'info' : 
                            ($order->status == 'delivered' ? 'success' : 
                            ($order->status == 'cancelled' ? 'danger' : 'secondary')))
                        }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6>Informasi Pemesan</h6>
                                <p class="mb-1"><strong>Nama:</strong> {{ $order->customer_name }}</p>
                                <p class="mb-1"><strong>No HP:</strong> {{ $order->customer_phone }}</p>
                                <p class="mb-1"><strong>Alamat:</strong> {{ $order->customer_address }}</p>
                                @if($order->notes)
                                    <p class="mb-1"><strong>Catatan:</strong> {{ $order->notes }}</p>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <h6>Informasi Pesanan</h6>
                                <p class="mb-1"><strong>Tanggal:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                                <p class="mb-1"><strong>Metode Pembayaran:</strong> 
                                    {{ $order->payment_method == 'cod' ? 'Bayar di Tempat' : 'Transfer Bank' }}
                                </p>
                                <p class="mb-1"><strong>Status Pembayaran:</strong> 
                                    <span class="badge bg-{{ $order->payment_status == 'paid' ? 'success' : 'warning' }}">
                                        {{ $order->payment_status == 'paid' ? 'Sudah Dibayar' : 'Belum Dibayar' }}
                                    </span>
                                </p>
                                <p class="mb-1"><strong>Total:</strong> Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                            </div>
                        </div>

                        <!-- Order Items -->
                        <h6>Daftar Pesanan</h6>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th>Produk</th>
                                        <th>Jumlah</th>
                                        <th>Harga</th>
                                        <th>Subtotal</th>
                                        <th>Catatan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->orderItems as $item)
                                        <tr>
                                            <td>{{ $item->product->name }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                            <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                            <td>{{ $item->notes ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="table-light">
                                        <th colspan="3" class="text-end">Total:</th>
                                        <th>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <!-- Payment Proof Upload -->
                        @if($order->payment_method == 'transfer' && $order->payment_status != 'paid')
                            <div class="mt-4">
                                <h6>Upload Bukti Transfer</h6>
                                @if(!$order->payment_proof)
                                    <form method="POST" action="{{ route('order.upload-payment', $order->order_number) }}" enctype="multipart/form-data">
                                        @csrf
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <input type="file" class="form-control" name="payment_proof" accept="image/*" required>
                                                <small class="text-muted">Format: JPG, PNG, GIF. Maksimal 2MB</small>
                                            </div>
                                            <div class="col-md-6">
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-upload me-2"></i>Upload Bukti
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                @else
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle me-2"></i>Bukti transfer sudah diupload dan sedang diverifikasi.
                                    </div>
                                @endif
                            </div>
                        @endif

                        <!-- Order Timeline -->
                        <div class="mt-4">
                            <h6>Status Pesanan</h6>
                            <div class="progress mb-3" style="height: 8px;">
                                <div class="progress-bar" role="progressbar" 
                                     style="width: {{ 
                                        $order->status == 'pending' ? '25%' : 
                                        ($order->status == 'processing' ? '50%' : 
                                        ($order->status == 'delivered' ? '100%' : '0%'))
                                     }}"
                                     aria-valuenow="{{ 
                                        $order->status == 'pending' ? '25' : 
                                        ($order->status == 'processing' ? '50' : 
                                        ($order->status == 'delivered' ? '100' : '0'))
                                     }}" 
                                     aria-valuemin="0" aria-valuemax="100">
                                </div>
                            </div>
                            <div class="row text-center">
                                <div class="col-3">
                                    <i class="fas fa-clock fa-2x {{ $order->status != 'cancelled' ? 'text-primary' : 'text-muted' }}"></i>
                                    <p class="small mt-1 {{ $order->status == 'pending' ? 'fw-bold' : '' }}">Menunggu</p>
                                </div>
                                <div class="col-3">
                                    <i class="fas fa-cooking fa-2x {{ in_array($order->status, ['processing', 'delivered']) ? 'text-primary' : 'text-muted' }}"></i>
                                    <p class="small mt-1 {{ $order->status == 'processing' ? 'fw-bold' : '' }}">Diproses</p>
                                </div>
                                <div class="col-3">
                                    <i class="fas fa-truck fa-2x {{ $order->status == 'delivered' ? 'text-primary' : 'text-muted' }}"></i>
                                    <p class="small mt-1 {{ $order->status == 'delivered' ? 'fw-bold' : '' }}">Dikirim</p>
                                </div>
                                <div class="col-3">
                                    <i class="fas fa-check-circle fa-2x {{ $order->status == 'delivered' ? 'text-success' : 'text-muted' }}"></i>
                                    <p class="small mt-1 {{ $order->status == 'delivered' ? 'fw-bold' : '' }}">Selesai</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @elseif(request('order_number'))
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Pesanan tidak ditemukan. Pastikan nomor pesanan dan nomor HP sesuai.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto-format phone number
    document.getElementById('phone').addEventListener('input', function(e) {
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