<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Account\MasterController;
use App\Http\Controllers\Account\TransactonController;
use App\Http\Controllers\Account\ReportController;


Route::group(['middleware' => 'auth'], function () {
    Route::group(['prefix'=>'account'],function (){

        Route::group(['prefix'=>'master/'], function(){
            Route::get('manage-expense-head',[MasterController::class, 'manage_expense_head'])->name('Manage Expense Head');
            Route::post('store-manage-expense-head',[MasterController::class, 'store_manage_expense_head'])->name('Manage Expense Head');
            Route::get('{id}/edit-expense-head/{time_stmp}',[MasterController::class, 'update_expense_head'])->name('Manage Expense Head');
            Route::post('{id}/update-expense-head/{time_stmp}',[MasterController::class, 'update_expense_head'])->name('Manage Expense Head');
            Route::get('{id}/delete-expense-head/{time_stmp}',[MasterController::class, 'delete_expense_head'])->name('Manage Expense Head');
        });
        Route::group(['prefix'=>'transaction'],function (){
            Route::get('/referral-doctor-payment', [TransactonController::class, 'referralDoctorPayment'])->name('/referral-doctor-payment');   
            Route::post('/referral-doctor-payment', [TransactonController::class, 'referralDoctorPayment'])->name('/referral-doctor-payment');
            Route::post('/store-referral-doctor-payment', [TransactonController::class, 'store_referral_doctor_payment'])->name('/store-referral-doctor-payment');
            Route::get('/{time_stamp}/referral-doctor-payment-invoice/{billno}', [TransactonController::class, 'referralDoctorPaymentInvoice'])->name('Referral Doctor Payment Invoice');   

            Route::get('/{type}-counter-verify', [TransactonController::class, 'counter_verify'])->name('{Type} Counter Verify');   
            Route::get('/{type}/{id}/counter-verify/{timestmp}', [TransactonController::class, 'counter_verify']);   
            Route::post('/store-{type}/{id}/counter-verify/{timestmp}', [TransactonController::class, 'store_counter_verify']);   
            Route::get('{uid}/account-incentive-voucher', [TransactonController::class, 'account_incentive_voucher'])->name('Account Incentive Voucher'); 
            Route::get('{uid}/account-incentive-voucher/{time_stamp}', [TransactonController::class, 'account_incentive_voucher'])->name('Account Incentive Voucher'); 


            Route::get('/payment-cancellation', [TransactonController::class, 'payment_cancellation'])->name('Payment Cancellation');   
            Route::post('/payment-cancellation', [TransactonController::class, 'payment_cancellation'])->name('Payment Cancellation');  
            
            Route::get('/incentive-payments', [TransactonController::class, 'incentive_payments'])->name('incentive-payment'); 
            Route::get('{uid}/incentive-payment/{time_stamps}', [TransactonController::class, 'incentive_payments'])->name('incentive-payment');  
            Route::post('{uid}/store-incentive-payment/{time_stamp}', [TransactonController::class, 'store_incentive_payment'])->name('incentive-payment'); 

            Route::get('/get-orders-by-doctor-id', [TransactonController::class, 'get_orders_by_doctor_id'])->name('/get-orders-by-doctor-id');  

            // Route::get('/incentive-doctor-payment', [TransactonController::class, 'incentive_doctor_payment'])->name('incentive-doctor-payment'); 
            // Route::get('{uid}/incentive-doctor-payment/{time_stamps}', [TransactonController::class, 'incentive_doctor_payment'])->name('incentive-doctor-payment');  
            // Route::post('{uid}/store-incentive-doctor-payment/{time_stamp}', [TransactonController::class, 'store_incentive_doctor_payment'])->name('incentive-doctor-payment'); 

            // Route::get('{uid}/account-incentive-doctor-payment-invoice/{id}', [TransactonController::class, 'account_incentive_doctor_payment_invoice'])->name('account-incentive-doctor-payment-invoice'); 
            Route::get('/incentive-doctor-payment', [TransactonController::class, 'incentive_doctor_payment'])->name('incentive-doctor-payment'); 
            Route::get('{uid}/incentive-doctor-payment/{time_stamps}', [TransactonController::class, 'incentive_doctor_payment'])->name('incentive-doctor-payment');  
            Route::post('{uid}/incentive-doctor-payment/{time_stamps}', [TransactonController::class, 'incentive_doctor_payment'])->name('incentive-doctor-payment');  
            Route::post('{uid}/store-incentive-doctor-payment/{time_stamp}', [TransactonController::class, 'store_incentive_doctor_payment'])->name('incentive-doctor-payment'); 

            Route::get('{uid}/account-incentive-doctor-payment-invoice/{id}', [TransactonController::class, 'account_incentive_doctor_payment_invoice'])->name('account-incentive-doctor-payment-invoice'); 
        }); 
        Route::group(['prefix'=>'reports'],function (){
            ##########  route for daily hospital report
            Route::get('/daily-hospital-report', [ReportController::class, 'daily_hospital_report'])->name('Daily Hospital Report');
            Route::post('/daily-hospital-report', [ReportController::class, 'daily_hospital_report'])->name('Daily Hospital Report');

            ##########  route for hopsital day book report
            Route::get('/hospital-day-book-report', [ReportController::class, 'hospital_day_book_report'])->name('Day Book Report');
            Route::post('/hospital-day-book-report', [ReportController::class, 'hospital_day_book_report'])->name('Day Book Report');
            ##########  route for hopsital day book report
            Route::get('/referral-doctor-payment-report', [ReportController::class, 'referral_doctor_payment_report'])->name('Referral Doctor Payment Report');
            Route::post('/referral-doctor-payment-report', [ReportController::class, 'referral_doctor_payment_report'])->name('Referral Doctor Payment Report');
             ##########  route for pharmacy day book report
             Route::get('/pharmacy-day-book-report', [ReportController::class, 'pharmacy_day_book_report'])->name('Day Book Report');
             Route::post('/pharmacy-day-book-report', [ReportController::class, 'pharmacy_day_book_report'])->name('Day Book Report');
            Route::group(['prefix'=>'daily-statment'],function (){
                Route::get('/{type}-account-statment', [ReportController::class, 'daily_account_statment'])->name('/{type}-account-statment');
                Route::post('/{type}-account-statment', [ReportController::class, 'daily_account_statment'])->name('/{type}-account-statment');
            }); 
            Route::group(['prefix'=>'counter-verify-rpt'],function (){
                Route::get('/{type}-counter-verify', [ReportController::class, 'counter_verify'])->name('/{type}-counter-verify');
                Route::post('/{type}-counter-verify', [ReportController::class, 'counter_verify'])->name('/{type}-counter-verify');
            }); 
            Route::group(['prefix'=>'cumulative-monthly-expense'],function (){
                Route::get('/{type}-monthly-expense', [ReportController::class, 'monthly_expense_heads'])->name('/{type}-counter-verify');
                Route::post('/{type}-monthly-expense', [ReportController::class, 'monthly_expense_heads'])->name('/{type}-counter-verify');
            });
            
            Route::get('/payment-cancellation-report', [ReportController::class, 'payment_cancellation_report'])->name('Payment Cancellation Report');
            Route::post('/payment-cancellation-report', [ReportController::class, 'payment_cancellation_report'])->name('Payment Cancellation Report');

            Route::get('/incentive-doctor-payment', [ReportController::class, 'incentiveDoctorPayment'])->name('Payment Cancellation Report');
            Route::post('/incentive-doctor-payment', [ReportController::class, 'incentiveDoctorPayment'])->name('Payment Cancellation Report');

            Route::get('/bank-transfer-report', [ReportController::class, 'bankTransferReport'])->name('bankTransferReport');
            Route::post('/bank-transfer-report', [ReportController::class, 'bankTransferReport'])->name('bankTransferReport');

            
        });   
    });   
});

