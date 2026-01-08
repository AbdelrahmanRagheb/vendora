<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\AdminController;
use App\Http\Controllers\Vendor\VendorController;
use App\Http\Controllers\Vendor\ProductController as VendorProductController;
use App\Http\Controllers\Vendor\OrderController as VendorOrderController;
use App\Http\Controllers\Frontend\ShopController;
use App\Http\Controllers\Frontend\CartController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/rbac-diagnostic', function() {
    return view('rbac-test');
})->name('rbac.diagnostic');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function(){
    Route::get('/login', [AdminController::class, 'login'])->middleware('guest:admin')->name('login');
    Route::post('/login', [AdminController::class, 'handleLogin'])->middleware('guest:admin')->name('login.submit');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
    
    // Protected Admin Routes - Strict RBAC enforcement
    Route::middleware(['ensure.role:admin'])->group(function(){
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/test-rbac', [\App\Http\Controllers\Backend\TestRBACController::class, 'testAdminAccess'])->name('test.rbac');
        
        // Vendor Management
        Route::get('/vendors', [\App\Http\Controllers\Backend\VendorManagementController::class, 'index'])->name('vendors.index');
        Route::get('/vendors/{id}', [\App\Http\Controllers\Backend\VendorManagementController::class, 'show'])->name('vendors.show');
        Route::post('/vendors/{id}/approve', [\App\Http\Controllers\Backend\VendorManagementController::class, 'approve'])->name('vendors.approve');
        Route::post('/vendors/{id}/reject', [\App\Http\Controllers\Backend\VendorManagementController::class, 'reject'])->name('vendors.reject');
        
        // Product Management
        Route::get('/products', [\App\Http\Controllers\Backend\ProductManagementController::class, 'index'])->name('products.index');
        Route::post('/products/{id}/approve', [\App\Http\Controllers\Backend\ProductManagementController::class, 'approve'])->name('products.approve');
        Route::post('/products/{id}/reject', [\App\Http\Controllers\Backend\ProductManagementController::class, 'reject'])->name('products.reject');
        Route::delete('/products/{id}', [\App\Http\Controllers\Backend\ProductManagementController::class, 'destroy'])->name('products.destroy');
        
        // Order Management
        Route::get('/orders', [\App\Http\Controllers\Backend\OrderManagementController::class, 'index'])->name('orders.index');
        Route::get('/orders/{id}', [\App\Http\Controllers\Backend\OrderManagementController::class, 'show'])->name('orders.show');
        Route::post('/orders/{id}/status', [\App\Http\Controllers\Backend\OrderManagementController::class, 'updateStatus'])->name('orders.updateStatus');
        
        // Category Management
        Route::resource('categories', \App\Http\Controllers\Backend\CategoryController::class);
    });
});

// Vendor Routes
Route::prefix('vendor')->name('vendor.')->group(function(){
    Route::get('/login', [VendorController::class, 'login'])->middleware('guest:vendor')->name('login');
    Route::post('/login', [VendorController::class, 'handleLogin'])->middleware('guest:vendor')->name('login.submit');
    Route::post('/logout', [VendorController::class, 'logout'])->name('logout');
    
    // Protected Vendor Routes - Strict RBAC enforcement
    Route::middleware(['ensure.role:vendor'])->group(function(){
        Route::get('/dashboard', [VendorController::class, 'dashboard'])->name('dashboard');
        Route::get('/test-rbac', [\App\Http\Controllers\Backend\TestRBACController::class, 'testVendorAccess'])->name('test.rbac');
        
        // Product Management
        Route::resource('products', VendorProductController::class);
        
        // Order Management
        Route::get('/orders', [VendorOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{id}', [VendorOrderController::class, 'show'])->name('orders.show');
    });
});

// Frontend/Customer Routes
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/product/{slug}', [ShopController::class, 'show'])->name('product.show');

// Cart Routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{productId}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update/{productId}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{productId}', [CartController::class, 'remove'])->name('cart.remove');

// Customer Authentication Routes
Route::get('/register', [\App\Http\Controllers\Auth\CustomerAuthController::class, 'showRegister'])->middleware('guest')->name('customer.register');
Route::post('/register', [\App\Http\Controllers\Auth\CustomerAuthController::class, 'register'])->middleware('guest')->name('customer.register.submit');
Route::get('/login', [\App\Http\Controllers\Auth\CustomerAuthController::class, 'showLogin'])->middleware('guest')->name('customer.login');
Route::post('/login', [\App\Http\Controllers\Auth\CustomerAuthController::class, 'login'])->middleware('guest')->name('customer.login.submit');
Route::post('/logout', [\App\Http\Controllers\Auth\CustomerAuthController::class, 'logout'])->name('customer.logout');

// Catch-all route for 404
Route::fallback(function () {
    return view('errors.404');
});

// require __DIR__.'/auth.php';

