<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\StoryController;

Route::prefix('auth')->group(function () {

    Route::post('/register', [AuthController::class, 'register']);

    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);
    Route::post('/stories/upload', [StoryController::class, 'upload']);
    Route::get('/stories', [StoryController::class, 'index']);
    Route::get('/story-image/{filename}', [StoryController::class, 'image']);
    Route::get('/profile/{id}', [AuthController::class, 'profile']);
});
