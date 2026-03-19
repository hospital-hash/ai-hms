<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExcelImportController;
Route::group(['middleware' => 'auth'], function () {
    ########################################################################
    ###############   route for pharmacy bulk insert data  #################
    ########################################################################
    #####   insert data in pharmacy stock
    // Route::get('pharmacy-purchase-bulk-upload', [ExcelImportController::class, 'pharmacy_purchase_bulk_upload']);
    #####   insert data in pharmacy intra store stock
    // Route::get('pharmacy-intra-store-bulk-upload', [ExcelImportController::class, 'pharmacy_intra_store_bulk_upload']);
    ########################################################################
    ###############   route for hr payrole bulk insert data  ###############
    ########################################################################
    // Route::get('member_bulk_upload',[ExcelImportController::class,'member_bulk_upload']);
    // Route::get('get_pharmacy_current_stock',[ExcelImportController::class,'get_pharmacy_current_stock']);

    // Route::get('ipd_soc_discount_ward_company_wise',[ExcelImportController::class,'ipd_soc_discount_ward_company_wise']);

    // Route::get('manage_ph_grn_batches_expiry',[ExcelImportController::class,'manage_ph_grn_batches_expiry']);
    
    
});

