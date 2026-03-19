<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MIS\Reports\SummaryReportController;
use App\Http\Controllers\MIS\Reports\DashboardSummaryController;



Route::group(['middleware' => 'auth'], function () {
    
    Route::group(['prefix'=>'mis'],function (){
        Route::group(['prefix'=>'master'],function (){
            #########  route for manage pro master
            

        }); 

        ##########  prefix route for ot transactions
        //////////  route for ot request booking
        Route::group(['prefix'=>'transaction/'],function (){
            //  route for store level one master data
            
        }); 
        ##########  prefix route for ot reports
        Route::group(['prefix'=>'reports/summary/'],function (){
             //  route for level one report
            Route::get('/{type}-company-wise-ipd-outstanding', [SummaryReportController::class, 'companyWiseIpdOutStanding'])->name('/{type}-company-wise-ipd-outstanding'); 
            Route::post('/{type}-company-wise-ipd-outstanding', [SummaryReportController::class, 'companyWiseIpdOutStanding'])->name('/{type}-company-wise-ipd-outstanding'); 

            Route::get('/company-wise-ipd-summary', [SummaryReportController::class, 'companyWiseIpdSummary'])->name('/company-wise-ipd-summary'); 
            Route::post('/company-wise-ipd-summary', [SummaryReportController::class, 'companyWiseIpdSummary'])->name('/company-wise-ipd-summary'); 
            
        }); 
        Route::group(['prefix'=>'reports/dashboard-summary/'],function (){
           Route::get('/{type}-summary-report', [DashboardSummaryController::class, 'dashboardSummaryReport'])->name('/{type}-summary-report'); 
           
           
       });     
    });   
});

