<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\GiniCategoryController;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/sync', [GiniCategoryController::class, 'sync']);
Route::get('products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('products/store', [ProductController::class, 'store'])->name('products.store');
