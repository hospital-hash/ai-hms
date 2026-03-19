<?php

namespace App\Http\Controllers\Store\Transaction;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use App\Models\Store\{
    StoreDepartmentConsumption,
};

error_reporting(0);
class General extends Controller
{
    function gate_pass()
    {
        $page_data = get_current_page_data();
        $results = [];
        return view('store/transaction/gate_pass',['results'=>$results,'page_data'=>$page_data]);
    }
    function authorize_gate_pass()
    {
        $page_data = get_current_page_data();
        $results = [];
        return view('store/transaction/authorize_gate_pass',['results'=>$results,'page_data'=>$page_data]);
    }
    function consumption_entry()
    {
        $page_data = get_current_page_data();
        $results = [];
        return view('store/transaction/consumption_entry',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_consumption_entry(Request $request)
    {
        if($post_data = $request->post())
        {
            $request->validate([
                'department_id'  => 'required',
                'remarks'  => 'required',
                'batch_stock_row_id' => 'required',
            ]);
            for($i = 0; $i <count($post_data['batch_stock_row_id']); $i++)
            {
               
                $department_batch =  DB::table('store_grn_department_batches')->where(['id'=>$post_data['batch_stock_row_id'][$i],'department_id'=>$post_data['department_id']])->first();
                if($department_batch==true)
                {
                    
                    if($department_batch->total_quantity < $post_data['consumption_qty_'.$post_data['batch_stock_row_id'][$i]])
                    {
                        //echo "invlaid qty";
                    }
                    else
                    {
                        if($post_data['consumption_qty_'.$post_data['batch_stock_row_id'][$i]]>0)
                        {
                            echo "valid qty";
                            $data = new StoreDepartmentConsumption;
                            $data->uid = get_uuid();
                            $data->depatment_id = $department_batch->department_id;
                            $data->depatment_name = $department_batch->department_name;
                            $data->item_id = $department_batch->item_id;
                            $data->item_name = $department_batch->item_name;
                            $data->unit_id = $department_batch->unit_id;
                            $data->unit_name = $department_batch->unit_name;
                            $data->batch_no = $department_batch->batch_no;
                            $data->model_no = $department_batch->model_no;
                            $data->exp_date = $department_batch->exp_date;
                            $data->total_qty = $department_batch->total_quantity;
                            $data->consumption_qty = $post_data['consumption_qty_'.$post_data['batch_stock_row_id'][$i]];
                            $data->ptr_amt = $department_batch->ptr_amt;
                            $data->mrp_amt = $department_batch->mrp_amt;
                            $data->time_stamps = time();
                            $data->created_by_id = Auth()->User()->id;
                            $data->created_by_name = Auth()->User()->name;
                            $data->center_code = Auth()->User()->center_code;
                            $data->save();
                            ########## update department batch stock
                            $current_qty = $department_batch->total_quantity - $post_data['consumption_qty_'.$post_data['batch_stock_row_id'][$i]];
                            DB::table('store_grn_department_batches')->where(['id'=>$post_data['batch_stock_row_id'][$i],'department_id'=>$post_data['department_id']])->update(['total_quantity'=>$current_qty]);
                        }
                    }
                }
            }
            return redirect()->back()->with('success',"Item Consumption Successfully Done.");
        }
    }
    function vendor_payment()
    {
        $page_data = get_current_page_data();
        $results = [];
        return view('store/transaction/vendor_payment',['results'=>$results,'page_data'=>$page_data]);
    }
}
