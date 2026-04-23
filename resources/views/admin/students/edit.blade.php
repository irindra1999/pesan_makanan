@extends('layouts.app')

@section('title', 'Edit Siswa - Pengumuman SKL')

@section('content')
<div class="hero-section text-center py-4">
    <div class="container">
        <h2 class="fw-bold mb-0">Edit Data Siswa</h2>
        <p class="opacity-75">Perbarui informasi data siswa di bawah ini.</p>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-bottom-0 p-4">
                    <h5 class="fw-bold mb-0 text-primary"><i class="fas fa-edit me-2"></i> Formulir Edit Data Siswa</h5>
                </div>
                <div class="card-body p-4 p-md-5 pt-0">
                    <form action="{{ route('admin.students.update', $student) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row g-4">
                            <div class="col-12">
                                <label class="form-label fw-bold small text-muted text-uppercase">Nama Lengkap Siswa</label>
                                <input type="text" name="name" class="form-control form-control-lg @error('name') is-invalid @enderror" placeholder="Contoh: Budi Santoso" value="{{ old('name', $student->name) }}" required>
                                @error('name') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">Tempat Lahir</label>
                                <input type="text" name="birth_place" class="form-control @error('birth_place') is-invalid @enderror" placeholder="Contoh: Sukabumi" value="{{ old('birth_place', $student->birth_place) }}">
                                @error('birth_place') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">Tanggal Lahir</label>
                                <input type="date" name="birth_date" class="form-control @error('birth_date') is-invalid @enderror" value="{{ old('birth_date', $student->birth_date ? $student->birth_date->format('Y-m-d') : '') }}">
                                @error('birth_date') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">NIS</label>
                                <input type="text" name="nis" class="form-control @error('nis') is-invalid @enderror" placeholder="Nomor Induk Siswa" value="{{ old('nis', $student->nis) }}" required>
                                @error('nis') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">NISN</label>
                                <input type="text" name="nisn" class="form-control @error('nisn') is-invalid @enderror" placeholder="Nomor Induk Siswa Nasional" value="{{ old('nisn', $student->nisn) }}" required>
                                @error('nisn') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">Nama Orang Tua / Wali</label>
                                <input type="text" name="guardian_name" class="form-control @error('guardian_name') is-invalid @enderror" placeholder="Contoh: Ahmad Santoso" value="{{ old('guardian_name', $student->guardian_name) }}">
                                @error('guardian_name') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">Kelas</label>
                                <input type="text" name="class" class="form-control @error('class') is-invalid @enderror" placeholder="Contoh: XII IPA 1" value="{{ old('class', $student->class) }}" required>
                                @error('class') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">Jurusan</label>
                                <input type="text" name="major" class="form-control @error('major') is-invalid @enderror" placeholder="Contoh: IPA" value="{{ old('major', $student->major) }}" required>
                                @error('major') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">Status Kelulusan</label>
                                <select name="graduation_status" class="form-select @error('graduation_status') is-invalid @enderror" required>
                                    <option value="Lulus" {{ old('graduation_status', $student->graduation_status) == 'Lulus' ? 'selected' : '' }}>Lulus</option>
                                    <option value="Tidak Lulus" {{ old('graduation_status', $student->graduation_status) == 'Tidak Lulus' ? 'selected' : '' }}>Tidak Lulus</option>
                                </select>
                                @error('graduation_status') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12 mt-4">
                                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3"><i class="fas fa-graduation-cap me-2"></i> Nilai Mata Pelajaran</h6>
                                @foreach($categories as $category)
                                    <div class="mb-4">
                                        <label class="form-label fw-bold text-primary small text-uppercase">{{ $category->name }}</label>
                                        <div class="row g-3">
                                            @foreach($category->subjects as $subject)
                                                <div class="col-md-4">
                                                    <label class="form-label small text-muted text-uppercase fw-bold">{{ $subject->name }}</label>
                                                    <input type="number" step="0.01" name="grades[{{ $subject->id }}]" class="form-control" value="{{ old('grades.'.$subject->id, $studentGrades[$subject->id] ?? '') }}">
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">Rata-rata Nilai Akhir</label>
                                <input type="number" step="0.01" name="average_grade" class="form-control @error('average_grade') is-invalid @enderror" placeholder="Contoh: 85.50" value="{{ old('average_grade', $student->average_grade) }}">
                                @error('average_grade') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold small text-muted text-uppercase">Tanggal Rilis (Opsional)</label>
                                <input type="date" name="release_date" class="form-control @error('release_date') is-invalid @enderror" value="{{ old('release_date', $student->release_date ? $student->release_date->format('Y-m-d') : '') }}">
                                <div class="form-text small text-muted mt-1"><i class="fas fa-info-circle me-1"></i> Biarkan kosong jika ingin mengikuti pengaturan waktu global.</div>
                                @error('release_date') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="mt-5 d-flex gap-2">
                            <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-bold shadow-sm">
                                <i class="fas fa-save me-1"></i> Perbarui Data
                            </button>
                            <a href="{{ route('admin.students.index') }}" class="btn btn-light rounded-pill px-5 py-2 fw-bold">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
