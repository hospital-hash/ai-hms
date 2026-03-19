<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Hospital\MasterController;
use App\Http\Controllers\Hospital\TransactionController;
use App\Http\Controllers\Hospital\ReportController;

Route::group(['middleware' => 'auth'], function () {
    Route::group(['prefix'=>'hospital/'],function (){
        ########## ajax call goes here ##########
        Route::get('get_soc_service_head_by_name', [MasterController::class, 'get_soc_service_head_by_name']);
        Route::get('get_services_by_service_head_id_with_search', [MasterController::class, 'get_services_by_service_head_id_with_search']);
        Route::get('get_doctor_by_doctor_name', [MasterController::class, 'get_doctor_by_doctor_name']);
        Route::group(['prefix'=>'master/'],function (){
            Route::get('{type}-room-master', [MasterController::class, 'hospital_room_master'])->name('/Room Master');
            Route::post('store-{type}-room-master', [MasterController::class, 'store_hospital_room_master'])->name('/Room Master');
            Route::get('edit-{type}-room-master/{uuid}', [MasterController::class, 'update_hospital_room_master'])->name('/Room Master');
            Route::post('update-{type}-room-master/{uuid}', [MasterController::class, 'update_hospital_room_master'])->name('/Room Master');
            Route::get('delete-{type}-room-master/{uuid}', [MasterController::class, 'delete_hospital_room_master'])->name('/Room Master');
            
            
        }); 

        Route::group(['prefix'=>'transaction/'],function (){
            ##########  route for manage hospital token
            Route::get('manage-{type}-token', [TransactionController::class, 'manage_hospital_token'])->name('/Manage Hospital Token');
            Route::post('assign-{type}-token-apptno', [TransactionController::class, 'manage_hospital_token_assign_appt'])->name('/Manage Hospital Token');
            Route::get('patient-{type}-appointments', [TransactionController::class, 'manage_hospital_patient_token_appointments'])->name('/Manage Patient Appointments');
            // Route::get('manage-OpdConsultation-token', [TransactionController::class, 'manage_hospital_token'])->name('/Manage Hospital Token');
        }); 
        ##################################################################################
        #######################     route for reports   ##################################
        ##################################################################################
        #######################     route for general reports   ##########################
        Route::group(['prefix'=>'reports/'], function(){
            Route::get('doctor-incentive', [ReportController::class, 'doctorIncentive'])->name('/doctor Incentive');
        });
    });   
});

