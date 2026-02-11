@extends('layouts.app')

@section('title', 'Pesanan Berhasil - Warung Makan')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="text-center">
                <div class="mb-4">
                    <i class="fas fa-check-circle fa-5x text-success"></i>
                </div>
                <h2 class="mb-3">Pesanan Berhasil Dibuat!</h2>
                <p class="lead mb-4">
                    Terima kasih atas pesanan Anda. Pesanan Anda sedang kami proses dan akan segera dikirim.
                </p>

                <!-- Order Details -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Detail Pesanan #{{ $order->order_number }}</h5>
                    </div>
                    <div class="card-body text-start">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h6>Informasi Pemesan</h6>
                                <p class="mb-1"><strong>Nama:</strong> {{ $order->customer_name }}</p>
                                <p class="mb-1"><strong>No HP:</strong> {{ $order->customer_phone }}</p>
                                <p class="mb-1"><strong>Alamat:</strong> {{ $order->customer_address }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6>Informasi Pesanan</h6>
                                <p class="mb-1"><strong>Tanggal:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                                <p class="mb-1"><strong>Metode Pembayaran:</strong> 
                                    {{ $order->payment_method == 'cod' ? 'Bayar di Tempat' : 'Transfer Bank' }}
                                </p>
                                <p class="mb-1"><strong>Total:</strong> Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                            </div>
                        </div>

                        <h6>Daftar Pesanan</h6>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th>Produk</th>
                                        <th>Jumlah</th>
                                        <th>Harga</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->orderItems as $item)
                                        <tr>
                                            <td>{{ $item->product->name }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                            <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="table-light">
                                        <th colspan="3" class="text-end">Total:</th>
                                        <th>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Payment Instructions -->
                @if($order->payment_method == 'transfer' && $order->payment_status != 'paid')
                    <div class="card mb-4">
                        <div class="card-header bg-warning">
                            <h5 class="mb-0">
                                <i class="fas fa-info-circle me-2"></i>Instruksi Pembayaran
                            </h5>
                        </div>
                        <div class="card-body">
                            <p class="mb-3">Silakan transfer ke rekening berikut:</p>
                            <div class="alert alert-info">
                                <h6 class="mb-2">Bank BCA</h6>
                                <p class="mb-1"><strong>No Rekening:</strong> 1234567890</p>
                                <p class="mb-1"><strong>Atas Nama:</strong> Warung Makan</p>
                                <p class="mb-0"><strong>Jumlah:</strong> Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                            </div>
                            <p class="mb-3">Setelah transfer, silakan upload bukti transfer di halaman status pesanan.</p>
                            <a href="{{ route('order.status', ['order_number' => $order->order_number, 'phone' => $order->customer_phone]) }}" class="btn btn-primary">
                                <i class="fas fa-upload me-2"></i>Upload Bukti Transfer
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Action Buttons -->
                <div class="d-flex gap-3 justify-content-center">
                    <a href="{{ route('order.status', ['order_number' => $order->order_number, 'phone' => $order->customer_phone]) }}" class="btn btn-outline-primary">
                        <i class="fas fa-search me-2"></i>Cek Status Pesanan
                    </a>
                    <a href="{{ route('menu.index') }}" class="btn btn-primary">
                        <i class="fas fa-utensils me-2"></i>Pesan Lagi
                    </a>
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-home me-2"></i>Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Copy order number to clipboard
    function copyOrderNumber() {
        navigator.clipboard.writeText('{{ $order->order_number }}').then(function() {
            alert('Nomor pesanan berhasil disalin!');
        }, function(err) {
            console.error('Could not copy text: ', err);
        });
    }
</script>
@endpush