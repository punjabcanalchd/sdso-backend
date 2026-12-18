<?php

use Illuminate\Support\Facades\Route;
use Modules\Front\Http\Controllers\FooterController;
use Modules\Front\Http\Controllers\GalleryController;
use Modules\Front\Http\Controllers\HomeController;
use Modules\Front\Http\Controllers\MenuController;
use Modules\Front\Http\Controllers\NotificationController;
use Modules\Front\Http\Controllers\PageController;
use Modules\Front\Http\Controllers\SearchController;
use Modules\Front\Http\Controllers\SettingController;
use Modules\Front\Http\Controllers\TranslationController;
use Modules\Front\Http\Controllers\SaveQueryController;
use Modules\Front\Http\Controllers\FrontController;

Route::prefix('front')->group(function () {
    Route::get('/home/{language?}', [HomeController::class, 'index'])->where('language', 'en|pb');
    // Dynamic Translations
    Route::get('/translations/{language?}', [TranslationController::class, 'index'])->where('language', 'en|pb');

    // Pages
    Route::get('/pages/{language}/{pageId}', [PageController::class, 'show'])
        ->where('language', 'en|pb');
    Route::get('/noticeboard/{language}/{id}', [NotificationController::class, 'noticeboard'])
        ->where('language', 'en|pb');
    Route::get('/noticeboard/{id}', [NotificationController::class, 'noticeboard']);
    Route::get('/home', [HomeController::class, 'index']);

    // Search
    Route::get('/search/{language?}', [SearchController::class, 'index'])
        ->where('language', 'en|pb');

    // Site Theme
    Route::post('/theme', [SettingController::class, 'updateTheme']);

    // Gallery
    Route::get('/gallery/{id?}', [GalleryController::class, 'showGallery']);
    Route::get('/work-gallery', [GalleryController::class, 'index']);
    Route::get('/sitemap/{language}', [FrontController::class, 'sitemap'])->where('language', 'en|pb');
    Route::post('/query',[SaveQueryController::class, 'store']);
});
