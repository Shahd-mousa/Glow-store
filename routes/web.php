<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StoreController;

Route::get('/', [StoreController::class, 'index'])->name('home');
Route::get('/product/{id}', [StoreController::class, 'show'])->name('product.show');
Route::get('/category/{name}', [StoreController::class, 'category'])->name('category.show');
Route::get('/checkout', [StoreController::class, 'checkout'])->name('checkout');
