<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IPD\ReportController;
use App\Http\Controllers\IPD\MasterController;
use App\Http\Controllers\IPD\IPDController;


Route::get('/discharge-invoice/{timestamp}', [IPDController::class, 'discharge_invoice']);
##########################################################################################
########################## route for IPD folder in contoller ###########################
##########################################################################################
##########  route for IPD masters   ##########
    ##########   start route for floor master 
Route::get('/ipd/floor-master', [App\Http\Controllers\IPD\MasterController::class, 'floor_master'])->middleware(['auth'])->name('/ipd/floor-master');
Route::get('/ipd/get_sub_ward_by_department_id', [App\Http\Controllers\IPD\MasterIPDController::class, 'get_sub_ward_by_department_id'])->middleware(['auth'])->name('/ipd/get_sub_ward_by_department_id');
Route::post('/ipd/floor-master', [App\Http\Controllers\IPD\MasterController::class, 'floor_master'])->middleware(['auth'])->name('/ipd/floor-master');
Route::get('/ipd/floor-master/status/{id}', [App\Http\Controllers\IPD\MasterController::class, 'floor_master_status'])->middleware(['auth'])->name('/ipd/floor-master/status/');
Route::get('/ipd/floor-master/update/{id}', [App\Http\Controllers\IPD\MasterController::class, 'update_floor_master'])->middleware(['auth'])->name('/ipd/floor-master/update/');
Route::post('/ipd/floor-master/update/{id}', [App\Http\Controllers\IPD\MasterController::class, 'update_floor_master'])->middleware(['auth'])->name('/ipd/floor-master/update/');
Route::get('/ipd/floor-master/delete/{id}', [App\Http\Controllers\IPD\MasterController::class, 'delete_floor_master'])->middleware(['auth'])->name('/ipd/floor-master/delete/');
    ##########   end route for floor master 
    ##########   start route for ward master 
Route::get('/ipd/ward-master', [App\Http\Controllers\IPD\MasterController::class, 'ward_master'])->middleware(['auth'])->name('/ipd/ward-master');
Route::post('/ipd/ward-master', [App\Http\Controllers\IPD\MasterController::class, 'ward_master'])->middleware(['auth'])->name('/ipd/ward-master');
Route::get('/ipd/ward-master/status/{id}', [App\Http\Controllers\IPD\MasterController::class, 'ward_master_status'])->middleware(['auth'])->name('/ipd/ward-master/status/');
Route::get('/ipd/ward-master/update/{id}', [App\Http\Controllers\IPD\MasterController::class, 'update_ward_master'])->middleware(['auth'])->name('/ipd/ward-master/update/');
Route::post('/ipd/ward-master/update/{id}', [App\Http\Controllers\IPD\MasterController::class, 'update_ward_master'])->middleware(['auth'])->name('/ipd/ward-master/update/');
Route::get('/ipd/ward-master/delete/{id}', [App\Http\Controllers\IPD\MasterController::class, 'delete_ward_master'])->middleware(['auth'])->name('/ipd/ward-master/delete/');
    ##########   end route for ward master 
    ##########   start route for dependent ward 
Route::get('/ipd/dependent-ward/{ward_id}', [App\Http\Controllers\IPD\MasterController::class, 'dependent_ward'])->middleware(['auth'])->name('/ipd/dependent-ward');
Route::post('/ipd/dependent-ward/{ward_id}', [App\Http\Controllers\IPD\MasterController::class, 'dependent_ward'])->middleware(['auth'])->name('/ipd/dependent-ward');
Route::get('/ipd/dependent-ward/status/{ward_id}/{id}', [App\Http\Controllers\IPD\MasterController::class, 'dependent_ward_status'])->middleware(['auth'])->name('/ipd/dependent-ward/status/');
Route::get('/ipd/dependent-ward/update/{ward_id}/{id}', [App\Http\Controllers\IPD\MasterController::class, 'update_dependent_ward'])->middleware(['auth'])->name('/ipd/dependent-ward/update/');
Route::post('/ipd/dependent-ward/update/{ward_id}/{id}', [App\Http\Controllers\IPD\MasterController::class, 'update_dependent_ward'])->middleware(['auth'])->name('/ipd/dependent-ward/update/');
Route::get('/ipd/dependent-ward/delete/{ward_id}/{id}', [App\Http\Controllers\IPD\MasterController::class, 'delete_dependent_ward'])->middleware(['auth'])->name('/ipd/dependent-ward/delete/');
    ########## end route for dependent ward
    ##########   start route for bed master 
