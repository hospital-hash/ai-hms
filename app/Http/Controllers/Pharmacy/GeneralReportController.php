<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pharmacy\{
    Ph_grn_batches,
    Ph_counter_collection,
    Ph_sales_cart,
    Ph_sale,
    Ph_intra_store_request_against_issue,
    Ph_batch_transaction,
    Ph_intra_store_stock_transaction,
    Ph_intra_store_batch_stock
};
use DB;
use Dompdf\Dompdf;
use PDF;
use QRCode;


class GeneralReportController extends Controller
{
    function pharmacy_counter_collection(Request $request)
    {
        if($post_data = $request->all())
        {
            $page_data = array("page_title" => "Pharmacy Counter Collection", "page_url" => "pharmacy/report/general-report/pharmacy-counter-collection","search_url"=>"pharmacy/report/general-report/pharmacy-counter-collection");
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = Ph_counter_collection::query();
            if($post_data['user_id'] != '')
            {
                $query->where(['user_id'=>$post_data['user_id']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('pharmacy/pharmacy_counter_collection',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $page_data = array("page_title" => "Pharmacy Counter Collection", "page_url" => "pharmacy/report/general-report/pharmacy-counter-collection","search_url"=>"pharmacy/report/general-report/pharmacy-counter-collection");
            $results = array();
            return view('pharmacy/pharmacy_counter_collection',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function pharmacy_counter_collection_invoice(Request $request, $id, $timestamps)
    {
        $page_data = get_current_page_data();
        $result = Ph_counter_collection::where(['id'=>$id,'timestamp'=>$timestamps])->first();
        if($result)
        {
            return view('pharmacy/pharmacy_counter_collection_invoice',['result'=>$result,'page_data'=>$page_data]);
        }
        else
        {
            return redirect()->back()->with('error','Invalid URL.');
        }
    }
    
    function purchase_return_gst_report(Request $request)
    {
        if($post_data = $request->all())
        {
            $from_date = date("d-m-Y", strtotime($post_data['from_date']));
            $to_date = date("d-m-Y", strtotime($post_data['to_date']));
            $page_data = array("page_title" => "Purchase & Return GST", "page_url" => "pharmacy/report/purchase-return-gst-report",'search_url'=>'pharmacy/report/purchase-return-gst-report');
            $results = Ph_grn_purchase::where('add_date','>=',$from_date)->where('add_date','<=',$to_date)->orderBy('id','DESC')->get();
            return view('pharmacy/purchase_return_gst_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $page_data = array("page_title" => "Purchase & Return GST", "page_url" => "pharmacy/report/purchase-return-gst-report",'search_url'=>'pharmacy/report/purchase-return-gst-report');
            $results = array();
            return view('pharmacy/purchase_return_gst_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function pharmacy_expiry_stock(Request $request)
    {
        $page_data = get_current_page_data();
        
        if($post_data = $request->all())
        {
            $results = Ph_grn_batches::get();
            return view('pharmacy/pharmacy_expiry_stock',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('pharmacy/pharmacy_expiry_stock',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function intra_store_expiry_stock(Request $request)
    {
        $page_data = get_current_page_data();
       
        if($post_data = $request->all())
        {
            $query = Ph_intra_store_batch_stock::query();
            if($post_data['intra_store_id'] != '')
            {
                $query->where(['intra_store_id'=>$post_data['intra_store_id']]);
            }
            $results = $query->orderBy('id','DESC')->get();
            return view('pharmacy/intra_store_expiry_stock',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('pharmacy/intra_store_expiry_stock',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function pharmacy_issue_pipe_line(Request $request)
    {
        $page_data = get_current_page_data();
       
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $qry = Ph_intra_store_request_against_issue::query();
            if($post_data['request_no'] != '')
            {
                $qry->where(['requisition_no'=>$post_data['request_no']]);
            }
            if($post_data['issue_type'] != '')
            {
                $qry->where(['issue_type'=>$post_data['issue_type']]);
            }
            if($post_data['intra_store_id'] != '')
            {
                $qry->where(['to_department_id'=>$post_data['intra_store_id']]);
            }
            $results = $qry->whereBetween('created_at',[$from_date,$to_date])->where(['status'=>0])->orderBy('id','DESC')->get();
            return view('pharmacy/pharmacy_issue_pipe_line',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('pharmacy/pharmacy_issue_pipe_line',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function pharmacy_batch_transactions(Request $request)
    {
        $page_data = get_current_page_data();
       
        if($post_data = $request->all())
        {
            // $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            // $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            if($post_data['item_name']=='' && $post_data['batch_no']=='')
            {
                return redirect()->back()->with('error','Please Enter Item Name or Batch No');
            }
            $qry = Ph_batch_transaction::query();
            if($post_data['item_name'] != '')
            {
                $qry->where(['item_name'=>$post_data['item_name']]);
            }
            if($post_data['batch_no'] != '')
            {
                $qry->where(['batch_no'=>$post_data['batch_no']]);
            }
            $results = $qry->orderBy('id','DESC')->get();
            return view('pharmacy/pharmacy_batch_transactions',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('pharmacy/pharmacy_batch_transactions',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function pharmacy_intra_store_batch_transactions(Request $request)
    {
        $page_data = get_current_page_data();
       
        if($post_data = $request->all())
        {
            // $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            // $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            
            if($post_data['item_name']=='' && $post_data['batch_no']=='')
            {
                return redirect()->back()->with('error','Please Enter Item Name or Batch No');
            }
            $qry = Ph_intra_store_stock_transaction::query();
            if($post_data['item_name'] != '')
            {
                $qry->where(['item_name'=>$post_data['item_name']]);
            }
            if($post_data['batch_no'] != '')
            {
                $qry->where(['batch_no'=>$post_data['batch_no']]);
            }
            if($post_data['intra_store_id'] != '')
            {
                $qry->where(['store_id'=>$post_data['intra_store_id']]);
            }
            $results = $qry->orderBy('id','DESC')->get();
            return view('pharmacy/pharmacy_intra_store_batch_transactions',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('pharmacy/pharmacy_intra_store_batch_transactions',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function department_consump_adjustment(Request $request, $type)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $data = DB::table('ph_consumption_adjustments');
            if(@$post_data['adjust_type'] != '')
            {
                $data->where(['ph_consumption_adjustments.adjustment_type'=>@$post_data['adjust_type']]);
            }
            if(@$post_data['item_id'] != '')
            {
                $data->where(['ph_consumption_adjustments.item_id'=>@$post_data['item_id']]);
            }
            if(@$post_data['user_id'] != '')
            {
                $data->where(['ph_consumption_adjustments.user_id'=>@$post_data['user_id']]);
            }
            
            if($type=='pharmacy')
            {
                $data = $data->select('ph_consumption_adjustments.id as cons_id','adjustment_type','adjustment_for','department','department_type','ph_consumption_adjustments.item_id as ca_item_id','batch_id','ph_consumption_adjustments.batch_no as ca_batch_no','adjustment_qty','user_name','ph_consumption_adjustments.created_at as ca_created_at', // select row from ph_consumption_adjustments table
                'mrp','sale_rs','ptr','item_name','unit','expiry_date'  // select row from ph_grn_batches table
                )
                        ->join('ph_grn_batches','ph_consumption_adjustments.batch_no','=','ph_grn_batches.batch_no')
                        ->where('ph_consumption_adjustments.adjustment_for','!=','intraStore')
                        // ->orwhere('ph_consumption_adjustments.adjustment_for','=',null)
                        // ->orWhereNull('ph_consumption_adjustments.adjustment_for')
                        ->whereBetween('ph_consumption_adjustments.created_at',[$from_date,$to_date])->get();
            }
            if($type=='department')
            {
                if(@$post_data['intra_store_id'] != '')
                {
                    $data->where(['ph_consumption_adjustments.department_id'=>@$post_data['intra_store_id']]);
                }
                $data = $data->select('adjustment_type','adjustment_for','department','department_type','ph_consumption_adjustments.item_id as ca_item_id','batch_id','ph_consumption_adjustments.batch_no as ca_batch_no','adjustment_qty','user_name','ph_consumption_adjustments.created_at as ca_created_at', // select row from ph_consumption_adjustments table
                'mrp','sale_rs','ptr','item_name','unit','expiry_date'  // select row from ph_grn_batches table
                )
                        ->join('ph_grn_batches','ph_consumption_adjustments.batch_no','=','ph_grn_batches.batch_no')
                        ->where(['adjustment_for'=>'intraStore'])->whereBetween('ph_consumption_adjustments.created_at',[$from_date,$to_date])->get();
            }
            ######### make array response data
            $results = [];
            foreach($data as $value)
            {
                $results[] = [
                    'adjustment_type'=>$value->adjustment_type,
                    'department'=>$value->department,
                    'department_type'=>$value->department_type,
                    'item_name'=>$value->item_name,
                    'unit'=>$value->unit,
                    'batch_no'=>$value->ca_batch_no,
                    'expiry_date'=>$value->expiry_date,
                    'adjustment_qty'=>$value->adjustment_qty,
                    'user_name'=>$value->user_name,
                    'created_at'=>$value->ca_created_at,
                ];
            }
            return view('pharmacy/department_consump_adjustment',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data,'type'=>$type]);
        }
        else
        {
            return view('pharmacy/department_consump_adjustment',['page_data'=>$page_data,'type'=>$type]);
        }
    }
}
?>
