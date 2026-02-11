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
    return redirect('/login');
});

// Siswa routes (without auth middleware, using custom role middleware)
Route::middleware(['role:siswa'])->group(function () {
    Route::get('/siswa/dashboard', [SiswaDashboardController::class, 'dashboard'])->name('siswa.dashboard');
    Route::get('/siswa/aspirasi/create', [AspirasiController::class, 'create'])->name('siswa.aspirasi.create');
    Route::get('/siswa/aspirasi/tambah', [AspirasiController::class, 'tambah'])->name('siswa.aspirasi.tambah');
    Route::post('/siswa/aspirasi', [AspirasiController::class, 'store'])->name('siswa.aspirasi.store');
    Route::get('/siswa/riwayat', [AspirasiController::class, 'riwayat'])->name('siswa.riwayat');

    // Allow siswa to view a single aspirasi (same controller method) without hitting admin middleware
    Route::get('/siswa/aspirasi/{aspirasi}', [AspirasiController::class, 'show'])->name('siswa.aspirasi.show');
    
    // Allow siswa to edit their own aspirasi
    Route::get('/siswa/aspirasi/{aspirasi}/edit', [AspirasiController::class, 'edit'])->name('siswa.aspirasi.edit');
    Route::put('/siswa/aspirasi/{aspirasi}', [AspirasiController::class, 'update'])->name('siswa.aspirasi.update');
    Route::delete('/siswa/aspirasi/{aspirasi}', [AspirasiController::class, 'destroy'])->name('siswa.aspirasi.destroy');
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

// Debug route only available in local environment to inspect session and cookies
if (app()->environment('local')) {
    Route::get('/debug/session', function () {
        return response()->json([
            'session' => session()->all(),
            'cookies' => request()->cookies->all(),
        ]);
    });
}

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
