<?php

use App\Http\Controllers\B2bPageController;
use App\Http\Controllers\PharmacyPageController;
use App\Livewire\PharmacySearch;
use Illuminate\Support\Facades\Route;

Route::domain('apteka.megabyteplus.ru')
    ->group(function () {

        Route::get('/', [B2bPageController::class, 'home'])
            ->name('b2b.home');

        Route::get('/price', [B2bPageController::class, 'price'])
            ->name('b2b.price');
        Route::get('/media', [B2bPageController::class, 'media'])
            ->name('b2b.media');
        Route::get('/cert', [B2bPageController::class, 'cert'])
            ->name('b2b.cert');

        Route::prefix('services')->name('b2b.services.')->group(function () {
            Route::get('/bolnitsa', [B2bPageController::class, 'bolnitsa'])
                ->name('bolnitsa');
            Route::get('/apteka', [B2bPageController::class, 'apteka'])
                ->name('apteka');
            Route::get('/mobile', [B2bPageController::class, 'mobile'])
                ->name('mobile');
        });

        Route::post('/leads', [B2bPageController::class, 'storeLead'])
            ->middleware('throttle:5,1')
            ->name('b2b.leads.store');

        Route::get('/{slug}', [B2bPageController::class, 'show'])
            ->name('b2b.page')
            ->where('slug', '[a-z0-9\-]+');
    });

Route::domain('apteki.megabyteplus.ru')
    ->group(function () {
        Route::get('/', [PharmacyPageController::class, 'index'])
            ->name('index');
        Route::get('/region/{regionUid}/city/{cityUid?}', [PharmacyPageController::class, 'city'])
            ->name('city');
        Route::get('/product/{id}', [PharmacyPageController::class, 'product'])
            ->name('product');
    });
