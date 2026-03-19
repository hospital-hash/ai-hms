<?php

// ── Store Gate Pass Routes ─────────────────────────────────────────────────────
// Add these inside your web.php route group

use App\Http\Controllers\StoreGatePassController;

Route::prefix('store/gatepass')->name('gatepass.')->group(function () {

    Route::get('/',                     [StoreGatePassController::class, 'index'])      ->name('index');
    Route::get('/create',               [StoreGatePassController::class, 'create'])     ->name('create');
    Route::post('/save',                [StoreGatePassController::class, 'save'])       ->name('save');
    Route::get('/search',               [StoreGatePassController::class, 'search'])     ->name('search');
    Route::get('/{id}',                 [StoreGatePassController::class, 'show'])       ->name('show');
    Route::get('/{id}/print',           [StoreGatePassController::class, 'print'])      ->name('print');
    Route::get('/{id}/return',          [StoreGatePassController::class, 'returnForm']) ->name('return.form');
    Route::post('/{id}/return',         [StoreGatePassController::class, 'returnSave']) ->name('return.save');
    Route::post('/{id}/cancel',         [StoreGatePassController::class, 'cancel'])     ->name('cancel');

});
