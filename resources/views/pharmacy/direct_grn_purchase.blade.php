@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
           
        </div>
        @include('return_response_msessage')
        @if (session()->has('other_url'))
            <script>
                window.open("{{ session('other_url') }}", "_blank");
            </script>
        @endif
        <?php error_reporting(0); if(!@$id){?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="row table-padding">
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="btn-group">
                                    <div class="btn_title" style="font-size:15px;"><?php echo @$page_data['page_title'];?> List</div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="btn-group pull-right">
                                    
                                    <a href="{{url('pharmacy/item-master')}}" id="addRow"
                                        class="btn btn-info btn-circle" target="blank" data-add_data="Add Item" >
                                        Add Item <i class="fa fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="table-scrollable">
                            <?php if($session_cart_id){?>
                            <form method="post" action="{{url('pharmacy/transaction/purchase/update-pharmacy-grn-session-cart-item/'.$session_cart_id)}}" id="save_grn_purchase_cart" class="submit_form">
                            <?php }else{?>
                            <form method="post" action="{{url('pharmacy/store_grn_purchase_cart')}}" class="submit_form" id="store_grn_purchase_cart">
                            <?php }?>
                            
                                @csrf
                                <table class="table table-striped table-hover full-width"
                                    id="example4">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th nowrap> Item </th>
                                            <th nowrap> Unit </th>
                                            <!-- <th nowrap> Category </th> -->
                                            <th nowrap> Batch </th>
                                            <th nowrap> Exp Date </th>
                                            <th nowrap >MRP </th>
                                            <th nowrap> Sale Rs </th>
                                            <th nowrap> Grn Qty </th>
                                            <th nowrap> Fr Qty </th>
                                            <th nowrap> PTR </th>
                                            <th nowrap> Dis% </th>
                                            <th nowrap> Dis(Rs) </th>
                                            <th nowrap> SGST</th>
                                            <th nowrap> CGST </th>
                                            <th nowrap> IGST </th>
                                            <th nowrap> BASE </th>
                                            <th nowrap> Tax Amt </th>
                                            <th nowrap> Amt </th>
                                            <th nowrap>  </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="odd gradeX">
                                            <td>
                                                <input type="text" name="item_name" autocomplete="off" autofill="off" id="item_name" value="{{$qry->item_name}}" class=" form-control pharmacy_purchase_sale_input item_name" required style="width:200px;" data-itemFor="purchase">
                                                <input type="hidden" name="item_id" id="item_id" class=" form-control pharmacy_purchase_sale_input item_id" value="{{$qry->item_id}}">
                                            </td>
                                            <td>
                                                <input type="text" name="item_unit" value="{{$qry->item_unit}}" id="item_unit" class="form-control  pharmacy_purchase_sale_input item_unit" readonly required style="width:35px">
                                            </td>
                                            <!-- <td>
                                                <input type="text" name="item_category" value="{{$qry->item_category}}" id="item_category" class="form-control pharmacy_purchase_sale_input item_category" readonly style="width: 75px;">
                                            </td> -->
                                            <td>
                                                <input type="text" name="batch_no" value="{{$qry->batch_no}}" id="batch_no" class="form-control pharmacy_purchase_sale_input batch_no" required style="width: 150px;">
                                            </td>
                                            <td>
                                                <input type="month" name="exp_date" id="exp_date" value="{{$qry->exp_date}}" min="{{date('Y-m',time())}}" class="form-control pharmacy_purchase_sale_input exp_date remove_all_characters" required style="width: 200px;">
                                            </td>
                                            <td>
                                                <input type="text" name="item_mrp" id="item_mrp" value="{{$qry->item_mrp}}" class="form-control pharmacy_purchase_sale_input item_mrp allow_only_number_with_two_decimal_point"  required style="width: 70px;">
                                            </td>
                                            <td>
                                                <input type="text" name="item_sale_rs" id="item_sale_rs" value="{{$qry->item_sale_rs}}" class="form-control pharmacy_purchase_sale_input item_sale_rs allow_only_number_with_two_decimal_point" readonly style="width: 70px;">
                                            </td>
                                            <td>
                                                <input type="text" name="item_grn_qty" id="item_grn_qty" value="{{$qry->item_grn_qty}}" class="form-control pharmacy_purchase_sale_input item_grn_qty allow_only_mobile_number" required style="width: 70px;">
                                            </td>
                                            <td>
                                                <input type="text" name="item_fr_qty" id="item_fr_qty" value="{{$qry->item_fr_qty}}" class="form-control pharmacy_purchase_sale_input item_fr_qty allow_only_mobile_number">
                                            </td>
                                            <td>
                                                <input type="text" name="item_ptr" id="item_ptr" value="{{$qry->item_ptr}}" class="form-control pharmacy_purchase_sale_input item_ptr allow_only_number_with_two_decimal_point" required style="width: 70px;">
                                            </td>
                                            <td>
                                                <input type="text" name="discount_percent" value="{{$qry->discount_percent}}"id="discount_percent" class="form-control pharmacy_purchase_sale_input discount_percent allow_only_number_with_two_decimal_point" style="width: 70px;">
                                            </td>
                                            <td>
                                                <input type="text" name="discount_amount" value="{{$qry->discount_amount}}" id="discount_amount" class="form-control pharmacy_purchase_sale_input discount_amount allow_only_number_with_two_decimal_point" style="width: 70px;" ></td>
                                            
                                            <td>
                                                <input type="text" name="item_sgst" id="item_sgst" value="{{$qry->item_sgst}}" class="form-control pharmacy_purchase_sale_input item_sgst"  readonly style="width: 70px;">
                                            </td>
                                            <td>
                                                <input type="text" name="item_cgst" id="item_cgst" value="{{$qry->item_cgst}}" class="form-control pharmacy_purchase_sale_input item_cgst"  readonly style="width: 70px;">
                                            </td>
                                            <td>
                                                <input type="text" name="item_igst" id="item_igst" value="{{$qry->item_igst}}" class="form-control pharmacy_purchase_sale_input item_igst"  readonly style="width: 70px;">
                                            </td>
                                            <td>
                                                <input type="text" name="item_base" value="{{$qry->item_base}}" id="item_base" class="form-control pharmacy_purchase_sale_input item_base"  readonly style="width: 70px;">
                                            </td>
                                            <td>
                                                <input type="text" name="item_tax_amt" value="{{$qry->item_tax_amt}}" id="item_tax_amt" class="form-control pharmacy_purchase_sale_input item_tax_amt"  readonly style="width: 70px;">
                                            </td>
                                            <td>
                                                <input type="text" name="item_amount" value="{{$qry->item_amount}}" id="item_amount" class="form-control pharmacy_purchase_sale_input item_amount"  readonly style="width: 70px;">
                                            </td>
                                            <td nowrap>
                                                <input type="submit" name="add_btn" id="add_btn" class="btn btn-info m-r-20" value="<?php if($session_cart_id){ echo 'Update';}else{ echo 'Add';}?>">
                                                
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="col-md-4 show_items">

                                </div>
                            </form>
                        </div>
                    
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url('pharmacy/save_grn_purchase_cart')}}" id="save_grn_purchase_cart" class="submit_form">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Voucher Type <span class="required_asterisk">*</span></label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="voucher_type" readonly required>
                                                <option value="purchase_voucher">Purchase Voucher</option>
                                                
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">GRN No  <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="grn_no" readonly="readonly" id="grn_no" required="required" value="<?php echo get_last_row_increment_number('DCGR', 'ph_grn_purchases'); ?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Entry Date  <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="add_date" readonly="readonly" id="add_date" required="required" value="<?php echo date('d-m-Y',time());; ?>">
                                        </div>
                                        
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Payment Mode  <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="payment_mode" readonly value="credit">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Select Vendor  <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="vendor_id" required>
                                                <option value="">~~ Select Vendor ~~</option>
                                                <?php 
                                                $vendors = DB::table('ph_vendor_masters')->where('status',1)->get();
                                                foreach($vendors as $vendor){
                                                ?>
                                                <option value="{{@$vendor->id}}" >{{$vendor->name}}</option>
                                                <?php }?>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Invoice No. <span class="required_asterisk">*</span></label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="invoice_number" id="hsn_code" required="required" >
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Invoice Date. <span class="required_asterisk">*</span></label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control mdl-textfield__input" name="invoice_date" id="date" required="required" value="<?php echo date('d-m-Y',time());?>" >
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Due Date <span class="required_asterisk">*</span></label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control mdl-textfield__input" name="due_date" id="date" required="required" value="<?php echo date('d-m-Y',time());?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Implant for IPID</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="implant_for_ipid" id="implant_for_ipid"   >
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Receiver   <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="receiver_name" value="{{ucfirst(Auth()->User()->name)}}" required="required" readonly >
                                            <input type="hidden" class="form-control" name="receiver_id" value="{{ucfirst(Auth()->User()->id)}}" >
                                        </div>
                                    </div>
                                    
                                </div>
                                <br>
                                <div class="show_cart_item table-scrollable print_receipt">
                                <?php 
                                    $grn_session_cart = Session::get('grn_session_cart');
                                    $get_grn_session_carts = DB::table('ph_grn_purchase_session_carts')->where(['cart_session_id'=>$grn_session_cart])->orderBy('id','DESC')->get();
                                    if(count($get_grn_session_carts)>0)
                                    {
                                ?>
                                        <table class="table table-striped table-hover full-width"
                                        id="example4" style="width:100%;">
                                        <thead>
                                            <tr class="theade_tr_style">
                                                <th nowrap> Sr No	 </th>
                                                <th nowrap> Item </th>
                                                <th nowrap> Unit </th>
                                                <th nowrap> Category </th>
                                                <th nowrap> Batch </th>
                                                <th nowrap> Exp Date </th>
                                                <th norwap>MRP </th>
                                                <th nowrap> Sale Rs </th>
                                                <th nowrap> Grn Qty </th>
                                                <th nowrap> Fr Qty </th>
                                                <th nowrap> PTR </th>
                                                <th nowrap> Dis% </th>
                                                <th nowrap  width="2%"> Dis(Rs) </th>
                                                <th nowrap  width="2%"> SGST</th>
                                                <th nowrap  width="2%"> CGST </th>
                                                <th nowrap  width="2%"> IGST </th>
                                                <th nowrap  width="2%"> BASE </th>
                                                <th nowrap  width="2%"> Tax Amt </th>
                                                <th nowrap  width="2%"> Amt </th>
                                                <th nowrap> Action </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                    <?php 
                                        $i=1;
                                        $total_base = 0;
                                        $total_tax = 0;
                                        $total_amt = 0;
                                        foreach($get_grn_session_carts as $get_grn_session_cart){
                                            $total_base += $get_grn_session_cart->item_base;
                                            $total_tax += $get_grn_session_cart->item_tax_amt;
                                            $total_amt += $get_grn_session_cart->item_amount;
                                    ?>
                                            <tr class="odd gradeX">
                                                <td>{{$i++}}</td>
                                                <td nowrap>{{$get_grn_session_cart->item_name}}</td>
                                                <td>{{$get_grn_session_cart->item_unit}}</td>
                                                <td>{{$get_grn_session_cart->item_category}}</td>
                                                <td>{{$get_grn_session_cart->batch_no}}</td>
                                                <td>{{$get_grn_session_cart->exp_date}}</td>
                                                <td>{{$get_grn_session_cart->item_mrp}}</td>
                                                <td>{{$get_grn_session_cart->item_sale_rs}}</td>
                                                <td>{{$get_grn_session_cart->item_grn_qty}}</td>
                                                <td>{{$get_grn_session_cart->item_fr_qty}}</td>
                                                <td>{{number_format($get_grn_session_cart->item_ptr,2)}}</td>
                                                <td>{{$get_grn_session_cart->discount_percent}}</td>
                                                <td width="2%">{{number_format($get_grn_session_cart->discount_amount, 2)}}</td>
                                                <td width="2%">{{$get_grn_session_cart->item_sgst}}</td>
                                                <td width="2%">{{$get_grn_session_cart->item_cgst}}</td>
                                                <td width="2%">{{$get_grn_session_cart->item_igst}}</td>
                                                <td width="2%">{{number_format($get_grn_session_cart->item_base, 2)}}</td>
                                                <td>{{number_format($get_grn_session_cart->item_tax_amt, 2)}}</td>
                                                <td>{{number_format($get_grn_session_cart->item_amount, 2)}}</td>
                                                <td nowrap>
                                                    <a href="{{url('pharmacy/transaction/purchase/edit-pharmacy-grn-session-cart-item/'.$get_grn_session_cart->id)}}" onclick="return confirm('want to update!')" class="btn btn-primary btn-xs">
                                                        <i class="fa fa-pencil"></i>
                                                    </a>
                                                    <a href="{{url('pharmacy/transaction/purchase/'.$get_grn_session_cart->id.'/remove_grn_session_cart')}}" class="btn btn-danger btn-xs remove_grn_session_cart" data-cartid="{{$get_grn_session_cart->id}}" onclick="return confirm('want to delete!')"><i class="fa fa-trash"></i></a>
                                                </td>
                                            </tr>
                                        <?php }
                                            $whole = intval($total_amt);
                                            $get_decimal = $total_amt - $whole;
                                        ?>
                                            <tr>
                                                <td colspan="15">
                                                
                                                </td>
                                                <td colspan="3">Base Amount</td>
                                                <td colspan="2"><input type="text" readonly class="form-control" value="{{number_format($total_base,2)}}" style="width:150px" name="base_price" >
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="15"></td>
                                                <td colspan="3">Tax Amount</td>
                                                <td colspan="2"><input type="text" readonly class="form-control" value="{{round($total_tax)}}.00" style="width:150px" name="tax_amount" id="tax_amount"></td>
                                            </tr>
                                            <tr>
                                                <td colspan="15"></td>
                                                <td colspan="3">Net Amount</td>
                                                <td  colspan="2">
                                                    <input type="text" readonly class="form-control payable_amt" value="{{round($total_amt)}}.00" style="width:150px" name="payable_amount" id="payable_amount">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="15"></td>
                                                <td colspan="3">TCS</td>
                                                <td  colspan="2">
                                                    <input type="checkbox" name="tcs_percent" id="tcs_percent" value="1"> (0.10)%
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="15"></td>
                                                <td colspan="3">TCS Tax Amt.</td>
                                                <td  colspan="2">
                                                    <input type="text" readonly class="form-control" name="tcs_tax_amt" id="tcs_tax_amt" value="0"> 
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="10"></td>
                                                <td colspan="1">Remarks.</td>
                                                <td colspan="4">
                                                    <input type="text"  class="form-control" name="remarks">
                                                </td>
                                                <td colspan="3">After Bill Dis Amt.</td>
                                                <td colspan="2">
                                                    <input type="text"  class="form-control after_bill_discount" value="0" required style="width:150px" name="after_bill_discount">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="15"></td>
                                                <td colspan="3">Other Amt.</td>
                                                <td colspan="2">
                                                    <input type="text"  class="form-control other_amount" required style="width:150px" value="0" name="other_amount">
                                                </td>
                                            </tr>                                          
                                            <tr>
                                                <td colspan="15">
                                                    <div class="form-group row" style="display:none;">
                                                        <label class="col-lg-2 col-md-2 control-label">Payment Mode </label>
                                                        <div class="col-lg-3 col-md-3">
                                                            <input type="radio" name="payment_mode" class="cash_mode" value="Cash" id="Cash" required="required" checked>  <label for="Cash">Cash </label>&nbsp;&nbsp;&nbsp;
                                                            <input type="radio" name="payment_mode" class="cheque_mode" value="Cheque" id="Cheque" required="required">  <label for="Cheque">Cheque</label> &nbsp;&nbsp;&nbsp;
                                                            <input type="radio" name="payment_mode" class="online_mode" value="Online" id="Online" required="required"> <label for="Online">Online</label> &nbsp;&nbsp;&nbsp;
                                                        </div>
                                                    </div>
                                                </td>
                                                <td colspan="3">Round of.</td>
                                                <td colspan="2">
                                                    <input type="text" readonly class="form-control" value="{{number_format($get_decimal, 2)}}" style="width:150px" name="number_format_of">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="15"></td>
                                                <td colspan="3">Total Amount</td>
                                                <td  colspan="2"><input type="text" readonly class="form-control total_amount grn_total_amt" value="{{round($total_amt)}}" style="width:150px" name="total_amount"></td>
                                                <input type="hidden" id="grn_total_amt" class="grn_total_amt" value="{{round($total_amt)}}">
                                            </tr>
                                        </tbody>
                                    </table>
                                <?php }?>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-lg-9 col-md-9 col-sm-9 col-xs-9">

                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                        <div class="form-group">
                                            <div class="offset-md-3 col-md-9">
                                                <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                                <a href="javascript:void(0)" class="btn btn-default">Reset</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php }?>
    </div>
</div>
@endsection()
