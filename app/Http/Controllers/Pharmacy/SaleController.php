<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\HospitalController;

use App\Models\Pharmacy\{
    PhRequestedSale,
    Ph_item_master,
    Ph_item_type_master,
    Ph_unit_master,
    Ph_company_master,
    Ph_vendor_master,
    Ph_intra_store_issue_to_patient_cart,
    Ph_intra_store_issue_to_patient,

};
use App\Models\Pharmacy\Ph_grn_purchase_session_cart;
use App\Models\Pharmacy\Ph_grn_purchase_cart;
use App\Models\Pharmacy\Ph_grn_purchase;
use App\Models\Pharmacy\Ph_grn_batches;
use App\Models\Pharmacy\Ph_sale;
use App\Models\Pharmacy\Ph_sales_cart;
use App\Models\Pharmacy\Ph_sales_session_cart;
use App\Models\Pharmacy\Ph_counter_collection;
use App\Models\Pharmacy\Ph_counter_fund;
use App\Models\Pharmacy\Ph_collection;
use App\Models\Pharmacy\Ph_sale_return;
use App\Models\Pharmacy\Ph_sale_return_cart;
use App\Models\Pharmacy\Ph_counter_account;
use App\Models\Pharmacy\Ph_batch_transaction;
use App\Models\Pharmacy\Ph_department_wise_stock;
use App\Models\Admin_discount_permission;
use App\Models\Admin\AdminManagePharmacySaleCounterStatus;
use App\Models\User;
use App\Models\MRD\{
    NursingCareIpdPharmacy,
    NursingCareIpdPharmacyCart
};
use App\Models\IPD\{
    IPD_Consultation
};


use Dompdf\Dompdf;
use PDF;
use QRCode;
use Illuminate\Support\Str;
use Carbon\Carbon;

error_reporting(0);
class SaleController extends Controller
{
    protected string $baseViewPathTransactionSale = 'pharmacy.transaction.sale';

