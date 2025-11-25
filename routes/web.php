<?php

use App\Http\Controllers\AdminPetugasController;
use App\Http\Controllers\AdoptionsController;
use App\Http\Controllers\AnimalsController;
use App\Http\Controllers\AnimalTypesController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\StatistikController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;

// Public Page
Route::get('/', function () {
    return redirect('/home');
});

Route::get('/home', [UserController::class, 'home'])->name('home');
Route::get('/daftar-hewan', [UserController::class, 'listAnimal'])->name('daftar.hewan');
Route::get('/about_us', [UserController::class, 'aboutUs'])->name('about.us');


// Guest Page
Route::middleware('guest')->group(function(){
    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    
    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');

    // Forgot
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');

    // Reset Passwort
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});


// Auth Page
Route::middleware('auth')->group(function () {
    
    // Profile
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    
    // Adopsi
    Route::get('/adopsi/form/{id}', [AdoptionsController::class, 'showForm'])->name('adoption.form');
    Route::post('/adopsi/store', [AdoptionsController::class, 'store'])->name('adoption.store');

    // Adopsiku Route
    Route::get('/adopsiku', [AdoptionsController::class, 'myAdoptions'])->name('adopsiku');
    
    // Laporanku
    Route::get('/laporanku', [ReportsController::class, 'myReports'])->name('laporanku');
    
    // Pelaporan
    Route::get('/pelaporan', [ReportsController::class, 'create'])->name('pelaporan');
    Route::post('/pelaporan', [ReportsController::class, 'store'])->name('pelaporan.store');


    // Logout
    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/home');
    })->name('logout');

    // Notification
    Route::get('/notifications/read/{id}', [NotificationController::class, 'markAsRead'])->name('notifications.read');
});

Route::middleware(['auth', 'hakakses:Admin,Petugas'])->prefix('manage')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [AdminPetugasController::class, 'dashboard'])->name('dashboard.index');

    // Animal Type Data
    Route::resource('animal-types', AnimalTypesController::class, [
        'as' => 'admin'
    ]);

    // Animal Data
    Route::prefix('animal-data')->name('admin.animal-data.')->group(function() {
        Route::get('/', [AnimalsController::class, 'index'])->name('index');
        Route::get('/create', [AnimalsController::class, 'create'])->name('create');
        Route::post('/', [AnimalsController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AnimalsController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AnimalsController::class, 'update'])->name('update');
        Route::delete('/{id}', [AnimalsController::class, 'destroy'])->name('destroy');
        Route::post('/change-status/{id}', [AnimalsController::class, 'change_status'])->name('change-status');
        
        // Create from Report
        Route::get('/create/report/{reportId}', [AnimalsController::class, 'createFromReport'])->name('create-from-report');
    });

    // Adoption Data
    Route::prefix('adoption-data')->name('admin.adoption-data.')->group(function() {
        Route::get('/', [AdoptionsController::class, 'adoption_data'])->name('index'); // Changed to index for consistency
        Route::post('/change-status/{id}', [AdoptionsController::class, 'change_status'])->name('change-status');
        Route::delete('/{id}', [AdoptionsController::class, 'destroy'])->name('destroy');
    });

    // Report Data
    Route::prefix('report-data')->name('admin.report-data.')->group(function() {
        Route::get('/', [ReportsController::class, 'report_data'])->name('index');
        Route::delete('/{id}', [ReportsController::class, 'destroy'])->name('destroy');
        Route::post('/change-status/{id}', [ReportsController::class, 'change_status'])->name('change-status');
    });
});


Route::middleware(['auth', 'hakakses:Admin'])->prefix('admin')->group(function () {
    
    // Redirect /admin to the shared dashboard
    Route::redirect('/', '/manage/dashboard');

    // User Data
    Route::get('/user-data', [AdminPetugasController::class, 'user_data'])->name('admin.user-data.index');
    Route::post('/user-data/change-role/{id}', [AdminPetugasController::class, 'change_role'])->name('admin.user-data.change-role');

    // Statistik dan Print
    Route::get('/statistics', [StatistikController::class, 'index'])->name('admin.statistics.index');
    Route::get('/statistics/print', [StatistikController::class, 'print_pdf'])->name('admin.statistics.print');
});

