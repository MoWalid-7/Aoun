<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DonationController;
use App\Http\Controllers\Api\AssistanceController;
use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\SocialAuthController;
use App\Http\Controllers\Api\DonationRequestController;
use Illuminate\Support\Facades\Route;

// Auth Routes
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('/reset-password', [AuthController::class, 'resetPassword']);

    // Social Auth عبر Browser/WebView (Redirect Flow)
    Route::get('/{provider}/redirect', [SocialAuthController::class, 'redirectToProvider']);
    Route::get('/{provider}/callback', [SocialAuthController::class, 'handleProviderCallback']);

    // Social Auth عبر Native SDK في فلاتر (الطريقة الأحسن)
    Route::post('/{provider}/verify-token', [SocialAuthController::class, 'verifyProviderToken']);
});

// Browsing Donation Cases (Public to Donors)
Route::get('/cases', [DonationRequestController::class, 'index']);
Route::get('/cases/{id}', [DonationRequestController::class, 'show']);

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {

    // Auth & Profile
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/user/profile', [AuthController::class, 'profile']);

    // Process a Donation
    Route::post('/donations', [DonationController::class, 'store']);

    // Assistance Requests (Submitted by Foundations)
    Route::post('/assistance-requests', [DonationRequestController::class, 'requestAssistance']);

    // Review Assistance Requests (By Admins - to Approve/Reject)
    Route::patch('/assistance-requests/{id}/review', [DonationRequestController::class, 'publish']);

    // Direct Creation of Cases (By Foundations, if they don't need approval)
    Route::post('/cases', [DonationRequestController::class, 'store']);

    // AI Chatbot
    Route::prefix('chatbot')->group(function () {
        Route::post('/send', [ChatController::class, 'sendMessage']);
        Route::get('/history', [ChatController::class, 'getHistory']);
    });

    // AI Recommendations
    Route::prefix('ai')->group(function () {
        Route::post('/recommendations/generate', [AiRecommendationController::class, 'recommend']);
        Route::get('/recommendations', [AiRecommendationController::class, 'recommendations_Ai']);
    });
});
