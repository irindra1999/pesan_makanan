@extends('layouts.app')

@section('title', 'Hasil Kelulusan - ' . $student->name)

@section('content')
<div class="hero-section text-center">
    <div class="container">
        <h1 class="display-5 fw-bold mb-3">Hasil Status Kelulusan</h1>
        <p class="lead mb-4 opacity-75">Data Siswa dan Status Kelulusan Anda.</p>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header bg-white border-bottom-0 py-4 px-4 px-md-5">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle text-primary">
                            <i class="fas fa-user-graduate fa-2x"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-0 text-primary">Informasi Siswa</h3>
                            <p class="text-muted mb-0 small text-uppercase fw-semibold">Pengecekan Berhasil</p>
                        </div>
                    </div>
                </div>
                
                <div class="card-body p-4 p-md-5 bg-light bg-opacity-50">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="small text-muted text-uppercase fw-bold mb-1">Nama Lengkap</label>
                                <p class="h5 fw-bold text-dark">{{ $student->name }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="small text-muted text-uppercase fw-bold mb-1">NIS / NISN</label>
                                <p class="h5 fw-bold text-dark">{{ $student->nis }} / {{ $student->nisn }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="small text-muted text-uppercase fw-bold mb-1">Nama Orang Tua / Wali</label>
                                <p class="h5 fw-bold text-dark">{{ $student->guardian_name ?: '-' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="small text-muted text-uppercase fw-bold mb-1">Kelas</label>
                                <p class="h5 fw-bold text-dark">{{ $student->class }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="small text-muted text-uppercase fw-bold mb-1">Jurusan</label>
                                <p class="h5 fw-bold text-dark">{{ $student->major }}</p>
                            </div>
                            @if($student->average_grade)
                            <div class="mb-3">
                                <label class="small text-muted text-uppercase fw-bold mb-1">Rata-rata Nilai</label>
                                <p class="h5 fw-bold text-primary">{{ number_format($student->average_grade, 2, ',', '.') }}</p>
                            </div>
                            @endif
                            <div class="mb-3">
                                <label class="small text-muted text-uppercase fw-bold mb-1">Tanggal Rilis</label>
                                <p class="h5 fw-bold text-dark">{{ isset($letterDate) && $letterDate ? $letterDate->format('d F Y') : '-' }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <hr class="my-5 border-2 border-primary border-opacity-10">
                    
                    <div class="text-center">
                        <label class="small text-muted text-uppercase fw-bold mb-3 d-block">Status Kelulusan</label>
                        @if($student->graduation_status == 'Lulus')
                            <div class="bg-success bg-opacity-10 p-4 rounded-4 border border-success border-opacity-25 mb-5">
                                <h1 class="display-3 fw-bold text-success mb-2 animate-float">LULUS</h1>
                                <p class="text-success mb-0 lead fw-semibold">Selamat atas keberhasilan Anda!</p>
                            </div>
                            
                            <div class="row g-4 align-items-center">
                                <div class="col-md-4 text-center">
                                    <div class="bg-white p-3 rounded-4 shadow-sm d-inline-block">
                                        <!-- Placeholder for QR Code -->
                                        <div class="bg-light d-flex align-items-center justify-content-center rounded-3 border" style="width: 140px; height: 140px;">
                                            <i class="fas fa-qrcode fa-5x text-muted"></i>
                                        </div>
                                        <p class="small text-muted mt-2 mb-0 fw-semibold">Scan Verifikasi</p>
                                    </div>
                                </div>
                                <div class="col-md-8 text-md-start">
                                    <h5 class="fw-bold text-dark">Unduh SKL Digital</h5>
                                    <p class="text-muted small">Surat Keterangan Lulus (SKL) digital ini sudah dilengkapi dengan QR Code verifikasi keamanan.</p>
                                    <a href="{{ route('students.download', $student->qr_code_token) }}" class="btn btn-primary btn-lg w-100 py-3 fw-bold rounded-4">
                                        <i class="fas fa-file-pdf me-2"></i> Download / Cetak SKL (PDF)
                                    </a>
                                </div>
                            </div>
                        @else
                            <div class="bg-danger bg-opacity-10 p-4 rounded-4 border border-danger border-opacity-25 mb-5">
                                <h1 class="display-3 fw-bold text-danger mb-2">TIDAK LULUS</h1>
                                <p class="text-danger mb-0 lead fw-semibold">Silakan hubungi bagian kurikulum untuk informasi lebih lanjut.</p>
                            </div>
                        @endif
                    </div>
                </div>
                
                <div class="card-footer bg-white border-top-0 py-4 px-5 text-center">
                    <a href="{{ route('home') }}" class="btn btn-outline-primary px-5 fw-bold rounded-pill">
                        <i class="fas fa-arrow-left me-2"></i> Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
