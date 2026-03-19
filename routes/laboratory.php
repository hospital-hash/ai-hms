<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Laboratory\MasterController;
use App\Http\Controllers\Laboratory\ReportsController;
use App\Http\Controllers\Laboratory\TransactionController;

##########################################################################################
########################## route for laboratory transaction contoller ####################
##########################################################################################
Route::get('{request_id}/print_report_authorized/{timestamp}', [App\Http\Controllers\Laboratory\TransactionController::class, 'print_report_authorized']);
Route::get('{id}/lab-invoice/{timestamp}', [App\Http\Controllers\Laboratory\TransactionController::class, 'user_lab_invoice']);




##########   start route for main group master
Route::get('/laboratory/master/main-group-master', [MasterController::class, 'main_group_master'])->middleware(['auth'])->name('/laboratory/master/main-group-master');
Route::post('/laboratory/master/store-main-group-master', [MasterController::class, 'store_main_group_master'])->middleware(['auth'])->name('/laboratory/master/store-main-group-master');
Route::get('/laboratory/master/{id}/edit-group-master/{timestamp}', [MasterController::class, 'update_group_master'])->middleware(['auth'])->name('/laboratory/master/{id}/edit-group-master/{timestamp}');
Route::post('/laboratory/master/{id}/update-group-master/{timestamp}', [MasterController::class, 'update_group_master'])->middleware(['auth'])->name('/laboratory/master/{id}/update-group-master/{timestamp}');
Route::get('/laboratory/master/{id}/delete-group-master/{timestamp}', [MasterController::class, 'delete_group_master'])->middleware(['auth'])->name('/laboratory/master/{id}/delete-group-master/{timestamp}');
##########   start route for sub group master
Route::get('/laboratory/master/sub-group-master', [MasterController::class, 'sub_group_master'])->middleware(['auth'])->name('/laboratory/master/sub-group-master');
Route::post('/laboratory/master/store-sub-group-master', [MasterController::class, 'store_sub_group_master'])->middleware(['auth'])->name('/laboratory/master/store-sub-group-master');
Route::get('/laboratory/master/{id}/edit-sub-group-master/{timestamp}', [MasterController::class, 'update_sub_group_master'])->middleware(['auth'])->name('/laboratory/master/{id}/edit-sub-group-master/{timestamp}');
Route::post('/laboratory/master/{id}/update-sub-group-master/{timestamp}', [MasterController::class, 'update_sub_group_master'])->middleware(['auth'])->name('/laboratory/master/{id/}/update-sub-group-master/{timestamp}');
Route::get('/laboratory/master/{id}/delete-sub-group-master/{timestamp}', [MasterController::class, 'delete_sub_group_master'])->middleware(['auth'])->name('/laboratory/master/{id}/delete-sub-group-master/{timestamp}');
##########   start route for lab test master
Route::get('/laboratory/master/demo_lab_test_master', [MasterController::class, 'demo_lab_test_master'])->middleware(['auth'])->name('/laboratory/master/demo_lab_test_master');

