<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Http;

Route::get('/', function () {
    // Ambil 3 produk pertama
    $response = Http::get('https://fakestoreapi.com/products?limit=3');
    $bestProducts = $response->json();
    return view('home', compact('bestProducts'));
});

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');
