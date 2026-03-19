<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OPD\OPDController;
use App\Http\Controllers\OPD\Master_OPD_Controller;

##########################################################################################
########################## route for OPD folder & contollers ###########################
##########################################################################################
##########  route for OPD masters   ##########
    ##########   start route for Patient Controller 
Route::get('/opd/manage-patient', [App\Http\Controllers\OPD\PatientController::class, 'manage_patient'])->middleware(['auth'])->name('/opd/manage-patient');
Route::get('/opd/patient-list', [App\Http\Controllers\OPD\PatientController::class, 'patient_list'])->middleware(['auth'])->name('/opd/patient-list');
Route::get('/opd/transaction/patient-search', [App\Http\Controllers\OPD\PatientController::class, 'patient_search'])->middleware(['auth'])->name('/opd/transaction/patient-search');
Route::post('/opd/transaction/patient-search', [App\Http\Controllers\OPD\PatientController::class, 'patient_search'])->middleware(['auth'])->name('/opd/transaction/patient-search');
Route::post('/opd/store-patient', [App\Http\Controllers\OPD\PatientController::class, 'store_patient'])->middleware(['auth'])->name('/opd/store-patient');
Route::get('/opd/patient-status/{id}', [App\Http\Controllers\OPD\PatientController::class, 'patient_status'])->middleware(['auth'])->name('/opd/patient-status/{id}');
Route::get('/opd/patient-update/{id}', [App\Http\Controllers\OPD\PatientController::class, 'patient_update'])->middleware(['auth'])->name('/opd/patient-update/{id}');
Route::post('/opd/patient-update/{id}', [App\Http\Controllers\OPD\PatientController::class, 'patient_update'])->middleware(['auth'])->name('/opd/patient-update/{id}');
Route::get('/opd/patient-delete/{id}', [App\Http\Controllers\OPD\PatientController::class, 'patient_delete'])->middleware(['auth'])->name('/opd/patient-delete/{id}');
    ##########   end route for Patient Controller 
    ##########  start route for opd controller
