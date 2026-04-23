@extends('layouts.app')

@section('title', 'Waktu Pengumuman - Pengumuman SKL')

@section('content')
<div class="hero-section text-center py-4">
    <div class="container">
        <h2 class="fw-bold mb-0">Waktu Pengumuman</h2>
        <p class="opacity-75">Atur tanggal & jam rilis pengumuman kelulusan.</p>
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
            <form action="{{ route('admin.announcement.update') }}" method="POST">
                @csrf
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-header bg-white border-bottom-0 p-4">
                        <h5 class="fw-bold mb-0 text-info"><i class="fas fa-clock me-2"></i> Pengaturan Waktu Pengumuman</h5>
                    </div>
                    <div class="card-body p-4 p-md-5 pt-0">
                        <div class="row g-4">
                            <div class="col-12">
                                <label class="form-label fw-bold small text-muted text-uppercase">Tanggal & Jam Rilis</label>
                                <input type="datetime-local" name="release_date" class="form-control @error('release_date') is-invalid @enderror" value="{{ old('release_date', $setting->release_date ? $setting->release_date->format('Y-m-d\\TH:i') : '') }}">
                                <div class="form-text small text-muted mt-1"><i class="fas fa-info-circle me-1"></i> Sebelum waktu ini, siswa tidak bisa cek kelulusan.</div>
                                @error('release_date') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="mt-5 text-center">
                            <button type="submit" class="btn btn-primary rounded-pill px-5 py-3 fw-bold shadow-sm">
                                <i class="fas fa-save me-1"></i> Simpan Waktu Pengumuman
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

