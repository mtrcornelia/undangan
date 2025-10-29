<?php

use App\Http\Controllers\FrontendController;
use App\Http\Controllers\GaleryController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\MusikController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\TemaController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UndanganController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\Route;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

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

Route::get('/', [FrontendController::class, 'index']);
Route::get('/index2', function () {
    return view('backend.view.beranda');
});
Route::get('/buat', function () {
    return view('frontend.undangan');
});

// ------------------------------ FORNEND ---------------------------------
Route::get('/pelanggan/buat/{id}', [PelangganController::class, 'create'])->name('undangan.create');
Route::post('/pelanggan/store', [PelangganController::class, 'store'])->name('pelanggan.store');
Route::get('/pelanggan/{id}/preview', [PelangganController::class, 'preview'])
    ->name('pelanggan.preview');

Route::get('/transaksi/{id}', [TransaksiController::class, 'create'])->name('transaksi.create');
Route::get('/tema-preview/{id}', function ($id) {
    $pelanggan = \App\Models\Pelanggan::with('tema')->findOrFail($id);
    return view('frontend.tema.' . $pelanggan->tema->link, compact('pelanggan'));
})->name('tema.preview');

// ---------------------------------------------------------------------------

// ------------------------------login ---------------------------------
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
// Google OAuth
Route::get('/auth/google/redirect', [AuthController::class, 'redirectToGoogle'])->name('google.redirect');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');
// -----------------------------------------------------------------------

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('dashboard', DashboardController::class);
    Route::resource('tema', TemaController::class);
    Route::resource('kategori', KategoriController::class);
    Route::resource('musik', MusikController::class);
    Route::resource('pelanggan', PelangganController::class);
    Route::resource('undangan', UndanganController::class);

    Route::resource('user', UserController::class);
});
