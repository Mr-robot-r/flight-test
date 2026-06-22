<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FlightController;
use App\Http\Controllers\Api\TransportController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/flights/search', [FlightController::class, 'search']);

    Route::get('/transport/search', [TransportController::class, 'search']);

    Route::get('/transport/{uid}/details', [TransportController::class, 'details']);

    Route::post('/auth/logout', [AuthController::class, 'logout']);

    Route::get('/auth/me', [AuthController::class, 'me']);
});