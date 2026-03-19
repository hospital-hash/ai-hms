@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <!-- open patient information  -->
        <div class="row <?php if(@$id){echo "";}else{echo 'btn_form_XXX';}?> ">    
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <form method="post" class="submit_form" enctype='multipart/form-data'>
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Date  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control current_date" name="current_date"  id="current_date" readonly required="required" value="<?php echo date('d-M-Y h:i:s A');?>">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">DOA  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control date_of_admission" name="date_of_admission" readonly="readonly" id="date_of_admission"  readonly value="{{$row->created_at}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">UHID  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control uhid" name="member_code"  id="search_member_code" readonly required="required" value="{{$row->member_code}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">IPID  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control ipid" name="ipid" readonly="readonly" id="ipid"  readonly value="{{$row->ip_id}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Patient Name </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control ipd_patient_name" name="patient_name"  id="patient_name" value="{{$row->patient_full_name}}" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Gender & Age </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control gender_age" name="gender_age"  id="gender_age" value="{{$row->gender}} /{{$row->age}}" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Department </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control ipd_depratment" id="ipd_depratment" name="ipd_depratment" value="{{$row->department_name}}" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Credit Company </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control ipd_company" name="ipd_company" id="ipd_company" value="{{$row->company_name}}"  readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                
                                <label class="col-lg-2 col-md-2 control-label">Doctor </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control doctor_code" id="doctor_code" name="doctor_code" value="{{$row->doctor_id}}" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">ward </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control pid_patient_ward" id="pid_patient_ward" value="{{$row->sub_ward_id}}" name="pid_patient_ward" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Bed Number </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control ipd_bed_no" id="ipd_bed_no" name="ipd_bed_no" value="{{$row->bed_name}}" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-4 col-md-4">
                                    <a href="" type="submit" class="btn btn-info m-r-20 ipd_payment ipd_payment">Payment</a>
                                    <a href="#" type="submit" class="btn btn-info m-r-20 ipd_refund">Refund</a>
                                    <a href="{{url('ipd/ipd-paymets')}}" type="submit" class="btn btn-info m-r-20">Patient</a>
                                </div>
                            </div>
                        </div>
                    </div>
               </form>
            </div>
        </div>
        <?php //echo '<pre>';print_r($ipd_bill_transaction_detail); echo '</pre>';?>
        <div class="col-md-6 col-sm-6 ipd_payment_form">
            <div class="card card-box">
                <div class="card-body " id="bar-parent1">
                    <form class="store_balane_in_ipd_payment submit_form">
                    <!-- <form class="submit_form" action="{{url('ipd/store_balane_in_ipd_payment')}}" method="post"> -->
                        @csrf
                        <input type="hidden" name="bill_clarance_status" value="success">
                        <input type="hidden" class="form-control uhid" name="uhid" value="{{$row->member_code}}">
                        <input type="hidden" class="form-control ipid" name="ipid" value="{{$row->ip_id}}">
                        <input type="hidden" class="form-control" name="payment_type" value="payment">
                        <div class="form-group row">
                            <label for="pay amount" class="col-sm-6 control-label">Hospital Charge</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" value="{{$ipd_bill_transaction_detail['totalHospitalServiceCharge']}}.00" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="pay amount" class="col-sm-6 control-label">Hospital Discount</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" value="{{$ipd_bill_transaction_detail['totalHospitalDiscount']}}.00" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="pay amount" class="col-sm-6 control-label">Pharmacy Charge</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" value="{{$ipd_bill_transaction_detail['totalPharmacyCharge']}}.00" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="pay amount" class="col-sm-6 control-label">Pharmacy Discount</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" value="{{$ipd_bill_transaction_detail['totalPharmacyDiscountAmt']}}.00" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="pay amount" class="col-sm-6 control-label">Net Charge</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" value="{{$ipd_bill_transaction_detail['totalNetCharge']}}.00" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="pay amount" class="col-sm-6 control-label">Paid Amount</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" value="{{$ipd_bill_transaction_detail['totalPaidAmount']}}.00" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="pay amount" class="col-sm-6 control-label">Refund Amount</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" value="{{$ipd_bill_transaction_detail['totalRefundAmount']}}.00" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="pay amount" class="col-sm-6 control-label">Balance Amount</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" value="{{$ipd_bill_transaction_detail['totalDueAmount']}}.00" readonly>
                            </div>
                        </div>
                        <hr>
                        <div class="form-group row">
                            <label for="pay amount" class="col-sm-6 control-label"><strong>Payment Amount</strong></label>
                            <div class="col-sm-6">
                                <input type="hidden" class="form-control" id="ipd_balace_amount" value="{{$ipd_bill_transaction_detail['totalDueAmount']}}.00" readonly>
                                <input type="text" class="form-control allow_only_mobile_number ipd_bill_clearance_payment" id="pay_amt" name="pay_amt" required value="0">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="pay amount" class="col-sm-6 control-label"><strong>Write of Amount</strong></label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control allow_only_mobile_number ipd_write_of_amount" id="write_of_amount" name="write_of_amount" value="0">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="pay amount" class="col-sm-6 control-label"><strong>TDS %</strong></label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control allow_only_mobile_number ipd_tds_percent" id="ipd_tds_percent" name="ipd_tds_percent" value="0">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="pay amount" class="col-sm-6 control-label"><strong>TDS ₹</strong></label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control allow_only_mobile_number ipd_tds_in_amount" id="ipd_tds_in_amount" value="0">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="pay amount" class="col-sm-6 control-label"><strong>OutStanding Amt</strong></label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control advance_paid_amount" readonly id="advance_paid_amount" name="advance_paid_amount" value="0">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="pay amount" class="col-sm-6 control-label"><strong>Net Payable Amt</strong></label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control ipd_net_payable_amount" readonly id="ipd_net_payable_amount" name="ipd_net_payable_amount" value="0">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="horizontalFormPassword" class="col-sm-6 control-label"><strong>Payment Mode</strong></label>
                            <div class="col-sm-6">
                                <input type="radio" name="payment_mode" class="cash_mode" value="Cash" id="Cash" checked><label for="Cash">Cash </label>&nbsp;&nbsp;&nbsp;
                                <input type="radio" name="payment_mode" class="cheque_mode" value="Cheque" id="Cheque">  <label for="Cheque">Cheque</label> &nbsp;&nbsp;&nbsp;
                                <input type="radio" name="payment_mode" class="online_mode" value="Online" id="Online"> <label for="Online">Online</label> &nbsp;&nbsp;&nbsp;
                            </div>
                        </div>
                        <div class="form-group row payment_mode_cheque">
                            <div class="col-sm-6">
                                Bank Name
                                <select class="form-control bank_id" id="bank_id" name="bank_id"  readonly>
                                    <option value="{{$row->created_at}}">~~ Select Bank ~~</option>
                                    <?php 
                                        $banks = DB::table('bank_masters')->where('status',1)->get();
                                        foreach($banks as $bank){
                                    ?>
                                    <option value="{{$bank->id}}" <?php if(@$row->bank_id==$bank->id){echo 'selected';}?> >{{$bank->name}}</option>
                                    <?php }?>
                                </select>
                            </div>
                            <div class="col-sm-6">
                                Cheque Date
                                <input type="text" id="date" class="form-control mdl-textfield__input flatpickr-input active" name="cheque_date" id="cheque_date">
                            </div>
                            <div class="col-sm-6">
                                Cheque Number
                                <input type="text" class="form-control" name="check_number" id="check_number">
                            </div>
                        </div>
                        <div class="form-group row payment_mode_online">
                            <div class="col-sm-6">
                                Payment Type
                                <select class="form-control online_payment_type_id" id="online_payment_type_id" name="online_payment_type_id"  readonly>
                                    <option value="{{$row->created_at}}">~~ Select Type ~~</option>
                                    <?php 
                                        $payment_types = DB::table('payment_types')->where('status',1)->get();
                                        foreach($payment_types as $payment_type){
                                    ?>
                                    <option value="{{$payment_type->id}}" <?php if(@$row->online_payment_type_id==$payment_type->name){echo 'selected';}?> >{{$payment_type->name}}</option>
                                    <?php }?>
                                </select>
                            </div>
                            <div class="col-sm-6">
                                Card No.
                                <input type="text" class="form-control" name="online_card_number" id="online_card_number">
                            </div>
                            <div class="col-sm-6">
                                Bank Name
                                <select class="form-control online_bank_id" id="online_bank_id" name="online_bank_id"  readonly>
                                    <option value="{{$row->created_at}}">~~ Select Bank ~~</option>
                                    <?php 
                                        $banks = DB::table('bank_masters')->where('status',1)->get();
                                        foreach($banks as $bank){
                                    ?>
                                    <option value="{{$bank->id}}" <?php if(@$row->online_bank_id==$bank->name){echo 'selected';}?> >{{$bank->name}}</option>
                                    <?php }?>
                                </select>
                            </div>
                            <div class="col-sm-6">
                                Reference No.
                                <input type="text" class="form-control" name="online_reference_no" id="online_reference_no">
                            </div>
                        </div>
                        <div class="form-group">
                            <div>
                                <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                <button type="reset" class="btn btn-default">reset</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
         <!-- open ipd refund -->
         <div class="col-md-6 col-sm-6 ipd_refund_form">
            <div class="card card-box">
                <div class="card-body " id="bar-parent1">
                    <form class="store_balane_in_ipd_payment" class="submit_form">
                        @csrf
                        <input type="hidden" class="form-control uhid" name="uhid" value="{{$row->member_code}}">
                        <input type="hidden" class="form-control ipid" name="ipid" value="{{$row->ip_id}}">
                        <input type="hidden" class="form-control" name="payment_type" value="refund">
                        <div class="form-group row">
                            <label for="pay amount" class="col-sm-6 control-label">Refund Amount</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control allow_only_mobile_number" id="pay_amt" name="pay_amt" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="horizontalFormPassword" class="col-sm-6 control-label">Payment Mode</label>
                            <div class="col-sm-6">
                                <input type="radio" name="payment_mode" class="cash_mode" value="Cash" id="Cash" checked><label for="Cash">Cash </label>&nbsp;&nbsp;&nbsp;
                                <input type="radio" name="payment_mode" class="cheque_mode" value="Cheque" id="Cheque">  <label for="Cheque">Cheque</label> &nbsp;&nbsp;&nbsp;
                                <input type="radio" name="payment_mode" class="online_mode" value="Online" id="Online"> <label for="Online">Online</label> &nbsp;&nbsp;&nbsp;
                            </div>
                        </div>
                        <div class="form-group row payment_mode_cheque">
                            <div class="col-sm-6">
                                Bank Name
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
                            <div class="col-sm-6">
                                Cheque Date
                                <input type="text" id="date" class="form-control mdl-textfield__input flatpickr-input active" name="cheque_date" id="cheque_date">
                            </div>
                            <div class="col-sm-6">
                                Cheque Number
                                <input type="text" class="form-control" name="check_number" id="check_number">
                            </div>
                        </div>
                        <div class="form-group row payment_mode_online">
                            <div class="col-sm-6">
                                Payment Type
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
                            <div class="col-sm-6">
                                Card No.
                                <input type="text" class="form-control" name="online_card_number" id="online_card_number">
                            </div>
                            <div class="col-sm-6">
                                Bank Name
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
                            <div class="col-sm-6">
                                Reference No.
                                <input type="text" class="form-control" name="online_reference_no" id="online_reference_no">
                            </div>
                        </div>
                        <div class="form-group">
                            <div>
                                <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                <button type="reset" class="btn btn-default">reset</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- close ipd payment -->
    </div>
</div>
@endsection()