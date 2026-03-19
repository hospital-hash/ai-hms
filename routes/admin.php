<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\Transactions\{
    CancellationController,
};
use App\Http\Controllers\Admin\Reports\WardBedRevenueController;


Route::group(['middleware' => 'auth'], function () {
    Route::group(['prefix'=>'admin/'],function (){
        ##########  route for soc apply & modify  ##########
        Route::get('/get_service_head_and_services_by_billing_head_id', [AdminController::class, 'get_service_head_and_services_by_billing_head_id']);
        Route::get('/modify_soc_service_master_discount', [AdminController::class, 'modify_soc_service_master_discount']);

        Route::get('/insert_update_doctor_conultation_fee', [AdminController::class, 'insert_update_doctor_conultation_fee']);

        Route::group(['prefix'=>'master/'], function(){
            Route::get('/soc-bulk-upload-export', [AdminController::class, 'soc_bulk_upload_export']);
            Route::post('/soc-bulk-export', [AdminController::class, 'soc_bulk_export']);
            Route::post('/soc-bulk-import', [AdminController::class, 'soc_bulk_import']);
            Route::post('/soc-bulk-update', [AdminController::class, 'soc_bulk_update']);
            Route::group(['prefix'=>'admin-master/'], function(){

            });
        });
        Route::group(['prefix'=>'transaction/'], function(){
            Route::group(['prefix'=>'cancellation/'], function(){
                Route::get('hospital-bill-cancellation', [CancellationController::class, 'hospital_bill_cancellation'])->name('Hospital Bill Cancellation');
                Route::get('{id}/hospital-bill-cancellation-details/{cancellation_no}', [CancellationController::class, 'hospital_bill_cancellation'])->name('Hospital Bill Cancellation Details');
                Route::post('{id}/hospital-bill-cancellation-details/{cancellation_no}', [CancellationController::class, 'hospital_bill_cancellation'])->name('Hospital Bill Cancellation Details');
                Route::post('store-hospital-bill-cancellation', [CancellationController::class, 'store_hospital_bill_cancellation'])->name('Store Hospital Bill Cancellation');
                ##########   route for ipd payment cancellation
                Route::get('ipd-payment-cancellation', [CancellationController::class, 'ipd_payment_cancellation'])->name('Ipd Payment Cancellation');
                Route::post('ipd-payment-cancellation', [CancellationController::class, 'ipd_payment_cancellation'])->name('Ipd Payment Cancellation');

                // Route::controller(CancellationController::class)->group(function(){
                //     Route::get('hospital-bill-cancellation', 'hospital_bill_cancellation')->name('Hospital Bill Cancellation');
                //     Route::get('{id}/hospital-bill-cancellation-details/{cancellation_no}', 'hospital_bill_cancellation')->name('Hospital Bill Cancellation Details');
                //     Route::post('{id}/hospital-bill-cancellation-details/{cancellation_no}', 'hospital_bill_cancellation')->name('Hospital Bill Cancellation Details');
                //     Route::post('store-hospital-bill-cancellation', 'store_hospital_bill_cancellation')->name('Store Hospital Bill Cancellation');
                // });

                Route::get('hospital-payment-cancellation', [CancellationController::class, 'hospital_payment_cancellation'])->name('Hospital Bill Cancellation');
                Route::get('{uid}/hospital-payment-cancellation-details/{time_stmp}', [CancellationController::class, 'hospital_payment_cancellation_details'])->name('Hospital Bill Cancellation');
                Route::post('{uid}/hospital-payment-cancellation-details/{time_stmp}', [CancellationController::class, 'hospital_payment_cancellation_details'])->name('Hospital Bill Cancellation');

                Route::get('{type}-service-cancellation', [CancellationController::class, 'hopsital_service_cancellation'])->name('{type}-service-cancellation');
                Route::post('{type}-service-cancellation', [CancellationController::class, 'hopsital_service_cancellation'])->name('{type}-service-cancellation');
                Route::get('cancel-{type}-service', [CancellationController::class, 'cancel_hopsital_service'])->name('cancel-{type}-service');
            });
        });
        Route::group(['prefix'=>'report/'], function(){
            Route::get('/department-admission-summary', [ReportController::class, 'department_admission_summary']);
            Route::post('/department-admission-summary', [ReportController::class, 'department_admission_summary']);

            Route::get('/doctor-admission-summary', [ReportController::class, 'doctor_admission_summary']);
            Route::post('/doctor-admission-summary', [ReportController::class, 'doctor_admission_summary']);

            Route::get('/company-discharge-summary', [ReportController::class, 'company_discharge_summary']);
            Route::post('/company-discharge-summary', [ReportController::class, 'company_discharge_summary']);

            Route::get('/ward-bed-revenue', [WardBedRevenueController::class, 'generateReport']);
            Route::post('/ward-bed-revenue', [WardBedRevenueController::class, 'generateReport']);
            
        });
    });   
    
});

