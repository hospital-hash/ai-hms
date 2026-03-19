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
        <!-- open form here --> 
        <div class="row <?php if(@$id){echo "";}else{echo 'btn_form_XXX';}?> ">
        
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <form method="post" action="<?php if(@$id){?>{{url($page_data['update_url'])}}<?php }else{ ?>{{url($page_data['store_url'])}} <?php }?>" enctype='multipart/form-data' class="submit_form">
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                            
                                <label class="col-lg-2 col-md-2 control-label">UHID  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control search_member_code" name="member_code"  id="search_member_code" readonly required="required" value="">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">OPID  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control opid" name="opid" readonly="readonly" id="opid" readonly value="">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Receipt No </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control receipt_no"  id="receipt_no" readonly value="<?php echo 'OP/REC/NO/'.time();?>">
                                </div>
                                
                            </div>
                            <div class="form-group row">
                                
                                <label class="col-lg-2 col-md-2 control-label">Patient Name  <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control patient_name" name="patient_name"  id="patient_name" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Select Gender <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control gender_id" id="gender_id"  readonly>
                                        <option value="">~~ Select Gender ~~</option>
                                        <?php 
                                            $genders = DB::table('genders')->where('status',1)->get();
                                            foreach($genders as $gender){
                                        ?>
                                        <option value="{{$gender->id}}" <?php if(@$row->gender_id==$gender->id){echo 'selected';}?> >{{$gender->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Age <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control age" name="age" id="age" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Department </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control department_id" id="department_id" name="department_id" readonly>
                                    <!-- <select class="form-control department_id" id="department_id" name="department_id" required readonly>
                                        <option value="">~~ Select Department ~~</option>
                                        <?php 
                                            $departments = DB::table('hospital_sub_departments')->select('id','name')->where('status',1)->get();
                                            foreach($departments as $department){
                                        ?>
                                        <option value="{{$department->id}}"  >{{$department->name}}</option>
                                        <?php }?>
                                    </select> -->
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Company </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control company_name" id="company_name" name="company_name" readonly>
                                    <!-- <select class="form-control company_id" id="company_id" name="company_id" required readonly>
                                        <option value="">~~ Select Company ~~</option>
                                        <?php 
                                            $companys = DB::table('tpa_masters')->select('id','credit_compay')->where('status',1)->get();
                                            foreach($companys as $company){
                                        ?>
                                        <option value="{{$company->id}}"  >{{$company->credit_compay}}</option>
                                        <?php }?>
                                    </select> -->
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Payment Mode </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control payment_mode" name="payment_mode" id="payment_mode" readonly>
                                </div>
                                
                            </div>
                            
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Doctor </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control member_code" id="member_code" name="doctor_code" required>
                                        <option value="">~~ Select Doctor ~~</option>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Outsider Doct</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control outsider_doctor" id="outsider_doctor" readonly>
                                    <!-- <input type="text" class="form-control outsider_doctor" id="outsider_doctor" readonly> -->
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Referred Type </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" readonly class="form-control referral_type_id" id="referral_type_id" name="referral_type_id">
                                    <!-- <select class="form-control referral_type_id" id="referral_type_id" name="referral_type_id" required> -->
                                        <!-- <option value="">~~ Select Type ~~</option> -->
                                        <?php 
                                            // $referral_types = DB::table('referral_types')->select('id','name')->where('status',1)->get();
                                            // foreach($referral_types as $referral_type){
                                        ?>
                                        <!-- <option value="">~~ Select Referred Type ~~</option> -->
                                        <?php //}?>
                                    <!-- </select> -->
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Referred By </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" readonly class="form-control referred_by_master_id" id="referred_by_master_id" name="referred_by_master_id">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label"> </label>
                                <div class="col-lg-3 col-md-3">
                                    <button type="submit" class="btn btn-info m-r-20">Refund</button>
                                    <a href="javascript:void(0);" class="btn btn-info m-r-20 opd_bill_refund" data-url="{{url('opd/transaction/get_opd_cancelled_bills')}}">Bill Refund</a>
                                    <a href="{{url('opd/opd-payments')}}" class="btn btn-default">Patient</a>
                                </div>
                            </div>
                        </div>
                    </div>
    
               </form>
            </div>
        </div>
        <!-- close form here -->
        <?php if(!@$id){?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="table-scrollable" style="width: 100%; height: 500px;  overflow: scroll;">
                            <table class="table table-striped table-hover full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap>#</th>
                                        <!-- <th nowrap> Appt. no </th> -->
                                        <th nowrap>  
                                            <input type="text" name="search_opid" class="form-control search_opid"> 
                                        </th>
                                        <th nowrap> 
                                            <input type="text" name="search_uhid" class="form-control search_uhid"> 
                                        </th>
                                        <th nowrap> 
                                            <input type="text" name="search_patient_name" class="form-control search_patient_name">
                                        </th>
                                        <th nowrap> 
                                            <input type="text" name="search_company_name" class="form-control search_company_name"> 
                                        </th>
                                        <!-- <th nowrap>Department</th>
                                        <th nowrap> Doctor Name </th>
                                        <th nowrap>Consultation type & fee</th> -->
                                        <!-- <th>Payable Amt</th>
                                        <th>Paid Amt</th>
                                        <th>Pending Amt</th> -->
                                        <th nowrap> 
                                            <input type="text" name="search_create_at" class="form-control search_create_at">  
                                        </th>
                                        <!-- <th> Status </th> -->
                                        <!-- <th nowrap> Action </th> -->
                                    </tr>
                                </thead>
                                <tbody class="opd_table_response_data">
                                    <?php 
                                        $i=1; if(count($results)>0){foreach($results as $result){
                                        $patient = DB::table('patients')->select('patient_code','title','first_name','middle_name','last_name')->where('patient_code',$result->member_code)->first();
                                        $company = DB::table('tpa_masters')->select('id','credit_compay')->where('id',$result->company_id)->first();
                                        $dept = DB::table('hospital_sub_departments')->select('id','name')->where('id',$result->department_id)->first();
                                        $doctor = DB::table('members')->select('member_code','first_name','middle_name','last_name')->where('member_code',$result->doctor_id)->first();
                                        $consult = DB::table('consultation_types')->select('id','name')->where('id',$result->consultation_id)->first();
                                        $doc_charge = DB::table('doctor_charge_masters')->where(['company_id'=>$result->company_id,'member_code'=>$result->doctor_id,'doc_consultations_id'=>$result->consultation_id])->first();
                                    ?>
                                    <tr class="odd gradeX">
                                        <td nowrap>{{@$i++}}</td>
                                        <!-- <td nowrap>{{@$result->appointment_number}}</td> -->
                                        <td nowrap><a href="javascript:void(0)" class="get_opd_data add_btn" data-opid="{{@$result->op_id}}" data-uhid="{{@$result->member_code}}">{{@$result->op_id}}</a></td>
                                        <td nowrap>{{@$result->member_code}}</td>
                                        <td nowrap>{{@$patient->title.' '.@$patient->first_name.' '.@$patient->middle_name.' '.@$patient->last_name}}</td>
                                        <td nowrap>{{@$company->credit_compay}}</td>
                                        <!-- <td nowrap>{{@$dept->name}}</td>
                                        <td nowrap>{{@$doctor->first_name.' '.@$doctor->middle_name.' '.@$doctor->last_name}}</td>
                                        <td nowrap>{{@$consult->name.' & '.@$doc_charge->consultation_fee}}</td> -->
                                        <!-- <td>{{@$result->payable_amt}}</td>
                                        <td>{{@$result->paid_amount}}</td>
                                        <td>{{@$result->pending_amount}}</td> -->
                                        <td nowrap>{{@$result->created_at}}</td>
                                        <!-- <td nowrap>
                                            <?php $get_opd_services = DB::table('opd_services')->select('uhid','opid')->where(['uhid'=>@$result->member_code,'opid'=>@$result->op_id])->first();
                                            if($get_opd_services){?>
                                            <form method="post" action="{{url('/opd/opd-service-details/')}}">
                                            @csrf
                                            <input type="hidden" name="opid" value="{{@$result->op_id}}">
                                            <button type="submit"  class="btn btn-primary btn-xs">
                                                <i class="fa fa-eye"></i></button>
                                            </form>
                                            <?php }else{?>
                                            <a href="javascript:void(0)"  class="btn btn-primary btn-xs">N/A</a>
                                            <?php }?>
                                        </td> -->
                                    </tr>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="11"><span>No Data Added Yet!!!</span></td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                        <div class="row pagination" >
                            {{ $results->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php }?>
        <!-- start opd refund request  -->
        <form class="form-horizontal send_refund_request" action="{{url($page_data['store_url'])}}" method="post" class="submit_form">
            @csrf
            <!-- open charge here -->
            <div class="row service_charge btn_form">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-scrollable cancel_opd_service_detail">
                                
                            </div>
                        </div>
                    </div>
                    <!-- session services close -->
                </div>
            </div>
            <div class="col-md-4 col-sm-4 btn_form">
                <div class="card card-box">
                    <div class="card-body" id="bar-parent1">
                        <input type="hidden" class="form-control uhid" name="uhid">
                        <input type="hidden" class="form-control opid" name="opid">
                        
                        <div class="form-group row">
                            <div class="col-sm-12">
                                <div class="refund_request_payment"></div>
                            </div>
                        </div>
                        <input type="hidden" class="form-control total_opd_refund_amount" id="total_opd_refund_amount" name="total_opd_refund_amount" placeholder="0" required readonly="">
                        <!-- <div class="form-group row">
                            <label for="pay amount" class="col-sm-5 control-label">Payment Amount</label>
                            <div class="col-sm-7">
                                <input type="number" class="form-control total_opd_refund_amount" id="total_opd_refund_amount" name="total_opd_refund_amount" placeholder="0" required readonly="">
                            </div>
                        </div> -->
                        <div class="form-group row">
                            <label for="horizontalFormPassword" class="col-sm-5 control-label">Remarks</label>
                            <div class="col-sm-7">
                                <textarea name="remarks" class="form-control"></textarea>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="horizontalFormPassword" class="col-sm-5 control-label">Payment Mode</label>
                            <div class="col-sm-7">
                                <input type="radio" name="payment_mode" class="cash_mode" value="Cash" id="Cash" checked>  <label for="Cash">Cash </label>&nbsp;&nbsp;&nbsp;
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
                                <button type="submit" class="btn btn-info m-r-20 approval_btn">Go for Approval</button>
                                <!-- <a href="{{url('opd/transaction/opd-refund')}}" class="btn btn-default reset_btn" >reset</a> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <!-- close opd refund request  -->
        <!-- start opd refund payment -->
        <form class="form-horizontal make_refund_payment" action="{{url('opd/transaction/opd-refund-payment')}}" method="post" class="submit_form">
            @csrf
            <div class="row service_charge btn_form">
                <div class="col-md-12">
                    <div class="card" >
                        <div class="card-body ">
                            <div class="table-scrollable cancel_opd_service_detail">
                                
                            </div>
                        </div>
                    </div>
                    <!-- session services close -->
                </div>
            </div>
            <input type="hidden" name="opd_refund_id" class="opd_refund_id">
            <div class="col-md-4 col-sm-4 btn_form">
                <div class="card card-box">
                    <div class="card-body " id="bar-parent1">
                        <input type="hidden" class="form-control uhid" name="uhid">
                        <input type="hidden" class="form-control opid" name="opid">
                       
                        <div class="form-group row">
                            <label for="pay amount" class="col-sm-4 control-label">Payment Amount</label>
                            <div class="col-sm-8">
                                <input type="number" class="form-control total_opd_refund_amount" id="total_opd_refund_amount" name="total_opd_refund_amount" placeholder="0" required readonly="">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="horizontalFormPassword" class="col-sm-4 control-label">Remarks</label>
                            <div class="col-sm-8">
                                <textarea name="remarks" class="form-control"></textarea>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="horizontalFormPassword" class="col-sm-4 control-label">Payment Mode</label>
                            <div class="col-sm-8">
                                <input type="radio" name="payment_mode" class="cash_mode" value="Cash" id="Cash" checked>  <label for="Cash">Cash </label>&nbsp;&nbsp;&nbsp;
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
                                <button type="submit" class="btn btn-info m-r-20">Make Payment</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <!-- close opd refund payment -->
        <!-- start bill cancellation refund -->
        <form class="form-horizontal opd_bill_refund" action="{{url('opd/transaction/opd-bill-refund')}}" method="post" class="submit_form">
            @csrf
            <div class="row service_charge btn_form">
                <div class="col-md-12">
                    <div class="card" >
                        <div class="card-body ">
                            <div class="table-scrollable opd_bill_refund_detail">
                                
                            </div>
                        </div>
                    </div>
                    <!-- session services close -->
                </div>
            </div>
            <div class="col-md-4 col-sm-4 btn_form">
                <div class="card card-box">
                    <div class="card-body " id="bar-parent1">
                        <input type="hidden" class="form-control uhid" name="uhid">
                        <input type="hidden" class="form-control opid" name="opid">
                        <div class="form-group row">
                            <label for="pay amount" class="col-sm-4 control-label">Refund Amt</label>
                            <div class="col-sm-8">
                                <input type="number" class="form-control total_bill_refund_amount" id="total_bill_refund_amount" name="total_bill_refund_amount" placeholder="0" required readonly="">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="horizontalFormPassword" class="col-sm-4 control-label">Remarks</label>
                            <div class="col-sm-8">
                                <textarea name="remarks" class="form-control"></textarea>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="horizontalFormPassword" class="col-sm-4 control-label">Payment Mode</label>
                            <div class="col-sm-8">
                                <input type="radio" name="payment_mode" class="cash_mode" value="Cash" id="Cash" checked>  <label for="Cash">Cash </label>&nbsp;&nbsp;&nbsp;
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
                                <button type="submit" class="btn btn-info m-r-20">Make Payment</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <!-- close bill cancellation refund -->
    </div>
</div>
@endsection()