Route::post('/opd/store-chief-complain', [OPDController::class, 'store_chief_complain'])->middleware(['auth'])->name('/opd/store-chief-complain');
Route::get('/opd/opd-consultation/{uhid}', [OPDController::class, 'opd_consultation'])->middleware(['auth'])->name('/opd/opd-consultation/{uhid}');
Route::get('/opd/{id}/opd-consultation/{uhid}', [OPDController::class, 'opd_consultation'])->middleware(['auth'])->name('/opd/{id}/opd-consultation/{uhid}');
Route::get('/opd/opd-consultation', [OPDController::class, 'opd_consultation'])->middleware(['auth'])->name('/opd/opd-consultation');
Route::get('/opd/opd-consultation-detail/{id}', [OPDController::class, 'opd_consultation_detail'])->middleware(['auth'])->name('/opd/opd-consultation-detail/{id}');
Route::get('/opd/opd-consultation-detail/{id}/{type}', [OPDController::class, 'opd_consultation_detail'])->middleware(['auth'])->name('/opd/opd-consultation-detail/{id}/{type}');
Route::get('/opd/opd-consultation-slip/{id}', [OPDController::class, 'opd_consultation_slip'])->middleware(['auth'])->name('/opd/opd-consultation-slip/{id}');
Route::post('/opd/opd_consultation_receipt', [OPDController::class, 'opd_consultation_receipt'])->middleware(['auth'])->name('/opd/opd_consultation_receipt');
Route::get('/opd/opd_consultation_print/{id}', [OPDController::class, 'opd_consultation_print'])->middleware(['auth'])->name('/opd/opd_consultation_print/{id}');
Route::get('/opd/get_result_for_opd_table_search', [OPDController::class, 'get_result_for_opd_table_search'])->middleware(['auth'])->name('/opd/get_result_for_opd_table_search');
Route::get('/opd/get_patient_info', [OPDController::class, 'get_patient_info'])->middleware(['auth'])->name('/opd/get_patient_info');
Route::get('/opd/get_patient_list_with_code', [OPDController::class, 'get_patient_list_with_code'])->middleware(['auth'])->name('/opd/get_patient_list_with_code');
Route::get('/opd/get_doctor_by_department', [OPDController::class, 'get_doctor_by_department'])->middleware(['auth'])->name('/opd/get_doctor_by_department');
Route::get('/opd/get_doctor_unit_by_doctor_id', [OPDController::class, 'get_doctor_unit_by_doctor_id'])->middleware(['auth'])->name('/opd/get_doctor_unit_by_doctor_id');
Route::get('/opd/get_referral_master_by_referral_type_id', [OPDController::class, 'get_referral_master_by_referral_type_id'])->middleware(['auth'])->name('/opd/get_referral_master_by_referral_type_id');
Route::get('/opd/get_referral_master_by_referral_type_id_for_search', [OPDController::class, 'get_referral_master_by_referral_type_id_for_search'])->middleware(['auth'])->name('/opd/get_referral_master_by_referral_type_id_for_search');
Route::get('/opd/get_doctor_charge_by_company_doctor_consultation_id', [OPDController::class, 'get_doctor_charge_by_company_doctor_consultation_id'])->middleware(['auth'])->name('/opd/get_doctor_charge_by_company_doctor_consultation_id');
Route::post('/opd/store-opd-consultation', [OPDController::class, 'store_opd_consultation'])->middleware(['auth'])->name('/opd/store-opd-consultation');
########## route for opd services
Route::get('/opd/opd-services', [OPDController::class, 'opd_services'])->middleware(['auth'])->name('/opd/opd-services');
Route::get('/opd/get_opd_data', [OPDController::class, 'get_opd_data'])->middleware(['auth'])->name('/opd/get_opd_data');
Route::get('/jquery_controller/get_service_master_by_name', [App\Http\Controllers\GlobalControllerforJquery::class, 'get_service_master_by_name'])->middleware(['auth'])->name('/jquery_controller/get_service_master_by_name');
Route::get('/opd/get_services_head_by_billing_head_id', [OPDController::class, 'get_services_head_by_billing_head_id'])->middleware(['auth'])->name('/opd/get_services_head_by_billing_head_id');
Route::get('/opd/get_services_by_service_head_id', [OPDController::class, 'get_services_by_service_head_id'])->middleware(['auth'])->name('/opd/get_services_by_service_head_id');
Route::get('/opd/get_opd_service_chages', [OPDController::class, 'get_opd_service_chages'])->middleware(['auth'])->name('/opd/get_opd_service_chages');
Route::get('/opd/get_opd_service_chages_by_service_master_id', [OPDController::class, 'get_opd_service_chages_by_service_master_id'])->middleware(['auth'])->name('/opd/get_opd_service_chages_by_service_master_id');
Route::post('/opd/store_service_data_in_session', [OPDController::class, 'store_service_data_in_session'])->middleware(['auth'])->name('/opd/store_service_data_in_session');
Route::get('/opd/remove_opd_cart', [OPDController::class, 'remove_opd_cart'])->middleware(['auth'])->name('/opd/remove_opd_cart');
Route::post('/opd/store-opd-services', [OPDController::class, 'store_opd_services'])->middleware(['auth'])->name('/opd/store-opd-services');
Route::post('/opd/transaction/opd-service-discount', [OPDController::class, 'opd_service_discount'])->middleware(['auth'])->name('/opd/transaction/opd-service-discount');
Route::post('/opd/opd-service-details', [OPDController::class, 'opd_service_details'])->middleware(['auth'])->name('/opd/opd-service-details');
Route::get('/opd/opd-service-details/{id}', [OPDController::class, 'opd_service_details'])->middleware(['auth'])->name('/opd/opd-service-details/{id}');
Route::post('/opd/opd-service-receipt', [OPDController::class, 'opd_service_receipt'])->middleware(['auth'])->name('/opd/opd-service-receipt');
Route::get('/opd/opd-service-receipt/{id}', [OPDController::class, 'opd_service_receipt'])->middleware(['auth'])->name('/opd/opd-service-receipt/{id}');
Route::get('/opd/opd_service_print/{id}', [OPDController::class, 'opd_service_print'])->middleware(['auth'])->name('/opd/opd_service_print/{id}');
Route::get('/opd/opd_service_print/{id}/{type}', [OPDController::class, 'opd_service_print'])->middleware(['auth'])->name('/opd/opd_service_print/{id}/{type}');
Route::get('/opd/opd-payments', [OPDController::class, 'opd_payments'])->middleware(['auth'])->name('/opd/opd-payments');
Route::get('/opd/get_opd_services', [OPDController::class, 'get_opd_services'])->middleware(['auth'])->name('/opd/get_opd_services');
Route::get('/opd/get_cancel_opd_service_cart_by_opid', [OPDController::class, 'get_cancel_opd_service_cart_by_opid'])->middleware(['auth'])->name('/opd/get_cancel_opd_service_cart_by_opid');
Route::post('/opd/store-opd-package-services', [OPDController::class, 'store_opd_package_services'])->middleware(['auth']);
Route::get('/opd/opd_packages/{receiptNo}/invoice/{timestmp}', [OPDController::class, 'opd_package_invoice'])->middleware(['auth']);
Route::get('/opd/get_opd_payment_details_by_opid', [OPDController::class, 'get_opd_payment_details_by_opid'])->middleware(['auth'])->name('/opd/get_opd_payment_details_by_opid');
Route::get('/opd/get_opd_cart_list', [OPDController::class, 'get_opd_cart_list'])->middleware(['auth'])->name('/opd/get_opd_cart_list');
Route::post('/opd/store-opd-payments', [OPDController::class, 'store_opd_payments'])->middleware(['auth'])->name('/opd/store-opd-payments');
Route::get('/opd/opd-payment-receipt/{receiptNo}', [OPDController::class, 'opd_payment_receipt'])->middleware(['auth'])->name('/opd/opd-payment-receipt/{receiptNo}');
Route::get('/opd/pdf_test', [OPDController::class, 'pdf_test'])->middleware(['auth'])->name('/opd/pdf_test');
Route::get('/opd/transaction/submit-counter-collection', [OPDController::class, 'submit_counter_collection'])->middleware(['auth'])->name('/opd/transaction/submit-counter-collection');
Route::post('/opd/transaction/submit-counter-collection', [OPDController::class, 'submit_counter_collection'])->middleware(['auth'])->name('/opd/transaction/submit-counter-collection');
##########  route for opd refund
Route::get('/opd/transaction/opd-refund', [OPDController::class, 'opd_refund'])->middleware(['auth'])->name('/opd/transaction/opd-refund');
Route::get('/opd/get_opd_refund_row_by_opid', [OPDController::class, 'get_opd_refund_row_by_opid'])->middleware(['auth'])->name('/opd/get_opd_refund_row_by_opid');
Route::post('/opd/transaction/store-opd-refund', [OPDController::class, 'store_opd_refund'])->middleware(['auth'])->name('/opd/transaction/store-opd-refund');
Route::post('/opd/transaction/opd-refund-payment', [OPDController::class, 'opd_refund_payment'])->middleware(['auth'])->name('/opd/transaction/opd-refund-payment');
Route::get('/opd/transaction/{id}/opd-refund-receipt/{timestamp}', [OPDController::class, 'opd_refund_receipt'])->middleware(['auth'])->name('/opd/transaction/{id}/opd-refund-receipt/{timestamp}');
##########  route for opd refund
Route::get('/opd/transaction/get_opd_cancelled_bills', [OPDController::class, 'get_opd_cancelled_bills'])->middleware(['auth']);
##########  route for opd bill
Route::get('/opd/transaction/opd-bill', [OPDController::class, 'opd_bill'])->middleware(['auth'])->name('/opd/transaction/opd-bill');
##########  Patient Document Upload
Route::get('/opd/transaction/patient-document-upload', [OPDController::class, 'patient_document_upload'])->middleware(['auth'])->name('/opd/transaction/patient-document-upload');

