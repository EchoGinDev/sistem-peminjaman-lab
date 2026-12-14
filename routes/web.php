<?php

use App\Http\Controllers\PeralatanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransaksiPeminjamanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Daftar peralatan dapat dilihat oleh admin dan anggota
    Route::get('/peralatan', [PeralatanController::class, 'index'])->name('peralatan.index');

    // Otorisasi berbasis peran: hanya admin yang boleh kelola peralatan & hapus transaksi
    Route::middleware('peran:admin')->group(function () {
        Route::get('/peralatan/create', [PeralatanController::class, 'create'])->name('peralatan.create');
        Route::post('/peralatan', [PeralatanController::class, 'store'])->name('peralatan.store');
        Route::get('/peralatan/{peralatan}/edit', [PeralatanController::class, 'edit'])->name('peralatan.edit');
        Route::put('/peralatan/{peralatan}', [PeralatanController::class, 'update'])->name('peralatan.update');
        Route::delete('/peralatan/{peralatan}', [PeralatanController::class, 'destroy'])->name('peralatan.destroy');
        Route::delete('/peminjaman/{peminjaman}', [TransaksiPeminjamanController::class, 'destroy'])->name('peminjaman.destroy');
    });

    // Transaksi peminjaman (kepemilikan data dicek di TransaksiPeminjamanController)
    Route::get('/peminjaman', [TransaksiPeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/create', [TransaksiPeminjamanController::class, 'create'])->name('peminjaman.create');
    Route::post('/peminjaman', [TransaksiPeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::get('/peminjaman/{peminjaman}', [TransaksiPeminjamanController::class, 'show'])->name('peminjaman.show');
    Route::patch('/peminjaman/{peminjaman}/kembalikan', [TransaksiPeminjamanController::class, 'kembalikan'])->name('peminjaman.kembalikan');
});

require __DIR__.'/auth.php';
