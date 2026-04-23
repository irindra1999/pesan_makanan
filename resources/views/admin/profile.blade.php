@extends('layouts.app')

@section('title', 'Profil Admin - Pengumuman SKL')

@section('content')
<div class="hero-section text-center py-4">
    <div class="container">
        <h2 class="fw-bold mb-0">Pengaturan Akun</h2>
        <p class="opacity-75">Perbarui informasi profil dan kata sandi administrator.</p>
    </div>
</div>

<div class="container py-5">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-md-8">
            <form action="{{ route('admin.profile.update') }}" method="POST">
                @csrf
                <!-- Profil Info -->
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <div class="card-header bg-white border-bottom-0 p-4">
                        <h5 class="fw-bold mb-0 text-primary"><i class="fas fa-user-circle me-2"></i> Informasi Profil</h5>
                    </div>
                    <div class="card-body p-4 p-md-5 pt-0">
                        <div class="row g-4">
                            <div class="col-12">
                                <label class="form-label fw-bold small text-muted text-uppercase">Nama Administrator</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                                @error('name') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold small text-muted text-uppercase">Email / Username</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                                @error('email') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Keamanan -->
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <div class="card-header bg-white border-bottom-0 p-4">
                        <h5 class="fw-bold mb-0 text-primary"><i class="fas fa-shield-alt me-2"></i> Keamanan & Kata Sandi</h5>
                    </div>
                    <div class="card-body p-4 p-md-5 pt-0">
                        <p class="text-muted small mb-4">Kosongkan jika tidak ingin mengubah kata sandi.</p>
                        <div class="row g-4">
                            <div class="col-12">
                                <label class="form-label fw-bold small text-muted text-uppercase">Password Lama</label>
                                <div class="input-group">
                                    <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" id="current_password">
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePass('current_password', this)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                @error('current_password') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">Password Baru</label>
                                <div class="input-group">
                                    <input type="password" name="new_password" class="form-control @error('new_password') is-invalid @enderror" id="new_password">
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePass('new_password', this)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                @error('new_password') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">Konfirmasi Password Baru</label>
                                <div class="input-group">
                                    <input type="password" name="new_password_confirmation" class="form-control" id="new_password_confirmation">
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePass('new_password_confirmation', this)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-primary rounded-pill px-5 py-3 fw-bold shadow-sm">
                        <i class="fas fa-save me-1"></i> Simpan Perubahan Akun
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@push('scripts')
<script>
    function togglePass(id, btn) {
        const input = document.getElementById(id);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
@endpush
@endsection
