<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Complain\MasterController;
use App\Http\Controllers\Complain\TransactionController;
use App\Http\Controllers\Complain\ReportController;


Route::group(['middleware' => 'auth'], function () {
    Route::get('comp/trxn/my-comp', [TransactionController::class, 'my_complains']);
    Route::group(['prefix'=>'complain/'],function (){

        Route::group(['prefix'=>'master/'], function(){
            Route::get('department-master', [MasterController::class, 'department_master'])->name('Engineer Master');
            Route::post('store-department-master', [MasterController::class, 'store_department_master'])->name('Engineer Master');
            Route::get('edit-department-master/{uuid}', [MasterController::class, 'update_department_master'])->name('Engineer Master');
            Route::post('update-department-master/{uuid}', [MasterController::class, 'update_department_master']);

            Route::get('user-wise-writes', [MasterController::class, 'user_wise_department_writes']);
            Route::get('get-department-by-user-id', [MasterController::class, 'get_department_by_user_id']);

            Route::post('store-user-wright-for-compain-master/', [MasterController::class, 'store_user_wright_for_complain_master']);
        });
        Route::group(['prefix'=>'transaction'],function (){
            Route::get('manage-complain', [TransactionController::class, 'manage_complain']);
            Route::post('store-manage-complain', [TransactionController::class, 'store_manage_complain']);
            Route::get('my-complain', [TransactionController::class, 'my_complains']);
            Route::get('my-compain-details', [TransactionController::class, 'my_compain_details']);
            Route::post('manage-complain-response', [TransactionController::class, 'manage_complain_response']);

        }); 
        Route::group(['prefix'=>'reports'],function (){
            Route::get('complain-report', [ReportController::class, 'complain_reports']);
            Route::post('complain-report', [ReportController::class, 'complain_reports']);

            Route::get('complain-summary/{type}/{dayMonth}', [ReportController::class, 'complainSummary']);
        });   
    });   
});

