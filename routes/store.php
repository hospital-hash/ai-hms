<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Store\Master;
use App\Http\Controllers\Store\Transaction\Purchase;
use App\Http\Controllers\Store\Transaction\Store;
use App\Http\Controllers\Store\Transaction\IntraStore;
use App\Http\Controllers\Store\Transaction\General;
use App\Http\Controllers\Store\MasterStoreController;
use App\Http\Controllers\Store\Reports;





Route::get('/store/item-detail-invoice/{issue_code}', [IntraStore::class, 'store_item_details_invoice']);
Route::group(['middleware' => 'auth'], function () {
    Route::group(['prefix'=>'store'],function (){
        Route::get('/get-store-item-by-item-name', [MasterStoreController::class,'get_store_item_by_item_name'])->name('/get-store-item-by-item-name');
        Route::get('/get-store-item-batch-data-by-id-code', [MasterStoreController::class,'get_store_item_batch_data_by_id_code']);
        Route::get('/get-batch-item-by-item-name', [MasterStoreController::class,'get_batch_item_by_item_name'])->name('/get-batch-item-by-item-name');
        Route::get('/get-batch-total-quantity-by-item-id-name', [MasterStoreController::class,'get_batch_total_quantity_by_item_id_name'])->name('/get-batch-total-quantity-by-item-id-name');
        Route::get('/get-department-items-by-item-name', [MasterStoreController::class,'get_department_items_by_item_name'])->name('/get-department-items-by-item-name');
        Route::get('/get-department-batch-item-by-data-id-code', [MasterStoreController::class,'get_department_batch_item_by_data_id_code'])->name('/get-department-batch-item-by-data-id-code');
        Route::get('/get-store-department-stock', [MasterStoreController::class,'get_store_department_stock'])->name('/get-store-department-stock');
        Route::get('/get-department-issue-again-request-by-department', [MasterStoreController::class,'get_department_issue_again_request_by_department'])->name('/get-department-issue-again-request-by-department');
        Route::group(['prefix'=>'master'],function (){
            ##########  item type master
            Route::get('/item-type-master', [Master::class, 'item_type_master'])->name('/item-type-master');
            Route::post('/store-item-type-master', [Master::class, 'store_item_type_master'])->name('/store-item-type-master');
            Route::get('/{id}/item-type-master-status/{timestamp}', [Master::class, 'item_type_master_status'])->name('/{id}/item-type-master-status/{timestamp}');
            Route::get('/{id}/update-item-type-master/{timestamp}', [Master::class, 'update_item_type_master'])->name('/{id}/update-item-type-master/{timestamp}');
            Route::post('/{id}/update-item-type-master/{timestamp}', [Master::class, 'update_item_type_master'])->name('/{id}/update-item-type-master/{timestamp}');
            Route::get('/{id}/delete-item-type-master/{timestamp}', [Master::class, 'item_type_master_delete'])->name('/{id}/delete-item-type-master/{timestamp}');

            ##########  store-unit-master
            Route::get('/store-unit-master', [Master::class, 'store_unit_master'])->name('/store-unit-master');
            Route::post('/store-store-unit-master', [Master::class, 'store_store_unit_master'])->name('/store-store-unit-master');
            Route::get('/{id}/store-unit-master-status/{timestamp}', [Master::class, 'store_unit_master_status'])->name('/{id}/store-unit-master-status/{timestamp}');
            Route::get('/{id}/update-store-unit-master/{timestamp}', [Master::class, 'update_store_unit_master'])->name('/{id}/update-store-unit-master/{timestamp}');
            Route::post('/{id}/update-store-unit-master/{timestamp}', [Master::class, 'update_store_unit_master'])->name('/{id}/update-store-unit-master/{timestamp}');
            Route::get('/{id}/delete-store-unit-master/{timestamp}', [Master::class, 'store_unit_master_delete'])->name('/{id}/delete-store-unit-master/{timestamp}');

            ##########  unit-converter-master
            Route::get('/unit-converter-master', [Master::class, 'unit_converter_master'])->name('/unit-converter-master');
            Route::post('/store-unit-convert-master', [Master::class, 'store_unit_convert_master'])->name('/store-unit-convert-master');
            Route::get('/{id}/update-unit-converter-master/{timestamp}', [Master::class, 'update_unit_converter_master'])->name('/{id}/update-unit-converter-master/{timestamp}');
            Route::post('/{id}/update-unit-converter-master/{timestamp}', [Master::class, 'update_unit_converter_master'])->name('/{id}/update-unit-converter-master/{timestamp}');

            ##########  item-master
            Route::get('/item-master', [Master::class, 'item_master'])->name('/item-master');
            Route::get('/item-list', [Master::class, 'item_list'])->name('/item-list');
            Route::post('/store-rack', [Master::class, 'store_rack'])->name('/store-rack');
            Route::post('/store-item-master', [Master::class, 'store_item_master'])->name('/store-item-master');
            Route::get('/{id}/store-item-status/{timestamp}', [Master::class, 'store_item_status'])->name('/{id}/store-item-status/{timestamp}');
            Route::get('/{id}/update-store-item-master/{timestamp}', [Master::class, 'update_store_item_master'])->name('/{id}/update-store-item-master/{timestamp}');
            Route::post('/{id}/update-store-item-master/{timestamp}', [Master::class, 'update_store_item_master'])->name('/{id}/update-store-item-master/{timestamp}');
            Route::get('/{id}/delete-store-item-master/{timestamp}', [Master::class, 'delete_store_item_master'])->name('/{id}/delete-store-item-master/{timestamp}');

            ##########  vendor-type-master
            Route::get('/vendor-type-master', [Master::class, 'vendor_type_master'])->name('/vendor-type-master');
            Route::post('/store-vendor-type-master', [Master::class, 'store_vendor_type_master'])->name('/store-vendor-type-master');
            Route::get('/{id}/edit-vendor-type-master', [Master::class, 'edit_vendor_type_master'])->name('/{id}/edit-vendor-type-master');
            Route::post('/{id}/edit-vendor-type-master', [Master::class, 'edit_vendor_type_master'])->name('/{id}/edit-vendor-type-master');

            ##########  store-vendor-master
            Route::get('/store-vendor-master', [Master::class, 'store_vendor_master'])->name('/store-vendor-master');
            Route::get('/vendor-master-list', [Master::class, 'vendor_master_list'])->name('/vendor-master-list');
            Route::post('/store-store-vendor-master', [Master::class, 'store_store_vendor_master'])->name('/store-store-vendor-master');

            Route::get('{id}/edit-store-vendor-master/{timestmp}', [Master::class, 'update_store_vendor_master']);
            Route::post('{id}/update-store-vendor-master/{timestmp}', [Master::class, 'update_store_vendor_master']);
            Route::get('{id}/store-vendor-master-status/{timestmp}', [Master::class, 'store_vendor_master_status']);
            Route::get('{id}/delete-store-vendor-master/{timestmp}', [Master::class, 'delete_store_vendor_master']);

            ##########  tax-master
            Route::get('/tax-master', [Master::class, 'tax_master'])->name('/tax-master');
            Route::post('/store-tax-master', [Master::class, 'store_tax_master'])->name('/store-tax-master');
            Route::get('/{id}/tax-master-status/{timestamp}', [Master::class, 'tax_master_status'])->name('/{id}/tax-master-status/{timestamp}');
            Route::get('/{id}/update-tax-master/{timestamp}', [Master::class, 'update_tax_master'])->name('/{id}/update-tax-master/{timestamp}');
            Route::post('/{id}/update-tax-master/{timestamp}', [Master::class, 'update_tax_master'])->name('/{id}/update-tax-master/{timestamp}');
            Route::get('/{id}/delete-tax-master/{timestamp}', [Master::class, 'delete_tax_master'])->name('/{id}/delete-tax-master/{timestamp}');

            ##########  terms-condition-master
            Route::get('/terms-condition-master', [Master::class, 'terms_condition_master'])->name('/terms-condition-master');

            ##########  store-company-master
            Route::get('/store-company-master', [Master::class, 'store_company_master'])->name('/store-company-master');
            Route::post('/store-store-company-master', [Master::class, 'store_store_company_master'])->name('/store-store-company-master');
            Route::get('/{id}/company-master-status/{timestamp}', [Master::class, 'company_master_status'])->name('/{id}/company-master-status/{timestamp}');
            Route::get('/{id}/update-company-master/{timestamp}', [Master::class, 'update_company_master'])->name('/{id}/update-company-master/{timestamp}');
            Route::post('/{id}/update-company-master/{timestamp}', [Master::class, 'update_company_master'])->name('/{id}/update-company-master/{timestamp}');
            Route::get('/{id}/delete-company-master/{timestamp}', [Master::class, 'company_master_delete'])->name('/{id}/delete-company-master/{timestamp}');        
        }); 

        Route::group(['prefix'=>'transaction/purchase'],function (){
            ##########  route for purchase requisition
            Route::get('/purchase-requisition', [Purchase::class, 'purchase_requisition'])->name('/purchase-requisition');
            Route::get('/store_purchase_req_in_session_cart', [Purchase::class, 'store_purchase_req_in_session_cart'])->name('/store_purchase_req_in_session_cart');
            Route::get('/edit_pur_req_item', [Purchase::class, 'edit_pur_req_item'])->name('/edit_pur_req_item');
            Route::get('/update_per_req_session_cart', [Purchase::class, 'update_per_req_session_cart'])->name('/update_per_req_session_cart');
            Route::post('/remove_per_req_session_cart', [Purchase::class, 'remove_per_req_session_cart'])->name('/remove_per_req_session_cart');
            Route::post('/store-purchase-requisition', [Purchase::class, 'store_purchase_requisition'])->name('/store-purchase-requisition');
            Route::get('/{id}/purchase-requisition-invoice/{timestamps}', [Purchase::class, 'purchase_requisition_invoice'])->name('/{id}/purchase-requisition-invoice/{timestamps}');
            
            ##########  route for pr-approve
            Route::get('/pr-approve', [Purchase::class, 'pr_approve'])->name('/pr-approve');
            Route::get('/{id}/pr-approve/{timestamp}', [Purchase::class, 'pr_approve'])->name('/{id}/pr-approve/{timestamp}');
            Route::post('/pr-approve-status', [Purchase::class, 'pr_approve_status'])->name('/pr-approve-status');

            ##########  route for create-po
            Route::get('/create-po', [Purchase::class, 'create_po'])->name('/create-po');
            Route::get('/{id}/create-po/{timestamp}', [Purchase::class, 'create_po'])->name('/{id}/create-po/{timestamp}');
            Route::get('store-create-po-in-session-cart', [Purchase::class, 'store_create_po_in_session_cart'])->name('store-create-po-in-session-cart');
            Route::get('/edit_create_po_session_cart_item', [Purchase::class, 'edit_create_po_session_cart_item'])->name('/edit_create_po_session_cart_item');
            Route::get('/update_create_po_session_cart', [Purchase::class, 'update_create_po_session_cart'])->name('/update_create_po_session_cart');
            Route::post('/remove_create_po_session_cart_item', [Purchase::class, 'remove_create_po_session_cart_item'])->name('/remove_create_po_session_cart_item');
            Route::post('/store-create-po', [Purchase::class, 'store_create_po'])->name('/store-create-po');
            ##########  route for authorized_po
            Route::get('/authorized-po', [Purchase::class, 'authorized_po'])->name('/authorized-po');
            Route::post('/store-authorized-po', [Purchase::class, 'store_authorized_po'])->name('store-authorized-po');

            ##########  route for authorized-po-two
            Route::get('/authorized-po-two', [Purchase::class, 'authorized_po_two'])->name('/authorized-po-two');
            Route::post('/store-authorized-po-two', [Purchase::class, 'store_authorized_po_two'])->name('store-authorized-po-two');

            ##########  route for release-po
            Route::get('/release-po', [Purchase::class, 'release_po'])->name('/release-po');
            Route::get('/{id}/release-po/{timestamps}', [Purchase::class, 'release_po'])->name('/{id}/release-po/{timestamps}');
            Route::post('/store-release-po', [Purchase::class, 'store_release_po'])->name('/store-release-po');

            ##########  route for approve-for-amend-po
            Route::get('/approve-for-amend-po', [Purchase::class, 'approve_for_amend_po'])->name('/approve-for-amend-po');

            ##########  route for amend-po
            Route::get('/amend-po', [Purchase::class, 'amend_po'])->name('/amend-po');

            ##########  route for enquiry-for-quotation
            Route::get('/enquiry-for-quotation', [Purchase::class, 'enquiry_for_quotation'])->name('/enquiry-for-quotation');

            ##########  route for quotation-comparison
            Route::get('/quotation-comparison', [Purchase::class, 'quotation_comparison'])->name('/quotation-comparison');

            ##########  route for vendor-contract
            Route::get('/vendor-contract', [Purchase::class, 'vendor_contract'])->name('/vendor-contract');

            ##########  route for vendor-contract-renew
            Route::get('/vendor-contract-renew', [Purchase::class, 'vendor_contract_renew'])->name('/vendor-contract-renew');
        
                
        }); 
        Route::group(['prefix'=>'transaction/store'],function (){
            ##########  route for grn
            Route::get('/grn', [Store::class, 'grn'])->name('/grn');
            Route::get('/{id}/grn/{timestamps}', [Store::class, 'grn'])->name('/{id}/grn/{timestamps}');
            Route::post('/store-grn-purchase', [Store::class, 'store_grn_purchase'])->name('/store-grn-purchase');

            ##########  route for direct-grn
            Route::get('/direct-grn', [Store::class, 'direct_grn'])->name('/direct-grn');
            Route::get('/reset-direct-grn', [Store::class, 'reset_direct_grn'])->name('/reset-direct-grn');
            Route::post('/direct-grn', [Store::class, 'direct_grn'])->name('/direct-grn');
            Route::get('/store-direct-grn-in-session-cart', [Store::class, 'store_direct_grn_in_session_cart'])->name('/store-direct-grn-in-session-cart');
            Route::get('/edit_store_direct_grn_cart_item', [Store::class, 'edit_store_direct_grn_cart_item'])->name('/edit_store_direct_grn_cart_item');
            Route::get('/update-direct-grn-in-session-cart', [Store::class, 'update_direct_grn_in_session_cart'])->name('/update-direct-grn-in-session-cart');
            Route::post('/remove_store_direct_grn_cart_item', [Store::class, 'remove_store_direct_grn_cart_item'])->name('/remove_store_direct_grn_cart_item');
            Route::post('/store-direct-grn-purchase', [Store::class, 'store_direct_grn_purchase'])->name('/store-direct-grn-purchase');
            Route::get('{grn_no}/direct-grn-invoice/{id}', [Store::class, 'direct_grn_invoice'])->name('/{grn_no}/direct-grn-invoice/{id}');

            ##########  route for grn-approve
            Route::get('/grn-approve', [Store::class, 'grn_approve'])->name('/grn-approve');
            Route::get('/{id}/grn-approve/{timestamps}', [Store::class, 'grn_approve'])->name('/{id}/grn-approve/{timestamps}');

            ##########  route for grn-cancel
            Route::get('/grn-cancel', [Store::class, 'grn_cancel'])->name('/grn-cancel');
            Route::post('/grn-cancel', [Store::class, 'grn_cancel'])->name('/grn-cancel');
            Route::post('/store-grn-cancel', [Store::class, 'store_grn_cancel'])->name('/store-grn-cancel');
            
            ##########  route for grn-cancel-approve
            Route::get('/grn-cancel-approve', [Store::class, 'grn_cancel_approve'])->name('/grn-cancel-approve');
            Route::get('{grn_no}/grn-cancel-approve', [Store::class, 'grn_cancel_approve'])->name('/grn-cancel-approve');
            Route::post('{grn_no}/store-grn-cancel-approve', [Store::class, 'store_grn_cancel_approve'])->name('/grn-cancel-approve');
            ##########  route for purchase-return
            Route::get('/purchase-return', [Store::class, 'purchase_return'])->name('/purchase-return');

            ##########  route for purchase-return-approve
            Route::get('/purchase-return-approve', [Store::class, 'purchase_return_approve'])->name('/purchase-return-approve');

            ##########  route for assets-tagging
            Route::get('/assets-tagging', [Store::class, 'assets_tagging'])->name('/assets-tagging');

            ##########  route for update-invoice
            Route::get('/update-invoice', [Store::class, 'update_invoice'])->name('/update-invoice');
                
            ##########  route for intra store receive
            Route::get('/store-store-receive', [Store::class, 'store_store_receive'])->name('/intra-store-receive');
            Route::get('/{id}/intra-store-receive/{uid}', [Store::class, 'store_store_receive'])->name('/intra-store-receive');
            Route::post('/{id}/save-store-store-receive/{uid}', [Store::class, 'save_store_store_receive'])->name('/intra-store-receive');
        }); 
        Route::group(['prefix'=>'transaction/intra-store'],function (){
            ##########  route for indent
            Route::get('/indent', [IntraStore::class, 'indent'])->name('/indent');
            Route::post('/indent', [IntraStore::class, 'indent'])->name('/indent');
            Route::get('/store-indent-session-cart', [IntraStore::class, 'store_indent_session_cart'])->name('/store-indent-session-cart');
            Route::get('/edit_indent_session_cart_item', [IntraStore::class, 'edit_indent_session_cart_item'])->name('/edit_indent_session_cart_item');
            Route::get('/update-indent-session-cart', [IntraStore::class, 'update_indent_session_cart'])->name('/update-indent-session-cart');
            Route::post('/store-indent', [IntraStore::class, 'store_indent'])->name('/store-indent');

            ##########  route for indent-approval
            Route::get('/indent-approval', [IntraStore::class, 'indent_approval'])->name('/indent-approval');
            Route::post('/indent-approval', [IntraStore::class, 'indent_approval'])->name('/indent-approval');
            Route::get('{id}/indent-approval/{timestamps}', [IntraStore::class, 'indent_approval'])->name('/{id}/indent-approval/{timestamps}');
            Route::get('{id}/{request_id}/remove-request-item/{timestamps}', [IntraStore::class, 'remove_request_item'])->name('/{id}/remove-request-item/{timestamps}');
            Route::post('/{id}/store-indent-approval/{timestamps}', [IntraStore::class, 'store_indent_approval'])->name('/{id}/store-indent-approval/{timestamps}');

            ##########  route for issue-against-request
            Route::get('/issue-against-request', [IntraStore::class, 'issue_against_request'])->name('/issue-against-request');
            Route::post('/issue-against-request', [IntraStore::class, 'issue_against_request'])->name('/issue-against-request');
            Route::get('/{id}/issue-against-request/{timestamps}', [IntraStore::class, 'issue_against_request'])->name('/{id}/issue-against-request/{timestamps}');
            Route::post('/{id}/store-issue-against-request/{timestamps}', [IntraStore::class, 'store_issue_against_request'])->name('/{id}/store-issue-against-request/{timestamps}');
            Route::get('/{id}/issue-against-request-invoice/{timestamps}', [IntraStore::class, 'issue_against_request_invoice'])->name('/{id}/issue-against-request-invoice/{timestamps}');
            Route::get('/{id}/{type}-invoice/{timestamps}', [IntraStore::class, 'type_invoice'])->name('/{id}/{type}-invoice/{timestamps}');

            ##########  route for direct-issue
            Route::get('/direct-issue', [IntraStore::class, 'direct_issue'])->name('/direct-issue');
            Route::post('/direct-issue', [IntraStore::class, 'direct_issue'])->name('/direct-issue');
            Route::post('/store-direct-issue', [IntraStore::class, 'storeDirectIssue'])->name('/store-direct-issue');
            Route::post('/remove_store_direct_grn_cart_item', [IntraStore::class, 'remove_store_direct_grn_cart_item'])->name('/remove_store_direct_grn_cart_item');
            Route::get('/direct-issue', [IntraStore::class, 'direct_issue'])->name('/direct-issue');

            ##########  route for intra-store-return
            Route::get('{id}/{type}-issue-invoice/{timestmp}', [IntraStore::class, 'grn_issue_invoice'])->name('/intra-store-return');  
            Route::get('{id}/item-qr-code-invoice', [IntraStore::class, 'item_qr_code_invoice'])->name('/{id}/item-qr-code');  
            
            ##########  route for indent-receive
            Route::get('/indent-receive', [IntraStore::class, 'indentReceive'])->name('/indent-receive'); 
            Route::post('/indent-receive', [IntraStore::class, 'indentReceive'])->name('/indent-receive'); 
            Route::get('/{id}/indent-receive/{timestamps}', [IntraStore::class, 'indentReceive'])->name('/{id}/indent-receive/{timestamps}');  
            Route::post('/{id}/store-indent-receive/{timestamps}', [IntraStore::class, 'storeIndentReceive'])->name('/{id}/store-indent-receive/{timestamps}');  
            Route::get('/{id}/indent-receive-invoice/{timestamps}', [IntraStore::class, 'indentReceiveInvoice'])->name('/{id}/indent-receive-invoice/{timestamps}');  


            Route::get('/intra-store-return', [IntraStore::class, 'intra_store_return'])->name('/intra-store-return'); 
            Route::get('/intra-store-return-session-cart', [IntraStore::class, 'intra_store_return_session_cart'])->name('/intra-store-return-session-cart'); 
            Route::get('/remove-intra-store-return-cart/{id}', [IntraStore::class, 'remove_intra_store_return_cart'])->name('/remove-intra-store-return-cart'); 
            Route::get('/edit-intra-store-return-cart-item/{id}', [IntraStore::class, 'edit_intra_store_return_cart_item'])->name('/edit-intra-store-return-cart-item'); 
            Route::post('/store-intra-store-return', [IntraStore::class, 'store_intra_store_return'])->name('/store-intra-store-return'); 
            Route::get('/{id}/intra-store-return-invoice', [IntraStore::class, 'intra_store_return_invoice'])->name('/{id}/intra-store-return-invoice');
            
            Route::get('/genrate-issue-item-qr-code', [IntraStore::class, 'genrate_issue_item_qr_code'])->name('/genrate-issue-item-qr-code'); 
            Route::post('/genrate-issue-item-qr-code', [IntraStore::class, 'genrate_issue_item_qr_code'])->name('/genrate-issue-item-qr-code'); 
            Route::get('{id}/save-generate-issue-item-qr-code/{time_stmp}', [IntraStore::class, 'save_generate_issue_item_qr_code'])->name('/save_generate_item_qr_code'); 
        }); 
        Route::group(['prefix'=>'transaction/general'],function (){
            ##########  route for gate-pass
            Route::get('/gate-pass', [General::class, 'gate_pass'])->name('/gate-pass');

            ##########  route for authorize-gate-pass
            Route::get('/authorize-gate-pass', [General::class, 'authorize_gate_pass'])->name('/authorize-gate-pass');

            ##########  route for consumption-entry
            Route::get('/consumption-entry', [General::class, 'consumption_entry'])->name('/consumption-entry');
            Route::post('/store-consumption-entry', [General::class, 'store_consumption_entry'])->name('/consumption-entry');

            ##########  route for vendor-payment
            Route::get('/vendor-payment', [General::class, 'vendor_payment'])->name('/vendor-payment'); 

        }); 
        ##################################################################################
        #######################     route for reports   ##################################
        ##################################################################################
        #######################     route for general reports   ##########################
        Route::group(['prefix'=>'report/'], function(){
            Route::group(['prefix'=>'purchase/'], function(){
                #########   route for purchase request report
                Route::get('pr-report', [Reports::class, 'prReport'])->name('pr-report');
                Route::post('pr-report', [Reports::class, 'prReport'])->name('pr-report');

                Route::get('po-status', [Reports::class, 'poStatus'])->name('po-status');
                Route::post('po-status', [Reports::class, 'poStatus'])->name('po-status');

                Route::get('approved-for-amend', [Reports::class, 'approvedForAmend'])->name('approved-for-amend');
                Route::post('approved-for-amend', [Reports::class, 'approvedForAmend'])->name('approved-for-amend');

                Route::get('contract-report', [Reports::class, 'contractReport'])->name('contract-report');
                Route::post('contract-report', [Reports::class, 'contractReport'])->name('contract-report');

                Route::get('contract-renew-report', [Reports::class, 'contactRenewReport'])->name('contract-renew-report');
                Route::post('contract-renew-report', [Reports::class, 'contactRenewReport'])->name('contract-renew-report');

                Route::get('Process-bill-from-purchase-department', [Reports::class, 'ProcessBillFromPurchaseDepartment'])->name('Process-bill-from-purchase-department');
                Route::post('Process-bill-from-purchase-department', [Reports::class, 'ProcessBillFromPurchaseDepartment'])->name('Process-bill-from-purchase-department');
            });
            Route::group(['prefix'=>'store'], function (){
                Route::get('/grn-report', [Reports::class, 'grnReport'])->name('grn-report');
                Route::post('/grn-report', [Reports::class, 'grnReport'])->name('grn-report');

                Route::get('/purchase-tax-report', [Reports::class, 'purchaseTaxReport'])->name('purchase-tax-report');
                Route::post('/purchase-tax-report', [Reports::class, 'purchaseTaxReport'])->name('purchase-tax-report');

                Route::get('/Purchase-return-report', [Reports::class, 'purchaseReturnReport'])->name('Purchase-return-report');
                Route::post('/Purchase-return-report', [Reports::class, 'purchaseReturnReport'])->name('Purchase-return-report');

                Route::get('/invoice-wise-report', [Reports::class, 'invoiceWiseReport'])->name('invoice-wise-report');
                Route::post('/invoice-wise-report', [Reports::class, 'invoiceWiseReport'])->name('invoice-wise-report');

                Route::get('/purchase-cancel-report', [Reports::class, 'purchaseCancelReport'])->name('purchase-cancel-report');
                Route::post('/purchase-cancel-report', [Reports::class, 'purchaseCancelReport'])->name('purchase-cancel-report');

                Route::get('/challan-report', [Reports::class, 'challanReport'])->name('challan-report');
                Route::post('/challan-report', [Reports::class, 'challanReport'])->name('challan-report');

                Route::get('/store-current-stock-rpt', [Reports::class, 'store_current_stock_rpt'])->name('store-current-stock-rpt');
                Route::post('/store-current-stock-rpt', [Reports::class, 'store_current_stock_rpt'])->name('store-current-stock-rpt');

                Route::get('/store-back-date-stock-rpt', [Reports::class, 'store_backdate_stock_rpt'])->name('store-back-date-stock-rpt');
                Route::post('/store-back-date-stock-rpt', [Reports::class, 'store_backdate_stock_rpt'])->name('store-back-date-stock-rpt');

                Route::get('/intra-store-receive', [Reports::class, 'intra_store_receive'])->name('intra-store-receive');
                Route::post('/intra-store-receive', [Reports::class, 'intra_store_receive'])->name('intra-store-receive');

                Route::get('/grn-cancelled-rpt', [Reports::class, 'grn_cancelled_rpt'])->name('grn-cancelled-rpt');
                Route::post('/grn-cancelled-rpt', [Reports::class, 'grn_cancelled_rpt'])->name('grn-cancelled-rpt');
            });
            Route::group(['prefix'=>'intra-store/'], function(){
                Route::get('intra-request-report', [Reports::class, 'intraRequestReport'])->name('intra-request-report');
                Route::post('intra-request-report', [Reports::class, 'intraRequestReport'])->name('intra-request-report');

                Route::get('issue-detail-report', [Reports::class, 'issueDetailReport'])->name('issue-detail-report');
                Route::post('issue-detail-report', [Reports::class, 'issueDetailReport'])->name('issue-detail-report');

                Route::get('issue-report', [Reports::class, 'issueReport'])->name('issue-report');
                Route::post('issue-report', [Reports::class, 'issueReport'])->name('issue-report');

                Route::get('intra-meterial-return', [Reports::class, 'intraMetrialReturn'])->name('intra-meterial-return');
                Route::post('intra-meterial-return', [Reports::class, 'intraMetrialReturn'])->name('intra-meterial-return');

                Route::get('consumption-report', [Reports::class, 'consumptionReport'])->name('consumption-report');
                Route::post('consumption-report', [Reports::class, 'consumptionReport'])->name('consumption-report');

                Route::get('department-backdate-stock-rpt', [Reports::class, 'department_back_date_stock_rpt'])->name('department-backdate-stock-rpt');
                Route::post('department-backdate-stock-rpt', [Reports::class, 'department_back_date_stock_rpt'])->name('department-backdate-stock-rpt');
                
                Route::get('department-curr-stock-rpt', [Reports::class, 'department_curr_stock_rpt'])->name('department-curr-stock-rpt');
                Route::post('department-curr-stock-rpt', [Reports::class, 'department_curr_stock_rpt'])->name('department-curr-stock-rpt');

                Route::get('/intra-store-return', [Reports::class, 'intra_store_return'])->name('intra-store-return');
                Route::post('/intra-store-return', [Reports::class, 'intra_store_return'])->name('intra-store-return');

                Route::get('/assets-qrcode-report', [Reports::class, 'assets_qrcode_report'])->name('assets-qrcode-report');
                Route::post('/assets-qrcode-report', [Reports::class, 'assets_qrcode_report'])->name('assets-qrcode-report');
            });
            Route::group(['prefix'=>'general/'], function(){
                
                Route::get('item-report', [Reports::class, 'itemReport'])->name('item-report');
                Route::post('item-report', [Reports::class, 'itemReport'])->name('item-report');

                Route::get('stock-report', [Reports::class, 'stockReport'])->name('stock-report');
                Route::post('stock-report', [Reports::class, 'stockReport'])->name('stock-report');
                
                Route::get('stock-analysis-report', [Reports::class, 'stockAnalysisReport'])->name('stock-analysis-report');
                Route::post('stock-analysis-report', [Reports::class, 'stockAnalysisReport'])->name('stock-analysis-report');

                Route::get('vendor-wise-report', [Reports::class, 'vendorWiseReport'])->name('vendor-wise-report');
                Route::post('vendor-wise-report', [Reports::class, 'vendorWiseReport'])->name('vendor-wise-report');

                Route::get('vendor-summary-report', [Reports::class, 'vendorSummaryReport'])->name('vendor-summary-report');
                Route::post('vendor-summary-report', [Reports::class, 'vendorSummaryReport'])->name('vendor-summary-report');

                Route::get('gate-pass-report', [Reports::class, 'gatePassReport'])->name('gate-pass-report');
                Route::post('gate-pass-report', [Reports::class, 'gatePassReport'])->name('gate-pass-report');

                Route::get('purchase-bill-summary', [Reports::class, 'purchaseBillSummary'])->name('purchase-bill-summary');
                Route::post('purchase-bill-summary', [Reports::class, 'purchaseBillSummary'])->name('purchase-bill-summary');

                Route::get('item-ledger-report', [Reports::class, 'itemLedgerReport'])->name('item-ledger-report');
                Route::post('item-ledger-report', [Reports::class, 'itemLedgerReport'])->name('item-ledger-report');

                Route::get('inventory-monthly-summary', [Reports::class, 'inventoryMonthlySummary'])->name('inventory-monthly-summary');
                Route::post('inventory-monthly-summary', [Reports::class, 'inventoryMonthlySummary'])->name('inventory-monthly-summary');

                Route::get('issue-receipt-analysis', [Reports::class, 'issueReceiptAnalysis'])->name('issue-receipt-analysis');
                Route::post('issue-receipt-analysis', [Reports::class, 'issueReceiptAnalysis'])->name('issue-receipt-analysis');

                Route::get('daily-stock-report', [Reports::class, 'dailyStockReport'])->name('daily-stock-report');
                Route::post('daily-stock-report', [Reports::class, 'dailyStockReport'])->name('daily-stock-report');

                Route::get('daily-department-stock-report', [Reports::class, 'dailyDeprtmentStockReport'])->name('daily-department-stock-report');
                Route::post('daily-department-stock-report', [Reports::class, 'dailyDeprtmentStockReport'])->name('daily-department-stock-report');
                
                
                Route::get('manage-store-stock', [Reports::class, 'manageStoreStock'])->name('manage-store-stock');
                Route::post('manage-store-stock', [Reports::class, 'manageStoreStock'])->name('manage-store-stock');
                
                Route::post('search-store-stock', [Reports::class, 'searchStoreStock'])->name('search-store-stock');
                
                Route::get('update-batch-stock', [Reports::class, 'updateStoreBatchCurrentStock'])->name('update-batch-stock');
            });
        });
    });   
});

