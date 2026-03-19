<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\Transactions\ExpenseController;
use App\Http\Controllers\Admin\Transactions\ManageOpd;
use App\Http\Controllers\Admin\Transactions\ManageIpd;
use App\Http\Controllers\Admin\Reports\HospitalController;
use App\Http\Controllers\Admin\Reports\MSIController;
use App\Http\Controllers\Admin\Transactions\ReOpenController;
use App\Http\Controllers\StoreGatePassController;



use App\Http\Controllers\API\OPD\PatientController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;;
use App\Http\Controllers\CronJobController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    // return view('welcome');
    // daily_stock_transactions();
    return view('auth.login');
});
Route::get('/test-route', function () {
    $results = DB::table('lab_report_authorized_tests')->select('id','test_code')->where('test_code', 'like', '%TEST-%')->get();
    foreach($results as $result)
    {
        echo $newTestCode =  str_replace('-','/',$result->test_code);
        echo "<br>";
        DB::table('lab_report_authorized_tests')->where(['id'=>$result->id])->update(['test_code'=>$newTestCode]);
        
    }
    
    dd($results);
    Artisan::call('cache:clear');
    Artisan::call('config:cache');
    Artisan::call('cache:clear');
    Artisan::call('view:clear');
    Artisan::call('optimize:clear');
   
});

Route::get('/dashboard', function () {
    $session_type =  Session::forget('mrd_patient_type');
    $mrd_session_id = Session::forget('mrd_patient_id');
    return view('hospiCareDashboard');
})->middleware(['auth'])->name('dashboard');


Route::get('/dashboard/{type}', function ($type) {
    $session_type =  Session::forget('mrd_patient_type');
    $mrd_session_id = Session::forget('mrd_patient_id');
    return view('hospiCareDashboard',['name'=>$type]);
    
})->middleware(['auth'])->name('dashboard');

Route::get('/main-dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::get('/test', function () {
    return view('test');
})->middleware(['auth'])->name('test');



Route::get('/corn/generate-ph-batch-live-stock', [App\Http\Controllers\CronJobController::class, 'generatePhbatchLiveStock']);
Route::get('/corn/generate-ph-intra-store-batch-live-stock', [App\Http\Controllers\CronJobController::class, 'generatePhIntraStorebatchLiveStock']);
Route::get('/corn/generate-store-batch-backdate-stock', [App\Http\Controllers\CronJobController::class, 'generateStoreBatchBackDateStock']);
Route::get('/corn/generate-store-department-batch-backdate-stock', [App\Http\Controllers\CronJobController::class, 'generateStoreDepartmentBatchBackDateStock']);


Route::get('/send_demo_email', [App\Http\Controllers\HospitalController::class, 'send_email']);
########################## route for custome contoller ###########################
Route::get('/states_by_country', [App\Http\Controllers\CustomController::class, 'states_by_country'])->middleware(['auth'])->name('states_by_country');
Route::get('/city_by_state', [App\Http\Controllers\CustomController::class, 'city_by_state'])->middleware(['auth'])->name('city_by_state');
Route::get('/area_by_city', [App\Http\Controllers\CustomController::class, 'area_by_city'])->middleware(['auth'])->name('area_by_city');
Route::get('/area_by_area_id', [App\Http\Controllers\CustomController::class, 'area_by_area_id'])->middleware(['auth'])->name('area_by_area_id');
Route::get('/manage-role/{role_id}', [App\Http\Controllers\ModulesController::class, 'session_module'])->middleware(['auth'])->name('manage-role');
Route::post('/manage-role', [App\Http\Controllers\ModulesController::class, 'session_module'])->middleware(['auth'])->name('manage-role');
Route::post('/manage-link-module', [App\Http\Controllers\ModulesController::class, 'manage_link_module'])->middleware(['auth'])->name('manage-link-module');
Route::post('/manage-link-module-status', [App\Http\Controllers\ModulesController::class, 'manage_link_module_status'])->middleware(['auth']);
Route::get('/hospital/get_user_list_by_name', [App\Http\Controllers\HospitalController::class, 'get_user_list_by_name'])->middleware(['auth'])->name('hospital/get_user_list_by_name');
##########################################################################################
########################## route for admin folder in contoller ###########################
##########################################################################################
##########  route for tpa masters
Route::get('/admin/tpa-master', [App\Http\Controllers\Admin\AdminController::class, 'tpa_master'])->middleware(['auth'])->name('/admin/tpa-master');
Route::post('/admin/tpa-master', [App\Http\Controllers\Admin\AdminController::class, 'tpa_master'])->middleware(['auth'])->name('/admin/tpa-master');
Route::get('/admin/tpa-master/status/{id}', [App\Http\Controllers\Admin\AdminController::class, 'tpa_master_status'])->middleware(['auth'])->name('/admin/tpa-master/status');
Route::get('/admin/tpa-master/delete/{id}', [App\Http\Controllers\Admin\AdminController::class, 'delete_tpa_master'])->middleware(['auth'])->name('/admin/tpa-master/delete');
Route::get('/admin/tpa-master/update/{id}', [App\Http\Controllers\Admin\AdminController::class, 'update_tpa_master'])->middleware(['auth'])->name('/admin/tpa-master/update');
Route::post('/admin/tpa-master/update/{id}', [App\Http\Controllers\Admin\AdminController::class, 'update_tpa_master'])->middleware(['auth'])->name('/admin/tpa-master/update');
###########################################################################################
##########  route for Billing Head masters
Route::get('/admin/billing-head-master', [App\Http\Controllers\Admin\AdminController::class, 'billing_head_master'])->middleware(['auth'])->name('/admin/billing-head-master');
Route::post('/admin/billing-head-master', [App\Http\Controllers\Admin\AdminController::class, 'billing_head_master'])->middleware(['auth'])->name('/admin/billing-head-master');
Route::get('/admin/billing-head-master/status/{id}', [App\Http\Controllers\Admin\AdminController::class, 'billing_head_master_status'])->middleware(['auth'])->name('/admin/billing-head-master/status');
Route::get('/admin/billing-head-master/delete/{id}', [App\Http\Controllers\Admin\AdminController::class, 'delete_billing_head_master'])->middleware(['auth'])->name('/admin/billing-head-master/delete');
Route::get('/admin/billing-head-master/update/{id}', [App\Http\Controllers\Admin\AdminController::class, 'update_billing_head_master'])->middleware(['auth'])->name('/admin/billing-head-master/update');
Route::post('/admin/billing-head-master/update/{id}', [App\Http\Controllers\Admin\AdminController::class, 'update_billing_head_master'])->middleware(['auth'])->name('/admin/billing-head-master/update');

