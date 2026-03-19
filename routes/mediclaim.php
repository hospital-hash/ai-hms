<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Mediclaim\MasterController;
use App\Http\Controllers\Mediclaim\TransactionController;
use App\Http\Controllers\Mediclaim\ReportController;
use App\Http\Controllers\Mediclaim\MediclaimMasterController;
Route::group(['middleware' => 'auth'], function () {
   
    Route::group(['prefix'=>'mediclaim'],function (){
        Route::get('/get_package_head_by_group_id', [MediclaimMasterController::class,'get_package_head_by_group_id'])->name('get_package_head_by_group_id');
        Route::get('/get_package_by_group_id', [MediclaimMasterController::class, 'get_package_by_group_id'])->name('/get_package_by_group_id');
        Route::get('/get_package_by_package_head_id', [MediclaimMasterController::class, 'get_package_by_package_head_id'])->name('/get_package_by_package_head_id');
        Route::get('/get_soc_service_master_by_service_head_id', [MediclaimMasterController::class, 'get_soc_service_master_by_service_head_id'])->name('/get_soc_service_master_by_service_head_id');
        Route::get('/store_procedure_in_package', [MediclaimMasterController::class, 'store_procedure_in_package'])->name('/store_procedure_in_package');
        Route::get('/get_package_service_by_response_data', [MediclaimMasterController::class, 'get_package_service_by_response_data'])->name('/get_package_service_by_response_data');
        Route::get('/remove_service_from_package', [MediclaimMasterController::class, 'remove_service_from_package'])->name('/remove_service_from_package');
        Route::get('/get_pharmacy_item_by_item_type_id', [MediclaimMasterController::class, 'get_pharmacy_item_by_item_type_id'])->name('/get_pharmacy_item_by_item_type_id');
        
        Route::get('/store_pharmacy_in_package', [MediclaimMasterController::class, 'store_pharmacy_in_package'])->name('/store_pharmacy_in_package');
        Route::get('/get_pharmacy_service_by_response_data', [MediclaimMasterController::class, 'get_pharmacy_service_by_response_data'])->name('/get_pharmacy_service_by_response_data');
        Route::get('/remove_pharmacy_item_from_package', [MediclaimMasterController::class, 'remove_pharmacy_item_from_package'])->name('/remove_pharmacy_item_from_package');
        Route::group(['prefix'=>'master'],function (){
            ##########  route for define group
            Route::get('/package-master', [MasterController::class, 'package_master'])->name('/package-master');
            Route::get('/define-group', [MasterController::class, 'define_group'])->name('/define-group');
            Route::post('/store-define-group', [MasterController::class, 'store_define_group'])->name('/store-define-group');
            Route::get('/{id}/define-group-status', [MasterController::class, 'define_group_status'])->name('/{id}/define-group-status');
            Route::get('/{id}/edit-define-group', [MasterController::class, 'edit_define_group'])->name('/{id}/edit-define-group');
            Route::post('/{id}/edit-define-group', [MasterController::class, 'edit_define_group'])->name('/{id}/edit-define-group');
            #########   route for package head
            Route::get('/package-head', [MasterController::class, 'package_head'])->name('/package-head');
            Route::post('/store-package-head', [MasterController::class, 'store_package_head'])->name('/store-package-head');
            Route::get('/{id}/package-head-status', [MasterController::class, 'package_head_status'])->name('/{id}/package-head-status');
            Route::get('/{id}/edit-package-head', [MasterController::class, 'edit_package_head'])->name('/{id}/edit-define-group');
            Route::post('/{id}/edit-package-head', [MasterController::class, 'edit_package_head'])->name('/{id}/edit-package-head');
            ##########  route for define package
            Route::get('/define-package', [MasterController::class, 'define_package'])->name('/define-package');
            Route::post('/store-define-package', [MasterController::class, 'store_define_package'])->name('/store-define-package');
            Route::get('/{id}/define-package-status', [MasterController::class, 'define_package_status'])->name('/{id}/package-head-status');
            Route::get('/{id}/edit-define-package', [MasterController::class, 'edit_define_package'])->name('/{id}/edit-define-group');
            Route::post('/{id}/edit-define-package', [MasterController::class, 'edit_define_package'])->name('/{id}/edit-define-package');
            ##########  route for package detail
            Route::get('/package-detail', [MasterController::class, 'package_detail'])->name('/package-detail');
            Route::post('/store-package-detail', [MasterController::class, 'store_package_detail'])->name('/store-package-detail');
            Route::get('/{id}/edit-package-detail', [MasterController::class, 'edit_package_detail'])->name('/{id}/edit-group-detail');
            Route::post('/{id}/edit-package-detail', [MasterController::class, 'edit_package_detail'])->name('/{id}/edit-package-detail');
            ##########  route for service package
            Route::get('/service-package', [MasterController::class, 'service_package'])->name('/service-package');
            ##########  route for pharmacy-package
            Route::get('/pharmacy-package', [MasterController::class, 'pharmacy_package'])->name('/pharmacy-package');
            ##########  route for check list master
            Route::get('/mediclaim-check-list-master', [MasterController::class, 'mediclaim_check_list_master'])->name('/mediclaim-check-list-master');
            Route::post('/store-mediclaim-check-list-master', [MasterController::class, 'store_mediclaim_check_list_master'])->name('/store-mediclaim-check-list-master');
            Route::get('/delete-mediclaim-check-list-master/{id}', [MasterController::class, 'delete_mediclaim_check_list_master'])->name('/delete-mediclaim-check-list-master/{id}');
            Route::get('/edit-mediclaim-check-list-master/{id}', [MasterController::class, 'edit_mediclaim_check_list_master'])->name('/edit-mediclaim-check-list-master/{id}');
            Route::post('/edit-mediclaim-check-list-master/{id}', [MasterController::class, 'edit_mediclaim_check_list_master'])->name('/edit-mediclaim-check-list-master/{id}');
            ##########  route for check list master
            Route::get('/company-mapping', [MasterController::class, 'company_mapping'])->name('/company-mapping');
            ##########  route for surgical package master
            Route::get('/surgical-package-master', [MasterController::class, 'surgical_package_master'])->name('/Surgical Package Master');
            Route::post('/store-surgical-package-master', [MasterController::class, 'store_surgical_package_master'])->name('/Surgical Package Master');
            Route::get('/edit-surgical-package-master/{uid}', [MasterController::class, 'update_surgical_package_master'])->name('/Surgical Package Master');
            Route::post('/update-surgical-package-master/{uid}', [MasterController::class, 'update_surgical_package_master'])->name('/Surgical Package Master');
            Route::get('/delete-surgical-package-master/{uid}', [MasterController::class, 'delete_surgical_package_master'])->name('/Surgical Package Master');

            ##########  route for Surgical packages 
            Route::get('/surgical-package', [MasterController::class, 'surgicalPackage'])->name('/Surgical Packages');
            Route::get('tpa-packages/{id}/surgical-packages/{timestamp}', [MasterController::class, 'tpaSurgicalPackages'])->name('Tpa Surgical Packages');

            Route::post('tpa-packages/{id}/store-surgical-packages/{timestamp}', [MasterController::class, 'storeTpaSurgicalPackage'])->name('Tpa Surgical Packages');
            Route::get('tpa-packages/{id}/edit-surgical-packages/{timestamp}/{packageId}', [MasterController::class, 'editSurgicalPackages'])->name('Tpa Surgical Packages');
            Route::post('tpa-packages/{id}/update-surgical-packages/{timestamp}/{packageId}', [MasterController::class, 'editSurgicalPackages'])->name('Tpa Surgical Packages');
            Route::get('tpa-packages/{id}/delete-surgical-packages/{timestamp}/{packageId}', [MasterController::class, 'deleteurgicalPackages'])->name('Tpa Surgical Packages');
            ##########  route for ipd_package_excel_import_export
            Route::get('/ipd-package/ipd-package-excel-import-export', [MasterController::class, 'ipd_package_excel_import_export'])->name('/ipd-package-excel-import-export');
            Route::post('/ipd-package/ipd-package-bulk-export', [MasterController::class, 'ipd_package_bulk_export'])->name('/ipd-package-bulk-export');
            Route::post('tpa-packages/{id}/bulk-upload-surgical-packages/{timestamp}', [MasterController::class, 'bulkUploadTpaSurgicalPackage'])->name('Tpa Surgical Packages');
            Route::post('ipd-packages/bulk-upload-surgical-packages', [MasterController::class, 'bulkUploadTpaSurgicalPackage'])->name('Tpa Surgical Packages');
            Route::post('ipd-packages/bulk-update-surgical-packages', [MasterController::class, 'bulkUpdateTpaSurgicalPackage'])->name('Tpa Surgical Packages');

            Route::get('tpa-packages/{id}/tpa-package-billing-head/{timestamp}', [MasterController::class, 'tpa_package_billing_head'])->name('Tpa Surgical Packages');
            Route::get('tpa-packages/{id}/tpa-package-billing-head-packages/{timestamp}/{billing_head_id}', [MasterController::class, 'tpa_package_billing_head_packages'])->name('Tpa Surgical Packages');
            Route::get('tpa-packages/modify-tpa-billing-head-package-charge', [MasterController::class, 'modify_tpa_billing_head_package_charge'])->name('Tpa Surgical Packages');
            
        }); 

        ##########  prefix route for ot transactions
        //////////  route for ot request booking
        Route::group(['prefix'=>'transaction'],function (){
            ##########  route for tpa tracker
            Route::get('/tpa-tracker', [TransactionController::class, 'tpa_tracker'])->name('/tpa-tracker');
            Route::get('/tpa-tracker-{type}', [TransactionController::class, 'tpa_tracker'])->name('/tpa-tracker');
            Route::get('/check-tpa-patient', [TransactionController::class, 'check_tpa_patient']);
            Route::post('/store-tpa-tracker', [TransactionController::class, 'store_tpa_tracker'])->name('/store-tpa-tracker');
            
            ##########  route for mediclaim-check-list
            Route::get('/mediclaim-check-list', [TransactionController::class, 'mediclaim_check_list'])->name('/mediclaim-check-list');
            Route::get('/store-mediclaim-check-list', [TransactionController::class, 'store_mediclaim_check_list'])->name('/store-mediclaim-check-list');
            ##########  route for tpa-bill
            Route::get('/tpa-bill', [TransactionController::class, 'tpa_bill'])->name('/tpa-bill');
            Route::post('/store-service-in-tpa-service', [TransactionController::class, 'store_service_in_tpa_service']);
            Route::get('/delete-service-in-tpa-service', [TransactionController::class, 'delete_ipd_service_in_tpa_tracker_cart']);
            Route::post('/store-ipd-pharmacy-in-tpa-tracker-cart', [TransactionController::class, 'store_ipd_pharmacy_in_tpa_tracker_cart']);
            Route::get('/delete-ipd-pharmacy-in-tpa-tracker-cart', [TransactionController::class, 'delete_ipd_pharmacy_in_tpa_tracker_cart']);
            ##########  route for tpa-bill-services
            Route::get('/add-tpa-bill', [TransactionController::class, 'add_tpa_bill'])->name('/tpa-bill');
            Route::post('/store-mediclaim-service-in-tracker-cart', [TransactionController::class, 'store_mediclaim_service_in_tracker_cart']);
            Route::post('/store-mediclaim-pharmacy-in-tracker-cart', [TransactionController::class, 'store_mediclaim_pharmacy_in_tracker_cart']);
            ##########  route for print mediclaim hospital & pharmacy bill
            Route::get('/mediclaim-discharge-bill-print/{uhid}/{ipid}', [TransactionController::class, 'mediclaim_discharge_bill_print'])->name('/tpa-bill');
            Route::get('/mediclaim-pharmacy-bill-print/{uhid}/{ipid}', [TransactionController::class, 'mediclaim_pharmacy_bill_print'])->name('/tpa-bill');
            ##########  route for final submittion
            Route::get('/file-submission', [TransactionController::class, 'file_submission'])->name('/file-submission');
            Route::post('/search-tpa-tracker', [TransactionController::class, 'search_tpa_tracker']);
            Route::post('/store-file-submission', [TransactionController::class, 'store_file_submission']);
            Route::post('/file-submission', [ReportController::class, 'file_submission_report'])->name('/file-submission-report');
            ##########  route for payment-receive
            Route::get('/payment-receive', [TransactionController::class, 'payment_receive'])->name('/payment-receive');
            Route::post('/store-payment-receive', [TransactionController::class, 'store_payment_receive']);
            Route::get('/check-patient-for-payment', [TransactionController::class, 'check_patient_for_payment']);
            Route::post('/store-payment-bifurcation', [TransactionController::class, 'store_payment_bifurcation']);
            ##########  route for cancel-file-submission
            Route::get('/cancel-file-submission', [TransactionController::class, 'cancel_file_submission'])->name('/cancel-file-submission');
            ########## route for cancel tpa tracker
            Route::get('/cancel-tpa-tracker', [TransactionController::class, 'cancel_tpa_tracker'])->name('/cancel-tpa-tracker');
            Route::post('/cancel-tpa-tracker', [TransactionController::class, 'cancel_tpa_tracker'])->name('/cancel-tpa-tracker');
        }); 
        ##########  prefix route for ot reports
        Route::group(['prefix'=>'reports'],function (){
            ##########  route for file-submission-report
            Route::get('/file-submission-report', [ReportController::class, 'file_submission_report'])->name('/file-submission-report');
            Route::post('/file-submission-report', [ReportController::class, 'file_submission_report'])->name('/file-submission-report');
            
             ##########  route for payment-received-report
             Route::get('/payment-received-report', [ReportController::class, 'payment_received_report'])->name('/payment-received-report');
             Route::post('/payment-received-report', [ReportController::class, 'payment_received_report'])->name('/payment-received-report');
             ##########  route for company-status-report
             Route::get('/company-status-report', [ReportController::class, 'company_status_report'])->name('/company-status-report');
             ##########  route for package-master-report
             Route::get('/package-master-report', [ReportController::class, 'package_master_report'])->name('/package-master-report');
             ##########  route for payment-bifurcation
             Route::get('/payment-bifurcation', [ReportController::class, 'payment_bifurcation'])->name('/payment-bifurcation');
             ##########  route for patient-file
             Route::get('/patient-file', [ReportController::class, 'patient_file'])->name('/patient-file');
             ##########  route for file-submit-detail-report
             Route::get('/file-submit-detail-report', [ReportController::class, 'file_submit_detail_report'])->name('/file-submit-detail-report');
             Route::post('/file-submit-detail-report', [ReportController::class, 'file_submit_detail_report'])->name('/file-submit-detail-report');
             ##########  route for package-report
             Route::get('/package-report', [ReportController::class, 'package_report'])->name('/package-report');
             ########## route for cancelled tracker report
             Route::get('/tracker-cancelled-report', [ReportController::class, 'trackerCancelled'])->name('/tracker-cancelled-report');Route::post('/tracker-cancelled-report', [ReportController::class, 'trackerCancelled'])->name('/tracker-cancelled-report');
             ########## route for cancelled tracker report
             Route::get('/tracker-report', [ReportController::class, 'tpaTracker'])->name('/tracker-report');
             Route::post('/tracker-report', [ReportController::class, 'tpaTracker'])->name('/tracker-report');

             ########## route for tpa bill report
             Route::get('/tpa-bill-report', [ReportController::class, 'tpaBill'])->name('/tpa-bill-report');
             Route::post('/tpa-bill-report', [ReportController::class, 'tpaBill'])->name('/tpa-bill-report');

             ########## route for pending file submit
             Route::get('/pending-file-submission', [ReportController::class, 'pending_file_submission_report'])->name('/pending-file-submission');
             ########## route for mediclaim summaryes ##########
             ##### tpa addmission
             Route::get('/tpa-addmission/{type}', [ReportController::class, 'tpaAddmission'])->name('/tpa-addmission/{type}');
             Route::post('/tpa-addmission/{type}', [ReportController::class, 'tpaAddmission'])->name('/tpa-addmission/{type}');
             
             Route::get('/tpa-discharge/{type}', [ReportController::class, 'tpaDischarge'])->name('/tpa-discharge/{type}');
             Route::post('/tpa-discharge/{type}', [ReportController::class, 'tpaDischarge'])->name('/tpa-discharge/{type}');
             
             Route::get('/tpa-bill-amount/{type}', [ReportController::class, 'tpaBillAmount'])->name('/tpa-bill-amount/{type}');
             Route::post('/tpa-bill-amount/{type}', [ReportController::class, 'tpaBillAmount'])->name('/tpa-bill-amount/{type}');
             
             Route::get('/file-submission-report/{type}', [ReportController::class, 'file_submission_report'])->name('/file-submission-report/{type}');
             ##########  route for 
             Route::get('/', [ReportController::class, ''])->name('/');
             ##########  route for 
             Route::get('/', [ReportController::class, ''])->name('/');
             
        }); 
              
    });   
});

