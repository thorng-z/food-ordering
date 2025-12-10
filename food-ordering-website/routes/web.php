<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AdminController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [FoodController::class, 'index']);

Route::middleware('auth')->group(function () {
    Route::post('/cart/add/{id}', [CartController::class, 'add']);
    Route::get('/checkout', [OrderController::class, 'checkout']);
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard']);
});

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard']);

    // Categories
    Route::get('/categories', [AdminController::class, 'categories']);
    Route::post('/categories', [AdminController::class, 'storeCategory']);
    Route::delete('/categories/{id}', [AdminController::class, 'deleteCategory']);

    // Foods
    Route::get('/foods', [AdminController::class, 'foods']);
    Route::post('/foods', [AdminController::class, 'storeFood']);
    Route::delete('/foods/{id}', [AdminController::class, 'deleteFood']);

    // Orders
    Route::get('/orders', [AdminController::class, 'orders']);
    Route::post('/orders/{id}/status', [AdminController::class, 'updateOrderStatus']);
});