##########  route for Service Head masters
Route::get('/admin/service-head-master', [App\Http\Controllers\Admin\AdminController::class, 'service_head_master'])->middleware(['auth'])->name('/admin/service-head-master');
Route::post('/admin/store_service_head_master', [App\Http\Controllers\Admin\AdminController::class, 'store_service_head_master'])->middleware(['auth'])->name('/admin/store_service_head_master');
Route::post('/admin/service-head-master', [App\Http\Controllers\Admin\AdminController::class, 'service_head_master'])->middleware(['auth'])->name('/admin/service-head-master');
Route::get('/admin/service-head-master/status/{id}', [App\Http\Controllers\Admin\AdminController::class, 'service_head_master_status'])->middleware(['auth'])->name('/admin/service-head-master/status');
Route::get('/admin/service-head-master/delete/{id}', [App\Http\Controllers\Admin\AdminController::class, 'delete_service_head_master'])->middleware(['auth'])->name('/admin/service-head-master/delete');
Route::get('/admin/service-head-master/update/{id}', [App\Http\Controllers\Admin\AdminController::class, 'update_service_head_master'])->middleware(['auth'])->name('/admin/service-head-master/update');
Route::post('/admin/service-head-master/update/{id}', [App\Http\Controllers\Admin\AdminController::class, 'update_service_head_master'])->middleware(['auth'])->name('/admin/service-head-master/update');

##########  route for Service masters
Route::get('/admin/service-master', [App\Http\Controllers\Admin\AdminController::class, 'service_master'])->middleware(['auth'])->name('/admin/service-master');
Route::post('/admin/service-master', [App\Http\Controllers\Admin\AdminController::class, 'service_master'])->middleware(['auth'])->name('/admin/service-master');
Route::get('/admin/service-master/status/{id}', [App\Http\Controllers\Admin\AdminController::class, 'service_master_status'])->middleware(['auth'])->name('/admin/service-master/status');
Route::get('/admin/service-master/delete/{id}', [App\Http\Controllers\Admin\AdminController::class, 'delete_service_master'])->middleware(['auth'])->name('/admin/service-master/delete');
Route::get('/admin/service-master/update/{id}', [App\Http\Controllers\Admin\AdminController::class, 'update_service_master'])->middleware(['auth'])->name('/admin/service-master/update');
Route::post('/admin/service-master/update/{id}', [App\Http\Controllers\Admin\AdminController::class, 'update_service_master'])->middleware(['auth'])->name('/admin/service-master/update');

