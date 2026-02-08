<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\ProdukController;


Route::get('/', [AuthController::class, 'login'])->name('home');
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('authenticate');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    //penjualan
     Route::get('/penjualan', [PenjualanController::class, 'index'])
        ->name('penjualan.index');
    Route::get('/penjualan/create', [PenjualanController::class, 'create'])
        ->name('penjualan.create');
    Route::post('/penjualan/store', [PenjualanController::class, 'store'])
        ->name('penjualan.store');
    Route::get('/penjualan/{id}', [PenjualanController::class, 'show'])
    ->name('penjualan.show');

    //pelanggan
    Route::get('/pelanggan', [PelangganController::class, 'index'])
        ->name('pelanggan.index');
    Route::get('/pelanggan/create', [PelangganController::class, 'create'])
        ->name('pelanggan.create');
    Route::post('/pelanggan/store', [PelangganController::class, 'store'])
        ->name('pelanggan.store');
    Route::get('/pelanggan/edit/{id}', [PelangganController::class, 'edit'])
        ->name('pelanggan.edit');
    Route::put('/pelanggan/update/{id}', [PelangganController::class, 'update'])
        ->name('pelanggan.update');
    Route::delete('/pelanggan/delete/{id}', [PelangganController::class, 'destroy'])
        ->name('pelanggan.destroy');
    
    //produk
    Route::get('/produk', [ProdukController::class, 'index'])
        ->name('produk.index');
    Route::get('/produk/create', [ProdukController::class, 'create'])
        ->name('produk.create');
    Route::post('/produk/store', [ProdukController::class, 'store'])
        ->name('produk.store');
    Route::get('/produk/edit/{id}', [ProdukController::class, 'edit'])
        ->name('produk.edit');
    Route::put('/produk/update/{id}', [ProdukController::class, 'update'])
        ->name('produk.update');
    Route::delete('/produk/delete/{id}', [ProdukController::class, 'destroy'])
        ->name('produk.destroy');

});