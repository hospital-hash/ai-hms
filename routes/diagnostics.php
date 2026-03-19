<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Diagnostics\MasterController;
use App\Http\Controllers\Diagnostics\TransactionController;
use App\Http\Controllers\Diagnostics\ReportController;
Route::group(['middleware' => 'auth'], function () {
    Route::group(['prefix'=>'diagnostics'],function (){
        ##########  ajax route goes here    ##########  
        Route::get('/get_diagnostic_service_heads_by_user_id', [MasterController::class, 'get_diagnostic_service_heads_by_user_id'])->name('/get_diagnostic_service_heads_by_user_id');
        Route::get('/get_diagnostic_service_master_by_service_head_id', [MasterController::class, 'get_diagnostic_service_master_by_service_head_id'])->name('/get_diagnostic_service_master_by_service_head_id');
        Route::get('/get_diagnostic_radiology_receptions', [MasterController::class, 'get_diagnostic_radiology_receptions'])->name('/get_diagnostic_radiology_receptions');
        Route::get('/store_template_in_session', [MasterController::class, 'store_template_in_session'])->name('/store_template_in_session');
        Route::post('/store_template_in_session', [MasterController::class, 'store_template_in_session'])->name('/store_template_in_session');
        Route::get('/get_diagnostic_reporting', [MasterController::class, 'get_diagnostic_reporting'])->name('/get_diagnostic_reporting');
        Route::group(['prefix'=>'master'],function (){
            ##########  route for radiology right master
            Route::get('/radiology-rights-master', [MasterController::class, 'radiology_rights_master'])->name('/radiology-rights-master');
            Route::post('/store-radiology-rights-master', [MasterController::class, 'store_radiology_rights_master'])->name('/store-radiology-rights-master');
            ##########  route for template master
            Route::get('/template-master', [MasterController::class, 'template_master'])->name('/template-master');
            Route::get('/template-list', [MasterController::class, 'template_list'])->name('/template-list');
            Route::post('/store-template-master', [MasterController::class, 'store_template_master'])->name('/store-template-master');
            Route::get('/{id}/edit-template-master/{timestamp}', [MasterController::class, 'edit_template_master'])->name('/{id}/edit-template-master/{timestamp}');
            Route::post('/{id}/update-template-master/{timestamp}', [MasterController::class, 'edit_template_master'])->name('/{id}/update-template-master/{timestamp}');
            Route::get('/{id}/delete-template-master/{timestamp}', [MasterController::class, 'delete_template_master'])->name('/{id}/delete-template-master/{timestamp}');

        }); 

        Route::group(['prefix'=>'transaction'],function (){
            Route::get('/radiology-reception', [TransactionController::class, 'radiology_reception'])->name('/radiology-reception');
            Route::post('/radiology-reception', [TransactionController::class, 'radiology_reception'])->name('/radiology-reception');
            Route::post('/sample-details', [TransactionController::class, 'sample_details'])->name('/sample-details');
            Route::post('/store-sample-collection', [TransactionController::class, 'store_sample_collection'])->name('/store-sample-collection');
            Route::get('/reporting', [TransactionController::class, 'reporting'])->name('/reporting');
            Route::post('/reporting', [TransactionController::class, 'reporting'])->name('/reporting');
            Route::post('/store-reporting', [TransactionController::class, 'store_reporting'])->name('/store-reporting');
            Route::get('/reporting-authorized', [TransactionController::class, 'reporting_authorized'])->name('/reporting-authorized');
            Route::post('/reporting-authorized', [TransactionController::class, 'reporting_authorized'])->name('/reporting-authorized');
            Route::post('/store-reporting-authorized', [TransactionController::class, 'store_report_authorized'])->name('/store-reporting-authorized');
            Route::get('/endoscopy', [TransactionController::class, 'endoscopy'])->name('/endoscopy');
        }); 

        Route::group(['prefix'=>'reports'],function (){
            Route::get('/print-authorized-report/{order_id}/{service_order_id}/{request_id}/{reporting_id}', [ReportController::class, 'print_authorized_report'])->name('/print-authorized-report/{order_id}/{service_id}/{request_id}/{reporting_id}');
            Route::get('/radiology-report', [ReportController::class, 'radiology_report'])->name('/radiology-report');
            Route::post('/radiology-report', [ReportController::class, 'radiology_report'])->name('/radiology-report');
            Route::get('/radio-test-wise-summary', [ReportController::class, 'radio_test_wise_summary'])->name('/radio-test-wise-summary');
            Route::post('/radio-test-wise-summary', [ReportController::class, 'radio_test_wise_summary'])->name('/radio-test-wise-summary');

            Route::get('/radio-dept-wise-summary', [ReportController::class, 'radio_dept_wise_summary'])->name('/radio-dept-wise-summary');
            Route::post('/radio-dept-wise-summary', [ReportController::class, 'radio_dept_wise_summary'])->name('/radio-dept-wise-summary');
            Route::get('/consumption-report', [ReportController::class, 'consumption_report'])->name('/consumption-report');
            Route::get('/ecg-report', [ReportController::class, 'ecg_report'])->name('/ecg-report');
            
            Route::get('/report-authorization', [ReportController::class, 'report_authorization'])->name('/report-authorization');
            Route::post('/report-authorization', [ReportController::class, 'report_authorization'])->name('/report-authorization');
        });
    });   

    
});