##########  route for organization masters
Route::get('/admin/organization-master', [App\Http\Controllers\Admin\AdminController::class, 'organization_master'])->middleware(['auth'])->name('/admin/organization-master');
Route::post('/admin/store-organization-master', [App\Http\Controllers\Admin\AdminController::class, 'store_organization_master'])->middleware(['auth'])->name('/admin/store-organization-master');
Route::get('/admin/organization-master-status/{id}', [App\Http\Controllers\Admin\AdminController::class, 'organization_master_status'])->middleware(['auth'])->name('/admin/organization-master-status/{id}');
##########  route for pharmacy discount scheme
Route::get('/admin/get_sub_wards_by_ward_master_id', [App\Http\Controllers\Admin\AdminController::class, 'get_sub_wards_by_ward_master_id'])->middleware(['auth'])->name('/admin/get_sub_wards_by_ward_master_id');
Route::get('/admin/pharmacy-discount-scheme', [App\Http\Controllers\Admin\AdminController::class, 'pharmacy_discount_scheme'])->middleware(['auth'])->name('/admin/pharmacy-discount-scheme');
Route::post('/admin/store-pharmacy-discount-scheme', [App\Http\Controllers\Admin\AdminController::class, 'store_pharmacy_discount_scheme'])->middleware(['auth'])->name('/admin/store-pharmacy-discount-scheme');
Route::get('/admin/{type}-pharmacy-scheme-discount-list', [App\Http\Controllers\Admin\AdminController::class, 'pharmacy_scheme_discount_list'])->middleware(['auth'])->name('/admin/{type}-pharmacy-scheme-discount-list');
Route::get('/admin/{id}/edit-{type}-pharmacy-discount/{timestamp}', [App\Http\Controllers\Admin\AdminController::class, 'edit_pharmacy_scheme_discount'])->middleware(['auth'])->name('/admin/{id}/edit-{type}-pharmacy-discount/{timestamp}');
Route::post('/admin/{id}/update-{type}-pharmacy-discount/{timestamp}', [App\Http\Controllers\Admin\AdminController::class, 'edit_pharmacy_scheme_discount'])->middleware(['auth'])->name('/admin/{id}/update-{type}-pharmacy-discount/{timestamp}');
##########  route for soc masters
Route::get('/admin/soc-master', [App\Http\Controllers\Admin\AdminController::class, 'soc_master'])->middleware(['auth'])->name('/admin/soc-master');
Route::get('/admin/soc-billing-head/{tpa_id}', [App\Http\Controllers\Admin\AdminController::class, 'soc_billing_head'])->middleware(['auth'])->name('/admin/soc-billing-head/{tpa_id}');
Route::post('/admin/store-soc-billing-head/{tpa_id}', [App\Http\Controllers\Admin\AdminController::class, 'store_soc_billing_head'])->middleware(['auth'])->name('/admin/store-soc-billing-head/{tpa_id}');
Route::get('/admin/soc-service-heads/{tpa_id}/{billing_head_id}', [App\Http\Controllers\Admin\AdminController::class, 'soc_service_heads'])->middleware(['auth'])->name('/admin/soc-service-heads/{tpa_id}/{billing_head_id}');
Route::get('/admin/soc-services/{tpa_id}/{billing_head_id}/{service_head_id}', [App\Http\Controllers\Admin\AdminController::class, 'soc_services'])->middleware(['auth'])->name('/admin/soc-services/{tpa_id}/{billing_head_id}/{service_head_id}');
Route::post('/admin/store-soc-services/{tpa_id}/{billing_head_id}/{service_head_id}', [App\Http\Controllers\Admin\AdminController::class, 'store_soc_services'])->middleware(['auth'])->name('/admin/store-soc-services/{tpa_id}/{billing_head_id}/{service_head_id}');
Route::get('/admin/modify-soc-service-charge', [App\Http\Controllers\Admin\AdminController::class, 'modify_soc_service_charge'])->middleware(['auth'])->name('/admin/modify-soc-service-charge');

Route::get('/admin/soc-apply-modify/', [App\Http\Controllers\Admin\AdminController::class, 'soc_apply_modify'])->middleware(['auth'])->name('/admin/soc-apply-modify/');
Route::post('/admin/store-soc-apply-modify/', [App\Http\Controllers\Admin\AdminController::class, 'store_soc_apply_modify'])->middleware(['auth'])->name('/admin/store-soc-apply-modify/');
Route::get('/admin/get_soc_details/', [App\Http\Controllers\Admin\AdminController::class, 'get_soc_details'])->middleware(['auth'])->name('/admin/get_soc_details/');

Route::get('/admin/soc-master-status/{id}', [App\Http\Controllers\Admin\AdminController::class, 'soc_master_status'])->middleware(['auth'])->name('/admin/soc-master-status/{id}');

##########  route for company pharmacy tie up
Route::get('/admin/company-pharmacy-tieup', [App\Http\Controllers\Admin\AdminController::class, 'pharmacy_tie_up'])->middleware(['auth'])->name('/admin/company-pharmacy-tieup');
##########  route for company code master
Route::get('/admin/company-code-master', [App\Http\Controllers\Admin\AdminController::class, 'company_code_master'])->middleware(['auth'])->name('/admin/company-code-master');
##########  route for doctor charge master
Route::get('/admin/doctor-charge-master', [App\Http\Controllers\Admin\AdminController::class, 'doctor_charge_master'])->middleware(['auth'])->name('/admin/doctor-charge-master');
Route::post('/admin/doctor-charge-type', [App\Http\Controllers\Admin\AdminController::class, 'store_doctor_charge_type'])->middleware(['auth'])->name('/admin/doctor-charge-type');
Route::post('/admin/store-doctor-consultation', [App\Http\Controllers\Admin\AdminController::class, 'store_doctor_consultation'])->middleware(['auth'])->name('/admin/store-doctor-consultation');
Route::get('/admin/company-wise-doctor-charge/{id}', [App\Http\Controllers\Admin\AdminController::class, 'company_wise_doctor_charge'])->middleware(['auth'])->name('/admin/company-wise-doctor-charge/{id}');
Route::post('/admin/store-company-wise-doctor-charge/{id}', [App\Http\Controllers\Admin\AdminController::class, 'store_company_wise_doctor_charge'])->middleware(['auth'])->name('/admin/store-company-wise-doctor-charge/{id}');

