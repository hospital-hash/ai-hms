<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ModulesController;


Route::group(['middleware' => 'auth'], function () {
    // Route::get('/master-panel/hidden-urls', [App\Http\Controllers\ModulesController::class, 'master_panel_hidden_urls']);
    // Route::post('/master-panel/hidden-urls', [App\Http\Controllers\ModulesController::class, 'master_panel_hidden_urls']);
    Route::group(['prefix'=>'master-panel'],function (){
        Route::get('/hidden-urls', [ModulesController::class, 'master_panel_hidden_urls']);
        Route::post('/hidden-urls', [ModulesController::class, 'master_panel_hidden_urls']);
        
        Route::post('/daily-ipd-autopost-services', [ModulesController::class, 'daily_ipd_autopost_services']);
        Route::post('/at-a-glance-email', [ModulesController::class, 'at_a_glance_email']);
        Route::post('/hospital-day-book-email', [ModulesController::class, 'hospital_day_book_email']);
        Route::post('/pharmacy-day-book-email', [ModulesController::class, 'pharmacy_day_book_email']);
        Route::post('/hospital-daily-collection', [ModulesController::class, 'hospital_daily_collection']);
        Route::post('/pharmacy-daily-collection', [ModulesController::class, 'pharmacy_daily_collection']);
        Route::post('/store-daily-pharmacy-stock', [ModulesController::class, 'store_daily_pharmacy_stock']);
        Route::post('/store-daily-store-stock', [ModulesController::class, 'store_daily_store_stock']);

    });   
});

