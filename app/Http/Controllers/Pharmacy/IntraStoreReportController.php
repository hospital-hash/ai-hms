<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pharmacy\Ph_item_master;
use App\Models\Pharmacy\Ph_item_type_master;
use App\Models\Pharmacy\Ph_unit_master;
use App\Models\Pharmacy\Ph_company_master;
use App\Models\Pharmacy\Ph_vendor_master;
use App\Models\Pharmacy\Ph_grn_purchase_session_cart;
use App\Models\Pharmacy\{
    Ph_grn_purchase_cart,
    Ph_grn_purchase,
    Ph_grn_batches,
    Ph_batch_transaction,
    Ph_department_wise_stock,
    Ph_intra_store_requisition,
    Ph_intra_store_requisition_cart,
    Ph_daily_stock,
    Ph_intra_store_daily_stock,
    Ph_intra_store_issue_to_patient_cart,
    Ph_intra_store_return_from_patient
    
};
use App\Models\MRD\NursingCareIpdPharmacy;

use DB;
use Dompdf\Dompdf;
use PDF;
use QRCode;

error_reporting(0);
class IntraStoreReportController extends Controller
{
    function intra_store_stock_quantity(Request $request)
    {
        $page_data = $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $stock = Ph_department_wise_stock::query();
            if($post_data['sale_item_name']!='' && $post_data['item_id']!='')
            {
                $stock->where(['item_name'=>$post_data['sale_item_name'],'item_id'=>$post_data['item_id']]);
            }
            $results = $stock->where(['add_date'=>$post_data['search_date']])->get();
            return view('pharmacy/intra_store_stock_quantity',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('pharmacy/intra_store_stock_quantity',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function ph_category_wise_valuation(Request $request)
    {
        $page_data = $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $stock = Ph_department_wise_stock::query();
            if($post_data['sale_item_name']!='' && $post_data['item_id']!='')
            {
                $stock->where(['item_name'=>$post_data['sale_item_name'],'item_id'=>$post_data['item_id']]);
            }
            $results = $stock->where(['add_date'=>$post_data['search_date']])->get();
            return view('pharmacy/item_wise_stock',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('pharmacy/item_wise_stock',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function ph_intra_store_return(Request $request)
    {
        $page_data = $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $data = DB::table('ph_intra_store_return_carts');
            if($post_data['item_id']!='')
            {
                $data->where(['item_id'=>$post_data['item_id']]);
            }
            if($post_data['intra_store_id']!='')
            {
                $data->where(['store_id'=>$post_data['intra_store_id']]);
            }
            if($post_data['request_no']!='')
            {
                $data->where(['request_no'=>$post_data['request_no']]);
            }
            $results = $data->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get()->toArray();
            return view('pharmacy/ph_intra_store_return',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('pharmacy/ph_intra_store_return',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function return_from_nursing(Request $request)
    {
        $page_data = $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            if ($post_data['type'] === 'all' || $post_data['type'] === 'return_from_patient') {
                $patients = Ph_intra_store_return_from_patient::with([
                    'issueToPatientCarts',
                    'ipdConsultation' => function($ic)
                    {
                        $ic->select('ip_id', 'sub_ward_id', 'bed_name');
                    }
                    ])->where(['return_from' => 'nursing'])
                    ->orderBy('id', 'DESC')
                    ->get();
            }
            if ($post_data['type'] === 'all' || $post_data['type'] === 'reject_from_patient') {
                $nursings = NursingCareIpdPharmacy::with('NursingCareIpdPharmacyCart')->where(['status' => 2, 'post_status' => 'reject'])
                    ->get();
            }
            return view('pharmacy/return_from_nursing',['page_data'=>$page_data,'post_data'=>$post_data,'patients'=>$patients,'nursings'=>$nursings]);
        }
        else
        {
            $results = array();
            return view('pharmacy/return_from_nursing',['page_data'=>$page_data]);
        }
    }
    function item_wise_stock(Request $request)
    {
        $page_data = array("page_title" => "Item Wise Stock Report", "page_url" => "pharmacy/report/intra-store/item-wise-stock",'search_url'=>'pharmacy/report/intra-store/item-wise-stock');
        if($post_data = $request->all())
        {
            $stock = Ph_department_wise_stock::query();
            if($post_data['sale_item_name']!='' && $post_data['item_id']!='')
            {
                $stock->where(['item_name'=>$post_data['sale_item_name'],'item_id'=>$post_data['item_id']]);
            }
            $results = $stock->where(['add_date'=>$post_data['search_date']])->get();
            return view('pharmacy/item_wise_stock',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('pharmacy/item_wise_stock',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function dept_wise_requisition(Request $request)
    {
        $page_data = array("page_title" => "Item Wise Stock Report", "page_url" => "pharmacy/report/intra-store/item-wise-stock",'search_url'=>'pharmacy/report/intra-store/dept-wise-requisition');
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = Ph_intra_store_requisition::query();
            if($post_data['status'] != '')
            {
                $query->where(['status'=>$post_data['status']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('pharmacy/dept_wise_requisition',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('pharmacy/dept_wise_requisition',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function intra_store_stock_valuation(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        $page_data['category'] = DB::table('ph_category_masters')->select('id','name')->where('status',1)->get();
        $page_data['batch_item'] = DB::table('ph_grn_batches')->select('item_id','item_name')->where('status',1)->get();
        $page_data['intra_store'] = DB::table('ph_intra_stores')->select('id','name')->where('status',null)->get();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = Ph_intra_store_daily_stock::query();
            if($post_data['category_id'] != '')
            {
                $query->where(['status'=>$post_data['category_id']]);
            }
            if($post_data['item_id'] != '')
            {
                $query->where(['item_name'=>$post_data['item_id']]);
            }
            if($post_data['store_id'] != '')
            {
                $query->where(['intra_store_id'=>$post_data['store_id']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('pharmacy/intra_store_stock_valuation',['page_data'=>$page_data,'results'=>$results,'post_data'=>$post_data]);
        }
        else
        {
            return view('pharmacy/intra_store_stock_valuation',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function intra_store_current_stock(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        $page_data['category'] = DB::table('ph_category_masters')->select('id','name')->where('status',1)->get();
        $page_data['item'] = DB::table('ph_item_masters')->select('id','name')->where('status',1)->get();
        $page_data['intra_store'] = DB::table('ph_intra_stores')->select('id','name')->where('status',null)->get();
        if($post_data = $request->all())
        {
            $query = DB::table('ph_intra_store_batch_stocks');
            if($post_data['item_id'] != '')
            {
                $query->where(['ph_intra_store_batch_stocks.item_name'=>$post_data['item_id']]);
            }
            if($post_data['store_id'] != '')
            {
                $query->where(['ph_intra_store_batch_stocks.intra_store_id'=>$post_data['store_id']]);
            }
            $results = $query->select('ph_intra_store_batch_stocks.mrp as dep_batch_mrp','ph_intra_store_batch_stocks.ptr as dep_batch_ptr','loose_qty','sys_qty','ph_intra_store_batch_stocks.intra_store_id as dep_batch_intra_store_id','expiry_date','ph_intra_store_batch_stocks.item_name as dep_batch_item_name','ph_intra_store_batch_stocks.batch_no as dep_batch_batch_no','ph_intra_store_batch_stocks.unit as dep_batch_unit', // column select from ph_intra_store_batch_stocks table
            'ph_item_masters.ph_generic_name as item_ph_generic_name',  // columns from ph_grn_batch table
            'ph_intra_stores.name as ph_intra_stores_name'  // columns from ph_grn_batch table
            )
            ->leftjoin('ph_item_masters','ph_intra_store_batch_stocks.item_id','ph_item_masters.id')
            ->leftjoin('ph_intra_stores','ph_intra_store_batch_stocks.intra_store_id','ph_intra_stores.id')
            ->orderBy('ph_intra_store_batch_stocks.item_name','DESC')
            ->where('loose_qty','>',0)
            ->get();
            // $results = $query->select('ph_intra_store_batch_stocks.mrp as dep_batch_mrp','ph_intra_store_batch_stocks.ptr as dep_batch_ptr','loose_qty','sys_qty','ph_intra_store_batch_stocks.intra_store_id as dep_batch_intra_store_id','expiry_date','ph_intra_store_batch_stocks.item_name as dep_batch_item_name','ph_intra_store_batch_stocks.batch_no as dep_batch_batch_no','ph_intra_store_batch_stocks.unit as dep_batch_unit', // column select from ph_intra_store_batch_stocks table
            // 'ph_item_masters.ph_generic_name as item_ph_generic_name'  // columns from ph_grn_batch table
            // )
            // ->join('ph_item_masters','ph_intra_store_batch_stocks.item_id','ph_item_masters.id')
            // ->where('loose_qty','>',0)
            // ->orderBy('ph_intra_store_batch_stocks.item_name','DESC')->get();




            // $data = '';
            // $data .= '
            //     <table class="table" style="width:100%">
            //         <thead>
            //             <tr>
            //                 <th scope="col">dep_batch_ptr</th>
            //                 <th scope="col">dep_batch_unit</th>
            //                 <th scope="col">loose_qty</th>
            //                 <th scope="col">sys_qty</th>
            //             </tr>
            //         </thead>
            //         <tbody>
            // ';
            // foreach($results as $result){
            //     $looseQry = $result->loose_qty; settype($looseQry,'integer');
            //     $systemQty = ($result->sys_qty) ? $result->sys_qty : 0;
            //     $totalPQty += $systemQty;
            // $data .= '
            //      <tr>
            //         <td scope="col">'.$result->dep_batch_ptr.'</td>
            //         <td scope="col">'.$result->dep_batch_unit.'</td>
            //         <td scope="col">'.gettype($looseQry).' - '.$looseQry.' - '.$result->loose_qty.' - '.gettype($result->loose_qty).'</td>
            //         <td scope="col">'.$systemQty.'</td>
            //     </tr>
            // ';
            // }
            // $data .= '
            //     </tbody>
            //     </table>
            // ';
            // echo $data;
            // dd($results);
            return view('pharmacy/intra_store_current_stock',['page_data'=>$page_data,'results'=>$results,'post_data'=>$post_data]);
        }
        else
        {
            return view('pharmacy/intra_store_current_stock',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function intra_store_current_live_stock(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        
        $page_data['category'] = DB::table('ph_category_masters')->select('id','name')->where('status',1)->get();
        $page_data['item'] = DB::table('ph_item_masters')->select('id','name')->where('status',1)->get();
        $page_data['intra_store'] = DB::table('ph_intra_stores')->select('id','name')->where('status',null)->get();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['from_date']));
            $query = DB::table('ph_intra_store_batch_live_stocks as pisbls');
            if($post_data['item_id'] != '')
            {
                $query->where(['pisbls.item_name'=>$post_data['item_id']]);
            }
            if($post_data['store_id'] != '')
            {
                $query->where(['pisbls.ph_intra_store_id'=>$post_data['store_id']]);
            }
            $results = $query->select('pisbls.mrp as dep_batch_mrp','pisbls.ptr as dep_batch_ptr','loose_qty','sys_qty','pisbls.ph_intra_store_id as dep_batch_intra_store_id','expiry_date','pisbls.item_name as dep_batch_item_name','pisbls.batch_no as dep_batch_batch_no','pisbls.unit as dep_batch_unit', // column select from pisbls table
            'ph_item_masters.ph_generic_name as item_ph_generic_name',  // columns from ph_grn_batch table
            'ph_intra_stores.name as ph_intra_stores_name'  // columns from ph_grn_batch table
            )
            ->leftjoin('ph_item_masters','pisbls.ph_item_id','ph_item_masters.id')
            ->leftjoin('ph_intra_stores','pisbls.ph_intra_store_id','ph_intra_stores.id')
            ->orderBy('pisbls.item_name','DESC')
            ->where('pisbls.loose_qty','>',0)
            ->whereBetween('pisbls.created_at',[$from_date,$to_date])
            ->get();
            return view('pharmacy/intra_store_current_live_stock',['page_data'=>$page_data,'results'=>$results,'post_data'=>$post_data]);
        }
        else
        {
            return view('pharmacy/intra_store_current_live_stock',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function intra_store_issue_report(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        $page_data['category'] = DB::table('ph_category_masters')->select('id','name')->where('status',1)->get();
        $page_data['batch_item'] = DB::table('ph_grn_batches')->select('item_id','item_name')->where('status',1)->get();
        $page_data['intra_store'] = DB::table('ph_intra_stores')->select('id','name')->where('status',null)->get();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = Ph_intra_store_issue_to_patient_cart::query();
            if($post_data['item_id'] != '')
            {
                $query->where(['ph_intra_store_issue_to_patient_carts.item_name'=>$post_data['item_id']]);
            }
            if($post_data['store_id'] != '')
            {
                $query->where(['ph_intra_store_issue_to_patient_carts.store_id'=>$post_data['store_id']]);
            }
            if(@$post_data['ip_id'] != '')
            {
                $query->where(['ph_intra_store_issue_to_patient_carts.ip_id'=>@$post_data['ip_id']]);
            }
            // $results = $query->whereBetween('ph_intra_store_issue_to_patient_carts.created_at',[$from_date,$to_date])->orderBy('ph_intra_store_issue_to_patient_carts.id','DESC')->get();
            // $i=1;
            // foreach($results as $result)
            // {
            //     echo $i++.' - '.$result->id;
            //     echo "<br>";
            // }
            // dd($results);
            $results = $query
            ->select('ph_intra_store_issue_to_patient_carts.id as cart_row_id','ph_intra_store_issue_to_patient_carts.receipt_no as cart_receipt_no','ph_intra_store_issue_to_patient_carts.item_id as cart_item_id','ph_intra_store_issue_to_patient_carts.batch_no as cart_batch_no','ph_intra_store_issue_to_patient_carts.loose_quantity as cart_loose_quantity','ph_intra_store_issue_to_patient_carts.sale_item_amount as cart_sale_item_amount','ph_intra_store_issue_to_patient_carts.discount_amount as cart_discount_amount','ph_intra_store_issue_to_patient_carts.item_unit as cart_item_unit','ph_intra_store_issue_to_patient_carts.store_name as cart_store_name','ph_intra_store_issue_to_patient_carts.ip_id as cart_ip_id','ph_intra_store_issue_to_patient_carts.uh_id as cart_uh_id','ph_intra_store_issue_to_patient_carts.item_name as cart_item_name','ph_intra_store_issue_to_patient_carts.item_type_name as cart_item_type_name','ph_intra_store_issue_to_patient_carts.ph_schdule_drug_name as cart_ph_schdule_drug_name','ph_intra_store_issue_to_patient_carts.item_unit as cart_item_unit','ph_intra_store_issue_to_patient_carts.batch_no as cart_batch_no','ph_intra_store_issue_to_patient_carts.exp_date as cart_exp_date',
            'ph_intra_store_issue_to_patient_carts.sale_item_amount as cart_sale_item_amount','ph_intra_store_issue_to_patient_carts.discount_type_amt as cart_discount_type_amt','ph_intra_store_issue_to_patient_carts.discount_amount as cart_discount_amount',// select columns from ph_intra_store_issue_to_patient_carts table
            'ph_item_masters.hns_code as item_hns_code','ph_item_masters.sgst as item_sgst','ph_item_masters.cgst as item_cgst', // select columns from ph_item_masters table
            'ph_intra_store_batch_stocks.expiry_date as batch_expiry_date','ph_intra_store_batch_stocks.ptr as batch_ptr','ph_intra_store_batch_stocks.mrp as batch_mrp',  // select columns from ph_grn_batches table
            "ph_intra_store_issue_to_patients.patient_name as issue_patient_name"   // select column form ph_intra_store_issue_to_patients tables
            )
            ->join('ph_item_masters','ph_intra_store_issue_to_patient_carts.item_id','=','ph_item_masters.id')
            ->join('ph_intra_store_batch_stocks','ph_intra_store_issue_to_patient_carts.batch_id','=','ph_intra_store_batch_stocks.id')
            ->join('ph_intra_store_issue_to_patients','ph_intra_store_issue_to_patient_carts.receipt_no','=','ph_intra_store_issue_to_patients.receipt_no')
            ->where('ph_intra_store_issue_to_patient_carts.store_id','!=',null)
            ->whereBetween('ph_intra_store_issue_to_patient_carts.created_at',[$from_date,$to_date])->orderBy('ph_intra_store_issue_to_patient_carts.id','DESC')->get();
            
            return view('pharmacy/intra_store_issue_report',['page_data'=>$page_data,'results'=>$results,'post_data'=>$post_data]); 
            
        }
        else
        {
            return view('pharmacy/intra_store_issue_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
}
?>