Route::get('/admin/doctor-designation-charge-master', [App\Http\Controllers\Admin\AdminController::class, 'doctor_designation_charge_master'])->middleware(['auth'])->name('/admin/doctor-charge-master');
Route::post('/admin/store-doctor-designation-charge-master', [App\Http\Controllers\Admin\AdminController::class, 'store_doctor_designation_charge_master'])->middleware(['auth']);
##########  route for doctor share master
Route::get('/admin/doctor-share-master', [App\Http\Controllers\Admin\AdminController::class, 'doctor_share_master'])->middleware(['auth'])->name('/admin/doctor-share-master');
Route::get('/admin/doctor-wise-share-charge/{code}', [App\Http\Controllers\Admin\AdminController::class, 'doctor_wise_share_charge'])->middleware(['auth'])->name('/admin/doctor-wise-share-charge/{code}');
Route::post('/admin/store-doctor-wise-share-charge/{code}', [App\Http\Controllers\Admin\AdminController::class, 'store_doctor_wise_share_charge'])->middleware(['auth'])->name('/admin/store-doctor-wise-share-charge/{code}');
##########  route for referral share master
Route::get('/admin/referral-share-master', [App\Http\Controllers\Admin\AdminController::class, 'referral_share_master'])->middleware(['auth'])->name('/admin/referral-share-master');
Route::get('/admin/referral-wise-share-charge/{code}', [App\Http\Controllers\Admin\AdminController::class, 'referral_wise_share_charge'])->middleware(['auth'])->name('/admin/referral-wise-share-charge{code}');
Route::post('/admin/store-referral-wise-share-charge/{code}', [App\Http\Controllers\Admin\AdminController::class, 'store_referral_wise_share_charge'])->middleware(['auth'])->name('/admin/store-referral-wise-share-charge/{code}');
##########  route for intra store master
Route::group(['middleware' => 'auth'], function () {
    Route::group(['prefix'=>'admin/master'],function (){
        Route::get('/intra-store-master', [App\Http\Controllers\Admin\AdminController::class, 'intra_store_master'])->name('/intra-store-master');
        Route::post('/store-intra-store', [App\Http\Controllers\Admin\AdminController::class, 'store_intra_store'])->name('/store-intra-store');
        Route::get('/{id}/update-intra-store', [App\Http\Controllers\Admin\AdminController::class, 'update_intra_store'])->name('/{id}/update-intra-store');
        Route::post('/{id}/update-intra-store', [App\Http\Controllers\Admin\AdminController::class, 'update_intra_store'])->name('/{id}/update-intra-store');
    });   
});
##########  route for country masters
Route::get('/admin/country-master', [App\Http\Controllers\Admin\WorldRecordController::class, 'country_master'])->middleware(['auth'])->name('/admin/country-master');
Route::post('/admin/country-master', [App\Http\Controllers\Admin\WorldRecordController::class, 'country_master'])->middleware(['auth'])->name('/admin/country-master');
Route::get('/admin/country-master/delete/{id}', [App\Http\Controllers\Admin\WorldRecordController::class, 'delete_country'])->middleware(['auth'])->name('/admin/country-master/delete');
Route::get('/admin/country-master/update/{id}', [App\Http\Controllers\Admin\WorldRecordController::class, 'update_country'])->middleware(['auth'])->name('/admin/country-master/update');
Route::post('/admin/country-master/update/{id}', [App\Http\Controllers\Admin\WorldRecordController::class, 'update_country'])->middleware(['auth'])->name('/admin/country-master/update');
##########  route for state masters
Route::get('/admin/state-master', [App\Http\Controllers\Admin\WorldRecordController::class, 'state_master'])->middleware(['auth'])->name('/admin/state-master');
Route::post('/admin/state-master', [App\Http\Controllers\Admin\WorldRecordController::class, 'state_master'])->middleware(['auth'])->name('/admin/state-master');
Route::get('/admin/state-master/delete/{id}', [App\Http\Controllers\Admin\WorldRecordController::class, 'delete_state'])->middleware(['auth'])->name('/admin/state-master/delete');
Route::get('/admin/state-master/update/{id}', [App\Http\Controllers\Admin\WorldRecordController::class, 'update_state'])->middleware(['auth'])->name('/admin/state-master/update');
Route::post('/admin/state-master/update/{id}', [App\Http\Controllers\Admin\WorldRecordController::class, 'update_state'])->middleware(['auth'])->name('/admin/state-master/update');

##########  route for city masters
Route::get('/admin/city-master/{id}', [App\Http\Controllers\Admin\WorldRecordController::class, 'city_master'])->middleware(['auth'])->name('/admin/city-master');
Route::post('/admin/city-master/{id}', [App\Http\Controllers\Admin\WorldRecordController::class, 'city_master'])->middleware(['auth'])->name('/admin/city-master');
Route::get('/admin/city-master/delete/{id}', [App\Http\Controllers\Admin\WorldRecordController::class, 'delete_city'])->middleware(['auth'])->name('/admin/city-master/delete');
Route::get('/admin/city-master/update/{id}', [App\Http\Controllers\Admin\WorldRecordController::class, 'update_city'])->middleware(['auth'])->name('/admin/city-master/update');
Route::post('/admin/city-master/update/{id}', [App\Http\Controllers\Admin\WorldRecordController::class, 'update_city'])->middleware(['auth'])->name('/admin/city-master/update');

##########################################################################################
########################## route for transaction controller ###########################
##########################################################################################
Route::get('/admin/transaction/login-creation', [TransactionController::class, 'login_creation'])->middleware(['auth'])->name('/admin/transaction/login-creation');
Route::post('/admin/transaction/store-login-creation', [TransactionController::class, 'store_login_creation'])->middleware(['auth'])->name('/admin/transaction/store-login-creation');
Route::post('/change-password', [TransactionController::class, 'change_password'])->middleware(['auth']);