    private $uuid;
    function __construct()
    {
        $this->store_time_stamp = time();
        $this->uuid = Str::uuid()->toString();
        $this->mpc = new MasterPharmacyController();
        $this->timestamp = time();
        $this->hospital_controller = new HospitalController;
    }
    function ph_sale(Request $request)
    {
        $page_data = get_current_page_data();
        $results = Ph_item_type_master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
        $page_data['counter_status'] = AdminManagePharmacySaleCounterStatus::where(['permission_type'=>'Pharmacy'])->first();
        return view('pharmacy/ph_sale',['results'=>$results,'page_data'=>$page_data]);
    }
    function get_batch_quantity_by_batch_id(Request $request)
    {
        $data = $request->all();
        $result = Ph_grn_batches::where(['id'=>$data['batch_id'],'batch_no'=>$data['batch_no']])->first();
        $pack_qty = $result->loose_qty / $result->unit;
        if($result)
        {
            if($pack_qty < $data['quantity'])
            {
                return 201;
            }
            else
            {
                return 200;
            }
        }
        else
        {
            echo "invalid data";
        }
    }
    function get_loose_qty_by_batch_id(Request $request)
    {
        $data = $request->all();
        $result = Ph_grn_batches::where(['id'=>$data['batch_id'],'batch_no'=>$data['batch_no']])->first();
        if($result)
        {
            
            if($result->loose_qty<$data['loose_qty'])
            {
                return 201;
            }
            else
            {
                return 200;
            }
        }
        else
        {
            echo "invalid data";
        }
    }
    function store_grn_sale_cart(Request $request)
    {
        if($data = $request->all())
        {
            $response = array();
            if($data['service_type']=='mediclaim')
            {
                if($sale_mediclaim_session_cart = $request->session()->get('sale_mediclaim_session_cart'))
                {
                    $sale_mediclaim_session_cart = $request->session()->get('sale_mediclaim_session_cart');
                }
                else
                {
                    $sale_mediclaim_session_cart = $request->session()->put('sale_mediclaim_session_cart', 'M'.mt_rand(00000000,99999999));
                    $sale_mediclaim_session_cart = $request->session()->get('sale_mediclaim_session_cart');
                }
                $session_cart_id = $sale_mediclaim_session_cart;
            }
            else
            {
                if($sale_session_cart = $request->session()->get('sale_session_cart'))
                {
                    $sale_session_cart = $request->session()->get('sale_session_cart');
                }
                else
                {
                    $sale_session_cart = $request->session()->put('sale_session_cart', 'P'.mt_rand(00000000,99999999));
                    $sale_session_cart = $request->session()->get('sale_session_cart');
                }
                $session_cart_id = $sale_session_cart;
            }
            
            $batch = Ph_grn_batches::where(['id'=>$data['batch_id']])->first();
            $pack_qty = $data['loose_quantity'] / $batch->unit;
            $loose_qty = $batch->loose_qty;
            if($data['loose_quantity']!=null  && $loose_qty >= $data['loose_quantity'])
            {
                $get_sale_session_cart = Ph_sales_session_cart::where(['item_name'=>$data['sale_item_name'],'item_id'=>$data['item_id'],'batch_no'=>$data['batch_no'],'batch_id'=>$data['batch_id'],'session_id'=>$session_cart_id])->first();
                if($get_sale_session_cart)
                {
                    $message = "Item Already Added.";
                }
                else
                {
                    if( $data['loose_quantity']==0 || $data['loose_quantity']<0)
                    {
                        $message = "Invalid Quantity";
                    }
                    else
                    {
                        $item_qry = Ph_item_master::where(['id'=>$data['item_id']])->first();
                        $total_sale_price = $batch->mrp * $pack_qty;
                        $tax_amt = ($total_sale_price * $item_qry->igst) /100; 
                        $db = new Ph_sales_session_cart;
                        $db->session_id = $session_cart_id;
                        $db->item_name = $batch->item_name;
                        $db->item_id = $batch->item_id;
                        $db->item_unit = $batch->unit;
                        $db->item_category = $batch->category;
                        $db->batch_no = $batch->batch_no;
                        $db->batch_id = $batch->id;
                        $db->exp_date = $batch->expiry_date;
                        $db->item_mrp = $batch->mrp;
                        $db->pack_quantity = round($pack_qty,2);
                        $db->loose_quantity = $data['loose_quantity'];
                        $db->item_sgst = $item_qry->sgst;
                        $db->item_cgst = $item_qry->cgst;
                        $db->sale_tax_amt = round($tax_amt,2);
                        $db->sale_item_amount = round($total_sale_price,2);
                        $db->timestamp = time();
                        $db->status = 0;
                        $db->save();
                        $message = "Item Added Successfully.";
                    }
                }
            }
            else
            {
                $message = "Invalid Pack Quantity Or Loose Quantity.";
            }
            echo $message;
        }
    } 
    function show_sale_session_cart(Request $request)
    {
        $output = '';
        $sale_session_cart = $request->session()->get('sale_session_cart');
        $get_sale_session_carts = Ph_sales_session_cart::where(['session_id'=>$sale_session_cart])->get();
        if(count($get_sale_session_carts)>0)
        {
            $output .= '
                <table class="table-hover table-checkable order-column full-width"
                id="example4">
                <thead>
                    <tr class="theade_tr_style">
                        <th> Sr No	 </th>
                        <th> Item </th>
                        <th> Unit </th>
                        <th> Category </th>
                        <th> Batch </th>
                        <th> Exp Date </th>
                        <th>MRP </th>
                        <th> Pack Qty </th>
                        <th> Loose Qty </th>
                        <th> SGST</th>
                        <th> CGST </th>
                        <th> Tax Amt </th>
                        <th> Amt </th>
                        <th> Action </th>
                    </tr>
                </thead>
                <tbody>';
                $i=1;
                $total_base = 0;
                $total_tax = 0;
                $total_amt = 0;
                foreach($get_sale_session_carts as $get_sale_session_cart){
                    $total_tax += $get_sale_session_cart->sale_tax_amt;
                    $total_amt += $get_sale_session_cart->sale_item_amount;
                $output .= '
                    <tr class="odd gradeX">
                        <td>'.$i++.'</td>
                        <td>'.$get_sale_session_cart->item_name.'</td>
                        <td>'.$get_sale_session_cart->item_unit.'</td>
                        <td>'.$get_sale_session_cart->item_category.'</td>
                        <td>'.$get_sale_session_cart->batch_no.'</td>
                        <td>'.$get_sale_session_cart->exp_date.'</td>
                        <td>'.$get_sale_session_cart->item_mrp.'</td>
                        <td>'.$get_sale_session_cart->pack_quantity.'</td>
                        <td>'.$get_sale_session_cart->loose_quantity.'</td>
                        <td>'.$get_sale_session_cart->item_sgst.'</td>
                        <td>'.$get_sale_session_cart->item_cgst.'</td>
                        <td>'.$get_sale_session_cart->sale_tax_amt.'</td>
                        <td>'.$get_sale_session_cart->sale_item_amount.'</td>
                        <td><a href="'.url('pharmacy/transaction/sale/remove-sale-session-cart/'.$get_sale_session_cart->id).'" class="btn btn-danger btn-xs" data-cartid="'.$get_sale_session_cart->id.'"><i class="fa fa-trash"></i></a></td>
                    </tr>';
                }
                $output .= '
                    <tr>
                        <td colspan="18"></td>
                        <td>Base Amount</td>
                        <td><input type="text" readonly class="form-control" value="0" style="width:150px" name="base_price" ></td>
                    </tr>
                    <tr>
                        <td colspan="18"></td>
                        <td>Tax Amount</td>
                        <td><input type="text" readonly class="form-control" value="'.$total_tax.'" style="width:150px" name="tax_amount"></td>
                    </tr>
                    <tr>
                        <td colspan="18"></td>
                        <td>Net Amount</td>
                        <td><input type="text" readonly class="form-control payable_amt" value="'.$total_amt.'" style="width:150px" name="payable_amount"></td>
                    </tr>
                    <tr>
                        <td colspan="18"></td>
                        <td>Collect Amt</td>
                        <td><input type="text" readonly class="form-control collect_amt" value="'.$total_amt.'" style="width:150px" name="collect_amt"></td>
                    </tr>
                    <tr>
                        <td colspan="18"></td>
                        <td>Paid Amt</td>
                        <td><input type="text" readonly class="form-control paid_amt" value="'.$total_amt.'" style="width:150px" name="paid_amt"></td>
                    </tr>
                
                    <tr>
                        <td colspan="18"></td>
                        <td>Round of.</td>
                        <td><input type="text" readonly class="form-control" value="" style="width:150px" name="round_of"></td>
                    </tr>
                    <tr>
                        <td colspan="18"></td>
                        <td>Remarks</td>
                        <td><textarea type="text"  class="form-control" value="" required style="width:150px" name="remarks"> </textarea></td>
                    </tr>
                   '
                    ;
                $output .= '
                </tbody>
            </table>';
            echo $output;
        }
    }
    function edit_session_cart_item(Request $request,$id)
    {
        $page_data = get_current_page_data();
        $page_data['cart'] = Ph_sales_session_cart::find($id);
        $batch = Ph_grn_batches::where(['id'=>$page_data['cart']->batch_id,'batch_no'=>$page_data['cart']->batch_no])->first();
        // dd($page_data['cart']);
        $pack_qty = $page_data['cart']->loose_quantity / $batch->unit;
        $loose_qty = $page_data['cart']->loose_quantity;
        if($loose_qty!=null)
        {
            if($postData = $request->post())
            {
                if( $data['loose_quantity']==0 || $data['loose_quantity']<0)
                {
                    $message = "Invalid Quantity";
                }
                else
                {
                    $db['item_name'] = $postData['sale_item_name'];
                    $db['item_id'] = $postData['item_id'];
                    $db['item_unit'] = $postData['item_unit'];
                    $db['item_category'] = $postData['item_category'];
                    $db['batch_no'] = $postData['batch_no'];
                    $db['batch_id'] = $postData['batch_id'];
                    $db['exp_date'] = $postData['exp_date'];
                    $db['item_mrp'] = $postData['item_mrp'];
                    $db['pack_quantity'] = round($pack_qty,2);
                    $db['loose_quantity'] = $postData['loose_quantity'];
                    $db['item_sgst'] = $postData['item_sgst'];
                    $db['item_cgst'] = $postData['item_cgst'];
                    $db['sale_tax_amt'] = round($postData['sale_tax_amt'],2);
                    $db['sale_item_amount'] = round($postData['sale_item_amount'],2);
                    Ph_sales_session_cart::where(['id'=>$id])->update($db);
                    return redirect('pharmacy/transaction/sale/ph-sale')->with('success',"Item Update successfully.");
                }
            }
            else
            {
                return view('pharmacy/ph_sale',['page_data'=>$page_data,'id'=>$id]);
            }
        }
        else
        {
            return redirect()->back()->with('error',"Invalid Quantity.");
        }
    }
    function remove_session_cart_item(Request $request,$id)
    {
        Ph_sales_session_cart::find($id)->delete();
        return redirect()->back()->with('success',"Item remove successfully.");
    }
    function store_pharmacy_sale(Request $request)
    {
        if($post_data = $request->all())
        { 
            $request->validate([
                'paid_amt'  => 'integer|required',
                'payment_mode'  => 'required',
            ]);
            $sale_session_cart_data = $request->session()->get('sale_session_cart');
            if($sale_session_cart_data = $request->session()->get('sale_session_cart'))    
            {
                $receipt_no = get_last_row_increment_number('UNI', 'ph_sales').'_'.mt_rand(000,999);//"UNI".time();
                $transaction_qry = DB::transaction(function () use ($request, $post_data, $sale_session_cart_data, $receipt_no) 
                {
                    // $receipt_no = get_last_row_increment_number('UNI', 'ph_sales').time();
                    $bill_no = get_last_row_increment_number('UNIBL', 'ph_sales');
                    $doctor_code = '';
                    if($post_data['member_type']=='walk_in')
                    {
                        $member_code = get_today_order_id('UHID', 'ph_sales');
                        $doctor_code = $post_data['doctor_code'];
                        $patient_code = get_today_order_id('PHWP', 'ph_sales');
                        $member_type = $post_data['member_type'].'_OPD';

                    }
                    if($post_data['member_type']=='uhid_member')
                    {
                        
                        $patient_id = substr($post_data['opid_ipid'],0,4);
                        if($patient_id=='OPID')
                        {
                            $opid_ipid_qry = get_opd_consultations_selected_row_by_opid($post_data['opid_ipid']);
                            $member_type = $post_data['member_type'].'_OPD';
                            $member_code = $opid_ipid_qry->member_code;
                            $patient_code = $opid_ipid_qry->op_id;
                        }
                        if($patient_id=='IPID')
                        {
                            $opid_ipid_qry = get_ipd_consultations_selected_row_by_ipid($post_data['opid_ipid']);
                            $member_type = $post_data['member_type'].'_IPD';
                            $member_code = $opid_ipid_qry->member_code;
                            $patient_code = $opid_ipid_qry->ip_id;
                        }
                        $doctor_code = $opid_ipid_qry->doctor_id;
                    }
                    if($opid_ipid_qry==true || $post_data['member_type']=='walk_in')
                    {
                        $total_item_amt_with_tax = 0;
                        $total_tax_amount = 0;
                        ##########  query for admin approve for direct sale or request to counter
                        $get_counter_status = AdminManagePharmacySaleCounterStatus::where(['permission_type'=>'Pharmacy'])->first();
                        // get opd consultation row
                        $opdConsultation = get_opd_consultations_selected_row_by_opid($post_data['opid_ipid']);
                        if($opdConsultation==true)
                        {
                            ##########  get scheme discount row by company id
                            $schemeDiscount = DB::table('pharmacy_discount_schemes')->where(['discount_for'=>'OPD','company_id'=>$opdConsultation->company_id])->first();
                        }
                        // get ipd consultation row
                        $ipdConsultation = get_ipd_consultations_selected_row_by_ipid($post_data['opid_ipid']);
                        if($ipdConsultation==true)
                        {
                            ##########  get scheme discount row by company id
                            $schemeDiscount = DB::table('pharmacy_discount_schemes')->where(['discount_for'=>'IPD','company_id'=>$ipdConsultation->company_id,'sub_ward_id'=>$ipdConsultation->sub_ward_id])->first();
                        }
                        ##########  if admin approve direct sale
                        if($get_counter_status->permission=="DirectSale")
                        {
                            ##########  get array from grn cart table
                            $sale_session_carts = Ph_sales_session_cart::where(['session_id'=>$sale_session_cart_data,'status'=>0])->get();
                            foreach($sale_session_carts as $sale_session_cart)
                            {
                                ##########  calculate discount item wise
                                $item_amt_with_tax_amt = $sale_session_cart->sale_item_amount; 
                                $total_item_amt_with_tax += $sale_session_cart->sale_item_amount;
                                $total_tax_amount += $sale_session_cart->sale_tax_amt;
                                
                                $start_date = strtotime($schemeDiscount->start_date.' 00:00:00');
                                $end_date = strtotime($schemeDiscount->end_date.' 00:00:00');
                                $current_date = time();
                                if($start_date <= $current_date && $end_date >= $current_date)
                                {
                                    ##########  check discount status is true
                                    if($schemeDiscount->discount_for_pharmacy_sale=='true')
                                    {
                                        if($schemeDiscount->discount_type=='percent')
                                        {
                                            $discount_amt = (@$item_amt_with_tax_amt * $schemeDiscount->discount_type_amount) /100;
                                            $ph_discount_type = @$schemeDiscount->discount_type;
                                            $discount_type_amt = $schemeDiscount->discount_type_amount;
                                        }
                                        if($schemeDiscount->discount_type=='fixed')
                                        {
                                            $discount_amt = $schemeDiscount->discount_type_amount;
                                            $ph_discount_type = @$schemeDiscount->discount_type;
                                            $discount_type_amt = $schemeDiscount->discount_type_amount;
                                        }
                                    }
                                }
                                else
                                {   
                                    if(@$post_data['ph_discount_type']=='percent')
                                    {
                                        $discount_type_amt = @$post_data['ph_discount_amt'];
                                        $discount_amt = ($item_amt_with_tax_amt*$discount_type_amt)/100;
                                        $ph_discount_type = @$post_data['ph_discount_type'];
                                        
                                    }
                                    if(@$post_data['ph_discount_type']=='fixed')
                                    {
                                        $discount_percent = ($post_data['ph_discount_amt'] / count($sale_session_carts));
                                        $discount_amt = ($item_amt_with_tax_amt*$discount_percent)/100;
                                        $ph_discount_type = @$post_data['ph_discount_type'];
                                        $discount_type_amt = @$post_data['ph_discount_amt'];
                                        
                                    }
                                }
                                // get item data 
                                $item = Ph_item_master::where(['id'=>$sale_session_cart->item_id,'name'=>$sale_session_cart->item_name])->first();
                                // get batch details
                                $batch = Ph_grn_batches::where(['item_id'=>$sale_session_cart->item_id,'batch_no'=>$sale_session_cart->batch_no,'id'=>$sale_session_cart->batch_id])->first();
                                @$sys_qty = $grn_session_cart->item_grn_qty + $grn_session_cart->item_fr_qty;
                                // insert sale cart data
                                $db_sale_cart = new Ph_sales_cart;
                                $db_sale_cart->receipt_no = $receipt_no;
                                $db_sale_cart->order_id = time();
                                $db_sale_cart->item_name = $sale_session_cart->item_name;
                                $db_sale_cart->item_id = $sale_session_cart->item_id;
                                $db_sale_cart->item_type_id = @$item->ph_item_type_id;
                                $db_sale_cart->item_type_name = @$item->ph_item_type_name;
                                $db_sale_cart->hsn_code = @$item->hns_code;
                                $db_sale_cart->department_id = @$post_data['store_id'];
                                $db_sale_cart->ph_schdule_drug_id = @$item->ph_schdule_drug_id;
                                $db_sale_cart->ph_schdule_drug_name = @$item->ph_schdule_drug_name;
                                $db_sale_cart->ph_packaging_id = @$item->ph_packaging_id;
                                $db_sale_cart->ph_packaging_name = @$item->ph_packaging_name;
                                $db_sale_cart->opid_ipid = @$post_data['opid_ipid'];
                                $db_sale_cart->patient_id = @$member_code;
                                $db_sale_cart->item_unit = @$sale_session_cart->item_unit;
                                $db_sale_cart->item_category = @$sale_session_cart->item_category;
                                $db_sale_cart->batch_no = $sale_session_cart->batch_no;
                                $db_sale_cart->batch_id = $sale_session_cart->batch_id;
                                $db_sale_cart->exp_date = $sale_session_cart->exp_date;
                                $db_sale_cart->item_mrp = round($sale_session_cart->item_mrp,2);
                                $db_sale_cart->pack_quantity = @$sale_session_cart->pack_quantity;
                                $db_sale_cart->loose_quantity = @$sale_session_cart->loose_quantity;
                                $db_sale_cart->prev_batch_sys_qty = @$batch->sys_qty;
                                $db_sale_cart->prev_batch_loose_qty = @$batch->loose_qty;
                                $db_sale_cart->batch_sys_qty = @$sale_session_cart->pack_quantity;
                                $db_sale_cart->batch_loose_qty = @$sale_session_cart->loose_quantity;
                                $db_sale_cart->next_batch_sys_qty = @$batch->sys_qty + @$sale_session_cart->pack_quantity;
                                $db_sale_cart->next_batch_loose_qty = @$batch->loose_qty + @$sale_session_cart->loose_quantity;
                                $db_sale_cart->item_sgst = $sale_session_cart->item_sgst;
                                $db_sale_cart->item_cgst = $sale_session_cart->item_cgst;
                                $db_sale_cart->sale_tax_amt = round($sale_session_cart->sale_tax_amt);
                                $db_sale_cart->discount_type = $ph_discount_type;
                                $db_sale_cart->discount_type_amt = round(@$discount_type_amt);
                                $db_sale_cart->discount_amount = round(@$discount_amt);
                                $db_sale_cart->sale_item_amount = round($sale_session_cart->sale_item_amount);
                                $db_sale_cart->timestamp = time();
                                $db_sale_cart->save();
                                ########## update batch data
                                $saleLooseQty = $sale_session_cart->loose_quantity;
                                $salePackQty = $saleLooseQty / @$sale_session_cart->item_unit;
                                
                                $batchPackQty = $batch->sys_qty;
                                $batchLooseQty = $batch->loose_qty;
                                
                                $currentPackQty = $batchPackQty - $salePackQty;
                                $currentLooseQty = $batchLooseQty - $saleLooseQty;
                                update_global_ph_grn_batches_data($sale_session_cart->item_id,$sale_session_cart->batch_id, $sale_session_cart->batch_no, $currentPackQty, $currentLooseQty);
                                // $total_loose_qty = $batch->loose_qty - $sale_session_cart->loose_quantity;
                                // $total_pack_qty = round(($total_loose_qty / @$sale_session_cart->item_unit),2);
                                // $db_batch_update['sys_qty'] = $total_pack_qty;
                                // $db_batch_update['loose_qty'] = $total_loose_qty;
                                
                                // Ph_grn_batches::where(['item_id'=>$sale_session_cart->item_id,'batch_no'=>$sale_session_cart->batch_no,'id'=>$sale_session_cart->batch_id])->update($db_batch_update);
                                //  get current stock as per date
                                $todayStock = MasterPharmacyController::get_today_stock_as_per_current_date($sale_session_cart->item_id,$sale_session_cart->batch_id,$sale_session_cart->batch_no);
                                if($todayStock)
                                {
                                    ##########  update daily pharmacy stock quantity
                                    $current_date = date('d-m-Y');
                                    $total_amount = $base_price;
                                    $ph_daily_stock['sale_quantity'] = $todayStock->sale_quantity + $sale_session_cart->loose_quantity;
                                    $ph_daily_stock['sale_quantity_total_amount'] = $todayStock->sale_quantity_total_amount + $sale_session_cart->sale_item_amount;
                                    $ph_daily_stock['closing_quantity'] = $todayStock->closing_quantity - $sale_session_cart->loose_quantity;
                                    $ph_daily_stock['closing_quantity_total_amount'] = $todayStock->closing_quantity_total_amount - $sale_session_cart->sale_item_amount;
                                    DB::table('ph_daily_stocks')->where(['item_id'=>$sale_session_cart->item_id,'batch_id'=>$sale_session_cart->batch_id,'batch_no'=>$sale_session_cart->batch_no,'current_date'=>$current_date])->update($ph_daily_stock);
                                }
                                ########## variable for batch transactions & department wise stock
                                $today_date = date('d-m-Y');
                                $transaction_type = 'sale';
                                $transaction_id = $receipt_no;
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
                                $item_row = get_ph_grn_purchase_carts($batch_no,$item_id,$item_name,$exp_date);
                                $debit_qty = $sale_session_cart->loose_quantity;
                                $balance_qty = $currentLooseQty;
                                $item_tax = $sale_session_cart->item_sgst + $sale_session_cart->item_cgst;
                                $discount_percent = @$item_row->discount_percent;
                                $discount_amount = @$item_row->discount_amount;
                                ########## store data in ph batch transaction
                                store_batch_transactions($transaction_type,$transaction_id,$batch_id,$batch_no,$item_id,$item_name,$item_unit,$category,$ptr,$mrp,$exp_date,$add_date,$add_time,$credit_qty,$debit_qty,$balance_qty);
                                ########## check department wise stock today availabe or not
                                $dep_stock_row = Ph_department_wise_stock::where(['item_id'=>$batch->item_id,'batch_no'=>$batch->batch_no,'add_date'=>$today_date])->exists();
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
                            // genrate qr code for opd consultation
                            $qr_code_name = time().mt_rand(00,99);
                            $qrcode=$qr_code_name.'.png';
                            $path= website_setting()->assets.'/qr_code/grn_sale/'.$qr_code_name.'.png';
                            QRCode::text($qr_code_name)->setSize(8)->setMargin(2)->setOutFile($path)->png(); 
                            ########## insert data in ph_sale bill.
                            
                            $admin_permission = Admin_discount_permission::where(['permission_type'=>'pharmacy'])->first();
                            $paid_amt = $total_item_amt_with_tax;
                            $start_date = strtotime($schemeDiscount->start_date.' 00:00:00');
                            $end_date = strtotime($schemeDiscount->end_date.' 00:00:00');
                            $current_date = time();
                            if($start_date <= $current_date && $end_date >= $current_date)
                            {
                            // if($schemeDiscount->start_date <= date('d-m-Y') && $schemeDiscount->end_date >= date('d-m-Y'))
                            // {
                                ##########  check discount status is true
                                if($schemeDiscount->discount_for_pharmacy_sale=='true')
                                {
                                    $sale_status = 1;
                                    $approval_status = 3;
                                    // $discount = $discount_amt;
                                    if($schemeDiscount->discount_type=='percent')
                                    {
                                        $discount_amt = (@$paid_amt * $schemeDiscount->discount_type_amount) /100;
                                        $discount_type = @$schemeDiscount->discount_type;
                                        $dis_type_amt = $schemeDiscount->discount_type_amount;
                                        $collection_amt = $paid_amt - $discount_amt;
                                        $paid_amt = $paid_amt - $discount_amt;
                                    }
                                    if($schemeDiscount->discount_type=='fixed')
                                    {
                                        $discount_amt = $schemeDiscount->discount_type_amount;
                                        $discount_type = @$schemeDiscount->discount_type;
                                        $dis_type_amt = $schemeDiscount->discount_type_amount;
                                        $collection_amt = $paid_amt - $discount_amt;
                                        $paid_amt = $paid_amt - $discount_amt;
                                    }
                                }
                            }
                            else
                            {
                                $dis_type_amt = $post_data['ph_discount_amt'];
                                $discount_type = $post_data['ph_discount_type'];
                                $discount_amt = get_discount_amount($paid_amt, $dis_type_amt, $discount_type);
                                if($post_data['ph_discount_amt']==0)
                                {
                                    $sale_status = 1;
                                    $approval_status = 1;
                                    $discount = 0;
                                    $collection_amt = $paid_amt;
                                    $paid_amt = $paid_amt;
                                }
                                else
                                {
                                    if($admin_permission->permission=='pending')
                                    {
                                        $sale_status = 2;
                                        $approval_status = 2;
                                        $discount = $discount_amt;
                                        $collection_amt = $paid_amt - $discount_amt;
                                        $paid_amt = $paid_amt - $discount_amt;
                                    }
                                    if($admin_permission->permission=='direct')
                                    {
                                        $sale_status = 1;
                                        $approval_status = 3;
                                        $discount = $discount_amt;
                                        $collection_amt = $paid_amt - $discount_amt;
                                        $paid_amt = $paid_amt - $discount_amt;
                                    }
                                    if($admin_permission->permission=='reject')
                                    {
                                        $sale_status = 1;
                                        $approval_status = 4;
                                        $discount = $discount_amt;
                                        $collection_amt = $paid_amt;
                                        $paid_amt = $paid_amt;
                                    }
                                }
                            }
                            $db_sale = new Ph_sale;
                            $db_sale->qr_code = $qrcode;
                            $db_sale->receipt_no = $receipt_no;
                            $db_sale->bill_date = $post_data['bill_date'];
                            $db_sale->member_type = $member_type;
                            $db_sale->member_code = $member_code;
                            $db_sale->opid_ipid = $patient_code;
                            $db_sale->patient_name = strtoupper($post_data['patient_name']);
                            $db_sale->address = strtoupper($post_data['patient_address']);
                            $db_sale->mobile_no = $post_data['ph_mobile_no'];
                            $db_sale->doctor_code = $doctor_code;
                            $db_sale->company_id = $post_data['company_id'];
                            $db_sale->store_id = $post_data['store_id'];
                            $db_sale->referral_type_id = $post_data['referral_type_id'];
                            $db_sale->payment_mode = $post_data['payment_mode'];
                            $db_sale->id_proof = $post_data['id_proof'];
                            $db_sale->base_price = round($total_item_amt_with_tax - $total_tax_amount);
                            $db_sale->tax_amount = round($total_tax_amount);
                            $db_sale->payable_amount = round($total_item_amt_with_tax);
                            $db_sale->discount_type = $discount_type;
                            $db_sale->discount_type_amt = round($dis_type_amt);
                            $db_sale->discount_amt = round($discount_amt);
                            $db_sale->collect_amt = round($collection_amt);
                            $db_sale->paid_amt = round($paid_amt);
                            $db_sale->round_of = round($total_item_amt_with_tax);
                            $db_sale->payment_mode = @$post_data['payment_mode'];
                            $db_sale->bank_id = @$post_data['bank_id'];
                            $db_sale->cheque_date = @$post_data['cheque_date'];
                            $db_sale->check_number = @$post_data['check_number'];
                            $db_sale->online_payment_type_id = @$post_data['online_payment_type_id'];
                            $db_sale->online_card_number = @$post_data['online_card_number'];
                            $db_sale->online_bank_id = @$post_data['online_bank_id'];
                            $db_sale->online_reference_no = @$post_data['online_reference_no'];
                            $db_sale->approval_status = $approval_status;
                            $db_sale->status = $sale_status;
                            $db_sale->remarks = $post_data['remarks'];
                            $db_sale->created_by_id = Auth()->User()->id;
                            $db_sale->created_by_name = Auth()->User()->name;
                            $db_sale->timestamp = $bill_no;
                            $db_sale->status = 1;
                            $db_sale->save();
                            $last_ins_id = DB::getPDO()->lastInsertId();
                            ########## delete all data from grn sesion cart
                            Ph_sales_session_cart::where(['session_id'=>$sale_session_cart_data])->delete();
                            $request->session()->forget('sale_session_cart');
                            if($admin_permission->permission=='direct' || $admin_permission->permission=='reject' || $post_data['ph_discount_amt']==0)
                            {
                                ########## variable for ph accounts
                                $user_id = Auth()->User()->id;
                                $user_name = Auth()->User()->name;
                                $wallet_balance = Auth()->User()->wallet_balance;
                                $order_type = 'Sale';
                                $order_receipt_no = $receipt_no;
                                $transacton_type = 'credit';
                                $credit_amt = round($paid_amt);
                                $debit_amt = 0;
                                $balance = round($wallet_balance + $paid_amt);
                                $remarks = 'Sale Successfully.';
                                $payment_mode = $post_data['payment_mode'];
                                $bank_id = $post_data['bank_id'];
                                $cheque_date = $post_data['cheque_date'];
                                $check_number = $post_data['check_number'];
                                $online_payment_type_id = $post_data['online_payment_type_id'];
                                $online_card_number = $post_data['online_card_number'];
                                $online_bank_id = $post_data['online_bank_id'];
                                $online_reference_no = $post_data['online_reference_no'];
                                ########## insert data in ph account table
                                store_ph_counter_accounts($user_id, $user_name,$wallet_balance, $order_type, $order_receipt_no, $transacton_type, $credit_amt, $debit_amt, $balance, $remarks, $payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no);
                                ########## update user wallet
                                // update_user_wallet($user_id,$user_name,$balance);
                                user_pharmacy_balance($payment_mode, $transacton_type, round($paid_amt));
                            }
                            return $response = [
                                'status'=>200,
                                'admin_permission'=>$admin_permission,
                            ];
                        }
                        ##########  if admin request for counter
                        if($get_counter_status->permission=="RequestToCounter")
                        {
                            $receipt_no = get_last_row_increment_number('UNI', 'ph_requested_sales');//"UNI".time();
                            ##########  insert data in pharmacy requested sale table
                            $db_sale = new PhRequestedSale;
                            $db_sale->qr_code = mt_rand(0000000000,9999999999);
                            $db_sale->receipt_no = $receipt_no;
                            $db_sale->bill_date = $post_data['bill_date'];
                            $db_sale->member_type = $post_data['member_type'];
                            $db_sale->member_code = $member_code;
                            $db_sale->opid_ipid = @$post_data['opid_ipid'];
                            $db_sale->patient_name = strtoupper($post_data['patient_name']);
                            $db_sale->address = strtoupper($post_data['patient_address']);
                            $db_sale->mobile_no = $post_data['ph_mobile_no'];
                            $db_sale->doctor_code = $post_data['doctor_code'];
                            $db_sale->company_id = $post_data['company_id'];
                            $db_sale->store_id = $post_data['store_id'];
                            $db_sale->referral_type_id = $post_data['referral_type_id'];
                            $db_sale->payment_mode = $post_data['payment_mode'];
                            $db_sale->id_proof = $post_data['id_proof'];
                            $db_sale->base_price = round($post_data['base_price'], 2);
                            $db_sale->tax_amount = round($post_data['tax_amount'], 2);
                            $db_sale->payable_amount = round($post_data['payable_amount'], 2);
                            $db_sale->discount_type = $discount_type;
                            $db_sale->discount_type_amt = $dis_type_amt;
                            $db_sale->discount_amt = $discount_amt;
                            $db_sale->collect_amt = $collection_amt;
                            $db_sale->paid_amt = $paid_amt;
                            $db_sale->round_of = round($post_data['round_of'], 2);
                            $db_sale->payment_mode = @$post_data['payment_mode'];
                            $db_sale->bank_id = @$post_data['bank_id'];
                            $db_sale->cheque_date = @$post_data['cheque_date'];
                            $db_sale->check_number = @$post_data['check_number'];
                            $db_sale->online_payment_type_id = @$post_data['online_payment_type_id'];
                            $db_sale->online_card_number = @$post_data['online_card_number'];
                            $db_sale->online_bank_id = @$post_data['online_bank_id'];
                            $db_sale->online_reference_no = @$post_data['online_reference_no'];
                            $db_sale->approval_status = $get_counter_status->permission;
                            $db_sale->status = 0;
                            $db_sale->remarks = $post_data['remarks'];
                            $db_sale->created_by_id = Auth()->User()->id;
                            $db_sale->created_by_name = Auth()->User()->name;
                            $db_sale->timestamp = time();
                            $db_sale->save();
                            ##########  update sale session cart data
                            $sale_session_carts = Ph_sales_session_cart::where(['session_id'=>$sale_session_cart_data])->update(['receipt_no'=>$receipt_no,'status'=>1]);
                            $request->session()->forget('sale_session_cart');
                            return $response = [
                                'status'=>201,
                                'admin_permission'=>'requested to Counter',
                            ];
                            
                        }
                    }
                    else
                    {
                        return $response = [
                            'code' => 205,
                            'msg'=> 'Invaid OPID or IPID.',
                            'status' => 'error',
                        ];
                    }
                });
                if($transaction_qry['status']==200)
                {
                    $other_url = 'grn-sale-print/'.$receipt_no;
                    if($transaction_qry['admin_permission']->permission=='pending' && $post_data['ph_discount_amt']!=0)
                    {
                        return redirect()->back()->with('success',"Discount Applied successfully, waiting for approval.");
                    }
                    else
                    {
                        return redirect()->back()->with(['success'=>'Item Sale Successfully.','other_url'=>$other_url]);
                    }  

                }
                else if($transaction_qry['status']==201)
                {
                    return redirect()->back()->with('success',"Request Send Successfully.");
                }
                else
                {
                    return redirect()->back()->with([$transaction_qry['status']=>$transaction_qry['msg']]);
                }
                ################################################             
            }
            else
            {
                return redirect()->back()->with('error',"No data Selected. cart is empty.");
            }
        }
    }
    function grn_sale_print(Request $request,$receipt_id,$id='')
    {
        $page_data = get_current_page_data();
        if($id)
        {
            $result = Ph_sale::where(['receipt_no'=>$receipt_id,'id'=>$id])->first();
        }
        else
        {
            $result = Ph_sale::where(['receipt_no'=>$receipt_id])->first();    
        }
        
        return view('pharmacy/grn_sale_print',['result'=>$result,'page_data'=>$page_data]);
    }
    function remove_all_sale_session(Request $request)
    {
        $sale_session_cart_data = $request->session()->get('sale_session_cart');
        $sale_session_carts = Ph_sales_session_cart::where(['session_id'=>$sale_session_cart_data])->delete();
        return redirect()->back();
    }
    function store_pharmacy_counter_collection(Request $request)
    {
        $counter_account = Ph_counter_account::where(['user_id'=>Auth()->User()->id, 'status'=>0])->orderBy('id','asc')->first();
        if($post_data = $request->all())
        {  
            $transaction_qry = DB::transaction(function () use ($request, $post_data,$response,$counter_account) {
                $total_collection_amt = 0;
                for($j=0; $j<count($post_data['denomination']); $j++)
                {
                    if(@$post_data['number'][$j]!='')
                    {
                        $total_collection_amt += @$post_data['amount'][$j];
                    }
                }
                $pharmacy_cash = Auth()->User()->pharmacy_cash;
                if(round($pharmacy_cash)==round($total_collection_amt) && $total_collection_amt >=1)
                {
                    $ph_counter_account = DB::table('ph_counter_accounts')->select('id','user_id','status','created_at')->where(['status'=>0,'user_id'=>Auth()->User()->id])->orderBy('id','asc')->first();
                    $statment_no = get_today_order_id('PCO', 'ph_counter_collections');
                    $ph_total_cash_deposit = 0;
                    for($i=0; $i<count($post_data['denomination']); $i++)
                    {
                        if(@$post_data['number'][$i]!='' && @$post_data['number'][$i]!=0)
                        {
                            $ph_total_cash_deposit += @$post_data['amount'][$i];
                            $db_fund = new Ph_counter_fund;
                            $db_fund->statment_no = $statment_no;
                            $db_fund->from_date = @$post_data['from_date'];
                            $db_fund->to_date = @$post_data['to_date'];
                            $db_fund->denominations = @$post_data['denomination'][$i];
                            $db_fund->numbers = @$post_data['number'][$i];
                            $db_fund->amounts = @$post_data['amount'][$i];
                            $db_fund->timestamp = time();
                            $db_fund->save();
                        }
                    }
                    // insert data in counter collection.
                    $from_date = ($counter_account->created_at) ? $counter_account->created_at : date('Y-m-d h:i:s');
                    $db_collection = new Ph_counter_collection;
                    $db_collection->statment_no = $statment_no;
                    $db_collection->user_id = Auth()->User()->id;
                    $db_collection->user_name = Auth()->User()->name;
                    $db_collection->from_date = $from_date;
                    $db_collection->bill_date = date('d-m-Y');
                    $db_collection->to_date = date('Y-m-d h:i:s');
                    $db_collection->total_cash_deposit = @$ph_total_cash_deposit;
                    $db_collection->total_cheque_deposit = Auth()->User()->pharmacy_cheque;
                    $db_collection->total_online_deposit = Auth()->User()->pharmacy_online;
                    $db_collection->total_system_calculation =  Auth()->User()->wallet_balance;
                    $db_collection->pending_amt_from_current_statment = Auth()->User()->wallet_balance - @$ph_total_cash_deposit;
                    $db_collection->total_pending_handover = Auth()->User()->wallet_balance - @$ph_total_cash_deposit;
                    $db_collection->total_bill_amt = @$ph_total_cash_deposit;
                    $db_collection->total_receipt_amt = @$ph_total_cash_deposit;
                    $db_collection->total_refund_amt = '';
                    $db_collection->balance =  Auth()->User()->wallet_balance - @$ph_total_cash_deposit;
                    $db_collection->remarks = @$post_data['remarks'];
                    $db_collection->timestamp = time();
                    $db_collection->save();
                    $last_id = DB::getPdo()->lastInsertId();
                    ########## variable for ph accounts
                    $user_id = Auth()->User()->id;
                    $user_name = Auth()->User()->name;
                    $ph_wallet_amt = intval(Auth()->User()->wallet_balance);
                    $wallet_balance = round($ph_wallet_amt - Auth()->User()->wallet_balance);
                    $order_type = 'Counter Submit';
                    $order_receipt_no = @$post_data['statement_no'];
                    $transacton_type = 'debit';
                    $credit_amt = 0;
                    $debit_amt = $ph_wallet_amt;
                    $balance = 0;
                    $remarks = 'Counter Submit Successfully.';
                    $payment_mode = 'Cash';
                    $bank_id = '';
                    $cheque_date = '';
                    $check_number = '';
                    $online_payment_type_id = '';
                    $online_card_number = '';
                    $online_bank_id = '';
                    $online_reference_no = '';
                    
                    ########## insert data in ph account table
                    store_ph_counter_accounts($user_id, $user_name,$wallet_balance, $order_type, $order_receipt_no, $transacton_type, $credit_amt, $debit_amt, $balance, $remarks, $payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no);
                    
                    ########## update user wallet
                    $pharmacy_cash = intval(Auth()->User()->pharmacy_cash);
                    $pharmacy_cheque = intval(Auth()->User()->pharmacy_cheque);
                    $pharmacy_online = intval(Auth()->User()->pharmacy_online);
                    $pharmacy_total = intval(Auth()->User()->pharmacy_total);
                    // $up_user['wallet_balance'] = $wallet_balance;
                    // $up_user['pharmacy_cash'] = round($pharmacy_cash - Auth()->User()->pharmacy_cash);
                    // $up_user['pharmacy_cheque'] = round($pharmacy_cheque - Auth()->User()->pharmacy_cheque);
                    // $up_user['pharmacy_online'] = round($pharmacy_online - Auth()->User()->pharmacy_online);
                    // $up_user['pharmacy_total'] = round($pharmacy_total - Auth()->User()->pharmacy_total);
                    $up_user['wallet_balance'] = 0;
                    $up_user['pharmacy_cash'] = 0;
                    $up_user['pharmacy_cheque'] = 0;
                    $up_user['pharmacy_online'] = 0;
                    $up_user['pharmacy_total'] = 0;
                    User::where(['id'=>Auth()->User()->id,'name'=>Auth()->User()->name])->update($up_user);
                    
                    ##########  update ph counter account
                    $counter_account_up['counter_collection_id'] = $last_id;
                    $counter_account_up['counter_statement_no'] = @$post_data['statement_no'];
                    $counter_account_up['status'] = 1;
                    Ph_counter_account::where(['user_id'=>Auth()->User()->id, 'status'=>0])->update($counter_account_up);
                    return $response = [
                        'code' => 200,
                        'msg'=> 'Couter Submited Successfully',
                        'status' => 'success',
                    ];
                }
                else
                {
                    return $response = [
                        'code' => 201,
                        'msg'=> 'Collection Amount is Invalid, Your Collection amount is: '.number_format($pharmacy_cash),
                        'status' => 'error',
                    ];
                }

            });
            if($transaction_qry['code']==200)
            {
                return redirect()->back()->with($transaction_qry['status'],$transaction_qry['msg']);
            }
            else
            {
                return redirect()->back()->with($transaction_qry['status'],$transaction_qry['msg']);
            }
            // dd($post_data);
            // if(Auth()->User()->wallet_balance < $post_data['ph_total_cash_deposit'])
            // {
            //     return redirect()->back()->with('error','Invalid Amount.');
            // }
            // else
            // {
            //     $ph_total_cash_deposit = 0;
            //     for($i=0; $i<count($post_data['denomination']); $i++)
            //     {
            //         if(@$post_data['number'][$i]!='')
            //         {
            //             $ph_total_cash_deposit += @$post_data['amount'][$i];
            //             $db_fund = new Ph_counter_fund;
            //             $db_fund->statment_no = @$post_data['statement_no'];
            //             $db_fund->from_date = @$post_data['from_date'];
            //             $db_fund->to_date = @$post_data['to_date'];
            //             $db_fund->denominations = @$post_data['denomination'][$i];
            //             $db_fund->numbers = @$post_data['number'][$i];
            //             $db_fund->amounts = @$post_data['amount'][$i];
            //             $db_fund->timestamp = time();
            //             $db_fund->save();
            //         }
            //     }
            //     // insert data in counter collection.
            //     $db_collection = new Ph_counter_collection;
            //     $db_collection->statment_no = @$post_data['statement_no'];
            //     $db_collection->user_id = Auth()->User()->id;
            //     $db_collection->user_name = Auth()->User()->name;
            //     $db_collection->from_date = @$post_data['from_date'];
            //     $db_collection->bill_date = date('d-m-Y');
            //     $db_collection->to_date = @$post_data['to_date'];
            //     $db_collection->total_cash_deposit = @$ph_total_cash_deposit;
            //     $db_collection->total_system_calculation = @$post_data['ph_total_system_amt'];
            //     $db_collection->pending_amt_from_current_statment = @$post_data['ph_pending_amount'];
            //     $db_collection->total_pending_handover = @$post_data['total_pending_handover'];
            //     $db_collection->total_bill_amt = @$post_data['total_bill_amt'];
            //     $db_collection->total_receipt_amt = @$post_data['total_receipt_amt'];
            //     $db_collection->total_refund_amt = @$post_data['total_refund_amt'];
            //     $db_collection->balance = @$post_data['balance'];
            //     $db_collection->remarks = @$post_data['remarks'];
            //     $db_collection->timestamp = time();
            //     $db_collection->save();
            //     $last_id = DB::getPdo()->lastInsertId();
            //      ########## variable for ph accounts
            //      $user_id = Auth()->User()->id;
            //      $user_name = Auth()->User()->name;
            //      $wallet_balance = Auth()->User()->wallet_balance;
            //      $order_type = 'counter_submit';
            //      $order_receipt_no = @$post_data['statement_no'];
            //      $transacton_type = 'debit';
            //      $credit_amt = 0;
            //      $debit_amt = @$ph_total_cash_deposit;
            //      $balance = $wallet_balance - @$ph_total_cash_deposit;
            //      $remarks = 'Counter Submit Successfully.';
                 
            //     ########## insert data in ph account table
            //     store_ph_counter_accounts($user_id, $user_name,$wallet_balance, $order_type, $order_receipt_no, $transacton_type, $credit_amt, $debit_amt, $balance, $remarks);
            //     ########## update user wallet
            //     update_user_wallet($user_id,$user_name,$balance);
            //     ##########  update ph counter account
            //     $counter_account['counter_collection_id'] = $last_id;
            //     $counter_account['counter_statement_no'] = @$post_data['statement_no'];
            //     $counter_account['status'] = 1;
            //     Ph_counter_account::where(['user_id'=>Auth()->User()->id, 'status'=>0])->update($counter_account);
            //     return redirect()->back()->with('success',"Counter Collection submited successfully.");
            // }
        }
        else
        {
            $page_data = array("page_title" => "Pharmacy Counter Collection", "page_url" => "pharmacy/transaction/sale/counter-collection",'store_url'=>'pharmacy/transaction/sale/counter-collection');
            
            return view('pharmacy/store_pharmacy_counter_collection',['page_data'=>$page_data,'counter_account'=>$counter_account]);
        }
    }
    function pharmacy_payment(Request $request)
    {
        
        $page_data = array("page_title" => "Pharmacy Discount Approval", "page_url" => "pharmacy/transaction/sale/pharmacy-payment",'store_url'=>'pharmacy/transaction/sale/pharmacy-payment-detail/'.@$id);
        $pharmacy_discount_status = DB::table('admin_discount_permissions')->where('permission_type','pharmacy')->first();
        $results = DB::table('ph_sales')->where(['approval_status'=>3,'status'=>3])->get();
        return view('pharmacy/pharmacy_payment',['results'=>$results,'page_data'=>$page_data,'pharmacy_discount_status'=>$pharmacy_discount_status]);
    }
    
    function pharmacy_payment_detail(Request $request,$id)
    {
        $sale = DB::table('ph_sales')->where(['approval_status'=>3,'status'=>3,'id'=>$id])->first();
        if($sale)
        {
            $page_data = array("page_title" => "Pharmacy Discount Approval", "page_url" => "pharmacy/transaction/sale/pharmacy-payment",'store_url'=>'pharmacy/transaction/sale/pharmacy-payment-detail/'.$id);
            if($post_data = $request->all())
            {
                if(round($sale->paid_amt)==$post_data['payable_amt'])
                {
                    ########## update ph sale after discount approval
                    DB::table('ph_sales')->where(['id'=>$id])->update(['status'=>1]);
                    $discount_type = $sale->discount_type;
                    $discount_type_amt = $sale->discount_type_amt;
                    ########## get ph sale cart by sale receipt id
                    $sale_carts = Ph_sales_cart::where('receipt_no',@$sale->receipt_no)->get();
                    foreach($sale_carts as $sale_cart)
                    {
                        if($discount_type=='percent')
                        {
                            $item_discount =($sale_cart->sale_item_amount * $discount_type_amt) /100;
                        }
                        if($discount_type=='fixed')
                        {
                            $item_discount =$sale_cart->sale_item_amount - $discount_type_amt;
                        }
                        ##########  update ph sale cart discount & discount amount
                        $cart_update['discount_type'] = $discount_type;
                        $cart_update['discount_type_amt'] = $discount_type_amt;
                        $cart_update['discount_amount'] = $item_discount;
                        Ph_sales_cart::where('receipt_no',@$sale->receipt_no)->update($cart_update);
                        
                    }
                    ########## variable for ph accounts
                    $user_id = Auth()->User()->id;
                    $user_name = Auth()->User()->name;
                    $wallet_balance = Auth()->User()->wallet_balance;
                    $order_type = 'Sale';
                    $order_receipt_no = $sale->receipt_no;
                    $transacton_type = 'credit';
                    $credit_amt = $sale->paid_amt;
                    $debit_amt = 0;
                    $balance = $wallet_balance + $sale->paid_amt;
                    $remarks = 'Sale Successfully after discount.';
                    $payment_mode = 'Cash';
                    $bank_id = '';
                    $cheque_date = '';
                    $check_number = '';
                    $online_payment_type_id = '';
                    $online_card_number = '';
                    $online_bank_id = '';
                    $online_reference_no = '';
                    ########## insert data in ph account table
                    store_ph_counter_accounts($user_id, $user_name,$wallet_balance, $order_type, $order_receipt_no, $transacton_type, $credit_amt, $debit_amt, $balance, $remarks, $payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no);
                    ########## update user wallet
                    // update_user_wallet($user_id,$user_name,$balance);
                    user_pharmacy_balance($payment_mode, $transacton_type, $paid_amt);
                    return redirect('pharmacy/transaction/sale/grn-sale-print/'.$sale->receipt_no);
                }
                else
                {
                    return redirect()->back()->with('error','Invalid Amount.');
                }
                
            }
            else
            {
                
                $pharmacy_discount_status = DB::table('admin_discount_permissions')->where('permission_type','pharmacy')->first();
                $results = DB::table('ph_sales')->where(['approval_status'=>2,'status'=>2])->get();
                return view('pharmacy/pharmacy_payment',['results'=>$results,'page_data'=>$page_data,'pharmacy_discount_status'=>$pharmacy_discount_status,'sale'=>$sale,'id'=>$id]);
            }
        }
        else
        {
            return redirect()->back()->with('error','Invalid Url.');
        }
    }
    function pharmacy_bill_collection(Request $request)
    {
        $page_data = get_current_page_data();
        
        if($postData = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            
            $qry = PhRequestedSale::query();
            if($post_data['receipt_no'] != '')
            {
                $qry->where(['receipt_no'=>$post_data['receipt_no']]);
            }
             
            $results = $qry->whereBetween('created_at',[$from_date,$to_date])->where(['status'=>0])->orderBy('id','DESC')->get();
            return view('pharmacy/pharmacy_bill_collection',['page_data'=>$page_data]);
            
        }
        else
        {
            $page_data['results'] = PhRequestedSale::where(['status'=>0])->get();
            return view('pharmacy/pharmacy_bill_collection',['page_data'=>$page_data]);
        }
    }
    function delete_ph_bill_collection($id)
    {
        PhRequestedSale::where(['id'=>$id])->update(['status'=>2]);
        return redirect()->back()->with('success',"Item deleted Successfully.");
    }
    function final_ph_bill_collection(Request $request,$id, $tiemstamps)
    {
        $page_data = get_current_page_data();
        $page_data['reqSale'] = PhRequestedSale::where(['id'=>$id,'timestamp'=>$tiemstamps,'status'=>0])->first();
        $page_data['sessionCarts'] = Ph_sales_session_cart::where(['receipt_no'=>$page_data['reqSale']->receipt_no])->get();
        if($page_data['reqSale'])
        {
            return view('pharmacy/final_ph_bill_collection',['page_data'=>$page_data,'id'=>$id,'tiemstamps'=>$tiemstamps]);
        }
        else
        {
            return redirect()->back()->with('error',"Invalid Url");
        }
        
    }
    function store_final_ph_bill_collection(Request $request, $id, $tiemstamps)
    {
        $page_data['reqSale'] = PhRequestedSale::where(['id'=>$id,'timestamp'=>$tiemstamps])->first();
        $page_data['sessionCarts'] = Ph_sales_session_cart::where(['receipt_no'=>$page_data['reqSale']->receipt_no])->get();
        if($post_data = $request->all())
        { 
            $request->validate([
                'paid_amt'  => 'integer|required',
                'payment_mode'  => 'required',
            ]);
            $sale_session_cart_data = $request->session()->get('sale_session_cart');
            if(count($page_data['sessionCarts'])>0)    
            {
                $receipt_no = "UNI".time();
                $transaction_qry = DB::transaction(function () use ($request, $post_data, $sale_session_cart_data, $receipt_no, $id, $tiemstamps) 
                {
                    $page_data['reqSale'] = PhRequestedSale::where(['id'=>$id,'timestamp'=>$tiemstamps])->first();
                    $member_code = $page_data['reqSale']->member_code;
                
                    $total_item_amt_with_tax = 0;
                    $total_tax_amount = 0;
                    ##########  get array from grn cart table
                    $sale_session_carts = Ph_sales_session_cart::where(['receipt_no'=>$page_data['reqSale']->receipt_no])->get();
                    foreach($sale_session_carts as $sale_session_cart)
                    {
                        ##########  calculate discount item wise
                        $item_amt_with_tax_amt = $sale_session_cart->sale_item_amount; 
                        $total_item_amt_with_tax += $sale_session_cart->sale_item_amount;
                        $total_tax_amount += $sale_session_cart->sale_tax_amt; 
                        if(@$post_data['ph_discount_type']=='percent')
                        {
                            $discount_type_amt = @$post_data['ph_discount_amt'];
                            $discount_amt = ($item_amt_with_tax_amt*$discount_type_amt)/100;
                            
                        }
                        if(@$post_data['ph_discount_type']=='fixed')
                        {
                            // $discount_type_amt = @$post_data['ph_discount_amt'];
                            // $discount_amt = $item_amt_with_tax_amt - $discount_type_amt;

                            $discount_percent = ($post_data['ph_discount_amt'] / $total_item_amt_with_tax) * 100;
                            $discount_amt = ($item_amt_with_tax_amt*$discount_percent)/100;
                        }
                        // get item data 
                        $item = Ph_item_master::where(['id'=>$sale_session_cart->item_id,'name'=>$sale_session_cart->item_name])->first();
                        // get batch details
                        $batch = Ph_grn_batches::where(['item_id'=>$sale_session_cart->item_id,'batch_no'=>$sale_session_cart->batch_no])->first();
                        @$sys_qty = $grn_session_cart->item_grn_qty + $grn_session_cart->item_fr_qty;
                        // insert sale cart data
                        $db_sale_cart = new Ph_sales_cart;
                        $db_sale_cart->receipt_no = $receipt_no;
                        $db_sale_cart->order_id = time();
                        $db_sale_cart->item_name = $sale_session_cart->item_name;
                        $db_sale_cart->item_id = $sale_session_cart->item_id;
                        $db_sale_cart->item_type_id = @$item->ph_item_type_id;
                        $db_sale_cart->item_type_name = @$item->ph_item_type_name;
                        $db_sale_cart->hsn_code = @$item->hns_code;
                        $db_sale_cart->department_id = @$post_data['store_id'];
                        $db_sale_cart->ph_schdule_drug_id = @$item->ph_schdule_drug_id;
                        $db_sale_cart->ph_schdule_drug_name = @$item->ph_schdule_drug_name;
                        $db_sale_cart->ph_packaging_id = @$item->ph_packaging_id;
                        $db_sale_cart->ph_packaging_name = @$item->ph_packaging_name;
                        $db_sale_cart->opid_ipid = @$post_data['opid_ipid'];
                        $db_sale_cart->patient_id = @$member_code;
                        $db_sale_cart->item_unit = @$sale_session_cart->item_unit;
                        $db_sale_cart->item_category = @$sale_session_cart->item_category;
                        $db_sale_cart->batch_no = $sale_session_cart->batch_no;
                        $db_sale_cart->batch_id = $sale_session_cart->batch_id;
                        $db_sale_cart->exp_date = $sale_session_cart->exp_date;
                        $db_sale_cart->item_mrp = round($sale_session_cart->item_mrp,2);
                        $db_sale_cart->pack_quantity = @$sale_session_cart->pack_quantity;
                        $db_sale_cart->loose_quantity = @$sale_session_cart->loose_quantity;
                        $db_sale_cart->prev_batch_sys_qty = @$batch->sys_qty;
                        $db_sale_cart->prev_batch_loose_qty = @$batch->loose_qty;
                        $db_sale_cart->batch_sys_qty = @$sale_session_cart->pack_quantity;
                        $db_sale_cart->batch_loose_qty = @$sale_session_cart->loose_quantity;
                        $db_sale_cart->next_batch_sys_qty = @$batch->sys_qty + @$sale_session_cart->pack_quantity;
                        $db_sale_cart->next_batch_loose_qty = @$batch->loose_qty + @$sale_session_cart->loose_quantity;
                        $db_sale_cart->item_sgst = $sale_session_cart->item_sgst;
                        $db_sale_cart->item_cgst = $sale_session_cart->item_cgst;
                        $db_sale_cart->sale_tax_amt = round($sale_session_cart->sale_tax_amt);
                        $db_sale_cart->discount_type = @$post_data['ph_discount_type'];
                        $db_sale_cart->discount_type_amt = round(@$discount_type_amt);
                        $db_sale_cart->discount_amount = round(@$discount_amt);
                        $db_sale_cart->sale_item_amount = round($sale_session_cart->sale_item_amount);
                        $db_sale_cart->timestamp = time();
                        $db_sale_cart->save();
                        ########## update batch data
                        $saleLooseQty = $sale_session_cart->loose_quantity;
                        $salePackQty = $saleLooseQty / @$sale_session_cart->item_unit;
                        
                        $batchPackQty = $batch->sys_qty;
                        $batchLooseQty = $batch->loose_qty;
                        
                        $currentPackQty = $batchPackQty - $salePackQty;
                        $currentLooseQty = $batchLooseQty - $saleLooseQty;
                        update_global_ph_grn_batches_data($sale_session_cart->item_id,$sale_session_cart->batch_id, $sale_session_cart->batch_no, $currentPackQty, $currentLooseQty);
                        // $db_batch_update['sys_qty'] = $batch->sys_qty - $sale_session_cart->pack_quantity;
                        // $db_batch_update['loose_qty'] = $batch->loose_qty - $sale_session_cart->loose_quantity;
                        
                        // Ph_grn_batches::where(['item_id'=>$sale_session_cart->item_id,'item_name'=>$sale_session_cart->item_name,'batch_no'=>$sale_session_cart->batch_no])->update($db_batch_update);
                        ########## variable for batch transactions & department wise stock
                        $today_date = date('d-m-Y');
                        $transaction_type = 'sale';
                        $transaction_id = $post_data['receipt_no'];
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
                        $item_row = get_ph_grn_purchase_carts($batch_no,$item_id,$item_name,$exp_date);
                        $debit_qty = $sale_session_cart->loose_quantity;
                        $balance_qty = $currentLooseQty;
                        $item_tax = $sale_session_cart->item_sgst + $sale_session_cart->item_cgst;
                        $discount_percent = @$item_row->discount_percent;
                        $discount_amount = @$item_row->discount_amount;
                        ########## store data in ph batch transaction
                        store_batch_transactions($transaction_type,$transaction_id,$batch_id,$batch_no,$item_id,$item_name,$item_unit,$category,$ptr,$mrp,$exp_date,$add_date,$add_time,$credit_qty,$debit_qty,$balance_qty);
                        ########## check department wise stock today availabe or not
                        $dep_stock_row = Ph_department_wise_stock::where(['item_id'=>$batch->item_id,'batch_no'=>$batch->batch_no,'add_date'=>$today_date])->exists();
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
                    // genrate qr code for opd consultation
                    $qr_code_name = time().mt_rand(00,99);
                    $qrcode=$qr_code_name.'.png';
                    $path= website_setting()->assets.'/qr_code/grn_sale/'.$qr_code_name.'.png';
                    QRCode::text($qr_code_name)->setSize(8)->setMargin(2)->setOutFile($path)->png(); 
                    ########## insert data in ph_sale bill.
                    
                    $admin_permission = Admin_discount_permission::where(['permission_type'=>'pharmacy'])->first();
                    $paid_amt = $total_item_amt_with_tax;//number_format($post_data['payable_amount'], 2);
                    $dis_type_amt = $post_data['ph_discount_amt'];
                    $discount_type = $post_data['ph_discount_type'];
                    $discount_amt = get_discount_amount($paid_amt, $dis_type_amt, $discount_type);
                    // $sale_status = 0; $approval_status = 0; $discount = 0; $collection_amt = 0; $paid_amt=0;
                    if($post_data['ph_discount_amt']==0)
                    {
                        $sale_status = 1;
                        $approval_status = 1;
                        $discount = 0;
                        $collection_amt = $paid_amt;
                        $paid_amt = $paid_amt;
                    }
                    else
                    {
                        if($admin_permission->permission=='pending')
                        {
                            $sale_status = 2;
                            $approval_status = 2;
                            $discount = $discount_amt;
                            $collection_amt = $paid_amt - $discount_amt;
                            $paid_amt = $paid_amt - $discount_amt;
                        }
                        if($admin_permission->permission=='direct')
                        {
                            $sale_status = 1;
                            $approval_status = 0;
                            $discount = $discount_amt;
                            $collection_amt = $paid_amt - $discount_amt;
                            $paid_amt = $paid_amt - $discount_amt;
                        }
                        if($admin_permission->permission=='reject')
                        {
                            $sale_status = 1;
                            $approval_status = 4;
                            $discount = $discount_amt;
                            $collection_amt = $paid_amt;
                            $paid_amt = $paid_amt;
                        }
                    }
                    
                    $db_sale = new Ph_sale;
                    $db_sale->qr_code = $qrcode;
                    $db_sale->receipt_no = $receipt_no;
                    $db_sale->bill_date = $post_data['bill_date'];
                    $db_sale->member_type = $page_data['reqSale']->member_type;
                    $db_sale->member_code = $member_code;
                    $db_sale->opid_ipid = $page_data['reqSale']->opid_ipid;
                    $db_sale->patient_name = $page_data['reqSale']->patient_name;
                    $db_sale->address = $page_data['reqSale']->address;
                    $db_sale->mobile_no = $page_data['reqSale']->mobile_no;
                    $db_sale->doctor_code = $page_data['reqSale']->doctor_code;
                    $db_sale->company_id = $page_data['reqSale']->company_id;
                    $db_sale->store_id = $page_data['reqSale']->store_id;
                    $db_sale->referral_type_id = $page_data['reqSale']->referral_type_id;
                    $db_sale->payment_mode = $post_data['payment_mode'];
                    $db_sale->id_proof = $post_data['id_proof'];
                    $db_sale->base_price = round($total_item_amt_with_tax - $total_tax_amount);//round($post_data['base_price'], 2);
                    $db_sale->tax_amount = round($total_tax_amount);//round($post_data['tax_amount'], 2);
                    $db_sale->payable_amount = round($total_item_amt_with_tax);//round($post_data['payable_amount'], 2);
                    $db_sale->discount_type = $discount_type;
                    $db_sale->discount_type_amt = round($dis_type_amt);
                    $db_sale->discount_amt = round($discount_amt);
                    $db_sale->collect_amt = round($collection_amt);
                    $db_sale->paid_amt = round($paid_amt);
                    $db_sale->round_of = round($total_item_amt_with_tax);
                    $db_sale->payment_mode = @$post_data['payment_mode'];
                    $db_sale->bank_id = @$post_data['bank_id'];
                    $db_sale->cheque_date = @$post_data['cheque_date'];
                    $db_sale->check_number = @$post_data['check_number'];
                    $db_sale->online_payment_type_id = @$post_data['online_payment_type_id'];
                    $db_sale->online_card_number = @$post_data['online_card_number'];
                    $db_sale->online_bank_id = @$post_data['online_bank_id'];
                    $db_sale->online_reference_no = @$post_data['online_reference_no'];
                    $db_sale->approval_status = $approval_status;
                    $db_sale->status = $sale_status;
                    $db_sale->remarks = $post_data['remarks'];
                    $db_sale->created_by_id = Auth()->User()->id;
                    $db_sale->created_by_name = Auth()->User()->name;
                    $db_sale->timestamp = time();
                    $db_sale->save();
                    $last_ins_id = DB::getPDO()->lastInsertId();
                    ########## delete all data from grn sesion cart
                    Ph_sales_session_cart::where(['receipt_no'=>$page_data['reqSale']->receipt_no])->delete();
                    PhRequestedSale::where(['id'=>$id,'timestamp'=>$tiemstamps])->update(['status'=>1]);
                    if($admin_permission->permission=='direct' || $admin_permission->permission=='reject' || $post_data['ph_discount_amt']==0)
                    {
                        ########## variable for ph accounts
                        $user_id = Auth()->User()->id;
                        $user_name = Auth()->User()->name;
                        $wallet_balance = Auth()->User()->wallet_balance;
                        $order_type = 'Sale';
                        $order_receipt_no = $post_data['receipt_no'];
                        $transacton_type = 'credit';
                        $credit_amt = round($paid_amt);
                        $debit_amt = 0;
                        $balance = round($wallet_balance + $paid_amt);
                        $remarks = 'Sale Successfully.';
                        $payment_mode = $post_data['payment_mode'];
                        $bank_id = $post_data['bank_id'];
                        $cheque_date = $post_data['cheque_date'];
                        $check_number = $post_data['check_number'];
                        $online_payment_type_id = $post_data['online_payment_type_id'];
                        $online_card_number = $post_data['online_card_number'];
                        $online_bank_id = $post_data['online_bank_id'];
                        $online_reference_no = $post_data['online_reference_no'];
                        ########## insert data in ph account table
                        store_ph_counter_accounts($user_id, $user_name,$wallet_balance, $order_type, $order_receipt_no, $transacton_type, $credit_amt, $debit_amt, $balance, $remarks, $payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no);
                        ########## update user wallet
                        // update_user_wallet($user_id,$user_name,$balance);
                        user_pharmacy_balance($payment_mode, $transacton_type, $paid_amt);
                    }
                    return $response = [
                        'status'=>200,
                        'admin_permission'=>$admin_permission,
                    ];
                });
                if($transaction_qry['status']==200)
                {
                    $other_url = 'grn-sale-print/'.$receipt_no;
                    if($transaction_qry['admin_permission']->permission=='pending' && $post_data['ph_discount_amt']!=0)
                    {
                        return redirect('pharmacy/transaction/sale/ph-bill-collection')->with('success',"Discount Applied successfully, waiting for approval.");
                    }
                    else
                    {
                        return redirect('pharmacy/transaction/sale/ph-bill-collection')->with(['success'=>'Item Sale Successfully.','other_url'=>$other_url]);
                    }  
                }
                else
                {
                    return redirect()->back()->with('error',"Item not added Yet.");
                }
                ################################################             
            }
            else
            {
                return redirect()->back()->with('error',"No data Selected. cart is empty.");
            }
        }
    }
    function search_sales_return(Request $request)
    {
        $page_data = array("page_title" => "Sale Return", "page_url" => "pharmacy/transaction/sale/search-seles-return",'search_url'=>'pharmacy/transaction/sale/search-seles-return');
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $sale = Ph_sale::query();
            // if patient id is not empty
            if($post_data['member_code'] != '')
            {
                $sale->where(['member_code'=>$post_data['member_code']]);
            }
            // if receipt number is not empty
            if($post_data['receipt_no'] != '')
            {
                $sale->where('receipt_no',$post_data['receipt_no']);
            }
            // if patient name is not empty
            if($post_data['patient_name'] != '')
            {
                $sale->where('patient_name',$post_data['patient_name']);
            }
            $results = $sale->whereDate('created_at','>=',$from_date)->whereDate('created_at','<=',$to_date)->orderBy('id','DESC')->get();
            return view('pharmacy/search_sales_return',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            return view('pharmacy/search_sales_return',['page_data'=>$page_data]);
        }
    }
    function sales_return(Request $request)
    {
        $page_data = array("page_title" => "Sale Return", "page_url" => "pharmacy/transaction/sale/search-seles-return",'back_url'=>'pharmacy/transaction/sale/search-seles-return','store_url'=>'pharmacy/transaction/sale/store-seles-return');
        if($post_data = $request->all())
        {
            $results = Ph_sales_cart::where(['receipt_no'=>$post_data['receipt_no'],'patient_id'=>$post_data['member_code']])->get();
            $page_data['ph_sale'] = Ph_sale::where(['member_code'=>$post_data['member_code'],'receipt_no'=>$post_data['receipt_no']])->first();
            return view('pharmacy/sales_return',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
    }
    function store_sales_return(Request $request)
    {
        if($post_data = $request->all())
        {
            $transaction_qry = DB::transaction(function () use ($request, $post_data, $grn_session_cart_data, $recipt_no) 
            {

                $return_rec_no = get_last_row_increment_number('UNIRET', 'ph_sale_returns');
                ########## check sale return data is valid or not
                $ph_sale = Ph_sale::where(['member_code'=>$post_data['member_code'],'receipt_no'=>$post_data['receipt_no']])->first();
                if($ph_sale)
                {

                    $discount_type = $ph_sale->discount_type;
                    $discount_type_amt = $ph_sale->discount_type_amt;
                    $total_discount_amt = 0;
                    $total_tax_amt = 0;
                    $total_net_amt = 0;
                    $flag=0;
                    $receiptNo = get_last_row_increment_number('UNIRET', 'ph_sale_returns');
                    ########## if sale return data is valid 
                    for($i=0; $i<count($post_data['sale_cart_id']); $i++)
                    {
                        
                        ########## check sale cart return data valid of not
                        $sale_cart = Ph_sales_cart::where(['receipt_no'=>$post_data['receipt_no'],'patient_id'=>$post_data['member_code'],'id'=>$post_data['sale_cart_id'][$i]])->first();
                        $batch = Ph_grn_batches::where(['item_id'=>$sale_cart->item_id,'batch_no'=>$sale_cart->batch_no])->first();
                        $current_quantity = $sale_cart->loose_quantity - $sale_cart->return_loose_qty;
                        if($current_quantity>=$post_data['return_loose_qty'][$i])
                        {
                            $flag=1;
                            ##########  check sale return quanity is more then 0
                            if($post_data['return_loose_qty'][$i]>0)
                            {
                                ########## variables for sale return cart 
                                // $return_loose_qty = $sale_cart->return_loose_qty+$post_data['return_loose_qty'][$i];
                                $return_loose_qty = $post_data['return_loose_qty'][$i];
                                $batch_loose_qty = $batch->loose_qty;
                                $batch_pack_qty = $batch->sys_qty;
                                $net_loose_qty = $return_loose_qty + $batch_loose_qty;
                                $igst = $sale_cart->item_cgst + $sale_cart->item_sgst;
                                $loose_qty_price = $sale_cart->item_mrp/$sale_cart->item_unit;
                                $return_pack_quantity = $return_loose_qty / $sale_cart->item_unit;
                                $net_batch_pack_qty = $net_loose_qty / $sale_cart->item_unit;
                                $sale_return_amt = $return_pack_quantity * $batch->mrp;
                               $tax_amt = (($sale_return_amt * $igst) /100);
                                $amt_after_tax = (round($sale_return_amt,2) - round($tax_amt,2));
                                $discount_amt = 0;
                                
                                if($sale_cart->discount_type=='percent')
                                {
                                    $return_discount = $sale_cart->discount_type_amt;
                                    $discount_amt = $sale_return_amt * $return_discount /100;
                                }
                                if($discount_type=='fixed')
                                {
                                    $return_discount = $sale_cart->discount_type_amt;
                                    $discount_amt = $sale_return_amt - $return_discount;
                                }
                                ########## variables for sale return
                                $total_discount_amt += $discount_amt;
                                $total_net_amt += $sale_return_amt;
                                $total_tax_amt += $tax_amt;
                                ######### insert data in sale return cart table
                                $return_cart = new Ph_sale_return_cart;
                                $return_cart->sale_receipt_no = $ph_sale->receipt_no;
                                $return_cart->sale_return_receipt_no = $return_rec_no;
                                $return_cart->order_id = time().$i;
                                $return_cart->item_name = $sale_cart->item_name;
                                $return_cart->item_id = $sale_cart->item_id;
                                $return_cart->item_type_id = $sale_cart->item_type_id;
                                $return_cart->item_type_name = $sale_cart->item_type_name;
                                $return_cart->hsn_code = $sale_cart->hsn_code;
                                $return_cart->department_id = $sale_cart->department_id;
                                $return_cart->ph_schdule_drug_id = $sale_cart->ph_schdule_drug_id;
                                $return_cart->ph_schdule_drug_name = $sale_cart->ph_schdule_drug_name;
                                $return_cart->ph_packaging_id = $sale_cart->ph_packaging_id;
                                $return_cart->ph_packaging_name = $sale_cart->ph_packaging_name;
                                $return_cart->patient_id = $sale_cart->patient_id;
                                $return_cart->item_unit = $sale_cart->item_unit;
                                $return_cart->item_category = $sale_cart->item_category;
                                $return_cart->batch_no = $sale_cart->batch_no;
                                $return_cart->batch_id = $sale_cart->batch_id;
                                $return_cart->exp_date = $sale_cart->exp_date;
                                $return_cart->item_mrp = $sale_cart->item_mrp;
                                $return_cart->pack_quantity = $sale_cart->pack_quantity;
                                $return_cart->loose_quantity = $sale_cart->loose_quantity;
                                $return_cart->return_loose_qty = $post_data['return_loose_qty'][$i];
                                $return_cart->item_sgst = $sale_cart->item_sgst;
                                $return_cart->item_cgst = $sale_cart->item_cgst;
                                $return_cart->sale_tax_amt = round($tax_amt,2);
                                $return_cart->discount_type = $sale_cart->discount_type;
                                $return_cart->discount_type_amt = $return_discount;
                                $return_cart->discount_amount = round($discount_amt, 2);
                                $return_cart->sale_item_amount = round($sale_return_amt,2);
                                $return_cart->user_id = Auth()->User()->id;
                                $return_cart->user_name = Auth()->User()->name;
                                $return_cart->save();
                                
                                $sale_cart_return_loose_qty = $sale_cart->return_loose_qty+$post_data['return_loose_qty'][$i];
                                $sale_cart_return_pack_quantity = $sale_cart_return_loose_qty / $sale_cart->item_unit;
                                ##########  update sale cart item row
                                Ph_sales_cart::where(['receipt_no'=>$post_data['receipt_no'],'patient_id'=>$post_data['member_code'],'id'=>$post_data['sale_cart_id'][$i]])->update(['return_pack_qty'=>$return_pack_quantity,'return_loose_qty'=>$return_loose_qty]);
                                ##########  update batch item
                                
                                $batchPackQty = $batch->sys_qty;
                                $batchLooseQty = $batch->loose_qty;
                                
                                $currentPackQty = $batchPackQty + $return_pack_quantity;
                                $currentLooseQty = $batchLooseQty + $return_loose_qty;
                                
                                update_global_ph_grn_batches_data($sale_cart->item_id,$sale_cart->batch_id,$sale_cart->batch_no,$currentPackQty, $currentLooseQty);

                                // Ph_grn_batches::where(['item_id'=>$sale_cart->item_id,'batch_no'=>$sale_cart->batch_no,'id'=>$sale_cart->batch_id])->update(['loose_qty'=>$net_loose_qty,'sys_qty'=>$net_batch_pack_qty]);
                                //  get current stock as per date
                                $todayStock = MasterPharmacyController::get_today_stock_as_per_current_date($sale_cart->item_id,$sale_cart->batch_id,$sale_cart->batch_no);
                                if($todayStock)
                                {
                                    ##########  update daily pharmacy stock quantity
                                    $current_date = date('d-m-Y');
                                    $total_amount = $base_price;
                                    $ph_daily_stock['sale_retrun_quantity'] = $todayStock->sale_retrun_quantity + $return_loose_qty;
                                    $ph_daily_stock['sale_retrun_quantity_total_amount'] = $todayStock->sale_retrun_quantity_total_amount + $sale_return_amt;
                                    $ph_daily_stock['closing_quantity'] = $todayStock->closing_quantity + $return_loose_qty;
                                    $ph_daily_stock['closing_quantity_total_amount'] = $todayStock->closing_quantity_total_amount + $sale_return_amt;
                                    DB::table('ph_daily_stocks')->where(['item_id'=>$sale_cart->item_id,'batch_no'=>$sale_cart->batch_no,'id'=>$sale_cart->batch_id,'current_date'=>$current_date])->update($ph_daily_stock);
                                }
                                ########## variable for batch transactions & department wise stock
                                $today_date = date('d-m-Y');
                                $transaction_type = 'sale_return';
                                $transaction_id = $return_rec_no;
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
                                $item_tax = $sale_cart->item_sgst + $sale_cart->item_cgst;
                                $discount_percent = @$item_row->discount_percent;
                                $discount_amount = @$item_row->discount_amount;
                                ########## store data in ph batch transaction
                                store_batch_transactions($transaction_type,$transaction_id,$batch_id,$batch_no,$item_id,$item_name,$item_unit,$category,$ptr,$mrp,$exp_date,$add_date,$add_time,$credit_qty,$debit_qty,$balance_qty);
                                ########## check department wise stock today availabe or not
                                $dep_stock_row = Ph_department_wise_stock::where(['item_id'=>$batch->item_id,'batch_no'=>$batch->batch_no,'add_date'=>$today_date])->exists();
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
                            else
                            {
                                echo "invalid<br>";
                            }
                        }
                    }
                    if($flag==1)
                    {
                        ########## genrate qr code
                        $qr_code_name = time().mt_rand(00,99);
                        $qrcode=$qr_code_name.'.png';
                        $path= website_setting()->assets.'/qr_code/sale_return/'.$qr_code_name.'.png';
                        QRCode::text($qr_code_name)->setSize(8)->setMargin(2)->setOutFile($path)->png(); 
                        ##########  calculate discount amount
                        if($discount_type=='percent')
                        {
                            $discount_amt = $total_net_amt * $discount_type_amt /100;
                        }
                        if($discount_type=='fixed')
                        {
                            $discount_amt = $total_net_amt - $return_discount;
                        }
                        ########## insert data in sale return table
                        $sale_return = new Ph_sale_return;
                        $sale_return->sale_receipt_no = $ph_sale->receipt_no;
                        $sale_return->sale_return_receipt_no = $return_rec_no;
                        $sale_return->qr_code = $qrcode;
                        $sale_return->bill_date = $ph_sale->bill_date;
                        $sale_return->member_type = $ph_sale->member_type;
                        $sale_return->member_code = $ph_sale->member_code;
                        $sale_return->patient_name = $ph_sale->patient_name;
                        $sale_return->address = $ph_sale->address;
                        $sale_return->mobile_no = $ph_sale->mobile_no;
                        $sale_return->doctor_code = $ph_sale->doctor_code;
                        $sale_return->company_id = $ph_sale->company_id;
                        $sale_return->store_id = $ph_sale->store_id;
                        $sale_return->referral_type_id = $ph_sale->referral_type_id;
                        $sale_return->online_type = $ph_sale->online_type;
                        $sale_return->bill_date = $ph_sale->bill_date;
                        $sale_return->reference_no = $ph_sale->reference_no;
                        $sale_return->reference_payment_date = $ph_sale->reference_payment_date;
                        $sale_return->id_proof = $ph_sale->id_proof;
                        $sale_return->discount_type = $ph_sale->discount_type;
                        $sale_return->discount_type_amt = $ph_sale->discount_type_amt;
                        $sale_return->discount_amt = round($discount_amt);
                        $sale_return->base_price = $total_net_amt;
                        $sale_return->tax_amount = $total_tax_amt;
                        $sale_return->payable_amount = round($total_net_amt);
                        $sale_return->collect_amt = round($total_net_amt);
                        $sale_return->paid_amt = round($total_net_amt);
                        $sale_return->round_of = $total_net_amt - intval($total_net_amt);
                        $sale_return->created_by_id = Auth()->User()->id;
                        $sale_return->created_by_name = Auth()->User()->name;
                        $sale_return->remarks = $post_data['remakrs'];
                        $sale_return->save();
                        ########## variable for ph accounts
                        $user_id = Auth()->User()->id;
                        $user_name = Auth()->User()->name;
                        $wallet_balance = Auth()->User()->wallet_balance;
                        $account_amount = round($total_net_amt - $discount_amt);
                        $order_type = 'Sale Return';
                        $order_receipt_no = $return_rec_no;
                        $transacton_type = 'debit';
                        $credit_amt = 0;
                        $debit_amt = round($account_amount);
                        $balance = round($wallet_balance - $account_amount);
                        $remarks = 'Sale Successfully after discount.';
                        $payment_mode = 'Cash';
                        $bank_id = '';
                        $cheque_date = '';
                        $check_number = '';
                        $online_payment_type_id = '';
                        $online_card_number = '';
                        $online_bank_id = '';
                        $online_reference_no = '';
                        ########## insert data in ph account table
                        store_ph_counter_accounts($user_id, $user_name,$wallet_balance, $order_type, $order_receipt_no, $transacton_type, $credit_amt, $debit_amt, $balance, $remarks, $payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no);
                        ########## update user wallet
                        // update_user_wallet($user_id,$user_name,$balance);
                        user_pharmacy_balance($payment_mode, $transacton_type, round($account_amount));
                        $sale_returnID = $sale_return->id;
                        $other_url = 'seles-return-print/'.$return_rec_no.'/'.$sale_returnID;
                        // return redirect('pharmacy/transaction/sale/search-seles-return')->with(['success'=>'Sale Return Successfully.','other_url'=>$other_url]);
                        return $response = [
                            'code' => 200,
                            'msg'=> 'Sale Return Successfully.',
                            'status' => 'success',
                            'other_url' =>$other_url
                        ];
                    }
                    else
                    {
                        return $response = [
                            'code' => 201,
                            'msg'=> 'Invalid Quantity',
                            'status' => 'error',
                        ];
                    }
                }
            });
            if($transaction_qry['code']==200)
            {
                return redirect('pharmacy/transaction/sale/search-seles-return')->with([$transaction_qry['status']=>$transaction_qry['msg'],'other_url'=>$transaction_qry['other_url']]);
            }
            else
            {
                return redirect()->back()->with($transaction_qry['status'],$transaction_qry['msg']);
            }
        }
    }
    function sale_retrurn_print(Request $request,$receipt_id,$id)
    {
        $page_data = array("page_title" => "Sale Sale", "page_url" => "opd/opd-services",'store_url'=>'store-opd-services');
        $result = Ph_sale_return::where(['sale_return_receipt_no'=>$receipt_id,'id'=>$id])->first();
        $ph_sale = Ph_sale::where(['receipt_no'=>$result->sale_receipt_no])->first();
        // dd($ph_sale);
        return view('pharmacy/sale_retrurn_print',['result'=>$result,'ph_sale'=>$ph_sale]);
    }

    function issue_to_patient(Request $request,$type,$uuid='')
    {
        $page_data = [];
        $status = ($type == 'pharmacy') ? ['status' => 0] : ['status' => 1];
        $results = NursingCareIpdPharmacy::where($status)->orderBy('id', 'DESC')->get();
        if($uuid)
        {
            if($type=='pharmacy')
            {
                $page_data['row'] = NursingCareIpdPharmacy::with('ipdConsultation')->where(['uid'=>$uuid,'status'=>0])->orderBy('id','DESC')->first();
                if(empty($page_data['row']))
                {
                    return redirect('pharmacy/transaction/sale/issue-to-patient/'.$type)->with('Invalid Url');
                }
                $page_data['pharmacy'] = NursingCareIpdPharmacyCart::with('phItemMaster')->where(['parent_id'=>null,'nursing_care_ipd_ph_id'=>$page_data['row']->id])->get();
            }
            else
            {
                $page_data['row'] = NursingCareIpdPharmacy::with('ipdConsultation')->where(['uid'=>$uuid,'status'=>1])->orderBy('id','DESC')->first();
                if(empty($page_data['row']))
                {
                    return redirect('pharmacy/transaction/sale/issue-to-patient/'.$type)->with('Invalid Url');
                }
                $page_data['mrd'] = NursingCareIpdPharmacyCart::with('phItemMaster')->where(['status'=>1,'nursing_care_ipd_ph_id'=>$page_data['row']->id])->get();
            }
            
            
        }
        return view($this->baseViewPathTransactionSale.'.ph_issue_to_patient',['results'=>$results,'page_data'=>$page_data,'uuid'=>$uuid,'type'=>$type]);
    }
    public function get_pharmacy_items_by_formula(Request $request, $cartId = '')
    {
        // Fetch the generic name from the cart using a join
        $currentYearMonth = Carbon::now()->format('Y-m');
        $cart = DB::table('nursing_care_ipd_pharmacy_carts as ncipc')
            ->select('ncipc.ph_item_master_id','pim.ph_generic_name','ncipc.dosage','days','quantity','ncipc.remarks')
            ->leftJoin('ph_item_masters as pim', 'ncipc.ph_item_master_id', '=', 'pim.id')
            ->where('ncipc.id', $cartId)
            ->first();

        // Handle if not found or generic name is missing
        // if (!$cart || !$cart->ph_generic_name) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'No matching cart or generic name found.',
        //         'items' => []
        //     ]);
        // }
        // Get item options by matching generic name
        $results = DB::table('ph_item_masters as pim')
            ->select('pim.id', 'pim.name')
            ->where('ph_generic_name', 'like', '%' . $cart->ph_generic_name . '%')
            ->leftJoin('ph_grn_batches as pgb','pim.id','=','pgb.item_id')
            ->where('pgb.loose_qty', '>', 0)
            ->where('pim.id','!=',$cart->ph_item_master_id)
            ->whereRaw("pgb.expiry_date >= ?", [$currentYearMonth])
            ->groupBy('pgb.item_id')
            ->get();

        return response()->json([
            'success' => true,
            'items' => $results,
             'data' => [
            'dosage' => $cart->dosage,
            'days' => $cart->days,
            'quantity' => $cart->quantity,
            'remarks' => $cart->remarks,
        ]
        ]);
    }
    public function get_batches_by_item(Request $request, $itemId = '')
    {
        $batches = DB::table('ph_grn_batches')
            ->select('id', 'batch_no', 'loose_qty', 'expiry_date')
            ->where('item_id', $itemId)
            ->where('loose_qty', '>', 0)
            ->get()
            ->filter(function ($batch) {
                // Filter out expired batches
                $currentMonth = now()->format('Ym');
                $expiryMonth = \Carbon\Carbon::parse($batch->expiry_date)->format('Ym');
                return $expiryMonth > $currentMonth;
            })
            ->values(); // Reset collection keys after filter

        return response()->json([
            'success' => true,
            'batches' => $batches->map(function ($batch) {
                return [
                    'id' => $batch->id,
                    'batch_no' => $batch->batch_no,
                    'loose_qty' => $batch->loose_qty
                ];
            })
        ]);
    }

    public function session_store_issue_to_patient(Request $request)
    {
        
        // print_r($request->post()); die();
        // Step 1: Fetch the cart row if it exists and is not already confirmed (session_status = 0)
        $cart = NursingCareIpdPharmacyCart::where([
            'id' => $request->cart_id,
            'session_status' => 0
        ])->first();

        if (!$cart) {
            return response()->json([
                'status' => 'error',
                'message' => 'Item already added into cart or does not exist.'
            ]);
        }

        // Step 2: Fetch the batch
        $batch = Ph_grn_batches::select('id', 'batch_no', 'loose_qty','item_id','item_name')
            ->where('id', $request->batch_id)
            ->first();

        if (!$batch) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid batch selected.'
            ]);
        }

        // Step 3: Check if quantity is valid
        $requestedQty = (int) $request->quantity;
        $availableQty = (int) $batch->loose_qty;

        if ($requestedQty > $availableQty) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid quantity: must be less than available stock.'
            ]);
        }
        // check parent id is exist or not
        $qry = NursingCareIpdPharmacyCart::where([
                'parent_id' => $request->cart_id,
            ])->get();
        if($request->source=='child')
        {
            if($cart->session_status==0)
            {
                if($qry->isEmpty())
                {
                    $ins = new NursingCareIpdPharmacyCart;
                    $ins->parent_id = $request->cart_id;
                    $ins->uid = $this->uuid;
                    $ins->nursing_care_ipd_ph_id = $cart->nursing_care_ipd_ph_id;
                    $ins->ipd_consultation_id = $cart->ipd_consultation_id;
                    $ins->ipid = $cart->ipid;
                    $ins->ph_item_master_id = $batch->item_id;
                    $ins->ph_item_name = $batch->item_name;
                    $ins->batch_id = $batch->id;
                    $ins->batch_no = $batch->batch_no;
                    $ins->dosage = $cart->dosage;
                    $ins->days = $cart->days;
                    $ins->quantity = $cart->quantity;
                    $ins->issue_quantity = $cart->issue_quantity;
                    $ins->session_qty = $requestedQty;
                    $ins->source = 'pharmacy';
                    $ins->session_status = 1;
                    $ins->status = 1;
                    $ins->created_by_id = Auth()->User()->id;
                    $ins->created_by_name = Auth()->User()->name;
                    $ins->save();
                    NursingCareIpdPharmacyCart::where(['id'=>$request->cart_id])->update(['session_qty'=>$requestedQty]);
                    return response()->json([
                        'status' => 'success',
                        'message' => 'Item successfully added into your cart.'
                    ]);

                }
                if ($qry[0]->ph_item_master_id == $batch->item_id) 
                {
                    $totalSessionQty = $qry->sum('session_qty');
                    $alreadyApprovedQty = $qry->sum('quantity');
                    $remainingQty = $alreadyApprovedQty - $totalSessionQty;

                    if ($requestedQty > $remainingQty) 
                    {
                        return response()->json([
                            'status' => 'error',
                            'message' => "Requested quantity ($requestedQty) exceeds remaining session quantity ($remainingQty)."
                        ]);
                    } 
                    else 
                    {
                        $ins = new NursingCareIpdPharmacyCart;
                        $ins->parent_id = $request->cart_id;
                        $ins->uid = $this->uuid;
                        $ins->nursing_care_ipd_ph_id = $cart->nursing_care_ipd_ph_id;
                        $ins->ipd_consultation_id = $cart->ipd_consultation_id;
                        $ins->ipid = $cart->ipid;
                        $ins->ph_item_master_id = $batch->item_id;
                        $ins->ph_item_name = $batch->item_name;
                        $ins->batch_id = $batch->id;
                        $ins->batch_no = $batch->batch_no;
                        $ins->dosage = $cart->dosage;
                        $ins->days = $cart->days;
                        $ins->quantity = $cart->quantity;
                        $ins->issue_quantity = $cart->issue_quantity;
                        $ins->session_qty = $requestedQty;
                        $ins->source = 'pharmacy';
                        $ins->session_status = 1;
                        $ins->status = 0;
                        $ins->created_by_id = Auth()->User()->id;
                        $ins->created_by_name = Auth()->User()->name;
                        $ins->save();
                        NursingCareIpdPharmacyCart::where(['id'=>$request->cart_id])->update(['session_qty'=>$requestedQty]);
                    }
                } 
                else 
                {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Invalid Item Id'
                    ]);
                }
            }        
        }
        else
        {
            if(count($qry)>0)
            {
                return response()->json([
                    'status' => 'error',
                    'message' => 'You are Not Allow to Add this item.'
                ]);
            }
            else
            {
                // Step 4: Update cart with batch and quantity info
                $upCart['status'] = 1;
                $upCart['session_status'] = 1;
                $upCart['session_qty']    = $requestedQty;
                $upCart['batch_id']       = $batch->id;
                $upCart['batch_no']       = $batch->batch_no;
                NursingCareIpdPharmacyCart::where([
                    'id' => $request->cart_id,
                    'session_status' => 0
                ])->update($upCart);
            }
        }        
        return response()->json([
            'status' => 'success',
            'message' => 'Item successfully added into your cart.'
        ]);
    }
    function remove_nursing_session_cart_item($uuid)
    {
        $cart = NursingCareIpdPharmacyCart::where([
            'uid' => $uuid,
        ])->first();
        if($cart->parent_id==null)
        {
            $upCart['status'] = 0;
            $upCart['session_status'] = 0;
            $upCart['session_qty']    = 0;
            $upCart['batch_id']       = null;
            $upCart['batch_no']       = null;
            NursingCareIpdPharmacyCart::where([
                'uid' => $uuid,
            ])->update($upCart);
            
        }
        else
        {
            NursingCareIpdPharmacyCart::where(['id'=>$cart->parent_id])->update(['session_qty'=>0]);
            NursingCareIpdPharmacyCart::where([
                'uid' => $uuid,
            ])->delete();
        }
        return redirect()->back()->with('success',"Item Removed Successfully.");
    }
    function store_issue_to_patient(Request $request,$type,$uuid='')
    {
        if($post_data = $request->post())
        {
            $response = [];
            $transaction_qry = DB::transaction(function () use ($request, $post_data,$response,$type,$uuid) {
                
                if($type=='mrd')
                {
                    $row = NursingCareIpdPharmacy::with('ipdConsultation')->where(['status'=>1,'uid'=>$uuid])->orderBy('id','DESC')->first();
                    if(empty($row))
                    {
                        return $response = [
                                'status' => 202,
                                'msg'=> "Invalid Url",
                                'other_url' =>'',
                            ];
                    }
                    $carts = NursingCareIpdPharmacyCart::with('phGrnBatch')
                        ->where([
                            'nursing_care_ipd_ph_id' => $row->id,
                            'status' => 1
                        ])
                        ->where('issue_quantity', '>', 0)
                        ->whereNotNull('issue_quantity')
                        ->get();
                    ##### cancel requested
                    if($post_data['submit']=='reject')
                    {
                        $UPNICP['status'] = 2;
                        $UPNICP['post_status'] = $post_data['submit'];
                        $UPNICP['posted_by_id'] = Auth()->User()->id;
                        $UPNICP['posted_by_name'] = Auth()->User()->name;
                        $UPNICP['posted_at'] = now();

                        NursingCareIpdPharmacy::with('NursingCareIpdPharmacyCart')->where(['status'=>1,'uid'=>$uuid])->update($UPNICP);

                        NursingCareIpdPharmacyCart::
                        where([
                            'nursing_care_ipd_ph_id' => $row->id,
                            'status' => 1
                        ])
                        ->update($UPNICP);
                        return $response = [
                                'status' => 202,
                                'msg'=> "Request Rejected Successfully.",
                                'other_url' =>'',
                            ];
                    }
                    ##########  check if uhid & ipid is valid or not
                    $ipd_qry = IPD_Consultation::select('company_id','sub_ward_id','member_code','ip_id')->where(['ip_id'=>$row->ipid])->first();
                    if($ipd_qry)
                    {
                        
                        ##########  get scheme discount row by company id & sub ward id
                        $schemeDiscount = DB::table('pharmacy_discount_schemes')->where(['discount_for'=>'IPD','company_id'=>$ipd_qry->company_id,'sub_ward_id'=>$ipd_qry->sub_ward_id])->first();
                        $cart_discount_amount = 0; $total_discount_amount = 0;
                        
                        ##########  check hospital & pharmacy discount  ##########
                        $discount_status = HospitalController::get_opd_ipd_discount_status_by_id('IPD', $row->ipid);
                        // if(false)
                        // // if($discount_status['hosital_discount']==true || $discount_status['pharmacy_discount']==true)
                        // {
                        //     return $response = [
                        //         'status' => 207,
                        //         'msg'=> "Hospital or Pharmacy Discount Alredy Applied or Approved. Sorry your Can't Make any Service",
                        //         'other_url' =>'',
                        //     ];
                        // }
                        // else
                        // {
                            ##########  get issue to patient session data by session id
                            if(count($carts)>0)
                            {
                                $i=1;
                                $receipt_no = 'CISR'.time();
                                $base_amt = 0; $tax_amt = 0;
                                $ipid = $ipd_qry->ip_id;
                                $uhid = $ipd_qry->member_code;
                                foreach($carts as $sale_session_cart)
                                {
                                    $item = Ph_item_master::where(['id'=>$sale_session_cart->phGrnBatch->item_id,'name'=>$sale_session_cart->phGrnBatch->item_name])->first();
                                    $sys_qty = $sale_session_cart->issue_quantity;
                                    // $loose_price = $sale_session_cart->phGrnBatch->mrp / $item->unit;
                                    // $total_amt = $loose_price * $sys_qty;
                                    if ($item->unit != 0) {
                                        $loose_price = $sale_session_cart->phGrnBatch->mrp / $item->unit;
                                        $total_amt = $loose_price * $sys_qty;
                                    } else {
                                        // Handle the zero-unit case appropriately
                                        $loose_price = 0;
                                        $total_amt = 0;

                                        // Optionally, log an error or throw an exception
                                        // error_log("Division by zero: item unit is 0 for item ID " . $item->id);
                                    }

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
                                                $cart_discount_amount = (@$total_amt * $schemeDiscount->discount_type_amount) /100;
                                            }
                                            if($schemeDiscount->discount_type=='fixed')
                                            {
                                                $cart_discount_amount = $schemeDiscount->discount_type_amount;
                                            }
                                        }
                                    }
                                    $gstPecent =  $sale_session_cart->phGrnBatch->phItemMaster->igst;
                                    $itemTaxAmt = ($total_amt * $gstPecent)/100;
                                    @$base_amt += $total_amt;
                                    @$tax_amt += $itemTaxAmt;
                                    $cart_order_id = time().$i++;
                                    
                                    
                                    // insert sale in ph_intra_store_issue_to_patient_carts table
                                    $db_sale_cart = new Ph_intra_store_issue_to_patient_cart;
                                    $db_sale_cart->receipt_no = $receipt_no;
                                    $db_sale_cart->order_id = $cart_order_id;
                                    $db_sale_cart->store_id = null;
                                    $db_sale_cart->store_name = null;
                                    $db_sale_cart->ip_id =  $ipid;
                                    $db_sale_cart->uh_id =  $uhid;
                                    $db_sale_cart->item_name = @$item->name;
                                    $db_sale_cart->item_id = @$item->id;
                                    $db_sale_cart->item_type_id = @$item->ph_item_type_id;
                                    $db_sale_cart->item_type_name = @$item->ph_item_type_name;
                                    $db_sale_cart->hsn_code = @$item->hns_code;
                                    $db_sale_cart->ph_schdule_drug_id = @$item->ph_schdule_drug_id;
                                    $db_sale_cart->ph_schdule_drug_name = @$item->ph_schdule_drug_name;
                                    $db_sale_cart->ph_packaging_id = @$item->ph_packaging_id;
                                    $db_sale_cart->ph_packaging_name = @$item->ph_packaging_name;
                                    $db_sale_cart->item_unit = @$item->unit;
                                    $db_sale_cart->item_category = @$item->ph_category_id;
                                    $db_sale_cart->batch_no = $sale_session_cart->phGrnBatch->batch_no;
                                    $db_sale_cart->batch_id = $sale_session_cart->phGrnBatch->id;
                                    $db_sale_cart->exp_date = $sale_session_cart->phGrnBatch->expiry_date;
                                    $db_sale_cart->item_mrp = $sale_session_cart->phGrnBatch->mrp;
                                    $db_sale_cart->item_ptr = $sale_session_cart->phGrnBatch->ptr;
                                    $db_sale_cart->pack_quantity = 0;
                                    $db_sale_cart->loose_quantity = $sys_qty;
                                    $db_sale_cart->item_sgst = $sale_session_cart->phGrnBatch->phItemMaster->sgst;
                                    $db_sale_cart->item_cgst = $sale_session_cart->phGrnBatch->phItemMaster->cgst;
                                    $db_sale_cart->sale_tax_amt = $itemTaxAmt;
                                    $db_sale_cart->discount_type = ($schemeDiscount->discount_type==true) ? $schemeDiscount->discount_type : 'percent';
                                    $db_sale_cart->discount_type_amt = ($schemeDiscount->discount_type_amount==true) ? $schemeDiscount->discount_type_amount : 0;
                                    $db_sale_cart->discount_amount = @$cart_discount_amount;
                                    $db_sale_cart->source = 'pharmacy';
                                    $db_sale_cart->sale_item_amount = @$total_amt;
                                    $db_sale_cart->center_code = Auth()->User()->center_code;
                                    $db_sale_cart->created_by_id = Auth()->User()->id;
                                    $db_sale_cart->created_by_name = Auth()->User()->name;
                                    $db_sale_cart->timestamp = time();
                                    $db_sale_cart->save();   
                                    ##### update cart item
                                    $upCart['status'] = 2;
                                    $upCart['post_status'] = $post_data['submit'];
                                    $upCart['posted_by_id'] = Auth()->User()->id;
                                    $upCart['posted_by_name'] = Auth()->User()->name;
                                    $upCart['posted_at'] = now();
                                    $row = NursingCareIpdPharmacyCart::where(['id'=>$sale_session_cart->id])->update($upCart);    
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
                                $db->store_id = null;
                                $db->store_name = null;
                                $db->ip_id = $ipid;
                                $db->uh_id = $uhid;
                                $db->patient_name = @get_ipd_consultations_by_id($ipid)->first_name.' '.get_ipd_consultations_by_id($ipid)->middle_name.' '.get_ipd_consultations_by_id($ipid)->last_name;
                                $db->patient_addr = @get_ipd_consultations_by_id($ipid)->local_address;
                                $db->doctor_code = @get_ipd_consultations_by_id($ipid)->doctor_id;
                                $db->company_id = @get_ipd_consultations_by_id($ipid)->company_id;
                                $db->company_name = @get_ipd_consultations_by_id($ipid)->company_name;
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
                                $ipd_consultation =  HospitalController::get_ipd_consultation($ipid,$uhid);
                                $ipd_wallet_balance = $ipd_consultation->ipd_pharmacy_wallet_balance;
                                $ipdUp = [
                                    'ipd_pharmacy_discount_percent' => @$schemeDiscount->discount_type_amount,
                                    'ipd_pharmacy_discount_amount' => round(@$total_discount_amount),
                                    'ipd_pharmacy_wallet_balance' => round($ipd_wallet_balance + $after_discount_total_amt),
                                ];
                                $this->hospital_controller::update_ipd_consultation($ipid,$uhid, $ipdUp);
                                ##########  insert data in ipd pharmacy transaction table
                                $ins_txn = [
                                    'receipt_no'    =>  $receipt_no,
                                    'uhid'  => $ipid,
                                    'ipid'  =>  $uhid,
                                    'reason'  => 'Issue to patient medicine by Pharmacy',
                                    'transaction_type' => 'credit',
                                    'credit_amount' => @round($after_discount_total_amt),
                                    'debit_amount'  => 0,
                                    'balance_amt'   => round($ipd_wallet_balance + @$after_discount_total_amt),
                                    'remarks'   => 'Issue to patient medicine by Pharmacy'
                                ];
                                $this->hospital_controller::store_ipd_pharmacy_transaction($ins_txn);
                                $UPNICP['status'] = 2;
                                $UPNICP['post_status'] = $post_data['submit'];
                                $UPNICP['posted_by_id'] = Auth()->User()->id;
                                $UPNICP['posted_by_name'] = Auth()->User()->name;
                                $UPNICP['posted_at'] = now();
                                $row = NursingCareIpdPharmacy::with('ipdConsultation')->where(['status'=>1,'uid'=>$uuid])->update($UPNICP);
                                ##########  delete all session cart data by session id
                                return $response = [
                                    'status' => 200,
                                    'msg'=> 'Issue to Patient Successfully Done.',
                                    'url'=> '/pharmacy/transaction/sale/issue-to-patient/'.$type,
                                ];

                            }   
                            else
                            {
                                return $response = [
                                    'status' => 201,
                                    'msg'=> 'Request not added Yet.',
                                ];
                            }
                            
                        // }
                        
                    }
                }
                else
                {
                    $row = NursingCareIpdPharmacy::with('ipdConsultation')->where(['status'=>0,'uid'=>$uuid])->orderBy('id','DESC')->first();
                    if(empty($row))
                    {
                        return $response = [
                            'status' => 201,
                            'msg'=> 'Invalid request.',
                        ];
                    }
                    $hasMismatchWithoutChild = DB::table('nursing_care_ipd_pharmacy_carts as parent')
                        ->select('parent.id')
                        ->where('parent.nursing_care_ipd_ph_id', $row->id)
                        ->where('parent.source', 'nursing')
                        ->whereNull('parent.parent_id')
                        ->where('parent.session_status', 0)
                        ->whereNotExists(function ($query) {
                            $query->select(DB::raw(1))
                                ->from('nursing_care_ipd_pharmacy_carts as child')
                                ->whereColumn('child.parent_id', 'parent.id')
                                ->whereColumn('child.nursing_care_ipd_ph_id', 'parent.nursing_care_ipd_ph_id');
                        })
                        ->first();

                    if ($hasMismatchWithoutChild) {
                        return [
                            'status' => 201,
                            'msg' => 'Requested quantity and issued quantity do not match, or some items are missing.',
                        ];
                    }
                    $carts = NursingCareIpdPharmacyCart::with('phItemMaster')->where(['nursing_care_ipd_ph_id'=>$row->id,'status'=>1])->get();
                    $get_counter_status = AdminManagePharmacySaleCounterStatus::where(['permission_type'=>'Pharmacy'])->first();
                    if(count($carts)>0)
                    {
                        ##########  get array from grn cart table
                        foreach($carts as $cart)
                        {
                            $quantity = $cart->session_qty;
                            $batch_id = $cart->batch_id;
                            // get item data 
                            $item = Ph_item_master::where(['id'=>$cart->ph_item_master_id])->first();
                            // get batch details
                            $batch = Ph_grn_batches::where(['id'=>$batch_id])->first();
                            
                            @$base_amt += $batch->mrp;
                            @$tax_amt += 0;
                            $cart_order_id = time().$i++;

                            // insert sale cart data
                            $upCart['batch_id'] = $batch_id;
                            $upCart['batch_no'] = $batch->batch_no;
                            $upCart['issue_quantity'] = $quantity;
                            $upCart['ph_issue_by_id'] = Auth()->User()->id;
                            $upCart['ph_issue_by_name'] = Auth()->User()->name;
                            $upCart['ph_issue_date'] = Carbon::now();
                            NursingCareIpdPharmacyCart::where(['id'=>$cart->id])->update($upCart);
                            ########## update batch data
                            $saleLooseQty = $quantity;
                            $salePackQty = $saleLooseQty / @$item->unit;
                            
                            $batchPackQty = $batch->sys_qty;
                            $batchLooseQty = $batch->loose_qty;
                            
                            $currentPackQty = $batchPackQty - $salePackQty;
                            $currentLooseQty = $batchLooseQty - $saleLooseQty;
                            update_global_ph_grn_batches_data($item->id,$batch->id, $batch->batch_no, $currentPackQty, $currentLooseQty);
                        
                            //  get current stock as per date
                            $todayStock = MasterPharmacyController::get_today_stock_as_per_current_date($item->id,$batch->id,$batch->batch_no);
                            
                            if($todayStock)
                            {
                                ##########  update daily pharmacy stock quantity
                                $current_date = date('d-m-Y');
                                $total_amount = $base_price;
                                $ph_daily_stock['sale_quantity'] = $todayStock->sale_quantity + $saleLooseQty;
                                $ph_daily_stock['sale_quantity_total_amount'] = $todayStock->sale_quantity_total_amount + $batch->mrp;
                                $ph_daily_stock['closing_quantity'] = $todayStock->closing_quantity - $saleLooseQty;
                                $ph_daily_stock['closing_quantity_total_amount'] = $todayStock->closing_quantity_total_amount - $batch->mrp;
                                DB::table('ph_daily_stocks')->where(['item_id'=>$item->id,'batch_id'=>$batch->id,'batch_no'=>$batch->batch_no,'current_date'=>$current_date])->update($ph_daily_stock);
                            }
                            ########## variable for batch transactions & department wise stock
                            $today_date = date('d-m-Y');
                            $transaction_type = 'pharmacy issue to pateint';
                            $transaction_id = $row->order_no;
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
                            $item_row = get_ph_grn_purchase_carts($batch_no,$item_id,$item_name,$exp_date);
                            $debit_qty = $quantity;
                            $balance_qty = $currentLooseQty;
                            $item_tax = 0;
                            $discount_percent = @$item_row->discount_percent;
                            $discount_amount = @$item_row->discount_amount;
                            ########## store data in ph batch transaction
                            $checkStockTrxn = store_batch_transactions($transaction_type,$transaction_id,$batch_id,$batch_no,$item_id,$item_name,$item_unit,$category,$ptr,$mrp,$exp_date,$add_date,$add_time,$credit_qty,$debit_qty,$balance_qty);
                            ########## check department wise stock today availabe or not
                            $dep_stock_row = Ph_department_wise_stock::where(['item_id'=>$batch->item_id,'batch_no'=>$batch->batch_no,'add_date'=>$today_date])->exists();
                            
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
                    $ncipUp['ph_issue_by_id'] = Auth()->User()->id;
                    $ncipUp['ph_issue_by_name'] = Auth()->User()->name;
                    $ncipUp['ph_issue_date'] = Carbon::now();
                    $ncipUp['status'] = 1;
                    NursingCareIpdPharmacy::with('ipdConsultations')->where(['status'=>0,'uid'=>$uuid])->update($ncipUp);
                    // *** ADD THIS: Fire notification after successful update ***
                    // $updatedRecord = NursingCareIpdPharmacy::with(['ipdConsultation.patient', 'ipdConsultation.subWard'])
                    //     ->where(['uid' => $uuid, 'status' => 1])
                    //     ->first();
                    
                    // if ($updatedRecord) {
                    //     \App\Services\Pharmacy\PharmacyNotificationService::handleItemIssued($updatedRecord, [
                    //         'issued_by_name' => Auth()->User()->name,
                    //         'issued_date' => Carbon::now(),
                    //         'issued_by_id' => Auth()->User()->id,
                    //     ]);
                    // }
                    // return redirect('pharmacy/transaction/sale/issue-to-patient/'.$type)->with('success',"Item Issued Successfully.");
                    return $response = [
                        'status' => 200,
                        'msg'=> 'Issue to Patient Successfully Done.',
                        'other_url'=> '/pharmacy/transaction/sale/'.$uuid.'/ph-issue-to-nursing-sticker',
                        'url'=> '/pharmacy/transaction/sale/issue-to-patient/'.$type,
                    ];
                }
            });
            if($transaction_qry['status']==200)
            {
                return redirect($transaction_qry['url'])->with(['success'=>$transaction_qry['msg'],'other_url'=>$transaction_qry['other_url']]);
            }
            else
            {
                return redirect()->back()->with('error',$transaction_qry['msg']);
            }
        }

    }
    function ph_issue_to_nursing_sticker(Request $request,$uuid)
    {
        $page_data = get_current_page_data();
        $rows = NursingCareIpdPharmacy::with([
            'NursingCareIpdPharmacyCart' => function($query) {
                $query->where('status', 1);
            },
            'ipdConsultation'
        ])
        ->where('uid', $uuid)
        ->orderBy('id', 'DESC')
        ->first();
        return view('pharmacy/ph_issue_to_nursing_sticker',['page_data'=>$page_data,'rows'=>$rows]);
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
}
?>
