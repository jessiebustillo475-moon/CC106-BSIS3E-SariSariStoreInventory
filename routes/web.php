<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;

// Dashboard
Route::get('/', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::middleware('auth')->group(function () {

    // Products: both roles can browse
    Route::resource('products', ProductController::class)
        ->only(['index']);

    // Orders: both roles can place and view orders
    Route::resource('orders', OrderController::class)
        ->only(['index', 'create', 'store', 'show']);

    // Vendor-only modules
    Route::middleware('role:vendor')->group(function (){

        // Update Order Status
        Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])
        ->name('orders.update-status');

        // Category Management
        Route::resource('categories', CategoryController::class);

        // Product Management: vendor-only actions
        Route::resource('products', ProductController::class)
            ->except(['index']);

        // Stock Movement
        Route::resource('stock-movements', StockMovementController::class)
            ->only(['index', 'create', 'store']);
    });

    // Profile Management: both roles
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Breeze authentication routes
require __DIR__.'/auth.php';
