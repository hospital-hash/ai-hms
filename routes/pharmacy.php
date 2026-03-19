<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Pharmacy\IntraStoreController;
use App\Http\Controllers\Pharmacy\SaleReportController;
use App\Http\Controllers\Pharmacy\IntraStoreReportController;
use App\Http\Controllers\Pharmacy\PurchaseReportController;
use App\Http\Controllers\Pharmacy\GeneralReportController;
use App\Http\Controllers\Pharmacy\SaleController;
use App\Http\Controllers\Pharmacy\TransactionController;
use App\Http\Controllers\Pharmacy\MasterPharmacyController;
use App\Http\Controllers\HospitalController;


##########  testing route
Route::get('/rotue-for-insert-data', [App\Http\Controllers\CustomController::class, 'insert_data'])->middleware(['auth'])->name('/rotue-for-insert-data');
##########################################################################################
########################## route for pharmacy master ###########################
########################################################################################## 
##########  route for ph item type master
Route::get('/pharmacy/item-type-master', [App\Http\Controllers\Pharmacy\AdminController::class, 'item_type_master'])->middleware(['auth'])->name('/pharmacy/item-type-master');
Route::post('/pharmacy/store-item-type-master', [App\Http\Controllers\Pharmacy\AdminController::class, 'store_item_type_master'])->middleware(['auth'])->name('/pharmacy/store-item-type-master');
Route::post('/pharmacy/item-type-master-status', [App\Http\Controllers\Pharmacy\AdminController::class, 'item_type_master_status'])->middleware(['auth'])->name('/pharmacy/item-type-master-status');
Route::get('/pharmacy/update-item-type-master/{id}', [App\Http\Controllers\Pharmacy\AdminController::class, 'update_item_type_master'])->middleware(['auth'])->name('/pharmacy/update-item-type-master/{id}');
Route::post('/pharmacy/update-item-type-master/{id}', [App\Http\Controllers\Pharmacy\AdminController::class, 'update_item_type_master'])->middleware(['auth'])->name('/pharmacy/update-item-type-master/{id}');
Route::post('/pharmacy/delete-item-type-master', [App\Http\Controllers\Pharmacy\AdminController::class, 'item_type_master_delete'])->middleware(['auth'])->name('/pharmacy/delete-item-type-master');
##########  route for ph unit master
Route::get('/pharmacy/unit-master', [App\Http\Controllers\Pharmacy\AdminController::class, 'unit_master'])->middleware(['auth'])->name('/pharmacy/unit-master');
Route::post('/pharmacy/store-unit-master', [App\Http\Controllers\Pharmacy\AdminController::class, 'store_unit_master'])->middleware(['auth'])->name('/pharmacy/store-unit-master');
Route::post('/pharmacy/unit-master-status', [App\Http\Controllers\Pharmacy\AdminController::class, 'unit_master_status'])->middleware(['auth'])->name('/pharmacy/unit-master-status');
Route::post('/pharmacy/unit-master-status', [App\Http\Controllers\Pharmacy\AdminController::class, 'unit_master_status'])->middleware(['auth'])->name('/pharmacy/unit-master-status');
Route::get('/pharmacy/update-unit-master/{id}', [App\Http\Controllers\Pharmacy\AdminController::class, 'update_unit_master'])->middleware(['auth'])->name('/pharmacy/update-unit-master/{id}');
Route::post('/pharmacy/update-unit-master/{id}', [App\Http\Controllers\Pharmacy\AdminController::class, 'update_unit_master'])->middleware(['auth'])->name('/pharmacy/update-unit-master/{id}');
Route::post('/pharmacy/delete-unit-master', [App\Http\Controllers\Pharmacy\AdminController::class, 'delete_unit_master'])->middleware(['auth'])->name('/pharmacy/delete-unit-master');
##########  route for company master
Route::get('/pharmacy/company-master', [App\Http\Controllers\Pharmacy\AdminController::class, 'company_master'])->middleware(['auth'])->name('/pharmacy/company-master');
Route::post('/pharmacy/store-company-master', [App\Http\Controllers\Pharmacy\AdminController::class, 'store_company_master'])->middleware(['auth'])->name('/pharmacy/store-company-master');
Route::post('/pharmacy/company-master-status', [App\Http\Controllers\Pharmacy\AdminController::class, 'company_master_status'])->middleware(['auth'])->name('/pharmacy/company-master-status');
Route::get('/pharmacy/company-master-update/{id}', [App\Http\Controllers\Pharmacy\AdminController::class, 'company_master_update'])->middleware(['auth'])->name('/pharmacy/company-master-update/{id}');
Route::post('/pharmacy/company-master-update/{id}', [App\Http\Controllers\Pharmacy\AdminController::class, 'company_master_update'])->middleware(['auth'])->name('/pharmacy/company-master-update/{id}');
Route::post('/pharmacy/company-master-delete', [App\Http\Controllers\Pharmacy\AdminController::class, 'company_master_delete'])->middleware(['auth'])->name('/pharmacy/company-master-delete');
##########  route for ph unit master
Route::get('/pharmacy/item-master', [App\Http\Controllers\Pharmacy\AdminController::class, 'item_master'])->middleware(['auth'])->name('/pharmacy/item-master');
Route::get('/pharmacy/item-list', [App\Http\Controllers\Pharmacy\AdminController::class, 'item_list'])->middleware(['auth'])->name('/pharmacy/item-list');
Route::get('/pharmacy/get_item_by_name', [App\Http\Controllers\Pharmacy\AdminController::class, 'get_item_by_name'])->middleware(['auth'])->name('/pharmacy/get_item_by_name');
Route::get('/pharmacy/get_generic_session_data', [App\Http\Controllers\Pharmacy\AdminController::class, 'get_generic_session_data'])->middleware(['auth'])->name('/pharmacy/get_generic_session_data');
Route::get('/pharmacy/show_generic_session_cart', [App\Http\Controllers\Pharmacy\AdminController::class, 'show_generic_session_cart'])->middleware(['auth'])->name('/pharmacy/show_generic_session_cart');
Route::get('/pharmacy/remove_generic_cart', [App\Http\Controllers\Pharmacy\AdminController::class, 'remove_generic_cart'])->middleware(['auth'])->name('/pharmacy/remove_generic_cart');
Route::post('/pharmacy/store-generic-master', [App\Http\Controllers\Pharmacy\AdminController::class, 'store_generic_master'])->middleware(['auth'])->name('/pharmacy/store-generic-master');
Route::post('/pharmacy/store-package-master', [App\Http\Controllers\Pharmacy\AdminController::class, 'store_package_master'])->middleware(['auth'])->name('/pharmacy/store-package-master');
Route::post('/pharmacy/store-category-master', [App\Http\Controllers\Pharmacy\AdminController::class, 'store_category_master'])->middleware(['auth'])->name('/pharmacy/store-category-master');
Route::post('/pharmacy/store-schedule-drung', [App\Http\Controllers\Pharmacy\AdminController::class, 'store_schedule_drung'])->middleware(['auth'])->name('/pharmacy/store-schedule-drung');
Route::post('/pharmacy/store-ven', [App\Http\Controllers\Pharmacy\AdminController::class, 'store_ven'])->middleware(['auth'])->name('/pharmacy/store-ven');
Route::post('/pharmacy/store-drug-type', [App\Http\Controllers\Pharmacy\AdminController::class, 'store_drug_type'])->middleware(['auth'])->name('/pharmacy/store-drug-type');
Route::post('/pharmacy/store-item-master', [App\Http\Controllers\Pharmacy\AdminController::class, 'store_item_master'])->middleware(['auth'])->name('/pharmacy/store-item-master');
Route::get('/pharmacy/update-item-master/{id}', [App\Http\Controllers\Pharmacy\AdminController::class, 'update_item_master'])->middleware(['auth'])->name('/pharmacy/update-item-master/{id}');
Route::post('/pharmacy/update-item-master/{id}', [App\Http\Controllers\Pharmacy\AdminController::class, 'update_item_master'])->middleware(['auth'])->name('/pharmacy/update-item-master/{id}');
##########  route for ph vendor master
Route::get('/pharmacy/vendor-master', [App\Http\Controllers\Pharmacy\AdminController::class, 'vendor_master'])->middleware(['auth'])->name('/pharmacy/vendor-master');
Route::post('/pharmacy/store-vendor-master', [App\Http\Controllers\Pharmacy\AdminController::class, 'store_vendor_master'])->middleware(['auth'])->name('/pharmacy/store-vendor-master');
Route::post('/pharmacy/vendor-master-status', [App\Http\Controllers\Pharmacy\AdminController::class, 'vendor_master_status'])->middleware(['auth'])->name('/pharmacy/vendor-master-status');
Route::get('/pharmacy/vendor-master-update/{id}', [App\Http\Controllers\Pharmacy\AdminController::class, 'update_vendor_master'])->middleware(['auth'])->name('/pharmacy/vendor-master-update/{id}');
Route::post('/pharmacy/vendor-master-update/{id}', [App\Http\Controllers\Pharmacy\AdminController::class, 'update_vendor_master'])->middleware(['auth'])->name('/pharmacy/vendor-master-update/{id}');
Route::post('/pharmacy/vendor-master-delete', [App\Http\Controllers\Pharmacy\AdminController::class, 'vendor_master_delete'])->middleware(['auth'])->name('/pharmacy/vendor-master-delete');
Route::get('/pharmacy/master/manage-ph-batch', [App\Http\Controllers\Pharmacy\AdminController::class, 'manage_ph_batch'])->middleware(['auth'])->name('/pharmacy/master/manage-ph-batch');
Route::post('/pharmacy/master/ph-batch-status', [App\Http\Controllers\Pharmacy\AdminController::class, 'ph_batch_status'])->middleware(['auth'])->name('/pharmacy/master/ph-batch-status');
##########################################################################################
########################## route for pharmacy transaction master ###########################
########################################################################################## 
##########  route for direct grn purchase
Route::get('/pharmacy/transaction/purchase/direct-grn-purchase', [TransactionController::class, 'direct_grn_purchase'])->middleware(['auth'])->name('/pharmacy/transaction/purchase/direct-grn-purchase');
Route::get('/pharmacy/get_item_by_item_name', [TransactionController::class, 'get_item_by_item_name'])->middleware(['auth'])->name('/pharmacy/get_item_by_item_name');
Route::get('/pharmacy/get_sale_item_by_item_name', [App\Http\Controllers\GlobalControllerforJquery::class, 'get_sale_item_by_item_name'])->middleware(['auth'])->name('/pharmacy/get_sale_item_by_item_name');
Route::get('/pharmacy/get_item_by_item_name', [App\Http\Controllers\GlobalControllerforJquery::class, 'get_item_by_item_name'])->middleware(['auth'])->name('/pharmacy/get_item_by_item_name');
Route::get('/pharmacy/get_item_by_id', [TransactionController::class, 'get_item_by_id'])->middleware(['auth'])->name('/pharmacy/get_item_by_id');
Route::get('/pharmacy/get_batch_by_item', [App\Http\Controllers\GlobalChildControllerforJquery::class, 'get_batch_by_item'])->middleware(['auth'])->name('/pharmacy/get_batch_by_item');
Route::get('/pharmacy/show_grn_session_cart', [App\Http\Controllers\GlobalControllerforJquery::class, 'show_grn_session_cart'])->middleware(['auth'])->name('/pharmacy/show_grn_session_cart');
Route::get('/pharmacy/remove_grn_session_cart', [TransactionController::class, 'remove_grn_session_cart'])->middleware(['auth'])->name('/pharmacy/remove_grn_session_cart');
Route::get('/pharmacy/transaction/purchase/{id}/remove_grn_session_cart', [TransactionController::class, 'remove_grn_session_cart'])->middleware(['auth'])->name('/pharmacy/transaction/purchase/{id}/remove_grn_session_cart');
Route::post('/pharmacy/store_grn_purchase_cart', [TransactionController::class, 'store_grn_purchase_cart'])->middleware(['auth'])->name('/pharmacy/store_grn_purchase_cart');