Route::get('/ipd/bed-master', [App\Http\Controllers\IPD\MasterController::class, 'bed_master'])->middleware(['auth'])->name('/ipd/bed-master');
Route::post('/ipd/bed-master', [App\Http\Controllers\IPD\MasterController::class, 'bed_master'])->middleware(['auth'])->name('/ipd/bed-master');
Route::get('/ipd/bed-master/status/{id}', [App\Http\Controllers\IPD\MasterController::class, 'bed_master_status'])->middleware(['auth'])->name('/ipd/bed-master/status/');
Route::get('/ipd/bed-master/update/{id}', [App\Http\Controllers\IPD\MasterController::class, 'update_bed_master'])->middleware(['auth'])->name('/ipd/bed-master/update/');
Route::post('/ipd/bed-master/update/{id}', [App\Http\Controllers\IPD\MasterController::class, 'update_bed_master'])->middleware(['auth'])->name('/ipd/bed-master/update/');
Route::get('/ipd/bed-master/delete/{id}', [App\Http\Controllers\IPD\MasterController::class, 'delete_bed_master'])->middleware(['auth'])->name('/ipd/bed-master/delete/');
    ##########   end route for bed master 
    ##########   start route for floor management 
Route::get('/ipd/floor-management', [App\Http\Controllers\IPD\MasterController::class, 'floor_management'])->middleware(['auth'])->name('/ipd/floor-management');
    ##########   end route for floor management 
