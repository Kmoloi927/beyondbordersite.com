<?php

use App\Http\Controllers\Api\OlympusWebhookController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Olympus Pay signed webhook receiver (raw body HMAC-SHA256 verified, no CSRF)
Route::post('/webhooks/olympus', [OlympusWebhookController::class, 'handle'])
    ->name('api.webhooks.olympus');
