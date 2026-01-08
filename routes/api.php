<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\OrderController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Public API Routes
Route::prefix('v1')->group(function () {
    // Products
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{id}', [ProductController::class, 'show']);
    
    // Categories
    Route::get('/categories', function () {
        return response()->json(\App\Models\Category::where('status', true)->get());
    });
    
    // Vendors
    Route::get('/vendors', [\App\Http\Controllers\Api\VendorController::class, 'index']);
    Route::get('/vendors/{id}', [\App\Http\Controllers\Api\VendorController::class, 'show']);
    Route::get('/vendors/{id}/analytics', [\App\Http\Controllers\Api\VendorController::class, 'analytics']);
});

// Protected API Routes (require authentication)
Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    // Orders
    Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);
    
    // Wishlist
    Route::get('/wishlist', function () {
        return response()->json(auth()->user()->wishlist()->with('product')->get());
    });
    Route::post('/wishlist/{productId}', function ($productId) {
        auth()->user()->wishlist()->create(['product_id' => $productId]);
        return response()->json(['message' => 'Added to wishlist']);
    });
    Route::delete('/wishlist/{productId}', function ($productId) {
        auth()->user()->wishlist()->where('product_id', $productId)->delete();
        return response()->json(['message' => 'Removed from wishlist']);
    });
    
    // Reviews
    Route::post('/products/{id}/reviews', function ($id, Request $request) {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string',
        ]);
        
        \App\Models\ProductReview::create([
            'product_id' => $id,
            'user_id' => auth()->id(),
            'rating' => $validated['rating'],
            'review' => $validated['review'],
        ]);
        
        return response()->json(['message' => 'Review submitted']);
    });
});