########################## route for IPD contoller ###########################
Route::post('/ipd/store-provisional-diagnosis', [IPDController::class, 'store_provisional_diagnosis'])->middleware(['auth'])->name('/ipd/store-provisional-diagnosis');
Route::get('/ipd/ipd-consultation', [IPDController::class, 'ipd_consultaion'])->middleware(['auth'])->name('/ipd/ipd-consultation');
Route::get('/ipd/{id}/ipd-consultation/{uhid}', [IPDController::class, 'ipd_consultaion'])->middleware(['auth'])->name('/ipd/{id}/ipd-consultation/{uhid}');
Route::get('/ipd/transaction/{aptNo}/edit-ipd-consultation/{timestamp}', [IPDController::class, 'edit_ipd_consultation'])->middleware(['auth'])->name('/ipd/ipd-consultation');
Route::post('/ipd/transaction/{aptNo}/update-ipd-consultation/{timestamp}', [IPDController::class, 'edit_ipd_consultation'])->middleware(['auth'])->name('/ipd/ipd-consultation');
Route::get('/ipd/search-ipd-patients', [IPDController::class, 'search_admission'])->middleware(['auth'])->name('/Search IPD Patients');
Route::post('/ipd/search-ipd-patients', [IPDController::class, 'search_admission'])->middleware(['auth'])->name('/Search IPD Patients');
Route::get('/ipd/get_beds_by_sub_ward_id', [IPDController::class, 'get_beds_by_sub_ward_id'])->middleware(['auth'])->name('/ipd/get_beds_by_sub_ward_id');
Route::post('/ipd/store-ipd-consultation', [IPDController::class, 'store_ipd_consultation'])->middleware(['auth'])->name('/ipd/store-ipd-consultation');
Route::post('/ipd/ipd_consultation_receipt', [IPDController::class, 'ipd_consultation_receipt'])->middleware(['auth'])->name('/ipd/ipd_consultation_receipt');
Route::get('/ipd/ipd_consultation_receipt/{id}', [IPDController::class, 'ipd_consultation_receipt'])->middleware(['auth'])->name('/ipd/ipd_consultation_receipt/{id}');
Route::get('/ipd/ipd-paymets', [IPDController::class, 'ipd_payments'])->middleware(['auth'])->name('/ipd/ipd-paymets');
Route::get('/ipd/get_result_for_ipd_table_search', [IPDController::class, 'get_result_for_ipd_table_search'])->middleware(['auth'])->name('/ipd/get_result_for_ipd_table_search');
Route::get('/ipd/get_ipd_patient_data_by_uhid_ipid', [IPDController::class, 'get_ipd_patient_data_by_uhid_ipid'])->middleware(['auth'])->name('/ipd/get_ipd_patient_data_by_uhid_ipid');
Route::get('/ipd/get_ipd_transaction_details', [IPDController::class, 'get_ipd_transaction_details'])->middleware(['auth'])->name('/ipd/get_ipd_transaction_details');
Route::get('/ipd/ipd_service_details', [IPDController::class, 'ipd_service_details'])->middleware(['auth'])->name('/ipd/ipd_service_details');
Route::get('/ipd/ipd_package_details', [IPDController::class, 'ipd_package_details'])->middleware(['auth'])->name('/ipd/ipd_package_details');
Route::get('/ipd/ipd_pharmacy_intra_store_issue_to_patient_items', [IPDController::class, 'ipd_pharmacy_intra_store_issue_to_patient_items'])->middleware(['auth'])->name('/ipd/ipd_pharmacy_intra_store_issue_to_patient_items');
Route::get('/ipd/ipd_tpa_packages', [IPDController::class, 'ipd_tpa_packages'])->middleware(['auth'])->name('/ipd/ipd_tpa_packages');
Route::post('/ipd/store_balane_in_ipd_payment', [IPDController::class, 'store_balane_in_ipd_payment'])->middleware(['auth'])->name('/ipd/store_balane_in_ipd_payment');
Route::get('/ipd/transaction/ipd-payment-receipt/{receipt_no}', [IPDController::class, 'ipd_payment_receipt'])->middleware(['auth'])->name('/ipd/transaction/ipd-payment-receipt/{receipt_no}');
Route::get('/ipd/transaction/ipd-payment-receipt/{receipt_no}/{id}', [IPDController::class, 'ipd_payment_receipt'])->middleware(['auth'])->name('/ipd/transaction/ipd-payment-receipt/{receipt_no}');
// ##########  route for ipd discharge bill
// Route::get('/ipd/transaction/ipd-discharge-bill', [IPDController::class, 'ipd_discharge_bill'])->middleware(['auth'])->name('/ipd/transaction/ipd-discharge-bill');
// Route::get('/ipd/ipd_service_details_for_discharge_bill', [IPDController::class, 'ipd_service_details_for_discharge_bill'])->middleware(['auth'])->name('/ipd/ipd_service_details_for_discharge_bill');
// Route::post('ipd/transaction/discharge-ipd-patient', [IPDController::class, 'discharge_ipd_patient'])->middleware(['auth'])->name('/ipd/transaction/discharge-ipd-patient');
Route::get('/ipd/ipd-discharge-bill-print/{ipid}/{uhid}', [IPDController::class, 'ipd_discharge_bill_print'])->middleware(['auth'])->name('/ipd/ipd-discharge-bill-print');
Route::get('/ipd/pharmacy_detail_bill_invoice/{ipid}/{uhid}', [IPDController::class, 'pharmacy_detail_bill_invoice'])->middleware(['auth'])->name('/IPD Pharmacy Detail Bill Invoice');
Route::get('/ipd/dischage_bill_invoice/{ipid}/{uhid}', [IPDController::class, 'dischage_bill_invoice'])->middleware(['auth'])->name('/IPD Discharge Bill Invoice');
Route::get('/ipd/discharge_slip_invoice/{ipid}/{uhid}', [IPDController::class, 'discharge_slip_invoice'])->middleware(['auth'])->name('/IPD Discharge Invoice');
Route::get('/ipd/ipd-services', [IPDController::class, 'ipd_services'])->middleware(['auth'])->name('/ipd/ipd-services');
Route::get('/ipd/ipd-services/{type}', [IPDController::class, 'ipd_services'])->middleware(['auth'])->name('/ipd/ipd-services');
Route::get('/ipd/ipd-services-back-date-entry', [IPDController::class, 'ipd_services_back_date_entry'])->middleware(['auth'])->name('/ipd/ipd-services');
Route::get('/ipd/{ipid}/ipd-services-receipt/{request_no}', [IPDController::class, 'ipd_services_recript'])->middleware(['auth'])->name('/ipd/{ipid}/ipd-services-receipt/{request_no}');
Route::get('/ipd/pharmacy_detail_bill_invoice', [IPDController::class, 'pharmacy_detail_bill_invoice'])->middleware(['auth'])->name('/ipd/pharmacy_detail_bill_invoice');
Route::get('/ipd/dischage_bill_invoice', [IPDController::class, 'dischage_bill_invoice'])->middleware(['auth'])->name('/ipd/dischage_bill_invoice');
Route::get('/ipd/discharge_slip_invoice', [IPDController::class, 'discharge_slip_invoice'])->middleware(['auth'])->name('/ipd/discharge_slip_invoice');
Route::get('/ipd/get_ipd_service_details', [IPDController::class, 'get_ipd_service_details'])->middleware(['auth'])->name('/ipd/get_ipd_service_details');
Route::get('/ipd/get_ipd_service_chages', [IPDController::class, 'get_ipd_service_chages'])->middleware(['auth'])->name('/ipd/get_ipd_service_chages');
Route::get('/ipd/remove_all_ipd_session_cart_service_by_session_id', [IPDController::class, 'remove_all_ipd_session_cart_service_by_session_id'])->middleware(['auth'])->name('/ipd/remove_all_ipd_session_cart_service_by_session_id');
Route::post('/ipd/store_ipd_service_data_in_session', [IPDController::class, 'store_ipd_service_data_in_session'])->middleware(['auth'])->name('/ipd/store_ipd_service_data_in_session');
Route::get('/ipd/remove_ipd_sesion_cart', [IPDController::class, 'remove_ipd_sesion_cart'])->middleware(['auth'])->name('/ipd/remove_ipd_sesion_cart');
Route::post('/ipd/store-ipd-services', [IPDController::class, 'store_ipd_services'])->middleware(['auth'])->name('/ipd/store-ipd-services');
Route::post('/ipd/get_ipd_service_cart_by_service_receipt_no', [IPDController::class, 'get_ipd_service_cart_by_service_receipt_no'])->middleware(['auth'])->name('/ipd/get_ipd_service_cart_by_service_receipt_no');
Route::get('/ipd/cancel_ipd_cart_service_by_order_id', [IPDController::class, 'cancel_ipd_cart_service_by_order_id'])->middleware(['auth'])->name('/ipd/cancel_ipd_cart_service_by_order_id');
Route::get('/add_package_in_session_cart', [IPDController::class, 'add_package_in_session_cart'])->middleware(['auth'])->name('/add_package_in_session_cart');
Route::get('/ipd/remove_row_for_package_session_cart', [IPDController::class, 'remove_row_for_package_session_cart'])->middleware(['auth'])->name('/ipd/remove_row_for_package_session_cart');
Route::post('/ipd/store-ipd-package', [IPDController::class, 'store_ipd_package'])->middleware(['auth'])->name('/ipd/store-ipd-package');
Route::get('/ipd/ipd_delete_all_session_surgical_packages', [IPDController::class, 'ipd_delete_all_session_surgical_packages'])->middleware(['auth'])->name('/ipd/ipd_delete_all_session_surgical_packages');
Route::get('/ipd/store-tpa-surgical-ipd-package', [IPDController::class, 'store_tpa_surgical_ipd_package'])->middleware(['auth'])->name('/ipd/store-tpa-surgical-ipd-package');
Route::get('/ipd/delete_ipd_surgical_session_cart_item_row', [IPDController::class, 'delete_ipd_surgical_session_cart_item_row'])->middleware(['auth'])->name('/ipd/delete_ipd_surgical_session_cart_item_row');
Route::post('/ipd/store_ipd_tpa_billing_head_packages', [IPDController::class, 'store_ipd_tpa_billing_head_packages'])->middleware(['auth'])->name('/ipd/store_ipd_tpa_billing_head_packages');
Route::get('/ipd/{bill_no}/ipd-package-receipt/', [IPDController::class, 'ipd_package_recript'])->middleware(['auth'])->name('/ipd/{bill_no}/ipd-package-receipt/');
Route::get('/ipd/{bill_no}/ipd-package-delete/{rowid}', [IPDController::class, 'ipd_package_delete'])->middleware(['auth'])->name('/ipd/{bill_no}/ipd-package-delete/{rowid}');
Route::get('/ipd/pdf_test', [IPDController::class, 'pdf_test'])->middleware(['auth'])->name('/ipd/pdf_test');