Route::group(['middleware' => 'auth'], function () {
    Route::group(['prefix'=>'opd/transaction'],function (){
        ##########  OPD Duplicate receipt
        Route::get('/opd-receipt', [OPDController::class, 'opd_receipt'])->name('/opd-receipt');
        Route::get('/opd-receipt/{opid}', [OPDController::class, 'opd_receipt'])->name('/opd-receipt');
        Route::post('/opd-receipt', [OPDController::class, 'opd_receipt'])->name('/opd-receipt');
        Route::get('/advance-receipt', [OPDController::class, 'advance_receipt'])->name('/advance-receipt');  
        ##########  OPD Bill CLearance
        Route::get('/opd-bill-clearance', [OPDController::class, 'opd_bill_clearance'])->name('/opd-bill-clearance');
        Route::post('/opd-bill-clearance', [OPDController::class, 'opd_bill_clearance'])->name('/opd-bill-clearance'); 
        Route::get('/opd-clearance', [OPDController::class, 'opd_clearance'])->name('/opd-clearance');
        Route::post('/opd-clearance', [OPDController::class, 'opd_clearance'])->name('/opd-clearance'); 
        ##########  route for opd payment
        Route::get('/{id}/opd-payment/{timestamp}', [OPDController::class, 'opd_payment'])->name('/{id}/opd-payment/{timestamp}');     
        Route::post('opd-payment-with-details', [OPDController::class, 'opd_payment'])->name('Opd Payment with Details');     
        ##########  OPD bill cancellation
        Route::get('/opd-bill-cancellation', [OPDController::class, 'opd_bill_cancellation'])->name('OPD Bill Cancellation');
        Route::post('/opd-bill-cancellation', [OPDController::class, 'opd_bill_cancellation'])->name('OPD Bill Cancellation');
        Route::post('/store-opd-bill-cancellation', [OPDController::class, 'store_opd_bill_cancellation'])->name('OPD Bill Cancellation');

    });   
});

