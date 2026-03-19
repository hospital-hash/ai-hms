<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Incentive\MasterController;
use App\Http\Controllers\Incentive\TransactionController;
use App\Http\Controllers\Incentive\ReportController;

Route::group(['middleware' => 'auth'], function () {
    Route::group(['prefix'=>'incentive/'],function (){
        
        Route::group(['prefix'=>'master/'],function (){
            ##########  item company wise incentive
            Route::get('company-incentive', [MasterController::class, 'company_list_for_incentive'])->name('/Company Incentive');
            Route::get('company-incentive/{tpaId}', [MasterController::class, 'company_wise_incentive'])->name('/Company Incentive');
            Route::post('company-incentive/{tpaId}', [MasterController::class, 'company_wise_incentive'])->name('/Company Incentive');
            
            
        }); 

        Route::group(['prefix'=>'transaction/'],function (){
            ##########  route for doctor incentive
            Route::get('doctor-incentive', [TransactionController::class, 'doctorIncentive'])->name('/doctor Incentive');
            Route::post('store-doctor-incentive', [TransactionController::class, 'storeDoctorIncentive'])->name('/doctor Incentive');
            Route::get('{uid}/doctor-incentive-invoice/{time_stamp}', [TransactionController::class, 'doctorIncentiveInvoice'])->name('/doctor Incentive');

            Route::get('doctor-incentive/{module}', [TransactionController::class, 'doctorIncentive'])->name('/doctor Incentive');

            Route::get('doctors-by-month-year-from-ipd', [TransactionController::class, 'doctorsByMonthYearFromIpd'])->name('/doctor Incentive');

            Route::get('doctor-incentive-approval', [TransactionController::class, 'doctorIncentiveApproval'])->name('/doctor-incentive-approval');
            Route::post('doctor-incentive-approval', [TransactionController::class, 'doctorIncentiveApproval'])->name('/doctor-incentive-approval');

            Route::post('store-doctor-incentive-approval', [TransactionController::class, 'storeDoctorIncentiveApproval'])->name('/store-doctor-incentive-approval');
        }); 
        ##################################################################################
        #######################     route for reports   ##################################
        ##################################################################################
        #######################     route for general reports   ##########################
        Route::group(['prefix'=>'reports/'], function(){
            Route::get('doctor-incentive', [ReportController::class, 'doctorIncentive'])->name('/doctor Incentive');
            Route::post('doctor-incentive', [ReportController::class, 'doctorIncentive'])->name('/doctor Incentive');

            Route::get('doctor-incentive/{type}', [ReportController::class, 'doctorIncentive'])->name('/doctor Incentive');
            Route::post('doctor-incentive/{type}', [ReportController::class, 'doctorIncentive'])->name('/doctor Incentive');
        });
    });   
});

