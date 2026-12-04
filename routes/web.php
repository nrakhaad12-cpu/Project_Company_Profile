<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StartupController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminStartupController;
use App\Http\Controllers\LaporanStartupController;
use App\Http\Controllers\AdminCompanyProfileController;
use App\Http\Controllers\AdminArticleController;

// Halaman publik
Route::get('/', [StartupController::class, 'index'])
    ->name('startups.index');

Route::get('/startups/{startup:slug}', [StartupController::class, 'show'])
    ->name('startups.show');

// Login dan logout
Route::get('/admin/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/admin/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/admin/logout', [AuthController::class, 'logout'])
    ->name('logout');

// Halaman admin yang dilindungi middleware
Route::middleware('admin')->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');
        
// Form edit startup
Route::get('/admin/startups/{startup}/edit', [AdminStartupController::class, 'edit'])
    ->name('admin.startups.edit');

// Simpan perubahan startup
Route::put('/admin/startups/{startup}', [AdminStartupController::class, 'update'])
    ->name('admin.startups.update');

// Hapus startup
Route::delete('/admin/startups/{startup}', [AdminStartupController::class, 'destroy'])
    ->name('admin.startups.destroy');

    Route::get('/admin/startups/laporan/pdf', [LaporanStartupController::class, 'cetak'])
    ->name('admin.startups.laporan');

    // Daftar startup
    Route::get('/admin/startups', [AdminStartupController::class, 'index'])
        ->name('admin.startups.index');

    // Form tambah startup
    Route::get('/admin/startups/create', [AdminStartupController::class, 'create'])
        ->name('admin.startups.create');

    // Simpan startup baru
    Route::post('/admin/startups', [AdminStartupController::class, 'store'])
        ->name('admin.startups.store');
        
            // CRUD Profil Perusahaan
    Route::resource('/admin/company-profiles', AdminCompanyProfileController::class)
        ->except(['show'])
        ->names('admin.company-profiles');

            // CRUD Artikel
    Route::resource('/admin/articles', AdminArticleController::class)
        ->except(['show'])
        ->names('admin.articles');
});