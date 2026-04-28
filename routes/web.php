<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

// Публичные страницы
Route::get('/', [PageController::class, 'index']);
Route::get('/shop', [PageController::class, 'shop'])->name('shop');
Route::get('/story', [PageController::class, 'story'])->name('story');
Route::get('/locator', [PageController::class, 'locator'])->name('locator');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// Товары
Route::get('/products', [PageController::class, 'products'])->name('products');
Route::get('/products/seasonal', [PageController::class, 'seasonal'])->name('products.seasonal');
Route::get('/products/signature', [PageController::class, 'signature'])->name('products.signature');
Route::get('/products/classic', [PageController::class, 'classic'])->name('products.classic');

// Аутентификация
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Корзина
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart/increase/{id}', [CartController::class, 'increase'])->name('cart.increase');
Route::get('/cart/decrease/{id}', [CartController::class, 'decrease'])->name('cart.decrease');
Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

// Админ-панель (только для администраторов)
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Управление товарами
    Route::get('/products', [AdminController::class, 'products'])->name('admin.products');
    Route::get('/products/create', [AdminController::class, 'createProduct'])->name('admin.product.create');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('admin.product.store');
    Route::get('/products/{id}/edit', [AdminController::class, 'editProduct'])->name('admin.product.edit');
    Route::put('/products/{id}', [AdminController::class, 'updateProduct'])->name('admin.product.update');
    Route::delete('/products/{id}', [AdminController::class, 'deleteProduct'])->name('admin.product.delete');
    
    // Пользователи
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
});
