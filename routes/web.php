<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\InventoryInController;
use App\Http\Controllers\InventoryOutController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StockOpnameController;
use App\Http\Controllers\SupplierController;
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

    Route::middleware(['role:admin,petugas gudang'])->group(function () {
        Route::resource('/supplier', SupplierController::class);
        Route::resource('/barang', BarangController::class);
        Route::resource('/inventory-in', InventoryInController::class);
        Route::resource('/inventory-out', InventoryOutController::class);
        Route::resource('/stock-opname', StockOpnameController::class);
    });

    Route::middleware(['role:manager'])->group((function(){
        Route::get('/laporan/transaksi', [LaporanController::class, 'index'])->name('laporan.transaksi.index');
        Route::get('/laporan/transaksi/pdf', [LaporanController::class, 'transaksiPdf'])->name('laporan.transaksi.pdf');
    }));
    
});

require __DIR__.'/auth.php';