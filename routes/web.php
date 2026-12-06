<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\PembelianController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:6,1')->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/', DashboardController::class)->name('dashboard');

    // Barang, Supplier, Karyawan, Konsumen: satu controller generik, dikonfigurasi lewat App\Modules\*
    foreach (['barang', 'supplier', 'karyawan', 'konsumen'] as $module) {
        Route::get("{$module}/export", [MasterController::class, 'export'])->name("{$module}.export");
        Route::resource($module, MasterController::class)->parameters([$module => 'record']);
    }

    Route::get('pembelian/export', [PembelianController::class, 'export'])->name('pembelian.export');
    Route::resource('pembelian', PembelianController::class)->parameters(['pembelian' => 'pembelian']);
});