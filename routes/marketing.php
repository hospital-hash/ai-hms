<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\marketing\MarketingMasterController;
use App\Http\Controllers\marketing\MasterController;
use App\Http\Controllers\marketing\TransactionController;
use App\Http\Controllers\marketing\ReportsController;
use App\Http\Controllers\marketing\AjaxController;



Route::group(['middleware' => 'auth'], function () {
    
    // Route::get('/ot/get_soc_service_master_by_service_head_id', [OTMasterController::class, 'get_soc_service_master_by_service_head_id'])->name('/ot/get_soc_service_master_by_service_head_id');
    Route::group(['prefix'=>'marketing'],function (){
        Route::get('/get-referral-doctor-by-proid', [MarketingMasterController::class, 'get_referral_doctor_by_proid']);
        Route::group(['prefix'=>'ajax'],function (){
            Route::get('/getPostedOtDetails', [AjaxController::class, 'getPostedOtDetails']);
        });
        Route::group(['prefix'=>'master'],function (){
            #########  route for manage pro master
            Route::get('/manage-pro', [MasterController::class, 'manageMarketingPro'])->name('/manage-pro');
            Route::post('/manage-pro', [MasterController::class, 'manageMarketingPro'])->name('/manage-pro');
            Route::post('/store-marketing-pro', [MasterController::class, 'storeMarketingPro'])->name('/store-marketing-pro');
            Route::get('/marketing-pro/status/{id}', [MasterController::class, 'MarketingProStatus'])->name('/manage-pro');
            Route::get('/marketing-pro/edit/{id}', [MasterController::class, 'MarketingProUpdate'])->name('/manage-pro');
            Route::post('/marketing-pro/update/{id}', [MasterController::class, 'MarketingProUpdate'])->name('/manage-pro');
            Route::get('/marketing-pro/delete/{id}', [MasterController::class, 'MarketingProDelete'])->name('/Delete Marketing Pro');

            Route::get('/company-wise-commission', [MasterController::class, 'company_list_for_doctor_commission'])->name('/company-wise-commission');
            Route::get('/company-wise-commission/{companyId}', [MasterController::class, 'company_wise_doctor_commission'])->name('/company-wise-commission/{companyId}');
            Route::post('/company-wise-commission/{companyId}', [MasterController::class, 'company_wise_doctor_commission'])->name('/company-wise-commission/{companyId}');

            #########  route for assign pro master
            Route::get('/assign-pro', [MasterController::class, 'marketingAssignPro'])->name('/assign-pro');
            Route::post('/update-assign-pro', [MasterController::class, 'updateAssignPro'])->name('/update-assign-pro');
        }); 

        ##########  prefix route for ot transactions
        //////////  route for ot request booking
        Route::group(['prefix'=>'transaction/'],function (){
            //  route for store level one master data
            Route::get('/level-one-{role}-opd-ipd-referral', [TransactionController::class, 'levelOneOpdIpdReferral'])->name('/level-one-opd-ipd-referral');
            Route::post('store-level-{role}-one-referral', [TransactionController::class,'storeLevelOneReferral']);
            //  route for store level one data
            Route::get('/level-one-opd-ipd-referral', [TransactionController::class, 'levelOneOpdIpdReferral'])->name('/level-one-opd-ipd-referral');
            Route::post('store-level-one-referral', [TransactionController::class,'storeLevelOneReferral']);

            //  route for store level two data
            Route::get('/level-two-opd-ipd-referral', [TransactionController::class, 'levelTwoOpdIpdReferral'])->name('/level-two-opd-ipd-referral');
            Route::post('store-level-two-referral', [TransactionController::class,'storeLevelTwoReferral']);

             //  route for store level one data
            Route::get('/level-three-opd-ipd-referral', [TransactionController::class, 'levelThreeOpdIpdReferral'])->name('/level-three-opd-ipd-referral');
            Route::post('store-level-three-referral', [TransactionController::class,'storeLevelThreeReferral']);

            //  route for store level one data
            Route::get('/final-submit-referral', [TransactionController::class, 'levelFourOpdIpdReferral'])->name('/final-submit-referral');
            Route::post('store-final-submit-referral', [TransactionController::class,'storeLevelFourReferral']);

            Route::get('/ot-incentive', [TransactionController::class, 'ot_incentive'])->name('/ot-incentive');
            Route::post('/ot-incentive', [TransactionController::class, 'ot_incentive'])->name('/ot-incentive');
        }); 
        ##########  prefix route for ot reports
        Route::group(['prefix'=>'reports/'],function (){
             //  route for level one report
            Route::get('level-one-opd-ipd-report', [ReportsController::class, 'levelOneOpdIpdReport'])->name('Level One Opd Ipd Report');
            Route::post('level-one-opd-ipd-report', [ReportsController::class,'levelOneOpdIpdReport']);
            //  route for level Two report
            Route::get('level-two-opd-ipd-report', [ReportsController::class, 'levelTwoOpdIpdReport'])->name('Level Two Opd Ipd Report');
            Route::post('level-two-opd-ipd-report', [ReportsController::class,'levelTwoOpdIpdReport']);
            //  route for level Three report
            Route::get('level-three-opd-ipd-report', [ReportsController::class, 'levelThreeOpdIpdReport'])->name('Level Three Opd Ipd Report');
            Route::post('level-three-opd-ipd-report', [ReportsController::class,'levelThreeOpdIpdReport']);
            //  route for level Four report
            Route::get('level-four-opd-ipd-report', [ReportsController::class, 'levelFourOpdIpdReport'])->name('Level Four Opd Ipd Report');
            Route::post('level-four-opd-ipd-report', [ReportsController::class,'levelFourOpdIpdReport']);

            //  doctor summary report
            Route::get('doctor-summary', [ReportsController::class, 'doctor_summary'])->name('Doctor Summary Report');
            Route::post('doctor-summary', [ReportsController::class,'doctor_summary']);

            //  por summary report
            Route::get('pro-summary', [ReportsController::class, 'pro_summary'])->name('Pro Summary Report');
            Route::post('pro-summary', [ReportsController::class,'pro_summary']);

            Route::get('/referral-report', [ReportsController::class, 'referralMemebrs'])->name('referral-report');
            
            Route::get('/referral-{type}-report', [ReportsController::class, 'referralMemebrs'])->name('referral-account-report');

            Route::get('/pro-member-report', [ReportsController::class, 'proMemebrs'])->name('pro-member-report');
            
        });     
    });   
});

