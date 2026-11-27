<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FavoritController;
use Illuminate\Support\Facades\Route;


// Tamu: login & daftar
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.proses');
});

// Anggota: logout & favorit
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/favorit', [FavoritController::class, 'index'])->name('favorit.index');
    Route::post('/favorit/{book}', [FavoritController::class, 'toggle'])->name('favorit.toggle');
});
