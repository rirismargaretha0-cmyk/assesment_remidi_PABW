<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LowonganController;
use App\Http\Controllers\LamaranController;
use App\Http\Controllers\ProfileController;

// Halaman depan (Welcome Page Laravel)
Route::get('/', function () { 
    return view('welcome'); 
});

Route::middleware(['auth'])->group(function () {
    // Dashboard Utama
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // --- FITUR KHUSUS ADMIN (Poin 3 & 4) ---
    Route::middleware(['role:admin'])->group(function () {
        // CRUD Lowongan (Kecuali daftar/index yang bisa dilihat semua)
        Route::resource('lowongan', LowonganController::class)->except(['index', 'show']);
        
        // Admin bisa HAPUS lamaran (Poin 4.5)
        Route::delete('/lamaran/{lamaran}', [LamaranController::class, 'destroy'])->name('lamaran.destroy');
    });

    // --- FITUR UMUM & PELAMAR (Poin 4) ---
    // Semua orang yang login bisa lihat daftar lowongan
    Route::get('/lowongan', [LowonganController::class, 'index'])->name('lowongan.index');
    
    // Pelamar bisa LIHAT, BUAT, dan EDIT lamaran (Poin 4.5)
    // Kita pakai resource agar simpel, tapi buang 'destroy' karena destroy cuma buat Admin di atas
    Route::resource('lamaran', LamaranController::class)->except(['destroy']);

    // Route Profile (Agar tidak error Route Not Found)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';