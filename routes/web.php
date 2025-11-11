<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\BahanController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\LoginController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/



// routes/web.php
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login-proses', [LoginController::class, 'Login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/dashboard', [PenjualanController::class, 'index'])->name('index');


// Manajer
Route::group(['middleware' => ['auth', 'check.role:manajer']], function () {
    // Route::get('/dashboard', [PenjualanController::class, 'index'])->name('index');
    Route::get('/penjualan', [PenjualanController::class, 'showPenjualan']);
    Route::get('/pembelian', [PembelianController::class, 'showPembelian']);
    Route::get('/bahan-baku', [BahanController::class, 'showBahanBaku']);
});

// Penjualan
Route::group(['middleware' => ['auth', 'check.role:penjualan']], function () {
    // Route::get('/dashboard', [PenjualanController::class, 'index'])->name('index');
    Route::get('/penjualan', [PenjualanController::class, 'showPenjualan']);
    Route::post('/tambah', [PenjualanController::class, 'addPenjualan']);
    Route::get('/edit', [PenjualanController::class, "editPenjualan"]);
    Route::get('/hapus-jual/{id}', [PenjualanController::class, "hapusPenjualan"]);
});

// Pembelian
Route::group(['middleware' => ['auth', 'check.role:pembelian']], function () {
        // Route::get('/dashboard', [PenjualanController::class, 'index'])->name('index');
        Route::get('/pembelian', [PembelianController::class, 'showPembelian']);
        Route::post('/tambah-pembelian', [PembelianController::class, 'addPembelian']);
        Route::get('/edit', [PembelianController::class, "editPembelian"]);
        Route::get('/hapus-beli/{id}', [PembelianController::class, "hapusPembelian"]);

        Route::get('/bahan-baku', [BahanController::class, 'showBahanBaku']);
        Route::post('/tambah-bahan', [BahanController::class, 'addBahanBaku']);
        Route::get('/edit-bahan', [BahanController::class, "editBahanBaku"]);

});

// Admin
Route::group(['middleware' => ['auth', 'check.role:admin']], function () {
    // Route::get('/dashboard', [PenjualanController::class, 'index'])->name('index');
    Route::get('/penjualan', [PenjualanController::class, 'showPenjualan']);
    Route::post('/tambah', [PenjualanController::class, 'addPenjualan']);
    Route::get('/edit', [PenjualanController::class, "editPenjualan"]);
    Route::get('/hapus-jual/{id}', [PenjualanController::class, "hapusPenjualan"]);
    
    Route::get('/pembelian', [PembelianController::class, 'showPembelian']);
    Route::post('/tambah-pembelian', [PembelianController::class, 'addPembelian']);
    Route::get('/edit', [PembelianController::class, "editPembelian"]);
    Route::get('/hapus-beli/{id}', [PembelianController::class, "hapusPembelian"]);
    
    Route::get('/bahan-baku', [BahanController::class, 'showBahanBaku']);
    Route::post('/tambah-bahan', [BahanController::class, 'addBahanBaku']);
    Route::get('/edit-bahan', [BahanController::class, "editBahanBaku"]);
});




// Route::get('/penjualan', [PenjualanController::class, 'showPenjualan']);
// Route::post('/tambah', [PenjualanController::class, 'addPenjualan']);
// Route::get('/edit', [PenjualanController::class, "editPenjualan"]);
// Route::get('/hapus-jual/{id}', [PenjualanController::class, "hapusPenjualan"]);

// Route::get('/pembelian', [PembelianController::class, 'showPembelian']);
// Route::post('/tambah-pembelian', [PembelianController::class, 'addPembelian']);
// Route::get('/edit', [PembelianController::class, "editPembelian"]);
// Route::get('/hapus-beli/{id}', [PembelianController::class, "hapusPembelian"]);

// Route::get('/bahan-baku', [BahanController::class, 'showBahanBaku']);
// Route::post('/tambah-bahan', [BahanController::class, 'addBahanBaku']);
// Route::get('/edit-bahan', [BahanController::class, "editBahanBaku"]);



