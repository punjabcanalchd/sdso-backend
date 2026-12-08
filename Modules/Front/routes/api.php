<?php

use Illuminate\Support\Facades\Route;
use Modules\Front\Http\Controllers\FooterController;
use Modules\Front\Http\Controllers\GalleryController;
use Modules\Front\Http\Controllers\HomeController;
use Modules\Front\Http\Controllers\MenuController;
use Modules\Front\Http\Controllers\NotificationController;
use Modules\Front\Http\Controllers\PageController;
use Modules\Front\Http\Controllers\TranslationController;
use Modules\Front\Http\Controllers\SaveQueryController;

Route::prefix('front')->group(function () {
    Route::get('/home/{language?}', [HomeController::class, 'index'])
    ->where('language', 'en|pb');
    // Dynamic Translations
    Route::get('/translations/{language?}', [TranslationController::class, 'index'])
        ->where('language', 'en|pb');
    // Pages
   Route::get('/pages/{language}/{pageId}', [PageController::class, 'show'])
    ->where('language', 'en|pb');
    Route::get(
            '/noticeboard/{language}/{id}',
            [NotificationController::class, 'noticeboard']
        )->where('language', 'en|pb');
    Route::get('/home', [HomeController::class, 'index']);

    // Gallery & Media
    Route::get('/gallery/{id?}', [GalleryController::class, 'showGallery']);
    Route::get('/media/{id?}', [GalleryController::class, 'showGallery']);
    Route::get('/work-gallery', [GalleryController::class, 'index']);
    Route::post('/query',[SaveQueryController::class, 'store']);
});