##########  route for opd deposit transfer
Route::get('/opd/transaction/advance-deposit', [OPDController::class, 'advance_deposit'])->middleware(['auth'])->name('/opd/transaction/advance-deposit');
##########  route for opd deposit transfer
Route::get('/opd/transaction/deposit-transfer', [OPDController::class, 'deposit_transfer'])->middleware(['auth'])->name('/opd/transaction/deposit-transfer');
##########  route for opd bill cancel
Route::get('/opd/transaction/bill-cancel', [OPDController::class, 'bill_cancel'])->middleware(['auth'])->name('/opd/transaction/bill-cancel');

##########  route for opd service cancel
Route::get('/opd/transaction/cancel-service', [OPDController::class, 'cancel_service'])->middleware(['auth'])->name('/opd/transaction/cancel-service');
Route::get('/opd/get_opd_list_by_opid', [OPDController::class, 'get_opd_list_by_opid'])->middleware(['auth'])->name('/opd/get_opd_list_by_opid');
Route::get('/opd/get_opd_service_by_opid', [OPDController::class, 'get_opd_service_by_opid'])->middleware(['auth'])->name('/opd/get_opd_service_by_opid');
Route::get('/opd/get_opd_service_cart_by_receipt_no', [OPDController::class, 'get_opd_service_cart_by_receipt_no'])->middleware(['auth'])->name('/opd/get_opd_service_cart_by_receipt_no');
Route::post('/opd/transaction/store-cancel-service', [OPDController::class, 'cancel_service'])->middleware(['auth'])->name('/opd/transaction/store-cancel-service');

########################################################################################
########################## route for OPD reports controller  ###########################
########################################################################################
Route::get('/opd/report/patient-registation-report', [App\Http\Controllers\OPD\ReportController::class, 'patient_registration_report'])->middleware(['auth'])->name('/opd/report/patient-registation-report');
Route::post('/opd/report/patient-registation-report', [App\Http\Controllers\OPD\ReportController::class, 'patient_registration_report'])->middleware(['auth'])->name('/opd/report/patient-registation-report');
########## opd patient report
Route::get('/opd/report/opd-patient-report', [App\Http\Controllers\OPD\ReportController::class, 'opd_patient_report'])->middleware(['auth'])->name('/opd/report/opd-patient-report');
Route::post('/opd/report/opd-patient-report', [App\Http\Controllers\OPD\ReportController::class, 'opd_patient_report'])->middleware(['auth'])->name('/opd/report/opd-patient-report');
########## opd counter collection report
Route::get('/opd/report/counter-collection', [App\Http\Controllers\OPD\ReportController::class, 'counter_collection_report'])->middleware(['auth'])->name('/opd/report/counter-collection');
Route::post('/opd/report/counter-collection', [App\Http\Controllers\OPD\ReportController::class, 'counter_collection_report'])->middleware(['auth'])->name('/opd/report/counter-collection');
Route::get('/opd/report/counter-collection-print/{id}', [App\Http\Controllers\OPD\ReportController::class, 'counter_collection_print'])->middleware(['auth'])->name('/opd/report/counter-collection-print/{id}');
######### opd daily collection report
Route::get('/opd/report/daily-collection-report', [App\Http\Controllers\OPD\ReportController::class, 'daily_collection_report'])->middleware(['auth'])->name('/opd/report/daily-collection-report');
Route::post('/opd/report/daily-collection-report', [App\Http\Controllers\OPD\ReportController::class, 'daily_collection_report'])->middleware(['auth'])->name('/opd/report/daily-collection-report');
##########  opd patient search report
Route::get('/opd/report/patient-search', [App\Http\Controllers\OPD\ReportController::class, 'patient_search'])->middleware(['auth'])->name('/opd/report/patient-search');
Route::post('/opd/report/patient-search', [App\Http\Controllers\OPD\ReportController::class, 'patient_search'])->middleware(['auth'])->name('/opd/report/patient-search');

