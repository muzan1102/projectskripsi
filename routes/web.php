<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// 1. Halaman Utama (Tanpa Login)
Route::get('/', function () {
    return view('welcome');
});

// 2. Group Khusus Admin (Hanya bisa diakses User dengan role 'admin')
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard'); // Memanggil file resources/views/admin/dashboard.blade.php
    })->name('admin.dashboard');
});

// 3. Group Khusus Karyawan (Hanya bisa diakses User dengan role 'karyawan')
Route::middleware(['auth', 'verified', 'role:karyawan'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard'); // Memanggil file resources/views/dashboard.blade.php
    })->name('dashboard');
});

// 4. Group Umum (Bisa diakses Admin maupun Karyawan selama sudah Login)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 5. Route Auth Bawaan Laravel Breeze (Login, Register, dll)
require __DIR__.'/auth.php';