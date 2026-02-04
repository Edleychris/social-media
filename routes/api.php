<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\PostController;
use App\Http\Controllers\API\CommentController;
use App\Http\Controllers\API\AdminController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/posts', [PostController::class, 'index']);
Route::get('/posts/{id}', [PostController::class, 'show']);

// The Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    
    // Posts
    Route::apiResource('posts', PostController::class)->except(['index', 'show']);
    
    // Comments
    Route::apiResource('comments', CommentController::class)->only(['store', 'update', 'destroy']);
    
    // Admin specific routes
    Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
    Route::get('/posts', [AdminController::class, 'adminPosts']);
    Route::get('/posts/{id}/comments', [AdminController::class, 'postComments']);
    Route::get('/dashboard-stats', [AdminController::class, 'dashboardStats']);
});
});