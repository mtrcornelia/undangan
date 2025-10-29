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
use App\Models\Pelanggan;
use Illuminate\Support\Facades\Route;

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
Route::get('/create_invitation', function () {
    return view('frontend/tema1/create_invitation');
});
Route::get('/dashboard_user', function () {
    return view('backend/dashboard_user');
});
Route::get('/dashboard_user2', function () {
    return view('backend/dashboard_user2');
});
Route::get('/dashboard_admin', function () {
    return view('backend/index');
});

Route::get('/vendor', function () {
    return view('frontend/tema1/vendor');
});
Route::get('/mitra', function () {
    return view('frontend/tema1/mitra');
});
Route::get('/tema2', function () {
    return view('frontend/tema/tema2');
});
Route::get('/tema4', function () {
    return view('frontend/tema/tema4');
});
Route::get('/tema1', function () {
    return view('frontend/tema/tema1');
});
Route::get('/tema1_preview', function () {
    return view('frontend/tema/tema1_preview');
});
Route::get('/tema_1', function () {
    return view('frontend/tema1/tema1');
});
// routes/web.php
Route::get('/admin/dashboard', function () {
    return view('backend/index');
})->name('admin.dashboard');



Route::get('/admin/akun', function () {
    return view('backend.akun.index');
})->name('admin.akun');


Route::get('/admin/vendor', function () {
    return view('backend.vendor.index');
})->name('admin.vendor');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('tema', TemaController::class);
    Route::resource('kategori', KategoriController::class);
    Route::resource('musik', MusikController::class);
});
Route::resource('frontend', FrontendController::class);
Route::resource('/pelanggan', PelangganController::class);

Route::get('/undangan/buat/{id}', [PelangganController::class, 'create'])->name('undangan.create');
Route::get('/transaksi/{id}', [TransaksiController::class, 'create'])->name('transaksi.create');
Route::get('/preview-tema/{slug}', [FrontendController::class, 'previewTema'])->name('preview.tema');
// routes/web.php
Route::get('/tema-preview/{id}', function ($id) {
    $pelanggan = \App\Models\Pelanggan::with('tema')->findOrFail($id);
    return view('frontend.tema.' . $pelanggan->tema->link, compact('pelanggan'));
})->name('tema.preview');


Route::delete('/gallery/{id}', [GaleryController::class, 'destroy'])->name('gallery.destroy');

// ok
Route::resource('/user', UserController::class);

// Login & Register
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Google OAuth
Route::get('/auth/google/redirect', [AuthController::class, 'redirectToGoogle'])->name('google.redirect');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');