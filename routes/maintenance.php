<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Maintenance\MasterController;
use App\Http\Controllers\Maintenance\TransactonController;
use App\Http\Controllers\Maintenance\ReportController;


Route::group(['middleware' => 'auth'], function () {
    Route::group(['prefix'=>'maintenance/'],function (){

        Route::group(['prefix'=>'master/'], function(){
            Route::get('engineer-master', [MasterController::class, 'engineer_master'])->name('Engineer Master');
        });
        Route::group(['prefix'=>'transaction'],function (){
            

        }); 
        Route::group(['prefix'=>'reports'],function (){
            
        });   
    });   
});

