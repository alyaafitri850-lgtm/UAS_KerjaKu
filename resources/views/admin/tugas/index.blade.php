@extends('layout.admin')

@section('title', 'Data Tugas')
@section('subtitle', 'Kelola daftar tugas per divisi di KerjaKu')

@push('styles')
<style>
    .tugas-card {
        background-color: #ffffff;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(18, 38, 63, 0.04);
    }

    .table-tugas thead th {
        background-color: #4e73df;
        color: #ffffff;
        font-weight: 600;
        font-size: 14px;
        border: none;
        vertical-align: middle;
        padding: 13px 16px;
    }

    .table-tugas tbody td {
        vertical-align: middle;
        background-color: #ffffff;
        padding: 12px 16px;
        font-size: 14px;
        color: #2d3748;
    }

    .table-tugas tbody tr:hover td {
        background-color: #f8f9fc;
    }
</style>
@endpush

@section('content')
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-3" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-3" role="alert">
            <div class="fw-semibold mb-1">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>Periksa kembali input data:
            </div>
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <div class="tugas-card p-3 p-md-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <form action="{{ route('admin.tugas.index') }}" method="GET" class="d-flex gap-2" style="max-width: 340px; width: 100%;">
                <input type="text"
                       name="search"
                       class="form-control form-control-sm"
                       placeholder="Cari judul tugas..."
                       value="{{ request('search') }}">
                <button type="submit" class="btn btn-outline-primary btn-sm" title="Cari">
                    <i class="bi bi-search"></i>
                </button>
                @if(request('search'))
                    <a href="{{ route('admin.tugas.index') }}" class="btn btn-outline-secondary btn-sm" title="Reset">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </form>

            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahTugas">
                <i class="bi bi-plus-lg me-1"></i>Tambah Tugas
            </button>
        </div>

        <div class="table-responsive border rounded-3">
            <table class="table table-tugas mb-0">
                <thead>
                    <tr>
                        <th style="width: 55px;" class="text-center">No</th>
                        <th class="text-start">Divisi</th>
                        <th class="text-start">Judul Tugas</th>
                        <th class="text-start">Deskripsi</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Tenggat</th>
                        <th style="width: 140px;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tugass ?? [] as $index => $tugas)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $tugas->divisi->nama_divisi ?? '_' }}</td>
                        <td>{{ $tugas->judul_tugas }}</td>
                        <td>{{ $tugas->deskripsi ?: '_' }}</td>
                        <td class="text-center">
                            @if($tugas->status === 'selesai')
                                <span class="badge bg-success">Selesai</span>
                            @elseif($tugas->status === 'proses')
                                <span class="badge bg-warning text-dark">Proses</span>
                            @else
                                <span class="badge bg-secondary">Belum Dikerjakan</span>
                            @endif
                        </td>
                        <td class="text-center text-muted">{{ $tugas->tenggat ?: '_' }}</td>
                        <td class="text-center">
                            <div class="d-inline-flex gap-1">
                                <button type="button"
                                        class="btn btn-warning btn-sm text-white btn-edit-tugas"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditTugas"
                                        data-id="{{ $tugas->id }}"
                                        data-divisi-id="{{ $tugas->divisi_id }}"
                                        data-judul="{{ $tugas->judul_tugas }}"
                                        data-deskripsi="{{ $tugas->deskripsi }}"
                                        data-status="{{ $tugas->status }}"
                                        data-tenggat="{{ $tugas->tenggat }}"
                                        title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                
                                <button type="button"
                                        class="btn btn-danger btn-sm btn-hapus-tugas"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalHapusTugas"
                                        data-id="{{ $tugas->id }}"
                                        data-judul="{{ $tugas->judul_tugas }}"
                                        title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="bi bi-inbox  fs-4 d-block mb-1"></i>
                            Belum ada data tugas yang ditampilkan.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Tambah Tugas -->
    <div class="modal fade" id="modalTambahTugas" tabindex="-1" aria-labelledby="modalTambahTugasLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow">
                <form action="{{ route('admin.tugas.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title fw-semibold" id="modalTambahTugasLabel">
                            <i class="bi bi-plus-circle me-1 text-primary"></i>Tambah Tugas
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="tambah_divisi_id" class="form-label fw-medium">
                                Divisi <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="tambah_divisi_id" name="divisi_id" required>
                                <option value="">-- Pilih Divisi --</option>
                                @foreach($divisis ?? [] as $divisi)
                                    <option value="{{ $divisi->id }}" {{ old('divisi_id') == $divisi->id ? 'selected' : '' }}>
                                        {{ $divisi->nama_divisi }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="tambah_judul_tugas" class="form-label fw-medium">
                                Judul Tugas <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                    class="form-control"
                                    id="tambah_judul_tugas"
                                    name="judul_tugas"
                                    value="{{ old('judul_tugas') }}"
                                    placeholder="Contoh: Rekap Laporan Bulanan"
                                    required>
                        </div>

                        <div class="mb-3">
                            <label for="tambah_deskripsi" class="form-label fw-medium">Deskripsi</label>
                            <textarea class="form-control"
                                      id="tambah_deskripsi"
                                      name="deskripsi"
                                      rows="3"
                                      placeholder="Keterangan singkat tugas...">{{ old('deskripsi') }}</textarea>
                        </div>

                        <div class="row g-2">
                            <div class="col-md-6">
                                <label for="tambah_status" class="form-label fw-medium">Status</label>
                                <select class="form-select" id="tambah_status" name="status">
                                    <option value="belum dikerjakan" {{ old('status') == 'belum dikerjakan' ? 'selected' : '' }}>Belum Dikerjakan</option>
                                    <option value="proses" {{ old('status') == 'proses' ? 'selected' : '' }}>Proses</option>
                                    <option value="selesai" {{ old('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="tambah_tenggat" class="form-label fw-medium">Tenggat</label>
                                <input type="date"
                                       class="form-control"
                                       id="tambah_tenggat"
                                       name="tenggat"
                                       value="{{ old('tenggat') }}">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light border btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="bi  bi-save me-1"></i>Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal edit Tugas -->
    <div class="modal fade" id="modalEditTugas" tabindex="-1" aria-labelledby="modalEditTugasLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow">
                <form id="formEditTugas" action="" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title fw-semibold" id="modalEditTugasLabel">
                            <i class="bi bi-pencil-square me-1 text-warning"></i>Edit Tugas
                        </h5>
                        <button type="button"  class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_divisi_id" class="form-label fw-medium">
                                Divisi <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="edit_divisi_id" name="divisi_id" required>
                                @foreach($divisis ?? [] as $divisi)
                                    <option value="{{ $divisi->id }}">{{ $divisi->nama_divisi }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit_judul_tugas" class="form-label fw-medium">
                                Judul Tugas <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control"
                                   id="edit_judul_tugas"
                                   name="judul_tugas"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label for="edit_deskripsi" class="form-label fw-medium">Deskripsi</label>
                            <textarea class="form-control"
                                      id="edit_deskripsi"
                                      name="deskripsi"
                                      rows="3"></textarea>
                        </div>

                        <div class="row g-2">
                            <div class="col-md-6">
                                <label for="edit_status" class="form-label fw-medium">Status</label>
                                <select class="form-select" id="edit_status" name ="status">
                                    <option value="belum dikerjakan">Belum dikerjakan</option>
                                    <option value="proses">Proses</option>
                                    <option value="selesai">Selesai</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="edit_tenggat" class="form-label fw-medium">Tenggat</label>
                                <input type="date"
                                       class="form-control"
                                       id="edit_tenggat"
                                       name="tenggat">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light border btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning text-white btn-sm">
                            <i class="bi bi-check2 me-1"></i>Perbarui
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus Tugas -->
    <div class="modal fade" id="modalHapusTugas" tabindex="-1" aria-labelledby="modalHapusTugasLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <form id="formHapusTugas" action="" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title fw-semibold text-danger" id="modalHapusTugasLabel">
                            <i class="bi bi-exclamation-octagon me-1"></i>Konfirmasi Hapus
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-1">Apakah kamu yakin ingin menghapus tugas berikut?</p>
                        <div class="p-2 bg-light rounded border fw-semibold text-dark" id="hapus_judul_tugas">-</div>
                        <small class="text-muted d-block mt-2">Tindakan ini tidak dapat dibatalkan.</small>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light border btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="bi bi-trash  me-1"></i>Ya, Hapus
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.btn-edit-tugas') .forEach(function(tombol) {
        tombol.addEventListener('click', function() {
            let id = this.getAttribute('data-id');

            document.getElementById('formEditTugas').action = '/admin/tugas/' + id;
            document.getElementById('edit_divisi_id').value = this.getAttribute('data-divisi-id');
            document.getElementById('edit_judul_tugas').value = this.getAttribute('data-judul');
            document.getElementById('edit_deskripsi').value = this.getAttribute('data-deskripsi') || '';
            document.getElementById('edit_status').value = this.getAttribute('data-status') || 'belum dikerjakan';
            document.getElementById('edit_tenggat').value = this.getAttribute('data-tenggat') || '';
        });
    });

    document.querySelectorAll('.btn-hapus-tugas').forEach(function(tombol) {
        tombol.addEventListener('click', function() {
            let id = this.getAttribute('data-id');

            document.getElementById('formHapusTugas').action = '/admin/tugas/' + id;
            document.getElementById('hapus_judul_tugas').textContent = this.getAttribute('data-judul');
        });
    });
</script>
@endpush