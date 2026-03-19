<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;


use App\Models\Store\{
    Store_item_master,
    Store_item_type_master,
    Store_store_unit_master,
    Store_unit_converter_master,
    Store_company_master,
    Store_rack,
    Store_vendor_type_master,
    Store_vendor_master,
    Store_tax_master,
    StoreGrnBatch,
    StoreGrnBatchTransaction,
    StoreDepartmentWiseStock,
    StoreDepartmentWiseStockTransaction,
    StoreStockAnalysis,
    StoreDepartmentStockAnalysis,
    StoreGrnDepartmentBatch,
    StoreGrnDepartmentBatchTransaction,
};
error_reporting(0);
class MasterStoreController extends Controller
{
    function get_store_item_by_item_name(Request $request)
    {
        $output = '';
        $data = $request->all();
        $results = Store_item_master::select('id','code','item_name','store_unit_id','store_unit_name')->where('item_name','LIKE','%'.$data['store_item_name'].'%')->orderBy('item_name','asc')->get();
        
        $output .= '
        <div style="border: 1px solid gray;position: absolute;z-index: 2;background-color:#fff;">
            <ul style="height: 200px; display: inline-block;  overflow: auto; list-style: none;">';
            foreach($results as $result){
                $store_batchs = StoreGrnBatch::where(['item_id'=>$result->id,'item_code'=>$result->code,'status'=>1])->get();
                $item_stock =0;
                foreach($store_batchs as $store_batch)
                {
                    $item_stock += $store_batch->total_quantity;
                }
        $output .= '       
                <li style="border: 2px solid #e1d6d6; margin: 1px 1px 1px 1px; width: 431px;">
                    <a href="javascript:void(0)" class="store_item_name" style="color:black;"
                    data-url="'.url('store/get-store-item-batch-data-by-id-code').'"
                    data-item_id="'.$result->id.'"
                    data-batch_no="BAT'.time().'"
                    data-item_code="'.$result->code.'"
                    data-item_stock="'.$item_stock.'"
                    data-item_name="'.strtoupper($result->item_name).'"
                    data-store_unit_id="'.$result->store_unit_id.'"
                    data-company_id=""
                    data-company_name=""
                    data-store_unit_name="'.strtoupper($result->store_unit_name).'"
                    >'.strtoupper($result->item_name).'</a>
                </li>';
            }
        $output .= '
            </ul>
        </div>
        ';
        echo $output;
    }
    function get_store_item_batch_data_by_id_code(Request $request)
    {
        $post_data = $request->all();
        $results = StoreGrnBatch::where(['item_id'=>$post_data['item_id'],'item_code'=>$post_data['item_code'],'status'=>1])->get();
        $output = '';
        
        $output = '
            <table class="table table-striped table-hover full-width">
                <thead>
                    <tr class="theade_tr_style">
                        <th> Sr. No.</th>
                        <th> Item Name</th>
                        <th> Item Unit</th>
                        <th> Batch No/ Serial No</th>
                        <th> Qty.</th>
                        <th> Model No</th>
                        <th> Expiry</th>
                        <th> Ptr Amt	</th>
                        <th> Mrp Amt	</th>
                    </tr>
                </thead>
                <tbody>
        ';
        if(count($results)>0){
        foreach($results as $result)
        {
            if($result->total_quantity>0){
                $srNo = ($result->sr_no) ? '/ '.$result->sr_no:'';
        $output .= '       
            <tr>
                <td nowrap>'.++$i.'</td>
                <td nowrap>
                    <a href="javascript:void(0)" class="store_batch_item_name" style="color:black;"
                    data-batch_id="'.$result->id.'"
                    data-batch_no="'.$result->batch_no.'"
                    data-model_no="'.$result->model_no.'"
                    data-company_id=""
                    data-company_name=""
                    data-total_quantity="'.$result->total_quantity.'"
                    data-ptr_amt="'.$result->ptr_amt.'"
                    data-mrp_amt="'.$result->mrp_amt.'"
                    data-item_id="'.$result->item_id.'"
                    data-item_code="'.$result->item_code.'"
                    data-item_stock="'.$result->total_quantity.'"
                    data-item_name="'.strtoupper($result->item_name).'"
                    data-store_unit_id="'.$result->item_unit_id.'"
                    data-store_unit_name="'.strtoupper($result->item_unit_name).'"
                    >'.strtoupper($result->item_name).'</a>
                </td>
                <td nowrap>'.$result->item_unit_name.'</td>
                <td nowrap>'.$result->batch_no.$srNo.'</td>
                <td nowrap>'.$result->total_quantity.' '.$result->item_unit_name.'</td>
                <td nowrap>'.$result->model_no.'</td>
                <td nowrap>'.$result->exp_date.'</td>
                <td nowrap>'.$result->ptr_amt.'</td>
                <td nowrap>'.$result->mrp_amt.'</td>
            </tr>';
        } } }else{
        $output .= '
            <tr><td colspan="9" align="center">No Data Found</td></tr>
        ';
        }
        $output .= '
            </tbody>
        </table>
        ';
        echo $output;
        
    }
    function get_store_department_stock(Request $request)
    {
        if($post_data = $request->post())
        {
            $department_id = $post_data['department_id'];
            $output = '
                    <table class="table table-striped table-hover full-width">
                        <thead>
                            <tr class="theade_tr_style">
                                <th> Sr. No.</th>
                                <th> Item Name</th>
                                <th> Item Unit</th>
                                <th> Batch No</th>
                                <th> Model No</th>
                                <th> Expiry</th>
                                <th> Curr Stock</th>
                                <th> Consumption 	</th>
                                <th> Ptr Amt	</th>
                                <th> Mrp Amt	</th>
                            </tr>
                        </thead>
                        <tbody>
            ';
            $department_stocks = DB::table('store_grn_department_batches')->where(['department_id' =>$department_id])->where('total_quantity','>',0)->get();
            $i=0;
            if(count($department_stocks)>0){
            foreach($department_stocks as $department_stock){
                $item = DB::table('store_item_masters')->select('id','assets')->where(['id'=>$department_stock->item_id,'assets'=>'no'])->first();
                if($item==true){
            $output .= '
                            <tr class="odd gradeX">
                                <td>'.++$i.'
                                    <input type="checkbox" class="department_stock_row" name="batch_stock_row_id[]" value="'.$department_stock->id.'" >
                                </td>
                                <td>'.$department_stock->item_name.'</td>
                                <td>'.$department_stock->item_unit_name.'</td>
                                <td>'.$department_stock->batch_no.'</td>
                                <td>'.$department_stock->model_no.'</td>
                                <td>'.$department_stock->exp_date.'</td>
                                <td>'.$department_stock->total_quantity.'</td>
                                <td>
                                    <input type="hidden" value="'.$department_stock->total_quantity.'" id="current_qty_'.$department_stock->id.'">
                                    <input type="text"
                                    name="consumption_qty_'.$department_stock->id.'" 
                                    class="form-control allow_only_mobile_number store_consumption_qty" style="width:70px;" 
                                    id="consumption_qty_'.$department_stock->id.'" 
                                    data-row_id="'.$department_stock->id.'"
                                    readonly> </td>
                                <td>'.$department_stock->ptr_amt.'</td>
                                <td>'.$department_stock->mrp_amt.'</td>
                            </tr>
            ';
            } } }else{
            $output .= '
                <tr class="odd gradeX">
                    <td align="center" colspan="9">No Item Found!!!</td>
                </tr>
            ';
            }
            $output .= '
                    </tbody>
                </table>
            ';
            return $output;
        }

    }
    function get_department_issue_again_request_by_department(Request $request)
    {
        $post_data = $request->all();
        $results = DB::table('store_indents')->where(['status'=>3,'intra_store_id'=>$post_data['department_id'],'issue_type'=>'Indent'])->get();
        $output = '<option value="">~~ Select One ~~</option>';
        foreach($results as $result)
        {
            $url = url('store/transaction/intra-store/'.$result->id.'/indent-receive/'.$result->time_stamps);
            if($post_data['indent_id']==$result->id)
            {
                $selected = "selected";
            }
            else
            {
                $selected = '';
            }
            $selected = "";
            $output .= '
            <option value="'.$url.'" '.$selected.'>'.$result->request_no.'</option>';
        }
        echo $output;
    }
    function get_grn_batch_row_by_item_id_and_code($item_id,$item_code)
    {
        return StoreGrnBatch::where(['item_id'=>$item_id, 'item_code'=>$item_code,'status'=>1])->first();
    }
    function get_grn_batch_row_by_item_id_and_code_and_batch($item_id,$item_code,$batch_no)
    {
        return StoreGrnBatch::where(['item_id'=>$item_id, 'item_code'=>$item_code,'batch_no'=>$batch_no,'status'=>1])->first();
    }
    function get_grn_batch_row_by_batch_id($batch_id)
    {
        return StoreGrnBatch::where(['id'=>$batch_id,'status'=>1])->first();
    }
    
