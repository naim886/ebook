<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DownloadController;

Route::get('/', [BookController::class, 'landing'])->name('landing');
Route::get('/category/{slug}', [BookController::class, 'category'])->name('category.show');
Route::get('/book/{id}', [BookController::class, 'show'])->name('book.show');

Route::post('/order', [OrderController::class, 'store'])->name('order.store');
Route::get('/order/success', [OrderController::class, 'success'])->name('order.success');

// Download link with token
Route::get('/download/{token}', [DownloadController::class, 'show'])->name('download.show');

// Admin Auth
Route::get('/admin/login', [AuthController::class, 'login'])->name('admin.login');
Route::post('/admin/authenticate', [AuthController::class, 'authenticate'])->name('admin.authenticate');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Admin Routes (protected by middleware)
Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('books', \App\Http\Controllers\Admin\BookController::class);
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);
    Route::resource('orders', \App\Http\Controllers\Admin\OrderController::class, ['only' => ['index', 'show', 'destroy']]);
    Route::post('/orders/{order}/approve', [\App\Http\Controllers\Admin\OrderController::class, 'approve'])->name('orders.approve');
    Route::post('/orders/{order}/reject', [\App\Http\Controllers\Admin\OrderController::class, 'reject'])->name('orders.reject');
});

