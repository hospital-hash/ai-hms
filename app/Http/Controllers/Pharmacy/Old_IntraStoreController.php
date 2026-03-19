<?php

namespace App\Http\Controllers\Pharmacy;


use App\Http\Controllers\Controller;
use App\Http\Controllers\Pharmacy\MasterLibraryController;
use App\Http\Controllers\HospitalController;
use Illuminate\Http\Request;

use App\Models\Admin\AdminManagePhISDepartmentIssueScheme;
use App\Models\IPD\{
    IPD_Consultation
};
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
    Ph_intra_store_request_against_issue_cart,
    Ph_intra_store_request_against_issue,
    Ph_direct_issue,
    Ph_intra_direct_issue_session_cart,
    Ph_intra_store_receive,
    Ph_intra_store_receive_cart,
    Ph_intra_store_batch_stock,
    Ph_intra_store_current_stock,
    Ph_intra_store_stock_transaction,
    Ph_intra_store_issue_to_patient_session_cart,
    Ph_intra_store_issue_to_patient_cart,
    Ph_intra_store_issue_to_patient,
    Ph_intra_store_return_from_patient,
    Ph_item_type_master,
    Ph_intra_store_direct_batch_stock,
    PhIntraStoreReturn,
    PhIntraStoreReturnCart,
    PhIntraStoreReturnSessionCart,
};

use DB;
use Dompdf\Dompdf;
use PDF;
use QRCode;
use Session;
use Illuminate\Support\Str;
use App\Models\MRD\{
    NursingCareIpdPharmacy,
    NursingCareIpdPharmacyCart
};



