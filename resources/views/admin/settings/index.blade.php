@extends('layouts.app')

@section('title', 'Pengaturan Sekolah - Pengumuman SKL')

@section('content')
<div class="hero-section text-center py-4">
    <div class="container">
        <h2 class="fw-bold mb-0">Pengaturan Sekolah</h2>
        <p class="opacity-75">Kelola identitas sekolah, kop surat, dan titimangsa surat SKL.</p>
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
        <div class="col-md-10">
            <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <div class="card-header bg-white border-bottom-0 p-4">
                        <h5 class="fw-bold mb-0 text-primary"><i class="fas fa-school me-2"></i> Identitas Sekolah & Kop Surat</h5>
                    </div>
                    <div class="card-body p-4 p-md-5 pt-0">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">Kop Atas Baris 1</label>
                                <input type="text" name="kop_line_1" class="form-control @error('kop_line_1') is-invalid @enderror" value="{{ old('kop_line_1', $setting->kop_line_1) }}" placeholder="Contoh: PEMERINTAH PROVINSI JAWA BARAT">
                                @error('kop_line_1') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">Kop Atas Baris 2</label>
                                <input type="text" name="kop_line_2" class="form-control @error('kop_line_2') is-invalid @enderror" value="{{ old('kop_line_2', $setting->kop_line_2) }}" placeholder="Contoh: DINAS PENDIDIKAN">
                                @error('kop_line_2') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">Kop Atas Baris 3</label>
                                <input type="text" name="kop_line_3" class="form-control @error('kop_line_3') is-invalid @enderror" value="{{ old('kop_line_3', $setting->kop_line_3) }}" placeholder="Contoh: NAMA SEKOLAH/KOTA">
                                @error('kop_line_3') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">Logo Kiri (PNG/JPG)</label>
                                @if($setting->kop_logo_left)
                                    <div class="mb-2 d-flex align-items-center">
                                        <img src="{{ asset('storage/'.$setting->kop_logo_left) }}" alt="Logo Kiri" style="height:64px" class="me-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="remove_kop_logo_left" id="remove_kop_logo_left" value="1">
                                            <label class="form-check-label text-danger small" for="remove_kop_logo_left">
                                                Hapus Logo
                                            </label>
                                        </div>
                                    </div>
                                @endif
                                <input type="file" name="kop_logo_left" class="form-control @error('kop_logo_left') is-invalid @enderror" accept="image/*">
                                @error('kop_logo_left') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">Logo Kanan (PNG/JPG)</label>
                                @if($setting->kop_logo_right)
                                    <div class="mb-2 d-flex align-items-center">
                                        <img src="{{ asset('storage/'.$setting->kop_logo_right) }}" alt="Logo Kanan" style="height:64px" class="me-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="remove_kop_logo_right" id="remove_kop_logo_right" value="1">
                                            <label class="form-check-label text-danger small" for="remove_kop_logo_right">
                                                Hapus Logo
                                            </label>
                                        </div>
                                    </div>
                                @endif
                                <input type="file" name="kop_logo_right" class="form-control @error('kop_logo_right') is-invalid @enderror" accept="image/*">
                                @error('kop_logo_right') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold small text-muted text-uppercase">Teks Pembuka SKL (Intro)</label>
                                <textarea name="skl_intro_text" class="form-control @error('skl_intro_text') is-invalid @enderror" rows="2" placeholder="Contoh: Kepala [SCHOOL_NAME] Tahun Pelajaran [YEAR_START]/[YEAR_END], dengan berdasarkan :">{{ old('skl_intro_text', $setting->skl_intro_text) }}</textarea>
                                <div class="form-text small text-muted mt-1"><i class="fas fa-info-circle me-1"></i> Placeholder: [SCHOOL_NAME], [YEAR_START], [YEAR_END]</div>
                                @error('skl_intro_text') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold small text-muted text-uppercase">Nama Sekolah (Kop Surat)</label>
                                <input type="text" name="school_name" class="form-control @error('school_name') is-invalid @enderror" value="{{ old('school_name', $setting->school_name) }}" required>
                                @error('school_name') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold small text-muted text-uppercase">Alamat Sekolah</label>
                                <textarea name="school_address" class="form-control @error('school_address') is-invalid @enderror" rows="2">{{ old('school_address', $setting->school_address) }}</textarea>
                                @error('school_address') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted text-uppercase">Telepon</label>
                                <input type="text" name="school_phone" class="form-control @error('school_phone') is-invalid @enderror" value="{{ old('school_phone', $setting->school_phone) }}">
                                @error('school_phone') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted text-uppercase">Email</label>
                                <input type="email" name="school_email" class="form-control @error('school_email') is-invalid @enderror" value="{{ old('school_email', $setting->school_email) }}">
                                @error('school_email') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-muted text-uppercase">Website</label>
                                <input type="text" name="school_website" class="form-control @error('school_website') is-invalid @enderror" value="{{ old('school_website', $setting->school_website) }}" placeholder="Contoh: www.smkn1tegalbuleud.sch.id">
                                @error('school_website') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">Nama Kepala Sekolah</label>
                                <input type="text" name="headmaster_name" class="form-control @error('headmaster_name') is-invalid @enderror" value="{{ old('headmaster_name', $setting->headmaster_name) }}">
                                @error('headmaster_name') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">Jabatan (Tanda Tangan)</label>
                                <input type="text" name="headmaster_title" class="form-control @error('headmaster_title') is-invalid @enderror" value="{{ old('headmaster_title', $setting->headmaster_title) }}" placeholder="Contoh: Kepala Sekolah atau Plt. Kepala Sekolah">
                                @error('headmaster_title') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">NIP Kepala Sekolah</label>
                                <input type="text" name="headmaster_nip" class="form-control @error('headmaster_nip') is-invalid @enderror" value="{{ old('headmaster_nip', $setting->headmaster_nip) }}">
                                @error('headmaster_nip') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">Tanda Tangan Kepala Sekolah (PNG/JPG)</label>
                                @if($setting->signature)
                                    <div class="mb-2 d-flex align-items-center">
                                        <img src="{{ asset('storage/'.$setting->signature) }}" alt="Tanda Tangan Kepala Sekolah" style="height:64px" class="me-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="remove_signature" id="remove_signature" value="1">
                                            <label class="form-check-label text-danger small" for="remove_signature">
                                                Hapus Tanda Tangan
                                            </label>
                                        </div>
                                    </div>
                                @endif
                                <input type="file" name="signature" class="form-control @error('signature') is-invalid @enderror" accept="image/*">
                                @error('signature') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">Stempel Sekolah (PNG/JPG)</label>
                                @if($setting->stamp)
                                    <div class="mb-2 d-flex align-items-center">
                                        <img src="{{ asset('storage/'.$setting->stamp) }}" alt="Stempel Sekolah" style="height:64px" class="me-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="remove_stamp" id="remove_stamp" value="1">
                                            <label class="form-check-label text-danger small" for="remove_stamp">
                                                Hapus Stempel
                                            </label>
                                        </div>
                                    </div>
                                @endif
                                <input type="file" name="stamp" class="form-control @error('stamp') is-invalid @enderror" accept="image/*">
                                @error('stamp') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold small text-muted text-uppercase">Format Nomor Surat SKL</label>
                                <input type="text" name="skl_letter_number_format" class="form-control @error('skl_letter_number_format') is-invalid @enderror" value="{{ old('skl_letter_number_format', $setting->skl_letter_number_format) }}" required>
                                <div class="form-text small text-muted mt-1"><i class="fas fa-info-circle me-1"></i> Gunakan [YEAR] untuk tahun dan [NUMBER] untuk nomor urut otomatis.</div>
                                @error('skl_letter_number_format') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">Kota Titimangsa</label>
                                <input type="text" name="skl_city" class="form-control @error('skl_city') is-invalid @enderror" value="{{ old('skl_city', $setting->skl_city) }}" placeholder="Contoh: Sukabumi">
                                @error('skl_city') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted text-uppercase">Tanggal Titimangsa SKL</label>
                                <input type="date" name="skl_letter_date" class="form-control @error('skl_letter_date') is-invalid @enderror" value="{{ old('skl_letter_date', $setting->skl_letter_date ? $setting->skl_letter_date->format('Y-m-d') : '') }}">
                                <div class="form-text small text-muted mt-1"><i class="fas fa-info-circle me-1"></i> Tanggal yang tercantum pada surat SKL.</div>
                                @error('skl_letter_date') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold small text-muted text-uppercase">Teks Dasar Kelulusan (Poin-poin)</label>
                                <textarea name="skl_basis_text" rows="5" class="form-control @error('skl_basis_text') is-invalid @enderror" placeholder="Isi poin-poin dasar kelulusan di sini...">{{ old('skl_basis_text', $setting->skl_basis_text) }}</textarea>
                                <div class="form-text small text-muted mt-1">
                                    <i class="fas fa-info-circle me-1"></i> Masukkan teks dasar kelulusan (poin 1, 2, 3). Anda bisa menggunakan placeholder:<br>
                                    <strong>[SCHOOL_NAME]</strong>: Nama Sekolah, 
                                    <strong>[YEAR_START]</strong>: Tahun Mulai, 
                                    <strong>[YEAR_END]</strong>: Tahun Akhir, 
                                    <strong>[DATE]</strong>: Tanggal Titimangsa.
                                </div>
                                @error('skl_basis_text') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>

                        </div>
                    </div>
                </div>



                <div class="text-center mt-5">
                    <button type="submit" class="btn btn-primary rounded-pill px-5 py-3 fw-bold shadow-sm">
                        <i class="fas fa-save me-1"></i> Simpan Semua Pengaturan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
