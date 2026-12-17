<?php

use App\Http\Controllers\Api\VersionController;
use Illuminate\Support\Facades\Route;

Route::get('/phien-ban', [VersionController::class, 'show'])
    ->middleware('throttle:60,1')
    ->name('api.version');
