<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\homecontroller;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\AspirasiController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SiswaDashboardController;

Auth::routes();

Route::get('/', function () {
    return view('welcome');
});

// Siswa routes (without auth middleware, using custom role middleware)
Route::middleware(['role:siswa'])->group(function () {
    Route::get('/siswa/dashboard', [SiswaDashboardController::class, 'dashboard'])->name('siswa.dashboard');
    Route::get('/siswa/aspirasi/create', [AspirasiController::class, 'create'])->name('siswa.aspirasi.create');
    Route::post('/siswa/aspirasi', [AspirasiController::class, 'store'])->name('siswa.aspirasi.store');
    Route::get('/siswa/riwayat', [AspirasiController::class, 'riwayat'])->name('siswa.riwayat');
});

Route::middleware(['auth'])->group(function () {
    // Admin routes
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('home', homecontroller::class);
        Route::resource('siswa', SiswaController::class);
        Route::resource('kategori', KategoriController::class);
        Route::resource('aspirasi', AspirasiController::class);
        Route::post('/aspirasi/{aspirasi}/updateStatus', [AspirasiController::class, 'updateStatus'])->name('aspirasi.updateStatus');
        Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    });
});

// Logout route (handles POST logout from sidebar)
Route::post('/logout', function () {
    Auth::logout();
    session()->forget(['siswa_nis', 'siswa_nama', 'role']);
    return redirect('/');
})->name('logout');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
