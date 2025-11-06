<?php


use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PerusahaanController;
use App\Http\Controllers\CustomerController;  // <-- TAMBAHKAN INI
use App\Http\Controllers\ProdukController;    // <-- TAMBAHKAN INI
use App\Http\Controllers\FakturController;     // <-- TAMBAHKAN INI
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;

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

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('perusahaan', PerusahaanController::class);
    
    Route::resource('produk', ProdukController::class);
    // Kita gunakan nama 'penjualan' untuk route, tapi diarahkan ke 'FakturController'
    Route::resource('penjualan', FakturController::class);
    Route::get('customer/print', [CustomerController::class, 'print'])->name('customer.print');
    Route::resource('customer', CustomerController::class);
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/print', [LaporanController::class, 'print'])->name('laporan.print');

});

require __DIR__.'/auth.php';
