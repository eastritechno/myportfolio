<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\LoginUserController;
use App\Http\Controllers\ProfileController;

// ✅ Halaman utama
Route::get('/', [HomeController::class, 'index'])->name('home');

// ✅ Halaman portofolio
Route::get('/portfolio', function () {
    return view('pages.portfolio');
});

// Login
Route::get('/login', [LoginUserController::class, 'create'])->name('login');
Route::post('/login', [LoginUserController::class, 'store'])->name('login.store');

// ✅ Register routes
Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');

Route::post('/logout', function () {
    Auth::logout(); // keluar dari sesi
    request()->session()->invalidate(); // hapus sesi
    request()->session()->regenerateToken(); // regenerate CSRF token

    return redirect('/')->with('success', 'Anda telah keluar.');
})->name('logout');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');
});