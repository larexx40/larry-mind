<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::prefix('v1')->group(function () {
    
    // Public Routes
    Route::get('/posts', [PostController::class, 'index']);
    Route::get('/posts/featured', [PostController::class, 'featured']);
    Route::get('/posts/{slug}', [PostController::class, 'showBySlug']);
    Route::get('/posts/category/{id}', [PostController::class, 'byCategory']);
    Route::get('/posts/{id}/comments', [CommentController::class, 'byPost']);
    
    Route::get('/categories', [CategoryController::class, 'active']);
    Route::get('/categories/{id}', [CategoryController::class, 'show']);
    
    Route::post('/comments', [CommentController::class, 'store']);
    
    // Authentication Routes
    Route::prefix('auth')->group(function () {
        Route::post('/login', [AuthController::class, 'login']);
        Route::post('/register', [AuthController::class, 'register']);
    });
    
    // Protected Routes (require authentication)
    Route::middleware('auth:sanctum')->group(function () {
        
        // Auth Management
        Route::prefix('auth')->group(function () {
            Route::get('/me', [AuthController::class, 'me']);
            Route::post('/logout', [AuthController::class, 'logout']);
            Route::post('/refresh', [AuthController::class, 'refresh']);
        });
        
        // Admin Routes (require admin role)
        Route::middleware('admin')->prefix('admin')->group(function () {
            
            // Posts Management
            Route::get('/posts', [PostController::class, 'index']);
            Route::post('/posts', [PostController::class, 'store']);
            Route::get('/posts/{id}', [PostController::class, 'show']);
            Route::put('/posts/{id}', [PostController::class, 'update']);
            Route::delete('/posts/{id}', [PostController::class, 'destroy']);
            Route::post('/posts/{id}/publish', [PostController::class, 'publish']);
            Route::post('/posts/{id}/unpublish', [PostController::class, 'unpublish']);
            Route::post('/posts/{id}/toggle-featured', [PostController::class, 'toggleFeatured']);
            
            // Categories Management
            Route::get('/categories', [CategoryController::class, 'index']);
            Route::post('/categories', [CategoryController::class, 'store']);
            Route::get('/categories/{id}', [CategoryController::class, 'show']);
            Route::put('/categories/{id}', [CategoryController::class, 'update']);
            Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);
            Route::get('/categories/stats', [CategoryController::class, 'stats']);
            
            // Comments Management
            Route::get('/comments', [CommentController::class, 'index']);
            Route::get('/comments/pending', [CommentController::class, 'pending']);
            Route::get('/comments/{id}', [CommentController::class, 'show']);
            Route::put('/comments/{id}', [CommentController::class, 'update']);
            Route::delete('/comments/{id}', [CommentController::class, 'destroy']);
            Route::post('/comments/{id}/approve', [CommentController::class, 'approve']);
            Route::post('/comments/{id}/reject', [CommentController::class, 'reject']);
            Route::post('/comments/bulk-update-status', [CommentController::class, 'bulkUpdate']);
            Route::get('/comments/stats', [CommentController::class, 'stats']);
        });
    });
    
    // Rate limiting for public endpoints
    Route::middleware('throttle:60,1')->group(function () {
        // Public endpoints that need rate limiting
        Route::post('/comments', [CommentController::class, 'store']);
        Route::prefix('auth')->group(function () {
            Route::post('/login', [AuthController::class, 'login']);
            Route::post('/register', [AuthController::class, 'register']);
        });
    });
});