Route::group(['middleware' => 'auth'], function () {

    Route::get('/ipd/get_ipd_admission_result', [IPDController::class, 'get_ipd_admission_result'])->name('/ipd/get_ipd_admission_result');

    Route::get('/ipd/get_ipd_admission_row_by_ipid', [IPDController::class, 'get_ipd_admission_row_by_ipid'])->name('/ipd/get_ipd_admission_row_by_ipid'); 

    Route::get('/ipd/ipd_service_details_for_discharge_bill', [IPDController::class, 'ipd_service_details_for_discharge_bill'])->middleware(['auth'])->name('/ipd/ipd_service_details_for_discharge_bill');
    
    Route::get('/ipd/get_ipd_service_cart_list', [IPDController::class, 'get_ipd_service_cart_list'])->middleware(['auth'])->name('/ipd/get_ipd_service_cart_list');

    Route::group(['prefix'=>'ipd/master/'], function(){
        
    });
    Route::group(['prefix'=>'ipd/transaction'],function (){
        Route::get('/ipd-manual-service/{ipid}', [IPDController::class, 'ipd_manual_services'])->name('ipd-manual-service'); 
        Route::get('/ipd-manual-service/{ipid}/{type}', [IPDController::class, 'ipd_manual_services'])->name('ipd-manual-service'); 
        Route::post('/store-ipd-manual-service', [IPDController::class, 'store_ipd_manual_services'])->name('ipd_manual_services.store'); 

        Route::post('/delete-manual-service', [IPDController::class, 'delete_manual_services'])->name('/delete-manual-service'); 
        ##########  ipd bed transfert
        Route::get('/ipd-bed-transfer', [IPDController::class, 'ipd_bed_transfer'])->name('/ipd-bed-transfer'); 
        Route::post('/store-ipd-bed-transfer', [IPDController::class, 'store_ipd_bed_transfer'])->name('/store-ipd-bed-transfer'); 

        ##########  route for ipd discharge bill
        Route::get('/ipd-discharge-bill', [IPDController::class, 'ipd_discharge_bill'])->name('/ipd-discharge-bill');
        Route::post('/ipd-service-discount', [IPDController::class, 'ipd_service_discount'])->name('/ipd-service-discount');
        Route::post('/ipd-medicine-discount', [IPDController::class, 'ipd_medicine_discount'])->name('/ipd-medicine-discount');
        Route::post('/discharge-ipd-patient', [IPDController::class, 'discharge_ipd_patient'])->name('/discharge-ipd-patient');

        ##########  route for ipd clinical discharge
        Route::get('/clinical-discharge', [IPDController::class, 'clinical_discharge'])->name('/clinical-discharge');

        ##########  route for ipd company change
        Route::get('/company-change', [IPDController::class, 'company_change'])->name('/company-change');
        Route::post('/company-change', [IPDController::class, 'company_change'])->name('/company-change');

        ##########  route for ipd doctor transefer
        Route::get('/doctor-transfer', [IPDController::class, 'doctor_transfer'])->name('/doctor-transfer');
        Route::post('/store-doctor-transfer', [IPDController::class, 'store_doctor_transfer'])->name('/store-doctor-transfer');

        ##########  route for ipd order sheets
        Route::get('/order-sheet', [IPDController::class, 'order_sheet'])->name('/order-sheet');

        ##########  route for ipd expense
        Route::get('/ipd-expense', [IPDController::class, 'ipd_expense'])->name('/ipd-expense');

        ##########  route for ipd icd-entry
        Route::get('/icd-entry', [IPDController::class, 'icd_entry'])->name('/icd-entry');
        Route::post('/find-ipd-dischage-patient', [IPDController::class, 'icd_entry'])->name('/find-ipd-dischage-patient');
        Route::get('/find-ipd-dischage-patient', [IPDController::class, 'icd_entry'])->name('/find-ipd-dischage-patient');
        Route::get('/store-icd-entry-into-session', [IPDController::class, 'store_icdentry_into_session'])->name('/store-icd-entry-into-session');
        Route::get('/remove-diagnostic-cart-item', [IPDController::class, 'remove_diagnostic_cart_item'])->name('/remove-diagnostic-cart-item');
        Route::get('/remove-session-cart-item', [IPDController::class, 'remove_session_cart_item'])->name('/remove-session-cart-item');

        ##########  route for ipd icd-entry
        Route::get('/modify-discharge-patient', [IPDController::class, 'modify_discharge_patient'])->name('/Modify Discharge Patient');
        Route::post('/modify-discharge-patient', [IPDController::class, 'modify_discharge_patient'])->name('/Modify Discharge Patient');
        Route::get('/modify-discharge-patient/{type}', [IPDController::class, 'modify_discharge_patient'])->name('/Modify Discharge Patient');
        Route::post('/modify-discharge-patient/{type}', [IPDController::class, 'modify_discharge_patient'])->name('/Modify Discharge Patient');

        ##########  ipd bill clearance
        Route::get('/ipd-bill-clearance', [IPDController::class, 'ipd_bill_clearance'])->name('/ipd-bill-clearance');
        Route::post('/ipd-bill-clearance', [IPDController::class, 'ipd_bill_clearance'])->name('/ipd-bill-clearance');
        Route::get('/ipd-clearance', [IPDController::class, 'ipd_clearance'])->name('/ipd-clearance');
        Route::post('/ipd-clearance', [IPDController::class, 'ipd_clearance'])->name('/ipd-clearance');
        ########## route for ipd bill clearance payment
        Route::get('/ipd-bill-payment/{bill_no}', [IPDController::class, 'ipd_bill_clearance_payment'])->name('/ipd-bill-clearance'); 

        ##########  route for ipd icd-entry
        Route::get('/ipd-patient-cancelled-payments', [IPDController::class, 'ipd_patient_cancelled_payments'])->name('/ipd-patient-cancelled-payments');
        Route::post('/ipd-patient-cancelled-payments', [IPDController::class, 'ipd_patient_cancelled_payments'])->name('/ipd-patient-cancelled-payments');

        Route::get('/estimate-generator', [IPDController::class, 'estimate_generator'])->name('/estimate-generator');
        Route::post('/store-estimate-generator', [IPDController::class, 'store_estimate_generator'])->name('/store-estimate-generator');
        Route::get('/estimate-generator-invoice/{receiptNo}', [IPDController::class, 'estimate_generator_invoice'])->name('/estimate-generator');

        Route::get('/get-bed-availability', [IPDController::class, 'getBedAvailability'])->name('/get-bed-availability');
       
    });   
});



