<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GlobalController;

Route::group(['middleware' => 'auth'], function () {
    Route::get('/get_ipid_patient_on_key_up', [GlobalController::class, 'get_ipid_patient_on_key_up']);
});

