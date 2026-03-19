<?php

use Illuminate\Support\Facades\Route;

Route::group(['middleware' => 'auth'], function () {
    Route::group(['prefix'=>'helpdesk'],function (){
        Route::group(['prefix'=>'transaction'],function (){
            Route::get('/patient-search', [App\Http\Controllers\HelpDesk\TransactionController::class, 'patient_search'])->name('/patient-search');
            Route::get('/ot-charge-master', [App\Http\Controllers\OT\MasterController::class, 'ot_charge_master'])->name('/ot-charge-master');
        }); 
    });   
});

