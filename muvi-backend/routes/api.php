<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ContentController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\DashboardController;

// Public routes
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/contents',          [ContentController::class, 'index']);   
    Route::post('/contents',         [ContentController::class, 'store']);   
    Route::get('/contents/search',   [ContentController::class, 'search']);  
    Route::get('/contents/{id}',     [ContentController::class, 'show']);    
    Route::put('/contents/{id}',     [ContentController::class, 'update']);  
    Route::delete('/contents/{id}',  [ContentController::class, 'destroy']); 
});