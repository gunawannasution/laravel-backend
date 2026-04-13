<?php

use App\Http\Controllers\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('products', ProductController::class);
// Route::apiResource('products', ProductController::class)
//     ->only(['index', 'show', 'store']);

// Route::get('products', [ProductController::class, 'index']);
// Route::post('products', [ProductController::class, 'store']);
// Route::get('products/{id}', [ProductController::class, 'show']);
// Route::put('products/{id}', [ProductController::class, 'update']); // Baris ini yang tadinya tidak ada
// Route::delete('products/{id}', [ProductController::class, 'destroy']);
