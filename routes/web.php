<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\ProgressLogController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// Halaman Awal = Login Admin
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Pelapor (Tanpa Login)
Route::get('/lapor', [PublicController::class, 'index'])->name('public.portal');
Route::post('/lapor', [PublicController::class, 'store'])->name('public.lapor.store');

// Halaman Admin (Wajib Login)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('facilities', FacilityController::class)->except(['create', 'show', 'edit']);
    Route::resource('locations', LocationController::class)->except(['create', 'show', 'edit']);
    Route::resource('reports', ReportController::class)->only(['index', 'show', 'update', 'destroy']);

    Route::post('/reports/{report}/logs', [ProgressLogController::class, 'store'])->name('logs.store');
    Route::put('/logs/{progressLog}', [ProgressLogController::class, 'update'])->name('logs.update');
    Route::delete('/logs/{progressLog}', [ProgressLogController::class, 'destroy'])->name('logs.destroy');
});