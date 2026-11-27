<?php

use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminBookController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\PublicCategoryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\LoanController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// ==========================================
// 1. AUTENTIKASI (LOGIN & REGISTER)
// ==========================================
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.proses');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.proses');


// ==========================================
// 2. HALAMAN PUBLIK & USER
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/books', [BookController::class, 'index'])->name('books.index');
Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');
Route::get('/books/{book}/read', [BookController::class, 'read'])->name('books.read');
Route::get('/categories', [PublicCategoryController::class, 'index'])->name('categories.index');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/guide', [LoanController::class, 'guide'])->name('guide');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::get('/favorites', [UserController::class, 'favorites'])->name('favorites');
    Route::get('/loans', [UserController::class, 'loans'])->name('loans');
    Route::get('/settings', [UserController::class, 'settings'])->name('settings');
    Route::post('/settings', [UserController::class, 'updateSettings'])->name('settings.update');
    
    Route::post('/favorites/{book}', [FavoriteController::class, 'toggle'])->name('favorites.toggle');
    Route::post('/loans/{book}', [LoanController::class, 'store'])->name('loans.store');
    Route::post('/loans/{loan}/return', [UserController::class, 'returnBook'])->name('user.loans.return');    
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    })->name('logout');
});


// ==========================================
// 3. HALAMAN ADMIN (DIKUNCI)
// ==========================================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Profil Khusus Super Admin
    Route::get('/profile', [AdminProfileController::class, 'index'])->name('profile');

    Route::resource('categories', AdminCategoryController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('books', AdminBookController::class)->except(['show']);

    Route::get('loans/active', [App\Http\Controllers\Admin\AdminLoanController::class, 'active'])->name('loans.active');
    Route::get('loans/returned', [App\Http\Controllers\Admin\AdminLoanController::class, 'returned'])->name('loans.returned');
    Route::post('loans/{loan}/return', [App\Http\Controllers\Admin\AdminLoanController::class, 'returnBook'])->name('loans.return');    Route::get('racks', [App\Http\Controllers\Admin\AdminRackController::class, 'index'])->name('racks.index');
    Route::post('racks', [App\Http\Controllers\Admin\AdminRackController::class, 'store'])->name('racks.store');
    Route::delete('racks/{rack}', [App\Http\Controllers\Admin\AdminRackController::class, 'destroy'])->name('racks.destroy');
    Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
    Route::post('users', [AdminUserController::class, 'store'])->name('users.store');
    Route::put('users/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
});