Route::group(['middleware'=>'auth'], function(){
    Route::group(['prefix'=>'admin/master/admin-master/'], function(){
        ##########  manage referral by master
        Route::get('manage-referral-type',[AdminController::class, 'manageReferralType'])->name('Manage Referral Type');
        Route::post('store-referral-type',[AdminController::class, 'storeReferralType'])->name('Manage Referral Type');
        Route::get('referral-type-status/{id}',[AdminController::class, 'referralTypeStatus'])->name('Manage Referral Type');
        Route::get('edit-referral-type/{id}',[AdminController::class, 'editReferralType'])->name('Manage Referral Type');
        Route::post('update-referral-type/{id}',[AdminController::class, 'editReferralType'])->name('Manage Referral Type');
        Route::get('delete-referral-type/{id}',[AdminController::class, 'deleteReferralType'])->name('Manage Referral Type');
        ##########  manage referral by master
        Route::get('manage-referral-master',[AdminController::class, 'manageReferralByMaster'])->name('Manage Referral Master');
        Route::get('manage-referral-master-account',[AdminController::class, 'manageReferralByMasterAccount'])->name('manage-referral-master-account');
        Route::post('manage-referral-master-account',[AdminController::class, 'manageReferralByMasterAccount'])->name('manage-referral-master-account');
        Route::post('manage-referral-master',[AdminController::class, 'manageReferralByMaster'])->name('Manage Referral Master');
        Route::post('store-referral-master',[AdminController::class, 'storeReferralByMaster'])->name('Manage Referral Master');
        Route::get('referral-master-status/{id}',[AdminController::class, 'referralMasterStatus'])->name('Manage Referral Master');
        Route::get('edit-referral-master/{id}',[AdminController::class, 'updateReferralMaster'])->name('Manage Referral Master');
        Route::post('update-referral-master/{id}',[AdminController::class, 'updateReferralMaster'])->name('Manage Referral Master');
        Route::get('delete-referral-master/{id}',[AdminController::class, 'deleteReferralMaster'])->name('Manage Referral Master');
    });
});

