<?php

use App\Http\Controllers\AdminPetugasController;
use App\Http\Controllers\AdoptionsController;
use App\Http\Controllers\AnimalsController;
use App\Http\Controllers\ReportsController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;

// Halaman Admin
Route::prefix('admin')->group(function (){
    Route::redirect('/', 'admin/dashboard');
    Route::get('/dashboard', [AdminPetugasController::class, 'dashboard'])->name('admin.dashboard');
    // User Data
    Route::get('/user-data', [AdminPetugasController::class, 'user_data'])->name('admin.user-data');
    
    // Animal Data
    Route::get('/animal-data', [AnimalsController::class, 'animal_data'])->name('admin.animal-data');
    
    // Adoption Data
    Route::get('/adoption-data', [AdoptionsController::class, 'adoption_data'])->name('admin.adoption-data');
    
    // Report Data
    Route::get('/report-data', [ReportsController::class, 'report_data'])->name('admin.report-data');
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

// USER
Route::get('/home', [UserController::class, 'home'])->name('home');
Route::get('/about_us', [UserController::class, 'aboutUs'])->name('about.us');
Route::get('/pelaporan', [UserController::class, 'pelaporan'])->name('pelaporan');

Route::middleware('auth')->group(function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/home');
})->name('logout');
