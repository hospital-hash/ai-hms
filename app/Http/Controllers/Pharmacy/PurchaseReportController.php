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
use App\Models\Pharmacy\Ph_grn_purchase_cart;
use App\Models\Pharmacy\Ph_grn_purchase;
use App\Models\Pharmacy\Ph_grn_batches;
use App\Models\Pharmacy\Ph_grn_return;
use App\Models\Pharmacy\Ph_grn_return_cart;

use DB;
use Dompdf\Dompdf;
use PDF;
use QRCode;


class PurchaseReportController extends Controller
{
    function purchase_report(Request $request)
    {
        $page_data = array("page_title" => "Pharmacy Purchase Report", "page_url" => "pharmacy/report/purchase-report",'search_url'=>'pharmacy/report/purchase-report');
        if($post_data = $request->all())
        {
            // $from_date = date("d-m-Y", strtotime($post_data['from_date']));
            // $to_date = date("d-m-Y", strtotime($post_data['to_date']));
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            
            $qry = Ph_grn_purchase::query();
            if($post_data['grn_no'] != '')
            {
                $qry->where(['grn_no'=>$post_data['grn_no']]);
            }
            if($post_data['invoice_no'] != '')
            {
                $qry->where(['invoice_number'=>$post_data['invoice_no']]);
            }
            if($post_data['vendor_id'] != '')
            {
                $qry->where(['vendor_id'=>$post_data['vendor_id']]);
            }
             
            $results = $qry->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('pharmacy/purchase_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('pharmacy/purchase_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function purchase_return_gst_report(Request $request)
    {
        // $output = '';
        // $results = Ph_grn_purchase::get();
        // $results1 = DB::table('ph_grn_purchase_carts')->select('receipt_no','order_id','grn_no', 'add_date', 'vendor_id','invoice_number','item_type')->groupBy('add_date')->get();
        // $carts = Ph_grn_purchase_cart::query();
        // $grouped = $carts->groupBy('add_date');
        
        // echo "<pre>";print_r($results1);
        // dd($grouped->get());
    //     $output .= '
    //     <table class="table">
    //     <thead>
    //       <tr>
    //         <th width="25%" scope="col">receipt No</th>
    //         <th width="25%" scope="col">Vendor ID</th>
    //         <th width="25%" scope="col">Grn No</th>
    //         <th width="25%" scope="col">Add Date</th>
    //         <th width="25%" scope="col">Invoice No</th>
    //       </tr>
    //     </thead>
    //     <tbody>';
    //     foreach($results as $result){
    //         $results1 = DB::table('ph_grn_purchase_carts')->where('receipt_no',$result->receipt_no)->select('receipt_no','order_id','grn_no', 'add_date', 'vendor_id','invoice_number','item_type')->get();
    //     $output .= '
    //       <tr>
    //        <th width="25%">'.$result->receipt_no.'</th>
    //         <th width="25%">'.$result->vendor_id.'</th>
    //         <td width="25%">'.$result->grn_no.'</td>
    //         <td width="25%">'.$result->add_date.'</td>
    //         <td width="25%">'.$result->invoice_number.'</td>
    //       </tr>
    //       <tr>
    //         <td>
    //             <table class="table">
    //                 <thead>
    //                 <tr>
    //                     <th scope="col">receipt_no</th>
    //                     <th scope="col">order_id</th>
    //                     <th scope="col">grn_no</th>
    //                     <th scope="col">add_date</th>
    //                     <th scope="col">vendor_id</th>
    //                     <th scope="col">invoice_number</th>
    //                 </tr>
    //                 </thead>
    //                 <tbody>';
    //                 foreach($results1 as $result1){
    //                     if($result->receipt_no==$result1->receipt_no){
    //                         $vendor_id = $result->vendor_id;
    //                         $invoice_no = $result->invoice_number;
    //                         $add_date = $result->add_date;
    //                         $grn_no = $result->grn_no;
    //                         $db_update['vendor_id'] = $vendor_id;
    //                         $db_update['invoice_number'] = $invoice_no;
    //                         $db_update['add_date'] = $add_date;
    //                         $db_update['grn_no'] = $grn_no;
    //                         // DB::table('ph_grn_purchase_carts')->where('receipt_no',$result1->receipt_no)->update($db_update);
    //                     }
    //                 $output .= '
    //                 <tr>
    //                     <th width="14%">'.$result1->receipt_no.'</th>
    //                     <th width="14%">'.$result1->order_id.'</th>
    //                     <th width="14%">'.$result1->grn_no.'</th>
    //                     <th width="14%">'.$result1->add_date.'</th>
    //                     <th width="14%">'.$result1->vendor_id.'</th>
    //                     <th width="14%">'.$result1->invoice_number.'</th>
    //                 </tr>';
    //                 }
    //                 $output .= '
    //                 </tbody>
    //             </table>
    //         <td>
    //       </tr>
    //       ';
    //     }
    //     $output .= '
    //     </tbody>
    //   </table>
    //     ';
    //     echo $output;
        



























        $page_data = array("page_title" => "Purchase & Return GST", "page_url" => "pharmacy/report/purchase-return-gst-report",'search_url'=>'pharmacy/report/purchase-return-gst-report');
        $results = array();
        $results_return = array();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $purchase = Ph_grn_purchase_cart::query();
            $purchase_return = Ph_grn_return_cart::query();
            if($post_data['grn_no']!='')
            {
                $purchase->where(['grn_no'=>$post_data['grn_no']]);
            }
            if($post_data['invoice_no']!='')
            {
                $purchase->where(['invoice_number'=>$post_data['invoice_no']]);
                $purchase_return->where(['invoice_number'=>$post_data['invoice_no']]);
            }
            if($post_data['vendor_id']!='')
            {
                $purchase->where(['vendor_id'=>$post_data['vendor_id']]);
                $purchase_return->where(['vendor_id'=>$post_data['vendor_id']]);
            }
            if($post_data['item_id']!='')
            {
                $purchase->where(['item_id'=>$post_data['item_id']]);
                $purchase_return->where(['item_id'=>$post_data['item_id']]);
            }
            // if sgst is not empty
            if($post_data['sgst'] != '')
            {
                $purchase->where('item_sgst',$post_data['sgst']);
                $purchase_return->where('item_sgst',$post_data['sgst']);
            }
            // if sgst is not empty
            if($post_data['cgst'] != '')
            {
                $purchase->where('item_cgst',$post_data['cgst']);
                $purchase_return->where('item_cgst',$post_data['cgst']);
            }
            if($post_data['transaction_type']=='all')
            {
                $results = $purchase->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
                $results_return = $purchase_return->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            }
            if($post_data['transaction_type']=='purchase')
            {
                $results = $purchase->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            }
            if($post_data['transaction_type']=='purchase_return')
            {
                $results_return = $purchase_return->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
                // $results_return = $purchase_return->whereDate('add_date','>=',$from_date)->whereDate('add_date','<=',$to_date)->orderBy('id','DESC')->get();
            }
            return view('pharmacy/purchase_return_gst_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data,'results_return'=>$results_return]);
        }
        else
        {
            $results = array();
            return view('pharmacy/purchase_return_gst_report',['results'=>$results,'page_data'=>$page_data,'results_return'=>$results_return]);
        }
    }
    function item_wise_stock(Request $request)
    {
        $page_data = array("page_title" => "Purchase & Return GST", "page_url" => "pharmacy/report/purchase-return-gst-report",'search_url'=>'pharmacy/report/purchase-return-gst-report');
        if($post_data = $request->all())
        {
            dd($post_data);
            $from_date = date("d-m-Y", strtotime($post_data['from_date']));
            $to_date = date("d-m-Y", strtotime($post_data['to_date']));
            // if all field is null
            if($post_data['grn_no'] == '' && $post_data['invoice_no'] == '' && $post_data['vendor_id'] == '' && $post_data['transaction_type'] == '' && $post_data['item_id'] == '')
            {
                $results = Ph_grn_purchase_cart::whereDate('add_date','>=',$from_date)->whereDate('add_date','<=',$to_date)->orderBy('id','DESC')->get();
            }
            // if all field is not null
            if($post_data['grn_no'] != '' && $post_data['invoice_no'] != '' && $post_data['vendor_id'] != '' && $post_data['transaction_type'] != '' && $post_data['item_id'] != '')
            {
                $results = Ph_grn_purchase_cart::whereDate('add_date','>=',$from_date)->whereDate('add_date','<=',$to_date)->where(['grn_no'=>$post_data['grn_no'], 'invoice_number'=>$post_data['invoice_no'], 'vendor_id'=>$post_data['vendor_id']])->orderBy('id','DESC')->get();
            }
            // if grn is not empty
            if($post_data['grn_no'] != '' && $post_data['invoice_no'] == '' && $post_data['vendor_id'] == '' && $post_data['transaction_type'] == '' && $post_data['item_id'] == '')
            {
                $results = Ph_grn_purchase_cart::whereDate('add_date','>=',$from_date)->whereDate('add_date','<=',$to_date)->where(['grn_no'=>$post_data['grn_no']])->orderBy('id','DESC')->get();
            }
            // if invoice no is not empty
            if($post_data['grn_no'] == '' && $post_data['invoice_no'] != '' && $post_data['vendor_id'] == '' && $post_data['transaction_type'] == '' && $post_data['item_id'] == '')
            {
                $results = Ph_grn_purchase_cart::whereDate('add_date','>=',$from_date)->whereDate('add_date','<=',$to_date)->where(['invoice_number'=>$post_data['invoice_no']])->orderBy('id','DESC')->get();
                
            }
            // if vendor is not empty
            if($post_data['grn_no'] == '' && $post_data['invoice_no'] == '' && $post_data['vendor_id'] != '' && $post_data['transaction_type'] == '' && $post_data['item_id'] == '')
            {
                $results = Ph_grn_purchase_cart::whereDate('add_date','>=',$from_date)->whereDate('add_date','<=',$to_date)->where(['vendor_id'=>$post_data['vendor_id']])->orderBy('id','DESC')->get();
            }
            // if transaction type is not empty
            if($post_data['grn_no'] == '' && $post_data['invoice_no'] == '' && $post_data['vendor_id'] == '' && $post_data['transaction_type'] != '' && $post_data['item_id'] == '')
            {
                $results = Ph_grn_purchase_cart::whereDate('add_date','>=',$from_date)->whereDate('add_date','<=',$to_date)->where(['status'=>$post_data['transaction_type']])->orderBy('id','DESC')->get();
            }
            // if item is not empty
            if($post_data['grn_no'] == '' && $post_data['invoice_no'] == '' && $post_data['vendor_id'] == '' && $post_data['transaction_type'] == '' && $post_data['item_id'] != '')
            {
                $results = Ph_grn_purchase_cart::whereDate('add_date','>=',$from_date)->whereDate('add_date','<=',$to_date)->where(['item_id'=>$post_data['item_id']])->orderBy('id','DESC')->get();
            }
            $results = Ph_grn_purchase_cart::whereDate('add_date','>=',$from_date)->whereDate('add_date','<=',$to_date)->orderBy('id','DESC')->get();
            return view('pharmacy/purchase_return_gst_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('pharmacy/purchase_return_gst_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function vendor_wise_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            // $from_date = date("d-m-Y", strtotime($post_data['from_date']));
            // $to_date = date("d-m-Y", strtotime($post_data['to_date']));
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            
            $qry = Ph_grn_purchase::query();
            if($post_data['grn_no'] != '')
            {
                $qry->where(['grn_no'=>$post_data['grn_no']]);
            }
            if($post_data['invoice_no'] != '')
            {
                $qry->where(['invoice_number'=>$post_data['invoice_no']]);
            }
            if($post_data['vendor_id'] != '')
            {
                $qry->where(['vendor_id'=>$post_data['vendor_id']]);
            }
             
            $results = $qry->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','ASC')->get();
            return view('pharmacy/vendor_wise_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('pharmacy/vendor_wise_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function vendor_summary_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            // $from_date = date("d-m-Y", strtotime($post_data['from_date']));
            // $to_date = date("d-m-Y", strtotime($post_data['to_date']));
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            
            $qry = Ph_grn_purchase::query();
            if($post_data['grn_no'] != '')
            {
                $qry->where(['grn_no'=>$post_data['grn_no']]);
            }
            if($post_data['invoice_no'] != '')
            {
                $qry->where(['invoice_number'=>$post_data['invoice_no']]);
            }
            if($post_data['vendor_id'] != '')
            {
                $qry->where(['vendor_id'=>$post_data['vendor_id']]);
            }
             
            $results = $qry->select('receipt_no','vendor_id')->whereBetween('created_at',[$from_date,$to_date])->groupBy('vendor_id')->orderBy('id','DESC')->get();
            return view('pharmacy/vendor_summary_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('pharmacy/vendor_summary_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    
}
?>
