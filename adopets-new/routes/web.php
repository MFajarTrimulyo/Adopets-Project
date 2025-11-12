<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UserController;

// Halaman Admin
Route::prefix('admin')->group(function (){
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
});

// Halaman utama
Route::get('/', function () {
    return redirect('/home');
});

// LOGIN
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// REGISTER
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// HOME (setelah login)
Route::get('/home', [AuthController::class, 'home'])->name('home');
Route::get('/about_us', [UserController::class, 'aboutUs'])->name('about.us');


Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
})->name('logout');
