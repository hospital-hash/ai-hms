@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
        
        </div>
        @include('return_response_msessage')
        <!-- open form here --> 
        <div class="row <?php if(@$id){echo "";}else{echo 'btn_form_XXX';}?> ">
        
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <form method="post" action="<?php if(@$id){?>{{url($page_data['update_url'])}}<?php }else{ ?>{{url($page_data['store_url'])}} <?php }?>" enctype='multipart/form-data'>
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Date  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{$result->created_at}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">UHID  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control search_member_code" name="member_code"  id="search_member_code" readonly required="required" value="{{$result->member_code}}">
                                    <input type="hidden" value="opd" class="service_type">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">OPID  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="opid" readonly="readonly" id="opid"  readonly value="{{$result->op_id}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Receipt No </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control receipt_no"  id="receipt_no"  readonly value="{{$result->receipt_no}}">
                                </div>
                                
                            </div>
                            <div class="form-group row">
                                
                                <label class="col-lg-2 col-md-2 control-label">Patient Name  <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control patient_name" name="patient_name"  id="patient_name" value="{{$result->first_name.' '.$result->middle_name.' '.$result->last_name}}" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Select Gender <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control patient_name" name="patient_name"  id="patient_name" value="{{get_gender_by_id($result->gender)->name}}" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Age <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control age" name="age" id="age" value="{{$result->age}}" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Department </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control department_id" id="department_id" name="department_id" readonly value="{{get_hospital_sub_department_by_id($result->department_id)->name}}">
                                    
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Company </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control company_name" id="company_name" name="company_name" readonly value="{{get_company_by_id($result->company_id)->credit_compay}}">
                                   
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Type</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="type" id="type" value="Credit Patient" readonly>
                                </div>
                                
                            </div>
                            
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Doctor </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="doctor_code" id="doctor_code" value="Dr. {{
                                        get_member_by_code($result->doctor_id)->first_name.' '.
                                        get_member_by_code($result->doctor_id)->middle_name.' '.
                                        get_member_by_code($result->doctor_id)->last_name
                                    }}" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Outsider Doct</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control outsider_doctor" id="outsider_doctor" readonly>
                                </div>
                                
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label"> </label>
                                <div class="col-lg-2 col-md-2">
                                    <button type="submit" class="btn btn-info m-r-20">Payments</button>
                                    <a href="{{url('opd/opd-payments')}}" class="btn btn-default">Patient</a>
                                </div>
                            </div>
                        </div>
                    </div>
    
               </form>
            </div>
        </div>
        
        
        <!-- open charge here -->
        <div class="row">
            <div class="col-md-12">
                <div class="card" >
                    <div class="card-body ">
                        <div class="table-scrollable">
                            {!! $page_data['opd_bill_details']['data'] !!}
                        </div>
                    </div>
                </div>
                <!-- session services close -->
            </div>
        </div>
        <div class="col-md-4 col-sm-4">
            <div class="card card-box">
                <div class="card-body " id="bar-parent1">
                    <form class="form-horizontal submit_form" action="{{url($page_data['store_url'])}}" method="post">
                        @csrf
                        <input type="hidden" name="bill_clarance_status" value="success">
                        <input type="hidden" name="mediclaim_status" value="{{$mediclaim}}">
                        <input type="hidden" class="form-control uhid" name="uhid" value="{{$result->member_code}}">
                        <input type="hidden" class="form-control opid" name="opid" value="{{$result->op_id}}">
                        <div class="form-group row">
                            <label for="horizontalFormPassword" class="col-sm-4 control-label">Due Amount</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control opd_due_amount" readonly value="{{$page_data['opd_bill_details']['all_total_outstanding_amount']}}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="horizontalFormPassword" class="col-sm-4 control-label">
                                <a href="javascript:void(0)" class="opd_discount" data-bs-toggle="modal" data-bs-target="#largeModel">Discount</a>
                                <small style="color:red" class="discount_msg"></small>
                            </label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control opd_discount_amount" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                        <!-- <label for="horizontalFormPassword" class="col-sm-4 control-label">Due Bills</label> -->
                            <div class="col-sm-12">
                                <div>
                                    {!! $page_data['opd_bill_details']['due_output'] !!}
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="pay amount" class="col-sm-4 control-label">Payment Amount</label>
                            <div class="col-sm-8">
                                <input type="number" class="form-control pay_amt" readonly id="pay_amt" name="pay_amt" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="pay amount" class="col-sm-4 control-label">Write off Amount</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control allow_only_mobile_number" name="write_off_amount" id="write_off_amount" value="0">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="pay amount" class="col-sm-4 control-label">TDS %</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" name="tds" id="tds" value="0">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="pay amount" class="col-sm-4 control-label">TDS ₹</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control allow_only_mobile_number" name="opd_tds_in_amount" id="opd_tds_in_amount" value="0">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="pay amount" class="col-sm-4 control-label">Net Payment Amount</label>
                            <div class="col-sm-8">
                                <input type="number" class="form-control net_pay_amt" readonly id="net_pay_amt" name="net_pay_amt" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="horizontalFormPassword" class="col-sm-4 control-label">Remarks</label>
                            <div class="col-sm-8">
                                <textarea name="remarks" class="form-control" required="required"></textarea>
                            </div>
                        </div>
                        
                        <div class="form-group row">
                            <label for="horizontalFormPassword" class="col-sm-4 control-label">Payment Mode</label>
                            <div class="col-sm-8">
                                <input type="radio" name="payment_mode" class="cash_mode" value="Cash" id="Cash" required>  <label for="Cash">Cash </label>&nbsp;&nbsp;&nbsp;
                                <input type="radio" name="payment_mode" class="cheque_mode" value="Cheque" id="Cheque">  <label for="Cheque">Cheque</label> &nbsp;&nbsp;&nbsp;
                                <input type="radio" name="payment_mode" class="online_mode" value="Online" id="Online"> <label for="Online">Online</label> &nbsp;&nbsp;&nbsp;
                            </div>
                        </div>
                        <div class="form-group row payment_mode_cheque">
                            <div class="col-md-12">
                                <label class="col-lg-4 col-md-4 control-label">Bank Name</label>
                                <div class="col-lg-8 col-md-8">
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
                                <label class="col-lg-4 col-md-4 control-label">Cheque Date </label>
                                <div class="col-lg-8 col-md-8">
                                    <input type="date" class="form-control" name="cheque_date" id="cheque_date">
                                </div>
                                <label class="col-lg-4 col-md-4 control-label">Check Number  </label>
                                <div class="col-lg-8 col-md-8">
                                    <input type="text" class="form-control" name="check_number" id="check_number">
                                </div>
                            </div>
                        </div>
                        <div class="form-group row payment_mode_online">
                            <div class="col-md-12">
                                <label class="col-lg-4 col-md-4 control-label">Payment Type</label>
                                <div class="col-lg-8 col-md-8">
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
                                <label class="col-lg-4 col-md-4 control-label">Card_number </label>
                                <div class="col-lg-8 col-md-8">
                                    <input type="text" class="form-control" name="online_card_number" id="online_card_number">
                                </div>
                                <label class="col-lg-4 col-md-4 control-label">Bank Name</label>
                                <div class="col-lg-8 col-md-8">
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
                                <label class="col-lg-4 col-md-4 control-label">Reference No  </label>
                                <div class="col-lg-8 col-md-8">
                                    <input type="text" class="form-control" name="online_reference_no" id="online_reference_no">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="offset-md-3 col-md-9">
                                <button type="submit" class="btn btn-info m-r-20 opd_payment_btn">Submit</button>
                                <button type="reset" class="btn btn-default">reset</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- close charge here -->
        <!-- Discount Model -->
        <div class="modal fade" id="largeModel" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content" style="width: 1200px;    margin-left: -180px;">
                    <div class="modal-header" style="background-color:#007d9e;height: 30px;">
                        <h4 class="modal-title opd_discount_btn" id="exampleModalLabel" style="color:white;">Discount</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close" style="color:white;"></button>
                    </div>
                    <div class="modal-body">
                    <div class="card-body ">
                        <div class="table-scrollable opd_service_list">
                            
                        </div>
                    </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary">Save</button>
                    </div>
                </div>
            </div>
        </div>
		<!-- Discount Model -->
    </div>
</div>
@endsection()