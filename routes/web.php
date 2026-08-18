<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/about', function () {
    return view('pages.about');
})->name('about');

Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

// Halaman produk berdasarkan kategori
Route::get('/products/category/{category:slug}', [ProductController::class, 'category'])
    ->name('products.category');

// Detail produk
Route::get('/products/{product:slug}', [ProductController::class, 'show'])
    ->name('products.show');