Route::get('/opd/reports/opd-cancel-service-report', [App\Http\Controllers\OPD\ReportController::class, 'opd_cancel_service_report'])->middleware(['auth'])->name('/opd/reports/opd-cancel-service-report');
Route::post('/opd/reports/opd-cancel-service-report', [App\Http\Controllers\OPD\ReportController::class, 'opd_cancel_service_report'])->middleware(['auth'])->name('/opd/reports/opd-cancel-service-report');

Route::get('/opd/reports/opd-discount-report', [App\Http\Controllers\OPD\ReportController::class, 'opd_discount_report'])->middleware(['auth'])->name('/opd/reports/opd-discount-report');
Route::post('/opd/reports/opd-discount-report', [App\Http\Controllers\OPD\ReportController::class, 'opd_discount_report'])->middleware(['auth'])->name('/opd/reports/opd-discount-report');

Route::get('/opd/reports/refund-due-outstanding', [App\Http\Controllers\OPD\ReportController::class, 'refund_due_outstanding'])->middleware(['auth'])->name('/opd/reports/refund-due-outstanding');
Route::post('/opd/reports/refund-due-outstanding', [App\Http\Controllers\OPD\ReportController::class, 'refund_due_outstanding'])->middleware(['auth'])->name('/opd/reports/refund-due-outstanding');

Route::get('/opd/reports/department-wise-received-amount', [App\Http\Controllers\OPD\ReportController::class, 'department_wise_received_amount'])->middleware(['auth'])->name('/opd/reports/department-wise-received-amount');
Route::post('/opd/reports/department-wise-received-amount', [App\Http\Controllers\OPD\ReportController::class, 'department_wise_received_amount'])->middleware(['auth'])->name('/opd/reports/department-wise-received-amount');

Route::get('/opd/reports/opd-doctor-wise-report', [App\Http\Controllers\OPD\ReportController::class, 'opd_doctor_wise_report'])->middleware(['auth'])->name('/opd/reports/opd-doctor-wise-report');
Route::post('/opd/reports/opd-doctor-wise-report', [App\Http\Controllers\OPD\ReportController::class, 'opd_doctor_wise_report'])->middleware(['auth'])->name('/opd/reports/opd-doctor-wise-report');

Route::get('/opd/reports/opd-receipt-report', [App\Http\Controllers\OPD\ReportController::class, 'opd_receipt_report'])->middleware(['auth'])->name('/opd/reports/opd-receipt-report');
Route::post('/opd/reports/opd-receipt-report', [App\Http\Controllers\OPD\ReportController::class, 'opd_receipt_report'])->middleware(['auth'])->name('/opd/reports/opd-receipt-report');

Route::group(['middleware' => 'auth'], function () {
    Route::group(['prefix'=>'opd/reports'],function (){
        ##########  OPD service wise reports
        Route::get('/service-wise-report', [App\Http\Controllers\OPD\ReportController::class, 'service_wise_report'])->name('/service-wise-report'); 
        Route::post('/service-wise-report', [App\Http\Controllers\OPD\ReportController::class, 'service_wise_report'])->name('/service-wise-report');        
        ##########  opd advance deposit reports
        Route::get('/advance-deposit-report', [App\Http\Controllers\OPD\ReportController::class, 'advance_deposit_report'])->name('/advance-deposit-report');
        Route::post('/advance-deposit-report', [App\Http\Controllers\OPD\ReportController::class, 'advance_deposit_report'])->name('/advance-deposit-report');
        ##########  opd department summary reports
        Route::get('/department-summary', [App\Http\Controllers\OPD\ReportController::class, 'department_summary'])->name('/department-summary');
        Route::post('/department-summary', [App\Http\Controllers\OPD\ReportController::class, 'department_summary'])->name('/department-summary');
    });   
});