##########################################################################################
########################## route for IPD report contoller ###########################
##########################################################################################
Route::get('/ipd/reports/ipd-interim-bill-report', [App\Http\Controllers\IPD\ReportController::class, 'ipd_interim_bill_report'])->middleware(['auth'])->name('/ipd/reports/ipd-interim-bill-report');
Route::post('/ipd/reports/ipd-interim-bill-report', [App\Http\Controllers\IPD\ReportController::class, 'ipd_interim_bill_report'])->middleware(['auth'])->name('/ipd/reports/ipd-interim-bill-report');

Route::get('/ipd/reports/daily-admission-report', [App\Http\Controllers\IPD\ReportController::class, 'daily_admission_report'])->middleware(['auth'])->name('/ipd/reports/daily-admission-report');
Route::post('/ipd/reports/daily-admission-report', [App\Http\Controllers\IPD\ReportController::class, 'daily_admission_report'])->middleware(['auth'])->name('/ipd/reports/daily-admission-report');

Route::get('/ipd/reports/current-ipd-report', [App\Http\Controllers\IPD\ReportController::class, 'current_ipd_report'])->middleware(['auth'])->name('/ipd/reports/current-ipd-report');
Route::post('/ipd/reports/current-ipd-report', [App\Http\Controllers\IPD\ReportController::class, 'current_ipd_report'])->middleware(['auth'])->name('/ipd/reports/current-ipd-report');