##########  route for approval => discount level 1
Route::group(['middleware' => 'auth'], function () {
    Route::group(['prefix'=>'admin/transaction/'],function (){
        Route::group(['prefix'=>'reopen/'], function (){
            Route::get('hospital-receipt-cancel', [ReOpenController::class, 'hospital_receipt_cancel'])->name('Hospital Receipt Cancel');
            Route::post('hospital-receipt-cancel', [ReOpenController::class, 'hospital_receipt_cancel'])->name('Hospital Receipt Cancel');
            Route::post('cancel-hospital-receipt', [ReOpenController::class, 'cancel_hospital_receipt'])->name('Cancel Hospital Receipt');
        });
        Route::group(['prefix'=>'approval'],function (){
            Route::get('/discount-level-one', [TransactionController::class, 'discount_level_one'])->name('/discount-level-one');
            Route::get('/{id}/discount-detail-for-approval/{timestamp}', [TransactionController::class, 'discount_deatils_for_approval'])->name('/{id}/discount-detail-for-approval/{timestamp}'); 
            Route::post('/{id}/discount-detail-for-approval/{timestamp}', [TransactionController::class, 'discount_deatils_for_approval'])->name('/{id}/discount-detail-for-approval/{timestamp}'); 
            ##########  route for approval => Refund approval
            Route::get('refund-approval', [TransactionController::class, 'refund_approval'])->name('refund-approval');
            Route::get('{id}/refund-approval-detail/{timestamp}', [TransactionController::class, 'refund_approval_detail'])->name('{id}/refund-approval-detail/{timestamp}');
            Route::post('{id}/refund-approval-detail/{timestamp}', [TransactionController::class, 'refund_approval_detail'])->name('{id}/refund-approval-detail/{timestamp}');
            ##########  route for approval => pharmacy discount approval
            Route::get('/pharmacy-discount-approval', [TransactionController::class, 'pharmacy_discount_approval'])->middleware(['auth'])->name('/pharmacy-discount-approval');
            Route::post('/pharmacy-discount-status', [TransactionController::class, 'pharmacy_discount_status'])->name('/pharmacy-discount-status');
            Route::get('/pharmacy-discount-detail/{id}', [TransactionController::class, 'pharmacy_discount_detail'])->name('/pharmacy-discount-detail/{id}');
            Route::post('/pharmacy-discount-detail/{id}', [TransactionController::class, 'pharmacy_discount_detail'])->name('/pharmacy-discount-detail/{id}');
            ##########  route for approval => hospital pharmacy discount approval
            Route::get('/hospital-pharmacy-discount-approval', [TransactionController::class, 'hospital_pharmacy_discount_approval'])->name('/hospital-pharmacy-discount-approval');
            Route::get('/{id}/hospital-pharmacy-discount-detail/{timestamp}', [TransactionController::class, 'hospital_pharmacy_discount_detail'])->name('/{id}/hospital-pharmacy-discount-detail/{timestamp}');
            Route::post('/{id}/hospital-pharmacy-discount-detail/{timestamp}', [TransactionController::class, 'hospital_pharmacy_discount_detail'])->name('/{id}/hospital-pharmacy-discount-detail/{timestamp}');
            ##########  route for approval => pharmacy intra store department issue scheme
            Route::get('/manage-pharmacy-intraStore-department-issue-scheme', [TransactionController::class, 'manage_pharmacy_intraStore_department_issue_scheme'])->middleware(['auth'])->name('/manage-pharmacy-intraStore-department-issue-scheme');
            Route::post('/manage-pharmacy-intraStore-department-issue-scheme', [TransactionController::class, 'manage_pharmacy_intraStore_department_issue_scheme'])->middleware(['auth'])->name('/manage-pharmacy-intraStore-department-issue-scheme');
            ##########  route for approval => pharmacy discount approval
            Route::get('/manage-hospital-discount', [TransactionController::class, 'manage_hospital_discount'])->middleware(['auth'])->name('/manage-hospital-discount');
            Route::post('/hospital-discount-status', [TransactionController::class, 'hospital_discount_status'])->name('/hospital-discount-status');
            ##########  route for approval => pharmacy sale Counter Status
            Route::get('/manage-pharmacy-sale-counter-status', [TransactionController::class, 'manage_pharmacy_sale_counter_status'])->middleware(['auth'])->name('/Manage Pharmacy Sale Counter Status');
            Route::post('/manage-pharmacy-sale-counter-status', [TransactionController::class, 'manage_pharmacy_sale_counter_status'])->middleware(['auth'])->name('/Manage Pharmacy Sale Counter Status');

            ##########  route for approval => manage-opd-ipd-discount
            Route::get('/manage-opd-ipd-discount', [TransactionController::class, 'manage_opd_ipd_discount'])->middleware(['auth'])->name('/Manage OPD-IPD Discount');
            Route::post('/manage-opd-ipd-discount', [TransactionController::class, 'manage_opd_ipd_discount'])->middleware(['auth'])->name('/Manage OPD-IPD Discount');
            Route::get('/manage-scheme-discount', [TransactionController::class, 'manage_scheme_discount'])->middleware(['auth'])->name('/Manage Scheme Discount');
            Route::get('/update-scheme-discount', [TransactionController::class, 'update_scheme_discount'])->middleware(['auth'])->name('/Update Scheme Discount');
            Route::get('/cancel-opd-ipd-service', [TransactionController::class, 'cancel_opd_ipd_service'])->middleware(['auth'])->name('/Cancel OPD IPD Service');
            Route::post('/manage-scheme-discount', [TransactionController::class, 'manage_scheme_discount'])->middleware(['auth'])->name('/Manage Scheme Discount');

            Route::post('/reject-opd-ipd-discount', [TransactionController::class, 'reject_opd_ipd_discount'])->middleware(['auth'])->name('/reject-opd-ipd-discount');
            
        }); 
        ##########  route for role define master 
        Route::get('/role-define-master', [TransactionController::class, 'role_define_master'])->name('/role-define-master');
        Route::post('/store-role-define-master', [TransactionController::class, 'store_role_define_master'])->name('/store-role-define-master');
        Route::get('{code}/edit-role-define-master', [TransactionController::class, 'edit_role_define_master'])->name('/{code}/edit-role-define-master/');
        Route::post('{code}/update-role-define-master', [TransactionController::class, 'edit_role_define_master'])->name('/{code}/update-role-define-master/');
        ##########  route for check member type 
        Route::get('/check-member', [TransactionController::class, 'check_member'])->name('/check-member');
        ##########  route for login creation 
        Route::get('/login-creation', [TransactionController::class, 'login_creation'])->name('/login-creation');
        Route::get('/get_user_role_by_role_code', [TransactionController::class, 'get_user_role_by_role_code'])->name('/get_user_role_by_role_code');
        Route::post('/store-login-creation', [TransactionController::class, 'store_login_creation'])->name('/store-login-creation');
        Route::get('{user_id}/update-login-creation/{role_code}', [TransactionController::class, 'update_login_creation'])->name('/{user_id}/update-login-creation/{role_code}');
        Route::post('{user_id}/update-login-creation/{role_code}', [TransactionController::class, 'update_login_creation'])->name('/{user_id}/update-login-creation/{role_code}');
        ##########  route for intra store wise rights 
        Route::get('/intra-store-wise-rights', [TransactionController::class, 'intra_store_wise_rights'])->name('/intra-store-wise-rights');
        Route::get('/get_intra_store_by_user_id', [TransactionController::class, 'get_intra_store_by_user_id'])->name('/get_intra_store_by_user_id');
        Route::post('/store_user_right_for_intra_store', [TransactionController::class, 'store_user_right_for_intra_store'])->name('/store_user_right_for_intra_store');


        Route::get('/user-wise-departments', [TransactionController::class, 'user_wise_departments'])->name('/user-wise-departments');
        Route::get('/get_user_department_by_user_id', [TransactionController::class, 'get_user_department_by_user_id'])->name('/get_user_department_by_user_id');
        Route::post('/store-user-wise-departments', [TransactionController::class, 'store_user_wise_departments'])->name('/store_user_wise_departments');
        
    });  
    Route::group(['prefix'=>'admin/transaction/expenses/'],function (){
        Route::get('manage-{type}-expense',[ExpenseController::class, 'manage_expense']);
        Route::post('store-{type}-expense',[ExpenseController::class, 'store_expense']);
        Route::get('{type}-expense-slip/{id}/{timestamp}',[ExpenseController::class, 'expense_slip']);
        Route::get('{type}-expense-update/{id}/{timestamp}',[ExpenseController::class, 'expense_update']);
        Route::post('{type}-expense-update/{id}/{timestamp}',[ExpenseController::class, 'expense_update']);
        Route::post('search-{type}-expense',[ExpenseController::class, 'search_expanse']);

    });  
    ########################## route for reports >> Hositals ###########################
    Route::group(['prefix'=>'admin/reports/'], function(){
        Route::group(['prefix'=>'hospital'], function(){
            Route::get('receipt-cancel-report', [HospitalController::class, 'receipt_cancel_report'])->name('Receipt Cancel Report');
            Route::post('receipt-cancel-report', [HospitalController::class, 'receipt_cancel_report'])->name('Receipt Cancel Report');

            Route::get('bill-clearance-transaction', [HospitalController::class, 'bill_clearance_transaction'])->name('bill-clearance-transaction');
            Route::post('bill-clearance-transaction', [HospitalController::class, 'bill_clearance_transaction'])->name('bill-clearance-transaction');

            Route::get('opd-ipd-department-wise-billing-head', [HospitalController::class, 'opd_ipd_department_wise_billing_head']);
            Route::post('opd-ipd-department-wise-billing-head', [HospitalController::class, 'opd_ipd_department_wise_billing_head']);
        });
    });
    Route::group(['prefix'=>'admin/transaction/manage-opd/'], function(){
        Route::get('manage-patient', [ManageOpd::class, 'manage_patient'])->name('Manage Patient');
        Route::post('manage-patient', [ManageOpd::class, 'manage_patient'])->name('Manage Patient');
    });
    Route::group(['prefix'=>'admin/transaction/manage-ipd/'], function(){
        Route::get('manage-ipd-admission', [ManageIpd::class, 'manage_ipd_admission'])->name('Manage Ipd Admission');
        Route::post('manage-ipd-admission', [ManageIpd::class, 'manage_ipd_admission'])->name('Manage Ipd Admission');
        ########## route for manual services
        Route::get('manual-service-approval', [ManageIpd::class, 'manual_service_approval'])->name('manual-service-approval');
        Route::get('{id}/manual-service-approval/{ipid}', [ManageIpd::class, 'manual_service_approval'])->name('manual-service-approval-by-id');
        Route::post('store-manual-service-approval', [ManageIpd::class, 'store_manual_service_approval'])->name('store-manual-service-approval');
        ##########  route for back date admission
        Route::get('back-date-admission', [ManageIpd::class, 'back_date_admission'])->name('Back Date Admission');
        Route::post('store-back-date-admission', [ManageIpd::class, 'store_back_date_admission'])->name('Back Date Admission');
    });
});

    ########################## route for report controller ###########################
