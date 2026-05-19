<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Главная страница
Route::get('/', HomeController::class)->name('index');

// Просмотр всех товаров по категории
Route::get('/catalog/{category}', [CatalogController::class, 'index'])->name('catalog.index');

// Регистрация
Route::get('/register', [RegisterController::class, 'create'])->name('register.create');
Route::post('/register/store', [RegisterController::class, 'store'])->name('register.store');

// Авторизация
Route::get('/login', [LoginController::class, 'create'])->name('login.create');
Route::post('/login/store', [LoginController::class, 'store'])->name('login.store');

// Корзина
Route::middleware(['is_auth'])->controller(CartController::class)->prefix('/cart')->name('carts')->group(function () {
    Route::get('/', 'index')->name('index'); // Корзина пользователя
    Route::post('/{product}/store', 'store')->name('index'); // Добавление товара в корзину
});
