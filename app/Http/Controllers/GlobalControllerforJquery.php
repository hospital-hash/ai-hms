<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Session;
use Carbon\Carbon;

error_reporting(0);
class GlobalControllerforJquery extends Controller
{
    function get_item_by_item_name(Request $request)
    {
        $output = '';
        $data = $request->all();
        if(@$data['itemFor']=='nursing_care')
        {
            // $items = DB::table('ph_grn_batches as pgb')->select('pim.id','pim.name','pim.unit','pim.ph_category_id','pim.item_code')->leftJoin('ph_item_masters as pim','pgb.item_id','=','pim.id')->where('pim.name','LIKE','%'.$data['item_name'].'%')->groupBy('pgb.item_id')->where('loose_qty','>',0)->limit(20)->get();
            $currentYearMonth = Carbon::now()->format('Y-m');
            $items = DB::table('ph_grn_batches as pgb')
                ->select('pim.id','pim.name','pim.unit','pim.ph_category_id','pim.item_code','ph_generic_name')
                ->leftJoin('ph_item_masters as pim','pgb.item_id','=','pim.id')
                ->where('pim.name', 'LIKE', '%'.$data['item_name'].'%')
                ->where('loose_qty', '>', 0)
                ->whereRaw("pgb.expiry_date >= ?", [$currentYearMonth])
                ->groupBy('pgb.item_id')
                ->limit(20)
                ->get();
        }
        else
        {
            $items = DB::table('ph_item_masters')->select('id','name','unit','ph_category_id','item_code','ph_generic_name')->where('name','LIKE','%'.$data['item_name'].'%')->limit(20)->get();
        }
       
        $output .= '
            <table class="table table-striped table-hover full-width" style="height: 200px; display: inline-block;  overflow: auto;">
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
                    <td>';
            if(@$data['itemFor']=='item_master')
            {
                $updateUrl = url('pharmacy/update-item-master/'.$item->item_code);
                $output .= '
                        <a href="'.$updateUrl.'">'.@$item->name.'</a>';
            }
            if(@$data['itemFor']=='nursing_care')
            {
                $output .= '
                        <a href="javascript:void(0)" class="get_item_row" 
                        data-item_id="'.@$item->id.'" 
                        data-itemFor="'.@$data['itemFor'].'" 
                        data-item_name="'.@$item->name.'"
                        data-generic_name="'.@$item->ph_generic_name.'"
                        data-item_unit="'.@$item->unit.'"
                        data-item_category="'.@get_ph_category_masters_by_id($item->ph_category_id)->name.'"
                        >'.@$item->name.'</a>';
            }
            if(@$data['itemFor']=='pharmacy_issue')
            {
                $output .= '
                        <a href="javascript:void(0)" class="select_item" 
                        data-item_id="'.@$item->id.'" 
                        data-itemFor="'.@$data['itemFor'].'" 
                        data-cart-id="'.@$data['dataCartId'].'" 
                        data-item_name="'.@$item->name.'"
                        data-generic_name="'.@$item->ph_generic_name.'"
                        data-item_unit="'.@$item->unit.'"
                        data-item_category="'.@get_ph_category_masters_by_id($item->ph_category_id)->name.'"
                        >'.@$item->name.'</a>';
            }
            else
            {
            $output .= '
                        <a href="javascript:void(0)" class="get_item_row" 
                        data-item_id="'.@$item->id.'" 
                        data-itemFor="'.@$data['itemFor'].'" 
                        data-item_name="'.@$item->name.'"
                        data-item_unit="'.@$item->unit.'"
                        data-item_category="'.@get_ph_category_masters_by_id($item->ph_category_id)->name.'"
                        >'.@$item->name.'</a>';
            }
            $output .= '
                    </td>
                    <td>'.@$item->unit.'</td>
                </tr>';
            }
            $output .= '
            </tbody>
        </table>';
        echo $output;
        
    }
    function get_sale_item_by_item_name(Request $request)
    {
        $output = '';
        $data = $request->all();
        // $items = DB::table('ph_grn_batches')->where('status',1)->where('item_name','LIKE','%'.$data['sale_item_name'].'%')->groupBy('item_name')->limit(500)->get();
        $items = DB::table('ph_item_masters')->select('id','ph_item_type_name','name','id','company_name','unit','ph_generic_name','ph_category_id','ph_category_name')->where('status',1)->where('name','LIKE','%'.$data['sale_item_name'].'%')->orWhere('ph_generic_name','LIKE','%'.$data['sale_item_name'].'%')->limit(100)->get();
        $output .= '
            <table class="table table-striped table-hover full-width" 
            id="example4" style="height: 200px; display: inline-block;  overflow: auto;">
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
                    <td><a href="javascript:void(0)" class="get_item_row" 
                    data-item_id="'.$item->id.'" 
                    data-item_name="'.$item->name.'"
                    data-item_unit="'.$item->unit.'"
                    data-item_category="'.$item->ph_category_id.'"
                    >'.$item->name.'</a></td>
                    <td>'.$item->unit.'</td>
                </tr>';
            }
            $output .= '
            </tbody>
        </table>';
        echo $output;
        
    }
    function get_batch_by_item(Request $request)
    {
        // echo 'hello'; die();
        $output = '';
        $data = $request->all();
        $items = DB::table('ph_grn_batches')->where(['item_id'=>$data['item_id'],'item_name'=>$data['item_name']])->get();
        $output .= '
            <table class="table table-striped table-hover full-width"
            id="example4" style="height: 200px; display: inline-block;  overflow: auto;">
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
                    <td><a href="javascript:void(0)" id="get_item_row_for_sale" class="get_item_row" 
                    data-item_id="'.$item->id.'" 
                    data-item_name="'.$item->name.'"
                    data-item_unit="'.$item->unit.'"
                    data-item_category="'.$item->ph_category_id.'"
                    >'.$item->name.'</a></td>
                    <td>'.$item->unit.'</td>
                </tr>';
            }
            $output .= '
            </tbody>
        </table>';
        echo $output;
        
    }
    // function show_grn_session_cart(Request $request)
    // {
    //     $output = '';
    //     $grn_session_cart = $request->session()->get('grn_session_cart');
    //     $get_grn_session_carts = DB::table('ph_grn_purchase_session_carts')->where(['cart_session_id'=>$grn_session_cart])->orderBy('id','DESC')->get();
    //     if(count($get_grn_session_carts)>0)
    //     {
    //         $output .= '
    //             <table class="table table-striped table-hover full-width"
    //             id="example4">
    //             <thead>
    //                 <tr class="theade_tr_style">
    //                     <th> Sr No	 </th>
    //                     <th> Item </th>
    //                     <th> Unit </th>
    //                     <th> Category </th>
    //                     <th> Batch </th>
    //                     <th nowrap> Exp Date </th>
    //                     <th>MRP </th>
    //                     <th nowrap> Sale Rs </th>
    //                     <th nowrap> Grn Qty </th>
    //                     <th nowrap> Fr Qty </th>
    //                     <th> PTR </th>
    //                     <th> Dis% </th>
    //                     <th> Dis(Rs) </th>
    //                     <th> SGST</th>
    //                     <th> CGST </th>
    //                     <th> IGST </th>
    //                     <th> BASE </th>
    //                     <th> Tax Amt </th>
    //                     <th> Amt </th>
    //                     <th> Action </th>
    //                 </tr>
    //             </thead>
    //             <tbody>';
    //             $i=1;
    //             $total_base = 0;
    //             $total_tax = 0;
    //             $total_amt = 0;
    //             foreach($get_grn_session_carts as $get_grn_session_cart){
    //                 $total_base += $get_grn_session_cart->item_base;
    //                 $total_tax += $get_grn_session_cart->item_tax_amt;
    //                 $total_amt += $get_grn_session_cart->item_amount;
    //             $output .= '
    //                 <tr class="odd gradeX">
    //                     <td>'.$i++.'</td>
    //                     <td>'.$get_grn_session_cart->item_name.'</td>
    //                     <td>'.$get_grn_session_cart->item_unit.'</td>
    //                     <td>'.$get_grn_session_cart->item_category.'</td>
    //                     <td>'.$get_grn_session_cart->batch_no.'</td>
    //                     <td>'.$get_grn_session_cart->exp_date.'</td>
    //                     <td>'.$get_grn_session_cart->item_mrp.'</td>
    //                     <td>'.$get_grn_session_cart->item_sale_rs.'</td>
    //                     <td>'.$get_grn_session_cart->item_grn_qty.'</td>
    //                     <td>'.$get_grn_session_cart->item_fr_qty.'</td>
    //                     <td>'.round($get_grn_session_cart->item_ptr,2).'</td>
    //                     <td>'.$get_grn_session_cart->discount_percent.'</td>
    //                     <td>'.round($get_grn_session_cart->discount_amount, 2).'</td>
    //                     <td>'.$get_grn_session_cart->item_sgst.'</td>
    //                     <td>'.$get_grn_session_cart->item_cgst.'</td>
    //                     <td>'.$get_grn_session_cart->item_igst.'</td>
    //                     <td>'.round($get_grn_session_cart->item_base, 2).'</td>
    //                     <td>'.round($get_grn_session_cart->item_tax_amt, 2).'</td>
    //                     <td>'.round($get_grn_session_cart->item_amount, 2).'</td>
    //                     <td><a href="javascript:void(0)" class="btn btn-danger btn-xs remove_grn_session_cart" data-cartid="'.$get_grn_session_cart->id.'"><i class="fa fa-trash"></i></a></td>
    //                 </tr>';
    //             }
    //             $whole = intval($total_amt);
    //             $get_decimal = $total_amt - $whole;
    //             $output .= '
    //                 <tr>
    //                     <td colspan="17">
                        
    //                     </td>
    //                     <td colspan="2">Base Amount</td>
    //                     <td><input type="text" readonly class="form-control" value="'.round($total_base,2).'" style="width:150px" name="base_price" >
    //                     </td>
    //                 </tr>
    //                 <tr>
    //                     <td colspan="17"></td>
    //                     <td colspan="2">Tax Amount</td>
    //                     <td><input type="text" readonly class="form-control" value="'.round($total_tax,2).'" style="width:150px" name="tax_amount"></td>
    //                 </tr>
    //                 <tr>
    //                     <td colspan="17"></td>
    //                     <td colspan="2">Net Amount</td>
    //                     <td><input type="text" readonly class="form-control payable_amt" value="'.round($total_amt,2).'" style="width:150px" name="payable_amount"></td>
    //                 </tr>
    //                 <tr>
    //                     <td colspan="12"></td>
    //                     <td colspan="2">Remarks.</td>
    //                     <td colspan="3"><input type="text"  class="form-control" value="" style="width:300px" name="remarks"></td>
    //                     <td colspan="2">After Bill Dis Amt.</td>
    //                     <td><input type="text"  class="form-control after_bill_discount" value="" required style="width:150px" name="paid_amount"></td>
    //                 </tr>
    //                 <tr>
    //                     <td colspan="17"></td>
    //                     <td colspan="2">Other Amt.</td>
    //                     <td><input type="text"  class="form-control" value="0.00" required style="width:150px" name="other_amount"></td>
    //                 </tr>
                    
    //                 <tr>
    //                     <td colspan="17">
    //                         <div class="form-group row">
    //                             <label class="col-lg-2 col-md-2 control-label">Payment Mode </label>
    //                             <div class="col-lg-3 col-md-3">
    //                                 <input type="radio" name="payment_mode" class="cash_mode" value="Cash" id="Cash" required="required">  <label for="Cash">Cash </label>&nbsp;&nbsp;&nbsp;
    //                                 <input type="radio" name="payment_mode" class="cheque_mode" value="Cheque" id="Cheque" required="required">  <label for="Cheque">Cheque</label> &nbsp;&nbsp;&nbsp;
    //                                 <input type="radio" name="payment_mode" class="online_mode" value="Online" id="Online" required="required"> <label for="Online">Online</label> &nbsp;&nbsp;&nbsp;
    //                             </div>
    //                         </div>
    //                         <div class="form-group row payment_mode_cheque">
    //                             <label class="col-lg-1 col-md-1 control-label">Bank Name</label>
    //                             <div class="col-lg-3 col-md-3">
    //                                 <select class="form-control bank_id" id="bank_id" name="bank_id"  readonly>
    //                                     <option value="">~~ Select Bank ~~</option>';
                        
    //                                         $banks = DB::table('bank_masters')->where('status',1)->get();
    //                                         foreach($banks as $bank){
    //                 $output .= '
    //                                     <option value='.$bank->id.'>'.$bank->name.'</option>';
    //                                     }
    //                 $output .= '     </select>
    //                             </div>
    //                             <label class="col-lg-1 col-md-1 control-label">Cheque Date </label>
    //                             <div class="col-lg-3 col-md-3">
    //                                 <input type="date" class="form-control" name="cheque_date" id="cheque_date">
    //                             </div>
    //                             <label class="col-lg-1 col-md-1 control-label">Check Number  </label>
    //                             <div class="col-lg-3 col-md-3">
    //                                 <input type="text" class="form-control" name="check_number" id="check_number">
    //                             </div>
    //                         </div>
    //                         <div class="form-group row payment_mode_online">
    //                             <label class="col-lg-1 col-md-1 control-label">Payment Type</label>
    //                             <div class="col-lg-2 col-md-2">
    //                                 <select class="form-control online_payment_type_id" id="online_payment_type_id" name="online_payment_type_id"  readonly>
    //                                     <option value="">~~ Select Type ~~</option>';
                                        
    //                                         $payment_types = DB::table('payment_types')->where('status',1)->get();
    //                                         foreach($payment_types as $payment_type){
                                        
    //                 $output .= '     <option value='.$payment_type->id.' >'.$payment_type->name.'</option>';
    //                                 }
    //                 $output .= '</select>
    //                             </div>
    //                             <label class="col-lg-1 col-md-1 control-label">Card_number </label>
    //                             <div class="col-lg-2 col-md-2">
    //                                 <input type="text" class="form-control" name="online_card_number" id="online_card_number">
    //                             </div>
    //                             <label class="col-lg-1 col-md-1 control-label">Bank Name</label>
    //                             <div class="col-lg-2 col-md-2">
    //                                 <select class="form-control online_bank_id" id="online_bank_id" name="online_bank_id"  readonly>
    //                                     <option value="">~~ Select Bank ~~</option>';
    //                                         $banks = DB::table('bank_masters')->where('status',1)->get();
    //                                         foreach($banks as $bank){
    //                 $output .= '   <option value='.$bank->id.' >'.$bank->name.'</option>';
    //                                     }
    //                 $output .= '</select>
    //                             </div>
    //                             <label class="col-lg-1 col-md-1 control-label">Reference No  </label>
    //                             <div class="col-lg-2 col-md-2">
    //                                 <input type="text" class="form-control" name="online_reference_no" id="online_reference_no">
    //                             </div>
    //                         </div>
    //                     </td>
    //                     <td colspan="2">Round of.</td>
    //                     <td><input type="text" readonly class="form-control" value="'.round($get_decimal, 2).'" style="width:150px" name="round_of"></td>
    //                 </tr>
    //                 <tr>
    //                     <td colspan="17"></td>
    //                     <td colspan="2">Total Amount</td>
    //                     <td><input type="text" readonly class="form-control total_amount" value="'.round($total_amt).'" style="width:150px" name="total_amount"></td>
    //                     <input type="hidden" id="grn_total_amt" value="'.round($total_amt).'">
    //                 </tr>'
    //                 ;
    //             $output .= '
    //             </tbody>
    //         </table>';
    //         echo $output;
    //     }
    // }
    ##########  function for opd services
    function get_service_master_by_name(Request $request)
    {
        $output = '';
        $data = $request->all();
        $items = DB::table('service_masters')->select('id','service_name','service_head_id')->where('service_name','LIKE','%'.$data['service_name'].'%')->limit(10)->where(['status'=>1])->limit(50)->get();
        if($data['type']=='OPD')
        {
            if (!empty($items) && count($items) > 0) {
                $output .= '<ul style="list-style-type: none; height:150px; overflow-y: scroll;">';
            
                foreach ($items as $item) {
                    $output .= '
                        <li>
                            <a href="javascript:void(0)" 
                               id="get_soc_services_by_service_master_id" 
                               class="get_soc_services_by_service_master_id" 
                               data-service_id="' . htmlspecialchars($item->id) . '" 
                               data-service_name="' . htmlspecialchars($item->service_name) . '"
                               data-service_head_id="' . htmlspecialchars($item->service_head_id) . '"
                               data-opid="' . htmlspecialchars($data['conslt_id']) . '"
                               data-uhid="' . htmlspecialchars($data['uhid']) . '"
                               data-type="' . htmlspecialchars($data['type']) . '">
                               ' . htmlspecialchars($item->service_name) . '
                            </a>
                        </li>';
                }
            
                $output .= '</ul>';
            } else {
                $output .= '<ul style="list-style-type: none; height:20px;">
                                <li>No Data Found</li>
                            </ul>';
            }
            
        }
        if($data['type']=='IPD' || $data['type']=='UHID')
        {
            if (!empty($items) && count($items) > 0) {
                $output .= '<ul style="list-style-type: none; height:150px; overflow-y: scroll;">';
            foreach($items as $item){
            $output .= '
                    <li>
                        <a href="javascript:void(0)" id="get_ipd_service_details" class="get_ipd_service_details" 
                        data-service_id="'.$item->id.'" 
                        data-service_name="'.$item->service_name.'"
                        data-service_head_id="'.$item->service_head_id.'"
                        data-ipid="'.$data['conslt_id'].'"
                        data-uhid="'.$data['uhid'].'"
                        data-type="'.$data['type'].'"
                        data-sub_ward_id="'.$data['ward'].'"
                    >'.$item->service_name.'</a>
                    </li>';
            }
            $output .= '    </ul>';
            } else {
                $output .= '<ul style="list-style-type: none; height:20px;">
                                <li>No Data Found</li>
                            </ul>';
            }
        }
        
        
        
        echo $output;
    }
    function get_opd_service_chages(Request $request)
    {
        $data = $request->all();
        print_r($data);
        $result = DB::table('soc_services')->where(['company_id'=>$data['company_id'],'billing_head_id'=>$data['billing_head_id'],'service_head_id'=>$data['service_head_id'],'service_master_id'=>$data['service_id'],'ward_id'=>14])->first();
        
        // if($result)
        // {
        //     $response = [
        //         'status'=>200,
        //         'data'=>$result,
        //         'service_charge'=>$result->soc_charge,
        //         'msg'=>'Valid data'
        //     ];
        // }
        // else
        // {
        //     $response = [
        //         'status'=>404,
        //         'data'=>'',
        //         'msg'=>'Invalid Valid data'
        //     ];
        // }
        // return json_encode($response);
    }
    ########## function for item master
}
?>
<!-- <script src="{{url('')}}/assets/bundles/jquery/jquery.min.js"></script> -->
<script  src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    
    $(document).ready(function(){
        ////////// payment model for all section
        $('.payment_mode_cheque').hide();
        $('.payment_mode_online').hide();
        $('.cheque_mode').click(function(){
            $('.payment_mode_cheque').show();
            $('.payment_mode_online').hide();
        })
        $('.online_mode').click(function(){
            $('.payment_mode_cheque').hide();
            $('.payment_mode_online').show();
        })
        $('.cash_mode').click(function(){
            $('.payment_mode_cheque').hide();
            $('.payment_mode_online').hide();
        })
        /////////////////////////////////////////////////////////
        $('.get_item_row').click(function(){
            $item_id = $(this).attr('data-item_id');
            $item_name = $(this).attr('data-item_name');
            var item_unit = $(this).attr('data-item_unit');
            var item_category = $(this).attr('data-item_category');
            var itemFor = $(this).attr('data-itemFor');
            $('.item_id').val($item_id);
            $('.item_name').val($item_name);
            $('.sale_item_name').val($item_name);
            $('.item_unit').val(item_unit);
            $('.item_category').val(item_category);
            $('.show_items').hide();
            $('.show_items_name').hide();
            if(itemFor=='nursing_care')
            {
                var generic_name = $(this).attr('data-generic_name');
                $('.generic_name').val(generic_name);
                // do nothing
            }
            else
            {
                get_batch_by_item($item_id,$item_name,itemFor);
            }
            
        })
        function get_batch_by_item($item_id,$item_name,itemFor='')
        {
            $.ajax({
                url:'/pharmacy/get_batch_by_item',
                method:'get',
                data: {
                    item_id: $item_id,
                    item_name: $item_name,
                    itemFor:itemFor
                },
                success:function(get_batch_by_item_response)
                {
                    // alert(get_batch_by_item_response);
                    // consloe.log(get_batch_by_item_response);
                    $('.show_items').show();
                    $('.show_items').html(get_batch_by_item_response);
                    // console.log(remove_grn_session_cart_response);
                    // var remove_grn_session_cart_response_decode = jQuery.parseJSON(remove_grn_session_cart_response);
                    // $('.show_cart_item').load('direct-grn-purchase');
                    // alert(remove_grn_session_cart_response_decode.msg);    
                }
            });
        }
        ///////////////////////////////////////////////////////////
        $('.remove_grn_session_cart').click(function(){
            $cart_id = $(this).attr('data-cartid');
            remove_grn_session_cart($cart_id);
        });
        function remove_grn_session_cart($cart_id)
        {
            $.ajax({
                url:'/pharmacy/remove_grn_session_cart',
                method:'get',
                // data: {
                //     member_code: $member_code,
                // },
                data:{cart_id: $cart_id},
                success:function(remove_grn_session_cart_response)
                {
                    console.log(remove_grn_session_cart_response);
                    var remove_grn_session_cart_response_decode = jQuery.parseJSON(remove_grn_session_cart_response);
                    $('.show_cart_item').load('direct-grn-purchase');
                    alert(remove_grn_session_cart_response_decode.msg);    
                }
            });
        }
        $('.after_bill_discount').change(function(){
            var after_bill_amt = $(this).val();
            var payable_amt = $('.payable_amt').val();
            var grn_total_amt = $('#grn_total_amt').val();
            console.log(grn_total_amt);
            // alert(total_amt);
            $('.total_amount').val(grn_total_amt - after_bill_amt);
        })
        //////////////////////////////////////////////////
        ////////// script for opd services
            /// get opd service charge
        $('.get_soc_services_by_service_master_id').click('change', function(){
        $service_master_id = $(this).attr("data-service_id");
        $service_head_id = $(this).attr("data-service_head_id");
        $service_master_name = $(this).attr("data-service_name");
        $opid = $(this).attr('data-opid');
        $uhid = $(this).attr('data-uhid');
        // alert($service_head_id + ' - '+ $service_master_id+ ' - '+ $service_master_name+' - '+$opid+' - '+$uhid);
        $('.service_id').val($service_master_id);
        $('.service_name').val($service_master_name);
        get_opd_service_chages_by_service_master_id($service_master_id, $service_head_id, $service_master_name, $opid, $uhid);
        });
        function get_opd_service_chages_by_service_master_id($service_master_id, $service_head_id, $service_master_name, $opid, $uhid)
        {
            $.ajax({
                url: '/opd/get_opd_service_chages_by_service_master_id',
                type: "get",
                data: {
                    service_master_id :$service_master_id,
                    service_head_id :$service_head_id,
                    service_master_name: $service_master_name,
                    opid : $opid,
                    uhid : $uhid
                },
                cache: false,
                success: function(get_opd_service_chages_by_service_id_response){
                    var json_decode_soc_service = JSON.parse(get_opd_service_chages_by_service_id_response);
                    $(".billing_head_name").val(json_decode_soc_service.data.billing_head_name);
                    $(".billing_head_id").val(json_decode_soc_service.data.billing_head_id);
                    $(".service_head_name").val(json_decode_soc_service.data.service_head_name);
                    $(".service_head_id").val(json_decode_soc_service.data.service_head_id);
                    $(".opd_service_charge").val(json_decode_soc_service.data.soc_service_charge);
                    $(".net_opd_service_charge").val(json_decode_soc_service.data.net_soc_charge);
                    $('.show_opd_services').hide();
                    $('.show_services').hide();
                    console.log(get_opd_service_chages_by_service_id_response);
                }
            });
        }
        //////////////////////////////////////////////////
        //////  script for get ipd service detals ////////
        //////////////////////////////////////////////////
        //////  script for get ipd service detals ////////
        $('.get_ipd_service_details').click('change', function(){
        $service_master_id = $(this).attr("data-service_id");
        $service_head_id = $(this).attr("data-service_head_id");
        $service_master_name = $(this).attr("data-service_name");
        $ipid = $(this).attr('data-ipid');
        $uhid = $(this).attr('data-uhid');
        $type = $(this).attr('data-type');
        $sub_ward_id = $(this).attr('data-sub_ward_id');
        $('.service_id').val($service_master_id);
        $('.service_name').val($service_master_name);
        get_ipd_service_details($service_master_id, $service_head_id, $service_master_name, $ipid,$sub_ward_id,$uhid,$type);
        });
        function get_ipd_service_details($service_master_id, $service_head_id, $service_master_name, $ipid,$sub_ward_id,$uhid,$type)
        {
            $.ajax({
                url: '/ipd/get_ipd_service_details',
                type: "get",
                data: {
                    service_master_id :$service_master_id,
                    service_head_id :$service_head_id,
                    service_master_name: $service_master_name,
                    ipid : $ipid,
                    sub_ward_id: $sub_ward_id,
                    uhid:$uhid,
                    type:$type,
                },
                cache: false,
                success: function(return_response){
                    console.log(return_response);
                    var decode_return_response = JSON.parse(return_response);
                    $(".billing_head_name").val(decode_return_response.data.billing_head_name);
                    $(".billing_head_id").val(decode_return_response.data.billing_head_id);
                    $(".service_head_name").val(decode_return_response.data.service_head_name);
                    $(".service_head_id").val(decode_return_response.data.service_head_id);
                    $(".ipd_service_charge").val(decode_return_response.data.soc_service_charge);
                    $(".net_ipd_service_charge").val(decode_return_response.data.net_soc_charge);
                    $('.show_services').hide();
                }
            });
        }
    
    });
</script>
