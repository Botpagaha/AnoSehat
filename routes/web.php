<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\MakananController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\ProfilKesehatanController;
use App\Http\Controllers\User\RekomendasiController;
use Illuminate\Support\Facades\Route;

// ── Halaman utama → redirect ke login ──────────────────────
Route::get('/', fn() => redirect()->route('login'));

// ── Auth (tamu saja) ───────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',    [AuthController::class, 'login'])->name('login.post');
    Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ── Admin ──────────────────────────────────────────────────
Route::middleware(['auth', 'isAdmin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // CRUD Makanan
    Route::resource('makanan', MakananController::class);

    // CRUD Menu (termasuk kelola bahan per menu)
    Route::resource('menu', MenuController::class);
    Route::post('menu/{menu}/bahan',         [MenuController::class, 'tambahBahan'])->name('menu.bahan.tambah');
    Route::delete('menu/{menu}/bahan/{detail}', [MenuController::class, 'hapusBahan'])->name('menu.bahan.hapus');

    // Kelola User
    Route::resource('users', AdminUserController::class)->except('create', 'store');
});

// ── User ───────────────────────────────────────────────────
Route::middleware(['auth', 'isUser'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {

    // Dashboard
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');

    // Profil Kesehatan
    Route::resource('profil', ProfilKesehatanController::class)
        ->only(['create', 'store', 'edit', 'update', 'show']);

    // Rekomendasi Menu
    Route::get('/rekomendasi',          [RekomendasiController::class, 'index'])->name('rekomendasi.index');
    Route::post('/rekomendasi/hitung',  [RekomendasiController::class, 'hitung'])->name('rekomendasi.hitung');
    Route::get('/rekomendasi/riwayat',  [RekomendasiController::class, 'riwayat'])->name('rekomendasi.riwayat');
    Route::get('/rekomendasi/{id}',     [RekomendasiController::class, 'show'])->name('rekomendasi.show');
});