Route::group(['middleware' => 'auth'], function (){
    Route::group(['prefix'=>'pharmacy'], function(){
        Route::get('/removeAlldepartmentSessionCartItem', [MasterPharmacyController::class, 'removeAlldepartmentSessionCartItem']);
        Route::group(['prefix'=>'transaction'], function(){
            Route::group(['prefix' => 'purchase'], function(){
                Route::get("edit-pharmacy-grn-session-cart-item/{id}", [TransactionController::class, "edit_pharmacy_grn_session_cart_item"])->name('Edit Pharmacy GRN Session Cart Item');
                Route::post("update-pharmacy-grn-session-cart-item/{id}", [TransactionController::class, "update_pharmacy_grn_session_cart_item"])->name('Update Session Cart Item');
            });
        });
    });
});
Route::post('/pharmacy/store_grn_purchase_cart', [TransactionController::class, 'store_grn_purchase_cart'])->middleware(['auth'])->name('/pharmacy/store_grn_purchase_cart');
Route::post('/pharmacy/save_grn_purchase_cart', [TransactionController::class, 'save_grn_purchase_cart'])->middleware(['auth'])->name('/pharmacy/save_grn_purchase_cart');
Route::get('/pharmacy/transaction/purchase/grn-purchase-detail/{receipt_id}', [TransactionController::class, 'grn_pruchase_detail'])->middleware(['auth'])->name('/pharmacy/transaction/purchase/grn-purchase-detail/{receipt_id}');
Route::get('/pharmacy/transaction/purchase/grn-purchase-print/{receipt_id}', [TransactionController::class, 'grn_pruchase_print'])->middleware(['auth'])->name('/pharmacy/transaction/purchase/grn-purchase-print/{receipt_id}');
Route::get('/pharmacy/transaction/purchase/grn-purchase-download/{receipt_id}', [TransactionController::class, 'grn_purchase_download_receipt'])->middleware(['auth'])->name('/pharmacy/transaction/purchase/grn-purchase-download/{receipt_id}');
Route::get('/pharmacy/transaction/purchase/grn-purchase-view/{receipt_id}', [TransactionController::class, 'grn_purchase_view_receipt'])->middleware(['auth'])->name('/pharmacy/transaction/purchase/grn-purchase-view/{receipt_id}');
########## route for grn return
Route::get('/pharmacy/transaction/puchase/grn-return',[TransactionController::class,'grn_return'])->middleware(['auth'])->name('/pharmacy/transaction/puchase/grn-return');
Route::get('/pharmacy/transaction/purchase/remove-grn-return-session-cart-item',[TransactionController::class,'remove_grn_return_session_cart_item'])->middleware(['auth'])->name('/pharmacy/transaction/puchase/grn-return');
Route::post('/pharmacy/transaction/puchase/grn-return',[TransactionController::class,'grn_return'])->middleware(['auth'])->name('/pharmacy/transaction/puchase/grn-return');
Route::get('/pharmacy/get_grn_return_data',[TransactionController::class,'get_grn_return_data'])->middleware(['auth'])->name('/pharmacy/get_grn_return_data');
Route::post('/pharmacy/transaction/puchase/save-grn-return',[TransactionController::class,'save_grn_return'])->middleware(['auth'])->name('/pharmacy/transaction/puchase/save-grn-return');
Route::get('/pharmacy/transaction/puchase/{id}/grn-return-invoice/{time_stmp}',[TransactionController::class,'grn_return_invoice'])->middleware(['auth'])->name('/pharmacy/transaction/puchase/grn-return');
##########################################################################################
########################## route for pharmacy sale controller ###########################
########################################################################################## 
##########  route for ph sale
Route::group(['middleware'=>'auth'], function(){
    Route::get('/pharmacy/search_with_uhid_ipid/', [HospitalController::class, 'search_with_uhid_ipid'])->name('/pharmacy/search_with_uhid_ipid/');
    Route::group(['prefix'=>'pharmacy/transaction/'], function(){
        Route::group(['prefix'=>'sale/'], function(){
            Route::get('ph-sale/', [SaleController::class, 'ph_sale'])->middleware(['auth'])->name('ph-sale/');
            Route::get('remove-all-sale-session/', [SaleController::class, 'remove_all_sale_session'])->middleware(['auth']);
            Route::get('remove-sale-session-cart/{id}', [SaleController::class, 'remove_session_cart_item'])->middleware(['auth'])->name('/remove-sale-session-cart/{id}');
            Route::get('edit-sale-session-cart-item/{id}', [SaleController::class, 'edit_session_cart_item'])->middleware(['auth'])->name('/edit-sale-session-cart-item/{id}');
            Route::post('update-sale-session-cart-item/{id}', [SaleController::class, 'edit_session_cart_item'])->middleware(['auth'])->name('/update-sale-session-cart-item/{id}');
            ########## route for pharmacy sale payment
            Route::get('pharmacy-payment', [SaleController::class, 'pharmacy_payment'])->name('Pharmacy Payments');
            Route::get('pharmacy-payment-detail/{id}', [SaleController::class, 'pharmacy_payment_detail'])->name('Pharmacy Payment Details');
            Route::post('pharmacy-payment-detail/{id}', [SaleController::class, 'pharmacy_payment_detail'])->name('Pharmacy Payment Details');
            ########## route for pharmacy bill collection
            Route::get('ph-bill-collection', [SaleController::class, 'pharmacy_bill_collection'])->name('Pharmacy Bill Collection');
            Route::post('ph-bill-collection', [SaleController::class, 'pharmacy_bill_collection'])->name('Pharmacy Bill Collection');
            Route::get('delete-ph-bill-collection/{id}', [SaleController::class, 'delete_ph_bill_collection'])->name('Delete Item Pharmacy Bill Collection');
            Route::get('{id}/final-ph-bill-collection/{timestamps}', [SaleController::class, 'final_ph_bill_collection'])->name('Final Pharmacy Bill Collection');
            Route::post('{id}/store-final-bill-collection/{timestamps}', [SaleController::class, 'store_final_ph_bill_collection'])->name('Store Final Pharmacy Bill Collection');

            Route::get('issue-to-patient/{type}', [SaleController::class, 'issue_to_patient'])->name('ph-issue-to-patient/{type}');
            Route::get('issue-to-patient/{type}/{uuid}', [SaleController::class, 'issue_to_patient'])->name('ph-issue-to-patient/{type}/{uuid}');
            Route::post('store-issue-to-patient/{type}/{uuid}', [SaleController::class, 'store_issue_to_patient'])->name('store-issue-to-patient/{type}/{uuid}');

            Route::post('/session-store-issue-to-patient', [SaleController::class, 'session_store_issue_to_patient'])->name('/session-store-issue-to-patient');
            Route::get('/{uuid}/remove-nursing-session-cart-item', [SaleController::class, 'remove_nursing_session_cart_item'])->name('/{uuid}/remove-nursing-session-cart-item');
            Route::get('/{uuid}/ph-issue-to-nursing-sticker', [SaleController::class, 'ph_issue_to_nursing_sticker'])->name('/{uuid}/ph-issue-to-nursing-sticker');

            Route::get('get-pharmacy-items-by-formula/{cartId}', [SaleController::class, 'get_pharmacy_items_by_formula'])->name('get-pharmacy-items-by-formula/{cartId}');

            Route::get('/get-batches-by-item/{itemId}', [SaleController::class, 'get_batches_by_item'])->name('/get-batches-by-item/{itemId}');
              

        });
    });
});

