<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Pharmacy\{
    Ph_consumption_adjustment,
    Ph_grn_batches,
    Ph_item_master, 
    Ph_batch_transaction,
    Ph_department_wise_stock,
    Ph_intra_store_user_wise,
    Ph_intra_store_requisition,
    Ph_intra_store_requisition_session_cart,
    Ph_intra_store_requisition_cart,
    Ph_intra_store_stock_transaction,
    Ph_intra_store_batch_stock,
};
use App\Models\IPD\{
    IPD_Consultation,
};
use DB;
class MasterPharmacyController extends Controller
{
    function get_intra_store_requisition_by_req_no_and_id($req_id, $id)
    {
        return Ph_intra_store_requisition::where(['requisition_no'=>$req_id,'id'=>$id])->orderBy('id','DESC')->first();
    }
    function get_intra_store_requisition_cart_array_by_req_id($req_id)
    {
        return Ph_intra_store_requisition_cart::where(['requisition_no'=>$req_id])->get();
    }
    function store_intra_store_stock_transaction($stock_transactions)
    {
        $stdb = new Ph_intra_store_stock_transaction;
        $stdb->store_id = $stock_transactions['store_id'];
        $stdb->store_name = get_ph_intra_store_by_id($stock_transactions['store_id'])->name;
        $stdb->transaction_for = $stock_transactions['transaction_for'];
        $stdb->transaction_id = $stock_transactions['transaction_id'];
        $stdb->batch_id = $stock_transactions['batch_id'];
        $stdb->batch_no = @get_ph_batch_by_item_id($stock_transactions['batch_id'])->batch_no;
        $stdb->item_id = @get_ph_batch_by_item_id($stock_transactions['batch_id'])->item_id;
        $stdb->item_name = @get_ph_batch_by_item_id($stock_transactions['batch_id'])->item_name;
        $stdb->item_unit = @get_ph_batch_by_item_id($stock_transactions['batch_id'])->unit;
        $stdb->category = @get_ph_batch_by_item_id($stock_transactions['batch_id'])->category;
        $stdb->ptr = @get_ph_batch_by_item_id($stock_transactions['batch_id'])->ptr;
        $stdb->mrp = @get_ph_batch_by_item_id($stock_transactions['batch_id'])->mrp;
        $stdb->exp_date = @get_ph_batch_by_item_id($stock_transactions['batch_id'])->expiry_date;
        $stdb->transaction_type = $stock_transactions['transaction_type'];
        $stdb->credit_qty = $stock_transactions['credit_qty'];
        $stdb->debit_qty = $stock_transactions['debit_qty'];
        $stdb->balance_qty = $stock_transactions['balance_qty'];
        $stdb->timestamp = time();
        $stdb->save();
    } 
    function get_intra_store_batch_stock($intra_store_id, $item_id, $batch_no)
    {
        return Ph_intra_store_batch_stock::where(['intra_store_id'=>$intra_store_id,'item_id'=>$item_id,'batch_no'=>$batch_no])->first();
    }
    function update_intra_store_batch_stock_quantity($intra_store_id, $item_id, $batch_no,$batch_pack_qty, $batch_loose_qty)
    {
        $up['sys_qty'] = $batch_pack_qty;
        $up['loose_qty'] = $batch_loose_qty;
        Ph_intra_store_batch_stock::where(['intra_store_id'=>$intra_store_id,'item_id'=>$item_id,'batch_no'=>$batch_no])->update($up);
    }
    static function get_today_stock_as_per_current_date($item_id, $batch_id, $batch_no)
    {
        $current_date = date('d-m-Y');
        return DB::table('ph_daily_stocks')->where(['item_id'=>$item_id,'batch_id'=>$batch_id,'batch_no'=>$batch_no,'current_date'=>$current_date])->first();
    }
    static function get_today_ph_intra_stock_as_per_current_date($intra_store_id,$item_id, $batch_id, $batch_no)
    {
        $current_date = date('d-m-Y');
        return DB::table('ph_intra_store_daily_stocks')->where(['intra_store_id'=>$intra_store_id,'item_id'=>$item_id,'batch_id'=>$batch_id,'batch_no'=>$batch_no,'current_date'=>$current_date])->first();
    }
    function removeAlldepartmentSessionCartItem(Request $request)
    {
        $intra_store_return = $request->session()->get('intra_store_return');
        if($intra_store_return)
        {
            DB::table('ph_intra_store_return_session_carts')->where(['session_id'=>$intra_store_return])->delete();
        }
        $department_session_cart = $request->session()->get('department_session_cart');
        if($department_session_cart)
        {
            DB::table('store_intra_store_return_session_carts')->where(['session_id'=>$department_session_cart])->delete();
        }
    }
}
