<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\VehicleCategoryController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\StatusController;


Route::get('/', function () {
    return view('check-status');
});

// Auth
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin routes
Route::middleware(['auth'])->group(function () {
    Route::get('/categories', [VehicleCategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [VehicleCategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [VehicleCategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}/edit', [VehicleCategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [VehicleCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [VehicleCategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/vehicles', [VehicleController::class, 'index'])->name('vehicles.index');
    Route::get('/vehicles/create', [VehicleController::class, 'create'])->name('vehicles.create');
    Route::post('/vehicles', [VehicleController::class, 'store'])->name('vehicles.store');
    Route::get('/vehicles/{vehicle}/edit', [VehicleController::class, 'edit'])->name('vehicles.edit');
    Route::put('/vehicles/{vehicle}', [VehicleController::class, 'update'])->name('vehicles.update');
    Route::post('/vehicles/{vehicle}/status', [VehicleController::class, 'updateStatus'])->name('vehicles.updateStatus');
    Route::delete('/vehicles/{vehicle}', [VehicleController::class, 'destroy'])->name('vehicles.destroy');
});

// Public routes
Route::get('/tracking', [StatusController::class, 'showForm'])->name('tracking.form');
Route::post('/tracking', [StatusController::class, 'lookup'])->name('tracking.lookup');
