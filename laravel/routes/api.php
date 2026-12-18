<?php

use App\Http\Controllers\Api\CityController;
use App\Http\Controllers\Api\PharmacyController;
use App\Http\Controllers\Api\RegionController;
use App\Http\Controllers\Api\SearchController;
use App\Http\Controllers\BotWebhookController;
use Illuminate\Support\Facades\Route;

// (Справочная)
Route::prefix('v1')->middleware('throttle:60,1')->group(function () {
    Route::get('/regions', [RegionController::class, 'index']);
    Route::get('/cities', [CityController::class, 'city']);
    Route::get('/pharma', [PharmacyController::class, 'pharmacy']);
    Route::get('/search', [SearchController::class, 'search']);
});

Route::post('/webhooks/telegram/{bot}', [BotWebhookController::class, 'telegram']);
Route::post('/webhooks/max/{bot}', [BotWebhookController::class, 'max']);

// (Админка)
Route::prefix('v1/admin')->middleware(['auth:sanctum'])->group(function () {
    // tbd
});