// Route::get('/pharmacy/transaction/sale/ph-sale/', [SaleController::class, 'ph_sale'])->middleware(['auth'])->name('/pharmacy/transaction/sale/ph-sale/');
Route::get('/sale/get_batch_quantity_by_batch_id', [SaleController::class, 'get_batch_quantity_by_batch_id'])->middleware(['auth'])->name('/sale/get_batch_quantity_by_batch_id');
Route::get('/sale/get_loose_qty_by_batch_id', [SaleController::class, 'get_loose_qty_by_batch_id'])->middleware(['auth'])->name('/sale/get_loose_qty_by_batch_id');
Route::post('/sale/store_grn_sale_cart', [SaleController::class, 'store_grn_sale_cart'])->middleware(['auth'])->name('/sale/store_grn_sale_cart');
Route::get('/sale/show_sale_session_cart', [SaleController::class, 'show_sale_session_cart'])->middleware(['auth'])->name('/sale/show_sale_session_cart');
// Route::get('/pharmacy/transaction/sale/remove-sale-session-cart/{id}', [SaleController::class, 'remove_session_cart_item'])->middleware(['auth'])->name('/pharmacy/transaction/sale/remove-sale-session-cart/{id}');
Route::post('/sale_store_pharmacy_sale', [SaleController::class, 'store_pharmacy_sale'])->middleware(['auth'])->name('/sale_store_pharmacy_sale');
Route::get('/pharmacy/transaction/sale/grn-sale-print/{receipt_id}', [SaleController::class, 'grn_sale_print'])->middleware(['auth'])->name('/pharmacy/transaction/sale/grn-sale-print/{receipt_id}');
Route::get('/pharmacy/transaction/sale/grn-sale-print/{receipt_id}/{id}', [SaleController::class, 'grn_sale_print'])->middleware(['auth'])->name('/pharmacy/transaction/sale/grn-sale-print/{receipt_id}/{id}');
Route::get('/pharmacy/transaction/sale/counter-collection', [SaleController::class, 'store_pharmacy_counter_collection'])->middleware(['auth'])->name('pharmacy/transaction/sale/counter-collection');
Route::post('/pharmacy/transaction/sale/counter-collection', [SaleController::class, 'store_pharmacy_counter_collection'])->middleware(['auth'])->name('pharmacy/transaction/sale/counter-collection');

