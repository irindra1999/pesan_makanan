@extends('layouts.app')

@section('title', 'Cek Kelulusan - Pengumuman SKL Online')

@section('content')
<div class="hero-section text-center">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3 animate-float">
    Pengumuman Kelulusan & SKL Online <br>
    <span class="fs-3">SMK NEGERI 1 TEGALBULEUD</span>
</h1>
        <p class="lead mb-4 opacity-75">Masukkan NIS / NISN Anda untuk melihat status kelulusan.</p>
        
        <div class="row justify-content-center mt-5" style="position: relative; z-index: 2;">
            <div class="col-md-6">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="card-body p-4 p-md-5">
                        <form action="{{ route('students.check') }}" method="POST">
                            @csrf
                            <div class="mb-4 text-start">
                                <label for="search" class="form-label fw-semibold text-muted small text-uppercase">NIS / NISN</label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                    <input type="text" name="search" id="search" class="form-control bg-light border-start-0 shadow-none" placeholder="Contoh: 12345" required>
                                </div>
                                @if(session('error'))
                                    <div class="text-danger small mt-2">
                                        <i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}
                                    </div>
                                @endif
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100 py-3 fw-bold">
                                <i class="fas fa-paper-plane me-2"></i> Cek Status Kelulusan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container py-5" id="alur">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Alur Pengecekan</h2>
        <p class="text-muted">Ikuti langkah-langkah berikut untuk mendapatkan SKL Anda.</p>
    </div>
    
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card food-card h-100 p-4 text-center">
                <div class="bg-primary bg-opacity-10 p-4 rounded-circle text-primary mx-auto mb-4" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-search fa-2x"></i>
                </div>
                <h4 class="fw-bold">1. Masukkan Data</h4>
                <p class="text-muted mb-0">Input NIS atau NISN, Anda pada form di atas.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card food-card h-100 p-4 text-center">
                <div class="bg-secondary bg-opacity-10 p-4 rounded-circle text-secondary mx-auto mb-4" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-user-check fa-2x"></i>
                </div>
                <h4 class="fw-bold">2. Verifikasi Data</h4>
                <p class="text-muted mb-0">Sistem akan mencocokkan data Anda dengan database sekolah.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card food-card h-100 p-4 text-center">
                <div class="bg-warning bg-opacity-10 p-4 rounded-circle text-warning mx-auto mb-4" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-file-download fa-2x"></i>
                </div>
                <h4 class="fw-bold">3. Unduh SKL</h4>
                <p class="text-muted mb-0">Jika dinyatakan Lulus, Anda dapat langsung mengunduh SKL (PDF).</p>
            </div>
        </div>
    </div>
</div>

<div class="bg-light py-5" id="bantuan">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4">Butuh Bantuan?</h2>
                <p class="text-muted lead mb-4">Jika Anda mengalami kendala saat pengecekan atau terdapat kesalahan data, silakan hubungi bagian admin sekolah.</p>
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-white shadow-sm p-3 rounded-4 text-primary">
                            <i class="fab fa-whatsapp fa-2x"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold">WhatsApp</h6>
                            <p class="mb-0 text-muted">+62 812 3456 7890</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-white shadow-sm p-3 rounded-4 text-danger">
                            <i class="fas fa-envelope fa-2x"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold">Email Support</h6>
                            <p class="mb-0 text-muted">smkn1tegalbuleud@yahoo.co.id</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mt-5 mt-lg-0">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h5 class="fw-bold mb-3">Pertanyaan Sering Diajukan (FAQ)</h5>
                    <div class="accordion accordion-flush" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    Kapan pengumuman dibuka?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted">
                                    Sesuai instruksi Dinas Pendidikan, pengumuman akan dibuka secara serentak sesuai tanggal yang ditentukan.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    Bagaimana jika data saya tidak ditemukan?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted">
                                    Pastikan nomor yang Anda masukkan sudah benar. Jika masih tidak ditemukan, hubungi admin sekolah.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
