<?php

use Illuminate\Support\Facades\Route;

// HOME PUBLIQUE (pas de middleware)
Route::get('/', function () {
    return view('home');   // => resources/views/home.blade.php
})->name('home');

// Dashboard (protégé, Breeze)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profil (protégé)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [\App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Routes d’auth (Breeze)
require __DIR__.'/auth.php';

// Admin (si tu as déjà le middleware 'admin')
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
});