error_reporting(0);
class IntraStoreController extends Controller
{
    public $timestamp;
    private $mpc;
    private $uuid;
    function __construct()
    {
        $this->uuid = Str::uuid()->toString();  
        $this->mpc = new MasterPharmacyController();
        $this->timestamp = time();
        $this->hospital_controller = new HospitalController;
    }
    function intra_store_requisition(Request $request)
    {
        $page_data = get_current_page_data();
        $results = Ph_intra_store_user_wise::where('user_id',Auth()->User()->id)->orderBy('id','DESC')->get();
        $requisition_session_cart = session()->get('requisition_session_cart');
        $page_data['session_cart'] = Ph_intra_store_requisition_session_cart::where(['session_id'=>$requisition_session_cart])->get();
        return view('pharmacy/intra_store_requisition',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_requisition_session_cart(Request $request)
    {
        if($data = $request->all())
        {
            if($requisition_session_cart = $request->session()->get('requisition_session_cart'))
            {
                $requisition_session_cart = $request->session()->get('requisition_session_cart');
            }
            else
            {
                $requisition_session_cart = $request->session()->put('requisition_session_cart', mt_rand(00000000,99999999));
                $requisition_session_cart = $request->session()->get('requisition_session_cart');
            }
            $get_sale_session_cart = Ph_intra_store_requisition_session_cart::where(['item_name'=>$data['sale_item_name'],'item_id'=>$data['item_id'],'batch_no'=>$data['batch_no'],'batch_id'=>$data['batch_id'],'session_id'=>$requisition_session_cart])->first();
            $batch_qry = Ph_grn_batches::where(['item_id'=>$data['item_id'],'batch_no'=>$data['batch_no'],'id'=>$data['batch_id']])->first();
            $pack_qty = $data['loose_quantity'] / $batch_qry->unit;
            $loose_qty = $batch_qry->loose_qty;
            if($data['loose_quantity']!=null  && $loose_qty >= $data['loose_quantity'])
            {
                if($get_sale_session_cart)
                {
                    return redirect()->back()->with('error',"Item Already Added.");
                }
                else
                {
                    $req_carts = Ph_intra_store_requisition_cart::where(['item_id'=>$data['item_id'],'batch_no'=>$data['batch_no'],'batch_id'=>$data['batch_id']])->whereIn('status',[0,1])->where(['issue_status'=>0])->get();
                    $total_request_qty = 0;
                    foreach($req_carts as $req_cart)
                    {
                        $total_request_qty += $req_cart->req_loose_quantity;
                    }
                    // echo $req_cart->requisition_no.' - '. $req_cart->order_id.' - '.$total_request_qty;
                    $new_loose_qty = $loose_qty - $total_request_qty;
                    
                    if($new_loose_qty >= $data['loose_quantity'])
                    {
                        $item_qry = get_ph_item_master($data['item_id']);
                        $total_sale_price = $batch->mrp * $pack_qty;
                        $tax_amt = ($total_sale_price * $item_qry->igst) /100;
                        $db = new Ph_intra_store_requisition_session_cart;
                        $db->session_id = $requisition_session_cart;
                        $db->item_name = $batch_qry->item_name;
                        $db->item_id = $batch_qry->item_id;
                        $db->item_unit = $batch_qry->unit;
                        $db->item_category = $batch_qry->category;
                        $db->batch_no = $batch_qry->batch_no;
                        $db->batch_id = $batch_qry->id;
                        $db->exp_date = $batch_qry->expiry_date;
                        $db->item_mrp = $batch_qry->mrp;
                        $db->pack_quantity = round($pack_qty,2);
                        $db->loose_quantity = $data['loose_quantity'];
                        $db->item_sgst = $item_qry->sgst;
                        $db->item_cgst = $item_qry->cgst;
                        $db->sale_tax_amt = round($tax_amt,2);
                        $db->sale_item_amount = round($total_sale_price,2);
                        $db->timestamp = time();
                        $db->save();            
                    }
                    else
                    {
                        return redirect()->back()->with('error',"This batch remains quantity already requested to ".$req_cart->intra_store_name." Department, Kindly select another item or batch.");
                    }
                }
                return redirect()->back()->with('success',"Item Added successfully.");
            }
            else
            {
                return redirect()->back()->with('error',"Invalid Quantity.");
            }
        }
    }
    function store_intra_store_requisition(Request $request)
    {
        if($post_data = $request->post())
        {
            $requisition_session_cart = $request->session()->get('requisition_session_cart'); 
            $requisition_session_cart = session()->get('requisition_session_cart');
            $session_cart = Ph_intra_store_requisition_session_cart::where(['session_id'=>$requisition_session_cart])->get();  
            
            $check_issue = Ph_intra_store_request_against_issue::where(['to_department_id'=>$post_data['intra_store_id'],'status'=>0])->first(); 
          
            
            if(count($session_cart)>0)
            {
                $request->validate([
                    'receipt_no'  => 'required',
                    'intra_store_id'  => 'required',
                    'remarks'  => 'required',
                    'purpose_of_request'  => 'required',
                ]);
                $i=1;
                $requisition_no = global_hospital_pharmacy_receipt_no();//'CISR'.time();
                ##########  get get_admin_ph_is_department_issue_schemes_by_id row by id
                $dep_issue_scheme = get_admin_ph_is_department_issue_schemes_by_id(1);
                // DB::transaction(function($session_cart){
                    foreach($session_cart as $sale_session_cart)
                    {
                        // get item data 
                        $item = Ph_item_master::where(['id'=>$sale_session_cart->item_id,'name'=>$sale_session_cart->item_name])->first();
                        // get batch details
                        $batch = Ph_grn_batches::where(['item_id'=>$sale_session_cart->item_id,'batch_no'=>$sale_session_cart->batch_no])->first();
                        @$sys_qty = $grn_session_cart->item_grn_qty + $grn_session_cart->item_fr_qty;
                        // insert sale cart data
                        $db_sale_cart = new Ph_intra_store_requisition_cart;
                        $db_sale_cart->requisition_no = $requisition_no;
                        $db_sale_cart->order_id = time().$i++;
                        $db_sale_cart->item_name = @$sale_session_cart->item_name;
                        $db_sale_cart->item_id = @$sale_session_cart->item_id;
                        $db_sale_cart->item_type_id = @$item->ph_item_type_id;
                        $db_sale_cart->item_type_name = @$item->ph_item_type_name;
                        $db_sale_cart->hsn_code = @$item->hns_code;
                        $db_sale_cart->ph_schdule_drug_id = @$item->ph_schdule_drug_id;
                        $db_sale_cart->ph_schdule_drug_name = @$item->ph_schdule_drug_name;
                        $db_sale_cart->ph_packaging_id = @$item->ph_packaging_id;
                        $db_sale_cart->ph_packaging_name = @$item->ph_packaging_name;
                        $db_sale_cart->item_unit = @$sale_session_cart->item_unit;
                        $db_sale_cart->item_category = @$sale_session_cart->item_category;
                        $db_sale_cart->intra_store_id = @$post_data['intra_store_id'];
                        $db_sale_cart->intra_store_name = @get_ph_intra_store_by_id($post_data['intra_store_id'])->name;
                        $db_sale_cart->batch_no = @$sale_session_cart->batch_no;
                        $db_sale_cart->batch_id = @$sale_session_cart->batch_id;
                        $db_sale_cart->exp_date = @$sale_session_cart->exp_date;
                        $db_sale_cart->mrp = @$batch->mrp;
                        $db_sale_cart->ptr = @$batch->ptr;
                        $db_sale_cart->scheme_type = @$dep_issue_scheme->scheme_type;
                        $db_sale_cart->scheme_type_amt = @$dep_issue_scheme->scheme_type_amt;
                        $db_sale_cart->req_pack_quantity = @$sale_session_cart->pack_quantity;
                        $db_sale_cart->req_loose_quantity = @$sale_session_cart->loose_quantity;
                        $db_sale_cart->center_code = Auth()->User()->center_code;
                        $db_sale_cart->created_by_id = Auth()->User()->id;
                        $db_sale_cart->created_by_name = Auth()->User()->name;
                        $db_sale_cart->timestamp = time();
                        $db_sale_cart->save();                 
                    }
                    $timestamp = time();
                    ########## insert data in ph_intra_store_requisitions
                    $db = new Ph_intra_store_requisition;
                    $db->requisition_no = $requisition_no;
                    $db->requisition_date = $this->timestamp;
                    $db->intra_store_id = $post_data['intra_store_id'];
                    $db->intra_store_name = get_ph_intra_store_by_id($post_data['intra_store_id'])->name;
                    $db->user_id = Auth()->User()->id;
                    $db->user_name = Auth()->User()->name;
                    $db->purpose_of_request = $post_data['purpose_of_request'];
                    $db->remarks = $post_data['remarks'];
                    $db->center_code = Auth()->User()->center_code;
                    $db->created_by_id = Auth()->User()->id;
                    $db->created_by_name = Auth()->User()->name;
                    $db->timestamp = $this->timestamp;
                    $db->save();
                    $last_id = DB::getPdo()->lastInsertId();
                    ##########  delete all session cart data by session id
                    Ph_intra_store_requisition_session_cart::where(['session_id'=>$requisition_session_cart])->delete();
                    update_hospital_pharmacy_receipt_no();
                    $other_url = "$last_id/intra-store-requisition-receipt/$this->timestamp";
                // });
                return redirect()->back()->with(['success'=>'Request Added Successfully.','other_url'=>$other_url]);

            }   
            else
            {
                return redirect()->back()->with('error',"Request not added Yet.");
            }
        }
    }
    function intra_store_requisition_receipt(Request $request,$id,$timestamp)
    {
        $rows = Ph_intra_store_requisition::where(['id'=>$id,'timestamp'=>$timestamp])->first();
        $results = Ph_intra_store_requisition_cart::where(['requisition_no'=>$rows->requisition_no])->get();
        return view('pharmacy/intra_store_requisition_receipt',['results'=>$results,'rows'=>$rows]);
    }
    function remove_requisition_session_cart_item(Request $request,$id,$session_id)
    {
        Ph_intra_store_requisition_session_cart::where(['id'=>$id,'session_id'=>$session_id])->delete();
        return redirect()->back()->with('success',"Item Deleted successfully.");
    }
    function approval_requisition(Request $request)
    {
        $page_data = array("page_title" => "Pharmacy Sale", "page_url" => "pharmacy/transaction/sale/ph-sale",'store_url'=>'pharmacy/store-item-type-master','delete_url'=>'delete-item-type-master');
        $results = Ph_intra_store_requisition::where('status',0)->orderBy('id','DESC')->get();
        $page_data['store_results'] = [];
        return view('pharmacy/approval_requisition',['results'=>$results,'page_data'=>$page_data]);
    }
    function get_request_requisition(Request $request,$req_id,$id)
    {
        $page_data = get_current_page_data();
        $page_data['result_row'] = $this->mpc->get_intra_store_requisition_by_req_no_and_id($req_id, $id);
        if($page_data['result_row']->status==0)
        {
            $page_data['store_results'] = $this->mpc->get_intra_store_requisition_cart_array_by_req_id($req_id);
            $results = Ph_intra_store_requisition::where('status',0)->orderBy('id','DESC')->get();
            return view('pharmacy/approval_requisition',['results'=>$results,'page_data'=>$page_data,'id'=>$id]);
        }
        else
        {
            return redirect()->back()->with('success',"Invalid Url.");
        }
        
    }
    function store_approval_requisition(Request $request)
    {
        if($post_data = $request->post())
        {
            $rows = $this->mpc->get_intra_store_requisition_by_req_no_and_id($post_data['request_id'], $post_data['id']);
            $results = $this->mpc->get_intra_store_requisition_cart_array_by_req_id($post_data['request_id']);
            if($rows)
            {
                if($post_data['status']=='verify_requisition')
                {
                    $status = 1;
                }
                if($post_data['status']=='reject_requisition')
                {
                    $status = 2;
                }
                $i=1;
                
                foreach($results as $result)
                {
                    $sub_rows = Ph_intra_store_requisition_cart::where(['order_id'=>$post_data['order_id_'.$i]])->first();
                    if($sub_rows->req_pack_quantity>=$post_data['current_strip_'.$i])
                    {
                        $cart_unit = $sub_rows->item_unit;
                        $loose_qty = $cart_unit * $post_data['current_strip_'.$i];
                        // update intra store requisition cart
                        $updb['approve_pack_quantity'] = $post_data['current_strip_'.$i];
                        $updb['approve_loose_quantity'] = $loose_qty;
                        $updb['approved_by_id'] = Auth()->User()->id;
                        $updb['approved_by_name'] = Auth()->User()->name;
                        $updb['status'] = $status;
                        // $updb['issue_status'] = $status;
                        $updb['update_timestamp'] = $this->timestamp;
                        Ph_intra_store_requisition_cart::where(['order_id'=>$post_data['order_id_'.$i]])->update($updb);
                        $i++;   
                    }
                                 
                }
                $updb_X['approved_by_id'] = Auth()->User()->id;
                $updb_X['approved_by_name'] = Auth()->User()->name;
                $updb_X['status'] = $status;
                $updb_X['update_timestamp'] = $this->timestamp;
                Ph_intra_store_requisition::where(['requisition_no'=>$post_data['request_id'],'id'=>$post_data['id']])->update($updb_X);
                $other_url = "$rows->id/approval-requisition-receipt/$rows->timestamp";
                return redirect('pharmacy/transaction/intra-store/approval-requisition')->with(["success"=>"Request Status Update Successfully.", "other_url"=>$other_url]);
            }
            else
            {
                return redirect()->back()->with('error',"invalid data.");
            }
        }
    }
    function approval_requisition_receipt(Request $request,$id,$timestamp)
    {
        $rows = Ph_intra_store_requisition::where(['id'=>$id,'timestamp'=>$timestamp])->first();
        $results = Ph_intra_store_requisition_cart::where(['requisition_no'=>@$rows->requisition_no])->get();
        return view('pharmacy/approval_requisition_receipt',['results'=>$results,'rows'=>$rows]);
    }
    function request_against_issue(Request $request)
    {
        $page_data = get_current_page_data();
        $results = Ph_intra_store_requisition::where(['issue_status'=>0,'status'=>1])->orderBy('id','DESC')->get();
        $page_data['store_results'] = [];
        return view('pharmacy/request_against_issue',['results'=>$results,'page_data'=>$page_data]);
    }
    function get_request_against_issue(Request $request,$req_id,$id)
    {
        $page_data = get_current_page_data();
        $page_data['result_row'] = Ph_intra_store_requisition::where(['requisition_no'=>$req_id,'id'=>$id,'issue_status'=>0,'status'=>1])->orderBy('id','DESC')->first();
        if($page_data['result_row'])
        {
            $page_data['store_results'] = Ph_intra_store_requisition_cart::where(['requisition_no'=>$req_id])->get();
            $results = Ph_intra_store_requisition::where(['issue_status'=>0,'status'=>1])->orderBy('id','DESC')->get();
            return view('pharmacy/request_against_issue',['results'=>$results,'page_data'=>$page_data,'id'=>$id,'req_id'=>$req_id]);
        }
        else
        {

        }
        
    }
    function old_store_request_issue(Request $request)
    {
        if($post_data = $request->post())
        {
            $transaction_qry = DB::transaction(function () use ($request, $post_data) 
            {
                ##########  get requisition row & requisition cart array
                $rows = $this->mpc->get_intra_store_requisition_by_req_no_and_id($post_data['req_no'], $post_data['id']);
                $results = $this->mpc->get_intra_store_requisition_cart_array_by_req_id($post_data['req_no']);
                $issue_no = global_hospital_pharmacy_receipt_no();
                $i=1;
                if($row->issue_status==0)
                {
                    foreach($results as $result)
                    {
                        $qry_row = DB::table('ph_intra_store_requisition_carts')->where(['id'=>$post_data['cart_row_id_'.$i],'order_id'=>$post_data['order_id_'.$i]])->first();
    
                        if($qry_row->approve_pack_quantity >= $post_data['pack_quantity_'.$qry_row->order_id])
                        {
                            
                            $batch = Ph_grn_batches::where(['item_id'=>$qry_row->item_id,'batch_no'=>$qry_row->batch_no,'id'=>$qry_row->batch_id])->first();
                            $loose_qty = $post_data['pack_quantity_'.$qry_row->order_id] * $result->item_unit;
                            // echo $i.' - '.$post_data['cart_row_id_'.$i].' - '.$post_data['order_id_'.$i].' - '.$post_data['loose_qty_'.$qry_row->order_id].' - '.$batch->loose_qty.' - '.$loose_qty.'<br>';
                            $loose_qty_price = $loose_qty*$batch->mrp;
                            $batch_loose_qty = $batch->loose_qty;
                            if($batch_loose_qty >= $loose_qty || $loose_qty>0 || $loose_qty!='')
                            {
                                $db = new Ph_intra_store_request_against_issue_cart;
                                $db->issue_no = $issue_no;
                                $db->requisition_no = $rows->requisition_no;
                                $db->order_id = $this->timestamp.$i;
                                $db->item_name = $qry_row->item_name;
                                $db->item_id = $qry_row->item_id;
                                $db->item_type_id = $qry_row->ph_item_type_id;
                                $db->item_type_name = $qry_row->ph_item_type_name;
                                $db->hsn_code = $qry_row->hns_code;
                                $db->ph_schdule_drug_id = $qry_row->ph_schdule_drug_id;
                                $db->ph_schdule_drug_name = $qry_row->ph_schdule_drug_name;
                                $db->ph_packaging_id = $qry_row->ph_packaging_id;
                                $db->ph_packaging_name = $qry_row->ph_packaging_name;
                                $db->item_unit = $qry_row->item_unit;
                                $db->intra_store_id = $qry_row->intra_store_id;
                                $db->intra_store_name = $qry_row->intra_store_name;     
                                $db->item_category = $qry_row->item_category;
                                $db->batch_no = $qry_row->batch_no;
                                $db->batch_id = $qry_row->batch_id;
                                $db->exp_date = @$qry_row->exp_date;
                                $db->ptr = @$qry_row->ptr;
                                $db->mrp = @$qry_row->mrp;
                                $db->dept_loose = '';
                                $db->system_loose = '';
                                $db->req_loose = @$qry_row->req_loose_quantity;
                                $db->req_strip = @$qry_row->approve_loose_quantity;
                                $db->pack_qty = $post_data['pack_quantity_'.$qry_row->order_id];
                                $db->loose = $loose_qty;
                                $db->pending_strip = $post_data['pending_strip_'.$qry_row->order_id];
                                $db->center_code = Auth()->User()->center_code;
                                $db->created_by_id = Auth()->User()->id; 
                                $db->created_by_name = Auth()->User()->name; 
                                $db->timestamp = time();
                                $db->save();   
                                ##########  update pharmacy batch   
                                $issueLooseQty = $loose_qty;//$post_data['loose_qty_'.$qry_row->order_id];
                                $issuePackQty = $post_data['pack_quantity_'.$qry_row->order_id];//$issueLooseQty / @$qry_row->item_unit;
                                
                                $batchPackQty = $batch->sys_qty;
                                $batchLooseQty = $batch_loose_qty;
                                
                                $currentPackQty = $batchPackQty - $issuePackQty;
                                $currentLooseQty = $batchLooseQty - $issueLooseQty;
                                update_global_ph_grn_batches_data($qry_row->item_id,$qry_row->batch_id, $qry_row->batch_no, $currentPackQty, $currentLooseQty);
                                // $total_loose_qty = $batch_loose_qty - $loose_qty;
                                // $total_pack_qty = round(($total_loose_qty / @$batch->unit),2);
                                // $db_batch_update['sys_qty'] = $total_pack_qty;
                                // $db_batch_update['loose_qty'] = $total_loose_qty;     
                                // Ph_grn_batches::where(['item_id'=>$qry_row->item_id,'batch_no'=>$qry_row->batch_no,'id'=>$qry_row->batch_id])->update($db_batch_update);
                                //  get current stock as per date
                                $todayStock = MasterPharmacyController::get_today_stock_as_per_current_date($qry_row->item_id,$qry_row->batch_id,$qry_row->batch_no);
                                if($todayStock)
                                {
                                    ##########  update daily pharmacy stock quantity
                                    $current_date = date('d-m-Y');
                                    $total_amount = $base_price;
                                    $ph_daily_stock['intra_store_issue_quantity'] = $todayStock->intra_store_issue_quantity + $post_data['loose_qty_'.$qry_row->order_id];
                                    $ph_daily_stock['intra_store_issue_quantity_total_amount'] = $todayStock->intra_store_issue_quantity_total_amount + $loose_qty_price;
                                    $ph_daily_stock['closing_quantity'] = $todayStock->closing_quantity - $post_data['loose_qty_'.$qry_row->order_id];
                                    $ph_daily_stock['closing_quantity_total_amount'] = $todayStock->closing_quantity_total_amount - $loose_qty_price;
                                    DB::table('ph_daily_stocks')->where(['item_id'=>$qry_row->item_id,'batch_id'=>$qry_row->batch_id,'batch_no'=>$qry_row->batch_no,'current_date'=>$current_date])->update($ph_daily_stock);
                                }
                                ########## variable for batch transactions & department wise stock
                                $today_date = date('d-m-Y');
                                $transaction_type = 'Request Against Issue';
                                $transaction_id = $issue_no;
                                $batch_id = $batch->id;
                                $batch_no = $batch->batch_no;
                                $item_id = $batch->item_id;
                                $item_name = $batch->item_name;
                                $item_unit = $batch->unit;
                                $category = $batch->category;
                                $ptr = $batch->ptr;
                                $mrp = $batch->mrp;
                                $exp_date = $batch->expiry_date;
                                $add_date = $today_date;
                                $add_time = date("h:i:s A");
                                $credit_qty = 0;
                                $item_row = get_ph_item_master($item_id);
                                $debit_qty = $post_data['loose_qty_'.$qry_row->order_id];
                                $balance_qty = $currentLooseQty;
                                $item_tax = $item_row->sgst + $item_row->cgst;
                                $discount_percent = '';
                                $discount_amount = '';
                                ########## store data in ph batch transaction
                                store_batch_transactions($transaction_type,$transaction_id,$batch_id,$batch_no,$item_id,$item_name,$item_unit,$category,$ptr,$mrp,$exp_date,$add_date,$add_time,$credit_qty,$debit_qty,$balance_qty);
                                ########## check department wise stock today availabe or not
                                $dep_stock_row = Ph_department_wise_stock::where(['item_id'=>$batch->item_id,'batch_no'=>$batch->batch_no,'add_date'=>$today_date])->first();
                                if($dep_stock_row)
                                {
                                    ########## update data in department wise stock
                                    $dep_stock_update['loose_qty'] = $balance_qty;
                                    $dep_stock_update['ptr'] = $ptr;
                                    $dep_stock_update['mrp'] = $mrp;
                                    $dep_stock_update['item_tax'] = $item_tax;
                                    $dep_stock_update['discount_percent'] = $discount_percent;
                                    $dep_stock_update['discount_amount'] = $discount_amount;
                                    Ph_department_wise_stock::where(['item_id'=>$batch->item_id,'batch_no'=>$batch->batch_no,'add_date'=>$today_date])->update($dep_stock_update);
                                }
                                else
                                {
                                    ########## insert data in department wise stock
                                    store_ph_department_wise_stocks($item_id,$item_name,$batch_id,$batch_no,$item_unit,$item_tax, $discount_percent, $discount_amount, $ptr, $mrp, $exp_date, $balance_qty, $today_date);
                                }
                            }
                        }     
                        $i++;
                    }
                    // dd($post_data);
                    ########## insert data in Ph_intra_store_request_against_issue table
                    $db = new Ph_intra_store_request_against_issue;
                    $db->requisition_no = $rows->requisition_no;
                    $db->request_date = $rows->requisition_date;       
                    $db->to_department_id = $rows->intra_store_id;
                    $db->to_department_name = $rows->intra_store_name;
                    $db->request_by_id =$rows->user_id;
                    $db->request_by_name = $rows->user_name;
                    $db->issue_by_id = $post_data['issue_by_id'];
                    $db->issue_by_name = get_user_by_id($post_data['issue_by_id'])->name;
                    $db->issue_no = $issue_no;
                    $db->type = 'Issue Againest Issue';
                    $db->center_code = Auth()->User()->center_code;
                    $db->created_by_id = Auth()->User()->id;
                    $db->created_by_name = Auth()->User()->name;
                    $db->timestamp = $this->timestamp;
                    $db->save();
                    $last_id = DB::getPdo()->lastInsertId();
                    ##########  update status intra store requisition
                    Ph_intra_store_requisition::where(['id'=>$rows->id])->update(['issue_status'=>1]);
                    Ph_intra_store_requisition_cart::where(['requisition_no'=>$post_data['req_no']])->update(['issue_status'=>1]);
                    update_hospital_pharmacy_receipt_no();
                    $other_url = "$last_id/intra-store-request-against-receipt/$this->timestamp";
    
                    // return redirect('pharmacy/transaction/intra-store/request-against-issue')->with(['success'=>'Request Added Successfully.','other_url'=>$other_url]);
    
                    return $response = [
                        'code' => 200,
                        'msg'=> 'Request Added Successfully.',
                        'status' => 'success',
                        'other_url' =>$other_url
                    ];
                }
                else
                {
                    return $response = [
                        'code' => 201,
                        'msg'=> 'Request Already Submitted.',
                        'status' => 'error',
                        // 'other_url' =>''
                    ];
                }
            });
            if($transaction_qry['code']==200)
            {
                return redirect('pharmacy/transaction/intra-store/request-against-issue')->with([$transaction_qry['status']=>$transaction_qry['msg'],'other_url'=>$transaction_qry['other_url']]);
            }
            else
            {
                return redirect('pharmacy/transaction/intra-store/request-against-issue')->with($transaction_qry['status'],$transaction_qry['msg']);
            }
        }
    }
    function store_request_issue(Request $request)
    {
        if($post_data = $request->post())
        {
            
            $transaction_qry = DB::transaction(function () use ($request, $post_data) 
            {
                ##########  get requisition row & requisition cart array
                $rows = $this->mpc->get_intra_store_requisition_by_req_no_and_id($post_data['req_no'], $post_data['id']);
                $results = $this->mpc->get_intra_store_requisition_cart_array_by_req_id($post_data['req_no']);
                $issue_no = global_hospital_pharmacy_receipt_no();
                $i=1;
                ##### start this is for testing purposes  ##########
                // foreach($results as $result)
                // {
                    
                //     // $qry_row = Ph_intra_store_requisition_cart::where(['order_id'=>$post_data['order_id_'.$i]])->first();
                //     $qry_row = DB::table('ph_intra_store_requisition_carts')->where(['id'=>$post_data['cart_row_id_'.$i],'order_id'=>$post_data['order_id_'.$i]])->first();
                //     // echo "<pre>";print_r($qry_row);
                //     $batch = DB::table('ph_grn_batches')->where(['id'=>$qry_row->item_id,'batch_no'=>$qry_row->batch_no,'id'=>$qry_row->batch_id])->first();
                //     //echo "<pre>";print_r($batch);
                //     $batch_loose_qty = $batch->loose_qty;
                   
                //     $issueLooseQty = $post_data['loose_qty_'.$qry_row->order_id];
                //     $issuePackQty = $issueLooseQty / @$qry_row->item_unit;
                    
                //     $batchPackQty = $batch->sys_qty;
                //     $batchLooseQty = $batch_loose_qty;
                    
                //     $currentPackQty = $batchPackQty - $issuePackQty;
                //     $currentLooseQty = $batchLooseQty - $issueLooseQty;
                //     update_global_ph_grn_batches_data($qry_row->item_id,$qry_row->batch_id, $qry_row->batch_no, $currentPackQty, $currentLooseQty);
                //     // echo  $currentPackQty.' == '.$currentLooseQty;
                //     // echo "<br>";
                //     // echo  $batchPackQty.' == '.$batchLooseQty;
                //     echo "<br>";
                //     $i++;
                // }
                // dd($post_data);
                #####  end this is for testing purposes  ##########
                foreach($results as $result)
                {
                    $qry_row = DB::table('ph_intra_store_requisition_carts')->where(['id'=>$post_data['cart_row_id_'.$i],'order_id'=>$post_data['order_id_'.$i]])->first();
                    if($qry_row->approve_pack_quantity >= $post_data['pack_quantity_'.$qry_row->order_id])
                    {
                        
                        $batch = DB::table('ph_grn_batches')->where(['id'=>$qry_row->item_id,'batch_no'=>$qry_row->batch_no,'id'=>$qry_row->batch_id])->first();
                        $loose_qty = $post_data['pack_quantity_'.$qry_row->order_id] * $result->item_unit;
                        $loose_qty_price = $loose_qty*$batch->mrp;
                        $batch_loose_qty = $batch->loose_qty;
                        if($batch_loose_qty >= $loose_qty)
                        {
                            $db = new Ph_intra_store_request_against_issue_cart;
                            $db->issue_no = $issue_no;
                            $db->requisition_no = $rows->requisition_no;
                            $db->order_id = $this->timestamp.$i.mt_rand(00,99);
                            $db->item_name = $qry_row->item_name;
                            $db->item_id = $qry_row->item_id;
                            $db->item_type_id = $qry_row->ph_item_type_id;
                            $db->item_type_name = $qry_row->ph_item_type_name;
                            $db->hsn_code = $qry_row->hns_code;
                            $db->ph_schdule_drug_id = $qry_row->ph_schdule_drug_id;
                            $db->ph_schdule_drug_name = $qry_row->ph_schdule_drug_name;
                            $db->ph_packaging_id = $qry_row->ph_packaging_id;
                            $db->ph_packaging_name = $qry_row->ph_packaging_name;
                            $db->item_unit = $qry_row->item_unit;
                            $db->intra_store_id = $qry_row->intra_store_id;
                            $db->intra_store_name = $qry_row->intra_store_name;     
                            $db->item_category = $qry_row->item_category;
                            $db->batch_no = $qry_row->batch_no;
                            $db->batch_id = $qry_row->batch_id;
                            $db->exp_date = @$qry_row->exp_date;
                            $db->ptr = @$qry_row->ptr;
                            $db->mrp = @$qry_row->mrp;
                            $db->dept_loose = '';
                            $db->system_loose = '';
                            $db->req_loose = @$qry_row->req_loose_quantity;
                            $db->req_strip = @$qry_row->approve_loose_quantity;
                            $db->pack_qty = $post_data['pack_quantity_'.$qry_row->order_id];
                            $db->loose = $post_data['loose_qty_'.$qry_row->order_id];
                            $db->pending_strip = $post_data['pending_strip_'.$qry_row->order_id];
                            $db->center_code = Auth()->User()->center_code;
                            $db->created_by_id = Auth()->User()->id; 
                            $db->created_by_name = Auth()->User()->name; 
                            $db->timestamp = time();
                            $db->save();   
                            ##########  update pharmacy batch   
                            $issueLooseQty = $post_data['loose_qty_'.$qry_row->order_id];
                            
                            $issuePackQty = $issueLooseQty / @$qry_row->item_unit;
                            
                            $batchPackQty = $batch->sys_qty;
                            $batchLooseQty = $batch_loose_qty;
                            
                            $currentPackQty = $batchPackQty - $issuePackQty;
                            $currentLooseQty = $batchLooseQty - $issueLooseQty;
                            update_global_ph_grn_batches_data($qry_row->item_id,$qry_row->batch_id, $qry_row->batch_no, $currentPackQty, $currentLooseQty);
                            
                            //  get current stock as per date
                            $todayStock = MasterPharmacyController::get_today_stock_as_per_current_date($qry_row->item_id,$qry_row->batch_id,$qry_row->batch_no);
                            if($todayStock)
                            {
                                ##########  update daily pharmacy stock quantity
                                $current_date = date('d-m-Y');
                                $total_amount = $base_price;
                                $ph_daily_stock['intra_store_issue_quantity'] = $todayStock->intra_store_issue_quantity + $post_data['loose_qty_'.$qry_row->order_id];
                                $ph_daily_stock['intra_store_issue_quantity_total_amount'] = $todayStock->intra_store_issue_quantity_total_amount + $loose_qty_price;
                                $ph_daily_stock['closing_quantity'] = $todayStock->closing_quantity - $post_data['loose_qty_'.$qry_row->order_id];
                                $ph_daily_stock['closing_quantity_total_amount'] = $todayStock->closing_quantity_total_amount - $loose_qty_price;
                                DB::table('ph_daily_stocks')->where(['item_id'=>$qry_row->item_id,'batch_id'=>$qry_row->batch_id,'batch_no'=>$qry_row->batch_no,'current_date'=>$current_date])->update($ph_daily_stock);
                            }
                            ########## variable for batch transactions & department wise stock
                            $today_date = date('d-m-Y');
                            $transaction_type = 'Request Against Issue';
                            $transaction_id = $issue_no;
                            $batch_id = $batch->id;
                            $batch_no = $batch->batch_no;
                            $item_id = $batch->item_id;
                            $item_name = $batch->item_name;
                            $item_unit = $batch->unit;
                            $category = $batch->category;
                            $ptr = $batch->ptr;
                            $mrp = $batch->mrp;
                            $exp_date = $batch->expiry_date;
                            $add_date = $today_date;
                            $add_time = date("h:i:s A");
                            $credit_qty = 0;
                            $item_row = get_ph_item_master($item_id);
                            $debit_qty = $post_data['loose_qty_'.$qry_row->order_id];
                            $balance_qty = $currentLooseQty;
                            $item_tax = $item_row->sgst + $item_row->cgst;
                            $discount_percent = '';
                            $discount_amount = '';
                            ########## store data in ph batch transaction
                            store_batch_transactions($transaction_type,$transaction_id,$batch_id,$batch_no,$item_id,$item_name,$item_unit,$category,$ptr,$mrp,$exp_date,$add_date,$add_time,$credit_qty,$debit_qty,$balance_qty);
                            ########## check department wise stock today availabe or not
                            $dep_stock_row = Ph_department_wise_stock::where(['item_id'=>$batch->item_id,'batch_no'=>$batch->batch_no,'add_date'=>$today_date])->first();
                            if($dep_stock_row)
                            {
                                ########## update data in department wise stock
                                $dep_stock_update['loose_qty'] = $balance_qty;
                                $dep_stock_update['ptr'] = $ptr;
                                $dep_stock_update['mrp'] = $mrp;
                                $dep_stock_update['item_tax'] = $item_tax;
                                $dep_stock_update['discount_percent'] = $discount_percent;
                                $dep_stock_update['discount_amount'] = $discount_amount;
                                Ph_department_wise_stock::where(['item_id'=>$batch->item_id,'batch_no'=>$batch->batch_no,'add_date'=>$today_date])->update($dep_stock_update);
                            }
                            else
                            {
                                ########## insert data in department wise stock
                                store_ph_department_wise_stocks($item_id,$item_name,$batch_id,$batch_no,$item_unit,$item_tax, $discount_percent, $discount_amount, $ptr, $mrp, $exp_date, $balance_qty, $today_date);
                            }
                        }
                    }  
                }
                ########## insert data in Ph_intra_store_request_against_issue table
                $db = new Ph_intra_store_request_against_issue;
                $db->requisition_no = $rows->requisition_no;
                $db->request_date = $rows->requisition_date;       
                $db->to_department_id = $rows->intra_store_id;
                $db->to_department_name = $rows->intra_store_name;
                $db->request_by_id =$rows->user_id;
                $db->request_by_name = $rows->user_name;
                $db->issue_by_id = $post_data['issue_by_id'];
                $db->issue_by_name = get_user_by_id($post_data['issue_by_id'])->name;
                $db->issue_no = $issue_no;
                $db->type = 'Issue Againest Issue';
                $db->center_code = Auth()->User()->center_code;
                $db->created_by_id = Auth()->User()->id;
                $db->created_by_name = Auth()->User()->name;
                $db->timestamp = $this->timestamp;
                $db->save();
                $last_id = DB::getPdo()->lastInsertId();
                ##########  update status intra store requisition
                Ph_intra_store_requisition::where(['id'=>$rows->id])->update(['issue_status'=>1]);
                Ph_intra_store_requisition_cart::where(['requisition_no'=>$post_data['req_no']])->update(['issue_status'=>1]);
                update_hospital_pharmacy_receipt_no();
                $other_url = "$last_id/intra-store-request-against-receipt/$this->timestamp";

                // return redirect('pharmacy/transaction/intra-store/request-against-issue')->with(['success'=>'Request Added Successfully.','other_url'=>$other_url]);

                return $response = [
                    'code' => 200,
                    'msg'=> 'Request Added Successfully.',
                    'status' => 'success',
                    'other_url' =>$other_url
                ];
            });
            if($transaction_qry['code']==200)
            {
                return redirect('pharmacy/transaction/intra-store/request-against-issue')->with([$transaction_qry['status']=>$transaction_qry['msg'],'other_url'=>$transaction_qry['other_url']]);
            }
            else
            {
                return redirect()->back()->with($transaction_qry['status'],$transaction_qry['msg']);
            }
        }
    }
    function request_against_receipt(Request $request,$id,$timestamp)
    {
        $page_data = get_current_page_data();
        $rows = Ph_intra_store_request_against_issue::where(['id'=>$id,'timestamp'=>$timestamp])->first();
        $results = Ph_intra_store_request_against_issue_cart::where(['issue_no'=>@$rows->issue_no,'requisition_no'=>$rows->requisition_no])->get();
        return view('pharmacy/request_against_receipt',['results'=>$results,'rows'=>$rows,'page_data'=>$page_data]);
    }
    function direct_issue(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['pharmacy_intra_store'] = DB::table('ph_intra_stores')->where('status','1')->get();
        $results = DB::table('ph_intra_stores')->where('status',null)->get();
        // $results = Ph_intra_store_user_wise::where('user_id',Auth()->User()->id)->orderBy('id','DESC')->get();
        return view('pharmacy/direct_issue',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_direct_issue_in_session_cart(Request $request)
    {
        if($data = $request->all())
        {
            if($requisition_session_cart = $request->session()->get('requisition_session_cart'))
            {
                $requisition_session_cart = $request->session()->get('requisition_session_cart');
            }
            else
            {
                $requisition_session_cart = $request->session()->put('requisition_session_cart', mt_rand(00000000,99999999));
                $requisition_session_cart = $request->session()->get('requisition_session_cart');
            }
            $get_sale_session_cart = Ph_intra_direct_issue_session_cart::where(['item_name'=>$data['sale_item_name'],'item_id'=>$data['item_id'],'batch_no'=>$data['batch_no'],'batch_id'=>$data['batch_id'],'session_id'=>$requisition_session_cart])->first();
            $batch_qry = Ph_grn_batches::where(['item_id'=>$data['item_id'],'batch_no'=>$data['batch_no']])->first();
            $loose_qty = $batch_qry->loose_qty;
            $issue_loose_qty = $data['pack_qty'] * $batch_qry->unit;
            if($loose_qty >= $issue_loose_qty)
            {
                if($get_sale_session_cart)
                {
                    echo 'Data already inserted';
                }
                else
                {
                    $db = new Ph_intra_direct_issue_session_cart;
                    $db->session_id = $requisition_session_cart;
                    $db->item_name = $batch_qry->item_name;
                    $db->item_id = $batch_qry->item_id;
                    $db->item_unit = $batch_qry->unit;
                    $db->batch_no = $batch_qry->batch_no;
                    $db->batch_id = $batch_qry->id;
                    $db->exp_date = $batch_qry->expiry_date;
                    $db->item_mrp = $batch_qry->mrp;
                    $db->item_ptr = $batch_qry->ptr;
                    $db->item_sys_qty = $batch_qry->sys_qty;
                    $db->pack_qty = $data['pack_qty'];
                    $db->issue_quantity = $data['issue_quantity'];
                    $db->save();
                    echo 'Data inserted successfullly.';
                }
            }
            else
            {
                echo 'Invalid Quantity';
            }
        }
    }
    function edit_session_cart_item_direct_issue(Request $request, $id)
    {
        $page_data = get_current_page_data();
        $requisition_session_cart = $request->session()->get('requisition_session_cart');
        $page_data['cart'] = Ph_intra_direct_issue_session_cart::where(['id'=>$id, 'session_id'=>$requisition_session_cart])->first();
        $page_data['pharmacy_intra_store'] = DB::table('ph_intra_stores')->where('status','1')->get();
        $results = Ph_intra_store_user_wise::where('user_id',Auth()->User()->id)->orderBy('id','DESC')->get();
        if($postData = $request->post())
        {
            $batch_qry = Ph_grn_batches::where(['item_id'=>$postData['item_id'],'batch_no'=>$postData['batch_no']])->first();
            $loose_qty = $batch_qry->loose_qty;
            $issue_loose_qty = $data['pack_qty'] * $batch_qry->unit;
            if($loose_qty >= $issue_loose_qty)
            {
                if($page_data['cart']->item_id==$postData['item_id'])
                {
                    
                    $db['session_id'] = $requisition_session_cart;
                    $db['item_name'] = $batch_qry->item_name;
                    $db['item_id'] = $batch_qry->item_id;
                    $db['item_unit'] = $batch_qry->unit;
                    $db['batch_no'] = $batch_qry->batch_no;
                    $db['batch_id'] = $batch_qry->id;
                    $db['exp_date'] = $batch_qry->expiry_date;
                    $db['item_mrp'] = $batch_qry->mrp;
                    $db['item_ptr'] = $batch_qry->ptr;
                    $db['item_sys_qty'] = $batch_qry->sys_qty;
                    $db['pack_qty'] = $postData['pack_qty'];
                    $db['issue_quantity'] = $postData['issue_quantity'];
                    Ph_intra_direct_issue_session_cart::where(['id'=>$id, 'session_id'=>$requisition_session_cart])->update($db);
                    return redirect('pharmacy/transaction/intra-store/direct-issue')->with('success',"Item Update Successfully.");
                }
                else
                {
                    return redirect()->back()->with('error',"Item Can not be changed.");
                }
            }
            else
            {
                return redirect()->back()->with('error',"Invalid Quantity");
            }
        }
        else
        {
            return view('pharmacy/direct_issue',['results'=>$results,'page_data'=>$page_data,'id'=>$id]);
        }
    }
    function remove_direct_issue_cart_item(Request $request)
    {
        $data = $request->all();
        Ph_intra_direct_issue_session_cart::where(['id'=>$data['request_id']])->delete();
        echo "item remove successfully.";
    }
    function store_direct_issue(Request $request)
    {   
        if($post_data = $request->post())
        {
            $transaction_qry = DB::transaction(function () use ($request, $post_data,$response) {
            ##########  get requisition row & requisition cart array
                $session_id = Session::get('requisition_session_cart');
                $cart_qrys = DB::table('ph_intra_direct_issue_session_carts')->where('session_id',$session_id)->get();
                $issue_no = 'ISI'.time();
                $requisition_no = 'CISR'.$this->timestamp;
                $i=1;
                ##########  get get_admin_ph_is_department_issue_schemes_by_id row by id
                $dep_issue_scheme = get_admin_ph_is_department_issue_schemes_by_id(1);
                // dd($dep_issue_scheme);
                if(count($cart_qrys)>0)
                {
                    foreach($cart_qrys as $result)
                    {
                        $batch = Ph_grn_batches::where(['item_id'=>$result->item_id,'item_name'=>$result->item_name,'batch_no'=>$result->batch_no])->first();
                        $db = new Ph_intra_store_request_against_issue_cart;
                        $db->issue_no = $issue_no;
                        $db->requisition_no = $requisition_no;
                        $db->order_id = $this->timestamp.$i++;
                        $db->item_name = $result->item_name;
                        $db->item_id = $result->item_id;
                        $db->item_unit = $result->item_unit;
                        $db->intra_store_id = $post_data['to_department_id'];
                        $db->intra_store_name = get_ph_intra_store_by_id($post_data['to_department_id'])->name;
                        $db->item_category = $batch->category;
                        $db->batch_no = $result->batch_no;
                        $db->batch_id = $result->batch_id;
                        $db->exp_date = @$result->exp_date;
                        $db->ptr = @$result->item_ptr;
                        $db->mrp = @$result->item_mrp;
                        $db->pack_qty = @$result->pack_qty;
                        $db->loose = @$result->issue_quantity;
                        $db->system_loose = @$result->item_sys_qty;
                        $db->scheme_type = @$dep_issue_scheme->scheme_type;
                        $db->scheme_type_amt = @$dep_issue_scheme->scheme_type_amt;
                        $db->center_code = Auth()->User()->center_code;
                        $db->created_by_id = Auth()->User()->id;
                        $db->created_by_name = Auth()->User()->name;
                        $db->timestamp = time();
                        $db->save();           

                        ########## update batch data
                        // $total_loose_qty = $batch->loose_qty - $result->issue_quantity;
                        // $total_pack_qty = round(($total_loose_qty / @$result->item_unit),2);
                        // $db_batch_update['sys_qty'] = $total_pack_qty;
                        // $db_batch_update['loose_qty'] = $total_loose_qty;
                        
                        // Ph_grn_batches::where(['item_id'=>$result->item_id,'batch_no'=>$result->batch_no,'id'=>$result->batch_id])->update($db_batch_update);
                        $issueLooseQty = $result->issue_quantity;
                        $issuePackQty = $issueLooseQty / @$result->item_unit;
                        
                        $batchPackQty = $batch->sys_qty;
                        $batchLooseQty = $batch->loose_qty;
                        
                        $currentPackQty = $batchPackQty - $issuePackQty;
                        $currentLooseQty = $batchLooseQty - $issueLooseQty;
                        update_global_ph_grn_batches_data($result->item_id,$result->batch_id, $result->batch_no, $currentPackQty, $currentLooseQty);
                        //  get current stock as per date
                        $todayStock = MasterPharmacyController::get_today_stock_as_per_current_date($result->item_id,$result->batch_id,$result->batch_no);
                        if($todayStock)
                        {
                            ##########  update daily pharmacy stock quantity
                            $current_date = date('d-m-Y');
                            $issue_pack_qty = $result->issue_quantity / $result->item_unit;
                            $item_issue_price = round(($issue_pack_qty * $result->item_mrp),2);
                            $ph_daily_stock['intra_store_issue_quantity'] = $todayStock->intra_store_issue_quantity + $result->issue_quantity;
                            $ph_daily_stock['intra_store_issue_quantity_total_amount'] = $todayStock->intra_store_issue_quantity_total_amount + $item_issue_price;
                            $ph_daily_stock['closing_quantity'] = $todayStock->closing_quantity - $result->issue_quantity;
                            $ph_daily_stock['closing_quantity_total_amount'] = $todayStock->closing_quantity_total_amount - $item_issue_price;
                            DB::table('ph_daily_stocks')->where(['item_id'=>$qry_row->item_id,'batch_id'=>$qry_row->batch_id,'batch_no'=>$qry_row->batch_no,'current_date'=>$current_date])->update($ph_daily_stock);
                        } 
                        ########## variable for batch transactions & department wise stock
                        $today_date = date('d-m-Y');
                        $transaction_type = 'sale';
                        $transaction_id = $issue_no;
                        $batch_id = $batch->id;
                        $batch_no = $batch->batch_no;
                        $item_id = $batch->item_id;
                        $item_name = $batch->item_name;
                        $item_unit = $batch->unit;
                        $category = $batch->category;
                        $ptr = $batch->ptr;
                        $mrp = $batch->mrp;
                        $exp_date = $batch->expiry_date;
                        $add_date = $today_date;
                        $add_time = date("h:i:s A");
                        $credit_qty = 0;
                        $item_row = get_ph_item_type_masters($item_id);
                        $debit_qty = $result->issue_quantity;
                        $balance_qty = $currentLooseQty;
                        $item_tax = $item_row->sgst + $item_row->cgst;
                        $discount_percent = '';
                        $discount_amount = '';
                        ########## store data in ph batch transaction
                        store_batch_transactions($transaction_type,$transaction_id,$batch_id,$batch_no,$item_id,$item_name,$item_unit,$category,$ptr,$mrp,$exp_date,$add_date,$add_time,$credit_qty,$debit_qty,$balance_qty);
                        ########## check department wise stock today availabe or not
                        $dep_stock_row = Ph_department_wise_stock::where(['item_id'=>$batch->item_id,'batch_no'=>$batch->batch_no,'add_date'=>$today_date])->first();
                        if($dep_stock_row)
                        {
                            ########## update data in department wise stock
                            $dep_stock_update['loose_qty'] = $balance_qty;
                            $dep_stock_update['ptr'] = $ptr;
                            $dep_stock_update['mrp'] = $mrp;
                            $dep_stock_update['item_tax'] = $item_tax;
                            $dep_stock_update['discount_percent'] = $discount_percent;
                            $dep_stock_update['discount_amount'] = $discount_amount;
                            Ph_department_wise_stock::where(['item_id'=>$batch->item_id,'batch_no'=>$batch->batch_no,'add_date'=>$today_date])->update($dep_stock_update);
                        }
                        else
                        {
                            ########## insert data in department wise stock
                            store_ph_department_wise_stocks($item_id,$item_name,$batch_id,$batch_no,$item_unit,$item_tax, $discount_percent, $discount_amount, $ptr, $mrp, $exp_date, $balance_qty, $today_date);
                        }
                        // ##########  after cart insertation check intra store stock 
                        // $check_stock = Ph_intra_store_batch_stock::where(['intra_store_id'=>$post_data['to_department_id'],'item_id'=>$result->item_id,'batch_no'=>$result->batch_no])->first();
                        // if($check_stock)
                        // {
                        //     ##########  if data exist then updat data in Ph_intra_store_batch_stock table
                        //     $current_pack_stock = $check_stock->sys_qty;
                        //     $current_loose_stock = $check_stock->loose_qty;
                        //     $store_loose_qty = $result->issue_quantity +  $current_loose_stock;
                        //     $store_pack_qty = $result->pack_qty + $current_pack_stock;
                        //     $stock_up['sys_qty'] = $store_pack_qty;
                        //     $stock_up['loose_qty'] = $store_loose_qty;
                        //     Ph_intra_store_batch_stock::where(['intra_store_id'=>$post_data['to_department_id'],'item_id'=>$result->item_id,'batch_no'=>$result->batch_no])->update($stock_up);
                        //     $intra_store_batch_id = $check_stock->id;
                        // }
                        // else
                        // {
                        //     ########## if data exist then insert data in Ph_intra_store_batch_stock table
                        //     $current_pack_stock = $result->pack_qty;
                        //     $current_loose_stock = $result->issue_quantity;
                        //     $ins_db = new Ph_intra_store_batch_stock;
                        //     $ins_db->intra_store_id = $post_data['to_department_id'];
                        //     $ins_db->intra_store_name = get_ph_intra_store_by_id($post_data['to_department_id'])->name;
                        //     $ins_db->item_id = $result->item_id;
                        //     $ins_db->item_name = $result->item_name;
                        //     $ins_db->batch_no = $result->batch_no;
                        //     $ins_db->unit = $result->item_unit;
                        //     $ins_db->category = $batch->category;
                        //     $ins_db->mrp = $result->item_mrp;
                        //     $ins_db->sale_rs = $result->item_mrp;
                        //     $ins_db->sys_qty = $result->pack_qty;
                        //     $ins_db->loose_qty = $result->issue_quantity;
                        //     $ins_db->expiry_date = $result->exp_date;
                        //     $ins_db->ptr = $result->item_ptr;
                        //     $ins_db->save();
                        //     $intra_store_batch_id = $ins_db->id;
                        // }
                        // //  get current pharmacy intra sotre stock as per date
                        // $todayIntraStoreStock = MasterPharmacyController::get_today_ph_intra_stock_as_per_current_date($post_data['to_department_id'],$result->item_id, $intra_store_batch_id, $result->batch_no);
                        // if($todayIntraStoreStock)
                        // {
                        //     ##########  update daily pharmacy stock quantity
                        //     $current_date = date('d-m-Y');
                        //     $issue_pack_qty = $result->issue_quantity / $result->item_unit;
                        //     $item_issue_price = round(($issue_pack_qty * $result->item_mrp),2);
                        //     $ph_daily_stock['intra_store_receive_quantity'] = $todayIntraStoreStock->intra_store_receive_quantity + $result->issue_quantity;
                        //     $ph_daily_stock['intra_store_receive_quantity_total_amount'] = $todayIntraStoreStock->intra_store_receive_quantity_total_amount + $item_issue_price;
                        //     $ph_daily_stock['closing_quantity'] = $todayIntraStoreStock->closing_quantity + $result->issue_quantity;
                        //     $ph_daily_stock['closing_quantity_total_amount'] = $todayIntraStoreStock->closing_quantity_total_amount + $item_issue_price;
                        //     DB::table('ph_intra_store_daily_stocks')->where(['intra_store_id'=>$post_data['to_department_id'],'item_id'=>$result->item_id,'batch_id'=>$intra_store_batch_id,'batch_no'=>$result->batch_no,'current_date'=>$current_date])->update($ph_daily_stock);
                        // }
                    }
                    ########## insert data in Ph_intra_store_request_against_issue table
                    $db = new Ph_intra_store_request_against_issue;
                    $db->from_department_id = $rows->from_department_id;
                    $db->requisition_no = $requisition_no;
                    $db->to_department_id = $post_data['to_department_id'];
                    $db->to_department_name = get_ph_intra_store_by_id($post_data['to_department_id'])->name;
                    $db->issue_no = $issue_no;
                    $db->request_by_id = Auth()->User()->id;
                    $db->request_by_name = Auth()->User()->name;
                    $db->center_code = Auth()->User()->center_code;
                    $db->created_by_id = Auth()->User()->id;
                    $db->created_by_name = Auth()->User()->name;
                    $db->issue_type = 'direct';
                    $db->type = 'direct';
                    $db->remarks = $post_data['remarks'];
                    $db->timestamp = $this->timestamp;
                    $db->save();
                    $last_id = DB::getPdo()->lastInsertId();
                    ##########  delete cart
                    $cart_qrys = DB::table('ph_intra_direct_issue_session_carts')->where('session_id',$session_id)->delete();
                    $other_url = "$last_id/intra-store-request-against-receipt/$this->timestamp";
                    return $response = [
                        'status' => 200,
                        'other_url' =>$other_url,
                        'msg'=> 'Item Issue successfullty.',
                    ];
                }
                else
                {
                    return $response = [
                        'status' => 203,
                        'msg'=> 'Item not added yet!!!',
                    ];
                }
            });
            if($transaction_qry['status']==200)
            {
                return redirect()->back()->with(['success'=>'Item Issue successfullty.','other_url'=>$transaction_qry['other_url']]);
            }
            else
            {
                return redirect()->back()->with('error',$transaction_qry['msg']);
            }
        }   
    }
    function intra_store_receive(Request $request)
    {
        $page_data = array("page_title" => "Pharmacy Sale", "page_url" => "pharmacy/transaction/sale/ph-sale",'store_url'=>'pharmacy/store-item-type-master','delete_url'=>'delete-item-type-master');
        $results = Ph_intra_store_user_wise::where('user_id',Auth()->User()->id)->orderBy('id','DESC')->get();
        return view('pharmacy/intra_store_receive',['results'=>$results,'page_data'=>$page_data]);
    }
    function get_issue_request_by_store_id(Request $request)
    {
        if($post_data = $request->post())
        {
            
            $results = Ph_intra_store_request_against_issue::where(['status'=>0, 'to_department_id'=>$post_data['request_id'], 'request_by_id'=>Auth()->User()->id])->get();
            $output = '<option value="">~~Select One~~</option>';
            foreach($results as $result)
            {
                $output .= '<option value="'.$result->id.'">'.$result->requisition_no.'</option>';
            }
            echo $output;
        }
    }
    function store_intra_store_receive(Request $request)
    {
        if($post_data = $request->all())
        {
            $page_data = array("page_title" => "Pharmacy Sale", "page_url" => "pharmacy/transaction/sale/ph-sale",'store_url'=>'pharmacy/store-item-type-master','delete_url'=>'delete-item-type-master');
            $results = Ph_intra_store_user_wise::where('user_id',Auth()->User()->id)->orderBy('id','DESC')->get();
            $dep_issue_scheme = get_admin_ph_is_department_issue_schemes_by_id(1);
            $result = Ph_intra_store_request_against_issue::where(['id'=>$post_data['Ph_intra_store_request_against_issue_id'],'status'=>0])->first();
            $sub_results = Ph_intra_store_request_against_issue_cart::where(['issue_no'=>$result->issue_no,'requisition_no'=>$result->requisition_no])->get();
            if($post_data['check_status']==0)
            {

                return view('pharmacy/intra_store_receive',['results'=>$results,'page_data'=>$page_data,'sub_results'=>$sub_results,'result'=>$result,'post_data'=>$post_data]);
            }
            else if($post_data['check_status']==1)
            {
                if($post_data['issue_order_id']==true && $result==true)
                {
                    $receive_no = 'REC'.time().$i;
                    ##########  store data in intra store receive table
                    $db = new Ph_intra_store_receive;
                    $db->type = $result->type;
                    $db->receive_no = $receive_no;
                    $db->requisition_no = $result->requisition_no;
                    $db->request_date = $result->request_date;
                    $db->from_department_id = $result->from_department_id;
                    $db->to_department_id = $result->to_department_id;
                    $db->to_department_name = $result->to_department_name;
                    $db->request_by_id = $result->request_by_id;
                    $db->request_by_name = $result->request_by_name;
                    $db->issue_by_id = $result->issue_by_id;
                    $db->issue_by_name = $result->issue_by_name;
                    $db->issue_no = $result->issue_no;
                    $db->remarks = $result->remarks;
                    $db->issue_type = $result->issue_type;
                    $db->center_code = Auth()->User()->center_code;
                    $db->created_by_id = Auth()->User()->id;
                    $db->created_by_name = Auth()->User()->name;
                    $db->save();
                    $last_receive_id = DB::getPdo()->lastInsertId();
                    ##########  get all request againest issue cart data
                    $j=0;
                    for($j=0; $j<count($post_data['issue_order_id']); $j++)
                    {
                        
                        $sub_result = Ph_intra_store_request_against_issue_cart::where(['order_id'=>$post_data['issue_order_id'][$j]])->first();
                        if($sub_result)
                        {
                            $total_sale_price = $sub_result->pack_qty * $sub_result->mrp;
                            $cart_order_id = time().++$k;
                            ##########  insert data in intra store receive cart
                            $subdb = new Ph_intra_store_receive_cart;
                            $subdb->receive_no = $receive_no;
                            $subdb->issue_no = $sub_result->issue_no;
                            $subdb->order_id = $cart_order_id;
                            $subdb->item_name = $sub_result->item_name;
                            $subdb->item_id = $sub_result->item_id;
                            $subdb->item_type_id = $sub_result->item_type_id;
                            $subdb->item_type_name = $sub_result->item_type_name;
                            $subdb->hsn_code = $sub_result->hsn_code;
                            $subdb->ph_schdule_drug_id = $sub_result->ph_schdule_drug_id;
                            $subdb->ph_schdule_drug_name = $sub_result->ph_schdule_drug_name;
                            $subdb->ph_packaging_id = $sub_result->ph_packaging_id;
                            $subdb->ph_packaging_name = $sub_result->ph_packaging_name;
                            $subdb->item_unit = $sub_result->item_unit;
                            $subdb->intra_store_id = $sub_result->intra_store_id;
                            $subdb->intra_store_name = $sub_result->intra_store_name;
                            $subdb->item_category = $sub_result->item_category;
                            $subdb->batch_no = $sub_result->batch_no;
                            $subdb->batch_id = $sub_result->batch_id;
                            $subdb->exp_date = $sub_result->exp_date;
                            $subdb->ptr = $sub_result->ptr;
                            $subdb->mrp = $sub_result->mrp;
                            $subdb->scheme_type = $dep_issue_scheme->scheme_type;
                            $subdb->scheme_type_amt = $dep_issue_scheme->scheme_type_amt;
                            $subdb->dept_loose = $sub_result->dept_loose;
                            $subdb->system_loose = $sub_result->system_loose;
                            $subdb->req_loose = $sub_result->req_loose;
                            $subdb->req_strip = $sub_result->req_strip;
                            $subdb->pack_qty = $sub_result->pack_qty;
                            $subdb->loose = $sub_result->loose;
                            $subdb->pending_strip = $sub_result->pending_strip;
                            $subdb->center_code = Auth()->User()->center_code;
                            $subdb->created_by_id = Auth()->User()->id;
                            $subdb->created_by_name = Auth()->User()->name;
                            $subdb->save();
                            ##########  after cart insertation check intra store stock 
                            $check_stock = Ph_intra_store_batch_stock::where(['intra_store_id'=>$sub_result->intra_store_id,'item_id'=>$sub_result->item_id,'batch_no'=>$sub_result->batch_no])->first();
                            if($check_stock)
                            {
                                ##########  if data exist then updat data in Ph_intra_store_batch_stock table
                                $current_pack_stock = $check_stock->sys_qty;
                                $current_loose_stock = $check_stock->loose_qty;
                                $loose_qty = $sub_result->loose +  $current_loose_stock;
                                $pack_qty = $sub_result->pack_qty + $current_pack_stock;
                                $stock_up['sys_qty'] = $pack_qty;
                                $stock_up['loose_qty'] = $loose_qty;
                                Ph_intra_store_batch_stock::where(['intra_store_id'=>$sub_result->intra_store_id,'item_id'=>$sub_result->item_id,'batch_no'=>$sub_result->batch_no])->update($stock_up);
                                $intra_store_batch_id = $check_stock->id;
                            }
                            else
                            {
                                ########## if data exist then insert data in Ph_intra_store_batch_stock table
                                $current_pack_stock = $sub_result->pack_qty;
                                $current_loose_stock = $sub_result->loose;
                                $ins_db = new Ph_intra_store_batch_stock;
                                $ins_db->intra_store_id = $sub_result->intra_store_id;
                                $ins_db->intra_store_name = $sub_result->intra_store_name;
                                $ins_db->item_id = $sub_result->item_id;
                                $ins_db->item_name = $sub_result->item_name;
                                $ins_db->batch_no = $sub_result->batch_no;
                                $ins_db->unit = $sub_result->item_unit;
                                $ins_db->category = $sub_result->item_category;
                                $ins_db->mrp = $sub_result->mrp;
                                $ins_db->sale_rs = $sub_result->mrp;
                                $ins_db->sys_qty = $sub_result->pack_qty;
                                $ins_db->loose_qty = $sub_result->loose;
                                $ins_db->expiry_date = $sub_result->exp_date;
                                $ins_db->ptr = $sub_result->ptr;
                                $ins_db->save();
                                $intra_store_batch_id = $ins_db->id;
                            }
                            //  get current pharmacy intra sotre stock as per date
                            $todayIntraStoreStock = MasterPharmacyController::get_today_ph_intra_stock_as_per_current_date($sub_result->intra_store_id,$sub_result->item_id, $intra_store_batch_id, $sub_result->batch_no);
                            if($todayIntraStoreStock)
                            {
                                ##########  update daily pharmacy stock quantity
                                $current_date = date('d-m-Y');
                                $total_amount = $base_price;
                                $ph_daily_stock['intra_store_receive_quantity'] = $todayIntraStoreStock->intra_store_receive_quantity + $sub_result->loose;
                                $ph_daily_stock['intra_store_receive_quantity_total_amount'] = $todayIntraStoreStock->intra_store_receive_quantity_total_amount + $total_sale_price;
                                $ph_daily_stock['closing_quantity'] = $todayIntraStoreStock->closing_quantity + $sub_result->loose;
                                $ph_daily_stock['closing_quantity_total_amount'] = $todayIntraStoreStock->closing_quantity_total_amount + $total_sale_price;
                                DB::table('ph_intra_store_daily_stocks')->where(['intra_store_id'=>$sub_result->intra_store_id,'item_id'=>$sub_result->item_id,'batch_id'=>$intra_store_batch_id,'batch_no'=>$sub_result->batch_no,'current_date'=>$current_date])->update($ph_daily_stock);
                            }
                            ##########  insert data in intra store current stock table
                            $db_crnt = new Ph_intra_store_current_stock;
                            $db_crnt->intra_store_id = $sub_result->intra_store_id;
                            $db_crnt->intra_store_name = $sub_result->intra_store_name;
                            $db_crnt->item_id = $sub_result->item_id;
                            $db_crnt->item_name = $sub_result->item_name;
                            $db_crnt->batch_id = $sub_result->batch_id;
                            $db_crnt->batch_no = $sub_result->batch_no;
                            $db_crnt->item_unit = $sub_result->item_unit;
                            $db_crnt->ptr = $sub_result->ptr;
                            $db_crnt->mrp = $sub_result->mrp;
                            $db_crnt->exp_date = $sub_result->exp_date;
                            $db_crnt->loose_qty = $current_loose_stock;
                            $db_crnt->add_date = time();
                            $db_crnt->save();
                            
                            ##########  update request against issue cart status
                            Ph_intra_store_request_against_issue_cart::where(['issue_no'=>$result->issue_no,'order_id'=>$sub_result->order_id])->update(['status'=>1]);
                        }
                    }
                    ##########  update request against issue record
                    Ph_intra_store_request_against_issue::where(['id'=>$post_data['Ph_intra_store_request_against_issue_id'],'status'=>0])->update(['status'=>1]);
                    $other_url = "/pharmacy/transaction/intra-store/$last_receive_id/intra-store-receive-invoice/$result->issue_no";
                    return redirect('pharmacy/transaction/intra-store/intra-store-receive')->with(['success'=>'item received successfully.','other_url'=>$other_url]);
                }
                else
                {
                    return redirect('pharmacy/transaction/intra-store/intra-store-receive')->with('error',"No Item Selected Yet.");
                }
            }
            
        }   
    }
    function intra_store_receive_invoice($id, $issue_no)
    {
        $page_data = get_current_page_data();
        $rows = Ph_intra_store_receive::where(['issue_no'=>$issue_no])->first();
        $results = Ph_intra_store_receive_cart::where(['issue_no'=>$rows->issue_no])->get();
        return view('pharmacy/intra_store_receive_invoice',['results'=>$results,'page_data'=>$page_data,'rows'=>$rows]);
    }
    function old_get_issue_request_by_store_id(Request $request)
    {
        if($post_data = $request->post())
        {
            
            $results = Ph_intra_store_request_against_issue::where(['status'=>0, 'to_department_id'=>$post_data['request_id'], 'request_by_id'=>Auth()->User()->id])->get();
            $output = '
                <table class="table table-striped table-hover full-width"
                id="example4">
                    <thead>
                        <tr class="theade_tr_style">
                            <th nowrap> Issue No </th>
                            <th>
                                &nbsp;&nbsp;<input type="checkbox" name="all_data" value="check_all" class="all_data"> &nbsp;All	
                            </th>
                            
                        </tr>
                    </thead>
                <tbody>
            ';
            if(count($results)>0){
            foreach($results as $result)
            {
                $sub_results = Ph_intra_store_request_against_issue_cart::where(['issue_no'=>$result->issue_no,'status'=>0])->get();
                $output .= '
                <tr>
                    <td>'.$result->issue_no.'</td>
                    <td>
                        <div class="table-scrollable">
                            <table class="table table-striped table-hover full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap>
                                            <input type="checkbox" name="all_issue_data[]" class="all_issue_data all_issue_data_'.$result->issue_no.'" id="" value="'.$result->issue_no.'" data-issue_no="'.$result->issue_no.'"> &nbsp;All
                                        </th>
                                        <th>Item</th>
                                        <th>Receive Quantity(Loose)</th>
                                        <th>Rack</th>
                                        
                                    </tr>
                                </thead>
                                <tbody>';
                                foreach($sub_results as $sub_result){
             $output .= '             <tr>
                                        <td>
                                            <input type="checkbox" value="'.$sub_result->order_id.'" id="issue_order_no_'.$sub_result->issue_no.'" name="issue_order_id[]" class="issue_order_no issue_order_no_'.$sub_result->issue_no.'" data-issue_no="'.$sub_result->issue_no.'">
                                        </td>
                                        <td>'.$sub_result->item_name.'</td>
                                        <td>'.$sub_result->loose.'	</td>
                                        <td>	</td>
                                    </tr>';
                                    }
             $output .= '       </tbody>
                            </table>
                        </div>
                    </td>
                </tr>
                ';
            } }else{
            $output .= '
                <tr>
                    <td colspan="9" align="center"> No data Available.</td>
                </tr>
            </tbody>
            ';
            }
            echo $output;
        }
    }
    function old_store_intra_store_receive(Request $request)
    {
        if($post_data = $request->all())
        {
            $dep_issue_scheme = get_admin_ph_is_department_issue_schemes_by_id(1);
            if(@$post_data['all_data']=='check_all')
            {
                for($i=0; $i<count(@$post_data['all_issue_data']); $i++)
                {
                    ##########  get all request againest issue data
                    $results = Ph_intra_store_request_against_issue::where(['issue_no'=>$post_data['all_issue_data'][$i]])->get();
                    foreach($results as $result)
                    {
                        $receive_no = 'REC'.time().$i;
                        ##########  store data in intra store receive table
                        $db = new Ph_intra_store_receive;
                        $db->type = $result->type;
                        $db->receive_no = $receive_no;
                        $db->requisition_no = $result->requisition_no;
                        $db->request_date = $result->request_date;
                        $db->from_department_id = $result->from_department_id;
                        $db->to_department_id = $result->to_department_id;
                        $db->to_department_name = $result->to_department_name;
                        $db->request_by_id = $result->request_by_id;
                        $db->request_by_name = $result->request_by_name;
                        $db->issue_by_id = $result->issue_by_id;
                        $db->issue_by_name = $result->issue_by_name;
                        $db->issue_no = $result->issue_no;
                        $db->remarks = $result->remarks;
                        $db->issue_type = $result->issue_type;
                        $db->center_code = Auth()->User()->center_code;
                        $db->created_by_id = Auth()->User()->id;
                        $db->created_by_name = Auth()->User()->name;
                        $db->save();
                        ##########  get all request againest issue cart data
                        $sub_results = Ph_intra_store_request_against_issue_cart::where(['issue_no'=>$result->issue_no])->get();
                        if($sub_results)
                        {
                            $j=1;
                            foreach($sub_results as $sub_result)
                            {
                                $total_sale_price = $sub_result->pack_qty * $sub_result->mrp;
                                $cart_order_id = time().$j++;
                                ##########  insert data in intra store receive cart
                                $subdb = new Ph_intra_store_receive_cart;
                                $subdb->receive_no = $receive_no;
                                $subdb->issue_no = $sub_result->issue_no;
                                $subdb->order_id = $cart_order_id;
                                $subdb->item_name = $sub_result->item_name;
                                $subdb->item_id = $sub_result->item_id;
                                $subdb->item_type_id = $sub_result->item_type_id;
                                $subdb->item_type_name = $sub_result->item_type_name;
                                $subdb->hsn_code = $sub_result->hsn_code;
                                $subdb->ph_schdule_drug_id = $sub_result->ph_schdule_drug_id;
                                $subdb->ph_schdule_drug_name = $sub_result->ph_schdule_drug_name;
                                $subdb->ph_packaging_id = $sub_result->ph_packaging_id;
                                $subdb->ph_packaging_name = $sub_result->ph_packaging_name;
                                $subdb->item_unit = $sub_result->item_unit;
                                $subdb->intra_store_id = $sub_result->intra_store_id;
                                $subdb->intra_store_name = $sub_result->intra_store_name;
                                $subdb->item_category = $sub_result->item_category;
                                $subdb->batch_no = $sub_result->batch_no;
                                $subdb->batch_id = $sub_result->batch_id;
                                $subdb->exp_date = $sub_result->exp_date;
                                $subdb->ptr = $sub_result->ptr;
                                $subdb->mrp = $sub_result->mrp;
                                $subdb->scheme_type = $dep_issue_scheme->scheme_type;
                                $subdb->scheme_type_amt = $dep_issue_scheme->scheme_type_amt;
                                $subdb->dept_loose = $sub_result->dept_loose;
                                $subdb->system_loose = $sub_result->system_loose;
                                $subdb->req_loose = $sub_result->req_loose;
                                $subdb->req_strip = $sub_result->req_strip;
                                $subdb->pack_qty = $sub_result->pack_qty;
                                $subdb->loose = $sub_result->loose;
                                $subdb->pending_strip = $sub_result->pending_strip;
                                $subdb->center_code = Auth()->User()->center_code;
                                $subdb->created_by_id = Auth()->User()->id;
                                $subdb->created_by_name = Auth()->User()->name;
                                $subdb->save();
                                ##########  after cart insertation check intra store stock 
                                $check_stock = Ph_intra_store_batch_stock::where(['intra_store_id'=>$sub_result->intra_store_id,'item_id'=>$sub_result->item_id,'batch_no'=>$sub_result->batch_no])->first();
                                if($check_stock)
                                {
                                    ##########  if data exist then updat data in Ph_intra_store_batch_stock table
                                    $current_pack_stock = $check_stock->sys_qty;
                                    $current_loose_stock = $check_stock->loose_qty;
                                    $loose_qty = $sub_result->loose +  $current_loose_stock;
                                    $pack_qty = $sub_result->pack_qty + $current_pack_stock;
                                    $stock_up['sys_qty'] = $pack_qty;
                                    $stock_up['loose_qty'] = $loose_qty;
                                    Ph_intra_store_batch_stock::where(['intra_store_id'=>$sub_result->intra_store_id,'item_id'=>$sub_result->item_id,'batch_no'=>$sub_result->batch_no])->update($stock_up);
                                    $intra_store_batch_id = $check_stock->id;
                                }
                                else
                                {
                                    ########## if data exist then insert data in Ph_intra_store_batch_stock table
                                    $current_pack_stock = $sub_result->pack_qty;
                                    $current_loose_stock = $sub_result->loose;
                                    $ins_db = new Ph_intra_store_batch_stock;
                                    $ins_db->intra_store_id = $sub_result->intra_store_id;
                                    $ins_db->intra_store_name = $sub_result->intra_store_name;
                                    $ins_db->item_id = $sub_result->item_id;
                                    $ins_db->item_name = $sub_result->item_name;
                                    $ins_db->batch_no = $sub_result->batch_no;
                                    $ins_db->unit = $sub_result->item_unit;
                                    $ins_db->category = $sub_result->item_category;
                                    $ins_db->mrp = $sub_result->mrp;
                                    $ins_db->sale_rs = $sub_result->mrp;
                                    $ins_db->sys_qty = $sub_result->pack_qty;
                                    $ins_db->loose_qty = $sub_result->loose;
                                    $ins_db->expiry_date = $sub_result->exp_date;
                                    $ins_db->ptr = $sub_result->ptr;
                                    $ins_db->save();
                                    $intra_store_batch_id = $ins_db->id;
                                }
                                //  get current pharmacy intra sotre stock as per date
                                $todayIntraStoreStock = MasterPharmacyController::get_today_ph_intra_stock_as_per_current_date($sub_result->intra_store_id,$sub_result->item_id, $intra_store_batch_id, $sub_result->batch_no);
                                if($todayIntraStoreStock)
                                {
                                    ##########  update daily pharmacy stock quantity
                                    $current_date = date('d-m-Y');
                                    $total_amount = $base_price;
                                    $ph_daily_stock['intra_store_receive_quantity'] = $todayIntraStoreStock->intra_store_receive_quantity + $sub_result->loose;
                                    $ph_daily_stock['intra_store_receive_quantity_total_amount'] = $todayIntraStoreStock->intra_store_receive_quantity_total_amount + $total_sale_price;
                                    $ph_daily_stock['closing_quantity'] = $todayIntraStoreStock->closing_quantity + $sub_result->loose;
                                    $ph_daily_stock['closing_quantity_total_amount'] = $todayIntraStoreStock->closing_quantity_total_amount + $total_sale_price;
                                    DB::table('ph_intra_store_daily_stocks')->where(['intra_store_id'=>$sub_result->intra_store_id,'item_id'=>$sub_result->item_id,'batch_id'=>$intra_store_batch_id,'batch_no'=>$sub_result->batch_no,'current_date'=>$current_date])->update($ph_daily_stock);
                                }
                                ##########  insert data in intra store current stock table
                                $db_crnt = new Ph_intra_store_current_stock;
                                $db_crnt->intra_store_id = $sub_result->intra_store_id;
                                $db_crnt->intra_store_name = $sub_result->intra_store_name;
                                $db_crnt->item_id = $sub_result->item_id;
                                $db_crnt->item_name = $sub_result->item_name;
                                $db_crnt->batch_id = $sub_result->batch_id;
                                $db_crnt->batch_no = $sub_result->batch_no;
                                $db_crnt->item_unit = $sub_result->item_unit;
                                $db_crnt->ptr = $sub_result->ptr;
                                $db_crnt->mrp = $sub_result->mrp;
                                $db_crnt->exp_date = $sub_result->exp_date;
                                $db_crnt->loose_qty = $current_loose_stock;
                                $db_crnt->add_date = time();
                                $db_crnt->save();
                                
                                ##########  update request against issue cart status
                                Ph_intra_store_request_against_issue_cart::where(['issue_no'=>$result->issue_no,'order_id'=>$sub_result->order_id])->update(['status'=>1]);

                            }
                        }
                        ##########  update request against issue record
                        Ph_intra_store_request_against_issue::where(['issue_no'=>$post_data['all_issue_data'][$i]])->update(['status'=>1]);
                    }
                }
                return redirect()->back()->with('success',"Intra Store Receive Successfully.");
            }
            else
            {
                return redirect()->back()->with('error',"Please Select all stock.");
            }

            // if(@$post_data['all_data']=='' && @$post_data['all_issue_data']!='')
            // {
            //     for($i=0; $i<count(@$post_data['all_issue_data']); $i++)
            //     {
            //         ##########  get all request againest issue data
            //         $results = Ph_intra_store_request_against_issue::where(['issue_no'=>$post_data['all_issue_data'][$i]])->get();
            //         foreach($results as $result)
            //         {
            //             $receive_no = 'REC'.time().$i;
            //             ##########  store data in intra store receive table
            //             $db = new Ph_intra_store_receive;
            //             $db->type = $result->type;
            //             $db->receive_no = $receive_no;
            //             $db->requisition_no = $result->requisition_no;
            //             $db->request_date = $result->request_date;
            //             $db->from_department_id = $result->from_department_id;
            //             $db->to_department_id = $result->to_department_id;
            //             $db->to_department_name = $result->to_department_name;
            //             $db->request_by_id = $result->request_by_id;
            //             $db->request_by_name = $result->request_by_name;
            //             $db->issue_by_id = $result->issue_by_id;
            //             $db->issue_by_name = $result->issue_by_name;
            //             $db->issue_no = $result->issue_no;
            //             $db->remarks = $result->remarks;
            //             $db->issue_type = $result->issue_type;
            //             $db->center_code = Auth()->User()->center_code;
            //             $db->created_by_id = Auth()->User()->id;
            //             $db->created_by_name = Auth()->User()->name;
            //             $db->save();
            //             ##########  get all request againest issue cart data
            //             $sub_results = Ph_intra_store_request_against_issue_cart::where(['issue_no'=>$result->issue_no])->get();
            //             {
            //                 $j=0;
            //                 $flag =0;
            //                 foreach($sub_results as $sub_result)
            //                 {
            //                     @$post_data['issue_order_id'][$j];
            //                     $req_cart_qry = Ph_intra_store_request_against_issue_cart::where(['issue_no'=>$result->issue_no,'order_id'=>@$post_data['issue_order_id'][$j]])->first();
                                
            //                     if($req_cart_qry)
            //                     {
            //                         $cart_order_id = time().$j;
            //                         ##########  insert data in intra store receive cart
            //                         $subdb = new Ph_intra_store_receive_cart;
            //                         $subdb->receive_no = $receive_no;
            //                         $subdb->issue_no = $sub_result->issue_no;
            //                         $subdb->order_id = $cart_order_id;
            //                         $subdb->item_name = $sub_result->item_name;
            //                         $subdb->item_id = $sub_result->item_id;
            //                         $subdb->item_type_id = $sub_result->item_type_id;
            //                         $subdb->item_type_name = $sub_result->item_type_name;
            //                         $subdb->hsn_code = $sub_result->hsn_code;
            //                         $subdb->ph_schdule_drug_id = $sub_result->ph_schdule_drug_id;
            //                         $subdb->ph_schdule_drug_name = $sub_result->ph_schdule_drug_name;
            //                         $subdb->ph_packaging_id = $sub_result->ph_packaging_id;
            //                         $subdb->ph_packaging_name = $sub_result->ph_packaging_name;
            //                         $subdb->item_unit = $sub_result->item_unit;
            //                         $subdb->intra_store_id = $sub_result->intra_store_id;
            //                         $subdb->intra_store_name = $sub_result->intra_store_name;
            //                         $subdb->item_category = $sub_result->item_category;
            //                         $subdb->batch_no = $sub_result->batch_no;
            //                         $subdb->batch_id = $sub_result->batch_id;
            //                         $subdb->exp_date = $sub_result->exp_date;
            //                         $subdb->ptr = $sub_result->ptr;
            //                         $subdb->mrp = $sub_result->mrp;
            //                         $subdb->scheme_type = $dep_issue_scheme->scheme_type;
            //                         $subdb->scheme_type_amt = $dep_issue_scheme->scheme_type_amt;
            //                         $subdb->dept_loose = $sub_result->dept_loose;
            //                         $subdb->system_loose = $sub_result->system_loose;
            //                         $subdb->req_loose = $sub_result->req_loose;
            //                         $subdb->req_strip = $sub_result->req_strip;
            //                         $subdb->pack_qty = $sub_result->pack_qty;
            //                         $subdb->loose = $sub_result->loose;
            //                         $subdb->pending_strip = $sub_result->pending_strip;
            //                         $subdb->center_code = Auth()->User()->center_code;
            //                         $subdb->created_by_id = Auth()->User()->id;
            //                         $subdb->created_by_name = Auth()->User()->name;
            //                         $subdb->save();
            //                         ##########  after cart insertation check intra store stock 
            //                         $check_stock = Ph_intra_store_batch_stock::where(['intra_store_id'=>$sub_result->intra_store_id,'item_id'=>$sub_result->item_id,'batch_no'=>$sub_result->batch_no])->first();
            //                         if($check_stock)
            //                         {
            //                             ##########  if data exist then updat data in Ph_intra_store_batch_stock table
            //                             $current_pack_stock = $check_stock->sys_qty;
            //                             $current_loose_stock = $check_stock->loose_qty;
            //                             $loose_qty = $sub_result->loose +  $current_loose_stock;
            //                             $pack_qty = $sub_result->pack_qty + $current_pack_stock;
            //                             $stock_up['sys_qty'] = $pack_qty;
            //                             $stock_up['loose_qty'] = $loose_qty;
            //                             Ph_intra_store_batch_stock::where(['intra_store_id'=>$sub_result->intra_store_id,'item_id'=>$sub_result->item_id,'batch_no'=>$sub_result->batch_no])->update($stock_up);
            //                         }
            //                         else
            //                         {
            //                             ########## if data exist then insert data in Ph_intra_store_batch_stock table
            //                             $current_pack_stock = $sub_result->pack_qty;
            //                             $current_loose_stock = $sub_result->loose;
            //                             $ins_db = new Ph_intra_store_batch_stock;
            //                             $ins_db->intra_store_id = $sub_result->intra_store_id;
            //                             $ins_db->intra_store_name = $sub_result->intra_store_name;
            //                             $ins_db->item_id = $sub_result->item_id;
            //                             $ins_db->item_name = $sub_result->item_name;
            //                             $ins_db->batch_no = $sub_result->batch_no;
            //                             $ins_db->unit = $sub_result->item_unit;
            //                             $ins_db->category = $sub_result->item_category;
            //                             $ins_db->mrp = $sub_result->mrp;
            //                             $ins_db->sale_rs = $sub_result->mrp;
            //                             $ins_db->sys_qty = $sub_result->pack_qty;
            //                             $ins_db->loose_qty = $sub_result->loose;
            //                             $ins_db->expiry_date = $sub_result->exp_date;
            //                             $ins_db->ptr = $sub_result->ptr;
            //                             $ins_db->save();
            //                         }
            //                         ##########  insert data in intra store current stock table
            //                         $db_crnt = new Ph_intra_store_current_stock;
            //                         $db_crnt->intra_store_id = $sub_result->intra_store_id;
            //                         $db_crnt->intra_store_name = $sub_result->intra_store_name;
            //                         $db_crnt->item_id = $sub_result->item_id;
            //                         $db_crnt->item_name = $sub_result->item_name;
            //                         $db_crnt->batch_id = $sub_result->batch_id;
            //                         $db_crnt->batch_no = $sub_result->batch_no;
            //                         $db_crnt->item_unit = $sub_result->item_unit;
            //                         $db_crnt->ptr = $sub_result->ptr;
            //                         $db_crnt->mrp = $sub_result->mrp;
            //                         $db_crnt->exp_date = $sub_result->exp_date;
            //                         $db_crnt->loose_qty = $current_loose_stock;
            //                         $db_crnt->add_date = time();
            //                         $db_crnt->save();
            //                         ##########  update ph_grn_batches stock quantity
            //                         $grn_row = Ph_grn_batches::where(['item_id'=>$sub_result->item_id,'batch_no'=>$sub_result->batch_no])->first();
            //                         $current_grn_loose_qty = $grn_row->loose_qty - $sub_result->loose;
            //                         $current_grn_pack_qty = $grn_row->sys_qty - $sub_result->pack_qty;
            //                         Ph_grn_batches::where(['item_id'=>$sub_result->item_id,'batch_no'=>$sub_result->batch_no])->update(['sys_qty'=>$current_grn_pack_qty,'loose_qty'=>$current_grn_loose_qty]);
            //                         ########## variable for batch transactions & department wise stock
            //                         $today_date = date('d-m-Y');
            //                         $transaction_type = 'intra_store_receive';
            //                         $transaction_id = $cart_order_id;
            //                         $batch_id = $sub_result->id;
            //                         $batch_no = $sub_result->batch_no;
            //                         $item_id = $sub_result->item_id;
            //                         $item_name = $sub_result->item_name;
            //                         $item_unit = $sub_result->unit;
            //                         $category = $sub_result->category;
            //                         $ptr = $sub_result->ptr;
            //                         $mrp = $sub_result->mrp;
            //                         $exp_date = $sub_result->expiry_date;
            //                         $add_date = $today_date;
            //                         $add_time = date("h:i:s A");
            //                         $credit_qty = 0;
            //                         $item_row = get_ph_grn_purchase_carts($batch_no,$item_id,$item_name,$exp_date);
            //                         $debit_qty = $sub_result->loose_qty;
            //                         $balance_qty = $current_grn_loose_qty;
            //                         $item_tax = '';
            //                         $discount_percent = '';
            //                         $discount_amount = '';
            //                         ########## store data in ph batch transaction
            //                         store_batch_transactions($transaction_type,$transaction_id,$batch_id,$batch_no,$item_id,$item_name,$item_unit,$category,$ptr,$mrp,$exp_date,$add_date,$add_time,$credit_qty,$debit_qty,$balance_qty);
            //                         ########## check department wise stock today availabe or not
            //                         $dep_stock_row = Ph_department_wise_stock::where(['item_id'=>$sub_result->item_id,'batch_no'=>$sub_result->batch_no,'add_date'=>$today_date])->first();
            //                         if($dep_stock_row)
            //                         {
            //                             ########## update data in department wise stock
            //                             $dep_stock_update['loose_qty'] = $balance_qty;
            //                             $dep_stock_update['ptr'] = $ptr;
            //                             $dep_stock_update['mrp'] = $mrp;
            //                             $dep_stock_update['item_tax'] = $item_tax;
            //                             $dep_stock_update['discount_percent'] = $discount_percent;
            //                             $dep_stock_update['discount_amount'] = $discount_amount;
            //                             Ph_department_wise_stock::where(['item_id'=>$sub_result->item_id,'batch_no'=>$sub_result->batch_no,'add_date'=>$today_date])->update($dep_stock_update);
            //                         }
            //                         else
            //                         {
            //                             ########## insert data in department wise stock
            //                             store_ph_department_wise_stocks($item_id,$item_name,$batch_id,$batch_no,$item_unit,$item_tax, $discount_percent, $discount_amount, $ptr, $mrp, $exp_date, $balance_qty, $today_date);
            //                         }
            //                         ##########  update request against issue cart status
            //                         Ph_intra_store_request_against_issue_cart::where(['issue_no'=>$result->issue_no,'order_id'=>$post_data['issue_order_id'][$j]])->update(['status'=>1]);
            //                     }
            //                     else
            //                     {
            //                         $flag = 1;
            //                     }
                                
            //                     $j++;
            //                 }
            //             }

            //             ##########  update request against issue record
            //             $request_status = ($flag==1) ? 0 : 1;
                       
            //             Ph_intra_store_request_against_issue::where(['issue_no'=>$post_data['all_issue_data'][$i]])->update(['status'=>$request_status]);
            //         }
            //     }
            // }
            // if(@$post_data['all_data']=='' && @$post_data['all_issue_data']=='' && @$post_data['issue_order_id']!='')
            // {
            //     for($i=0; $i<count(@$post_data['all_issue_data']); $i++)
            //     {
            //         ##########  get all request againest issue data
            //         $results = Ph_intra_store_request_against_issue::where(['issue_no'=>$post_data['all_issue_data'][$i]])->get();
            //         foreach($results as $result)
            //         {
            //             $receive_no = 'REC'.time().$i;
            //             ##########  store data in intra store receive table
            //             $db = new Ph_intra_store_receive;
            //             $db->type = $result->type;
            //             $db->receive_no = $receive_no;
            //             $db->requisition_no = $result->requisition_no;
            //             $db->request_date = $result->request_date;
            //             $db->from_department_id = $result->from_department_id;
            //             $db->to_department_id = $result->to_department_id;
            //             $db->to_department_name = $result->to_department_name;
            //             $db->request_by_id = $result->request_by_id;
            //             $db->request_by_name = $result->request_by_name;
            //             $db->issue_by_id = $result->issue_by_id;
            //             $db->issue_by_name = $result->issue_by_name;
            //             $db->issue_no = $result->issue_no;
            //             $db->remarks = $result->remarks;
            //             $db->issue_type = $result->issue_type;
            //             $db->center_code = Auth()->User()->center_code;
            //             $db->created_by_id = Auth()->User()->id;
            //             $db->created_by_name = Auth()->User()->name;
            //             $db->save();
            //             ##########  get all request againest issue cart data
            //             $sub_results = Ph_intra_store_request_against_issue_cart::where(['issue_no'=>$result->issue_no])->get();
            //             {
            //                 $j=0;
            //                 $flag =0;
            //                 foreach($sub_results as $sub_result)
            //                 {
            //                     @$post_data['issue_order_id'][$j];
            //                     $req_cart_qry = Ph_intra_store_request_against_issue_cart::where(['issue_no'=>$result->issue_no,'order_id'=>@$post_data['issue_order_id'][$j]])->first();
                                
            //                     if($req_cart_qry)
            //                     {
            //                         $cart_order_id = time().$j;
            //                         ##########  insert data in intra store receive cart
            //                         $subdb = new Ph_intra_store_receive_cart;
            //                         $subdb->receive_no = $receive_no;
            //                         $subdb->issue_no = $sub_result->issue_no;
            //                         $subdb->order_id = $cart_order_id;
            //                         $subdb->item_name = $sub_result->item_name;
            //                         $subdb->item_id = $sub_result->item_id;
            //                         $subdb->item_type_id = $sub_result->item_type_id;
            //                         $subdb->item_type_name = $sub_result->item_type_name;
            //                         $subdb->hsn_code = $sub_result->hsn_code;
            //                         $subdb->ph_schdule_drug_id = $sub_result->ph_schdule_drug_id;
            //                         $subdb->ph_schdule_drug_name = $sub_result->ph_schdule_drug_name;
            //                         $subdb->ph_packaging_id = $sub_result->ph_packaging_id;
            //                         $subdb->ph_packaging_name = $sub_result->ph_packaging_name;
            //                         $subdb->item_unit = $sub_result->item_unit;
            //                         $subdb->intra_store_id = $sub_result->intra_store_id;
            //                         $subdb->intra_store_name = $sub_result->intra_store_name;
            //                         $subdb->item_category = $sub_result->item_category;
            //                         $subdb->batch_no = $sub_result->batch_no;
            //                         $subdb->batch_id = $sub_result->batch_id;
            //                         $subdb->exp_date = $sub_result->exp_date;
            //                         $subdb->ptr = $sub_result->ptr;
            //                         $subdb->mrp = $sub_result->mrp;
            //                         $subdb->scheme_type = $dep_issue_scheme->scheme_type;
            //                         $subdb->scheme_type_amt = $dep_issue_scheme->scheme_type_amt;
            //                         $subdb->dept_loose = $sub_result->dept_loose;
            //                         $subdb->system_loose = $sub_result->system_loose;
            //                         $subdb->req_loose = $sub_result->req_loose;
            //                         $subdb->req_strip = $sub_result->req_strip;
            //                         $subdb->pack_qty = $sub_result->pack_qty;
            //                         $subdb->loose = $sub_result->loose;
            //                         $subdb->pending_strip = $sub_result->pending_strip;
            //                         $subdb->center_code = Auth()->User()->center_code;
            //                         $subdb->created_by_id = Auth()->User()->id;
            //                         $subdb->created_by_name = Auth()->User()->name;
            //                         $subdb->save();
            //                         ##########  after cart insertation check intra store stock 
            //                         $check_stock = Ph_intra_store_batch_stock::where(['intra_store_id'=>$sub_result->intra_store_id,'item_id'=>$sub_result->item_id,'batch_no'=>$sub_result->batch_no])->first();
            //                         if($check_stock)
            //                         {
            //                             ##########  if data exist then updat data in Ph_intra_store_batch_stock table
            //                             $current_pack_stock = $check_stock->sys_qty;
            //                             $current_loose_stock = $check_stock->loose_qty;
            //                             $loose_qty = $sub_result->loose +  $current_loose_stock;
            //                             $pack_qty = $sub_result->pack_qty + $current_pack_stock;
            //                             $stock_up['sys_qty'] = $pack_qty;
            //                             $stock_up['loose_qty'] = $loose_qty;
            //                             Ph_intra_store_batch_stock::where(['intra_store_id'=>$sub_result->intra_store_id,'item_id'=>$sub_result->item_id,'batch_no'=>$sub_result->batch_no])->update($stock_up);
            //                         }
            //                         else
            //                         {
            //                             ########## if data exist then insert data in Ph_intra_store_batch_stock table
            //                             $current_pack_stock = $sub_result->pack_qty;
            //                             $current_loose_stock = $sub_result->loose;
            //                             $ins_db = new Ph_intra_store_batch_stock;
            //                             $ins_db->intra_store_id = $sub_result->intra_store_id;
            //                             $ins_db->intra_store_name = $sub_result->intra_store_name;
            //                             $ins_db->item_id = $sub_result->item_id;
            //                             $ins_db->item_name = $sub_result->item_name;
            //                             $ins_db->batch_no = $sub_result->batch_no;
            //                             $ins_db->unit = $sub_result->item_unit;
            //                             $ins_db->category = $sub_result->item_category;
            //                             $ins_db->mrp = $sub_result->mrp;
            //                             $ins_db->sale_rs = $sub_result->mrp;
            //                             $ins_db->sys_qty = $sub_result->pack_qty;
            //                             $ins_db->loose_qty = $sub_result->loose;
            //                             $ins_db->expiry_date = $sub_result->exp_date;
            //                             $ins_db->ptr = $sub_result->ptr;
            //                             $ins_db->save();
            //                         }
            //                         ##########  insert data in intra store current stock table
            //                         $db_crnt = new Ph_intra_store_current_stock;
            //                         $db_crnt->intra_store_id = $sub_result->intra_store_id;
            //                         $db_crnt->intra_store_name = $sub_result->intra_store_name;
            //                         $db_crnt->item_id = $sub_result->item_id;
            //                         $db_crnt->item_name = $sub_result->item_name;
            //                         $db_crnt->batch_id = $sub_result->batch_id;
            //                         $db_crnt->batch_no = $sub_result->batch_no;
            //                         $db_crnt->item_unit = $sub_result->item_unit;
            //                         $db_crnt->ptr = $sub_result->ptr;
            //                         $db_crnt->mrp = $sub_result->mrp;
            //                         $db_crnt->exp_date = $sub_result->exp_date;
            //                         $db_crnt->loose_qty = $current_loose_stock;
            //                         $db_crnt->add_date = time();
            //                         $db_crnt->save();
            //                         ##########  update ph_grn_batches stock quantity
            //                         $grn_row = Ph_grn_batches::where(['item_id'=>$sub_result->item_id,'batch_no'=>$sub_result->batch_no])->first();
            //                         $current_grn_loose_qty = $grn_row->loose_qty - $sub_result->loose;
            //                         $current_grn_pack_qty = $grn_row->sys_qty - $sub_result->pack_qty;
            //                         Ph_grn_batches::where(['item_id'=>$sub_result->item_id,'batch_no'=>$sub_result->batch_no])->update(['sys_qty'=>$current_grn_pack_qty,'loose_qty'=>$current_grn_loose_qty]);
            //                         ########## variable for batch transactions & department wise stock
            //                         $today_date = date('d-m-Y');
            //                         $transaction_type = 'intra_store_receive';
            //                         $transaction_id = $cart_order_id;
            //                         $batch_id = $sub_result->id;
            //                         $batch_no = $sub_result->batch_no;
            //                         $item_id = $sub_result->item_id;
            //                         $item_name = $sub_result->item_name;
            //                         $item_unit = $sub_result->unit;
            //                         $category = $sub_result->category;
            //                         $ptr = $sub_result->ptr;
            //                         $mrp = $sub_result->mrp;
            //                         $exp_date = $sub_result->expiry_date;
            //                         $add_date = $today_date;
            //                         $add_time = date("h:i:s A");
            //                         $credit_qty = 0;
            //                         $item_row = get_ph_grn_purchase_carts($batch_no,$item_id,$item_name,$exp_date);
            //                         $debit_qty = $sub_result->loose_qty;
            //                         $balance_qty = $current_grn_loose_qty;
            //                         $item_tax = '';
            //                         $discount_percent = '';
            //                         $discount_amount = '';
            //                         ########## store data in ph batch transaction
            //                         store_batch_transactions($transaction_type,$transaction_id,$batch_id,$batch_no,$item_id,$item_name,$item_unit,$category,$ptr,$mrp,$exp_date,$add_date,$add_time,$credit_qty,$debit_qty,$balance_qty);
            //                         ########## check department wise stock today availabe or not
            //                         $dep_stock_row = Ph_department_wise_stock::where(['item_id'=>$sub_result->item_id,'batch_no'=>$sub_result->batch_no,'add_date'=>$today_date])->first();
            //                         if($dep_stock_row)
            //                         {
            //                             ########## update data in department wise stock
            //                             $dep_stock_update['loose_qty'] = $balance_qty;
            //                             $dep_stock_update['ptr'] = $ptr;
            //                             $dep_stock_update['mrp'] = $mrp;
            //                             $dep_stock_update['item_tax'] = $item_tax;
            //                             $dep_stock_update['discount_percent'] = $discount_percent;
            //                             $dep_stock_update['discount_amount'] = $discount_amount;
            //                             Ph_department_wise_stock::where(['item_id'=>$sub_result->item_id,'batch_no'=>$sub_result->batch_no,'add_date'=>$today_date])->update($dep_stock_update);
            //                         }
            //                         else
            //                         {
            //                             ########## insert data in department wise stock
            //                             store_ph_department_wise_stocks($item_id,$item_name,$batch_id,$batch_no,$item_unit,$item_tax, $discount_percent, $discount_amount, $ptr, $mrp, $exp_date, $balance_qty, $today_date);
            //                         }
            //                         ##########  update request against issue cart status
            //                         Ph_intra_store_request_against_issue_cart::where(['issue_no'=>$result->issue_no,'order_id'=>$post_data['issue_order_id'][$j]])->update(['status'=>1]);
            //                     }
            //                     else
            //                     {
            //                         $flag = 1;
            //                     }
                                
            //                     $j++;
            //                 }
            //             }

            //             ##########  update request against issue record
            //             $request_status = ($flag==1) ? 0 : 1;
                       
            //             Ph_intra_store_request_against_issue::where(['issue_no'=>$post_data['all_issue_data'][$i]])->update(['status'=>$request_status]);
            //         }
            //     }
            // }
            
            
        }
        
    }
    function intra_store_return(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['pharmacy_intra_store'] = DB::table('ph_intra_stores')->where('status','1')->get();
        $results = Ph_intra_store_user_wise::where('user_id',Auth()->User()->id)->orderBy('id','DESC')->get();
        return view('pharmacy/intra_store_return',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_intra_store_return(Request $request)
    {
        if($post_data = $request->post())
        {
            $validated = $request->validate([
                'store_id' => 'required',
            ]);
            $response = [];
            $transaction_qry = DB::transaction(function () use ($request, $post_data,$response) {
                ##########  get all session cart data with session code
                $intra_store_return = $request->session()->get('intra_store_return');
                $carts = DB::table('ph_intra_store_return_session_carts')->where(['session_id'=>$intra_store_return])->get();
                ########## check session cart data is exist or not
                if(count($carts)>0)
                {
                    ##########  check store id is valid or not
                    $checkStore = DB::table('ph_intra_stores')->where(['id'=>$post_data['store_id']])->first();
                    if($checkStore)
                    {
                        if(count($carts)>0)
                        {
                            $i=1;
                            $request_no = get_last_row_increment_number('DISI', 'ph_intra_store_returns');
                            $totalBaseAmount = 0; $totalTaxAmount = 0;
                            foreach($carts as $cart)
                            {
                                @$totalBaseAmount += $cart->sale_item_amount;
                                @$totalTaxAmount += $cart->sale_tax_amt;
                                $cart_order_id = time().$i++;
                                ##########  get intra store batch stock
                                $batch_stock = $this->mpc->get_intra_store_batch_stock($post_data['store_id'], $cart->item_id, $cart->batch_no);
                                // get item data 
                                $item = Ph_item_master::where(['id'=>$cart->item_id,'name'=>$cart->item_name])->first();
                                // calculate pack & loose quantity
                                $currentPackQty = round(($batch_stock->loose_qty / @$batch_stock->unit),2);
                                $currentLooseQty = $currentPackQty * $batch_stock->unit;
                                
                                $requestPackQty = $cart->pack_quantity;
                                $requestLooseQty = $requestPackQty * @$batch_stock->unit;
                                
                                if($currentPackQty >= $requestPackQty)
                                {
                                    ##########  insert datainto ph_intra_store_return_carts table
                                    $dbIns = new PhIntraStoreReturnCart;
                                    $dbIns->request_no = $request_no;
                                    $dbIns->order_id = $cart_order_id;
                                    $dbIns->store_id = $post_data['store_id'];
                                    $dbIns->store_name = get_ph_intra_store_by_id($post_data['store_id'])->name;
                                    $dbIns->item_id = @$cart->item_id;
                                    $dbIns->item_name = @$cart->item_name;
                                    $dbIns->item_type_id = @$item->ph_item_type_id;
                                    $dbIns->item_type_name = @$item->ph_item_type_name;
                                    $dbIns->hsn_code = @$item->hns_code;
                                    $dbIns->ph_schdule_drug_id = @$item->ph_schdule_drug_id;
                                    $dbIns->ph_schdule_drug_name = @$item->ph_schdule_drug_name;
                                    $dbIns->ph_packaging_id = @$item->ph_packaging_id;
                                    $dbIns->ph_packaging_name = @$item->ph_packaging_name;
                                    $dbIns->item_unit = @$cart->item_unit;
                                    $dbIns->item_category = @$cart->item_category;
                                    $dbIns->batch_no = @$cart->batch_no;
                                    $dbIns->batch_id = @$cart->batch_id;
                                    $dbIns->exp_date = @$cart->exp_date;
                                    $dbIns->item_mrp = @$batch_stock->mrp;
                                    $dbIns->item_ptr = @$batch_stock->ptr;
                                    $dbIns->return_pack_quantity = @$cart->pack_quantity;
                                    $dbIns->return_loose_quantity = @$cart->loose_quantity;
                                    $dbIns->item_sgst = @$cart->item_sgst;
                                    $dbIns->item_cgst = @$cart->item_cgst;
                                    $dbIns->sale_tax_amt = @$cart->sale_tax_amt;
                                    $dbIns->sale_item_amount = @$cart->sale_item_amount;
                                    $dbIns->status = 0;
                                    $dbIns->center_code = Auth()->User()->center_code;
                                    $dbIns->created_by_id = Auth()->User()->id;
                                    $dbIns->created_by_name = Auth()->User()->name;
                                    $dbIns->timestamp = time();
                                    $dbIns->save();  
                                    ##########  update intra store batch stock quantity  
                                    $newPackQty =  $currentPackQty - $requestPackQty;
                                    $newLooseQty = $currentLooseQty - $requestLooseQty;
                                    $check_stock = $this->mpc->update_intra_store_batch_stock_quantity($post_data['store_id'], $cart->item_id, $cart->batch_no,$newPackQty, $newLooseQty);
                                    
                                    ##########  insert data in intra store stock transaction table
                                    $stock_transactions = [
                                        'store_id' => $post_data['store_id'],
                                        'transaction_for' => 'Department Return',
                                        'transaction_id'    => $cart_order_id,
                                        'batch_id'  =>  $cart->batch_id,
                                        'item_id'=> $cart->item_id,
                                        'transaction_type' => 'Debit',
                                        'credit_qty' => 0,
                                        'debit_qty' => @$requestLooseQty,
                                        'balance_qty'=> $newLooseQty,
                                    ];
                                    $this->mpc->store_intra_store_stock_transaction($stock_transactions);
                                    ##########  insert data in intra store current stock table
                                    $db_crnt = new Ph_intra_store_current_stock;
                                    $db_crnt->intra_store_id = $post_data['store_id'];
                                    $db_crnt->intra_store_name = get_ph_intra_store_by_id($post_data['store_id'])->name;
                                    $db_crnt->item_id = $cart->item_id;;
                                    $db_crnt->item_name = $cart->item_name;
                                    $db_crnt->batch_id = $cart->batch_id;
                                    $db_crnt->batch_no = $cart->batch_no;
                                    $db_crnt->item_unit = $cart->item_unit;
                                    $db_crnt->ptr = $cart->ptr;
                                    $db_crnt->mrp = $cart->mrp;
                                    $db_crnt->exp_date = $cart->exp_date;
                                    $db_crnt->loose_qty = $newLooseQty;
                                    $db_crnt->add_date = time();
                                    $db_crnt->save(); 
                                    //  get current pharmacy intra sotre stock as per date
                                    $todayIntraStoreStock = MasterPharmacyController::get_today_ph_intra_stock_as_per_current_date($post_data['store_id'],$cart->item_id, $cart->batch_id, $cart->batch_no);
                                    if($todayIntraStoreStock)
                                    {
                                        ##########  update daily pharmacy stock quantity
                                        $current_date = date('d-m-Y');
                                        $ph_daily_stock['intra_store_return_quantity'] = $todayIntraStoreStock->intra_store_return_quantity + $requestLooseQty;
                                        $ph_daily_stock['intra_store_return_quantity_total_amount'] = $todayIntraStoreStock->intra_store_return_quantity_total_amount + @$cart->sale_item_amount;
                                        $ph_daily_stock['closing_quantity'] = $todayIntraStoreStock->closing_quantity - $requestLooseQty;
                                        $ph_daily_stock['closing_quantity_total_amount'] = $todayIntraStoreStock->closing_quantity_total_amount + @$cart->sale_item_amount;
                                        DB::table('ph_intra_store_daily_stocks')->where(['intra_store_id'=>$post_data['store_id'],'item_id'=>$cart->item_id,'batch_id'=>$cart->batch_id,'batch_no'=>$cart->batch_no,'current_date'=>$current_date])->update($ph_daily_stock);
                                    }
                                }
                            }
                            ########## store data into ph_intra_store_returns table
                            $dbInsI = new PhIntraStoreReturn;
                            $dbInsI->request_no = $request_no;
                            $dbInsI->store_id = $post_data['store_id'];
                            $dbInsI->store_name = get_ph_intra_store_by_id($post_data['store_id'])->name;
                            $dbInsI->base_amount = $totalBaseAmount;
                            $dbInsI->tax_amount = $totalTaxAmount;
                            $dbInsI->net_amount = $totalBaseAmount;
                            $dbInsI->status = 0;
                            $dbInsI->center_code = Auth()->User()->center_code;
                            $dbInsI->created_by_id = Auth()->User()->id;
                            $dbInsI->created_by_name = Auth()->User()->name;
                            $dbInsI->timestamp = time();
                            $dbInsI->save();
                            ##########  delete all session cart data by session id
                            DB::table('ph_intra_store_return_session_carts')->where(['session_id'=>$intra_store_return])->delete();
                            $request->session()->forget('intra_store_return');
                            ##########  make other url
                            $other_url = "$dbInsI->id/intra-store-return-invoice/$request_no";
                            return $response = [
                                'status' => 200,
                                'msg'=> 'Item Return Successfully.',
                                'other_url' =>$other_url,
                            ];

                        }   
                        else
                        {
                            return $response = [
                                'status' => 201,
                                'msg'=> 'Request not added Yet.',
                            ];
                        }
                    }
                    else
                    {
                        return $response = [
                            'status' => 202,
                            'msg'=> 'Invalid Store.',
                        ];
                    }
                }
                else
                {
                    return $response = [
                        'status' => 203,
                        'msg'=> 'Item Not Added Yet.',
                    ];
                }
            });
            if($transaction_qry['status']==200)
            {
                // return redirect()->back()->with(['success'=>'Request Added Successfully.','other_url'=>$other_url]);
                return redirect()->back()->with(['success'=>$transaction_qry['msg'],'other_url'=>$transaction_qry['other_url']]);
            }
            else
            {
                return redirect()->back()->with('error',$transaction_qry['msg']);
            }
        }

    }
    function intra_store_return_report(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        if($postData = $request->post())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($postData['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($postData['to_date']));
            $results = PhIntraStoreReturn::whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('pharmacy/intra_store_return_report',['results'=>$results,'page_data'=>$page_data]);
        }
        else
        {
            return view('pharmacy/intra_store_return_report',['results'=>$results,'page_data'=>$page_data]);
        }
        
    }
    function intra_store_return_invoice($id, $requestNo)
    {
        $page_data = get_current_page_data();
        $rows = PhIntraStoreReturn::where(['id'=>$id,'request_no'=>$requestNo])->first();
        $results = PhIntraStoreReturnCart::where(['request_no'=>$rows->request_no])->get();
        return view('pharmacy/intra_store_return_invoice',['results'=>$results,'page_data'=>$page_data,'rows'=>$rows]);
    }
    function pharmacy_receive(Request $request, $id="", $requestNo="")
    {
        $page_data = get_current_page_data();
        $results = PhIntraStoreReturn::where('status',0)->orderBy('id','DESC')->get();
        if($id==true && $requestNo==true)
        {
            $row = PhIntraStoreReturn::where(['status'=>0,'id'=>$id])->first();
            if($row==true)
            {
                $carts = PhIntraStoreReturnCart::where(['status'=>0,'request_no'=>$row->request_no])->get();
                return view('pharmacy/pharmacy_receive',['results'=>$results,'page_data'=>$page_data,'result_row'=>$row,'carts'=>$carts]);
            }
            else
            {
                return redirect()->back()->with('error',"Invalid Url.");
            }
            
        }
        return view('pharmacy/pharmacy_receive',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_pharmacy_receive(Request $request, $id, $requestNo)
    {
        $postData = $request->post(); $response = [];
        $transaction_qry = DB::transaction(function () use ($request, $postData,$response,$id,$requestNo) {

            $row = PhIntraStoreReturn::where(['status'=>0,'id'=>$id])->first();
            if($row)
            {

                $receive_order_no = 'RET/'.$row->request_no;//get_last_row_increment_number('PHREC'.mt_rand(00,99), 'ph_intra_store_returns');
                if($postData['cart_id'])
                {
                    for($i=0; $i<count($postData['cart_id']); $i++)
                    {
                        $cart = PhIntraStoreReturnCart::where(['status'=>0,'id'=>$postData['cart_id'][$i]])->first();
                        if($cart==true)
                        {
                            ##########  get batch item
                            $batch = Ph_grn_batches::where(['item_id'=>$cart->item_id,'batch_no'=>$cart->batch_no])->first();
                            $return_loose_qty = $cart->return_loose_quantity;
                            $batch_loose_qty = $batch->loose_qty;
                            $batch_pack_qty = $batch->sys_qty;
                            $net_loose_qty = $return_loose_qty + $batch_loose_qty;
                            $return_pack_quantity = $return_loose_qty / $cart->item_unit;
                            $net_batch_pack_qty = $net_loose_qty / $cart->item_unit;
                            $sale_return_amt = $return_pack_quantity * $batch->mrp;
                            ##########  update batch item
                            
                            $batchPackQty = $batch->sys_qty;
                            $batchLooseQty = $batch->loose_qty;
                            
                            $currentPackQty = $batchPackQty + $return_pack_quantity;
                            $currentLooseQty = $batchLooseQty + $return_loose_qty;
                            
                            update_global_ph_grn_batches_data($batch->item_id,$batch->id,$batch->batch_no,$currentPackQty, $currentLooseQty);

                            //  get current stock as per date
                            $todayStock = MasterPharmacyController::get_today_stock_as_per_current_date($batch->item_id,$batch->id,$batch->batch_no);
                            if($todayStock)
                            {
                                ##########  update daily pharmacy stock quantity
                                $current_date = date('d-m-Y');
                                $total_amount = $base_price;
                                $ph_daily_stock['sale_retrun_quantity'] = $todayStock->sale_retrun_quantity + $return_loose_qty;
                                $ph_daily_stock['sale_retrun_quantity_total_amount'] = $todayStock->sale_retrun_quantity_total_amount + $sale_return_amt;
                                $ph_daily_stock['closing_quantity'] = $todayStock->closing_quantity + $return_loose_qty;
                                $ph_daily_stock['closing_quantity_total_amount'] = $todayStock->closing_quantity_total_amount + $sale_return_amt;
                                DB::table('ph_daily_stocks')->where(['item_id'=>$batch->item_id,'batch_no'=>$batch->batch_no,'id'=>$batch->id,'current_date'=>$current_date])->update($ph_daily_stock);
                            }
                            ########## variable for batch transactions & department wise stock
                            $today_date = date('d-m-Y');
                            $transaction_type = 'pharmacy receive';
                            $transaction_id = $cart->order_id;
                            $batch_id = $batch->id;
                            $batch_no = $batch->batch_no;
                            $item_id = $batch->item_id;
                            $item_name = $batch->item_name;
                            $item_unit = $batch->unit;
                            $category = $batch->category;
                            $ptr = $batch->ptr;
                            $mrp = $batch->mrp;
                            $exp_date = $batch->expiry_date;
                            $add_date = $today_date;
                            $add_time = date("h:i:s A");
                            $credit_qty = $return_loose_qty;
                            $item_row = get_ph_grn_purchase_carts($batch_no,$item_id,$item_name,$exp_date);
                            $debit_qty = 0;
                            $balance_qty = $currentLooseQty;
                            $item_tax = $cart->item_sgst + $cart->item_cgst;
                            $discount_percent = @$item_row->discount_percent;
                            $discount_amount = @$item_row->discount_amount;
                            ########## store data in ph batch transaction
                            store_batch_transactions($transaction_type,$transaction_id,$batch_id,$batch_no,$item_id,$item_name,$item_unit,$category,$ptr,$mrp,$exp_date,$add_date,$add_time,$credit_qty,$debit_qty,$balance_qty);
                            ########## check department wise stock today availabe or not
                            $dep_stock_row = Ph_department_wise_stock::where(['item_id'=>$batch->item_id,'batch_no'=>$batch->batch_no,'add_date'=>$today_date])->first();
                            if($dep_stock_row)
                            {
                                ########## update data in department wise stock
                                $dep_stock_update['loose_qty'] = $balance_qty;
                                $dep_stock_update['ptr'] = $ptr;
                                $dep_stock_update['mrp'] = $mrp;
                                $dep_stock_update['item_tax'] = $item_tax;
                                $dep_stock_update['discount_percent'] = $discount_percent;
                                $dep_stock_update['discount_amount'] = $discount_amount;
                                Ph_department_wise_stock::where(['item_id'=>$batch->item_id,'batch_no'=>$batch->batch_no,'add_date'=>$today_date])->update($dep_stock_update);
                            }
                            else
                            {
                                ########## insert data in department wise stock
                                store_ph_department_wise_stocks($item_id,$item_name,$batch_id,$batch_no,$item_unit,$item_tax, $discount_percent, $discount_amount, $ptr, $mrp, $exp_date, $balance_qty, $today_date);
                            }
                            #########  update receive cart item row
                            $updata['status'] = 1;
                            $updata['order_no'] = $receive_order_no;
                            $updata['order_no'] = $receive_order_no;
                            $updata['receive_pack_quantity'] = $cart->return_pack_quantity;
                            $updata['receive_loose_quantity'] = $cart->return_loose_quantity;
                            PhIntraStoreReturnCart::where(['status'=>0,'id'=>$postData['cart_id'][$i]])->update($updata);
                        }
                    }
                }
                
                PhIntraStoreReturn::where(['status'=>0,'id'=>$id])->update(['status'=>1,'order_no'=>$receive_order_no]);
                $other_url = "/pharmacy/transaction/intra-store/".$row->request_no."/pharmacy-receive-invoice/".$row->timestamp;
                return $response = [
                    'status' => 200,
                    'msg'=> 'Pharmacy Item Receive Successfully.',
                    'other_url'=> $other_url
                ];
            }
        });
        if($transaction_qry['status']==200)
        {
            // return redirect()->back()->with(['success'=>'Request Added Successfully.','other_url'=>$other_url]);
            return redirect('pharmacy/transaction/intra-store/pharmacy-receive')->with(['success'=>$transaction_qry['msg'],'other_url'=>$transaction_qry['other_url']]);
        }
        else
        {
            return redirect()->back()->with('error',$transaction_qry['msg']);
        }
    }
    function pharmacy_receive_from_patient(Request $request, $type, $id="", $requestNo="")
    {
        $page_data = get_current_page_data(); $results = [];
        $patients = Ph_intra_store_return_from_patient::where(['return_from'=>'nursing','status'=>0])->orderBy('id','DESC')->get();
        $nursing = NursingCareIpdPharmacy::where(['status'=>2,'return_status'=>0,'post_status'=>'reject'])->get();
        foreach($patients as $patient)
        {
            $results[] = [
                 'id' => $patient->id,
                'receipt_no' => $patient->receipt_no,
                'type' => 'patient',
            ];
        }
        foreach($nursing as $nurse)
        {
            $results[] = [
                 'id' => $nurse->id,
                'receipt_no' => $nurse->order_no,
                'type' => 'nursing',
            ];
        }
        if($id==true && $requestNo==true)
        {
            if($type=='patient')
            {
                $row = Ph_intra_store_return_from_patient::where(['status'=>0,'id'=>$id])->first();
                
                if($row==true)
                {
                    $carts = Ph_intra_store_issue_to_patient_cart::where(['return_receipt_no'=>$row->receipt_no])->get();
                    return view('pharmacy/pharmacy_receive_from_patient',['results'=>$results,'page_data'=>$page_data,'result_row'=>$row,'requestNo'=>$requestNo,'carts'=>$carts,'type'=>$type]);
                }
                else
                {
                    return redirect()->back()->with('error',"Invalid Url.");
                }
            }
            else
            {
                $row = NursingCareIpdPharmacy::where(['status'=>2,'id'=>$id])->first();
                if($row==true)
                {
                    $carts = NursingCareIpdPharmacyCart::where(['nursing_care_ipd_ph_id'=>$row->id])->get();
                    return view('pharmacy/pharmacy_receive_from_patient',['results'=>$results,'page_data'=>$page_data,'result_row'=>$row,'requestNo'=>$requestNo,'carts'=>$carts,'type'=>$type]);
                }
                else
                {
                    return redirect()->back()->with('error',"Invalid Url.");
                }
            }
            
            
        }
        return view('pharmacy/pharmacy_receive_from_patient',['results'=>$results,'page_data'=>$page_data,'type'=>$type]);
    }
    function store_pharmacy_receive_from_patient(Request $request,$type, $id, $requestNo)
    {
        $postData = $request->post(); $response = [];
        $transaction_qry = DB::transaction(function () use ($request, $postData,$response,$type,$id,$requestNo) {
            $sourceType = ($type == 'patient') ? 'patient' : (($type == 'nursing') ? 'nursing' : 'intrastore');
            if($type=='patient')
            {
                $row = Ph_intra_store_return_from_patient::where(['status'=>0,'id'=>$id])->first();
                $cancellationRequestNo = $row->request_no;
            }
            else if($type=='nursing')
            {
                $row = NursingCareIpdPharmacy::where(['status'=>2,'id'=>$id])->first();
                $cancellationRequestNo = $row->order_no;
            }
            if($row)
            {
                $receive_order_no = 'RET/'.$cancellationRequestNo;//get_last_row_increment_number('PHREC'.mt_rand(00,99), 'ph_intra_store_returns');
                if($postData['cart_id'])
                {
                    for($i=0; $i<count($postData['cart_id']); $i++)
                    {
                        if($type=='patient')
                        {
                            $cart = Ph_intra_store_issue_to_patient_cart::where(['return_status'=>0,'id'=>$postData['cart_id'][$i]])->first();
                            $itemMasterId = $cart->item_id; $batchNo = $cart->batch_no; $returnQuantity = $cart->return_loose_quantity; $transaction_id = $cart->order_id; $totalTaxAmount = $cart->item_sgst + $cart->item_cgst;
                        }
                        else if($type=='nursing')
                        {
                            $cart = NursingCareIpdPharmacyCart::where(['return_status'=>0,'id'=>$postData['cart_id'][$i]])->first();
                            $itemMasterId = $cart->ph_item_master_id; $batchNo = $cart->batch_no; $returnQuantity = $cart->issue_quantity;  $transaction_id = $cart->id; $totalTaxAmount = 0;
                            
                        }
                        if($cart==true)
                        {
                            ##########  get batch item
                            $batch = Ph_grn_batches::where(['item_id'=>$itemMasterId,'batch_no'=>$batchNo])->first();
                            $return_loose_qty = $returnQuantity;
                            $batch_loose_qty = $batch->loose_qty;
                            $batch_pack_qty = $batch->sys_qty;
                            $net_loose_qty = $return_loose_qty + $batch_loose_qty;
                            if (!empty($batch->unit) && $batch->unit != 0) {
                                $return_pack_quantity = $return_loose_qty / $batch->unit;
                                $net_batch_pack_qty   = $net_loose_qty / $batch->unit;
                                $sale_return_amt      = $return_pack_quantity * $batch->mrp;
                            } else {
                                // Handle the case when unit is 0 or null
                                $return_pack_quantity = 0;
                                $net_batch_pack_qty   = 0;
                                $sale_return_amt      = 0; // or keep as null / throw custom error
                            }
                            ##########  update batch item
                            
                            $batchPackQty = $batch->sys_qty;
                            $batchLooseQty = $batch->loose_qty;
                            
                            $currentPackQty = $batchPackQty + $return_pack_quantity;
                            $currentLooseQty = $batchLooseQty + $return_loose_qty;
                            
                            update_global_ph_grn_batches_data($batch->item_id,$batch->id,$batch->batch_no,$currentPackQty, $currentLooseQty);

                            //  get current stock as per date
                            $todayStock = MasterPharmacyController::get_today_stock_as_per_current_date($batch->item_id,$batch->id,$batch->batch_no);
                            if($todayStock)
                            {
                                ##########  update daily pharmacy stock quantity
                                $current_date = date('d-m-Y');
                                $total_amount = $base_price;
                                $ph_daily_stock['sale_retrun_quantity'] = $todayStock->sale_retrun_quantity + $return_loose_qty;
                                $ph_daily_stock['sale_retrun_quantity_total_amount'] = $todayStock->sale_retrun_quantity_total_amount + $sale_return_amt;
                                $ph_daily_stock['closing_quantity'] = $todayStock->closing_quantity + $return_loose_qty;
                                $ph_daily_stock['closing_quantity_total_amount'] = $todayStock->closing_quantity_total_amount + $sale_return_amt;
                                DB::table('ph_daily_stocks')->where(['item_id'=>$batch->item_id,'batch_no'=>$batch->batch_no,'id'=>$batch->id,'current_date'=>$current_date])->update($ph_daily_stock);
                            }
                            ########## variable for batch transactions & department wise stock
                            $today_date = date('d-m-Y');
                            $transaction_type = 'pharmacy receive from '.$sourceType;
                            $transaction_id = $transaction_id;
                            $batch_id = $batch->id;
                            $batch_no = $batch->batch_no;
                            $item_id = $batch->item_id;
                            $item_name = $batch->item_name;
                            $item_unit = $batch->unit;
                            $category = $batch->category;
                            $ptr = $batch->ptr;
                            $mrp = $batch->mrp;
                            $exp_date = $batch->expiry_date;
                            $add_date = $today_date;
                            $add_time = date("h:i:s A");
                            $credit_qty = $return_loose_qty;
                            $item_row = get_ph_grn_purchase_carts($batch_no,$item_id,$item_name,$exp_date);
                            $debit_qty = 0;
                            $balance_qty = $currentLooseQty;
                            $item_tax = $totalTaxAmount;
                            $discount_percent = @$item_row->discount_percent;
                            $discount_amount = @$item_row->discount_amount;
                            ########## store data in ph batch transaction
                            store_batch_transactions($transaction_type,$transaction_id,$batch_id,$batch_no,$item_id,$item_name,$item_unit,$category,$ptr,$mrp,$exp_date,$add_date,$add_time,$credit_qty,$debit_qty,$balance_qty);
                            ########## check department wise stock today availabe or not
                            $dep_stock_row = Ph_department_wise_stock::where(['item_id'=>$batch->item_id,'batch_no'=>$batch->batch_no,'add_date'=>$today_date])->first();
                            if($dep_stock_row)
                            {
                                ########## update data in department wise stock
                                $dep_stock_update['loose_qty'] = $balance_qty;
                                $dep_stock_update['ptr'] = $ptr;
                                $dep_stock_update['mrp'] = $mrp;
                                $dep_stock_update['item_tax'] = $item_tax;
                                $dep_stock_update['discount_percent'] = $discount_percent;
                                $dep_stock_update['discount_amount'] = $discount_amount;
                                Ph_department_wise_stock::where(['item_id'=>$batch->item_id,'batch_no'=>$batch->batch_no,'add_date'=>$today_date])->update($dep_stock_update);
                            }
                            else
                            {
                                ########## insert data in department wise stock
                                store_ph_department_wise_stocks($item_id,$item_name,$batch_id,$batch_no,$item_unit,$item_tax, $discount_percent, $discount_amount, $ptr, $mrp, $exp_date, $balance_qty, $today_date);
                            }
                            #########  update receive cart item row
                            $updata['return_status'] = 1;
                            $updata['return_receive_by_id'] = Auth()->User()->id;
                            $updata['return_receive_by_name'] = Auth()->User()->name;
                            $updata['return_receive_date'] = now();
                            if($type=='patient')
                            {
                                Ph_intra_store_issue_to_patient_cart::where(['return_status'=>0,'id'=>$postData['cart_id'][$i]])->update($updata);
                            }
                            else if($type=='nursing')
                            {
                                NursingCareIpdPharmacyCart::where(['return_status'=>0,'id'=>$postData['cart_id'][$i]])->update($updata);
                            }
                        }
                    }
                }
                
                
                $up['return_receive_by_id'] = Auth()->User()->id;
                $up['return_receive_by_name'] = Auth()->User()->name;
                $up['return_receive_date'] = now();
                if($type=='patient')
                {
                    $up['status'] = 1;
                    Ph_intra_store_return_from_patient::where(['status'=>0,'id'=>$id])->update($up);
                }
                else if($type=='nursing')
                {
                    $up['return_status'] = 1;
                    NursingCareIpdPharmacy::where(['return_status'=>0,'id'=>$id])->update($updata);
                }
                
                $other_url = "/pharmacy/transaction/intra-store/".$row->request_no."/pharmacy-receive-invoice/".$row->timestamp;
                return $response = [
                    'status' => 200,
                    'msg'=> 'Pharmacy Item Receive Successfully.',
                    // 'other_url'=> '',//$other_url
                ];
            }
        });
        if($transaction_qry['status']==200)
        {
            // return redirect()->back()->with(['success'=>'Request Added Successfully.','other_url'=>$other_url]);
            return redirect('/pharmacy/transaction/intra-store/pharmacy-receive-from-patient/'.$type)->with(['success'=>$transaction_qry['msg'],'other_url'=>$transaction_qry['other_url']]);
        }
        else
        {
            return redirect()->back()->with('error',$transaction_qry['msg']);
        }
    }
    function pharmacy_receive_invoice($request_no, $timestamp)
    {
        $page_data = get_current_page_data();
        $rows = PhIntraStoreReturnCart::where(['request_no'=>$request_no,'timestamp'=>$timestamp])->first();
        $results = PhIntraStoreReturnCart::where(['request_no'=>$rows->request_no])->get();
        return view('pharmacy/pharmacy_receive_invoice',['results'=>$results,'page_data'=>$page_data,'rows'=>$rows]);
    }
    function issue_to_patient(Request $request)
    {
        $page_data = get_current_page_data();
        $results = Ph_intra_store_user_wise::where('user_id',Auth()->User()->id)->orderBy('id','DESC')->get();
        return view('pharmacy/issue_to_patient',['results'=>$results,'page_data'=>$page_data]);
    }
    function get_intra_store_item_by_item_name(Request $request)
    {
        $output = '';
        $data = $request->all();
        $intra_store_id = $data['request_data']['intra_store_id'];
        $item_name = $data['request_data']['item_name'];
        // $items = DB::table('ph_intra_store_batch_stocks')->where(['intra_store_id'=>$intra_store_id])->where('item_name','LIKE','%'.$item_name.'%')->get();
        $items = DB::table('ph_item_masters')->where(['status'=>1])->where('name','LIKE','%'.$item_name.'%')->get();
        $output .= '
            <table class="table table-striped table-hover full-width"
            id="example4" style="overflow: auto;">
            <thead>
                <tr class="theade_tr_style">
                    <th> Sr.No.</th>
                    <th> Item Name </th>
                    <th> Unit </th>
                </tr>
            </thead>
            <tbody>';
            $i=1;
            foreach($items as $item){
            $output .= '
                <tr class="odd gradeX">
                    <td>'.$i++.'</td>
                    <td><a href="javascript:void(0)" class="intra_store_item_row" 
                    data-item_id="'.$item->id.'" 
                    data-item_name="'.$item->name.'"
                    data-item_unit="'.$item->unit.'"
                    data-item_category="'.$item->ph_category_id.'"
                    data-item_batch_no=""
                    data-item_batch_id=""
                    data-item_expiry_date=""
                    data-item_mrp=""
                    data-item_loose_qty=""
                    data-item_intra_store_id="'.$intra_store_id.'"
                    >'.$item->name.'</a></td>
                    <td>'.$item->unit.'</td>
                </tr>';
            }
            $output .= '
            </tbody>
        </table>';
        echo $output;
        
    }
    function get_intra_store_batch_item_by_item_name(Request $request)
    {
        $data = $request->all();
        $output = '';
        $items = DB::table('ph_intra_store_batch_stocks')->where(['intra_store_id'=>$data['request_data']['intra_store_id'],'item_id'=>$data['request_data']['item_id'],'item_name'=>$data['request_data']['item_name']])->get();
        $output .= '
            <table class="table table-striped table-hover full-width"
            id="example4"  overflow: auto;">
            <thead>
                <tr class="theade_tr_style">
                    <th nowrap> Sr.No.</th>
                    <th nowrap> Item Name </th>
                    <th nowrap> Batch </th>
                    <th nowrap> Unit </th>
                    <th nowrap> Category </th>
                    <th nowrap> MRP </th>
                    <th nowrap> Sale Rs </th>
                    <th nowrap> Loose Qty  </th>
                    <th nowrap> Exp Date </th>
                    <th nowrap> PTR </th>
                </tr>
            </thead>
            <tbody>';
            $i=1;
            if($items){
            foreach($items as $item){
            if($item->loose_qty>0)
            {
            $output .= '
                <tr class="odd gradeX">
                    <td>'.$i++.'</td>
                    <td nowrap><a href="javascript:void(0)" class="get_store_batch_row" 
                    data-batch_id="'.$item->id.'" 
                    data-item_id="'.$item->item_id.'"
                    data-item_name="'.$item->item_name.'"
                    data-batch_no="'.$item->batch_no.'"
                    data-item_unit="'.$item->unit.'"
                    data-batch_mrp="'.$item->mrp.'"
                    data-batch_sale_rs="'.$item->sale_rs.'"
                    data-sys_qty="'.$item->loose_qty.'"
                    data-expiry_date="'.$item->expiry_date.'"
                    data-ptr="'.$item->ptr.'"
                    >'.$item->item_name.'</a></td>
                    <td nowrap>'.$item->batch_no.'</td>
                    <td nowrap>'.$item->unit.'</td>
                    <td nowrap>'.$item->category.'</td>
                    <td nowrap>'.$item->mrp.'</td>
                    <td nowrap>'.$item->sale_rs.'</td>
                    <td nowrap>'.$item->loose_qty.'</td>
                    <td nowrap>'.$item->expiry_date.'</td>
                    <td nowrap>'.$item->ptr.'</td>
                    
                </tr>
                ';
            } } }else{
            $output .= '
                <tr class="odd gradeX">
                    <td colspan="9">No Data Found!!!</td>
                </tr>
            ';
            }
            $output .= '
            </tbody>
        </table>';
        echo $output;
    }
    function storeReturnFromDepartmentSessionCart(Request $request)
    {
        if($data = $request->all())
        {
            if($intra_store_return = $request->session()->get('intra_store_return'))
            {
                $intra_store_return = $request->session()->get('intra_store_return');
            }
            else
            {
                $intra_store_return = $request->session()->put('intra_store_return', mt_rand(00000000,99999999));
                $intra_store_return = $request->session()->get('intra_store_return');
            }
            $issue_to_patient_cart = PhIntraStoreReturnSessionCart::where(['intra_store_id'=>$data['store_id'],'item_id'=>$data['item_id'],'batch_no'=>$data['batch_no'],'batch_id'=>$data['batch_id'],'session_id'=>$intra_store_return])->first();
            if($issue_to_patient_cart)
            {
                echo 'Item Already Inserted.';
            }
            else
            {
                $item = get_ph_item_master($data['item_id']);
                $batch_qry = Ph_intra_store_batch_stock::where(['intra_store_id'=>$data['store_id'],'item_id'=>$data['item_id'],'batch_no'=>$data['batch_no'],'id'=>$data['batch_id']])->first();
                $currentPackQty = round(($batch_qry->loose_qty / @$batch_qry->unit),2);
                $currentLooseQty = $netPackQty * $batch_stock->unit;
                
                $requestPackQty = $data['pack_quantity'];
                $requestLooseQty = $data['pack_quantity'] * @$batch_qry->unit;
                $igst = $item->sgst + $item->cgst;
                $itemTax = ($batch_qry->mrp * $igst)/100;
                if($currentPackQty >= $requestPackQty)
                {
                    $db = new PhIntraStoreReturnSessionCart;
                    $db->session_id = $intra_store_return;
                    $db->intra_store_id = $data['store_id'];
                    $db->item_name = $batch_qry->item_name;
                    $db->item_id = $batch_qry->item_id;
                    $db->item_unit = $batch_qry->unit;
                    $db->item_category = $batch_qry->category;
                    $db->batch_no = $batch_qry->batch_no;
                    $db->batch_id = $data['batch_id'];
                    $db->exp_date = $batch_qry->expiry_date;
                    $db->item_mrp = $batch_qry->mrp;
                    $db->pack_quantity = $requestPackQty;
                    $db->loose_quantity = $requestLooseQty;
                    $db->item_sgst = $item->sgst;
                    $db->item_cgst = $item->cgst;
                    $db->sale_tax_amt = round($itemTax,2);
                    $db->sale_item_amount = round(($requestPackQty * $batch_qry->mrp),2);
                    $db->timestamp = time();
                    $db->save();
                    echo 'Item Inserted Successfully.';
                }
                else
                {
                    echo 'Invalid Item Quantity.';
                }
            }
        }
    }
    function store_issue_to_patient_session_data(Request $request)
    {
        if($data = $request->all())
        {
            // print_r($data); die();
            if($issue_to_patient_session_id = $request->session()->get('issue_to_patient_session_id'))
            {
                $issue_to_patient_session_id = $request->session()->get('issue_to_patient_session_id');
            }
            else
            {
                $issue_to_patient_session_id = $request->session()->put('issue_to_patient_session_id', mt_rand(00000000,99999999));
                $issue_to_patient_session_id = $request->session()->get('issue_to_patient_session_id');
            }
            $issue_to_patient_cart = Ph_intra_store_issue_to_patient_session_cart::where(['item_name'=>$data['sale_item_name'],'item_id'=>$data['item_id'],'batch_no'=>$data['batch_no'],'batch_id'=>$data['batch_id'],'session_id'=>$issue_to_patient_session_id])->first();
            if($issue_to_patient_cart)
            {
                echo 'Item Already Inserted.';
            }
            else
            {
                $batch_qry = DB::table('ph_intra_store_batch_stocks')->where(['item_id'=>$data['item_id'],'batch_no'=>$data['batch_no'],'intra_store_id'=>$data['store_id']])->first();
                if($batch_qry->loose_qty >= $data['loose_quantity'])
                {
                    $db = new Ph_intra_store_issue_to_patient_session_cart;
                    $db->session_id = $issue_to_patient_session_id;
                    $db->item_name = $data['sale_item_name'];
                    $db->item_id = $data['item_id'];
                    $db->item_unit = $data['item_unit'];
                    $db->item_category = $data['item_category'];
                    $db->batch_no = $data['batch_no'];
                    $db->batch_id = $data['batch_id'];
                    $db->exp_date = $data['exp_date'];
                    $db->item_mrp = $data['item_mrp'];
                    $db->pack_quantity = $data['pack_quantity'];
                    $db->loose_quantity = $data['loose_quantity'];
                    $db->item_sgst = $data['item_sgst'];
                    $db->item_cgst = $data['item_cgst'];
                    $db->sale_tax_amt = round($data['sale_tax_amt'],2);
                    $db->sale_item_amount = round($data['sale_item_amount'],2);
                    $db->timestamp = time();
                    $db->save();
                    echo 'Item Inserted Successfully.';
                }
                else
                {
                    echo "Invalid Quantity.";
                }
            }
        }
    }
    function remove_issue_item_from_session(Request $request)
    {
        $issue_to_patient_session_id = $request->session()->get('issue_to_patient_session_id');
        $issue_to_patient_cart = Ph_intra_store_issue_to_patient_session_cart::where(['session_id'=>$issue_to_patient_session_id,'id'=>$request->get('request_id')])->delete();
        echo 'Item Removed Successfully.';
    }
    function store_issue_to_patient(Request $request)
    {   
        if($post_data = $request->post())
        {
            
            $validated = $request->validate([
                'ipid' => 'required',
                'uhid' => 'required',
                'store_id' => 'required',
            ]);
            $response = [];
            $transaction_qry = DB::transaction(function () use ($request, $post_data,$response) {
                $issue_to_patient_session_id = $request->session()->get('issue_to_patient_session_id');
                ##########  check if uhid & ipid is valid or not
                $ipd_qry = IPD_Consultation::where(['member_code'=>$post_data['uhid'],'ip_id'=>$post_data['ipid']])->first();
                if($ipd_qry)
                {
                    ##########  get scheme discount row by company id & sub ward id
                    $schemeDiscount = DB::table('pharmacy_discount_schemes')->where(['discount_for'=>'IPD','company_id'=>$ipd_qry->company_id,'sub_ward_id'=>$ipd_qry->sub_ward_id])->first();
                    $cart_discount_amount = 0; $total_discount_amount = 0;
                    
                    ##########  if ipid & uhid is valid then check user store is valid or not
                    $check_stock = Ph_intra_store_user_wise::where(['user_id'=>Auth()->User()->id,'intra_store_id'=>$post_data['store_id']])->first();
                    if($check_stock)
                    {
                        ##########  check hospital & pharmacy discount  ##########
                        $discount_status = HospitalController::get_opd_ipd_discount_status_by_id('IPD', $post_data['ipid']);
                        if($discount_status['hosital_discount']==true || $discount_status['pharmacy_discount']==true)
                        {
                            return $response = [
                                'status' => 207,
                                'msg'=> "Hospital or Pharmacy Discount Alredy Applied or Approved. Sorry your Can't Make any Service",
                                // 'other_url' =>'',
                            ];
                        }
                        else
                        {
                            ##########  if user store is valid then proceed issue to patient 
                            ##########  get issue to patient session data by session id
                            $session_cart = Ph_intra_store_issue_to_patient_session_cart::where(['session_id'=>$issue_to_patient_session_id])->get(); 
                            if(count($session_cart)>0)
                            {
                                $i=1;
                                $receipt_no = 'CISR'.time();
                                $base_amt = 0; $tax_amt = 0;
                                $ipid = $post_data['ipid'];
                                $uhid = $post_data['uhid'];
                                foreach($session_cart as $sale_session_cart)
                                {
                                    ##########  get intra store batch stock
                                    $batch_stock = $this->mpc->get_intra_store_batch_stock($post_data['store_id'], $sale_session_cart->item_id, $sale_session_cart->batch_no);
                                    if($batch_stock->loose_qty >= @$sale_session_cart->loose_quantity)
                                    {
                                        ##########  check scheme discount is available or not
                                        $startDate = date("Y-m-d", strtotime($schemeDiscount->start_date));
                                        $enddate = date("Y-m-d", strtotime($schemeDiscount->end_date));
                                        if($startDate <= date('Y-m-d') && $enddate >= date('Y-m-d'))
                                        {
                                            ##########  check discount status is true
                                            if($schemeDiscount->discount_for_issue_to_patient=='true')
                                            {
                                                if($schemeDiscount->discount_type=='percent')
                                                {
                                                    $cart_discount_amount = (@$sale_session_cart->sale_item_amount * $schemeDiscount->discount_type_amount) /100;
                                                }
                                                if($schemeDiscount->discount_type=='fixed')
                                                {
                                                    $cart_discount_amount = $schemeDiscount->discount_type_amount;
                                                }
                                            }
                                        }
                                        @$base_amt += $sale_session_cart->sale_item_amount;
                                        @$tax_amt += $sale_session_cart->sale_tax_amt;
                                        $cart_order_id = time().$i++;
                                        
                                        // get item data 
                                        $item = Ph_item_master::where(['id'=>$sale_session_cart->item_id,'name'=>$sale_session_cart->item_name])->first();
                                        @$sys_qty = $grn_session_cart->item_grn_qty + $grn_session_cart->item_fr_qty;
                                        // insert sale in ph_intra_store_issue_to_patient_carts table
                                        $db_sale_cart = new Ph_intra_store_issue_to_patient_cart;
                                        $db_sale_cart->receipt_no = $receipt_no;
                                        $db_sale_cart->order_id = $cart_order_id;
                                        $db_sale_cart->store_id = $post_data['store_id'];
                                        $db_sale_cart->store_name = get_ph_intra_store_by_id($post_data['store_id'])->name;
                                        $db_sale_cart->ip_id = $post_data['ipid'];
                                        $db_sale_cart->uh_id = $post_data['uhid'];
                                        $db_sale_cart->item_name = @$sale_session_cart->item_name;
                                        $db_sale_cart->item_id = @$sale_session_cart->item_id;
                                        $db_sale_cart->item_type_id = @$item->ph_item_type_id;
                                        $db_sale_cart->item_type_name = @$item->ph_item_type_name;
                                        $db_sale_cart->hsn_code = @$item->hns_code;
                                        $db_sale_cart->ph_schdule_drug_id = @$item->ph_schdule_drug_id;
                                        $db_sale_cart->ph_schdule_drug_name = @$item->ph_schdule_drug_name;
                                        $db_sale_cart->ph_packaging_id = @$item->ph_packaging_id;
                                        $db_sale_cart->ph_packaging_name = @$item->ph_packaging_name;
                                        $db_sale_cart->item_unit = @$sale_session_cart->item_unit;
                                        $db_sale_cart->item_category = @$sale_session_cart->item_category;
                                        $db_sale_cart->batch_no = @$sale_session_cart->batch_no;
                                        $db_sale_cart->batch_id = @$sale_session_cart->batch_id;
                                        $db_sale_cart->exp_date = @$sale_session_cart->exp_date;
                                        $db_sale_cart->item_mrp = @$batch_stock->mrp;
                                        $db_sale_cart->item_ptr = @$batch_stock->ptr;
                                        $db_sale_cart->pack_quantity = @$sale_session_cart->pack_quantity;
                                        $db_sale_cart->loose_quantity = @$sale_session_cart->loose_quantity;
                                        $db_sale_cart->item_sgst = @$sale_session_cart->item_sgst;
                                        $db_sale_cart->item_cgst = @$sale_session_cart->item_cgst;
                                        $db_sale_cart->sale_tax_amt = @$sale_session_cart->sale_tax_amt;
                                        $db_sale_cart->discount_type = ($schemeDiscount->discount_type==true) ? $schemeDiscount->discount_type : 'percent';
                                        $db_sale_cart->discount_type_amt = ($schemeDiscount->discount_type_amount==true) ? $schemeDiscount->discount_type_amount : 0;
                                        $db_sale_cart->discount_amount = @$cart_discount_amount;
                                        $db_sale_cart->sale_item_amount = @$sale_session_cart->sale_item_amount;
                                        $db_sale_cart->center_code = Auth()->User()->center_code;
                                        $db_sale_cart->created_by_id = Auth()->User()->id;
                                        $db_sale_cart->created_by_name = Auth()->User()->name;
                                        $db_sale_cart->timestamp = time();
                                        $db_sale_cart->save();   
                                        ##########  update intra store batch stock quantity  
                                        $batch_pack_qty =  $batch_stock->sys_qty - @$sale_session_cart->pack_quantity;
                                        $batch_loose_qty = $batch_stock->loose_qty - @$sale_session_cart->loose_quantity;
                                        $check_stock = $this->mpc->update_intra_store_batch_stock_quantity($post_data['store_id'], $sale_session_cart->item_id, $sale_session_cart->batch_no,$batch_pack_qty, $batch_loose_qty);
                                        
                                        ##########  insert data in intra store stock transaction table
                                        $stock_transactions = [
                                            'store_id' => $post_data['store_id'],
                                            'transaction_for' => 'Issue to Patient',
                                            'transaction_id'    => $cart_order_id,
                                            'batch_id'  =>  $sale_session_cart->batch_id,
                                            'item_id'=> $sale_session_cart->item_id,
                                            'transaction_type' => 'Debit',
                                            'credit_qty' => 0,
                                            'debit_qty' => @$sale_session_cart->loose_quantity,
                                            'balance_qty'=> $batch_loose_qty,
                                        ];
                                        $this->mpc->store_intra_store_stock_transaction($stock_transactions);

                                        ##########  insert data in intra store current stock table
                                        $db_crnt = new Ph_intra_store_current_stock;
                                        $db_crnt->intra_store_id = $post_data['store_id'];
                                        $db_crnt->intra_store_name = get_ph_intra_store_by_id($post_data['store_id'])->name;
                                        $db_crnt->item_id = $sale_session_cart->item_id;;
                                        $db_crnt->item_name = $sale_session_cart->item_name;
                                        $db_crnt->batch_id = $sale_session_cart->batch_id;
                                        $db_crnt->batch_no = $sale_session_cart->batch_no;
                                        $db_crnt->item_unit = $sale_session_cart->item_unit;
                                        $db_crnt->ptr = $sale_session_cart->ptr;
                                        $db_crnt->mrp = $sale_session_cart->mrp;
                                        $db_crnt->exp_date = $sale_session_cart->exp_date;
                                        $db_crnt->loose_qty = @$sale_session_cart->loose_quantity;
                                        $db_crnt->add_date = time();
                                        $db_crnt->save();
                                    }

                                    // ##########   get ipd consulation from hospital controller
                                    // $ipd_consultation =  HospitalController::get_ipd_consultation($ipid,$uhid);
                                    // $ipd_wallet_balance = $ipd_consultation->ipd_wallet_balance;
                                    // ##########  insert data in ipd transaction table
                                    // $balance_amt = $ipd_wallet_balance + @$sale_session_cart->sale_item_amount;
                                    // $transaction_type = 'Debit';
                                    // $reason = 'Pharmacy Intra store issue to patient';
                                    // $credit_amount = 0;
                                    // $debit_amount = @$sale_session_cart->sale_item_amount;
                                    // $balance_amt = $balance_amt;
                                    // $remarks = 'Item Name is: '.@$sale_session_cart->item_name.', Batch no: '.@$sale_session_cart->batch_no.' Item Issue to Patient';
                                    // $payment_mode = 'Cash';
                                    // $status = 1;
                                    // $bank_id = '';
                                    // $cheque_date = '';
                                    // $online_payment_type_id = '';
                                    // $online_card_number = '';
                                    // $online_bank_id = '';
                                    // $online_reference_no = '';
                                    // HospitalController::insert_ipd_transactions($receipt_no, $uhid, $ipid, $transaction_type, $reason,$credit_amount, $debit_amount, $balance_amt, $remarks, $payment_mode, $bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no, $status);
                                    // ########## update ipd wallet balance
                                    // $up_ipd['ipd_wallet_balance'] = $balance_amt;
                                    // HospitalController::update_ipd_consultation($ipid,$uhid,$up_ipd);
                                }
                                ##########  check scheme discount is available or not
                                $total_net_amt = @$base_amt + @$tax_amt;
                                if($schemeDiscount->start_date <= date('d-m-Y') && $schemeDiscount->end_date >= date('d-m-Y'))
                                {
                                    ##########  check discount status is true
                                    if($schemeDiscount->discount_for_issue_to_patient=='true')
                                    {
                                        if($schemeDiscount->discount_type=='percent')
                                        {
                                            $total_discount_amount = (@$total_net_amt * $schemeDiscount->discount_type_amount) /100;
                                        }
                                        if($schemeDiscount->discount_type=='fixed')
                                        {
                                            $total_discount_amount = $schemeDiscount->discount_type_amount;
                                        }
                                    }
                                }
                                ########## insert data in ph_intra_store_requisitions
                                $after_discount_total_amt = round($total_net_amt - $total_discount_amount);
                                $db = new Ph_intra_store_issue_to_patient;
                                $db->receipt_no = $receipt_no;
                                $db->store_id = @$post_data['store_id'];
                                $db->store_name = @get_ph_intra_store_by_id($post_data['store_id'])->name;
                                $db->ip_id = @$post_data['ipid'];
                                $db->uh_id = @$post_data['uhid'];
                                $db->patient_name = @get_ipd_consultations_by_id($post_data['ipid'])->first_name.' '.get_ipd_consultations_by_id($post_data['ipid'])->middle_name.' '.get_ipd_consultations_by_id($post_data['ipid'])->last_name;
                                $db->patient_addr = @get_ipd_consultations_by_id($post_data['ipid'])->local_address;
                                $db->doctor_code = @get_ipd_consultations_by_id($post_data['ipid'])->doctor_id;
                                $db->company_id = @get_ipd_consultations_by_id($post_data['ipid'])->company_id;
                                $db->company_name = @get_ipd_consultations_by_id($post_data['ipid'])->company_name;
                                $db->base_amount = @$base_amt;
                                $db->discount_type = @$schemeDiscount->discount_type;
                                $db->discount_type_amount = @$schemeDiscount->discount_type_amount;
                                $db->discount_amount = round(@$total_discount_amount);
                                $db->tax_amount = @$tax_amt;
                                $db->round_of = substr(@$total_net_amt, 2);
                                $db->net_amount = @$total_net_amt;
                                $db->center_code = Auth()->User()->center_code;
                                $db->created_by_id = Auth()->User()->id;
                                $db->created_by_name = Auth()->User()->name;
                                $db->timestamp = $this->timestamp;
                                $db->save();
                                $last_id = DB::getPdo()->lastInsertId();
                                ##########  update ipd_consultations ipd pharmacy wallet balance
                                $ipd_consultation =  HospitalController::get_ipd_consultation($post_data['ipid'],$post_data['uhid']);
                                $ipd_wallet_balance = $ipd_consultation->ipd_pharmacy_wallet_balance;
                                $ipdUp = [
                                    'ipd_pharmacy_discount_percent' => @$schemeDiscount->discount_type_amount,
                                    'ipd_pharmacy_discount_amount' => round(@$total_discount_amount),
                                    'ipd_pharmacy_wallet_balance' => round($ipd_wallet_balance + $after_discount_total_amt),
                                ];
                                $this->hospital_controller::update_ipd_consultation($post_data['ipid'],$post_data['uhid'], $ipdUp);
                                ##########  insert data in ipd pharmacy transaction table
                                $ins_txn = [
                                    'receipt_no'    =>  $receipt_no,
                                    'uhid'  => $post_data['uhid'],
                                    'ipid'  => $post_data['ipid'],
                                    'reason'  => 'Issue to patient medicine',
                                    'transaction_type' => 'credit',
                                    'credit_amount' => @round($after_discount_total_amt),
                                    'debit_amount'  => 0,
                                    'balance_amt'   => round($ipd_wallet_balance + @$after_discount_total_amt),
                                    'remarks'   => 'Issue to patient medicine'
                                ];
                                $this->hospital_controller::store_ipd_pharmacy_transaction($ins_txn);
                                ##########  delete all session cart data by session id
                                $session_cart = Ph_intra_store_issue_to_patient_session_cart::where(['session_id'=>$issue_to_patient_session_id])->delete(); 
                                return $response = [
                                    'status' => 200,
                                    'msg'=> 'Issue to Patient Successfully Done.',
                                ];

                            }   
                            else
                            {
                                return $response = [
                                    'status' => 201,
                                    'msg'=> 'Request not added Yet.',
                                ];
                            }
                        }
                    }
                    else
                    {
                        return $response = [
                            'status' => 202,
                            'msg'=> 'Invalid Store.',
                        ];
                        // return redirect()->back()->with('error',"Invalid Store.");
                    }
                    
                }
                else
                {
                    return $response = [
                        'status' => 203,
                        'msg'=> 'Invalid IPID UHID Please Try again',
                    ];
                    // return redirect()->back()->with('error',"Invalid IPID UHID Please Try again.");
                }
            });
            if($transaction_qry['status']==200)
            {
                return redirect()->back()->with(['success'=>$transaction_qry['msg']]);
            }
            else
            {
                return redirect()->back()->with('error',$transaction_qry['msg']);
            }
        }
        
    }
    function return_from_patient(Request $request)
    {
        $page_data = get_current_page_data();
        $results = Ph_intra_store_user_wise::orderBy('id','DESC')->get();
        return view('pharmacy/return_from_patient',['results'=>$results,'page_data'=>$page_data]);
    }
    function get_issue_to_patient_cart_data(Request $request)
    {
        $data = $request->all();
        $results = Ph_intra_store_issue_to_patient_cart::where(['store_id'=>$data['request_data']['store_id'],'ip_id'=>$data['request_data']['ipid']])->get();
        $output = '';
        $output .= '
            <table class="table table-striped table-hover full-width"
            id="example4" style="overflow: auto;">
            <thead>
                <tr class="theade_tr_style">
                    <th> Sr.No.</th>
                    <th> Item Name </th>
                    <th> ItemType </th>
                    <th> Pack </th>
                    <th> Rack </th>
                    <th> Unit </th>
                    <th> Batch No	 </th>
                    <th> Exp Date	 </th>
                    <th> MRP </th>
                    <th> Loose Qty </th>
                    <th> Rtn Qty(Loose) </th>
                </tr>
            </thead>
            <tbody>';
            $i=1;
            if(count($results)>0){
            foreach($results as $result){
                if($result->loose_quantity==0){ }else{
            $output .= '
                <tr class="odd gradeX">
                    <td>'.$i.'</td>
                    <td>'.$result->item_name.'</td>
                    <td>'.$result->item_type_id.'</td>
                    <td>'.$result->pack_quantity.'</td>
                    <td></td>
                    <td>'.$result->item_unit.'</td>
                    <td>'.$result->batch_no.'</td>
                    <td>'.$result->exp_date.'</td>
                    <td>'.$result->item_mrp.'</td>
                    <td>'.$result->loose_quantity.'</td>
                    <td>
                        <input type="hidden" name="total_rows" value="'.count($results).'">
                        <input type="hidden" name="id_'.$i.'" id="id_'.$i.'" value="'.$result->id.'">
                        <input type="hidden" name="item_unit_'.$i.'" id="item_unit_'.$i.'" value="'.$result->item_unit.'">
                        <input type="hidden" name="item_mrp_'.$i.'" id="item_mrp_'.$i.'" value="'.$result->item_mrp.'">
                        <input type="hidden" name="loose_qty_'.$i.'" id="loose_qty_'.$i.'" value="'.$result->loose_quantity.'">
                        <input type="text" name="return_loose_qty_'.$i.'" id="return_loose_qty_'.$i.'" class="form-control return_loose_qty" data-order_id="'.$i.'" value="0" style="width: 112px;">
                        <input type="hidden" name="return_amount_'.$i.'" id="return_amount_'.$i.'" class="return_amount" value="0">
                        <input type="hidden" name="item_tax_amt'.$i.'" id="item_tax_amt'.$i.'" class="item_tax_amt" value="'.$result->sale_tax_amt.'">
                    </td>
                </tr>';
                $i++;
            } } }
            else
            {
                $output = '<tr><td colspan="7" align="center">No Data Found!!!</td></tr>';
            }
            $output .= '
            </tbody>
        </table>';
        echo $output;
    }
    function new_store_return_from_patient(Request $request)
    {
        if($post_data = $request->all())
        {
            if($post_data['source']=='nursing')
            {
                $validated = $request->validate([
                    'ipid' => 'required',
                    'uhid' => 'required',
                ]);
            }
            else
            {
                $validated = $request->validate([
                    'ipid' => 'required',
                    'uhid' => 'required',
                    'intra_store_id' => 'required',
                ]);
            }
           
            $receipt_no = 'CISR'.time();
            $ipd_qry = IPD_Consultation::where(['member_code'=>$post_data['uhid'],'ip_id'=>$post_data['ipid']])->first();
            if($ipd_qry)
            {
                $total_return_amt = 0; $total_return_tax_amt = 0;
                for($i=1; $i<=$post_data['total_rows']; $i++)
                {
                    if(@$post_data['return_loose_qty_'.$i]==0)
                    {

                    }
                    else
                    {

                        $cart_row = Ph_intra_store_issue_to_patient_cart::where(['id'=>$post_data['id_'.$i]])->first(); 
                        // get item data 
                        $item = Ph_item_master::where(['id'=>$cart_row->item_id,'name'=>$cart_row->item_name])->first();
                        
                        ##########  veriable for update issue to patient cart
                        $item_gst_percent = $cart_row->item_sgst + $cart_row->item_cgst;
                        $item_unit = $cart_row->item_unit;
                        $item_mrp = $cart_row->item_mrp;
                        $loose_qrice = $item_mrp / $item_unit;
                        $item_price = $loose_qrice * $post_data['return_loose_qty_'.$i];
                        $item_tax_amount = ($item_gst_percent*$item_price)/100;
                        $total_return_amt += $item_price;
                        $total_return_tax_amt += $item_tax_amount;
                        echo $cart_row->loose_quantity.' - '.$post_data['return_loose_qty_'.$i];
                        ##########  update issue to patient cart
                        $up['loose_quantity'] = $cart_row->loose_quantity - $post_data['return_loose_qty_'.$i];
                        $up['return_order_id'] = $this->timestamp.$i;
                        $up['sale_tax_amt'] = $cart_row->sale_tax_amt - $item_tax_amount;
                        $up['sale_item_amount'] = $cart_row->sale_item_amount - $item_price;
                        $up['return_receipt_no'] = $receipt_no;
                        $up['return_loose_quantity'] = $post_data['return_loose_qty_'.$i];
                        $up['return_tax_amt'] = $item_tax_amount;
                        $up['return_amount'] = $item_price;
                        $up['return_by_id'] = Auth()->User()->id;
                        $up['return_by_name'] = Auth()->User()->name;
                        $up['return_timestamp'] = time();
                        echo '<pre>';
                        Ph_intra_store_issue_to_patient_cart::where(['id'=>$post_data['id_'.$i]])->update($up);
                        if($post_data['source']!='nursing')
                        {
                            ##########  get intra store batch stock
                            $batch_stock = $this->mpc->get_intra_store_batch_stock($cart_row->store_id, $cart_row->item_id, $cart_row->batch_no);
                            ##########  update intra store batch stock quantity  
                            $batch_pack_qty =  $batch_stock->sys_qty;
                            $batch_loose_qty = $batch_stock->loose_qty + @$post_data['return_loose_qty_'.$i];
                            $check_stock = $this->mpc->update_intra_store_batch_stock_quantity($cart_row->store_id, $cart_row->item_id, $cart_row->batch_no,$batch_pack_qty, $batch_loose_qty);
                            
                            ##########  insert data in intra store stock transaction table
                            $stock_transactions = [
                                'store_id' => $cart_row->store_id,
                                'transaction_for' => 'return form patient',
                                'transaction_id'    => $receipt_no,
                                'batch_id'  =>  $cart_row->batch_id,
                                'item_id'=> $cart_row->item_id,
                                'transaction_type' => 'credit',
                                'credit_qty' => @$post_data['return_loose_qty_'.$i],
                                'debit_qty' => 0,
                                'balance_qty'=> $batch_loose_qty,
                            ];
                            $this->mpc->store_intra_store_stock_transaction($stock_transactions);

                            ##########  insert data in intra store current stock table
                            $db_crnt = new Ph_intra_store_current_stock;
                            $db_crnt->intra_store_id = $cart_row->store_id;
                            $db_crnt->intra_store_name = get_ph_intra_store_by_id($cart_row->store_id)->name;
                            $db_crnt->item_id = $cart_row->item_id;
                            $db_crnt->item_name = $cart_row->item_name;
                            $db_crnt->batch_id = $cart_row->batch_id;
                            $db_crnt->batch_no = $cart_row->batch_no;
                            $db_crnt->item_unit = $cart_row->item_unit;
                            $db_crnt->ptr = $cart_row->ptr;
                            $db_crnt->mrp = $cart_row->mrp;
                            $db_crnt->exp_date = $cart_row->exp_date;
                            $db_crnt->loose_qty = @$post_data['return_loose_qty_'.$i];
                            $db_crnt->add_date = time();
                            $db_crnt->save();
                        }
                    }   
                }                
                ########## insert data in Ph_intra_store_return_from_patient
                $total_net_amt = @$total_return_amt + @$total_return_tax_amt;
                $db = new Ph_intra_store_return_from_patient;
                $db->receipt_no = $receipt_no;
                $db->return_from = ($post_data['source']=='nursing') ? 'nursing' : 'intraStore';
                $db->store_id = @$post_data['intra_store_id'];
                $db->store_name = @get_ph_intra_store_by_id($post_data['intra_store_id'])->name;
                $db->ip_id = @$post_data['ipid'];
                $db->uh_id = @$post_data['uhid'];
                $db->patient_name = @get_ipd_consultations_by_id($post_data['ipid'])->first_name.' '.get_ipd_consultations_by_id($post_data['ipid'])->middle_name.' '.get_ipd_consultations_by_id($post_data['ipid'])->last_name;
                $db->patient_addr = @get_ipd_consultations_by_id($post_data['ipid'])->local_address;
                $db->doctor_code = @get_ipd_consultations_by_id($post_data['ipid'])->doctor_id;
                $db->company_id = @get_ipd_consultations_by_id($post_data['ipid'])->company_id;
                $db->company_name = @get_ipd_consultations_by_id($post_data['ipid'])->company_name;
                $db->base_amount = @$total_return_amt;
                $db->tax_amount = @$total_return_tax_amt;
                $db->round_of = substr(@$total_net_amt, 2);
                $db->net_amount = @$total_net_amt;
                $db->center_code = Auth()->User()->center_code;
                $db->created_by_id = Auth()->User()->id;
                $db->created_by_name = Auth()->User()->name;
                $db->timestamp = $this->timestamp;
                $db->status = 0;
                $db->save();
                $last_id = DB::getPdo()->lastInsertId();
                ##########  update ipd_consultations ipd pharmacy wallet balance
                $ipd_consultation =  HospitalController::get_ipd_consultation($post_data['ipid'],$post_data['uhid']);
                $ipd_wallet_balance = $ipd_consultation->ipd_pharmacy_wallet_balance;
                $ipdUp = [
                    'ipd_pharmacy_wallet_balance' => $ipd_wallet_balance - @$total_net_amt,
                ];
                $this->hospital_controller::update_ipd_consultation($post_data['ipid'],$post_data['uhid'], $ipdUp);
                ##########  insert data in ipd pharmacy transaction table
                $ins_txn = [
                    'receipt_no'    =>  $receipt_no,
                    'uhid'  => $post_data['uhid'],
                    'ipid'  => $post_data['ipid'],
                    'reason'  => 'return form patient',
                    'transaction_type' => 'debit',
                    'credit_amount' => 0,
                    'debit_amount'  => @$total_net_amt,
                    'balance_amt'   => $ipd_wallet_balance - @$total_net_amt,
                    'remarks'   => 'return form patient'
                ];
                $this->hospital_controller::store_ipd_pharmacy_transaction($ins_txn);
                return redirect()->back()->with(['success'=>'Return from Patient Successfully Done.']);
            }
        }
    }
    function store_return_from_patient(Request $request)
    {
        if($post_data = $request->all())
        {
            $validated = $request->validate([
                'ipid' => 'required',
                'uhid' => 'required',
                'intra_store_id' => 'required',
            ]);
            $receipt_no = 'CISR'.time();
            $ipd_qry = IPD_Consultation::where(['member_code'=>$post_data['uhid'],'ip_id'=>$post_data['ipid']])->first();
            if($ipd_qry)
            {
                $total_return_amt = 0; $total_return_tax_amt = 0;
                for($i=1; $i<=$post_data['total_rows']; $i++)
                {
                    if(@$post_data['return_loose_qty_'.$i]==0)
                    {

                    }
                    else
                    {

                        $cart_row = Ph_intra_store_issue_to_patient_cart::where(['id'=>$post_data['id_'.$i]])->first(); 
                         ##########  get intra store batch stock
                         $batch_stock = $this->mpc->get_intra_store_batch_stock($cart_row->store_id, $cart_row->item_id, $cart_row->batch_no);
                         // get item data 
                         $item = Ph_item_master::where(['id'=>$cart_row->item_id,'name'=>$cart_row->item_name])->first();
                        
                        ##########  veriable for update issue to patient cart
                        $item_gst_percent = $cart_row->item_sgst + $cart_row->item_cgst;
                        $item_unit = $cart_row->item_unit;
                        $item_mrp = $cart_row->item_mrp;
                        $loose_qrice = $item_mrp / $item_unit;
                        $item_price = $loose_qrice * $post_data['return_loose_qty_'.$i];
                        $item_tax_amount = ($item_gst_percent*$item_price)/100;
                        $total_return_amt += $item_price;
                        $total_return_tax_amt += $item_tax_amount;
                        echo $cart_row->loose_quantity.' - '.$post_data['return_loose_qty_'.$i];
                        ##########  update issue to patient cart
                        $up['loose_quantity'] = $cart_row->loose_quantity - $post_data['return_loose_qty_'.$i];
                        $up['return_order_id'] = $this->timestamp.$i;
                        $up['sale_tax_amt'] = $cart_row->sale_tax_amt - $item_tax_amount;
                        $up['sale_item_amount'] = $cart_row->sale_item_amount - $item_price;
                        $up['return_receipt_no'] = $receipt_no;
                        $up['return_loose_quantity'] = $post_data['return_loose_qty_'.$i];
                        $up['return_tax_amt'] = $item_tax_amount;
                        $up['return_amount'] = $item_price;
                        $up['return_by_id'] = Auth()->User()->id;
                        $up['return_by_name'] = Auth()->User()->name;
                        $up['return_timestamp'] = time();
                        echo '<pre>';
                        Ph_intra_store_issue_to_patient_cart::where(['id'=>$post_data['id_'.$i]])->update($up);
                        ##########  update intra store batch stock quantity  
                        $batch_pack_qty =  $batch_stock->sys_qty;
                        $batch_loose_qty = $batch_stock->loose_qty + @$post_data['return_loose_qty_'.$i];
                        $check_stock = $this->mpc->update_intra_store_batch_stock_quantity($cart_row->store_id, $cart_row->item_id, $cart_row->batch_no,$batch_pack_qty, $batch_loose_qty);
                        
                        ##########  insert data in intra store stock transaction table
                        $stock_transactions = [
                            'store_id' => $cart_row->store_id,
                            'transaction_for' => 'return form patient',
                            'transaction_id'    => $receipt_no,
                            'batch_id'  =>  $cart_row->batch_id,
                            'item_id'=> $cart_row->item_id,
                            'transaction_type' => 'credit',
                            'credit_qty' => @$post_data['return_loose_qty_'.$i],
                            'debit_qty' => 0,
                            'balance_qty'=> $batch_loose_qty,
                        ];
                        $this->mpc->store_intra_store_stock_transaction($stock_transactions);

                        ##########  insert data in intra store current stock table
                        $db_crnt = new Ph_intra_store_current_stock;
                        $db_crnt->intra_store_id = $cart_row->store_id;
                        $db_crnt->intra_store_name = get_ph_intra_store_by_id($cart_row->store_id)->name;
                        $db_crnt->item_id = $cart_row->item_id;
                        $db_crnt->item_name = $cart_row->item_name;
                        $db_crnt->batch_id = $cart_row->batch_id;
                        $db_crnt->batch_no = $cart_row->batch_no;
                        $db_crnt->item_unit = $cart_row->item_unit;
                        $db_crnt->ptr = $cart_row->ptr;
                        $db_crnt->mrp = $cart_row->mrp;
                        $db_crnt->exp_date = $cart_row->exp_date;
                        $db_crnt->loose_qty = @$post_data['return_loose_qty_'.$i];
                        $db_crnt->add_date = time();
                        $db_crnt->save();
                    }   
                }                
                ########## insert data in Ph_intra_store_return_from_patient
                $total_net_amt = @$total_return_amt + @$total_return_tax_amt;
                $db = new Ph_intra_store_return_from_patient;
                $db->receipt_no = $receipt_no;
                $db->store_id = @$post_data['intra_store_id'];
                $db->store_name = @get_ph_intra_store_by_id($post_data['intra_store_id'])->name;
                $db->ip_id = @$post_data['ipid'];
                $db->uh_id = @$post_data['uhid'];
                $db->patient_name = @get_ipd_consultations_by_id($post_data['ipid'])->first_name.' '.get_ipd_consultations_by_id($post_data['ipid'])->middle_name.' '.get_ipd_consultations_by_id($post_data['ipid'])->last_name;
                $db->patient_addr = @get_ipd_consultations_by_id($post_data['ipid'])->local_address;
                $db->doctor_code = @get_ipd_consultations_by_id($post_data['ipid'])->doctor_id;
                $db->company_id = @get_ipd_consultations_by_id($post_data['ipid'])->company_id;
                $db->company_name = @get_ipd_consultations_by_id($post_data['ipid'])->company_name;
                $db->base_amount = @$total_return_amt;
                $db->tax_amount = @$total_return_tax_amt;
                $db->round_of = substr(@$total_net_amt, 2);
                $db->net_amount = @$total_net_amt;
                $db->center_code = Auth()->User()->center_code;
                $db->created_by_id = Auth()->User()->id;
                $db->created_by_name = Auth()->User()->name;
                $db->timestamp = $this->timestamp;
                $db->save();
                $last_id = DB::getPdo()->lastInsertId();
                ##########  update ipd_consultations ipd pharmacy wallet balance
                $ipd_consultation =  HospitalController::get_ipd_consultation($post_data['ipid'],$post_data['uhid']);
                $ipd_wallet_balance = $ipd_consultation->ipd_pharmacy_wallet_balance;
                $ipdUp = [
                    'ipd_pharmacy_wallet_balance' => $ipd_wallet_balance - @$total_net_amt,
                ];
                $this->hospital_controller::update_ipd_consultation($post_data['ipid'],$post_data['uhid'], $ipdUp);
                ##########  insert data in ipd pharmacy transaction table
                $ins_txn = [
                    'receipt_no'    =>  $receipt_no,
                    'uhid'  => $post_data['uhid'],
                    'ipid'  => $post_data['ipid'],
                    'reason'  => 'return form patient',
                    'transaction_type' => 'debit',
                    'credit_amount' => 0,
                    'debit_amount'  => @$total_net_amt,
                    'balance_amt'   => $ipd_wallet_balance - @$total_net_amt,
                    'remarks'   => 'return form patient'
                ];
                $this->hospital_controller::store_ipd_pharmacy_transaction($ins_txn);
                return redirect()->back()->with(['success'=>'Return from Patient Successfully Done.']);
            }
        }
    }
    function pharmacy_consumption_adjustment(Request $request)
    {
        $page_data = array("page_title" => "Consumption & Adjustment", "page_url" => "pharmacy/transaction/intra-store/consumption-adjustment","store_url"=>"pharmacy/transaction/intra-store/pharmacy-consumption-adjustment");
        if($post_data = $request->all())
        {
            // dd($post_data);
            $validated = $request->validate([
                'adjustment_type' => 'required',
                'batch_item_name' => 'required',
                'batch_item_id' => 'required',
                'batch_no' => 'required',
                'adjustment_quantity' => 'required',
                'remarks' => 'required',
            ]);
            
            $batch_no = $post_data['batch_no'];
            $batch_row = get_ph_batch_by_batch_no_batch_id($batch_no);
            if($batch_row)
            {
                $order_id = $this->uuid;
                ########## insert consumption-adjustment data
                $ins_db =  new Ph_consumption_adjustment;
                $ins_db->order_id = $order_id;
                $ins_db->adjustment_for = 'pharmacy';
                $ins_db->adjustment_type = $post_data['adjustment_type'];
                $ins_db->department_id = 1;
                $ins_db->department = $post_data['department'];
                $ins_db->department_type = $post_data['department_type'];
                $ins_db->add_date = date('d-m-Y');
                $ins_db->item_id = $post_data['batch_item_id'];
                $ins_db->item_code = get_ph_item_master($post_data['batch_item_id'])->item_code;
                $ins_db->batch_id = $batch_row->id;
                $ins_db->batch_no = $batch_row->batch_no;
                $ins_db->adjustment_qty = $post_data['adjustment_quantity'];
                $ins_db->user_id = Auth()->User()->id;
                $ins_db->user_name = Auth()->User()->name;
                $ins_db->remarks = $post_data['remarks'];
                $ins_db->save();
                ########## update batch data after consumption adjustment
                //  variables for batch
                $net_loose_qty = $batch_row->loose_qty;
                $adj_credit = 0;
                $adj_debit = 0;
                if($post_data['adjustment_type']=='adjustment')
                {
                    $adj_credit = $post_data['adjustment_quantity'];
                    $net_loose_qty = $net_loose_qty + $post_data['adjustment_quantity'];
                }
                if($post_data['adjustment_type']=='loss' || $post_data['adjustment_type']=='breakage' || $post_data['adjustment_type']=='consumption')
                {
                    $adj_debit = $post_data['adjustment_quantity'];
                    $net_loose_qty = $net_loose_qty - $post_data['adjustment_quantity'];
                }
                Ph_grn_batches::where(['item_id'=>$batch_row->item_id,'item_name'=>$batch_row->item_name,'batch_no'=>$batch_row->batch_no])->update(['loose_qty'=>$net_loose_qty]);
                ########## variable for batch transactions & department wise stock
                $today_date = date('d-m-Y');
                $transaction_type = 'Stock '.$post_data['adjustment_type'];
                $transaction_id = $order_id;
                $batch_id = $batch_row->id;
                $batch_no = $batch_row->batch_no;
                $item_id = $batch_row->item_id;
                $item_name = $batch_row->item_name;
                $item_unit = $batch_row->unit;
                $category = $batch_row->category;
                $ptr = $batch_row->ptr;
                $mrp = $batch_row->mrp;
                $exp_date = $batch_row->expiry_date;
                $add_date = $today_date;
                $add_time = date("h:i:s A");
                $credit_qty = $adj_credit;
                $item_row = get_ph_grn_purchase_carts($batch_no,$item_id,$item_name,$exp_date);
                $debit_qty = $adj_debit;
                $balance_qty = $net_loose_qty;
                $item_tax = $item_row->item_sgst + $item_row->item_cgst;
                $discount_percent = @$item_row->discount_percent;
                $discount_amount = @$item_row->discount_amount;
                ########## store data in ph batch transaction
                store_batch_transactions($transaction_type,$transaction_id,$batch_id,$batch_no,$item_id,$item_name,$item_unit,$category,$ptr,$mrp,$exp_date,$add_date,$add_time,$credit_qty,$debit_qty,$balance_qty);
                // ########## check department wise stock today availabe or not
                // $dep_stock_row = Ph_department_wise_stock::where(['item_id'=>$batch_row->item_id,'batch_no'=>$batch_row->batch_no,'add_date'=>$today_date])->first();
                // if($dep_stock_row)
                // {
                //     ########## update data in department wise stock
                //     $dep_stock_update['loose_qty'] = $balance_qty;
                //     $dep_stock_update['ptr'] = $ptr;
                //     $dep_stock_update['mrp'] = $mrp;
                //     $dep_stock_update['item_tax'] = $item_tax;
                //     $dep_stock_update['discount_percent'] = $discount_percent;
                //     $dep_stock_update['discount_amount'] = $discount_amount;
                //     Ph_department_wise_stock::where(['item_id'=>$batch_row->item_id,'batch_no'=>$batch_row->batch_no,'add_date'=>$today_date])->update($dep_stock_update);
                // }
                // else
                // {
                //     ########## insert data in department wise stock
                //     store_ph_department_wise_stocks($item_id,$item_name,$batch_id,$batch_no,$item_unit,$item_tax, $discount_percent, $discount_amount, $ptr, $mrp, $exp_date, $balance_qty, $today_date);
                // }
                return redirect()->back()->with('success',"Stock modify successfully.");
            }
            else
            {
                return redirect()->back()->with('error',"Invalid Batch.");
            }
        }
        else
        {
            $results = array();
            return view('pharmacy/pharmacy_consumption_adjustment',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function intra_store_consumption_adjustment(Request $request)
    {
        $page_data = array("page_title" => "Consumption & Adjustment", "page_url" => "pharmacy/transaction/intra-store/consumption-adjustment","store_url"=>"pharmacy/transaction/intra-store/intraStore-consumption-adjustment");
        if($post_data = $request->all())
        {
            $validated = $request->validate([
                'adjustment_type' => 'required',
                'store_id' => 'required',
                'sale_item_name' => 'required',
                'item_id' => 'required',
                'batch_no' => 'required',
                'adjustment_quantity' => 'required',
                'remarks' => 'required',
            ]);
            $batch_no = $post_data['batch_no'];
            $batch_row = DB::table('ph_intra_store_batch_stocks')->where(['intra_store_id'=>$post_data['store_id'],'batch_no'=>$post_data['batch_no'],'item_id'=>$post_data['item_id']])->first();
            
            if($batch_row==true && $batch_row->loose_qty >= $post_data['adjustment_quantity'])
            {
                $order_id = $this->uuid;
                ########## insert consumption-adjustment data
                $ins_db =  new Ph_consumption_adjustment;
                $ins_db->order_id = $order_id;  
                $ins_db->adjustment_for  = 'intraStore';  
                $ins_db->adjustment_type = $post_data['adjustment_type'];
                $ins_db->department_id = $post_data['store_id'];
                $ins_db->department = ph_intra_stores_by_id($post_data['store_id'])->name;
                $ins_db->department_type = $post_data['department_type'];
                $ins_db->add_date = date('d-m-Y');
                $ins_db->item_id = $post_data['batch_item_id'];
                $ins_db->item_code = get_ph_item_master($post_data['batch_item_id'])->item_code;
                $ins_db->batch_id = $batch_row->id;
                $ins_db->batch_no = $batch_row->batch_no;
                $ins_db->adjustment_qty = $post_data['adjustment_quantity'];
                $ins_db->user_id = Auth()->User()->id;
                $ins_db->user_name = Auth()->User()->name;
                $ins_db->remarks = $post_data['remarks'];
                $ins_db->save();
                ########## update batch data after consumption adjustment
                $net_loose_qty = $batch_row->loose_qty;
                $adj_credit = 0;
                $adj_debit = 0;
                if($post_data['adjustment_type']=='adjustment')
                {
                    $adj_credit = $post_data['adjustment_quantity'];
                    $net_loose_qty = $net_loose_qty + $post_data['adjustment_quantity'];
                    $transaction_type='credit';
                }
                if($post_data['adjustment_type']=='loss' || $post_data['adjustment_type']=='breakage' || $post_data['adjustment_type']=='consumption')
                {
                    $adj_debit = $post_data['adjustment_quantity'];
                    $net_loose_qty = $net_loose_qty - $post_data['adjustment_quantity'];
                    $transaction_type='debit';
                }
                DB::table('ph_intra_store_batch_stocks')->where(['intra_store_id'=>$post_data['store_id'],'batch_no'=>$post_data['batch_no'],'item_id'=>$post_data['item_id']])->update(['loose_qty'=>$net_loose_qty]);

                ##########  insert data in intra store stock transaction table
                $stock_transactions = [
                    'store_id' => $post_data['store_id'],
                    'transaction_for' => 'Stock '.$post_data['adjustment_type'],
                    'transaction_id'    => $order_id,
                    'batch_id'  =>  $batch_row->batch_id,
                    'item_id'=> $batch_row->item_id,
                    'transaction_type' => $transaction_type,
                    'credit_qty' => $adj_credit,
                    'debit_qty' => @$adj_debit,
                    'balance_qty'=> $net_loose_qty,
                ];
                $this->mpc->store_intra_store_stock_transaction($stock_transactions);

                ##########  insert data in intra store current stock table
                $db_crnt = new Ph_intra_store_current_stock;
                $db_crnt->intra_store_id = $post_data['store_id'];
                $db_crnt->intra_store_name = get_ph_intra_store_by_id($post_data['store_id'])->name;
                $db_crnt->item_id = $batch_row->item_id;
                $db_crnt->item_name = $batch_row->item_name;
                $db_crnt->batch_id = $batch_row->batch_id;
                $db_crnt->batch_no = $batch_row->batch_no;
                $db_crnt->item_unit = $batch_row->item_unit;
                $db_crnt->ptr = $batch_row->ptr;
                $db_crnt->mrp = $batch_row->mrp;
                $db_crnt->exp_date = $batch_row->exp_date;
                $db_crnt->loose_qty = $net_loose_qty;
                $db_crnt->add_date = time();
                $db_crnt->save();

                return redirect()->back()->with('success',"Stock modify successfully.");
            }
            else
            {
                return redirect()->back()->with('error',"Invalid Batch Data or Quantity Item");
            }
        }
        else
        {
            $results = array();
            return view('pharmacy/intra_store_consumption_adjustment',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function intraStoreInvoice(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
           
           if($post_data['department']=='intraStoreRequisition' || $post_data['department']=='approvalRequisition')
            {
                $qry = Ph_intra_store_requisition::query();
                if($post_data['request_no'] != '')
                {
                    $qry->where(['requisition_no'=>$post_data['request_no']]);
                }
            }
            if($post_data['department']=='requestAgainstIssue' || $post_data['department']=='directIssue')
            {
                $qry = Ph_intra_store_request_against_issue::query();
                if($post_data['request_no'] != '')
                {
                    $qry->where(['requisition_no'=>$post_data['request_no']]);
                }
            }
            $results = $qry->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            
            return view('pharmacy/intraStoreInvoice',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = [];
            return view('pharmacy/intraStoreInvoice',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function get_batch_item_by_name(Request $request)
    {
        $output = '';
        $data = $request->all();
        $items = DB::table('ph_grn_batches')->where('item_name','LIKE','%'.$data['sale_item_name'].'%')->get();
        $output .= '
            <table class="table table-striped table-hover full-width"
            id="example4" style="height: 300px; width:512px; display: inline-block;  overflow: auto; position: absolute; background: #fff; z-index: 1" >
            <thead>
                <tr class="theade_tr_style">
                    <th> Item Name </th>
                    <th>Batch </th>
                    <th> Unit </th>
                    <th>Qty</th>
                </tr>
            </thead>
            <tbody>';
            $i=1;
            foreach($items as $item){
            $output .= '
                <tr class="odd gradeX">
                    <td><a href="javascript:void(0)" class="get_batch_data" 
                    data-id="'.$item->id.'" 
                    data-item_id="'.$item->item_id.'" 
                    data-item_name="'.$item->item_name.'"
                    data-item_batch_no="'.$item->batch_no.'" 
                    data-item_unit="'.$item->unit.'"
                    data-item_category="'.$item->category.'"
                    data-item_mrp="'.$item->mrp.'" 
                    data-item_sale_rs="'.$item->sale_rs.'" 
                    data-item_sys_qty="'.$item->sys_qty.'" 
                    data-item_loose_qty="'.$item->loose_qty.'"
                    data-item_expiry_date="'.$item->expiry_date.'" 
                    data-item_ptr="'.$item->ptr.'" 
                    >'.$item->item_name.'</a></td>
                    <td>'.$item->batch_no.'</td>
                    <td>'.$item->unit.'</td>
                    <td>'.$item->loose_qty.'</td>
                </tr>';
            }
            $output .= '
            </tbody>
        </table>';
        echo $output;
        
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
    function intra_store_batch_stock(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['pharmacy_intra_store'] = DB::table('ph_intra_stores')->where('status',null)->get();
        if($post_data = $request->post())
        {
            $qry = DB::table('ph_intra_store_batch_stocks')->where(['intra_store_id'=>$post_data['intra_store_id'],'batch_no'=>$post_data['batch_no']])->first();
            if($qry==true)
            {
                return redirect()->back()->with('error',"Batch Already exit.");
            }
            else
            {
                // insert data into Ph_intra_store_direct_batch_stock table
                $dbIns = new Ph_intra_store_direct_batch_stock;
                $dbIns->intra_store_id = $post_data['intra_store_id'];
                $dbIns->intra_store_name = get_ph_intra_store_by_id($post_data['intra_store_id'])->name;
                $dbIns->item_id = $post_data['item_id'];
                $dbIns->item_name = get_ph_item_master($post_data['item_id'])->name;
                $dbIns->batch_no = $post_data['batch_no'];
                $dbIns->unit = get_ph_item_master($post_data['item_id'])->unit;
                $dbIns->category = get_ph_item_master($post_data['item_id'])->ph_category_id;
                $dbIns->mrp = $post_data['item_mrp'];
                $dbIns->sale_rs = $post_data['item_mrp'];
                $dbIns->sys_qty = $post_data['pack_qty'];
                $dbIns->loose_qty = $post_data['loose_qty'];
                $dbIns->expiry_date = $post_data['exp_date'];
                $dbIns->ptr = $post_data['item_ptr'];
                $dbIns->created_by_id = Auth()->User()->id;
                $dbIns->center_code = Auth()->User()->center_code;
                $dbIns->created_by_name = Auth()->User()->created_by_name;
                $dbIns->timestamp = time();
                $dbIns->save();
                // insert data into Ph_intra_store_batch_stock table
                $dbInsII = new Ph_intra_store_batch_stock;
                $dbInsII->intra_store_id = $post_data['intra_store_id'];
                $dbInsII->intra_store_name = get_ph_intra_store_by_id($post_data['intra_store_id'])->name;
                $dbInsII->item_id = $post_data['item_id'];
                $dbInsII->item_name = get_ph_item_master($post_data['item_id'])->name;
                $dbInsII->batch_no = $post_data['batch_no'];
                $dbInsII->unit = get_ph_item_master($post_data['item_id'])->unit;
                $dbInsII->category = get_ph_item_master($post_data['item_id'])->ph_category_id;
                $dbInsII->mrp = $post_data['item_mrp'];
                $dbInsII->sale_rs = $post_data['item_mrp'];
                $dbInsII->sys_qty = $post_data['pack_qty'];
                $dbInsII->loose_qty = $post_data['loose_qty'];
                $dbInsII->expiry_date = $post_data['exp_date'];
                $dbInsII->ptr = $post_data['item_ptr'];
                $dbInsII->timestamp = time();
                $dbInsII->save();
                return redirect()->back()->with('success',"Intra Store Item Already Added.");
            }
            
        }   
        else
        return view('pharmacy/intra_store_batch_stock',['results'=>$results,'page_data'=>$page_data]);
    }
}
?>