##########  route for ph sales return
Route::get('/pharmacy/transaction/sale/search-seles-return', [SaleController::class, 'search_sales_return'])->middleware(['auth'])->name('pharmacy/transaction/sale/search-seles-return');
Route::post('/pharmacy/transaction/sale/search-seles-return', [SaleController::class, 'search_sales_return'])->middleware(['auth'])->name('pharmacy/transaction/sale/search-seles-return');
Route::get('/pharmacy/transaction/sale/seles-return', [SaleController::class, 'sales_return'])->middleware(['auth'])->name('pharmacy/transaction/sale/seles-return');
Route::post('/pharmacy/transaction/sale/seles-return', [SaleController::class, 'sales_return'])->middleware(['auth'])->name('pharmacy/transaction/sale/seles-return');
Route::post('/pharmacy/transaction/sale/store-seles-return', [SaleController::class, 'store_sales_return'])->middleware(['auth'])->name('pharmacy/transaction/sale/store-seles-return');
Route::get('/pharmacy/transaction/sale/seles-return-print/{rec_no}/{id}', [SaleController::class, 'sale_retrurn_print'])->middleware(['auth'])->name('pharmacy/transaction/sale/seles-return-print/{rec_no}/{id}');
##########################################################################################
########################## route for intra store controller  ###########################
########################################################################################## 
Route::group(['middleware' => 'auth'], function () {
    ##########  ajax route goes here    ##########  
    Route::get('pharmacy/transaction/intra-store/get_issue_request_by_store_id', [IntraStoreController::class, 'get_issue_request_by_store_id'])->name('/pharmacy/transaction/intra-store/get_issue_request_by_store_id');
    Route::get('pharmacy/transaction/get_ipd_admission_result', [App\Http\Controllers\IPD\IPDController::class, 'get_ipd_admission_result'])->name('/pharmacy/transaction/get_ipd_admission_result');
    Route::get('pharmacy/transaction/get_ipd_admission_row_by_ipid', [App\Http\Controllers\IPD\IPDController::class, 'get_ipd_admission_row_by_ipid'])->name('/pharmacy/transaction/get_ipd_admission_row_by_ipid');
    Route::get('pharmacy/transaction/get_intra_store_item_by_item_name', [IntraStoreController::class, 'get_intra_store_item_by_item_name'])->name('/pharmacy/transaction/get_intra_store_item_by_item_name');
    Route::get('pharmacy/transaction/get_intra_store_batch_item_by_item_name', [IntraStoreController::class, 'get_intra_store_batch_item_by_item_name'])->name('/pharmacy/transaction/get_intra_store_batch_item_by_item_name');
    Route::get('/store_issue_to_patient_session_data', [IntraStoreController::class, 'store_issue_to_patient_session_data'])->name('store_issue_to_patient_session_data');
    Route::get('pharmacy/transaction/remove_issue_item_from_session', [IntraStoreController::class, 'remove_issue_item_from_session'])->name('pharmacy/transaction/remove_issue_item_from_session');
    Route::get('pharmacy/transaction/get_issue_to_patient_cart_data', [IntraStoreController::class, 'get_issue_to_patient_cart_data'])->name('pharmacy/transaction/get_issue_to_patient_cart_data');
    


    Route::group(['prefix'=>'pharmacy/transaction/intra-store'],function (){
        ##########  route for intra store requisition
        Route::get('/intra-store-requisition', [IntraStoreController::class, 'intra_store_requisition'])->name('/intra-store-requisition');   
        Route::post('/store-requisition-session-cart', [IntraStoreController::class, 'store_requisition_session_cart'])->name('/store-requisition-session-cart');   
        Route::get('/{id}/remove_requisition_session_cart_item/{session_id}', [IntraStoreController::class, 'remove_requisition_session_cart_item'])->name('/{id}/remove_requisition_session_cart_item/{session_id}'); 
        Route::post('/store-intra-store-requisition', [IntraStoreController::class, 'store_intra_store_requisition'])->name('/store-intra-store-requisition');
        Route::get('/{id}/intra-store-requisition-receipt/{timestamp}', [IntraStoreController::class, 'intra_store_requisition_receipt'])->name('/{id}/intra-store-requisition-receipt/{timestamp}');    
        
        
        ##########  route for intra store approval requisition
        Route::get('/approval-requisition', [IntraStoreController::class, 'approval_requisition'])->name('/approval-requisition');
        Route::get('/{req_id}/get-request-requisition/{id}', [IntraStoreController::class, 'get_request_requisition'])->name('/{req_id}/get-request-requisition/{id}');
        Route::post('/store-approval-requisition', [IntraStoreController::class, 'store_approval_requisition'])->name('/store-approval-requisition');
        Route::get('/{id}/approval-requisition-receipt/{timestamp}', [IntraStoreController::class, 'approval_requisition_receipt'])->name('/{id}/approval-requisition-receipt/{timestamp}'); 

        ##########  route for requisition against issue
        Route::get('/request-against-issue', [IntraStoreController::class, 'request_against_issue'])->name('/request-against-issue');
        Route::get('/{req_id}/get-request-against-issue/{id}', [IntraStoreController::class, 'get_request_against_issue'])->name('/{req_id}/get-request-against-issue/{id}');
        Route::post('/store-request-issue', [IntraStoreController::class, 'store_request_issue'])->name('/store-request-issue');
        Route::get('/{id}/intra-store-request-against-receipt/{timestamp}', [IntraStoreController::class, 'request_against_receipt'])->name('/{id}/intra-store-request-against-receipt/{timestamp}'); 

        ##########  route for direct issue
        Route::get('/direct-issue', [IntraStoreController::class, 'direct_issue'])->name('/direct-issue');
        Route::post('/store-direct-issue', [IntraStoreController::class, 'store_direct_issue'])->name('/store-direct-issue');
        Route::get('/store-direct-issue-in-session-cart', [IntraStoreController::class, 'store_direct_issue_in_session_cart'])->name('/store-direct-issue-in-session-cart');
        Route::get('/edit-session-cart-item-direct-issue/{id}', [IntraStoreController::class, 'edit_session_cart_item_direct_issue'])->name('/Edit Session cart Item in Direct Issue');
        Route::post('/update-session-cart-item-direct-issue/{id}', [IntraStoreController::class, 'edit_session_cart_item_direct_issue'])->name('/Update Session cart Item in Direct Issue');
        Route::get('/remove_direct_issue_cart_item', [IntraStoreController::class, 'remove_direct_issue_cart_item'])->name('/remove_direct_issue_cart_item');

        ##########  route for intra-store-receive
        Route::get('/intra-store-receive', [IntraStoreController::class, 'intra_store_receive'])->name('intra-store-receive');
        Route::post('/store-intra-store-receive', [IntraStoreController::class, 'store_intra_store_receive'])->name('store-intra-store-receive');
        Route::get('{id}/intra-store-receive-invoice/{issue_no}', [IntraStoreController::class, 'intra_store_receive_invoice'])->name('intra-store-receive');

         ##########  route for intra-store-return
        Route::get('/intra-store-return', [IntraStoreController::class, 'intra_store_return'])->name('intra-store-return');
        Route::post('/store-return-from-department-session-cart', [IntraStoreController::class, 'storeReturnFromDepartmentSessionCart'])->name('store-return-from-department-session-cart');
        Route::post('/store-intra-store-return', [IntraStoreController::class, 'store_intra_store_return'])->name('store-intra-store-return');
        Route::get('{id}/intra-store-return-invoice/{requestNo}', [IntraStoreController::class, 'intra_store_return_invoice'])->name('intra-store-return-invoice');

        Route::get('/intra-store-return-report', [IntraStoreController::class, 'intra_store_return_report'])->name('intra-store-return-report');
        Route::post('/intra-store-return-report', [IntraStoreController::class, 'intra_store_return_report'])->name('intra-store-return-report');

        ##########  route for intra store pharmacy receive
        Route::get('/pharmacy-receive', [IntraStoreController::class, 'pharmacy_receive'])->name('pharmacy-receive');
        Route::get('{id}/pharmacy-receive/{requestNo}', [IntraStoreController::class, 'pharmacy_receive'])->name('{id}/pharmacy-receive/{requestNo}');
        Route::post('{id}/store-pharmacy-receive/{requestNo}', [IntraStoreController::class, 'store_pharmacy_receive'])->name('{id}/store-pharmacy-receive/{requestNo}');
        Route::get('{request_no}/pharmacy-receive-invoice/{timestamp}', [IntraStoreController::class, 'pharmacy_receive_invoice'])->name('{request_no}/pharmacy-receive-invoice/{timestamp}');

        ##########  route for intra store pharmacy receive
         Route::post('/pharmacy-receive-from-patient-by-ipid', [IntraStoreController::class, 'getRequestsByIpid'])->name('pharmacy-receive-from-patient-by-ipid');
        Route::get('/pharmacy-receive-from-patient/{type}', [IntraStoreController::class, 'pharmacy_receive_from_patient'])->name('pharmacy-receive-from-patient/{type}');
        Route::get('pharmacy-receive-from-patient/{type}/{id}/{requestNo}', [IntraStoreController::class, 'pharmacy_receive_from_patient'])->name('pharmacy-receive-from-patient/{type}/{id}/{requestNo}');
        Route::post('store-pharmacy-receive-from-patient/{type}/{id}/{requestNo}', [IntraStoreController::class, 'store_pharmacy_receive_from_patient'])->name('store-pharmacy-receive-from-patient/{type}/{id}/{requestNo}');
         ##########  route for issue to patient
         Route::get('/issue-to-patient', [IntraStoreController::class, 'issue_to_patient'])->name('issue-to-patient');
         Route::get('/issue-to-patient', [IntraStoreController::class, 'issue_to_patient'])->name('issue-to-patient');
         Route::post('/store-issue-to-patient', [IntraStoreController::class, 'store_issue_to_patient'])->name('store-issue-to-patient');

          ##########  route for return from patient
          Route::get('/return-from-patient', [IntraStoreController::class, 'return_from_patient'])->name('return-from-patient');
          Route::post('/store-return-from-patient', [IntraStoreController::class, 'store_return_from_patient'])->name('store-return-from-patient');
          Route::get('/pharmacy-consumption-adjustment', [IntraStoreController::class, 'pharmacy_consumption_adjustment'])->middleware(['auth'])->name('/pharmacy-consumption-adjustment');
          Route::post('/pharmacy-consumption-adjustment', [IntraStoreController::class, 'pharmacy_consumption_adjustment'])->middleware(['auth'])->name('/pharmacy-consumption-adjustment');

          Route::get('/intraStore-consumption-adjustment', [IntraStoreController::class, 'intra_store_consumption_adjustment'])->middleware(['auth'])->name('/Intra Store-consumption-adjustment');
          Route::post('/intraStore-consumption-adjustment', [IntraStoreController::class, 'intra_store_consumption_adjustment'])->middleware(['auth'])->name('/Intra Store-consumption-adjustment');

          Route::get('/intra-store-invoice', [IntraStoreController::class, 'intraStoreInvoice'])->middleware(['auth'])->name('/intra-store-invoice');
          Route::post('/intra-store-invoice', [IntraStoreController::class, 'intraStoreInvoice'])->middleware(['auth'])->name('/intra-store-invoice');

          Route::get('/intra-batch-stock', [IntraStoreController::class, 'intra_store_batch_stock'])->middleware(['auth'])->name('/intra-batch-stock');
          Route::post('/intra-batch-stock', [IntraStoreController::class, 'intra_store_batch_stock'])->middleware(['auth'])->name('/intra-batch-stock');
         
    });   










// Route::get('/pharmacy/transaction/intra-store/consumption-adjustment', [IntraStoreController::class, 'consumption_adjustment'])->middleware(['auth'])->name('pharmacy/transaction/intra-store/consumption-adjustment');
// Route::post('/pharmacy/transaction/intra-store/consumption-adjustment', [IntraStoreController::class, 'consumption_adjustment'])->middleware(['auth'])->name('pharmacy/transaction/intra-store/consumption-adjustment');
Route::get('/pharmacy/get_batch_item_by_name', [IntraStoreController::class, 'get_batch_item_by_name'])->middleware(['auth'])->name('/pharmacy/get_batch_item_by_name');

Route::group(['middleware'=>'auth'], function(){

    Route::group(['prefix'=>'pharmacy/'],function (){
        
        Route::group(['prefix'=>'report/'],function (){
            Route::get('/vendor-wise-report', [PurchaseReportController::class, 'vendor_wise_report']);
            Route::post('/vendor-wise-report', [PurchaseReportController::class, 'vendor_wise_report']);

            Route::get('/vendor-summary-report', [PurchaseReportController::class, 'vendor_summary_report']);
            Route::post('/vendor-summary-report', [PurchaseReportController::class, 'vendor_summary_report']);
            // Route::controller(PurchaseReportController::class)->group(function(){
            //     Route::get('/vendor-wise-report', 'vendor_wise_report');
            //     Route::post('/vendor-wise-report', 'vendor_wise_report');

            //     Route::get('/vendor-summary-report', 'vendor_summary_report');
            //     Route::post('/vendor-summary-report', 'vendor_summary_report');
            // });
        });
    });
    ##########################################################################################
    ########################## route for pharmacy PurchaseReport controller ##################
    ########################################################################################## 
    ##########  route for ph purchase report
    Route::get('/pharmacy/report/purchase-report', [PurchaseReportController::class, 'purchase_report'])->name('pharmacy/report/purchase-report');
    Route::post('/pharmacy/report/purchase-report', [PurchaseReportController::class, 'purchase_report'])->name('pharmacy/report/purchase-report');
    Route::get('/pharmacy/report/purchase-return-gst-report', [PurchaseReportController::class, 'purchase_return_gst_report'])->name('pharmacy/report/purchase-return-gst-report');
    Route::post('/pharmacy/report/purchase-return-gst-report', [PurchaseReportController::class, 'purchase_return_gst_report'])->name('pharmacy/report/purchase-return-gst-report');

    ##########################################################################################
    ########################## route for pharmacy IntraStoreReportController controller ######
    ########################################################################################## 
    Route::group(['prefix'=>'pharmacy/report/intra-store'],function (){
        ########## route for category wise valuation
        Route::get('/ph-category-wise-valuation', [IntraStoreReportController::class, 'ph_category_wise_valuation'])->name('/ph-category-wise-valuation');
        Route::post('/ph-category-wise-valuation', [IntraStoreReportController::class, 'ph_category_wise_valuation'])->name('/ph-category-wise-valuation');

        ########## route for category wise valuation
        Route::get('/ph-intra-store-return', [IntraStoreReportController::class, 'ph_intra_store_return'])->name('/ph-intra-store-return');
        Route::post('/ph-intra-store-return', [IntraStoreReportController::class, 'ph_intra_store_return'])->name('/ph-intra-store-return');

        ########## route for category wise valuation
        Route::get('/ph-return-from-nursing', [IntraStoreReportController::class, 'return_from_nursing'])->name('/ph-return-from-nursing');
        Route::post('/ph-return-from-nursing', [IntraStoreReportController::class, 'return_from_nursing'])->name('/ph-return-from-nursing');
        ########## route for item wise stock reprot
        Route::get('/item-wise-stock', [IntraStoreReportController::class, 'item_wise_stock'])->name('/item-wise-stock');
        Route::post('/item-wise-stock', [IntraStoreReportController::class, 'item_wise_stock'])->name('/item-wise-stock');
        ########## route for dept-wise-requisition
        Route::get('/dept-wise-requisition', [IntraStoreReportController::class, 'dept_wise_requisition'])->name('/dept-wise-requisition');
        Route::post('/dept-wise-requisition', [IntraStoreReportController::class, 'dept_wise_requisition'])->name('/dept-wise-requisition');
        ########## route for intra-store-stock-valuation
        Route::get('/intra-store-stock-valuation', [IntraStoreReportController::class, 'intra_store_stock_valuation'])->name('/intra-store-stock-valuation');
        Route::post('/intra-store-stock-valuation', [IntraStoreReportController::class, 'intra_store_stock_valuation'])->name('/intra-store-stock-valuation');

        ########## route for intra-store-current-stock
        Route::get('/intra-store-current-stock', [IntraStoreReportController::class, 'intra_store_current_stock'])->name('/intra-store-current-stock');
        Route::post('/intra-store-current-stock', [IntraStoreReportController::class, 'intra_store_current_stock'])->name('/intra-store-current-stock');

        ########## route for intra-store-current-live-stock
        Route::get('/intra-store-back-date-live-stock', [IntraStoreReportController::class, 'intra_store_current_live_stock'])->name('/intra-store-current-live-stock');
        Route::post('/intra-store-back-date-live-stock', [IntraStoreReportController::class, 'intra_store_current_live_stock'])->name('/intra-store-current-live-stock');

        ########## route for intra-store-current-stock
        Route::get('/intra-store-issue-report', [IntraStoreReportController::class, 'intra_store_issue_report'])->name('/intra-store-issue-report');
        Route::post('/intra-store-issue-report', [IntraStoreReportController::class, 'intra_store_issue_report'])->name('/intra-store-issue-report');
    });

    ##########################################################################################
    ########################## route for pharmacy SaleReport controller ######
    ########################################################################################## 
    Route::group(['prefix'=>'pharmacy/report/sale-report/'], function(){
        ##########  route for ph patient wise sale report
        Route::get('/patient-wise-sale', [SaleReportController::class, 'patient_wise_sale'])->name('patient-wise-sale');
        Route::post('/patient-wise-sale', [SaleReportController::class, 'patient_wise_sale'])->name('patient-wise-sale');
        ##########  route for ph patient wise sale report
        Route::get('/department-wise-sale', [SaleReportController::class, 'department_wise_sale'])->name('department-wise-sale');
        Route::post('/department-wise-sale', [SaleReportController::class, 'department_wise_sale'])->name('department-wise-sale');
        ##########  route for ph patient-ledger-sale report
        Route::get('/patient-ledger-sale', [SaleReportController::class, 'patient_ledger_sale'])->name('patient-ledger-sale');
        Route::post('/patient-ledger-sale', [SaleReportController::class, 'patient_ledger_sale'])->name('patient-ledger-sale');
        ##########  route for ph out-standing report
        Route::get('/out-standing', [SaleReportController::class, 'out_standing'])->name('out-standing');
        Route::post('/out-standing', [SaleReportController::class, 'out_standing'])->name('out-standing');

        ##########  route for ph profit-loss report
        Route::get('/profit-loss', [SaleReportController::class, 'profit_loss'])->name('profit-loss');
        Route::post('/profit-loss', [SaleReportController::class, 'profit_loss'])->name('profit-loss');

        ##########  route for ph pharmacy-store-stock-valuation report
        Route::get('/pharmacy-store-stock-valuation', [SaleReportController::class, 'pharmacy_store_stock_valuation'])->name('pharmacy-store-stock-valuation');
        Route::post('/pharmacy-store-stock-valuation', [SaleReportController::class, 'pharmacy_store_stock_valuation'])->name('pharmacy-store-stock-valuation');

        ##########  route for ph pharmacy-write-off report
        Route::get('/pharmacy-write-off', [SaleReportController::class, 'pharmacy_write_off'])->name('pharmacy-write-off');
        Route::post('/pharmacy-write-off', [SaleReportController::class, 'pharmacy_write_off'])->name('pharmacy-write-off');

        ##########  route for ph pharmacy doctor wise sale report
        Route::get('/doctor-wise-sale-report', [SaleReportController::class, 'doctor_wise_sale_report'])->name('doctor-wise-sale-report');
        Route::post('/doctor-wise-sale-report', [SaleReportController::class, 'doctor_wise_sale_report'])->name('doctor-wise-sale-report');

        ##########  route for ph pharmacy current stock report
        Route::get('/pharmacy-current-stock', [SaleReportController::class, 'pharmacy_current_stock'])->name('pharmacy-current-stock');
        Route::post('/pharmacy-current-stock', [SaleReportController::class, 'pharmacy_current_stock'])->name('pharmacy-current-stock');
        Route::get('/pharmacy-live-stock', [SaleReportController::class, 'pharmacy_live_stock'])->name('pharmacy-live-stock');
        Route::post('/pharmacy-live-stock', [SaleReportController::class, 'pharmacy_live_stock'])->name('pharmacy-live-stock');

        ##########  route for ph pharmacy department issue report
        Route::get('/pharmacy-department-issue-report', [SaleReportController::class, 'pharmacy_department_issue_report'])->name('pharmacy-department-issue-report');
        Route::post('/pharmacy-department-issue-report', [SaleReportController::class, 'pharmacy_department_issue_report'])->name('pharmacy-department-issue-report');
    });
    ##########  route for sale & return GST report
    Route::get('/pharmacy/report/sale/sale-return-gst', [SaleReportController::class, 'sale_and_return_gst'])->name('pharmacy/report/sale/sale-return-gst');
    Route::post('/pharmacy/report/sale/sale-return-gst', [SaleReportController::class, 'sale_and_return_gst'])->name('pharmacy/report/sale/sale-return-gst');
    ##########  route for ph daily collection report
    Route::get('/pharmacy/report/sale/daily-pharmacy-collection', [SaleReportController::class, 'daily_pharmacy_collection'])->name('pharmacy/report/sale/daily-pharmacy-collection');
    Route::post('/pharmacy/report/sale/daily-pharmacy-collection', [SaleReportController::class, 'daily_pharmacy_collection'])->name('pharmacy/report/sale/daily-pharmacy-collection');
    ##########################################################################################
    ####################  route for ph pharmacy general report controller ####################
    ##########################################################################################
    Route::group(['prefix'=>'pharmacy/report/general-report/'], function(){
        ##########  route for pharmacy counter collection
        Route::get('/pharmacy-counter-collection', [GeneralReportController::class, 'pharmacy_counter_collection'])->name('pharmacy-counter-collection');
        Route::post('/pharmacy-counter-collection', [GeneralReportController::class, 'pharmacy_counter_collection'])->name('pharmacy-counter-collection');
        ##########  route for pharmacy counter collection invoice
        Route::get('/{id}/pharmacy-counter-collection-invoice/{timestamps}', [GeneralReportController::class, 'pharmacy_counter_collection_invoice'])->name('{id}/pharmacy-counter-collection-invoice/{timestamps}');
        ##########  route for pharmacy-expiry-stock
        Route::get('/pharmacy-expiry-stock', [GeneralReportController::class, 'pharmacy_expiry_stock'])->name('Pharmacy Expiry Stock');
        Route::post('/pharmacy-expiry-stock', [GeneralReportController::class, 'pharmacy_expiry_stock'])->name('Pharmacy Expiry Stock');

        ##########  route for intra-store-expiry-stock
        Route::get('/intra-store-expiry-stock', [GeneralReportController::class, 'intra_store_expiry_stock'])->name('Intra Store Expiry Stock');
        Route::post('/intra-store-expiry-stock', [GeneralReportController::class, 'intra_store_expiry_stock'])->name('Intra Store Expiry Stock');

        ##########  route for pharmacy-issue-pipe-line
        Route::get('/pharmacy-issue-pipe-line', [GeneralReportController::class, 'pharmacy_issue_pipe_line'])->name('Pharmacy Issue Pipe Line');
        Route::post('/pharmacy-issue-pipe-line', [GeneralReportController::class, 'pharmacy_issue_pipe_line'])->name('Pharmacy Issue Pipe Line');
        ##########  route for pharmacy-batch-transactions
        Route::get('/pharmacy-batch-transactions', [GeneralReportController::class, 'pharmacy_batch_transactions'])->name('Pharmacy Batch Transactions');
        Route::post('/pharmacy-batch-transactions', [GeneralReportController::class, 'pharmacy_batch_transactions'])->name('Pharmacy Batch Transactions');
        ##########  route for pharmacy-intra-store-stock-transactions
        Route::get('/pharmacy-intra-store-batch-transactions', [GeneralReportController::class, 'pharmacy_intra_store_batch_transactions'])->name('Pharmacy Intra Store Batch Transactions');
        Route::post('/pharmacy-intra-store-batch-transactions', [GeneralReportController::class, 'pharmacy_intra_store_batch_transactions'])->name('Pharmacy Intra Store Batch Transactions');

        ##########  route for pharmacy-intra-store-stock-transactions
        Route::get('/{type}-consump-adjustment', [GeneralReportController::class, 'department_consump_adjustment'])->name('Department Consump Adjustment');
        Route::post('/{type}-consump-adjustment', [GeneralReportController::class, 'department_consump_adjustment'])->name('Department Consump Adjustment');

    });
});
    

});