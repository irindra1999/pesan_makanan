@extends('layouts.app')

@section('title', 'Manajemen Siswa - Pengumuman SKL')

@section('content')
<div class="hero-section text-center py-4">
    <div class="container">
        <h2 class="fw-bold mb-0">Manajemen Data Siswa</h2>
        <p class="opacity-75">Tambah, edit, atau hapus data siswa dan status kelulusan.</p>
    </div>
</div>

<div class="container py-5">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white border-bottom-0 p-4">
            <div class="row g-3 align-items-center">
                <div class="col-md-4">
                    <form action="{{ route('admin.students.index') }}" method="GET">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control border-end-0" placeholder="Cari nama, NIS, atau NISN..." value="{{ request('search') }}">
                            <button class="btn btn-outline-primary border-start-0" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
                <div class="col-md-8 text-md-end">
                    <div class="d-flex flex-wrap gap-2 justify-content-md-end">
                        <a href="{{ route('admin.students.template') }}" class="btn btn-outline-secondary rounded-pill px-4">
                            <i class="fas fa-download me-1"></i> Download Template Excel
                        </a>
                        <a href="{{ route('admin.students.export') }}" class="btn btn-outline-success rounded-pill px-4">
                            <i class="fas fa-file-export me-1"></i> Export Excel
                        </a>
                        <button class="btn btn-success rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#importModal">
                            <i class="fas fa-file-import me-1"></i> Import Excel
                        </button>
                        <a href="{{ route('admin.students.create') }}" class="btn btn-primary rounded-pill px-4">
                            <i class="fas fa-plus me-1"></i> Tambah Siswa
                        </a>
                        <form action="{{ route('admin.students.delete-all') }}" method="POST" onsubmit="return confirm('PERINGATAN! Anda akan menghapus SELURUH data siswa dan nilai secara permanen. Tindakan ini tidak dapat dibatalkan. Apakah Anda yakin?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger rounded-pill px-4">
                                <i class="fas fa-trash-alt me-1"></i> Kosongkan Data
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Nama Siswa</th>
                            <th>NIS / NISN</th>
                            <th>Kelas / Jurusan</th>
                            <th>Rata-rata Nilai</th>
                            <th>Status</th>
                            <th class="text-center pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold">{{ $student->name }}</div>
                                </td>
                                <td>
                                    <div>{{ $student->nis }}</div>
                                    <div class="small text-muted">{{ $student->nisn }}</div>
                                </td>
                                <td>
                                    <div>{{ $student->class }}</div>
                                    <div class="small text-muted">{{ $student->major }}</div>
                                </td>
                                <td>
                                    <div class="fw-bold">{{ $student->average_grade ?: '-' }}</div>
                                </td>
                                <td>
                                    @if($student->graduation_status == 'Lulus')
                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">Lulus</span>
                                    @else
                                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-2">Tidak Lulus</span>
                                    @endif
                                </td>
                                <td class="text-center pe-4">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="javascript:void(0)" onclick="downloadSKL('{{ route('admin.students.download', $student) }}?auto_download=1', this)" class="btn btn-sm btn-outline-success rounded-circle" title="Download SKL">
                                            <i class="fas fa-download"></i>
                                        </a>
                                        <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-sm btn-outline-info rounded-circle" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.students.destroy', $student) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-user-slash fa-3x mb-3"></i>
                                        <p>Data siswa tidak ditemukan.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($students->hasPages())
            <div class="card-footer bg-white border-top-0 p-4">
                {{ $students->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 p-4 pb-0">
                <h5 class="modal-title fw-bold">Import Data Siswa (Excel)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.students.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <p class="text-muted small mb-3">Gunakan file Excel `.xlsx` dari template agar susunan kolom tetap sesuai dan mudah diisi.</p>
                    <p class="mb-4">
                        <a href="{{ route('admin.students.template') }}" class="btn btn-sm btn-outline-secondary rounded-pill">
                            <i class="fas fa-download me-1"></i> Download Template Excel
                        </a>
                    </p>
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted text-uppercase">File Excel (.xlsx)</label>
                        <input type="file" name="file" class="form-control" accept=".xlsx" required>
                    </div>
                    <div class="bg-light p-3 rounded-3">
                        <h6 class="fw-bold small mb-2"><i class="fas fa-info-circle me-1"></i> Informasi</h6>
                        <ul class="small text-muted mb-0 ps-3">
                            <li>Kolom wajib: Nama, NIS, NISN, Kelas, Jurusan, Status.</li>
                            <li>Kolom opsional: Nama Orang Tua/Wali, Rata-rata Nilai.</li>
                            <li>Status diisi dengan "Lulus" atau "Tidak Lulus".</li>
                        </ul>
                    </div>
                </div>
                <div class="modal-footer border-top-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Mulai Import</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function downloadSKL(url, btn) {
        const icon = btn.querySelector('i');
        const originalClass = icon.className;
        
        // Show loading state
        btn.classList.add('disabled');
        icon.className = 'fas fa-spinner fa-spin';
        
        // Create hidden but rendered iframe
        const iframe = document.createElement('iframe');
        iframe.style.position = 'fixed';
        iframe.style.left = '-10000px';
        iframe.style.top = '0';
        iframe.style.width = '210mm';
        iframe.style.height = '297mm';
        iframe.src = url;
        document.body.appendChild(iframe);
        
        // We'll give it some time to process then reset the button
        // Since it's client-side PDF, we can't easily detect completion across iframe
        // but 5-10 seconds is usually enough for the script to trigger the download dialog
        setTimeout(() => {
            btn.classList.remove('disabled');
            icon.className = originalClass;
            // Clean up iframe after some time
            setTimeout(() => {
                document.body.removeChild(iframe);
            }, 60000);
        }, 5000);
    }
</script>
@endpush
