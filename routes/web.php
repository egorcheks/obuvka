<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Главная страница и каталог (доступно всем)
Route::get('/', [CatalogController::class, 'index'])->name('home');
Route::get('/catalog/{product}', [CatalogController::class, 'show'])->name('catalog.show');

// Умный редирект после логина (заглушка для Breeze)
Route::get('/dashboard', function () {
    if (in_array(auth()->user()->role, ['admin', 'manager'])) {
        return redirect()->route('admin.orders.index');
    }
    return redirect()->route('home');
})->middleware(['auth'])->name('dashboard');

// Роуты, доступные только авторизованным пользователям
Route::middleware('auth')->group(function () {
    
    // Корзина
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');

    // История заказов пользователя
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');

    // Админка (заказы)
    Route::get('/admin/orders', [AdminOrderController::class, 'index'])->name('admin.orders.index');
    Route::get('/admin/orders/{order}', [AdminOrderController::class, 'show'])->name('admin.orders.show');
    Route::get('/admin/orders/{order}/edit', [AdminOrderController::class, 'edit'])->name('admin.orders.edit');
    Route::put('/admin/orders/{order}', [AdminOrderController::class, 'update'])->name('admin.orders.update');
    Route::delete('/admin/orders/{order}', [AdminOrderController::class, 'destroy'])->name('admin.orders.destroy');

    // Стандартные роуты профиля от Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Подключаем стандартные роуты авторизации Breeze
require __DIR__.'/auth.php';