<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\OPD\PatientController;
use App\Http\Controllers\API\IPD\ReportController;
use App\Http\Controllers\API\ApiUserAuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::get('/api-test', function () {
   echo "this is hello api test";
});
// Route::get('patient-list',[PatientController::class, 'patient_list']);
// Route::get('opd-consultation-list',[PatientController::class, 'opd_consultation']);
// Route::get('current-ipd-list',[ReportController::class, 'current_ipd']);
// Route::get('ipd-discharge-list',[ReportController::class, 'ipd_discharge']);
// Route::get('test-sanctum-api-get',[ReportController::class, 'test_api']);
// Route::post('test-sanctum-api-post',[ReportController::class, 'test_api']);
// Route::get('test-api',[ReportController::class, 'test_api'])->middleware(['auth:sanctum']);

// Route::middleware('auth:api')->get('/user', function (Request $request) {
//     return $request->user();
// });

// Route::middleware(['auth:sanctum'])->group(function () {
//     // Route::get('test-sanctum-api',[ReportController::class, 'test_api']);
// });


// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::get('patient-information-with-module',[ReportController::class, 'patient_information_with_module']);
################################################################################################
##########################  route for apiUserAuthController ####################################
################################################################################################
Route::post('nmc-dashboard',[ApiUserAuthController::class, 'login']);

Route::get('patient-information-with-module',[ReportController::class, 'patient_information_with_module'])->middleware(['auth:sanctum']);
Route::get('patient-information-with-module-for-testing',[ReportController::class, 'patient_information_with_module_for_testing']);

