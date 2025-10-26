\<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\dashboard\Analytics;
use App\Http\Controllers\authentications\LoginBasic;
use App\Http\Controllers\TransaksiPembelianController;
use App\Http\Controllers\TransaksiPenjualanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('auth-login');
});

/*
|--------------------------------------------------------------------------
| 🔐 Autentikasi (Login & Logout)
|--------------------------------------------------------------------------
*/
Route::prefix('auth')
    ->middleware(['guest'])
    ->group(function () {
        Route::get('/login', [LoginBasic::class, 'index'])->name('auth-login');
        Route::post('/login', [LoginBasic::class, 'login'])->name('auth-login.post');
    });

Route::get('/logout', [LoginBasic::class, 'logout'])
    ->middleware('auth')
    ->name('auth-logout');

/*
|--------------------------------------------------------------------------
| 🌐 Halaman Utama (Setelah Login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // 📊 Dashboard
    Route::get('/dashboard', [Analytics::class, 'index'])->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | 📦 Master Data (Barang & Supplier)
    |--------------------------------------------------------------------------
    */
    Route::resources([
        'data-barang' => BarangController::class,
        'data-supplier' => SupplierController::class,
    ], [
        'parameters' => [
            'data-barang' => 'barang',
            'data-supplier' => 'supplier',
        ],
    ]);

    // Alias (biar gampang akses manual)
    Route::get('/barang/create', [BarangController::class, 'create'])->name('barang.create');
    Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');

    /*
    |--------------------------------------------------------------------------
    | 💰 Transaksi (Penjualan & Pembelian)
    |--------------------------------------------------------------------------
    */
    Route::resources([
        'transaksi-penjualan' => TransaksiPenjualanController::class,
        'transaksi-pembelian' => TransaksiPembelianController::class,
    ], [
        'parameters' => [
            'transaksi-penjualan' => 'penjualan',
            'transaksi-pembelian' => 'pembelian',
        ],
    ]);

    /*
    |--------------------------------------------------------------------------
    | 📈 Laporan & Export PDF
    |--------------------------------------------------------------------------
    */
    Route::prefix('laporan')->group(function () {
        Route::get('/', [WebController::class, 'showLaporan'])->name('laporan.index');
        Route::post('/barang', [WebController::class, 'reportDataBarang'])->name('laporan.barang');
        Route::post('/penjualan', [WebController::class, 'reportTransaksiPenjualan'])->name('laporan.penjualan');
        Route::post('/pembelian', [WebController::class, 'reportTransaksiPembelian'])->name('laporan.pembelian');
    });

    /*
    |--------------------------------------------------------------------------
    | ⚠️ Barang di Bawah Safety Stock
    |--------------------------------------------------------------------------
    */
    Route::get('/barang-bawah-safety', [WebController::class, 'barangDiBawahSafetyStock'])
        ->name('barang.bawah.safety');
});
