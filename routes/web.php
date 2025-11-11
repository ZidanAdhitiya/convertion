<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AttributeController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\ConversionController;

Route::get('/', [ProductController::class, 'index'])->name('products.index');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
Route::post('/attributes', [AttributeController::class, 'store'])->name('attributes.store');
Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
Route::delete('/attributes/{attribute}', [AttributeController::class, 'destroy'])->name('attributes.destroy');
Route::post('/stocks', [StockController::class, 'store'])->name('stocks.store');
Route::delete('/stocks/{stock}', [StockController::class, 'destroy'])->name('stocks.destroy');
Route::post('/convert', [ConversionController::class, 'store'])->name('conversion.store');
