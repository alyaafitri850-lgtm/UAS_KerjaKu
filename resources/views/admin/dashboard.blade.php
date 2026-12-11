@extends('layout.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan aktivitas, divisi, dan manajemen tugas karyawan KerjaKu')

@push('styles')
<style>
    /* wadah utama kartu: putih bersih dan garis aksen yang ada di sisi kiri */
    .stat-card-accent {
        background-color: #ffffff;
        border: 1px solid #e9ecef;
        border-left: 4px solid var(--accent-color, #4e73df);
        border-radius: 0.5rem;
        padding: 1.15rem 1.25rem;
        box-shadow: 0 0.125rem 0.5rem rgba(18, 38, 63, 0.04);
        height: 100%;
    }

    /* label kecil di atas angka dengan warna senada garis aksen */
    .stat-card-label {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: var(--accent-color, #4e73df);
        margin-bottom: 0.35rem;
    }

    /* angka ringkasan utama */
    .stat-card-value {
        font-size: 1.35rem;
        font-weight: 700;
        color: #2d3748;
        line-height: 1.2;
        margin: 0;
    }

    /* ikon lembut di sisi kanan kartu */
    .stat-card-icon {
        font-size: 1.85rem;
        color: #cbd5e1;
        line-height: 1;
    }
</style>
@endpush

@section('content')
<div class="row g-3 mb-4">
    <!-- kartu 1: Total Divisi -->
    <div class="col-md-4" style="--accent-color: #4e73df;">
        <div class="stat-card-accent d-flex justify-content-between align-items-center">
            <div>
                <div class="stat-card-label">Total Divisi</div>
                <p class="stat-card-value">{{ $totalDivisi ?? 0 }}</p>
            </div>
            <i class="bi bi-diagram-3 stat-card-icon"></i>
        </div>
    </div>

    <!-- Kartu 2: Total Tugas -->
    <div class="col-md-4" style="--accent-color: #f6c23e;">
        <div class="stat-card-accent d-flex justify-content-between align-items-center">
            <div>
                <div class="stat-card-label">Total Tugas</div>
                <p class="stat-card-value">{{ $totalTugas ?? 0 }}</p>
            </div>
            <i class="bi bi-list-task stat-card-icon"></i>
        </div>
    </div>

    <!-- Kartu 3: Tugas Selesai -->
    <div class="col-md-4" style="--accent-color: #36b9cc;">
        <div class="stat-card-accent d-flex justify-content-between align-items-center">
            <div>
                <div class="stat-card-label">Tugas Selesai</div>
                <p class="stat-card-value">{{ $tugasSelesai ?? 0 }}</p>
            </div>
            <i class="bi bi-check2-circle stat-card-icon"></i>
        </div>
    </div>
</div>

<!-- Panel Sambutan & Pintasan -->
<div class="border rounded-3 p-3 p-md-4 bg-white d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
        <h5 class="mb-1 fw-semibold">Selamat datang di KerjaKu! Kelola divisi dan pantau progres tugas tim dengan lebih rapi.</h5>
        <p class="text-muted mb-0">Gunakan menu pintasan atau sidebar untuk mengelola data divisi dan tugas karyawan.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.divisi.index') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-diagram-3 me-1"></i>Kelola Divisi
        </a>
        <a href="{{ route('admin.tugas.index') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-list-task me-1"></i>Kelola Tugas
        </a>
    </div>
</div>
@endsection