    function insert_data_into_store_batch_transaction_table($data)
    {
        $db = new StoreGrnBatchTransaction;
        $db->transaction_by = $data['transaction_by'];
        $db->transaction_id = 'TRXN'.time();
        $db->reason = $data['reason'];
        $db->item_id = $data['item_id'];
        $db->item_code = get_store_item_master_by_id($data['item_id'])->code;
        $db->item_name = get_store_item_master_by_id($data['item_id'])->item_name;
        $db->item_unit_id = get_store_item_master_by_id($data['item_id'])->store_unit_id;
        $db->item_unit_name = get_store_item_master_by_id($data['item_id'])->store_unit_name;
        $db->batch_no = $data['batch_no'];
        $db->model_no = $data['model_no'];
        $db->exp_date = $data['exp_date'];
        $db->company_id = $data['company_id'];
        $db->company_name = $data['company_name'];
        $db->transaction_type = $data['transaction_type'];
        $db->credit_quantity = $data['credit_quantity'];
        $db->debit_quantity = $data['debit_quantity'];
        $db->balance_quantity = $data['balance_quantity'];
        $db->ptr_amt = $data['ptr_amt'];
        $db->mrp_amt = $data['mrp_amt'];
        $db->time_stamps = time();
        $db->created_by_id = Auth()->User()->id;
        $db->created_by_name = Auth()->User()->name;
        $db->center_code = Auth()->User()->center_code;
        $db->save();
    }
    function get_grn_department_batch_row_by_item_id_code_department_id($item_id,$item_code,$batch_no,$department_id)
    {
        return StoreGrnDepartmentBatch::where(['item_id'=>$item_id, 'item_code'=>$item_code, 'batch_no'=>$batch_no,'department_id'=>$department_id])->first();
    }
    function get_batch_item_by_item_name(Request $request)
    {
        $output = '';
        $data = $request->all();
        $results = StoreGrnBatch::select('id','item_id','item_code','item_name','item_unit_id','item_unit_name','batch_no','total_quantity')->groupBy('item_name')->where('item_name','LIKE','%'.$data['batch_item_name'].'%')->where(['status'=>1])->orderBy('item_name','asc')->get();
        $output .= '
        <div style="border: 1px solid gray; position: absolute;z-index: 2;background-color:#fff;">
            <ul style="height: 200px; display: inline-block;  overflow: auto; list-style: none;">';
            foreach($results as $result){
        $output .= '       
                <li style="border: 2px solid #e1d6d6; margin: 1px 1px 1px 1px; width: 431px;">
                    <a href="javascript:void(0)" class="batch_item_name" style="color:black;"
                    data-url="'.url('store/get-store-item-batch-data-by-id-code').'"
                    data-batch_id="'.$result->id.'"
                    data-item_id="'.$result->item_id.'"
                    data-item_code="'.$result->item_code.'"
                    data-item_name="'.strtoupper($result->item_name).'"
                    data-item_unit_id="'.$result->item_unit_id.'"
                    data-item_unit_name="'.strtoupper($result->item_unit_name).'"
                    data-batch_no="'.$result->batch_no.'"
                    data-total_quantity="'.$result->total_quantity.'"
                    >'.strtoupper($result->item_name).'</a>
                </li>';
            }
        $output .= '
            </ul>
        </div>
        ';
        echo $output;
    }
    function get_batch_total_quantity_by_item_id_name(Request $request)
    {
        $output = '';
        $data = $request->all();
        $results = DB::table('store_item_masters')->select('id','code','item_name','store_unit_id','store_unit_name')->groupBy('item_name')->where('item_name','LIKE','%'.$data['item_name'].'%')->orderBy('item_name','asc')->limit(10)->get();
        // $output .= '
        // <div style="border: 1px solid gray; position: absolute;z-index: 2;background-color:#fff;">
        //     <ul style="height: 200px; display: inline-block;  overflow: auto; list-style: none;">';
        $output = '
            <table class="table table-striped table-hover full-width">
                <thead>
                    <tr class="theade_tr_style">
                        <th nowrap> Sr. No.</th>
                        <th nowrap> Item Name</th>
                        <th nowrap> Item Unit</th>
                        <th nowrap> Total Qty.</th>
                    </tr>
                </thead>
                <tbody>
            ';
            if(count($results)>0){
            foreach($results as $result)
            {
                $batchs = StoreGrnBatch::select('id','total_quantity')->where(['item_id'=>$result->id,'status'=>1])->get();
                $batch_total_qty =0;
                foreach($batchs as $batch)
                {
                    $batch_total_qty += $batch->total_quantity;
                }
            $output .= '       
                <tr>
                    <td nowrap>'.++$i.'</td>
                    <td nowrap>
                        <a href="javascript:void(0)" class="batch_total_qty_by_item_name" style="color:black;"
                        data-item_id="'.$result->id.'"
                        data-item_code="'.$result->code.'"
                        data-item_name="'.strtoupper($result->item_name).'"
                        data-item_unit_id="'.$result->store_unit_id.'"
                        data-item_unit_name="'.strtoupper($result->store_unit_name).'"
                        data-total_quantity="'.$batch_total_qty.'"
                        >'.strtoupper($result->item_name).'</a>
                    </td>
                    <td nowrap>'.strtoupper($result->store_unit_name).'</td>
                    <td nowrap align="right">'.number_format($batch_total_qty).'.00</td>
                </tr>';
            } }else{
            $output .= '
                <tr><td colspan="9" align="center">No Data Found</td></tr>
            ';
            }
            $output .= '
                </tbody>
            </table>
            ';









        //     foreach($results as $result){
        //         $batchs = StoreGrnBatch::select('id','total_quantity')->where(['item_id'=>$result->id])->get();
        //         $batch_qty=0;
        //         foreach($batchs as $batch)
        //         {
        //             $batch_qty += $batch->total_quantity;
        //         }

        // $output .= '       
        //         <li style="border: 2px solid #e1d6d6; margin: 1px 1px 1px 1px; width: 431px;">
        //             <a href="javascript:void(0)" class="batch_item_name" style="color:black;"
        //             data-url="'.url('store/get-store-item-batch-data-by-id-code').'"
        //             data-batch_id="'.$result->id.'"
        //             data-item_id="'.$result->item_id.'"
        //             data-item_code="'.$result->item_code.'"
        //             data-item_name="'.strtoupper($result->item_name).'"
        //             data-item_unit_id="'.$result->item_unit_id.'"
        //             data-item_unit_name="'.strtoupper($result->item_unit_name).'"
        //             data-batch_no="'.$result->batch_no.'"
        //             data-total_quantity="'.$result->total_quantity.'"
        //             >'.strtoupper($result->item_name).'</a>
        //         </li>';
        //     }
        // $output .= '
        //     </ul>
        // </div>
        // ';
        echo $output;
    }
    function get_department_items_by_item_name(Request $request)
    {
        $output = '';
        $data = $request->all();
        $results = StoreGrnDepartmentBatch::select('id','item_id','item_code','item_name','item_unit_id','item_unit_name','batch_no','total_quantity')->groupBy('item_name')->where('item_name','LIKE','%'.$data['item_name'].'%')->where(['department_id'=>$data['department_id']])->orderBy('item_name','asc')->get();
        $output .= '
        <div style="border: 1px solid gray; position: absolute;z-index: 2;background-color:#fff;">
            <ul style="height: 200px; display: inline-block;  overflow: auto; list-style: none;">';
            foreach($results as $result){
        $output .= '       
                <li style="border: 2px solid #e1d6d6; margin: 1px 1px 1px 1px; width: 431px;">
                    <a href="javascript:void(0)" class="department_batch_item_name" style="color:black;"
                    data-url="'.url('store/get-department-batch-item-by-data-id-code').'"
                    data-batch_id="'.$result->id.'"
                    data-department_id="'.$data['department_id'].'"
                    data-item_id="'.$result->item_id.'"
                    data-item_code="'.$result->item_code.'"
                    data-item_name="'.strtoupper($result->item_name).'"
                    data-item_unit_id="'.$result->item_unit_id.'"
                    data-item_unit_name="'.strtoupper($result->item_unit_name).'"
                    data-batch_no="'.$result->batch_no.'"
                    data-total_quantity="'.$result->total_quantity.'"
                    >'.strtoupper($result->item_name).'</a>
                </li>';
            }
        $output .= '
            </ul>
        </div>
        ';
        echo $output;
    }
    function get_department_batch_item_by_data_id_code(Request $request)
    {
        $post_data = $request->all();
        $results = StoreGrnDepartmentBatch::where(['item_id'=>$post_data['item_id'],'item_id'=>$post_data['item_id'],'department_id'=>$post_data['department_id']])->get();
        $output = '';
        
        $output = '
            <table class="table table-striped table-hover full-width">
                <thead>
                    <tr class="theade_tr_style">
                        <th> Sr. No.</th>
                        <th> Item Name</th>
                        <th> Item Unit</th>
                        <th> Batch No</th>
                        <th> Qty.</th>
                        <th> Model No</th>
                        <th> Expiry</th>
                        <th> Ptr Amt	</th>
                        <th> Mrp Amt	</th>
                    </tr>
                </thead>
                <tbody>
        ';
        if(count($results)>0){
        foreach($results as $result)
        {
        $output .= '       
            <tr>
                <td nowrap>'.++$i.'</td>
                <td nowrap>
                    <a href="javascript:void(0)" class="store_department_batch_item_name" style="color:black;"
                    data-batch_id="'.$result->id.'"
                    data-batch_no="'.$result->batch_no.'"
                    data-model_no="'.$result->model_no.'"
                    data-company_id="'.$result->company_id.'"
                    data-company_name="'.$result->company_name.'"
                    data-total_quantity="'.$result->total_quantity.'"
                    data-ptr_amt="'.$result->ptr_amt.'"
                    data-mrp_amt="'.$result->mrp_amt.'"
                    data-item_id="'.$result->item_id.'"
                    data-item_code="'.$result->item_code.'"
                    data-item_stock="'.$result->total_quantity.'"
                    data-item_name="'.strtoupper($result->item_name).'"
                    data-store_unit_id="'.$result->item_unit_id.'"
                    data-store_unit_name="'.strtoupper($result->item_unit_name).'"
                    >'.strtoupper($result->item_name).'</a>
                </td>
                <td nowrap>'.$result->item_unit_name.'</td>
                <td nowrap>'.$result->batch_no.'</td>
                <td nowrap>'.$result->total_quantity.' '.$result->item_unit_name.'</td>
                <td nowrap>'.$result->model_no.'</td>
                <td nowrap>'.$result->exp_date.'</td>
                <td nowrap>'.$result->ptr_amt.'</td>
                <td nowrap>'.$result->mrp_amt.'</td>
            </tr>';
        } }else{
        $output .= '
            <tr><td colspan="9" align="center">No Data Found</td></tr>
        ';
        }
        $output .= '
            </tbody>
        </table>
        ';
        echo $output;
        
    }
    function get_department_wise_stock_row_by_store_and_item_id($store_id, $item_id)
    {
        return StoreDepartmentWiseStock::where(['store_id'=>$store_id,'item_id'=>$item_id])->first();
    }
    function insert_data_into_store_department_wise_stock_table($data)
    {
        $db = new StoreDepartmentWiseStock;
        $db->store_id = $data['store_id'];
        $db->store_name = get_ph_intra_store_by_id($data['store_id'])->name;
        $db->item_id = $data['item_id'];
        $db->item_code = get_store_grn_batch_by_item_id($data['item_id'])->item_code;
        $db->item_name = get_store_grn_batch_by_item_id($data['item_id'])->item_name;
        $db->item_unit_id = get_store_grn_batch_by_item_id($data['item_id'])->item_unit_id;
        $db->item_unit_name = get_store_grn_batch_by_item_id($data['item_id'])->item_unit_name;
        $db->batch_no = get_store_grn_batch_by_item_id($data['item_id'])->batch_no;
        $db->model_no = get_store_grn_batch_by_item_id($data['item_id'])->model_no;
        $db->exp_date = get_store_grn_batch_by_item_id($data['item_id'])->exp_date;
        $db->company_id = get_store_grn_batch_by_item_id($data['item_id'])->company_id;
        $db->company_name = get_store_grn_batch_by_item_id($data['item_id'])->company_name;
        $db->total_quantity = $data['total_quantity'];
        $db->ptr_amt = get_store_grn_batch_by_item_id($data['item_id'])->ptr_amt;
        $db->mrp_amt = get_store_grn_batch_by_item_id($data['item_id'])->mrp_amt;
        $db->tax_id = get_store_grn_batch_by_item_id($data['item_id'])->tax_id;
        $db->tax_amt = get_store_grn_batch_by_item_id($data['item_id'])->tax_amt;
        $db->save();
    }
    function insert_data_into_store_department_wise_stock_transaction_table($data)
    {
        $db = new StoreDepartmentWiseStockTransaction;
        $db->transaction_by = $data['transaction_by'];
        $db->transaction_id = 'TRXN'.time();
        $db->reason = $data['reason'];
        $db->store_id = $data['store_id'];
        $db->store_name = get_ph_intra_store_by_id($data['store_id'])->name;
        $db->item_id = $data['item_id'];
        $db->item_code = get_store_item_master_by_id($data['item_id'])->code;
        $db->item_name = get_store_item_master_by_id($data['item_id'])->item_name;
        $db->item_unit_id = get_store_item_master_by_id($data['item_id'])->store_unit_id;
        $db->item_unit_name = get_store_item_master_by_id($data['item_id'])->store_unit_name;
        $db->batch_no = get_store_grn_batch_by_item_id($data['item_id'])->batch_no;
        $db->model_no = get_store_grn_batch_by_item_id($data['item_id'])->model_no;
        $db->exp_date = get_store_grn_batch_by_item_id($data['item_id'])->exp_date;
        $db->company_id = get_store_grn_batch_by_item_id($data['item_id'])->company_id;
        $db->company_name = get_store_grn_batch_by_item_id($data['item_id'])->company_name;
        $db->transaction_type = $data['transaction_type'];
        $db->credit_quantity = $data['credit_quantity'];
        $db->debit_quantity = $data['debit_quantity'];
        $db->balance_quantity = $data['balance_quantity'];
        $db->ptr_amt = get_store_grn_batch_by_item_id($data['item_id'])->ptr_amt;
        $db->mrp_amt = get_store_grn_batch_by_item_id($data['item_id'])->mrp_amt;
        $db->time_stamps = time();
        $db->created_by_id = Auth()->User()->id;
        $db->created_by_name = Auth()->User()->name;
        $db->center_code = Auth()->User()->center_code;
        $db->save();
    }
    function insert_data_in_store_item_stock($data)
    {
        $db = new StoreStockAnalysis;
        $db->item_id = $data['item_id'];
        $db->item_code = get_store_item_master_by_id($data['item_id'])->code;
        $db->item_name = get_store_item_master_by_id($data['item_id'])->item_name;
        $db->batch_no = $data['batch_no'];
        $db->opening_balance = $data['opening_balance'];
        $db->purchase_receive = $data['purchase_receive'];
        $db->purchase_return = $data['purchase_return'];
        $db->issue_item = $data['issue_item'];
        $db->issue_return = $data['issue_return'];
        $db->time_stamps = time();
        $db->save();
    }
    function update_data_in_store_item_stock($data)
    {
        $db['opening_balance'] = $data['opening_balance'];
        $db['purchase_receive'] = $data['purchase_receive'];
        $db['purchase_return'] = $data['purchase_return'];
        $db['issue_item'] = $data['issue_item'];
        $db['issue_return'] = $data['issue_return'];
        StoreStockAnalysis::where(['item_id'=>$data['item_id'],'batch_no'=>$data['batch_no']])->update($db);
    }
    function update_data_in_store_department_item_stock($data)
    {
        $db['opening_balance'] = $data['opening_balance'];
        $db['purchase_receive'] = $data['purchase_receive'];
        $db['purchase_return'] = $data['purchase_return'];
        $db['issue_item'] = $data['issue_item'];
        $db['issue_return'] = $data['issue_return'];
        StoreDepartmentStockAnalysis::where(['item_id'=>$data['item_id'],'batch_no'=>$data['batch_no'],'department_id'=>$data['department_id']])->update($db);
    }
    function insert_data_in_store_department_item_stock($data)
    {
        $db = new StoreDepartmentStockAnalysis;
        $db->item_id = $data['item_id'];
        $db->item_code = get_store_item_master_by_id($data['item_id'])->code;
        $db->item_name = get_store_item_master_by_id($data['item_id'])->item_name;
        $db->department_id = $data['department_id'];
        $db->batch_no = $data['batch_no'];
        $db->department_name = get_ph_intra_store_by_id($data['department_name'])->name;
        $db->opening_balance = $data['opening_balance'];
        $db->purchase_receive = $data['purchase_receive'];
        $db->purchase_return = $data['purchase_return'];
        $db->issue_item = $data['issue_item'];
        $db->issue_return = $data['issue_return'];
        $db->time_stamps = time();
        $db->save();
    }
    function insert_data_into_store_department_batch_transaction_table($data)
    {
        $db = new StoreGrnDepartmentBatchTransaction;
        $db->transaction_by = $data['transaction_by'];
        $db->transaction_id = 'TRXN'.time();
        $db->reason = $data['reason'];
        $db->item_id = $data['item_id'];
        $db->item_code = get_store_item_master_by_id($data['item_id'])->code;
        $db->item_name = get_store_item_master_by_id($data['item_id'])->item_name;
        $db->department_id = $data['department_id'];
        $db->department_name = get_ph_intra_store_by_id($data['department_id'])->name;
        $db->item_unit_id = get_store_item_master_by_id($data['item_id'])->store_unit_id;
        $db->item_unit_name = get_store_item_master_by_id($data['item_id'])->store_unit_name;
        $db->batch_no = $data['batch_no'];
        $db->model_no = $data['model_no'];
        $db->exp_date = $data['exp_date'];
        $db->company_id = $data['company_id'];
        $db->company_name = $data['company_name'];
        $db->transaction_type = $data['transaction_type'];
        $db->credit_quantity = $data['credit_quantity'];
        $db->debit_quantity = $data['debit_quantity'];
        $db->balance_quantity = $data['balance_quantity'];
        $db->ptr_amt = $data['ptr_amt'];
        $db->mrp_amt = $data['mrp_amt'];
        $db->time_stamps = time();
        $db->created_by_id = Auth()->User()->id;
        $db->created_by_name = Auth()->User()->name;
        $db->center_code = Auth()->User()->center_code;
        $db->save();
    }
    function insert_data_in_department_wise_store_item_stock($data)
    {
        $db = new StoreDepartmentStockAnalysis;
        $db->item_id = $data['item_id'];
        $db->item_code = get_store_item_master_by_id($data['item_id'])->code;
        $db->item_name = get_store_item_master_by_id($data['item_id'])->item_name;
        $db->department_id = $data['department_id'];
        $db->department_name = get_ph_intra_store_by_id($data['department_id'])->name;
        $db->opening_balance = $data['opening_balance'];
        $db->purchase_receive = $data['purchase_receive'];
        $db->purchase_return = $data['purchase_return'];
        $db->issue_item = $data['issue_item'];
        $db->issue_return = $data['issue_return'];
        $db->time_stamps = time();
        $db->save();
    }
    function update_data_in_department_wise_store_item_stock($data)
    {
        $db['opening_balance'] = $data['opening_balance'];
        $db['purchase_receive'] = $data['purchase_receive'];
        $db['purchase_return'] = $data['purchase_return'];
        $db['issue_item'] = $data['issue_item'];
        $db['issue_return'] = $data['issue_return'];
        StoreDepartmentStockAnalysis::where(['item_id'=>$data['item_id'],'department_id'=>$data['department_id']])->update($db);
    }
    function get_store_item_current_quantity()
    {
        $store_items = DB::table('store_item_masters')
                    ->select('store_item_masters.*','store_item_masters.id as str_item_id')
                    ->leftJoin('store_grn_batches','store_item_masters.id','=','store_grn_batches.item_id')->get();
        foreach($store_items as $store_item)
        {
            // if($store_item->total_quantity=='')
            // {
            //     $quantity = 0;
            // }
            // else
            // {
            //     $quantity = $store_item['str_item_id'];
            // }
            // echo $quantity.'<br>';
            echo $store_item->str_item_id;
        }
        dd($store_items);
    }
}         
                                                    