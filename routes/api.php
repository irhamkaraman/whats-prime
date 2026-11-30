<?php

use App\Http\Controllers\Api\V1\DeviceStatusApiController;
use App\Http\Controllers\Api\V1\MessageApiController;
use App\Http\Controllers\Webhooks\WahaWebhookController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')
    ->middleware(['throttle:api-ip', 'device.token', 'throttle:client-api'])
    ->name('api.v1.')
    ->group(function () {
        Route::get('device', DeviceStatusApiController::class)->name('device.status');
        Route::post('messages/text', [MessageApiController::class, 'sendText'])->name('messages.text');
        Route::post('messages/media', [MessageApiController::class, 'sendMedia'])->name('messages.media');
    });

Route::post('webhooks/waha', WahaWebhookController::class)
    ->middleware('throttle:waha-webhook')
    ->name('webhooks.waha');