Route::get('/laboratory/master/lab-test-master', [MasterController::class, 'lab_test_master'])->middleware(['auth'])->name('/laboratory/master/lab-test-master');
Route::get('/laboratory/master/reset-lab-test-master', [MasterController::class, 'reset_lab_test_master'])->middleware(['auth'])->name('/laboratory/master/reset-lab-test-master');
Route::get('/laboratory/get_service_by_service_head_id', [MasterController::class, 'get_service_by_service_head_id'])->middleware(['auth'])->name('/laboratory/get_service_by_service_head_id');
Route::post('/store-lab-test-details', [MasterController::class, 'store_lab_test_details'])->middleware(['auth'])->name('/store-lab-test-details');
Route::get('/show_demo_test_details', [MasterController::class, 'show_demo_test_details'])->middleware(['auth'])->name('/show_demo_test_details');
Route::post('/remove-lab-test-item', [MasterController::class, 'remove_lab_test_item'])->middleware(['auth'])->name('/remove-lab-test-item');
Route::post('/store-lab-test-remark', [MasterController::class, 'store_lab_test_remark'])->middleware(['auth'])->name('/store-lab-test-remark');
Route::post('/remove-lab-test-remark', [MasterController::class, 'remove_lab_test_remark'])->middleware(['auth'])->name('/remove-lab-test-remark');
Route::post('/store-lab-test-services', [MasterController::class, 'store_lab_test_services'])->middleware(['auth'])->name('/store-lab-test-services');
Route::post('/remove-demo-test-services', [MasterController::class, 'remove_demo_test_services'])->middleware(['auth'])->name('/remove-demo-test-services');
Route::post('/laboratory/master/store-lab-test-master', [MasterController::class, 'store_lab_test_master'])->middleware(['auth'])->name('/laboratory/master/store-lab-test-master');
Route::post('laboratory/update_lab_memo_by_code_id', [MasterController::class, 'update_lab_memo_by_code_id'])->middleware(['auth'])->name('/laboratory/update_lab_memo_by_code_id');
Route::get('/laboratory/master/{id}/edit-lab-test-master/{timestamp}', [MasterController::class, 'update_lab_test_master'])->middleware(['auth'])->name('/laboratory/master/{id}/edit-lab-test-master/{timestamp}');
Route::post('/laboratory/master/{id}/update-lab-test-master/{timestamp}', [MasterController::class, 'update_lab_test_master'])->middleware(['auth'])->name('/laboratory/master/{id}/update-lab-test-master/{timestamp}');
Route::get('/laboratory/master/{id}/delete-lab-test-master/{timestamp}', [MasterController::class, 'delete_lab_test_master'])->middleware(['auth'])->name('/laboratory/master/{id}/delete-lab-test-master/{timestamp}');
##########   start route for lab right master
Route::get('/laboratory/master/lab-right-master', [MasterController::class, 'lab_right_master'])->middleware(['auth'])->name('/laboratory/master/lab-right-master');
Route::post('/laboratory/master/store-lab-right-master', [MasterController::class, 'store_lab_right_master'])->middleware(['auth'])->name('/laboratory/master/store-lab-right-master');
##########   start route for lab formula master
Route::get('/laboratory/master/lab-formula-master', [MasterController::class, 'lab_formula_master'])->middleware(['auth'])->name('/laboratory/master/lab-formula-master');
Route::post('/laboratory/master/store-lab-formula-master', [MasterController::class, 'store_lab_formula_master'])->middleware(['auth'])->name('/laboratory/master/store-lab-formula-master');
##########   start route for lab unit master
Route::get('/laboratory/master/lab-unit-master', [MasterController::class, 'lab_unit_master'])->middleware(['auth'])->name('/laboratory/master/lab-unit-master');
Route::post('/laboratory/master/store-lab-unit-master', [MasterController::class, 'store_lab_unit_master'])->middleware(['auth'])->name('/laboratory/master/store-lab-unit-master');
##########   start route for lab profile master
Route::get('/laboratory/master/lab-profile-master', [MasterController::class, 'lab_profile_master'])->middleware(['auth'])->name('/laboratory/master/lab-profile-master');
Route::post('/laboratory/master/store-lab-profile-master', [MasterController::class, 'store_lab_profile_master'])->middleware(['auth'])->name('/laboratory/master/store-lab-profile-master');
Route::group(['prefix'=>'laboratory/master/'], function(){
    ##########   route for lab manage organism
    Route::get('manage-organism',[MasterController::class,'manage_organism'])->name('Manage Organism');
    Route::post('store-lab-organism',[MasterController::class,'store_lab_organism'])->name('Manage Organism');
    Route::get('{id}/edit-lab-organism/{time_stamp}',[MasterController::class,'update_lab_organism'])->name('Manage Organism');
    Route::post('{id}/update-lab-organism/{time_stamp}',[MasterController::class,'update_lab_organism'])->name('Manage Organism');
    Route::get('{id}/delete-lab-organism/{time_stamp}',[MasterController::class,'delete_lab_organism'])->name('Manage Organism');
    ##########   route for lab manage organism antibiotics
    Route::get('{id}/organism-antibiotic/{time_stamp}',[MasterController::class,'organism_antibiotic'])->name('Manage Organism Antibiotic');
    Route::post('{id}/store-organism-antibiotic/{time_stamp}',[MasterController::class,'store_organism_antibiotic'])->name('Manage Organism Antibiotic');
    Route::get('{id}/edit-organism-antibiotic/{time_stamp}/{newId}',[MasterController::class,'update_organism_antibiotic'])->name('Manage Organism Antibiotic');
    Route::post('{id}/update-organism-antibiotic/{time_stamp}/{newId}',[MasterController::class,'update_organism_antibiotic'])->name('Manage Organism Antibiotic');
    Route::get('{id}/delete-organism-antibiotic/{time_stamp}/{newId}',[MasterController::class,'delete_organism_antibiotic'])->name('Manage Organism Antibiotic');

    ##########   route for lab manage antibiotics
    Route::post('{id}/store-antibiotic/{time_stamp}',[MasterController::class,'store_antibiotic'])->name('Manage Antibiotic');
    ##########   route for lab method
    Route::post('store-lab-method',[MasterController::class,'store_method'])->name('Manage Method');
    
});
##########################################################################################
########################## route for laboratory transaction contoller ####################
##########################################################################################
    ##########   start route for sample collections 
