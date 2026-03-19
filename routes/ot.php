<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OT\MasterController;
use App\Http\Controllers\OT\OTMasterController;
use App\Http\Controllers\OT\TransactionController;


Route::group(['middleware' => 'auth'], function () {
    Route::get('/get_service_charge_by_company_ward_service_head_service_code_id', [MasterController::class, 'get_service_charge_by_company_ward_service_head_service_code_id'])->name('/get_service_charge_by_company_ward_service_head_service_code_id');
    Route::get('/get_opid_ipid_patient_detail_by_patient_type', [OTMasterController::class, 'get_opid_ipid_patient_detail_by_patient_type'])->name('/get_opid_ipid_patient_detail_by_patient_type');
    Route::get('/ot/get_soc_service_master_by_service_head_id', [OTMasterController::class, 'get_soc_service_master_by_service_head_id'])->name('/ot/get_soc_service_master_by_service_head_id');

    Route::get('/ot/ot-anesthesia-session-data', [OTMasterController::class, 'ot_anesthesia_session_data']);
    Route::get('/ot/ot-anesthesist-doctor-session-data', [OTMasterController::class, 'ot_anesthesist_doctor_session_data']);
    Route::get('/ot/get_ot_equipment_by_name', [OTMasterController::class, 'get_ot_equipment_by_name']);
    Route::get('/ot/ot-equipment-id-session-data', [OTMasterController::class, 'ot_equipment_id_session_data']);
    Route::get('/ot/ot-asistant-surgeon-doctor-code-session-data', [OTMasterController::class, 'ot_asistant_surgeon_doctor_code_session_data']);
    Route::get('/ot/ot-surub-nurse-user-id-session-data', [OTMasterController::class, 'ot_surub_nurse_user_id_session_data']);
    Route::get('/ot/ot-circulatory-user-id-session-data', [OTMasterController::class, 'ot_circulatory_user_id_session_data']);
    Route::get('/ot/ot-technical-user-id-session-data', [OTMasterController::class, 'ot_technical_user_id_session_data']);
    
    

    Route::group(['prefix'=>'ot'],function (){
        Route::group(['prefix'=>'master'],function (){
            Route::get('/ot-master', [MasterController::class, 'ot_master'])->name('/ot-master');
            Route::post('/store-ot-master', [MasterController::class, 'store_ot_master'])->name('/store-ot-master');
            Route::get('/{id}/update-ot-master/{timestamp}', [MasterController::class, 'update_ot_master'])->name('/{id}/update-ot-master/{timestamp}');
            Route::post('/{id}/update-ot-master/{timestamp}', [MasterController::class, 'update_ot_master'])->name('/{id}/update-ot-master/{timestamp}');
            Route::get('/{id}/delete-ot-master/{timestamp}', [MasterController::class, 'delete_op_master'])->name('/{id}/delete-ot-master/{timestamp}');
            Route::get('/ot-charge-master', [MasterController::class, 'ot_charge_master'])->name('/ot-charge-master');
            Route::get('/{id}/sub-ot-charge-master', [MasterController::class, 'sub_ot_charge_master'])->name('/{id}/sub-ot-charge-master');
            Route::get('/store_ot_charge_in_session_cart', [MasterController::class, 'store_ot_charge_in_session_cart'])->name('/store_ot_charge_in_session_cart');
            Route::get('/remove_ot_charge_session_item', [MasterController::class, 'remove_ot_charge_session_item'])->name('/remove_ot_charge_session_item');
            Route::get('/remove_ot_session_data_from_cart_by_session_id', [MasterController::class, 'remove_ot_session_data_from_cart_by_session_id'])->name('/remove_ot_session_data_from_cart_by_session_id');
            Route::post('/{company_id}/store-sub-ot-charge-master', [MasterController::class, 'store_sub_ot_charge_master'])->name('/{company_id}/store-sub-ot-charge-master');
            Route::get('/remove-ot-charge-master-item', [MasterController::class, 'remove_ot_charge_master_item'])->name('/ot-charge-master');

            // route for cancel ot booking
            Route::get('/cancel-ot-booking', [MasterController::class, 'cancel_ot_booking'])->name('/ot-master');
            Route::post('/cancel-ot-booking', [MasterController::class, 'cancel_ot_booking'])->name('/ot-master');
            Route::post('/cancel-ot-booking', [MasterController::class, 'cancel_ot_booking'])->name('/ot-master');
        }); 

        ##########  prefix route for ot transactions
        //////////  route for ot request booking
        Route::group(['prefix'=>'transaction'],function (){
            Route::get('/request-ot-booking', [TransactionController::class, 'request_ot_booking'])->name('/request-ot-booking');
            Route::get('/request-ot-booking/{packageId}', [TransactionController::class, 'request_ot_booking'])->name('/request-ot-booking');
            Route::get('/reset-request-ot-booking', [TransactionController::class, 'reset_request_ot_booking'])->name('/request-ot-booking');
            Route::get('/store-demo-request-surgery', [TransactionController::class, 'store_demo_request_surgery'])->name('/store-demo-request-surgery');
            Route::get('/store-ot-booking-ot-types', [TransactionController::class, 'store_ot_booking_ot_types'])->name('/store-ot-booking-ot-types');
            Route::get('/delete-demo-ot-type', [TransactionController::class, 'delete_demo_ot_type'])->name('/delete-demo-ot-type');
            Route::post('/request-ot-booking', [TransactionController::class, 'request_ot_booking'])->name('/request-ot-booking');
            Route::post('/store-ot-request-booking', [TransactionController::class, 'store_ot_request_booking'])->name('/store-ot-request-booking');
            Route::post('/store-ot-request-booking/{packageId}', [TransactionController::class, 'store_ot_request_booking'])->name('/store-ot-request-booking');
            Route::get('/{id}/edit-request-ot-booking/{timestamps}', [TransactionController::class, 'update_request_ot_booking'])->name('/edit-request-ot-booking/{timestamps}');
            Route::post('/{id}/update-request-ot-booking/{timestamps}', [TransactionController::class, 'update_request_ot_booking'])->name('/update-request-ot-booking/{timestamps}');
            

            
            Route::get('/consent-for-anesthesia', [TransactionController::class, 'consent_for_anesthesia'])->name('/consent-for-anesthesia');
            Route::get('/consent-for-high-risk-operation', [TransactionController::class, 'consent_for_high_risk_operation'])->name('/consent-for-high-risk-operation');
            Route::get('/consent-for-surgery', [TransactionController::class, 'consent_for_surgery'])->name('/consent-for-surgery');
            Route::get('/ot-charge', [TransactionController::class, 'ot_charge'])->name('/ot-charge');
            Route::get('/{id}/ot-detail/{timestamps}', [TransactionController::class, 'ot_charge'])->name('/{id}/ot-detail/{timestamps}');
            Route::get('/update_ot_bookings', [TransactionController::class, 'update_ot_bookings'])->name('/update_ot_bookings');
            Route::get('/implant-use', [TransactionController::class, 'implant_use'])->name('/implant-use');
            Route::post('/{id}/post-ot-charge/{timestamp}', [TransactionController::class, 'post_ot_charge'])->name('/{id}/post-ot-charge/{timestamp}');
            Route::post('/cancel-request-ot-booking', [TransactionController::class, 'cancel_request_ot_booking'])->name('Cancel Request OT Booking');

        }); 
        ##########  prefix route for ot reports
        Route::group(['prefix'=>'report'],function (){
            Route::get('/ot-booking-report', [App\Http\Controllers\OT\ReportsController::class, 'ot_booking_report'])->name('/ot-booking-report');
            Route::post('/ot-booking-report', [App\Http\Controllers\OT\ReportsController::class, 'ot_booking_report'])->name('/ot-booking-report');
            Route::get('/surgery-report', [App\Http\Controllers\OT\ReportsController::class, 'surgery_report'])->name('/surgery-report');
            Route::post('/surgery-report', [App\Http\Controllers\OT\ReportsController::class, 'surgery_report'])->name('/surgery-report');
            Route::get('/implant-use-report', [App\Http\Controllers\OT\ReportsController::class, 'implant_use_report'])->name('/implant-use-report');
            Route::get('/ot-summary-report', [App\Http\Controllers\OT\ReportsController::class, 'ot_summary_report'])->name('/ot-summary-report');
            Route::post('/ot-summary-report', [App\Http\Controllers\OT\ReportsController::class, 'ot_summary_report'])->name('/ot-summary-report');

            Route::get('/ot-charge-report', [App\Http\Controllers\OT\ReportsController::class, 'ot_charge_report'])->name('/ot-charge-report');
            Route::post('/ot-charge-report', [App\Http\Controllers\OT\ReportsController::class, 'ot_charge_report'])->name('/ot-charge-report');
        }); 
              
    });   
});

