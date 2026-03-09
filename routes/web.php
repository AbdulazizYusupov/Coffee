<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DrinkController;
use App\Http\Controllers\AdditionController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\MainWarehouseController;
use App\Http\Controllers\WarehouseController;
use Illuminate\Support\Facades\Route;

// ============ AUTH ============
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ============ ADMIN ONLY ============
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', UserController::class);
});

// ============ ADMIN & MANAGER ============
Route::middleware(['auth', 'role:admin,manager'])->group(function () {
    Route::get('/', [OrderController::class, 'index'])->name('home');
    
    Route::resource('products', ProductController::class);
    Route::patch('products/{product}/restock', [ProductController::class, 'restock'])->name('products.restock');
    Route::resource('drinks', DrinkController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('additions', AdditionController::class);
    Route::resource('orders', OrderController::class);
    Route::resource('expenses', ExpenseController::class);
    // Katta ombor
    Route::resource('main-warehouse', MainWarehouseController::class);
    Route::get('main-warehouse/{mainWarehouse}/transfer', [MainWarehouseController::class, 'transferForm'])->name('main-warehouse.transfer-form');
    Route::post('main-warehouse/{mainWarehouse}/transfer', [MainWarehouseController::class, 'transfer'])->name('main-warehouse.transfer');
    
    // Kafe ombori (faqat ko'rish)
    Route::get('warehouse', [WarehouseController::class, 'index'])->name('warehouse.index');
});