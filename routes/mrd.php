<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MRD\Transaction\Admission;
use App\Http\Controllers\MRD\MasterController;
use App\Http\Controllers\MRD\Transaction\Discharge;
use App\Http\Controllers\MRD\ReportController;
use App\Http\Controllers\MRD\NursingMasterController;

Route::group(['middleware' => 'auth'], function () {
    Route::group(['prefix'=>'mrd'],function (){
        Route::post('/store-chief-complain', [Discharge::class, 'store_chief_complain']);
        Route::post('/store-present-complain', [Discharge::class, 'store_present_complain']);
        Route::post('/store-medical-history', [Discharge::class, 'store_medical_history']);
        Route::post('/store-surgical-history', [Discharge::class, 'store_surgical_history']);
        Route::post('/store-family-history', [Discharge::class, 'store_family_history']);
        Route::post('/store-local-examination', [Discharge::class, 'store_local_examination']);
        Route::post('/store_treatment_given', [Discharge::class, 'store_treatment_given']);
        Route::post('/store_advice_discharge', [Discharge::class, 'store_advice_discharge']);
        Route::post('/store_drug_advice', [Discharge::class, 'store_drug_advice']);
            Route::group(['prefix'=>'master/'],function (){
                Route::post('/store-diagnosis-type', [MasterController::class, 'storeDiagnosisType'])->name('/store-diagnosis-type'); 

                Route::get('/diagnosis-icd-master', [MasterController::class, 'finalDiagnostic'])->name('/flnal-diagnostic'); 
                Route::post('/store-flnal-diagnostic', [MasterController::class, 'storeFinalDiagnostic'])->name('/store-flnal-diagnostic'); 
                Route::get('/edit-flnal-diagnostic/{id}', [MasterController::class, 'UpdatefinalDiagnostic'])->name('/edit-flnal-diagnostic/{id}');
                Route::post('/update-flnal-diagnostic/{id}', [MasterController::class, 'UpdatefinalDiagnostic'])->name('/update-flnal-diagnostic/{id}'); 
                Route::get('/delete-flnal-diagnostic/{id}', [MasterController::class, 'deleteFinalDiagnostic'])->name('/delete-flnal-diagnostic/{id}');

                Route::group(['prefix'=>'nursing'],function (){
                    Route::get('/sub-ward-wise-right', [NursingMasterController::class, 'subWardWiseRight'])->name('/sub-ward-wise-right'); 
                    Route::get('/ipd-sub-wards', [NursingMasterController::class, 'ipdSubWards'])->name('/ipd-sub-wards'); 
                    Route::post('/store-sub-ward-wise-right', [NursingMasterController::class, 'storeSubWardWiseRight'])->name('/store-sub-ward-wise-right'); 
                });  
            }); 
        Route::group(['prefix'=>'transaction'],function (){
            Route::group(['prefix'=>'admission'],function (){
                
                Route::get('/admission-checklist', [Admission::class, 'admission_checklist'])->name('/admission-checklist');

                Route::get('/admission-progress-checklist', [Admission::class, 'admission_progress_checklist'])->name('/admission-progress-checklist');

                Route::get('/mrd-checklist', [Admission::class, 'mrd_checklist'])->name('/mrd-checklist');

                Route::get('/nursing-admission-assessment', [Admission::class, 'nursing_admission_assessment'])->name('/nursing-admission-assessment');

                Route::get('/initial-assessment-sheet', [Admission::class, 'initial_assessment_sheet'])->name('/initial-assessment-sheet');
                Route::get('/nursing-care', [Admission::class, 'nursing_care'])->name('/nursing-care');
                Route::get('/nursing-care/{apptNo}', [Admission::class, 'nursing_care'])->name('/nursing-care');
                Route::post('/nursing-care/{apptNo}', [Admission::class, 'nursing_care'])->name('/nursing-care');

                Route::get('/store-nursing-care-session', [Admission::class, 'store_nursing_care_session'])->name('/store-nursing-care-session');

                Route::get('/{uuid}/nursing-care-invoice', [Admission::class, 'nursing_care_invoice'])->name('/{uuid}/nursing-care-invoice');

                Route::get('/nursing-patients', [Admission::class, 'nursingPatients'])->name('/nursing-patients');
                
                Route::get('/nursing-patients/{type}', [Admission::class, 'nursingPatients'])->name('/nursing-patients/{type}');

                Route::get('/nursing-patient-return', [Admission::class, 'nursing_patient_return'])->name('/nursing-care-return');
                Route::get('/nursing-patient-return/{apptNo}', [Admission::class, 'nursing_patient_return'])->name('/nursing-care-return/{apptNo}');
                // Route::get('/nursing-care/{apptNo}', [Admission::class, 'nursing_care'])->name('/nursing-care');
            }); 
            Route::group(['prefix'=>'discharge'],function (){
                ##########  route for discharge process
                Route::get('/discharge-process', [Discharge::class, 'discharge_process'])->name('/discharge-process');
                ##########  rotue for discharge summary
                Route::get('/discharge-summary', [Discharge::class, 'discharge_summary'])->name('/discharge-summary');
                Route::get('/opd_patient_by_department_id', [Discharge::class, 'opd_patient_by_department_id'])->name('/opd_patient_by_department_id');
                Route::get('/ipd_patient_by_sub_ward_id', [Discharge::class, 'ipd_patient_by_sub_ward_id'])->name('/ipd_patient_by_sub_ward_id');
                Route::get('{id}/get_patient_detail_for_mrd/{type}', [Discharge::class, 'get_patient_detail_for_mrd'])->name('/{id}/get_patient_detail_for_mrd/{type}');
                Route::post('store_baby_info', [Discharge::class, 'store_baby_info'])->name('/store_baby_info');
                Route::post('remove_baby_info', [Discharge::class, 'remove_baby_info'])->name('/remove_baby_info');
                Route::post('store-drug-advice', [Discharge::class, 'store_drug_advice'])->name('/store-drug-advice');
                Route::post('remove_drug_advice', [Discharge::class, 'remove_drug_advice'])->name('/remove_drug_advice');
                Route::post('save-discharge-summary', [Discharge::class, 'save_discharge_summary'])->name('/save-discharge-summary');
                Route::get('/{id}/discharge-summary-print/{timestamp}', [Discharge::class, 'discharge_summary_print'])->name('/{id}/discharge-summary-print/{timestamp}');
                Route::get('/{id}/final-submit/{timestamp}', [Discharge::class, 'final_submit'])->name('/{id}/final-submit/{timestamp}');
                ##########  route for baby discharge summary
                Route::get('/baby-discharge-summary', [Discharge::class, 'baby_discharge_summary'])->name('/baby-discharge-summary');
                

            }); 
        }); 
        Route::group(['prefix'=>'reports'],function (){
            Route::group(['prefix'=>'admission'], function(){
                Route::get('/nursing-care-vital', [ReportController::class, 'nursing_care_vital'])->name('/nursing-care-vital');
                Route::post('/nursing-care-vital', [ReportController::class, 'nursing_care_vital'])->name('/nursing-care-vital');

                Route::get('/nursing-care-pharmacy', [ReportController::class, 'nursing_care_pharmacy'])->name('/nursing-care-pharmacy');
                Route::post('/nursing-care-pharmacy', [ReportController::class, 'nursing_care_pharmacy'])->name('/nursing-care-pharmacy');

                Route::get('/nursing-care-issue-to-patient', [ReportController::class, 'nursing_care_issue_to_patient'])->name('/nursing-care-issue-to-patient');
                Route::post('/nursing-care-issue-to-patient', [ReportController::class, 'nursing_care_issue_to_patient'])->name('/nursing-care-issue-to-patient');

                Route::get('/nursing-care-issue-to-patient/{type}', [ReportController::class, 'nursing_care_issue_to_patient'])->name('/nursing-care-issue-to-patient');
                Route::post('/nursing-care-issue-to-patient/{type}', [ReportController::class, 'nursing_care_issue_to_patient'])->name('/nursing-care-issue-to-patient');

                Route::get('/ph-issue-to-nursing', [ReportController::class, 'ph_issue_to_nursing'])->name('/ph-issue-to-nursing');
                Route::post('/ph-issue-to-nursing', [ReportController::class, 'ph_issue_to_nursing'])->name('/ph-issue-to-nursing');
            });
            Route::get('/icd-code-report', [ReportController::class, 'icd_code_report'])->name('/icd-code-report');
            Route::post('/icd-code-report', [ReportController::class, 'icd_code_report'])->name('/icd-code-report');

            Route::get('/birth-report', [ReportController::class, 'birth_report'])->name('/birth-report');
            Route::post('/birth-report', [ReportController::class, 'birth_report'])->name('/birth-report');

            Route::get('/death-report', [ReportController::class, 'death_report'])->name('/death-report');
            Route::post('/death-report', [ReportController::class, 'death_report'])->name('/death-report');

            Route::get('/nursing-care', [ReportController::class, 'nursing_care'])->name('/nursing-care');
            Route::post('/nursing-care', [ReportController::class, 'nursing_care'])->name('/nursing-care');
        });
       
              
    });   
});

Route::get('/patient-summary/{uuid_url}', [Discharge::class, 'patient_summary']);