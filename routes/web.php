<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('auth.login.view');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

// Protected Routes
Route::middleware('auth')->group(function () {
    // Admin Dashboard
    Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard'])->middleware('role:admin')->name('admin.dashboard');

    // Petugas Dashboard
    Route::get('/petugas/dashboard', [DashboardController::class, 'petugasDashboard'])->middleware('role:petugas')->name('petugas.dashboard');

    // User Dashboard
    Route::get('/user/dashboard', [DashboardController::class, 'userDashboard'])->middleware('role:user')->name('user.dashboard');

    // Dashboard dan statistik (untuk admin)
    Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('role:admin')->name('dashboard');

    // CRUD Barang (untuk admin)
    Route::resource('barang', BarangController::class)->middleware('role:admin');
    Route::get('/barang/export/pdf', [BarangController::class, 'exportPdf'])->middleware('role:admin')->name('barang.export-pdf');
    Route::get('/barang/export/excel', [BarangController::class, 'exportExcel'])->middleware('role:admin')->name('barang.export-excel');

    // CRUD Peminjaman (untuk admin)
    Route::resource('peminjaman', PeminjamanController::class)->middleware('role:admin');
    Route::get('/peminjaman/export/pdf', [PeminjamanController::class, 'exportPdf'])->middleware('role:admin')->name('peminjaman.export-pdf');
    Route::get('/peminjaman/export/excel', [PeminjamanController::class, 'exportExcel'])->middleware('role:admin')->name('peminjaman.export-excel');

    // CRUD Barang dan Peminjaman (untuk petugas)
    Route::middleware('role:petugas')->group(function () {
        Route::get('/petugas/barang', [BarangController::class, 'index'])->name('petugas.barang.index');
        Route::get('/petugas/barang/create', [BarangController::class, 'petugasCreate'])->name('petugas.barang.create');
        Route::post('/petugas/barang', [BarangController::class, 'petugasStore'])->name('petugas.barang.store');
        Route::get('/petugas/barang/{barang}/edit', [BarangController::class, 'petugasEdit'])->name('petugas.barang.edit');
        Route::put('/petugas/barang/{barang}', [BarangController::class, 'petugasUpdate'])->name('petugas.barang.update');
        Route::delete('/petugas/barang/{barang}', [BarangController::class, 'petugasDestroy'])->name('petugas.barang.destroy');

        Route::get('/petugas/peminjaman', [PeminjamanController::class, 'petugasIndex'])->name('petugas.peminjaman.index');
        Route::get('/petugas/peminjaman/create', [PeminjamanController::class, 'petugasCreate'])->name('petugas.peminjaman.create');
        Route::post('/petugas/peminjaman', [PeminjamanController::class, 'petugasStore'])->name('petugas.peminjaman.store');
        Route::get('/petugas/peminjaman/{peminjaman}/edit', [PeminjamanController::class, 'petugasEdit'])->name('petugas.peminjaman.edit');
        Route::put('/petugas/peminjaman/{peminjaman}', [PeminjamanController::class, 'petugasUpdate'])->name('petugas.peminjaman.update');
        Route::delete('/petugas/peminjaman/{peminjaman}', [PeminjamanController::class, 'petugasDestroy'])->name('petugas.peminjaman.destroy');
    });

    // User Routes
    Route::get('/barang-user', [BarangController::class, 'userIndex'])->middleware('role:user')->name('barang.user');
    Route::get('/peminjaman-user', [PeminjamanController::class, 'userIndex'])->middleware('role:user')->name('peminjaman.user');
    Route::get('/peminjaman/user/create', [PeminjamanController::class, 'userCreate'])->middleware('role:user')->name('peminjaman.user.create');
    Route::post('/peminjaman/user/store', [PeminjamanController::class, 'userStore'])->middleware('role:user')->name('peminjaman.user.store');
});
