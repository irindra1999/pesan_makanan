@extends('layouts.app')

@section('title', 'Dashboard Admin - Pengumuman SKL')

@section('content')
<div class="hero-section text-center py-4">
    <div class="container">
        <h2 class="fw-bold mb-0">Dashboard Admin</h2>
        <p class="opacity-75">Selamat datang di panel kendali Pengumuman SKL Online SMKN 1 Tegalbuleud..</p>
    </div>
</div>

<div class="container py-5">
    <!-- Statistics Row -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card food-card border-0 shadow-sm p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-4 text-primary">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 small text-uppercase fw-bold">Total Siswa</h6>
                        <h3 class="fw-bold mb-0">{{ $stats['total_students'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card food-card border-0 shadow-sm p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-success bg-opacity-10 p-3 rounded-4 text-success">
                        <i class="fas fa-user-check fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 small text-uppercase fw-bold">Lulus</h6>
                        <h3 class="fw-bold mb-0">{{ $stats['graduated'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card food-card border-0 shadow-sm p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-danger bg-opacity-10 p-3 rounded-4 text-danger">
                        <i class="fas fa-user-times fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 small text-uppercase fw-bold">Tidak Lulus</h6>
                        <h3 class="fw-bold mb-0">{{ $stats['not_graduated'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card food-card border-0 shadow-sm p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-warning bg-opacity-10 p-3 rounded-4 text-warning">
                        <i class="fas fa-user-shield fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 small text-uppercase fw-bold">Admin</h6>
                        <h3 class="fw-bold mb-0">{{ $stats['total_admin'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Access Menu -->
    <h5 class="fw-bold mb-4">Menu Kelola</h5>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card food-card h-100 border-0 shadow-sm overflow-hidden">
                <div class="card-body p-4">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-4 text-primary d-inline-block mb-3">
                        <i class="fas fa-user-graduate fa-2x"></i>
                    </div>
                    <h5 class="fw-bold">Manajemen Siswa</h5>
                    <p class="text-muted small">Kelola data siswa, import dari Excel, dan atur status kelulusan.</p>
                    <a href="{{ route('admin.students.index') }}" class="btn btn-primary w-100 rounded-pill mt-3">
                        Kelola Siswa <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card food-card h-100 border-0 shadow-sm overflow-hidden">
                <div class="card-body p-4">
                    <div class="bg-secondary bg-opacity-10 p-3 rounded-4 text-secondary d-inline-block mb-3">
                        <i class="fas fa-school fa-2x"></i>
                    </div>
                    <h5 class="fw-bold">Pengaturan Sekolah</h5>
                    <p class="text-muted small">Edit identitas sekolah, logo, tanda tangan, dan kop surat SKL.</p>
                    <a href="{{ route('admin.settings.index') }}" class="btn btn-secondary w-100 rounded-pill mt-3 text-white">
                        Pengaturan <i class="fas fa-cog ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card food-card h-100 border-0 shadow-sm overflow-hidden">
                <div class="card-body p-4">
                    <div class="bg-info bg-opacity-10 p-3 rounded-4 text-info d-inline-block mb-3">
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                    <h5 class="fw-bold">Waktu Pengumuman</h5>
                    <p class="text-muted small">Atur jadwal rilis pengumuman kelulusan secara otomatis.</p>
                    <a href="{{ route('admin.announcement.index') }}" class="btn btn-info w-100 rounded-pill mt-3 text-white">
                        Atur Waktu <i class="fas fa-calendar-alt ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card food-card h-100 border-0 shadow-sm overflow-hidden">
                <div class="card-body p-4">
                    <div class="bg-success bg-opacity-10 p-3 rounded-4 text-success d-inline-block mb-3">
                        <i class="fas fa-book fa-2x"></i>
                    </div>
                    <h5 class="fw-bold">Mata Pelajaran</h5>
                    <p class="text-muted small">Kelola kategori dan daftar mata pelajaran yang tampil di SKL.</p>
                    <a href="{{ route('admin.subjects.index') }}" class="btn btn-success w-100 rounded-pill mt-3 text-white">
                        Kelola Mapel <i class="fas fa-list ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card food-card h-100 border-0 shadow-sm overflow-hidden">
                <div class="card-body p-4">
                    <div class="bg-warning bg-opacity-10 p-3 rounded-4 text-warning d-inline-block mb-3">
                        <i class="fas fa-user-shield fa-2x"></i>
                    </div>
                    <h5 class="fw-bold">Akun Admin</h5>
                    <p class="text-muted small">Ubah username (email) dan kata sandi login administrator.</p>
                    <a href="{{ route('admin.profile') }}" class="btn btn-warning w-100 rounded-pill mt-3 text-white">
                        Kelola Akun <i class="fas fa-user-cog ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
