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
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="row table-padding">
                        </div>
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url('pharmacy/transaction/sale/'.$id.'/store-final-bill-collection/'.$tiemstamps)}}" id="store_pharmacy_sale" class="submit_form">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">
                                            <input type="radio" class="uhid_patient" name="member_type" value="uhid_member" id="uhid_patient"  disabled <?php if($page_data['reqSale']->member_type=='uhid_member'){echo 'checked="checked"';}?>>
                                            <label for="uhid_patient">UHID</label>
                                            <input type="radio" class="walk_patient" name="member_type" value="walk_in" id="walk_patient" disabled <?php if($page_data['reqSale']->member_type=='walk_in'){echo 'checked="checked"';}?>> 
                                            <label for="walk_patient">Walk in</label>  
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control search_member_code" name="member_code" readonly  id="search_member_code" required="required"  value="{{$page_data['reqSale']->member_code}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">ID <span class="required_asterisk">*</span></label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control search_with_uhid_ipid" name="opid_ipid" id="search_with_uhid_ipid"  value="{{$page_data['reqSale']->opid_ipid}}" readonly>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Patient Name  <span class="required_asterisk">*</span></label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control patient_name" name="patient_name"  id="patient_name" required="" value="{{$page_data['reqSale']->patient_name}}" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Address <span class="required_asterisk">*</span></label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control patient_address" name="patient_address"  id="patient_address" value="{{$page_data['reqSale']->address}}" readonly>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Receipt No <span class="required_asterisk">*</span></label>
                                        <div class="col-lg-2 col-md-2">
                                            <input class="form-control" name="receipt_no" id="receipt_no" value="{{$page_data['reqSale']->receipt_no}}" readonly required>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Mobile No <span class="required_asterisk">*</span></label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="number" class="form-control" name="ph_mobile_no"  id="ph_mobile_no" value="{{$page_data['reqSale']->mobile_no}}" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Bill Date  <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="bill_date" readonly="readonly" id="bill_date" required="required" value="<?php echo date('d-m-Y',time()); ?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Doctor </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control doctor_code" id="doctor_code" name="doctor_code" disabled>
                                                <option value="SELF">SELF</option>
                                                <?php 
                                                    $doctors = DB::table('members')->select('id','first_name','middle_name','last_name','member_code')->where('status',1)->get();
                                                    foreach($doctors as $doctor){
                                                ?>
                                                <option value="{{$doctor->member_code}}" <?php if($page_data['reqSale']->doctor_code==$doctor->member_code){echo 'selected';}?>  >Dr. {{$doctor->first_name.' '.$doctor->middle_name.' '.$doctor->last_name}}</option>
                                                <?php }?>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Company </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control company_id" id="company_id" name="company_id" required="required" disabled>
                                                <option value="2">Self</option>
                                                <?php 
                                                    $companys = DB::table('tpa_masters')->select('id','credit_compay')->where('status',1)->get();
                                                    foreach($companys as $company){
                                                ?>
                                                <option value="{{$company->id}}"  <?php if($page_data['reqSale']->company_id==$company->id){echo 'selected';}?> >{{$company->credit_compay}}</option>
                                                <?php }?>
                                            </select>
                                        </div>
                                    </div>       
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Store</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control store_id" id="store_id" name="store_id" required readonly>
                                                <option value="1">Pharmacy 1</option>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Discount Amount </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly class="form-control referral_type_id" id="referral_type_id" name="referral_type_id">
                                           
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Bill Type </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control payment_mode" id="payment_mode" name="payment_mode" required>
                                               <option value="Cash">Cash</option>
                                             </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">ID Proof</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="file" name="id_proof">
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <div class="form-group row show_sale_cart_item table-scrollable">
                                    <?php 
                                        $output = '';
                                        $sale_session_cart = session()->get('sale_session_cart');
                                        //$request->session()->get('sale_session_cart');
                                        $get_sale_session_carts = DB::table('ph_sales_session_carts')->where(['session_id'=>$sale_session_cart,'status'=>0])->get();
                                        if(count($page_data['sessionCarts'])>0)
                                        {?>
                                            
                                        <table class="table table-striped table-hover full-width" style="width:99%;">
                                            <thead>
                                                <tr class="theade_tr_style">
                                                    <th> Sr No	 </th>
                                                    <th> Item </th>
                                                    <th> Unit </th>
                                                    <th> Category </th>
                                                    <th> Batch </th>
                                                    <th> Exp Date </th>
                                                    <th >MRP </th>
                                                    <th> Pack Qty </th>
                                                    <th> Loose Qty </th>
                                                    <th> SGST</th>
                                                    <th> CGST </th>
                                                    <th> Tax Amt </th>
                                                    <th width="3%"> Amt </th>
                                                    <th width="5%"> Action </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                        <?php
                                            $i=1;
                                            $total_base = 0;
                                            $total_tax = 0;
                                            $total_amt = 0;
                                            foreach($page_data['sessionCarts'] as $get_sale_session_cart){
                                                $total_base += $get_sale_session_cart->sale_item_amount;
                                                $total_tax += $get_sale_session_cart->sale_tax_amt;
                                                $total_amt += $get_sale_session_cart->sale_item_amount;
                                                
                                        ?>
                                                <tr class="odd gradeX">
                                                    <td>{{$i++}}</td>
                                                    <td>{{$get_sale_session_cart->item_name}}</td>
                                                    <td>{{$get_sale_session_cart->item_unit}}</td>
                                                    <td>{{$get_sale_session_cart->item_category}}</td>
                                                    <td>{{$get_sale_session_cart->batch_no}}</td>
                                                    <td>{{$get_sale_session_cart->exp_date}}</td>
                                                    <td>{{$get_sale_session_cart->item_mrp}}</td>
                                                    <td>{{$get_sale_session_cart->pack_quantity}}</td>
                                                    <td>{{$get_sale_session_cart->loose_quantity}}</td>
                                                    <td>{{$get_sale_session_cart->item_sgst}}</td>
                                                    <td>{{$get_sale_session_cart->item_cgst}}</td>
                                                    <td>{{number_format($get_sale_session_cart->sale_tax_amt,2)}}</td>
                                                    <td>{{number_format($get_sale_session_cart->sale_item_amount,2)}}</td>
                                                    <td nowrap>
                                                        <a href="{{url('pharmacy/transaction/sale/remove-sale-session-cart/'.$get_sale_session_cart->id)}}" class="btn btn-danger btn-xs" onclick="return confirm('want to delete!')"><i class="fa fa-trash"></i></a>
                                                    </td>
                                                </tr>
                                        <?php }?>
                                                <tr>
                                                    <td colspan="10">
                                                        
                                                    </td>
                                                    <td colspan="2">Base Amount</td>
                                                    <td colspan="2"><input type="text" readonly class="form-control" value="{{$total_base}}" style="width:150px" name="base_price" ></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="10"></td>
                                                    <td colspan="2">Tax Amount</td>
                                                    <td colspan="2"><input type="text" readonly class="form-control" value="{{$total_tax}}" style="width:150px" name="tax_amount"></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="10"></td>
                                                    <td colspan="2">Round of.</td>
                                                    <td colspan="2"><input type="text" readonly class="form-control" value="<?php if(round($total_base - intval($total_base))>0.49){ echo '+';}else{echo '';}?>{{round($total_base - intval($total_base),2)}}" style="width:150px" name="round_of"></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="10"></td>
                                                    <td colspan="2">Net Amount</td>
                                                    <td colspan="2"><input type="text" readonly class="form-control payable_amt" value="{{round($total_base)}}" style="width:150px" name="payable_amount"></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="10"></td>
                                                    <td colspan="2">Collect Amt</td>
                                                    <td colspan="2"><input type="text" readonly class="form-control collect_amt" value="{{round($total_base)}}" style="width:150px" name="collect_amt"></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2">
                                                        
                                                    </td>
                                                    <td colspan="8">
                                                        
                                                    </td>
                                                    <td colspan="2">Discount Amt.</td>
                                                    <td colspan="2"><input type="text"  class="form-control" style="width:150px" name="ph_net_discount_amt" id="ph_net_discount_amt" readonly></td>
                                                    <input type="hidden" readonly class="form-control paid_amt" value=" {{round($total_base)}}" style="width:150px" name="paid_amt">
                                                </tr>
                                                <tr>
                                                    <td colspan="10"></td>
                                                    <td colspan="2">Paid Amount</td>
                                                    <td colspan="2"><input type="text"  class="form-control" style="width:150px" name="after_discount_payable_amt" id="after_discount_payable_amt" value="{{number_format($total_base)}}" readonly></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                           
                                        <?php } ?>
                                </div>
                                <br>
                                <div class="row">
                                    <label class="col-lg-1 col-md-1 control-label">Payment </label>
                                    <div class="col-lg-3 col-md-3">
                                        <input type="radio" name="payment_mode" class="cash_mode" value="Cash" id="Cash" required>  <label for="Cash">Cash </label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" name="payment_mode" class="cheque_mode" value="Cheque" id="Cheque" required>  <label for="Cheque">Cheque</label> &nbsp;&nbsp;&nbsp;
                                        <input type="radio" name="payment_mode" class="online_mode" value="Online" id="Online" required> <label for="Online">Online</label> &nbsp;&nbsp;&nbsp;
                                    </div>
                                    <div class="form-group row payment_mode_cheque">
                                        <label class="col-lg-1 col-md-1 control-label">Bank Name</label>
                                        <div class="col-lg-3 col-md-3">
                                            <select class="form-control bank_id" id="bank_id" name="bank_id"  readonly>
                                                <option value="">~~ Select Bank ~~</option>
                                                <?php 
                                                    $banks = DB::table('bank_masters')->where('status',1)->get();
                                                    foreach($banks as $bank){
                                                ?>
                                                <option value="{{$bank->id}}" <?php if(@$row->bank_id==$bank->id){echo 'selected';}?> >{{$bank->name}}</option>
                                                <?php }?>
                                            </select>
                                        </div>
                                        <label class="col-lg-1 col-md-1 control-label">Cheque Date </label>
                                        <div class="col-lg-3 col-md-3">
                                            <input type="date" class="form-control" name="cheque_date" id="cheque_date">
                                        </div>
                                        <label class="col-lg-1 col-md-1 control-label">Check Number  </label>
                                        <div class="col-lg-3 col-md-3">
                                            <input type="text" class="form-control" name="check_number" id="check_number">
                                        </div>
                                    </div>
                                    <div class="form-group row payment_mode_online">
                                        <label class="col-lg-1 col-md-1 control-label">Payment Type</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control online_payment_type_id" id="online_payment_type_id" name="online_payment_type_id"  readonly>
                                                <option value="">~~ Select Type ~~</option>
                                                <?php 
                                                    $payment_types = DB::table('payment_types')->where('status',1)->get();
                                                    foreach($payment_types as $payment_type){
                                                ?>
                                                <option value="{{$payment_type->id}}" <?php if(@$row->online_payment_type_id==$payment_type->name){echo 'selected';}?> >{{$payment_type->name}}</option>
                                                <?php }?>
                                            </select>
                                        </div>
                                        <label class="col-lg-1 col-md-1 control-label">Card_number </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="online_card_number" id="online_card_number">
                                        </div>
                                        <label class="col-lg-1 col-md-1 control-label">Bank Name</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control online_bank_id" id="online_bank_id" name="online_bank_id"  readonly>
                                                <option value="">~~ Select Bank ~~</option>
                                                <?php 
                                                    $banks = DB::table('bank_masters')->where('status',1)->get();
                                                    foreach($banks as $bank){
                                                ?>
                                                <option value="{{$bank->id}}" <?php if(@$row->online_bank_id==$bank->name){echo 'selected';}?> >{{$bank->name}}</option>
                                                <?php }?>
                                            </select>
                                        </div>
                                        <label class="col-lg-1 col-md-1 control-label">Reference No  </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="online_reference_no" id="online_reference_no">
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                    <?php 
                                            $discount_permission = DB::table('admin_discount_permissions')->where('permission_type','Pharmacy')->first();
                                            if($discount_permission->permission=='reject'){echo '';}else{
                                        ?>
                                        <a href="javascript:void(0)" class="discount_btn">
                                            <strong>Discount</strong>
                                        </a>
                                        <div class="form-group row discount_form">
                                            Discount Type
                                            <div class="col-lg-3 col-md-3">
                                                <select name="ph_discount_type" class="form-control" id="ph_discount_type">
                                                    <option value='percent'>Percent</option>
                                                    <option value='fixed'>Fixed</option> 
                                                </select>
                                            </div>
                                            Discount Amount
                                            <div class="col-lg-3 col-md-3">
                                                <input type="text" class="form-control" name="ph_discount_amt" id="ph_discount_amt" value="0">
                                            </div>
                                        </div>
                                        <?php }?>
                                    </div>
                                    <label class="col-lg-1 col-md-1 control-label">Remarks </label>
                                    <div class="col-lg-1 col-md-1">
                                        <textarea type="text" class="form-control" style="width:150px" name="remarks"></textarea>
                                    </div>
                                
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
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
    </div>
</div>
@endsection()
