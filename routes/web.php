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

// Public Page
Route::get('/', function () {
    return redirect('/home');
});

Route::get('/home', [UserController::class, 'home'])->name('home');
Route::get('/daftar-hewan', [UserController::class, 'listAnimal'])->name('daftar.hewan');
Route::get('/about_us', [UserController::class, 'aboutUs'])->name('about.us');


// Guest Page
Route::middleware('guest')->group(function(){
    // LOGIN
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    
    // REGISTER
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});


// Auth Page
Route::middleware('auth')->group(function () {
    
    // Profile
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    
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
});

// Admin Page
Route::middleware('hakakses:Admin')->prefix('admin')->group(function (){
    Route::redirect('/', 'admin/dashboard');
    Route::get('/dashboard', [AdminPetugasController::class, 'dashboard'])->name('admin.dashboard.index');

    // User Data
    Route::get('/user-data', [AdminPetugasController::class, 'user_data'])->name('admin.user-data');

    // Animal Data
    Route::get('/animal-data', [AnimalsController::class, 'animal_data'])->name('admin.animal-data');

    // Adoption Data
    Route::get('/adoption-data', [AdoptionsController::class, 'adoption_data'])->name('admin.adoption-data');
    Route::get('/user-data', [AdminPetugasController::class, 'user_data'])->name('admin.user-data.index');
    Route::post('/user-data/change-role/{id}', [AdminPetugasController::class, 'change_role'])->name('admin.user-data.change-role');

    // Animal Types Data
    Route::get('/animal-types', [App\Http\Controllers\AnimalTypesController::class, 'index'])->name('admin.animal-type-data.index');
    Route::get('/animal-types/create', [App\Http\Controllers\AnimalTypesController::class, 'create'])->name('admin.animal-type-data.create');
    Route::post('/animal-types', [App\Http\Controllers\AnimalTypesController::class, 'store'])->name('admin.animal-type-data.store');
    Route::get('/animal-types/{id}/edit', [App\Http\Controllers\AnimalTypesController::class, 'edit'])->name('admin.animal-type-data.edit');
    Route::put('/animal-types/{id}', [App\Http\Controllers\AnimalTypesController::class, 'update'])->name('admin.animal-type-data.update');
    Route::delete('/animal-types/{id}', [App\Http\Controllers\AnimalTypesController::class, 'destroy'])->name('admin.animal-type-data.destroy');

    // Animal Data
    Route::get('/animal-data', [AnimalsController::class, 'index'])->name('admin.animal-data.index');
    Route::get('/animal-data/create', [AnimalsController::class, 'create'])->name('admin.animal-data.create');
    Route::post('/animal-data', [AnimalsController::class, 'store'])->name('admin.animal-data.store');
    Route::get('/animal-data/{id}/edit', [AnimalsController::class, 'edit'])->name('admin.animal-data.edit');
    Route::put('/animal-data/{id}', [AnimalsController::class, 'update'])->name('admin.animal-data.update');
    Route::delete('/animal-data/{id}', [AnimalsController::class, 'destroy'])->name('admin.animal-data.destroy');
    Route::post('/animal-data/change-status/{id}', [AnimalsController::class, 'change_status'])->name('admin.animal-data.change-status');
    // Tambah Animal Laporan
    Route::get('/animal-data/create/report/{reportId}', [App\Http\Controllers\AnimalsController::class, 'createFromReport'])->name('admin.animal-data.create-from-report');

    // Adoption Data
    Route::get('/adoption-data', [AdoptionsController::class, 'adoption_data'])->name('admin.adoption-data.index');
    Route::post('/adoption-data/change-status/{id}', [AdoptionsController::class, 'change_status'])->name('admin.adoption-data.change-status');
    Route::delete('/adoption-data/{id}', [AdoptionsController::class, 'destroy'])->name('admin.adoption-data.destroy');

    // Report Data
    Route::get('/report-data', [ReportsController::class, 'report_data'])->name('admin.report-data.index');
    Route::delete('/report-data/{id}', [ReportsController::class, 'destroy'])->name('admin.report-data.destroy');
    Route::post('/report-data/change-status/{id}', [ReportsController::class, 'change_status'])->name('admin.report-data.change-status');
});

