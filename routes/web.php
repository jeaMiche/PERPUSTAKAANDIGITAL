<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; // tambahkan ini

Route::get('/', [DashboardController::class, 'welcome'])->name('home');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin - User/Anggota
    Route::get('admin/anggota', [UserController::class, 'index'])->name('admin.anggota');
    Route::get('admin/anggota/create', [UserController::class, 'create'])->name('admin.anggota.create');
    Route::post('admin/anggota/store', [UserController::class, 'store'])->name('admin.anggota.store');
    Route::put('admin/anggota/{id}', [UserController::class, 'update'])->name('admin.anggota.update');
    Route::delete('admin/anggota/{id}', [UserController::class, 'destroy'])->name('admin.anggota.destroy');

    // Admin - Dashboard Stats
    Route::get('/admin/pinjaman', [DashboardController::class, 'statsPinjaman'])->name('admin.pinjaman');
    Route::get('/admin/stok', [DashboardController::class, 'statsStok'])->name('admin.stok');
    Route::get('/admin/buku', [DashboardController::class, 'statsBuku'])->name('admin.buku');

    // Buku Resource
    Route::resource('buku', BukuController::class);

    // Peminjaman
    Route::get('/peminjaman', function () {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.pinjaman');
        }
        return redirect()->route('peminjaman.riwayat');
    })->name('peminjaman.index');
    Route::get('/peminjaman/riwayat', [PeminjamanController::class, 'riwayat'])->name('peminjaman.riwayat');
    Route::get('/peminjaman/export-pdf', [PeminjamanController::class, 'exportPdf'])->name('peminjaman.exportPdf');
    Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
    Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::patch('/peminjaman/kembali/{id}', [PeminjamanController::class, 'kembali'])->name('peminjaman.kembali');
    Route::patch('/peminjaman/{id}', [PeminjamanController::class, 'update'])->name('peminjaman.update');
    Route::delete('/peminjaman/{id}', [PeminjamanController::class, 'destroy'])->name('peminjaman.destroy');
});

require __DIR__ . '/auth.php';