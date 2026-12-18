<?php

use App\Http\Controllers\Api\VersionController;
use Illuminate\Support\Facades\Route;

Route::get('/phien-ban', [VersionController::class, 'show'])
    ->middleware('throttle:60,1')
    ->name('api.version');

Route::get('/tien-ich', [VersionController::class, 'extension'])
    ->middleware('throttle:60,1')
    ->name('api.extension');

Route::get('/goi-gpu', [VersionController::class, 'gpu'])
    ->middleware('throttle:60,1')
    ->name('api.gpu');
