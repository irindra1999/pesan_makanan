@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<section class="py-5">
    <div class="container">
        <h4 class="mb-3">Detail Pesanan {{ $order->order_number }}</h4>
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif
        <div class="row">
            <div class="col-md-6">
                <div class="card mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Informasi Pelanggan</h5>
                        <p><strong>Nama:</strong> {{ $order->customer_name }}</p>
                        <p><strong>HP:</strong> {{ $order->customer_phone }}</p>
                        <p><strong>Alamat:</strong> {{ $order->customer_address }}</p>
                        <p><strong>Catatan:</strong> {{ $order->notes ?: '-' }}</p>
                    </div>
                </div>
                <div class="card mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Pembayaran</h5>
                        <p><strong>Metode:</strong> {{ strtoupper($order->payment_method) }}</p>
                        <p><strong>Status:</strong> {{ ucfirst($order->payment_status) }}</p>
                        @if ($order->payment_proof)
                            <p><strong>Bukti:</strong></p>
                            <img src="{{ asset('storage/'.$order->payment_proof) }}" alt="Bukti Pembayaran" class="img-fluid">
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Status Pesanan</h5>
                        <form method="POST" action="{{ route('admin.orders.update', $order) }}">
                            @csrf
                            @method('PATCH')
                            <div class="mb-3">
                                <label class="form-label">Status Pesanan</label>
                                <select name="status" class="form-select" required>
                                    @foreach (['pending','processing','delivered','completed','cancelled'] as $st)
                                        <option value="{{ $st }}" @selected($order->status==$st)>{{ ucfirst($st) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Status Pembayaran</label>
                                <select name="payment_status" class="form-select" required>
                                    @foreach (['pending','paid','failed'] as $pst)
                                        <option value="{{ $pst }}" @selected($order->payment_status==$pst)>{{ ucfirst($pst) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button class="btn btn-primary" type="submit">Simpan</button>
                            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Kembali</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Item Pesanan</h5>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Qty</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->orderItems as $item)
                                <tr>
                                    <td>{{ $item->product->name ?? 'Produk #'.$item->product_id }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                    <td>{{ $item->notes ?: '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="text-end">
                    <strong>Total: Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
