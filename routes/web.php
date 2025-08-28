<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\ProductRecommendationController;


// Default home route
Route::get('/', function () {
    return view('welcome');
});

// All admin routes
Route::prefix('admin')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    
    // Users CRUD
    Route::resource('users', UserController::class);

    // Products CRUD
    Route::resource('products', ProductController::class);

    // Doctors CRUD
    Route::resource('doctors', DoctorController::class);

    // Product Recommendations CRUD
    Route::resource('recommendations', ProductRecommendationController::class);



});
