<?php

use App\Http\Controllers\Api\AiUsageApiController;
use App\Http\Controllers\Api\DeliveryStatusApiController;
use App\Http\Controllers\Api\NotificationApiController;
use App\Http\Controllers\Api\SourceApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group.
|
*/

Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toISOString(),
    ]);
});

// All API routes use api-auth middleware and rate limiting
Route::middleware(['api.auth', 'api.rate-limit'])->prefix('v1')->group(function () {
    // Notifications
    Route::get('notifications', [NotificationApiController::class, 'index']);
    Route::get('notifications/latest', [NotificationApiController::class, 'latest']);
    Route::get('notifications/{id}', [NotificationApiController::class, 'show']);

    // Sources
    Route::get('sources', [SourceApiController::class, 'index']);
    Route::get('sources/{id}', [SourceApiController::class, 'show']);

    // Delivery Status
    Route::get('delivery', [DeliveryStatusApiController::class, 'index']);
    Route::get('delivery/pending', [DeliveryStatusApiController::class, 'pending']);
    Route::get('delivery/{id}', [DeliveryStatusApiController::class, 'show']);

    // AI Usage
    Route::get('ai-usage', [AiUsageApiController::class, 'index']);
    Route::get('ai-usage/daily', [AiUsageApiController::class, 'daily']);
});

// Webhook endpoint (separate auth via signature)
Route::post('webhook/delivery', [DeliveryStatusApiController::class, 'webhook']);
