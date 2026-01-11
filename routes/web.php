<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/kelas', [DashboardController::class, 'storeKelas'])->name('kelas.store');
    Route::put('/kelas/{id}', [DashboardController::class, 'updateKelas'])->name('kelas.update');
    Route::delete('/kelas/{id}', [DashboardController::class, 'destroyKelas'])->name('kelas.destroy');

    Route::post('/guru', [DashboardController::class, 'storeGuru'])->name('guru.store');
    Route::put('/guru/{id}', [DashboardController::class, 'updateGuru'])->name('guru.update');
    Route::delete('/guru/{id}', [DashboardController::class, 'destroyGuru'])->name('guru.destroy');

    Route::post('/siswa', [DashboardController::class, 'storeSiswa'])->name('siswa.store');
    Route::put('/siswa/{id}', [DashboardController::class, 'updateSiswa'])->name('siswa.update');
    Route::delete('/siswa/{id}', [DashboardController::class, 'destroySiswa'])->name('siswa.destroy');
});

require __DIR__.'/auth.php';