Route::get('/ipd/reports/clinical-discharge-report', [App\Http\Controllers\IPD\ReportController::class, 'clinical_discharge_report'])->middleware(['auth'])->name('/ipd/reports/clinical-discharge-report');
Route::post('/ipd/reports/clinical-discharge-report', [App\Http\Controllers\IPD\ReportController::class, 'clinical_discharge_report'])->middleware(['auth'])->name('/ipd/reports/clinical-discharge-report');

Route::get('/ipd/reports/daily-patient-report', [App\Http\Controllers\IPD\ReportController::class, 'daily_patient_report'])->middleware(['auth'])->name('/ipd/reports/daily-patient-report');
Route::post('/ipd/reports/daily-patient-report', [App\Http\Controllers\IPD\ReportController::class, 'daily_patient_report'])->middleware(['auth'])->name('/ipd/reports/daily-patient-report');

Route::get('/ipd/reports/ipd-discharge-report', [App\Http\Controllers\IPD\ReportController::class, 'ipd_discharge_report'])->middleware(['auth'])->name('/ipd/reports/ipd-discharge-report');
Route::post('/ipd/reports/ipd-discharge-report', [App\Http\Controllers\IPD\ReportController::class, 'ipd_discharge_report'])->middleware(['auth'])->name('/ipd/reports/ipd-discharge-report');
Route::post('/ipd/reports/ipd-details-bills', [App\Http\Controllers\IPD\ReportController::class, 'ipd_details_bills'])->middleware(['auth'])->name('/ipd/reports/ipd-details-bills');