Route::get('/laboratory/transaction/sample-collections', [App\Http\Controllers\Laboratory\TransactionController::class, 'sample_collections'])->middleware(['auth'])->name('/laboratory/transaction/sample-collections');
Route::post('/laboratory/transaction/sample-collections', [App\Http\Controllers\Laboratory\TransactionController::class, 'sample_collections'])->middleware(['auth'])->name('/laboratory/transaction/sample-collections');
Route::post('/laboratory/transaction/sample-details', [App\Http\Controllers\Laboratory\TransactionController::class, 'sample_details'])->middleware(['auth'])->name('/laboratory/transaction/sample-details');
Route::post('/laboratory/transaction/store-sample-collection', [App\Http\Controllers\Laboratory\TransactionController::class, 'store_sample_collection'])->middleware(['auth'])->name('/laboratory/transaction/store-sample-collection');
Route::post('/aboratory/transaction/cancel-sample-service', [App\Http\Controllers\Laboratory\TransactionController::class, 'cancel_sample_service'])->middleware(['auth'])->name('/aboratory/transaction/cancel-sample-service');
    ##########   end route for sample collection 
    ##########   start route for sample verify
Route::get('/laboratory/transaction/sample-verify', [App\Http\Controllers\Laboratory\TransactionController::class, 'sample_verify'])->middleware(['auth'])->name('/laboratory/transaction/sample-verify');
Route::post('/laboratory/transaction/sample-verify', [App\Http\Controllers\Laboratory\TransactionController::class, 'sample_verify'])->middleware(['auth'])->name('/laboratory/transaction/sample-verify');
Route::post('/laboratory/transaction/sample-verify-detail', [App\Http\Controllers\Laboratory\TransactionController::class, 'sample_verify_detail'])->middleware(['auth'])->name('/laboratory/transaction/sample-verify-detail');
Route::post('/laboratory/transaction/store-sample-verify', [App\Http\Controllers\Laboratory\TransactionController::class, 'store_sample_verify'])->middleware(['auth'])->name('/laboratory/transaction/store-sample-verify');
    ##########   end route for sample verify 
    ##########   start route for lab reports
