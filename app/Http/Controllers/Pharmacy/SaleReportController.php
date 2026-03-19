<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pharmacy\{
    Ph_sale,
    Ph_sales_cart,
    Ph_sale_return,
    Ph_sale_return_cart,
    Ph_grn_purchase_cart,
    Ph_grn_purchase,
    Ph_grn_batches,
    Ph_batch_transaction,
    Ph_department_wise_stock,
    Ph_intra_store_requisition,
    Ph_intra_store_requisition_cart,
    Ph_intra_store_request_against_issue,
    Ph_intra_store_request_against_issue_cart,
    Ph_intra_store_issue_to_patient_session_cart,
    Ph_intra_store_issue_to_patient_cart,
    Ph_intra_store_issue_to_patient,
    Ph_intra_store_user_wise,
    Ph_daily_stock,
};

// use App\Models\Pharmacy\{
//     Ph_consumption_adjustment,
//     Ph_grn_batches,
//     Ph_item_master, 
//     Ph_batch_transaction,
//     Ph_department_wise_stock,
//     Ph_intra_store_user_wise,
//     Ph_intra_store_requisition,
//     Ph_intra_store_requisition_session_cart,
//     Ph_intra_store_requisition_cart,
//     Ph_intra_store_request_against_issue_cart,
//     Ph_intra_store_request_against_issue,
//     Ph_direct_issue,
//     Ph_intra_direct_issue_session_cart,
//     Ph_intra_store_receive,
//     Ph_intra_store_receive_cart,
//     Ph_intra_store_batch_stock,
//     Ph_intra_store_current_stock,
//     Ph_intra_store_stock_transaction,

//     ,
//     Ph_intra_store_return_from_patient,
// };
use DB;
use Dompdf\Dompdf;
use PDF;
use QRCode;