Route::get('/opd/reports/department-wise-opd-n', [App\Http\Controllers\OPD\ReportController::class, 'department_wise_opd_n'])->middleware(['auth'])->name('/opd/reports/department-wise-opd-n');
Route::post('/opd/reports/department-wise-opd-n', [App\Http\Controllers\OPD\ReportController::class, 'department_wise_opd_n'])->middleware(['auth'])->name('/opd/reports/department-wise-opd-n');

Route::get('/opd/reports/opd-mlc', [App\Http\Controllers\OPD\ReportController::class, 'opd_mlc'])->middleware(['auth'])->name('/opd/reports/opd-mlc');
Route::post('/opd/reports/opd-mlc', [App\Http\Controllers\OPD\ReportController::class, 'opd_mlc'])->middleware(['auth'])->name('/opd/reports/opd-mlc');

Route::get('/opd/reports/patient-feedback', [App\Http\Controllers\OPD\ReportController::class, 'patient_feedback'])->middleware(['auth'])->name('/opd/reports/patient-feedback');
Route::post('/opd/reports/patient-feedback', [App\Http\Controllers\OPD\ReportController::class, 'patient_feedback'])->middleware(['auth'])->name('/opd/reports/patient-feedback');

Route::get('/opd/reports/daily-collection', [App\Http\Controllers\OPD\ReportController::class, 'daily_collection'])->middleware(['auth'])->name('/opd/reports/daily-collection');
Route::post('/opd/reports/daily-collection', [App\Http\Controllers\OPD\ReportController::class, 'daily_collection'])->middleware(['auth'])->name('/opd/reports/daily-collection');

Route::get('/opd/reports/daily-account-statment', [App\Http\Controllers\OPD\ReportController::class, 'daily_account_statment'])->middleware(['auth'])->name('/Daily Account Statment');
Route::post('/opd/reports/daily-account-statment', [App\Http\Controllers\OPD\ReportController::class, 'daily_account_statment'])->middleware(['auth'])->name('/Daily Account Statment');

Route::get('/opd/reports/patient-calling-report', [App\Http\Controllers\OPD\ReportController::class, 'patient_calling_report'])->middleware(['auth'])->name('Patient Calling Report');
Route::post('/opd/reports/patient-calling-report', [App\Http\Controllers\OPD\ReportController::class, 'patient_calling_report'])->middleware(['auth'])->name('Patient Calling Report');
########################################################################################
########################## route for OPD receipt controller  ###########################
########################################################################################
Route::get('/opd/receipt/{id}/discharge-bill-receipt/{timestamp}', [OPDController::class, 'opd_discharge_bill_receipt'])->middleware(['auth'])->name('/opd/receipt/{id}/discharge-bill-receipt/{timestamp}');
########################################################################################
########################## route for OPD javascript, jquery ajax  ######################
########################################################################################
Route::group(['middleware' => 'auth'], function () {
    Route::group(['prefix'=>'opd/'],function (){
        Route::get('/get_service_heads_by_billing_head_id', [OPDController::class, 'get_service_heads_by_billing_head_id'])->name('/get_service_heads_by_billing_head_id'); 
        
        Route::get('/get_service_masters_by_service_head_id', [OPDController::class, 'get_service_masters_by_service_head_id'])->name('/get_service_masters_by_service_head_id');   
        ##########  route for get opd pacakge details
        Route::get('/get_package_detail_by_define_package_id', [Master_OPD_Controller::class,'get_package_detail_by_define_package_id']);    
    });   
    Route::get('ot/transaction/opd/get_service_masters_by_service_head_id', [OPDController::class, 'get_service_masters_by_service_head_id'])->name('ot/transaction/opd/get_service_masters_by_service_head_id');
    // Route::get('ot/opd/get_service_masters_by_service_head_id', [OPDController::class, 'get_service_masters_by_service_head_id'])->name('ot/opd/get_service_masters_by_service_head_id'); 
});