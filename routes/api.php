<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\CheckoutApiController;
use App\Http\Controllers\Api\OrderApiController;
use App\Http\Controllers\Api\ReviewApiController;
use App\Http\Controllers\Api\WishlistApiController;
use App\Http\Controllers\Api\AdminApiController;
use App\Http\Middleware\AdminMiddleware;

// Public API Routes
Route::get('/categories', [CategoryApiController::class, 'index']);
Route::get('/products', [ProductApiController::class, 'index']);
Route::get('/products/{id}', [ProductApiController::class, 'show']);
Route::get('/products/{productId}/reviews', [ReviewApiController::class, 'index']);

// Public Auth Routes
Route::post('/register', [AuthApiController::class, 'register']);
Route::post('/login', [AuthApiController::class, 'login']);
Route::post('/forgot-password', [AuthApiController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthApiController::class, 'resetPassword']);

// Email Verification - verify link (public, called from email link without Bearer token)
Route::get('/email/verify/{id}/{hash}', [AuthApiController::class, 'verifyEmail'])
    ->middleware(['signed', 'throttle:6,1'])
    ->name('verification.verify');

// Protected API Routes (Require Authentication)
Route::middleware('auth:sanctum')->group(function () {
    // Get authenticated user
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Profile Management
    Route::get('/profile', [AuthApiController::class, 'profile']);
    Route::put('/profile', [AuthApiController::class, 'updateProfile']);
    Route::put('/change-password', [AuthApiController::class, 'changePassword']);
    Route::post('/logout', [AuthApiController::class, 'logout']);

    // Email Verification - resend (requires auth)
    Route::post('/email/verification-notification', [AuthApiController::class, 'resendVerification'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    // Confirm Password (requires auth)
    Route::post('/confirm-password', [AuthApiController::class, 'confirmPassword']);

    // Wishlist Routes
    Route::get('/wishlist', [WishlistApiController::class, 'index']);
    Route::post('/wishlist', [WishlistApiController::class, 'store']);
    Route::delete('/wishlist/{productId}', [WishlistApiController::class, 'destroy']);

    // Cart Routes
    Route::get('/cart', [CheckoutApiController::class, 'index']);
    Route::post('/cart', [CheckoutApiController::class, 'store']);
    Route::put('/cart/{id}', [CheckoutApiController::class, 'update']);
    Route::delete('/cart/{id}', [CheckoutApiController::class, 'destroy']);

    // Checkout Route
    Route::post('/checkout', [CheckoutApiController::class, 'checkout']);

    // Order Routes
    Route::get('/orders', [OrderApiController::class, 'index']);
    Route::get('/orders/{id}', [OrderApiController::class, 'show']);

    // Review Routes (Authenticated)
    Route::post('/reviews', [ReviewApiController::class, 'store']);
});

// Admin API Routes (Require Admin Role)
Route::middleware(['auth:sanctum', AdminMiddleware::class])->prefix('admin')->group(function () {
    // Admin Dashboard
    Route::get('/dashboard', [AdminApiController::class, 'dashboard']);
    
    // Product Management
    Route::get('/products', [AdminApiController::class, 'products']);
    Route::post('/products', [AdminApiController::class, 'storeProduct']);
    Route::put('/products/{id}', [AdminApiController::class, 'updateProduct']);
    Route::delete('/products/{id}', [AdminApiController::class, 'destroyProduct']);
    
    // Category Management
    Route::get('/categories', [AdminApiController::class, 'categories']);
    Route::post('/categories', [AdminApiController::class, 'storeCategory']);
    Route::put('/categories/{id}', [AdminApiController::class, 'updateCategory']);
    Route::delete('/categories/{id}', [AdminApiController::class, 'destroyCategory']);
    
    // Order Management
    Route::get('/orders', [AdminApiController::class, 'orders']);
    Route::get('/orders/{id}', [AdminApiController::class, 'showOrder']);
    Route::put('/orders/{id}/status', [AdminApiController::class, 'updateOrderStatus']);
    
    // User Management
    Route::get('/users', [AdminApiController::class, 'users']);
    Route::get('/users/{id}', [AdminApiController::class, 'showUser']);
});
