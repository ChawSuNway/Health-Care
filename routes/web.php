<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\HospitalController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\CentreController;
use App\Http\Controllers\AmbulanceController;
use App\Http\Controllers\ClinicController;
use App\Http\Controllers\NearMeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HospitalController as AdminHospitalController;
use App\Http\Controllers\Admin\DoctorController as AdminDoctorController;
use App\Http\Controllers\Admin\ClinicController as AdminClinicController;
use App\Http\Controllers\Admin\CentreController as AdminCentreController;
use App\Http\Controllers\Admin\AmbulanceController as AdminAmbulanceController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/hospitals', [HospitalController::class, 'index'])->name('hospitals.index');
Route::get('/hospitals/{hospital:slug}', [HospitalController::class, 'show'])->name('hospitals.show');

Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors.index');
Route::get('/doctors/{doctor:slug}', [DoctorController::class, 'show'])->name('doctors.show');

Route::get('/centres', [CentreController::class, 'index'])->name('centres.index');
Route::get('/centres/{centre:slug}', [CentreController::class, 'show'])->name('centres.show');

Route::get('/ambulances', [AmbulanceController::class, 'index'])->name('ambulances.index');
Route::get('/ambulances/{ambulance}', [AmbulanceController::class, 'show'])->name('ambulances.show');

Route::get('/clinics', [ClinicController::class, 'index'])->name('clinics.index');
Route::get('/clinics/{clinic:slug}', [ClinicController::class, 'show'])->name('clinics.show');

Route::get('/near-me', [NearMeController::class, 'index'])->name('near-me');
Route::post('/near-me/search', [NearMeController::class, 'search'])->name('near-me.search');

// Auth routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Admin routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('hospitals', AdminHospitalController::class)->except(['show']);
    Route::resource('doctors', AdminDoctorController::class)->except(['show']);
    Route::resource('clinics', AdminClinicController::class)->except(['show']);
    Route::resource('centres', AdminCentreController::class)->except(['show']);
    Route::resource('ambulances', AdminAmbulanceController::class)->except(['show']);
});