Route::get('/laboratory/transaction/lab-report', [App\Http\Controllers\Laboratory\TransactionController::class, 'lab_report'])->middleware(['auth'])->name('/laboratory/transaction/lab-report');
Route::get('/laboratory/get_verified_sample_collections_by_service_head', [App\Http\Controllers\Laboratory\TransactionController::class, 'get_verified_sample_collections_by_service_head'])->middleware(['auth'])->name('/laboratory/get_verified_sample_collections_by_service_head');
Route::post('/laboratory/transaction/lab-verified-test', [App\Http\Controllers\Laboratory\TransactionController::class, 'lab_verified_test'])->middleware(['auth'])->name('/laboratory/transaction/lab-verified-test');
Route::get('/laboratory/transaction/lab-verified-test', [App\Http\Controllers\Laboratory\TransactionController::class, 'lab_verified_test'])->middleware(['auth'])->name('/laboratory/transaction/lab-verified-test');
Route::post('/laboratory/transaction/store-lab-test-reporting', [App\Http\Controllers\Laboratory\TransactionController::class, 'store_lab_test_reporting'])->middleware(['auth'])->name('/laboratory/transaction/store-lab-test-reporting');
Route::get('/laboratory/transaction/{request_id}/lab-report-invoice/{timestamp}', [App\Http\Controllers\Laboratory\TransactionController::class, 'lab_report_invoice']);
Route::get('/laboratory/transaction/{request_id}/lab-report-invoice/{timestamp}/{testCode}', [App\Http\Controllers\Laboratory\TransactionController::class, 'lab_report_invoice'])->middleware(['auth'])->name('/laboratory/transaction/{request_id}/lab-report-invoice/{timestamp}');
Route::post('/laboratory/transaction/cancel-lab-verified-test', [App\Http\Controllers\Laboratory\TransactionController::class, 'cancel_report_reporting'])->middleware(['auth'])->name('/laboratory/transaction/cancel-lab-verified-test');
    ##########   end route for lab reports
    ##########   start route for report authorized
Route::get('/laboratory/transaction/report-authorized', [App\Http\Controllers\Laboratory\TransactionController::class, 'report_authorized'])->middleware(['auth'])->name('/laboratory/transaction/report-authorized');
Route::post('/laboratory/transaction/report-authorized', [App\Http\Controllers\Laboratory\TransactionController::class, 'report_authorized'])->middleware(['auth'])->name('/laboratory/transaction/report-authorized');
Route::post('/laboratory/transaction/store-lab-report-authorized', [App\Http\Controllers\Laboratory\TransactionController::class, 'store_lab_report_authorized'])->middleware(['auth'])->name('/laboratory/transaction/store-lab-report-authorized');
Route::get('/laboratory/transaction/{request_id}/print_report_authorized/{timestamp}', [App\Http\Controllers\Laboratory\TransactionController::class, 'print_report_authorized'])->name('/laboratory/transaction/{request_id}/print_report_authorized/{timestamp}');
Route::get('/laboratory/transaction/{request_id}/print_report_authorized/{timestamp}/{testCode}', [App\Http\Controllers\Laboratory\TransactionController::class, 'print_report_authorized'])->middleware(['auth'])->name('/laboratory/transaction/{request_id}/print_report_authorized/{timestamp}');
Route::get('/laboratory/transaction/{request_id}/lab-invoice/{timestamp}/{testCode}', [App\Http\Controllers\Laboratory\TransactionController::class, 'user_lab_invoice'])->middleware(['auth'])->name('/laboratory/transaction/{request_id}/lab-invoice/{timestamp}');
Route::post('/laboratory/transaction/cancel-report-authorized', [App\Http\Controllers\Laboratory\TransactionController::class, 'cancel_report_authorized'])->middleware(['auth'])->name('/laboratory/transaction/cancel-report-authorized');
##########################################################################################
########################## route for laboratory transaction contoller ####################
##########################################################################################
Route::get('/laboratory/reports/lab-test-report', [App\Http\Controllers\Laboratory\ReportsController::class, 'lab_test_report'])->middleware(['auth'])->name('/laboratory/reports/lab-test-report');
Route::post('/laboratory/reports/lab-test-report', [App\Http\Controllers\Laboratory\ReportsController::class, 'lab_test_report'])->middleware(['auth'])->name('/laboratory/reports/lab-test-report');