##########################################################################################
    ########################## route for MSI controller ###########################
    Route::group(['middleware' => 'auth'], function (){
        Route::group(['prefix'=>'admin/report/'], function(){
            Route::get('tpa-master', [AdminReportController::class, 'tpa_master'])->name('/tpa-master');
            Route::post('tpa-master', [AdminReportController::class, 'tpa_master'])->name('/tpa-master');
            Route::group(['prefix'=>'msi/'], function(){
                Route::get('at-a-glance-report', [MSIController::class, 'at_a_glance_report']);
                Route::post('at-a-glance-report', [MSIController::class, 'at_a_glance_report']);
                Route::get('at-a-glance-report-invoice/{currentDate}', [MSIController::class, 'at_a_glance_report_invoice']);
            });
        });
    });
    
    ########################## route for MCI controller ###########################

##########  ✅ PATIENT WISE SERVICE REPORT ROUTES (ALL 5) ##########
Route::get('/admin/report/patient-wise-service-report',        [App\Http\Controllers\Admin\ReportController::class, 'patient_wise_service_report'])->middleware(['auth'])->name('/admin/report/patient-wise-service-report');
Route::post('/admin/report/patient-wise-service-report',       [App\Http\Controllers\Admin\ReportController::class, 'patient_wise_service_report'])->middleware(['auth']);
Route::get('/admin/report/patient-wise-service-report/print',  [App\Http\Controllers\Admin\ReportController::class, 'patient_wise_service_print'])->middleware(['auth'])->name('/admin/report/patient-wise-service-report/print');
Route::get('/admin/report/patient-wise-service-report/excel',  [App\Http\Controllers\Admin\ReportController::class, 'patient_wise_service_excel'])->middleware(['auth'])->name('/admin/report/patient-wise-service-report/excel');
Route::get('/admin/report/get-service-heads',                  [App\Http\Controllers\Admin\ReportController::class, 'get_service_heads'])->middleware(['auth'])->name('/admin/report/get-service-heads');
######################################################################

Route::get('/admin/report/department-discharge-summary', [App\Http\Controllers\Admin\ReportController::class, 'department_discharge_summary'])->middleware(['auth'])->name('/admin/report/department-discharge-summary');
Route::post('/admin/report/department-discharge-summary', [App\Http\Controllers\Admin\ReportController::class, 'department_discharge_summary'])->middleware(['auth'])->name('/admin/report/department-discharge-summary');

