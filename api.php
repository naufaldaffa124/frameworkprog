<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\NewsApiController;
use App\Http\Controllers\Api\CategoryApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::get('/test', function () {
    return response()->json(['message' => 'API is working!']);
});

// =============================================
// AUTHENTICATION ROUTES (TANPA PREFIX v1)
// =============================================
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected Auth Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
});

// =============================================
// API VERSION 1 ROUTES
// =============================================
Route::prefix('v1')->group(function () {
    
    // --- PUBLIC ROUTES ---
    Route::get('/news', [NewsApiController::class, 'index']);
    Route::get('/news/{slug}', [NewsApiController::class, 'show']);
    Route::get('/categories', [CategoryApiController::class, 'index']);
    Route::get('/categories/{slug}/news', [CategoryApiController::class, 'news']);
    
    // --- ADMIN ROUTES (PROTECTED) ---
    Route::prefix('admin')->middleware('auth:sanctum')->group(function () {
        
        // News CRUD
        Route::post('/news', [NewsApiController::class, 'store']);
        Route::put('/news/{id}', [NewsApiController::class, 'update']);
        Route::delete('/news/{id}', [NewsApiController::class, 'destroy']);
        Route::patch('/news/{id}/toggle-publish', [NewsApiController::class, 'togglePublish']);
        
        // Categories CRUD
        Route::get('/categories', [CategoryApiController::class, 'index']);
        Route::post('/categories', [CategoryApiController::class, 'store']);
        Route::put('/categories/{id}', [CategoryApiController::class, 'update']);
        Route::delete('/categories/{id}', [CategoryApiController::class, 'destroy']);
        
        // Dashboard Stats
        Route::get('/stats', [NewsApiController::class, 'stats']);
    });
});

// =============================================
// FALLBACK ROUTE
// =============================================
Route::fallback(function () {
    return response()->json([
        'success' => false,
        'message' => 'Endpoint tidak ditemukan.'
    ], 404);
});