<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Главная страница
Route::get('/', HomeController::class)->name('index');

// Просмотр всех товаров по категории
Route::get('/{category}', [CatalogController::class, 'index'])->name('catalog.index');

// Корзина
Route::middleware(['is_auth'])->controller(CartController::class)->prefix('/cart')->name('carts')->group(function () {
    Route::get('/', 'index')->name('index'); // Корзина пользователя
    Route::post('/{product}/store', 'store')->name('index'); // Добавление товара в корзину
});
