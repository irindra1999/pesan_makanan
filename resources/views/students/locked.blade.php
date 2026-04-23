@extends('layouts.app')

@section('title', 'Pengumuman Belum Dibuka')

@section('content')
<div class="hero-section text-center py-4">
    <div class="container">
        <h2 class="fw-bold mb-0">Pengumuman Belum Dibuka</h2>
        <p class="opacity-75 mb-0">Silakan menunggu sampai waktu rilis pengumuman.</p>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-4 p-md-5 text-center">
                    <div class="bg-warning bg-opacity-10 p-4 rounded-4 border border-warning border-opacity-25 mb-4">
                        <h4 class="fw-bold text-warning mb-2">Akses Ditutup Sementara</h4>
                        <p class="text-muted mb-0">
                            Pengumuman dapat diakses mulai:
                            <span class="fw-bold">{{ $releaseAt->format('d-m-Y H:i') }}</span>
                        </p>
                    </div>

                    <a href="{{ route('home') }}" class="btn btn-primary rounded-pill px-5 fw-bold">
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

