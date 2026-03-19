<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Reports\MRD\WardRegisterController;
use App\Http\Controllers\Reports\MRD\EntOpdRegisterController;


Route::group(['middleware' => 'auth'], function () {
    Route::group(['prefix'=>'department-reports'],function (){
        Route::group(['prefix'=>'mrd'], function(){
            Route::group(['prefix'=>'ward-register'], function (){
                Route::get('/ward-admission', [WardRegisterController::class, 'ward_admission']);
                Route::post('/ward-admission', [WardRegisterController::class, 'ward_admission']);

                Route::get('/ward-discharge', [WardRegisterController::class, 'ward_discharge']);
                Route::post('/ward-discharge', [WardRegisterController::class, 'ward_discharge']);

                Route::get('/diet-admission', [WardRegisterController::class, 'ward_discharge']);
                Route::post('/diet-admission', [WardRegisterController::class, 'ward_discharge']);

                Route::get('/linen-register', [WardRegisterController::class, 'ward_discharge']);
                Route::post('/linen-register', [WardRegisterController::class, 'ward_discharge']);

                Route::get('/cssd-register', [WardRegisterController::class, 'ward_discharge']);
                Route::post('/cssd-register', [WardRegisterController::class, 'ward_discharge']);

                Route::get('/pharmacy-register', [WardRegisterController::class, 'pharmacy_register']);
                Route::post('/pharmacy-register', [WardRegisterController::class, 'pharmacy_register']);

                Route::get('/treatment-register', [WardRegisterController::class, 'ward_discharge']);
                Route::post('/treatment-register', [WardRegisterController::class, 'ward_discharge']);

                Route::get('/Indent-Book', [WardRegisterController::class, 'ward_discharge']);
                Route::post('/Indent-Book', [WardRegisterController::class, 'ward_discharge']);

                Route::get('/consumable-register', [WardRegisterController::class, 'ward_discharge']);
                Route::post('/consumable-register', [WardRegisterController::class, 'ward_discharge']);

                Route::get('/non-consumable-register', [WardRegisterController::class, 'ward_discharge']);
                Route::post('/non-consumable-register', [WardRegisterController::class, 'ward_discharge']);

                Route::get('/transfer-register', [WardRegisterController::class, 'transfer_register']);
                Route::post('/transfer-register', [WardRegisterController::class, 'transfer_register']);

                Route::get('/patient-wise-service', [WardRegisterController::class, 'patient_wise_service']);
                Route::post('/patient-wise-service', [WardRegisterController::class, 'patient_wise_service']);

                Route::get('ot-register', [WardRegisterController::class, 'ot_register']);
                Route::post('ot-register', [WardRegisterController::class, 'ot_register']);

                Route::get('birth-summary-report', [WardRegisterController::class, 'birth_summary_report']);
                Route::post('birth-summary-report', [WardRegisterController::class, 'birth_summary_report']);
                
            });

            Route::group(['prefix'=>'ent-opd-register/'], function (){
                Route::get('opd-register', [EntOpdRegisterController::class, 'opd_register']);
                Route::post('opd-register', [EntOpdRegisterController::class, 'opd_register']);

                Route::get('histo-cyto-register', [EntOpdRegisterController::class, 'histo_cyto_register']);
                Route::post('histo-cyto-register', [EntOpdRegisterController::class, 'histo_cyto_register']);

                Route::get('oncology-clinic', [EntOpdRegisterController::class, 'oncology_clinic']);
                Route::post('oncology-clinic', [EntOpdRegisterController::class, 'oncology_clinic']);

                Route::get('Speech-language-therapy', [EntOpdRegisterController::class, 'Speech_language_therapy']);
                Route::post('Speech-language-therapy', [EntOpdRegisterController::class, 'Speech_language_therapy']);

                Route::get('bera-register', [EntOpdRegisterController::class, 'audiometry_register']);
                Route::post('bera-register', [EntOpdRegisterController::class, 'audiometry_register']);

                Route::get('audiometry-register', [EntOpdRegisterController::class, 'audiometry_register']);
                Route::post('audiometry-register', [EntOpdRegisterController::class, 'audiometry_register']);
                

                
            });
        });
    });   
});

