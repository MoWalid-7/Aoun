<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DonationController;
use App\Http\Controllers\Api\AssistanceController;
use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\SocialAuthController;
use App\Http\Controllers\Api\DonationRequestController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/donation-requests', [DonationRequestController::class, 'index']);
Route::get('/donation-requests/{id}', [DonationRequestController::class, 'show']);

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);

    Route::post('/donate', [DonationController::class, 'store']);
    // Route::post('/request-assistance', [DonationRequestController::class, 'requestAssistance']);

    Route::post('/chat', [ChatController::class, 'sendMessage']);
    Route::get('/chat/history', [ChatController::class, 'getHistory']);

    // AI Recommendations
    Route::prefix('ai')->group(function () {
        Route::post('/recommend', [\App\Http\Controllers\Api\AiRecommendationController::class, 'recommend']);
        Route::get('/recommendations/{donorId}', [\App\Http\Controllers\Api\AiRecommendationController::class, 'recommendations_Ai']);
    });

    // Donation Request Management
    Route::post('/donation-requests', [DonationRequestController::class, 'store']);
    Route::post('/assistance-requests/{id}/publish', [DonationRequestController::class, 'publish']);
});