error_reporting(0);
class SaleReportController extends Controller
{
    function patient_wise_sale(Request $request)
    {
        $page_data = array("page_title" => "Patient Wise Sale Report", "page_url" => "pharmacy/report/sale-report/patient-wise-sale","search_url"=>"pharmacy/report/sale-report/patient-wise-sale");
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $qry = Ph_sale::query();
            if($post_data['patient_id'] != '')
            {
                $qry->where(['opid_ipid'=>$post_data['patient_id']]);
            }
            if($post_data['bill_no'] != '')
            {
                if(substr($post_data['bill_no'],0,4)=='UNIB'){ 
                    $bill_no = str_replace(substr($post_data['bill_no'],0,10),'',$post_data['bill_no']);
                    $qry->where(['id'=>$bill_no]);
                }
                else
                {
                    $qry->where(['timestamp'=>$post_data['bill_no']]);
                }
            }
            if($post_data['receipt_no'] != '')
            {
                $receipt_no = str_replace(substr($post_data['receipt_no'],0,9),'',$post_data['receipt_no']);
                $qry->where(['id'=>$receipt_no]);
            }
            if($post_data['user_id'] != '')
            {
                $qry->where(['created_by_id'=>$post_data['user_id']]);
            }
            $results = $qry->whereBetween('created_at',[$from_date,$to_date])->where(['status'=>1])->orderBy('id','ASC')->get();
            // $from_date = date("d-m-Y", strtotime($post_data['from_date']));
            // $to_date = date("d-m-Y", strtotime($post_data['to_date']));
            // $results = Ph_sale::where('bill_date','>=',$from_date)->where('bill_date','<=',$to_date)->orderBy('id','ASC')->get();
            
            return view('pharmacy/patient_wise_sale',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $page_data = array("page_title" => "Patient Wise Sale Report", "page_url" => "pharmacy/report/sale-report/patient-wise-sale","search_url"=>"pharmacy/report/sale-report/patient-wise-sale");
            $results = array();
            return view('pharmacy/patient_wise_sale',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function department_wise_sale(Request $request)
    {
        $results['store'] = get_array_results('ph_intra_stores');
        $results['user'] = get_active_record_array_results('users');
        $page_data = get_current_page_data();
        $results['response'] = [];
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $qry = Ph_intra_store_request_against_issue_cart::query();
            if($post_data['intra_store_id'] != '')
            {
                $qry->where(['intra_store_id'=>$post_data['intra_store_id']]);
            }
            if($post_data['user_id'] != '')
            {
                $qry->where(['created_by_id'=>$post_data['user_id']]);
            }
            $results['response'] = $qry->whereBetween('created_at',[$from_date,$to_date])
                                       ->groupBy('intra_store_id')
                                       ->selectRaw('sum(mrp) as total_mrp, intra_store_name')
                                       ->orderBy('id','ASC')->get();
            return view('pharmacy/department_wise_sale',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            return view('pharmacy/department_wise_sale',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function patient_ledger_sale(Request $request)
    {
        $results['store'] = get_array_results('ph_intra_stores');
        $results['user'] = get_active_record_array_results('users');
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            // dd($post_data);
            $issue = Ph_intra_store_issue_to_patient::query();
            $sale = Ph_sale::query();
            if($post_data['module_id'])
            {
                $issue->where(['ip_id'=>$post_data['module_id']]);
                $sale->where(['opid_ipid'=>$post_data['module_id']]);
            }
            if($post_data['patient_name'])
            {
                $issue->where(['patient_name'=>$post_data['patient_name']]);
                $sale->where(['patient_name'=>$post_data['patient_name']]);
            }
            if($post_data['issue_type']=='pharmacy_issue')
            {
                $response['sale'] = $sale->orderBy('id','ASC')->get();
                $response['issue'] = [];
            }
            if($post_data['issue_type']=='intra_store_issue')
            {
                $response['issue'] = $issue->orderBy('id','ASC')->get();
                $response['sale'] = [];
            }
            if($post_data['issue_type']=='')
            {
                $response['sale'] = $sale->orderBy('id','ASC')->get();
                $response['issue'] = $issue->orderBy('id','ASC')->get();
            }
            return view('pharmacy/patient_ledger_sale',['results'=>$results,'response'=>$response,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $response['issue'] = []; $response['sale'] = [];
            return view('pharmacy/patient_ledger_sale',['results'=>$results,'page_data'=>$page_data,'response'=>$response]);
        }
    }
    function out_standing(Request $request)
    {
        $results['issue'] = Ph_intra_store_issue_to_patient::get();
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            return view('pharmacy/report_out_standing',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            return view('pharmacy/report_out_standing',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function profit_loss(Request $request)
    {
        $results = [];
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $page_data['sale'] = Ph_sales_cart::whereBetween('created_at',[$from_date,$to_date])->get();
            $page_data['purchase'] = Ph_grn_purchase_cart::whereBetween('created_at',[$from_date,$to_date])->get();
            return view('pharmacy/report_profit_loss',['page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $page_data['sale'] = []; $page_data['purchase'] = [];
            return view('pharmacy/report_profit_loss',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function pharmacy_store_stock_valuation(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        $page_data['category'] = DB::table('ph_category_masters')->select('id','name')->where('status',1)->get();
        $page_data['batch_item'] = DB::table('ph_grn_batches')->select('item_id','item_name')->where('status',1)->get();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = Ph_daily_stock::query();
            if($post_data['category_id'] != '')
            {
                $query->where(['status'=>$post_data['category_id']]);
            }
            if($post_data['item_id'] != '')
            {
                $query->where(['item_name'=>$post_data['item_id']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','ASC')->get();
            return view('pharmacy/report_pharmacy_store_stock_valuation',['page_data'=>$page_data,'results'=>$results,'post_data'=>$post_data]);
        }
        else
        {
            return view('pharmacy/report_pharmacy_store_stock_valuation',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function pharmacy_write_off(Request $request)
    {
        $results['store'] = get_array_results('ph_intra_stores');
        $results['item'] = get_active_record_array_results('ph_item_masters');
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            return view('pharmacy/report_pharmacy_write_off',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            return view('pharmacy/report_pharmacy_write_off',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function purchase_return_gst_report(Request $request)
    {
        if($post_data = $request->all())
        {
            $from_date = date("d-m-Y", strtotime($post_data['from_date']));
            $to_date = date("d-m-Y", strtotime($post_data['to_date']));
            $page_data = array("page_title" => "Purchase & Return GST", "page_url" => "pharmacy/report/purchase-return-gst-report",'search_url'=>'pharmacy/report/purchase-return-gst-report');
            $results = Ph_grn_purchase::where('add_date','>=',$from_date)->where('add_date','<=',$to_date)->orderBy('id','ASC')->get();
            return view('pharmacy/purchase_return_gst_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $page_data = array("page_title" => "Purchase & Return GST", "page_url" => "pharmacy/report/purchase-return-gst-report",'search_url'=>'pharmacy/report/purchase-return-gst-report');
            $results = array();
            return view('pharmacy/purchase_return_gst_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function daily_pharmacy_collection(Request $request)
    {
        if($post_data = $request->all())
        {
            $page_data = array("page_title" => "Daily Collection Report", "page_url" => "pharmacy/report/sale-report/patient-wise-sale","search_url"=>"pharmacy/report/sale-report/patient-wise-sale");
            $from_date = date("Y-m-d H:i:00", strtotime($post_data['from_date'].' '.$post_data['from_hours'].':'.$post_data['from_minutes']));
            $to_date = date("Y-m-d H:i:59", strtotime($post_data['to_date'].' '.$post_data['to_hours'].':'.$post_data['to_minutes']));
            $qry = Ph_sale::query();
            $return = Ph_sale_return::query();
            // if receipt number is not empty
            if($post_data['patient_id'] != '')
            {
                $qry->where(['member_code'=>$post_data['patient_id']]);
                $return->where(['member_code'=>$post_data['patient_id']]);
            }
            // if member id is not empty
            if($post_data['payment_mode'] != '')
            {
                $qry->where(['payment_mode'=>$post_data['payment_mode']]);
                // $return->where(['payment_mode'=>$post_data['payment_mode']]);
            }
            // if hsn is not empty
            if($post_data['patient_name'] != '')
            {
                $qry->where(['patient_name'=>$post_data['patient_name']]);
                $return->where(['patient_name'=>$post_data['patient_name']]);
            }
            // if department is not empty
            if($post_data['user_id'] != '')
            {
                $qry->where(['created_by_id'=>$post_data['user_id']]);
                $return->where(['created_by_id'=>$post_data['user_id']]);
            }
            $sale_returns = $return->whereDate('created_at','>=',$from_date)->whereDate('created_at','<=',$to_date)->orderBy('id','ASC')->get();
            $results = $qry->whereDate('created_at','>=',$from_date)->whereDate('created_at','<=',$to_date)->orderBy('id','ASC')->where(['status'=>1])->get();
            return view('pharmacy/daily_pharmacy_collection',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data,'sale_returns'=>$sale_returns]);

        }
        else
        {
            $page_data = array("page_title" => "Daily Collection Report", "page_url" => "pharmacy/report/sale/daily-pharmacy-collection","search_url"=>"pharmacy/report/sale/daily-pharmacy-collection");
            $results = array();
            return view('pharmacy/daily_pharmacy_collection',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function sale_and_return_gst(Request $request)
    {
        $page_data = array("page_title" => "Sale & Return GST", "page_url" => "pharmacy/report/sale/sale-return-gst","search_url"=>"pharmacy/report/sale/sale-return-gst");
        $results = array(); $sale_returns = array();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $sale = DB::table('ph_sales_carts');//Ph_sales_cart::query();
            $return = DB::table('ph_sale_return_carts');//Ph_sale_return_cart::query();
            // if receipt number is not empty
            if($post_data['receipt_no'] != '')
            {
                $receipt_no = str_replace(substr($post_data['receipt_no'],0,9),'',$post_data['receipt_no']);
                $row = Ph_sale::select('id','receipt_no')->where('id',$receipt_no)->first();
                $sale->where(['ph_sales_carts.receipt_no'=>$row->receipt_no]);
                // $sale->where(['receipt_no'=>$post_data['receipt_no']]);
                $return->where(['sale_return_receipt_no'=>$post_data['receipt_no']]);
            }
            // if member id is not empty
            if($post_data['member_code'] != '')
            {
                $sale->where(['ph_sales_carts.patient_id'=>$post_data['member_code']]);
                $return->where(['patient_id'=>$post_data['member_code']]);
            }
            // if hsn is not empty
            if($post_data['hsn_code'] != '')
            {
                $sale->where(['ph_sales_carts.hsn_code'=>$post_data['hsn_code']]);
                $return->where(['hsn_code'=>$post_data['hsn_code']]);
            }
            // if department is not empty
            if($post_data['department_id'] != '')
            {
                //$sale->where('receipt_no',$post_data['receipt_no']);
            }
            // if schedule drug is not empty
            if($post_data['schedule_drug_id'] != '')
            {
                $sale->where('ph_sales_carts.ph_schdule_drug_id',$post_data['schedule_drug_id']);
                $return->where('ph_schdule_drug_id',$post_data['schedule_drug_id']);
            }
            // if item_id is not empty
            if($post_data['item_id'] != '')
            {
                $sale->where('ph_sales_carts.item_id',$post_data['item_id']);
                $return->where('item_id',$post_data['item_id']);
            }
            // if sgst is not empty
            if($post_data['sgst'] != '')
            {
                $sale->where('ph_sales_carts.item_sgst',$post_data['sgst']);
                $return->where('item_sgst',$post_data['sgst']);
            }
            // if sgst is not empty
            if($post_data['cgst'] != '')
            {
                $sale->where('ph_sales_carts.item_cgst',$post_data['cgst']);
                $return->where('item_cgst',$post_data['cgst']);
            }
            if($post_data['transaction_type'] == 'all')
            {
                $sale_cart = $sale
                            ->select('ph_sales.id as ph_sale_id','ph_sales.receipt_no as ph_sale_receipt_no','ph_sales.patient_name as ph_sale_patient_name','ph_sales.timestamp as ph_sale_timestamp','ph_sales.opid_ipid as ph_sale_opid_ipid','ph_sales_carts.item_id as cart_item_id','ph_sales_carts.receipt_no as cart_receipt_no','item_cgst','item_sgst','sale_item_amount','discount_amount','loose_quantity','ph_sales_carts.opid_ipid as cart_opid_ipid','ph_sales_carts.created_at as cart_created_at','ph_sales_carts.item_name as cart_item_name','ph_schdule_drug_name','hsn_code','ph_sales_carts.batch_no as cart_batch_no','exp_date','loose_quantity','item_unit')
                            ->join('ph_sales','ph_sales_carts.receipt_no','=','ph_sales.receipt_no')
                            // ->leftJoin('ph_grn_batches','ph_sales_carts.item_id','=','ph_grn_batches.item_id')
                            // ->where('ph_sales_carts.batch_no','AB24056')
                            ->whereDate('ph_sales_carts.created_at','>=',$from_date)->whereDate('ph_sales_carts.created_at','<=',$to_date)->orderBy('ph_sales_carts.id','ASC')->get();
                            // ,'ph_grn_batches.ptr as batch_ptr','ph_grn_batches.mrp as batch_mrp',
                $sale_returns = $return->select('item_id','sale_return_receipt_no','sale_item_amount','item_cgst','item_sgst','item_mrp','sale_tax_amt','return_loose_qty','patient_id','created_at','item_name','hsn_code','batch_no','exp_date','return_loose_qty','discount_amount','item_unit')->whereDate('created_at','>=',$from_date)->whereDate('created_at','<=',$to_date)->orderBy('id','ASC')->get();
            }
            if($post_data['transaction_type'] == 'sale')
            {
                $sale_cart = $sale
                            ->select('ph_sales.id as ph_sale_id','ph_sales.receipt_no as ph_sale_receipt_no','ph_sales.patient_name as ph_sale_patient_name','ph_sales.timestamp as ph_sale_timestamp','ph_sales.opid_ipid as ph_sale_opid_ipid','ph_sales_carts.item_id as cart_item_id','ph_sales_carts.receipt_no as cart_receipt_no','item_cgst','item_sgst','sale_item_amount','discount_amount','loose_quantity','ph_sales_carts.opid_ipid as cart_opid_ipid','ph_sales_carts.created_at as cart_created_at','ph_sales_carts.item_name as cart_item_name','ph_schdule_drug_name','hsn_code','ph_sales_carts.batch_no as cart_batch_no','exp_date','loose_quantity','item_unit') 
                            ->join('ph_sales','ph_sales_carts.receipt_no','=','ph_sales.receipt_no')
                            // ->leftJoin('ph_grn_batches','ph_sales_carts.item_id','=','ph_grn_batches.item_id')
                            ->whereDate('ph_sales_carts.created_at','>=',$from_date)->whereDate('ph_sales_carts.created_at','<=',$to_date)->orderBy('ph_sales_carts.id','ASC')->get();
                            // ,'ph_grn_batches.ptr as batch_ptr','ph_grn_batches.mrp as batch_mrp',
            }
            if($post_data['transaction_type'] == 'sale_return')
            {
                $sale_returns = $return->select('item_id','sale_return_receipt_no','sale_item_amount','item_cgst','item_sgst','item_mrp','sale_tax_amt','return_loose_qty','patient_id','created_at','item_name','hsn_code','batch_no','exp_date','return_loose_qty','discount_amount','item_unit')->whereDate('created_at','>=',$from_date)->whereDate('created_at','<=',$to_date)->orderBy('id','ASC')->get();
            }
            ######### make array response data
            $response_data = [];
            // dd($sale_cart);
            foreach($sale_cart as $grn_cart)
            {
                
                $batch = DB::table('ph_grn_batches')->select('item_id','batch_no','expiry_date','ptr','mrp')->where('batch_no',@$grn_cart->cart_batch_no)->first();
                // dd($batch);
                $rate = $grn_cart->sale_item_amount;
                $cgst_amt = $rate * $grn_cart->item_cgst/100;
                $sgst_amt = $rate * $grn_cart->item_sgst/100;
                $pack_ptr_amount = (@$batch->ptr/$grn_cart->item_unit) * $grn_cart->loose_quantity;

                if(substr($grn_cart->ph_sale_timestamp,0,4)=='UNIB')
                { 
                    $bill_no =  substr($grn_cart->ph_sale_timestamp,0,11).$grn_cart->ph_sale_id;
                }
                else
                {
                    $bill_no =  $grn_cart->ph_sale_timestamp;
                }
                $itemUnit = (@$grn_cart->item_unit) ? $grn_cart->item_unit : 1;
                $response_data[] = [
                    'bill_no' =>$bill_no,
                    'receipt_no'=>substr($grn_cart->ph_sale_receipt_no,0,9).$grn_cart->ph_sale_id,
                    'patient_name'=>$grn_cart->ph_sale_patient_name,
                    'patient_id' => ($grn_cart->ph_sale_opid_ipid=='') ? $grn_cart->ph_sale_opid_ipid : $grn_cart->ph_sale_opid_ipid,
                    'receipt_date'=>$grn_cart->cart_created_at,
                    'particulars' => $grn_cart->cart_item_name,
                    'unit'=> $itemUnit,
                    'drug_name'=>$grn_cart->ph_schdule_drug_name,
                    'hsn_code'=>$grn_cart->hsn_code,
                    'batch_no'=>$grn_cart->cart_batch_no,
                    'exp_date'=>$grn_cart->exp_date,
                    'loose_qty'=>$grn_cart->loose_quantity,
                    'batch_ptr'=>$batch->ptr,
                    'pack_ptr_amt'=>$pack_ptr_amount,
                    'batch_mrp'=>$batch->mrp,
                    // 'total_amount'=>$grn_cart->sale_item_amount - $grn_cart->discount_amount,
                    'total_amount'=>($batch->mrp / $itemUnit) * $grn_cart->loose_quantity, // new candition added by sandeep sir and susil sir required
                    'discount_amount'=>($grn_cart->discount_amount=='') ? 0 : $grn_cart->discount_amount,
                    'tax_amount'=> $rate- ($cgst_amt + $sgst_amt),
                    'cgst'=>$grn_cart->item_cgst,
                    'cgst_amount'=>$cgst_amt,
                    'sgst'=>$grn_cart->item_sgst,
                    'igst_amt'=>$sgst_amt,
                    'total_tax'=>$grn_cart->item_cgst + $grn_cart->item_sgst,
                    'total_tax_amt'=>$cgst_amt + $sgst_amt,
                    'loose_amount'=>$grn_cart->sale_item_amount,

                ];
            }
            ######### get data from api
            if(check_search_date($from_date,$to_date)=='success')
            {
                $sale_cart_response = get_recycle_bin_data($post_data,'get_ph_sale_carts');
                if($sale_cart_response)
                {
                    $sale_cart_response = $sale_cart_response;
                }
                else
                {
                    $sale_cart_response = [];
                }
            }
            else
            {
                $sale_cart_response = [];
            }
            $results = array_merge($sale_cart_response,$response_data);
            return view('pharmacy/sale_and_return_gst',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data,'sale_returns'=>$sale_returns]);
        }
        else
        {
            
            
            return view('pharmacy/sale_and_return_gst',['results'=>$results,'page_data'=>$page_data,'sale_returns'=>$sale_returns]);
        }
    }
    function doctor_wise_sale_report(Request $request)
    {
        $page_data = get_current_page_data();
        $results = array(); $sale_returns = array();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = Ph_sale::query();
            
            if($post_data['doctor_id'] != '')
            {
                $query->where(['doctor_code'=>$post_data['doctor_id']]);
            }
           
            $results = $query->whereDate('created_at','>=',$from_date)->whereDate('created_at','<=',$to_date)->orderBy('id','ASC')->orderBy('id','ASC')->get();
            return view('pharmacy/doctor_wise_sale_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            return view('pharmacy/doctor_wise_sale_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function pharmacy_current_stock(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        $page_data['category'] = DB::table('ph_category_masters')->select('id','name')->where('status',1)->get();
        $page_data['item'] = DB::table('ph_item_masters')->select('id','name')->where('status',1)->get();
        $page_data['intra_store'] = DB::table('ph_intra_stores')->select('id','name')->where('status',null)->get();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['to_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = DB::table('ph_batch_live_stocks as pbls');
            if($post_data['item_id'] != '')
            {
                $query->where(['ph_item_id'=>$post_data['item_id']]);
            }
            $results = $query->select('pbls.mrp as batch_mrp','pbls.ptr as batch_ptr','loose_qty','expiry_date','pbls.unit as batch_unit','pbls.item_name as batch_item_name','pbls.batch_no as batch_batch_no' // columns from ph_grn_batch table
            ,'ph_item_masters.ph_generic_name as item_ph_generic_name'  // columns from ph_grn_batch table
            )
                            ->join('ph_item_masters','pbls.ph_item_id','ph_item_masters.id')
                            ->groupBy('pbls.batch_no')
                            ->orderBy('pbls.item_name','ASC')->whereBetween('pbls.created_at',[$from_date,$to_date])->get();
            return view('pharmacy/pharmacy_current_stock',['page_data'=>$page_data,'results'=>$results,'post_data'=>$post_data]);
        }
        else
        {
            return view('pharmacy/pharmacy_current_stock',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function pharmacy_live_stock(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        $page_data['category'] = DB::table('ph_category_masters')->select('id','name')->where('status',1)->get();
        $page_data['item'] = DB::table('ph_item_masters')->select('id','name')->where('status',1)->get();
        $page_data['intra_store'] = DB::table('ph_intra_stores')->select('id','name')->where('status',null)->get();
        if($post_data = $request->all())
        {
            $query = Ph_grn_batches::query();
            if($post_data['item_id'] != '')
            {
                $query->where(['item_name'=>$post_data['item_id']]);
            }
            $results = $query->select('ph_grn_batches.mrp as batch_mrp','ph_grn_batches.ptr as batch_ptr','loose_qty','expiry_date','ph_grn_batches.unit as batch_unit','ph_grn_batches.item_name as batch_item_name','ph_grn_batches.batch_no as batch_batch_no' // columns from ph_grn_batch table
            ,'ph_item_masters.ph_generic_name as item_ph_generic_name'  // columns from ph_grn_batch table
            )
                            ->join('ph_item_masters','ph_grn_batches.item_id','ph_item_masters.id')
                            ->orderBy('ph_grn_batches.item_name','ASC')->get();
            return view('pharmacy/pharmacy_live_stock',['page_data'=>$page_data,'results'=>$results,'post_data'=>$post_data]);
        }
        else
        {
            return view('pharmacy/pharmacy_live_stock',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function pharmacy_department_issue_report(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            // $query = Ph_intra_store_request_against_issue_cart::query();
            $query = DB::table('ph_intra_store_request_against_issue_carts as pisraic');
            if($post_data['item_id'] != '')
            {
                $query->where(['pisraic.item_id'=>$post_data['item_id']]);
            }
            if($post_data['intra_store_id'] != '')
            {
                $query->where(['pisraic.intra_store_id'=>$post_data['intra_store_id']]);
            }
            if($post_data['issue_type'] != '')
            {
                $query->where(['pisrai.type'=>$post_data['issue_type']]);
            }
            $query->select('*')
                    ->leftJoin('ph_intra_store_request_against_issues as pisrai', 'pisraic.requisition_no', '=', 'pisrai.requisition_no');
            $results = $query->whereDate('pisraic.created_at','>=',$from_date)->whereDate('pisraic.created_at','<=',$to_date)->where('pisraic.status',1)->groupBy('pisraic.id')->orderBy('pisraic.id','ASC')->get();
            return view('pharmacy/pharmacy_department_issue_report',['page_data'=>$page_data,'results'=>$results,'post_data'=>$post_data]);
        }
        else
        {
            return view('pharmacy/pharmacy_department_issue_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
}
// select count(pisraic.id)  from `ph_intra_store_request_against_issue_carts` as `pisraic` LEFT join `ph_intra_store_request_against_issues` as `pisrai` on `pisraic`.`requisition_no` = `pisrai`.`requisition_no` where pisraic.created_at >= '2024-09-28 00:00:00' and pisraic.created_at <= '2024-09-28 23:59:59' order by `pisraic`.`id` asc;
?>
