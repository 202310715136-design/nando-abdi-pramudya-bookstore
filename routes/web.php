<?php

use App\Http\Controllers\{AuthController, UserController, AdminController, OrderController};
use Illuminate\Support\Facades\Route;

// Tamu (Public)
Route::get('/', [UserController::class, 'index']);
Route::get('/about', function() { return view('user.about'); });
Route::post('/contact', [UserController::class, 'contact']);


Route::post('/midtrans-callback', [OrderController::class, 'callback']);

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout']);

// User Terautentikasi
Route::middleware('auth')->group(function () {
    Route::post('/cart/add/{id}', [UserController::class, 'addToCart']);
    Route::get('/cart', [UserController::class, 'cart']);
    Route::post('/checkout', [OrderController::class, 'checkout']);

    // Rute Baru Keranjang
    Route::put('/cart/update/{id}', [UserController::class, 'updateCart']);
    Route::delete('/cart/delete/{id}', [UserController::class, 'deleteCart']);
});

// Admin Panel (Proteksi Middleware IsAdmin)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
    Route::post('/admin/category', [AdminController::class, 'storeCategory']);
    Route::post('/admin/book', [AdminController::class, 'storeBook']);
    
    // Rute Baru Admin
    Route::put('/admin/category/{id}', [AdminController::class, 'updateCategory']);
    Route::delete('/admin/category/{id}', [AdminController::class, 'deleteCategory']);
    Route::put('/admin/book/{id}', [AdminController::class, 'updateBook']);
    Route::delete('/admin/book/{id}', [AdminController::class, 'deleteBook']);
});