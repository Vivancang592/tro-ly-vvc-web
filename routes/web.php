<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\DealController;
use App\Http\Controllers\DocController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\GoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/tai-ve', [DownloadController::class, 'index'])->name('download');
Route::get('/tai/{version}', [DownloadController::class, 'file'])
    ->middleware('throttle:20,1')
    ->name('download.file');
Route::get('/tai-extension/{version}', [DownloadController::class, 'extensionFile'])
    ->middleware('throttle:20,1')
    ->name('download.extension');
Route::get('/tai-goi-gpu/{version}', [DownloadController::class, 'gpuFile'])
    ->middleware('throttle:20,1')
    ->name('download.gpu');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{post:slug}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/docs', [DocController::class, 'index'])->name('docs.index');
Route::get('/docs/{doc:slug}', [DocController::class, 'show'])->name('docs.show');

Route::get('/uu-dai', [DealController::class, 'index'])->name('deals.index');
Route::get('/app/uu-dai', [DealController::class, 'embed'])->name('deals.embed');
Route::get('/go/{product:slug}', [GoController::class, 'show'])
    ->middleware('throttle:60,1')
    ->name('go');

Route::view('/chinh-sach', 'pages.policy')->name('policy');
Route::view('/dieu-khoan', 'pages.terms')->name('terms');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [RobotsController::class, 'index'])->name('robots');

