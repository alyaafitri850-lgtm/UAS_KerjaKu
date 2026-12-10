@extends('layout.admin')

@section('title', 'Data Divisi')
@section('subtitle', 'Kelola daftar divisi dan unit kerja di KerjaKu')

@push('styles')
<style>
    .divisi-card {
        background-color: #ffffff;
        border: 1px solid #e9ecef;
        border-radius: 0.5rem;
        box-shadow: 0 0.125rem 0.5rem rgba(18, 38, 63, 0.04);
    }

    .table-divisi thead th {
        background-color: #4e73df;
        color: #ffffff;
        font-weight: 600;
        font-size: 0.85rem;
        border: none;
        vertical-align: middle;
        padding: 0.8rem 1rem;
    }

    .table-divisi tbody td {
        vertical-align: middle;
        background-color: #ffffff;
        padding: 0.75rem 1rem;
        font-size: 0.9rem;
        color: #2d3748;
    }

    .table-divisi tbody tr:hover td {
        background-color: #f8f9fc;
    }

</style>
@endpush

@section('content')
    <!-- 1. Alert Notifikasi & Error Validasi -->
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

    <!-- 2. Kartu utama: Search, Tombol tambah & Tabel -->
    <div class="divisi-card p-3 p-md-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <form action="{{ route('admin.divisi.index') }}" method="GET" class="d-flex gap-2" style="max-width: 340px; width: 100%;">
                <input type="text"
                       name="search"
                       class="form-control form-control-sm"
                       placeholder="Cari nama divisi..."
                       value="{{ request('search') }}">
                <button type="submit" class="btn btn-outline-primary btn-sm" title="Cari">
                    <i class="bi bi-search"></i>
                </button>
                @if( request('search'))
                    <a href="{{ route('admin.divisi.index') }}" class="btn btn-outline-secondary btn-sm" title="Reset">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </form>

            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahDivisi">
                <i class="bi bi-plus-lg me-1"></i> Tambah Divisi
            </button>
        </div>

        <div class="table-responsive border rounded-3">
            <table class="table table-divisi mb-0">
                <thead>
                    <tr>
                        <th style="width: 65px;" class="text-center">No</th>
                        <th>Nama Divisi</th>
                        <th class="text-start">Keterangan</th>
                        <th style="width: 150px;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($divisis ?? [] as $index => $divisi)
                        <tr>
                            <td class="text-center text-muted text-start">{{ $index + 1}}</td>
                            <td class="fw-semibold text-start">{{ $divisi->nama_divisi }}</td>
                            <td class="text-muted text-start">{{ $divisi->keterangan ?: '-' }}</td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-1">
                                    <button type="button"
                                            class="btn btn-warning btn-sm text-white btn-edit-divisi"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEditDivisi"
                                            data-id="{{ $divisi->id }}"
                                            data-nama="{{ $divisi->nama_divisi }}"
                                            data-keterangan="{{ $divisi->keterangan }}"
                                            title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    <button type="button"
                                            class="btn btn-danger btn-sm btn-hapus-divisi"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalHapusDivisi"
                                            data-id="{{ $divisi->id }}"
                                            data-nama="{{ $divisi->nama_divisi }}"
                                            title="Hapus">
                                        <i class="bi bi-trash"></i>                                        
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-4 d-block mb-1"></i>
                                Belum ada data divisi yang ditampilkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 3. Modal Tambah Divisi -->
    <div class="modal fade" id="modalTambahDivisi" tabindex="-1" aria-labelledby="modalTambahDivisiLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow">
                <form action="{{ route('admin.divisi.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title fw-semibold" id="modalTambahDivisiLabel">
                            <i class="bi bi-plus-circle me-1 text-primary"></i>Tambah Divisi
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="tambah_nama_divisi" class="form-label fw-medium">
                                Nama Divisi <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control"
                                   id="tambah_nama_divisi"
                                   name="nama_divisi"
                                   value="{{ old('nama_divisi') }}"
                                   placeholder="Contoh: Teknologi Informasi"
                                   required>
                        </div>
                        <div class="mb-0">
                            <label for="tambah_keterangan" class="form-label fw-medium">Keterangan</label>
                            <textarea class="form-control"
                                      id="tambah_keterangan"
                                      name="keterangan"
                                      rows="3"
                                      placeholder="Keterangan singkat tugas utama divisi...">{{ old('keterangan') }}
                            </textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light border btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="bi bi-save me-1"></i>Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- 4. Modal Edit Divisi -->
    <div class="modal fade" id="modalEditDivisi" tabindex="-1" aria-labelledby="modalEditDivisiLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow">
                <form id="formEditDivisi" action="" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title fw-semibold" id="modalEditDivisiLabel">
                            <i class="bi bi-pencil-square me-1 text-warning"></i>Edit Divisi
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_nama_divisi" class="form-label fw-medium">
                                Nama Divisi <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control"
                                   id="edit_nama_divisi"
                                   name="nama_divisi"
                                   required>
                        </div>
                        <div class="mb-0">
                            <label for="edit_keterangan" class="form-label fw-medium">Keterangan</label>
                            <textarea class="form-control"
                                      id="edit_keterangan"
                                      name="keterangan"
                                      rows="3"></textarea>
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

    <!-- 5. Modal Konfirmasi Hapus Divisi -->
    <div class="modal fade" id="modalHapusDivisi" tabindex="-1" aria-labelledby="modalHapusDivisiLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <form id="formHapusDivisi" action="" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title fw-semibold text-danger" id="modalHapusDivisiLabel">
                            <i class="bi bi-exclamation-octagon me-1"></i>Konfirmasi Hapus
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-1">Apakah kamu yakin ingin menghapus divisi berikut?</p>
                        <div class="p-2 bg-light rounded border fw-semibold text-dark" id="hapus_nama_divisi">-</div>
                        <small class="text-muted d-block mt-2">Tindakan ini tidak dapat dibatalkan.</small>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light border btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="bi bi-trash me-1"></i>Ya, Hapus
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Saat Tombol Edit diklik, isi form edit sesuai data baris yang dipilih
    document.querySelectorAll('.btn-edit-divisi').forEach(function(tombol) {
        tombol.addEventListener('click', function () {
            let id = this.getAttribute('data-id');
            let nama = this.getAttribute('data-nama');
            let keterangan = this.getAttribute('data-keterangan');

            document.getElementById('formEditDivisi').action = '/admin/divisi/' + id;
            document.getElementById('edit_nama_divisi').value = nama;
            document.getElementById('edit_keterangan'). value = keterangan;
        });
    });

    // Saat tombol hapus diklik, atur link hapus dan tampilkan nama divisinya
    document.querySelectorAll('.btn-hapus-divisi').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            let id = this.getAttribute('data-id');
            let nama = this.getAttribute('data-nama');

            document.getElementById('formHapusDivisi').action = '/admin/divisi/' + id;
            document.getElementById('hapus_nama_divisi').textContent = nama;
        });
    });
</script>
@endpush