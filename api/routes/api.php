<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::group([
    'middleware' => 'api',
    'prefix' => 'auth'
], function ($router) {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);
    Route::get('me', [AuthController::class, 'me']);
});

// Authenticated routes
Route::group([
    'middleware' => ['api', 'auth:api']
], function ($router) {
    Route::post('user/profile', [App\Http\Controllers\UserProfileController::class, 'update']);
    Route::post('user/showroom', [App\Http\Controllers\UserProfileController::class, 'updateShowroom']);
    
    Route::get('models', [App\Http\Controllers\Model3DController::class, 'index']);
    Route::post('models', [App\Http\Controllers\Model3DController::class, 'store']);
    Route::delete('models/{id}', [App\Http\Controllers\Model3DController::class, 'destroy']);
    Route::patch('models/{id}/visibility', [App\Http\Controllers\Model3DController::class, 'updateVisibility']);
});

// Public routes (no auth required)
Route::get('showroom/{slug}', [App\Http\Controllers\ShowroomController::class, 'show']);

