<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;


// ===== POV USER ===== //
Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});

// ===== POV ADMIN ===== //
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

    Route::get('/divisi', [DashboardController::class, 'divisiIndex'])->name('divisi.index');
    Route::post('/divisi', [DashboardController::class, 'divisiStore'])->name('divisi.store');
    Route::put('/divisi/{id}', [DashboardController::class, 'divisiUpdate'])->name('divisi.update');
    Route::delete('/divisi/{id}', [DashboardController::class, 'divisiDestroy'])->name('divisi.destroy');

    Route::get('/tugas', [DashboardController::class, 'tugasIndex'])->name('tugas.index');

    Route::post('/tugas', [DashboardController::class, 'tugasStore'])->name('tugas.store');
    Route::put('/tugas/{id}', [DashboardController::class, 'tugasUpdate'])->name('tugas.update');
    Route::delete('/tugas/{id}', [DashboardController::class, 'tugasDestroy'])->name('tugas.destroy');
});