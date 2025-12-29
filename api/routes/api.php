<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::group([
    'middleware' => 'api',
    'prefix' => 'auth'
], function ($router) {
    Route::post('register', [AuthController::class, 'register']);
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
    Route::post('user/check-slug', [App\Http\Controllers\UserProfileController::class, 'checkSlug']);
    Route::get('user/usage', function () {
        return response()->json(auth()->user()->getUsage());
    });
    
    // Models - with ID validation
    Route::get('models/conversions-status', [App\Http\Controllers\Model3DController::class, 'getConversionsStatus']);
    Route::get('models', [App\Http\Controllers\Model3DController::class, 'index']);
    Route::get('models/{id}', [App\Http\Controllers\Model3DController::class, 'show'])
        ->where('id', '[0-9]+');
    Route::post('models', [App\Http\Controllers\Model3DController::class, 'store']);
    Route::put('models/{id}', [App\Http\Controllers\Model3DController::class, 'update'])
        ->where('id', '[0-9]+');
    Route::delete('models/{id}', [App\Http\Controllers\Model3DController::class, 'destroy'])
        ->where('id', '[0-9]+');
    Route::patch('models/{id}/visibility', [App\Http\Controllers\Model3DController::class, 'updateVisibility'])
        ->where('id', '[0-9]+');
    Route::post('models/{id}/convert', [App\Http\Controllers\Model3DController::class, 'convert'])
        ->where('id', '[0-9]+');
    Route::post('models/{id}/conversion/cancel', [App\Http\Controllers\Model3DController::class, 'cancelConversion'])
        ->where('id', '[0-9]+');
    Route::get('models/{id}/queue-position', [App\Http\Controllers\Model3DController::class, 'getQueuePosition'])
        ->where('id', '[0-9]+');
    Route::post('models/{id}/file', [App\Http\Controllers\Model3DController::class, 'updateFile'])
        ->where('id', '[0-9]+');
    Route::delete('models/{id}/file/glb', [App\Http\Controllers\Model3DController::class, 'deleteGlbFile'])
        ->where('id', '[0-9]+');
    Route::delete('models/{id}/file/usdz', [App\Http\Controllers\Model3DController::class, 'deleteUsdzFile'])
        ->where('id', '[0-9]+');

    // Model Images - with ID validation
    Route::post('models/{id}/images', [App\Http\Controllers\ModelImageController::class, 'store'])
        ->where('id', '[0-9]+');
    Route::delete('models/images/{id}', [App\Http\Controllers\ModelImageController::class, 'destroy'])
        ->where('id', '[0-9]+');
    Route::post('models/images/{id}/thumbnail', [App\Http\Controllers\ModelImageController::class, 'setThumbnail'])
        ->where('id', '[0-9]+');
    
    // Collections - with ID validation
    Route::get('collections', [App\Http\Controllers\CollectionController::class, 'index']);
    Route::post('collections', [App\Http\Controllers\CollectionController::class, 'store']);
    Route::put('collections/{id}', [App\Http\Controllers\CollectionController::class, 'update'])
        ->where('id', '[0-9]+');
    Route::delete('collections/{id}', [App\Http\Controllers\CollectionController::class, 'destroy'])
        ->where('id', '[0-9]+');

    // Subscriptions
    Route::post('subscription/checkout', [App\Http\Controllers\SubscriptionController::class, 'checkout']);
    Route::post('subscription/verify', [App\Http\Controllers\SubscriptionController::class, 'verify']);
    Route::get('subscription/status', [App\Http\Controllers\SubscriptionController::class, 'status']);
    Route::post('subscription/cancel', [App\Http\Controllers\SubscriptionController::class, 'cancel']);
    Route::post('subscription/resume', [App\Http\Controllers\SubscriptionController::class, 'resume']);
    
    // Leads - with ID validation
    Route::get('leads', [App\Http\Controllers\LeadsController::class, 'index']);
    Route::patch('leads/{id}/read', [App\Http\Controllers\LeadsController::class, 'markRead'])
        ->where('id', '[0-9]+');
    Route::delete('leads/{id}', [App\Http\Controllers\LeadsController::class, 'destroy'])
        ->where('id', '[0-9]+');
    
    // Analytics
    Route::get('analytics', [App\Http\Controllers\AnalyticsController::class, 'getStats']);
    
    // Custom Domains (Enterprise only)
    Route::get('custom-domain/status', [App\Http\Controllers\CustomDomainController::class, 'status']);
    Route::post('custom-domain/request', [App\Http\Controllers\CustomDomainController::class, 'request']);
    
    // Profile Management
    Route::put('user/profile', [App\Http\Controllers\ProfileController::class, 'update']);
    Route::put('user/password', [App\Http\Controllers\ProfileController::class, 'updatePassword']);
    Route::delete('user/delete', [App\Http\Controllers\ProfileController::class, 'destroy']);
    Route::post('user/showroom/regenerate-token', [App\Http\Controllers\UserProfileController::class, 'regenerateToken']);
});

// Public routes (no auth required) - with rate limiting
Route::middleware(['throttle:60,1'])->group(function () {
    Route::get('showroom/{slug}', [App\Http\Controllers\ShowroomController::class, 'show']);
    Route::post('showroom/{slug}/contact', [App\Http\Controllers\LeadsController::class, 'store'])
        ->middleware('throttle:10,1'); // Stricter limit for contact form
    Route::post('track/event', [App\Http\Controllers\AnalyticsController::class, 'trackEvent'])
        ->middleware('throttle:120,1'); // Higher limit for analytics
    Route::post('track/{modelId}', [App\Http\Controllers\AnalyticsController::class, 'trackView'])
        ->middleware('throttle:120,1')
        ->where('modelId', '[0-9]+'); // Higher limit for analytics
    Route::get('widget/{id}', [App\Http\Controllers\WidgetController::class, 'show'])
        ->where('id', '[0-9]+');
    Route::get('config/plans', [App\Http\Controllers\SubscriptionController::class, 'plans']);
    Route::post('contact', [App\Http\Controllers\ContactController::class, 'send'])
        ->middleware('throttle:10,1'); // Stricter limit for contact form
});

// Private showroom access (no auth, but requires token)
Route::middleware(['throttle:60,1'])->group(function () {
    Route::get('showroom/private/{token}', [App\Http\Controllers\ShowroomController::class, 'showPrivate']);
    Route::post('showroom/private/{token}/verify', [App\Http\Controllers\ShowroomController::class, 'verifyPassword'])
        ->middleware('throttle:5,1'); // Stricter limit for password verification
});
