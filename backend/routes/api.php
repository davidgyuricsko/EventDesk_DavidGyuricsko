<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\SupportRequestController;

Route::post('/login', [AuthController::class, 'login']);

/* PASSWORD RESET ROUTES */
Route::post('/password-reset-request', [AuthController::class, 'requestPasswordReset']);
Route::post('/password-reset', [AuthController::class, 'resetPassword']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::get('/events', [EventController::class, 'index']);
    Route::post('/events', [EventController::class, 'store']);
    Route::put('/events/{id}', [EventController::class, 'update']);
    Route::delete('/events/{id}', [EventController::class, 'destroy']);

    Route::get('/support-requests', [SupportRequestController::class, 'index']);
    Route::post('/support-requests', [SupportRequestController::class, 'store']);
    Route::put('/support-requests/{id}', [SupportRequestController::class, 'update']);
    Route::get('/my-support-requests', [SupportRequestController::class, 'myRequests']);

});