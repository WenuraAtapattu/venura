<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\CartController;
use App\Http\Controllers\API\CategoryController;
use App\Http\Controllers\API\OrderController;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\ReviewController;

// Public routes
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{product:slug}', [ProductController::class, 'show']);
Route::get('/categories', [CategoryController::class, 'index']);

// Protected routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {
    // Cart routes
    Route::prefix('cart')->group(function () {
        Route::get('/', [CartController::class, 'index']);
        Route::post('/add/{product}', [CartController::class, 'store']);
        Route::put('/update/{cartItem}', [CartController::class, 'update']);
        Route::delete('/remove/{cartItem}', [CartController::class, 'destroy']);
        Route::delete('/clear', [CartController::class, 'clear']);
        Route::get('/count', [CartController::class, 'count']);
    });

    // Order routes
    Route::apiResource('orders', OrderController::class);
    
    // Review routes
    Route::post('/products/{product}/reviews', [ReviewController::class, 'store']);
});

// MongoDB test endpoint
Route::get('/test-mongodb', function () {
    try {
        \App\Models\MongoDB\Product::create([
            'name' => 'Test Product',
            'price' => 9.99,
            'description' => 'Test MongoDB connection'
        ]);
        
        return response()->json([
            'status' => 'success',
            'message' => 'MongoDB is connected!',
            'data' => \App\Models\MongoDB\Product::all()
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ], 500);
    }
});