Route::get('/admin/report/admission-summary', [App\Http\Controllers\Admin\ReportController::class, 'admission_summary'])->middleware(['auth'])->name('/admin/report/admission-summary');
Route::post('/admin/report/admission-summary', [App\Http\Controllers\Admin\ReportController::class, 'admission_summary'])->middleware(['auth'])->name('/admin/report/admission-summary');
##########  route for opd wise bill report
Route::get('/admin/report/opd-wise-bill-report', [App\Http\Controllers\Admin\ReportController::class, 'opd_wise_bill_report'])->middleware(['auth'])->name('/admin/report/opd-wise-bill-report');
Route::post('/admin/report/opd-wise-bill-report', [App\Http\Controllers\Admin\ReportController::class, 'opd_wise_bill_report'])->middleware(['auth'])->name('/admin/report/opd-wise-bill-report');

##########  route for opd wise bill report
Route::get('/admin/report/opd-wise-bill-report/{marketing}', [App\Http\Controllers\Admin\ReportController::class, 'opd_wise_bill_report'])->middleware(['auth'])->name('/admin/report/opd-wise-bill-report');
Route::post('/admin/report/opd-wise-bill-report/{marketing}', [App\Http\Controllers\Admin\ReportController::class, 'opd_wise_bill_report'])->middleware(['auth'])->name('/admin/report/opd-wise-bill-report');

##########  route for opd wise bill report
Route::get('/admin/report/receipt-report', [App\Http\Controllers\Admin\ReportController::class, 'receipt_report'])->middleware(['auth'])->name('Receipt Report');
Route::post('/admin/report/receipt-report', [App\Http\Controllers\Admin\ReportController::class, 'receipt_report'])->middleware(['auth'])->name('Receipt Report');

##########  route for doctor wise ipd bill report
Route::get('/admin/report/doctor-wise-bill-report', [App\Http\Controllers\Admin\ReportController::class, 'doctor_wise_bill_report'])->middleware(['auth'])->name('/admin/report/doctor-wise-bill-report');
Route::post('/admin/report/doctor-wise-bill-report', [App\Http\Controllers\Admin\ReportController::class, 'doctor_wise_bill_report'])->middleware(['auth'])->name('/admin/report/doctor-wise-bill-report');
##########  route for area with pin masters
Route::get('/admin/area-with-pin-master/{state_id}/{city_id}', [App\Http\Controllers\Admin\WorldRecordController::class, 'area_with_pin_master'])->middleware(['auth'])->name('/admin/area-with-pin-master');
Route::post('/admin/area-with-pin-master/{state_id}/{city_id}', [App\Http\Controllers\Admin\WorldRecordController::class, 'area_with_pin_master'])->middleware(['auth'])->name('/admin/area-with-pin-master');

########################## route for MCI Controller ###########################
Route::get('/admin/reports/mci/external-patients', [App\Http\Controllers\Admin\Reports\MCIController::class, 'external_patient'])->middleware(['auth'])->name('/admin/reports/mci/external-patients');

Route::get('/admin/reports/mci/bed-occupancy-report', [App\Http\Controllers\Admin\Reports\MCIController::class, 'bed_occupancy_report'])->middleware(['auth'])->name('/admin/reports/mci/bed-occupancy-report');
Route::post('/admin/reports/mci/bed-occupancy-report', [App\Http\Controllers\Admin\Reports\MCIController::class, 'bed_occupancy_report'])->middleware(['auth'])->name('/admin/reports/mci/bed-occupancy-report');

Route::get('/test-name', function () {
    return view('test_name');
})->name('test.name');

################################ gate pass route########################################


Route::get('/store/gate-pass', [StoreGatePassController::class,'index'])->name('store.gatepass');

Route::post('/store/gate-pass/store', [StoreGatePassController::class,'store'])->name('store.gatepass.store');



Route::get('/store/transaction/general/gate-pass',
[StoreGatePassController::class,'index'])->name('gate.pass');

Route::post('/store/gate-pass/save',
[StoreGatePassController::class,'store'])->name('gate.pass.save');

Route::get('/store/gate-pass/search-item',
[StoreGatePassController::class,'searchItem'])->name('search.item');

Route::get('/store/gate-pass/print/{id}',
[StoreGatePassController::class,'print'])->name('gate.pass.print');

Route::get('/store/gate-pass', [StoreGatePassController::class,'index'])->name('gatepass.index');

Route::get('/store/search-item', [StoreGatePassController::class,'searchItem'])->name('gatepass.search');

Route::post('/store/gate-pass-save', [StoreGatePassController::class,'save'])->name('gatepass.save');

Route::get('/store/gate-pass-print/{id}', [StoreGatePassController::class,'print'])->name('gatepass.print');

###############################################################################################################

require __DIR__.'/admin.php';
require __DIR__.'/module.php';
require __DIR__.'/opd.php';
require __DIR__.'/ipd.php';
require __DIR__.'/ot.php';
require __DIR__.'/hr_payroll.php';
require __DIR__.'/pharmacy.php';
require __DIR__.'/laboratory.php';
require __DIR__.'/help_desk.php';
require __DIR__.'/diagnostics.php';
require __DIR__.'/mrd.php';
require __DIR__.'/store.php';
require __DIR__.'/mediclaim.php';
require __DIR__.'/account.php';
require __DIR__.'/excelImport.php';
require __DIR__.'/marketing.php';
require __DIR__.'/globalRoute.php';
require __DIR__.'/reports.php';
require __DIR__.'/incentive.php';
require __DIR__.'/complain.php';
require __DIR__.'/hospital.php';
require __DIR__.'/mis.php';

require __DIR__.'/auth.php';