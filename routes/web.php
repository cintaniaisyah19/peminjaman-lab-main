<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaboratoriumController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StafController;
use Illuminate\Support\Facades\Route;

// ================== AUTH ==================
Route::middleware('guest')->group(function () {
    // Halaman login
    Route::get('/', [AuthController::class, 'login'])->name('login');
    Route::post('/', [AuthController::class, 'authenticate'])->name('login.authenticate');

    // Halaman registrasi
    Route::get('/register', [AuthController::class, 'register'])->name('register.index');
    Route::post('/register', [AuthController::class, 'create'])->name('register.create');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ================== ADMIN ==================
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::resource('laboratorium', LaboratoriumController::class)->except(['show']);
    Route::resource('peminjaman', PeminjamanController::class)->except(['show']);
});

// ================== USER ==================
Route::prefix('user')->middleware(['auth', 'user'])->group(function () {
    Route::controller(UserController::class)->group(function () {
        Route::get('/', 'index')->name('user.index');
        Route::post('/pinjam', 'pinjam')->name('user.pinjam');
    });

    // ✅ Tambahan route untuk profil user
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ================== STAF ==================
Route::prefix('staf')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'stafDashboard'])
        ->name('staf.dashboard');

// ================== PEMINJAMAN (Validasi) ==================
Route::get('/peminjaman', [StafController::class, 'peminjaman'])
    ->name('staf.peminjaman');

Route::post('/peminjaman/approve/{id}', [StafController::class, 'approve'])
    ->name('staf.peminjaman.approve');

Route::post('/peminjaman/reject/{id}', [StafController::class, 'reject'])
    ->name('staf.peminjaman.reject');

    // ================== PENGEMBALIAN ==================
    Route::get('/pengembalian', [PeminjamanController::class, 'pengembalian'])
        ->name('staf.pengembalian');
    Route::post('/pengembalian/{id}', [PeminjamanController::class, 'konfirmasiPengembalian'])
        ->name('staf.pengembalian.konfirmasi');

// ================== KERUSAKAN ALAT ==================
Route::get('/kerusakan', [StafController::class, 'kerusakan'])
    ->name('staf.kerusakan');

Route::post('/kerusakan/input', [StafController::class, 'inputKerusakan'])
    ->name('staf.kerusakan.input');


// ================== UPLOAD SOP / PANDUAN ==================
Route::get('/sop', [StafController::class, 'sop'])
    ->name('staf.sop');

Route::post('/sop/upload', [StafController::class, 'uploadSOP'])
    ->name('staf.sop.upload');
});