Route::get('/laboratory/reports/lab-dept-wise-test-report', [App\Http\Controllers\Laboratory\ReportsController::class, 'lab_dept_wise_test_report'])->middleware(['auth'])->name('/laboratory/reports/lab-dept-wise-test-report');
Route::get('/laboratory/reports/lab-patient-search', [App\Http\Controllers\Laboratory\ReportsController::class, 'lab_patient_search'])->middleware(['auth'])->name('/laboratory/reports/lab-patient-search');
Route::get('/laboratory/reports/lab-status-report', [App\Http\Controllers\Laboratory\ReportsController::class, 'lab_status_report'])->middleware(['auth'])->name('/laboratory/reports/lab-status-report');
Route::get('/laboratory/reports/lab-sample-collection-report', [App\Http\Controllers\Laboratory\ReportsController::class, 'lab_sample_collection_report'])->middleware(['auth'])->name('/laboratory/reports/lab-sample-collection-report');
Route::post('/laboratory/reports/lab-sample-collection-report', [App\Http\Controllers\Laboratory\ReportsController::class, 'lab_sample_collection_report'])->middleware(['auth'])->name('/laboratory/reports/lab-sample-collection-report');

Route::get('/laboratory/reports/lab-sample-collection-report-group-by-opid-ipid', [App\Http\Controllers\Laboratory\ReportsController::class, 'lab_sample_collection_report_group_by_opid_ipid'])->middleware(['auth'])->name('/laboratory/reports/lab-sample-collection-report');
Route::post('/laboratory/reports/lab-sample-collection-report-group-by-opid-ipid', [App\Http\Controllers\Laboratory\ReportsController::class, 'lab_sample_collection_report_group_by_opid_ipid'])->middleware(['auth'])->name('/laboratory/reports/lab-sample-collection-report');


Route::get('/laboratory/reports/patient-registration-detail', [App\Http\Controllers\Laboratory\ReportsController::class, 'patient_registration_detail'])->middleware(['auth'])->name('/laboratory/reports/patient-registration-detail');
Route::get('/laboratory/reports/lab-outsourced-report', [App\Http\Controllers\Laboratory\ReportsController::class, 'lab_outsourced_report'])->middleware(['auth'])->name('/laboratory/reports/lab-outsourced-report');
Route::get('/laboratory/reports/patient-file', [App\Http\Controllers\Laboratory\ReportsController::class, 'patient_file'])->middleware(['auth'])->name('/laboratory/reports/patient-file');
Route::get('/laboratory/reports/lab-dept-summary-report', [App\Http\Controllers\Laboratory\ReportsController::class, 'lab_dept_summary_report'])->middleware(['auth'])->name('/laboratory/reports/lab-dept-summary-report');
Route::post('/laboratory/reports/lab-dept-summary-report', [App\Http\Controllers\Laboratory\ReportsController::class, 'lab_dept_summary_report'])->middleware(['auth'])->name('/laboratory/reports/lab-dept-summary-report');

Route::group(['middleware' => 'auth'], function () {
    Route::group(['prefix'=>'laboratory'],function (){
        Route::group(['prefix'=>'reports'],function (){
            Route::get('/lab-report-authorized', [ReportsController::class, 'lab_report_authorized'])->name('/Lab Report Authorized');
            Route::post('/lab-report-authorized', [ReportsController::class, 'lab_report_authorized'])->name('/Lab Report Authorized');

            Route::get('/{request_id}/lab-invoice/{timestamp}', [TransactionController::class, 'user_lab_invoice'])->name('Report Authorized Report'); 
        });
    }); 
}); 