Route::get('/ipd/reports/company-charge-report', [App\Http\Controllers\IPD\ReportController::class, 'company_charge_report'])->middleware(['auth'])->name('/ipd/reports/company-charge-report');
Route::post('/ipd/reports/company-charge-report', [App\Http\Controllers\IPD\ReportController::class, 'company_charge_report'])->middleware(['auth'])->name('/ipd/reports/company-charge-report');

Route::get('/ipd/reports/ipd-interim-bill-report', [App\Http\Controllers\IPD\ReportController::class, 'ipd_interim_bill_report'])->middleware(['auth'])->name('/ipd/reports/ipd-interim-bill-report');


Route::group(['middleware' => 'auth'], function () {

    Route::group(['prefix'=>'ipd/reports/'],function (){
        ##########  OPD service wise reports
        Route::get('ipd-bed-transfer-report', [App\Http\Controllers\IPD\ReportController::class, 'ipd_bed_transfer_report'])->name('ipd-bed-transfer-report');
        Route::post('ipd-bed-transfer-report', [App\Http\Controllers\IPD\ReportController::class, 'ipd_bed_transfer_report'])->name('ipd-bed-transfer-report'); 

        ##########  route for doctor transfer report
        Route::get('doctor-transfer-report', [ReportController::class, 'doctor_transfer_report'])->name('/doctor-transfer-report');
        Route::post('doctor-transfer-report', [ReportController::class, 'doctor_transfer_report'])->name('/doctor-transfer-report');

        ##########  route for ipd-bed-occupancy-report
        Route::get('ipd-bed-occupancy-report', [ReportController::class, 'ipd_bed_occupancy_report'])->name('/ipd-bed-occupancy-report');
        Route::post('ipd-bed-occupancy-report', [ReportController::class, 'ipd_bed_occupancy_report'])->name('/ipd-bed-occupancy-report');

        ##########  route for ipd-mlc
        Route::get('ipd-mlc', [ReportController::class, 'ipd_mlc'])->name('/ipd-mlc');

        ##########  route for ipd-cancel-service-report
        Route::get('ipd-cancel-service-report', [ReportController::class, 'ipd_cancel_service_report'])->name('/ipd-cancel-service-report');
        Route::post('ipd-cancel-service-report', [ReportController::class, 'ipd_cancel_service_report'])->name('/ipd-cancel-service-report');

        ##########  route for ipd-discount-report
        Route::get('ipd-discount-report', [ReportController::class, 'ipd_discount_report'])->name('/ipd-discount-report');
        Route::post('ipd-discount-report', [ReportController::class, 'ipd_discount_report'])->name('/ipd-discount-report');

        ##########  route for ipd-doctor-wise-report
        Route::get('ipd-doctor-wise-report', [ReportController::class, 'ipd_doctor_wise_report'])->name('/ipd-doctor-wise-report');
        Route::post('ipd-doctor-wise-report', [ReportController::class, 'ipd_doctor_wise_report'])->name('/ipd-doctor-wise-report');

        ##########  route for ipd-receipt-wise-report
        Route::get('ipd-receipt-wise-report', [ReportController::class, 'ipd_receipt_wise_report'])->name('/ipd-receipt-wise-report');
        Route::post('ipd-receipt-wise-report', [ReportController::class, 'ipd_receipt_wise_report'])->name('/ipd-receipt-wise-report');

        ##########  route for ipd-expenses-report
        Route::get('ipd-expenses-report', [ReportController::class, 'ipd_expenses_report'])->name('/ipd-expenses-report');
        Route::post('ipd-expenses-report', [ReportController::class, 'ipd_expenses_report'])->name('/ipd-expenses-report');

        ##########  route for billing-report
        Route::get('billing-report', [ReportController::class, 'billing_report'])->name('/billing-report');
        Route::post('billing-report', [ReportController::class, 'billing_report'])->name('/billing-report');

        ##########  route for patient-type-report
        Route::get('patient-type-report', [ReportController::class, 'patient_type_report'])->name('/patient-type-report');
        Route::post('patient-type-report', [ReportController::class, 'patient_type_report'])->name('/patient-type-report');

        ##########  route for ipd department bed occupancy report
        Route::get('ipd-department-bed-occupancy-report', [ReportController::class, 'ipd_department_bed_occupancy_report'])->name('/ipd-department-bed-occupancy-report');
        Route::post('ipd-department-bed-occupancy-report', [ReportController::class, 'ipd_department_bed_occupancy_report'])->name('/ipd-department-bed-occupancy-report');

        Route::get('pharmacy-bill-report', [ReportController::class, 'intra_store_issue_report'])->name('/pharmacy-bill-report');
        Route::post('pharmacy-bill-report', [ReportController::class, 'intra_store_issue_report'])->name('/pharmacy-bill-report');
        
    });   
});
