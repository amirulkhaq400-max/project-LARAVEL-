<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Teknisi;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NotifikasiController;

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

        // Manajemen Tugas
        Route::resource('tugas', Admin\TugasController::class);
        Route::patch('tugas/{tugas}/status', [Admin\TugasController::class, 'updateStatus'])->name('tugas.updateStatus');

        // Manajemen User
        Route::resource('users', Admin\UserController::class)->except(['show']);

        // Laporan
        Route::get('/laporan', [Admin\LaporanController::class, 'index'])->name('laporan.index');

        // Notifikasi
        Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
        Route::patch('/notifikasi/{id}/read', [NotifikasiController::class, 'markRead'])->name('notifikasi.read');
        Route::post('/notifikasi/read-all', [NotifikasiController::class, 'readAll'])->name('notifikasi.readAll');
    });

/*
|--------------------------------------------------------------------------
| Teknisi Routes
|--------------------------------------------------------------------------
*/
Route::prefix('teknisi')
    ->name('teknisi.')
    ->middleware(['auth', 'role:teknisi'])
    ->group(function () {

        Route::get('/dashboard', [Teknisi\DashboardController::class, 'index'])->name('dashboard');

        // Tugas
        Route::get('/tugas', [Teknisi\TugasController::class, 'index'])->name('tugas.index');
        Route::get('/tugas/{tugas}', [Teknisi\TugasController::class, 'show'])->name('tugas.show');
        Route::post('/tugas/{tugas}/mulai', [Teknisi\TugasController::class, 'mulai'])->name('tugas.mulai');
        Route::post('/tugas/{tugas}/selesai', [Teknisi\TugasController::class, 'selesai'])->name('tugas.selesai');

        // Notifikasi
        Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
        Route::patch('/notifikasi/{id}/read', [NotifikasiController::class, 'markRead'])->name('notifikasi.read');
    });

/*
|--------------------------------------------------------------------------
| Redirect default
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('teknisi.dashboard');
    }
    return redirect()->route('login');
});
