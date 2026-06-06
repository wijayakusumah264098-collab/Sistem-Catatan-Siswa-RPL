<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProyekController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [ProyekController::class, 'dashboard'])->name('dashboard');
    
    // Proyek CRUD
    Route::get('/proyek', [ProyekController::class, 'index'])->name('proyek.index');
    Route::get('/proyek/tambah', [ProyekController::class, 'create'])->name('proyek.create');
    Route::post('/proyek', [ProyekController::class, 'store'])->name('proyek.store');
    Route::get('/proyek/{id}/edit', [ProyekController::class, 'edit'])->name('proyek.edit');
    Route::put('/proyek/{id}', [ProyekController::class, 'update'])->name('proyek.update');
    Route::delete('/proyek/{id}', [ProyekController::class, 'destroy'])->name('proyek.destroy');
    
    // Laporan Page
    Route::get('/laporan', [ProyekController::class, 'laporan'])->name('proyek.laporan');
    
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
