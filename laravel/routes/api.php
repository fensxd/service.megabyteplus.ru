<?php

use App\Http\Controllers\Api\RegionController;
use App\Http\Controllers\Api\CityController;
use App\Http\Controllers\Api\PharmacyController;
use App\Http\Controllers\Api\SearchController;

use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// (Справочная)
Route::prefix('v1')->middleware('throttle:30,1')->group(function () {
  Route::get('/regions', [RegionController::class, 'index']);
  Route::get('/cities', [CityController::class, 'city']);
  Route::get('/pharma', [PharmacyController::class, 'pharmacy']);

  Route::get('/search', [SearchController::class, 'search']);
});

// (Админка)
Route::prefix('v1/admin')->middleware(['auth:sanctum'])->group(function () {
  // tbd
});