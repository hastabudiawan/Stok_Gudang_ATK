<?php

use App\Http\Controllers\CorrectionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\OpnameController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecapController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    // Barang. Rute "create" harus SEBELUM "{item}" agar tidak tertangkap sebagai id.
    Route::middleware('role:owner')->group(function () {
        Route::get('/barang/create', [ItemController::class, 'create'])->name('items.create');
        Route::post('/barang', [ItemController::class, 'store'])->name('items.store');
        Route::get('/barang/{item}/edit', [ItemController::class, 'edit'])->name('items.edit');
        Route::put('/barang/{item}', [ItemController::class, 'update'])->name('items.update');
    });
    Route::get('/barang', [ItemController::class, 'index'])->name('items.index');
    Route::get('/barang/{item}', [ItemController::class, 'show'])->name('items.show'); // riwayat

    // Barang masuk / keluar: satu controller, jenisnya dari default route
    Route::get('/barang-masuk/baru', [TransactionController::class, 'create'])->defaults('type', 'in')->name('in.create');
    Route::post('/barang-masuk', [TransactionController::class, 'store'])->defaults('type', 'in')->name('in.store');
    Route::get('/barang-keluar/baru', [TransactionController::class, 'create'])->defaults('type', 'out')->name('out.create');
    Route::post('/barang-keluar', [TransactionController::class, 'store'])->defaults('type', 'out')->name('out.store');

    Route::post('/transaksi/{transaction}/koreksi', [CorrectionController::class, 'store'])->name('corrections.store');

    Route::get('/stock-opname', [OpnameController::class, 'create'])->name('opname.create');
    Route::post('/stock-opname', [OpnameController::class, 'store'])->name('opname.store');

    Route::get('/rekap', [RecapController::class, 'index'])->name('recap.index');

    // Profil (hapus akun dimatikan: ini aplikasi internal)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

require __DIR__ . '/auth.php';