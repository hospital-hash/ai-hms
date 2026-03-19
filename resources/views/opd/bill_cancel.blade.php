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
        <div class="row <?php if(@$id){echo "";}else{echo 'btn_form_XXX';}?> ">
        
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <form method="post" action="<?php if(@$id){?><?php }else{ ?> <?php }?>" enctype='multipart/form-data'>
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Date </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control receipt_no"  id="receipt_no" placeholder="Receipt Number" readonly value="<?php echo date('d-M-Y');?>">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">UHID  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control search_member_code" name="member_code"  id="search_member_code" readonly placeholder="UHID " required="required" value="">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">OPID  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control opid" name="opid" readonly="readonly" id="opid" placeholder="OPID" readonly value="">
                                </div>
                            </div>
                            <div class="form-group row">
                                
                                <label class="col-lg-2 col-md-2 control-label">Patient Name  <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control patient_name" name="patient_name"  id="patient_name" placeholder="Patient Name " readonly>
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
                                    <input type="text" class="form-control age" name="age" id="age" placeholder="age" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Department </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control department_id" id="department" name="department" readonly>
                                    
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
                                <label class="col-lg-2 col-md-2 control-label"> </label>
                                <div class="col-lg-2 col-md-2">
                                    <a href="" class="btn btn-info m-r-20">Patient</a>
                                    <button type="button" class="btn btn-info m-r-20">Bill Cancelled List</button>
                                    
                                </div>
                                
                            </div>         
                        </div>
                    </div>
    
               </form>
            </div>
        </div>
        <!-- open charge here -->
        <div class="row service_charge btn_form">
            <div class="col-md-12">
                <form method="post" action="" id="store_service_data_in_session" enctype='multipart/form-data' autocomplete="off">
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <label>Billing Head</label>
                                    <input type="text" name="billing_head_name" class="form-control billing_head_name" required="" readonly>
                                    <input type="hidden" name="billing_head_id" id="billing_head_id" class="form-control billing_head_id" required>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <label>Select Service Head </label>
                                    <input type="text" name="service_head_name" class="form-control service_head_name" required="" readonly>
                                    <input type="hidden" name="service_head_id" id="service_head_id" class="form-control service_head_id" required>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <label>Select Service</label>
                                    <input type="text" name="service_name" class="form-control service_name" required>
                                    <input type="hidden" name="service_id" id="service_id" class="form-control service_id" required>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <label>Select Doctor <span class="required_asterisk">*</span></label>
                                    <select class="form-control" id="doctor_code" name="doctor_code" required>
                                        <option value="">~~ Select Doctor ~~</option>
                                        <?php 
                                            $doctors = DB::table('members')->where(['status'=>1,'member_role'=>1])->get();
                                            foreach($doctors as $doctor){
                                        ?>
                                        <option value="{{$doctor->member_code}}"  >Dr. {{$doctor->first_name.' '.$doctor->middle_name.' '.$doctor->last_name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                
                                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                                    <label>Charge</label>
                                    <input type="number" class="form-control opd_service_charge" value="" readonly id="opd_service_charge" name="opd_service_charge" required>
                                </div>
                                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                                    <label>Quantity</label>
                                    <input type="number" class="form-control" value="1" readonly id="quantity" name="quantity" required>
                                </div>
                                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                                    <label>Net Charge</label>
                                    <input type="number" class="form-control net_opd_service_charge" value="" readonly id="net_opd_service_charge" name="net_opd_service_charge" required>
                                </div>
                                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                                    <label><br><br></label>
                                    <input type="hidden" name="company_id" class="company_id" id="company_id" value="">
                                    <input type="hidden" name="cart_uhid" class="cart_uhid" id="cart_uhid" value="">
                                    <input type="hidden" name="cart_opid" class="cart_opid" id="cart_opid" value="">
                                    
                                    <button type="submit" class="btn btn-info m-r-20">Add</button>
                                </div>
                                                            
                            </div>
                            <div class="row">
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                   
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                  
                                </div>
                                <div class="col-lg-5 col-md-5 col-sm-5 col-xs-5">
                                    <div class="show_services">

                                    </div>
                                    
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                   
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-1 col-xs-1">
                                    
                                </div>
                                                            
                            </div>
                        </div>
                        <hr>
                    </div>
                </form>
                <!-- session services open -->
                <div class="card" >
                    <div class="card-body ">
                        <div class="table-scrollable opd_cart_list">
                                <table class="table-hover table-checkable order-column full-width"
                                    id="example4">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th>#</th>
                                            <th> Company </th>
                                            <th> Billing Head </th>
                                            <th> Service Head </th>
                                            <th> Service </th>
                                            <th> Doctor </th>
                                            <th> Quantity</th>
                                            <th> Charge </th>
                                            
                                            <!-- <th>Net Charge</th> --> 
                                            <th> Action </th>
                                        </tr>
                                    </thead>
                                    <tbody id="cart_tbody">
                                        <?php 
                                            $total_amt = 0;
                                            $service_session_id = Session::get('service_session_id');
                                            $opd_carts = DB::table('opd_carts')->where('service_session_id',$service_session_id)->get();
                                            $i=1; if(count($opd_carts)>0){foreach($opd_carts as $opd_cart){
                                            $company = DB::table('tpa_masters')->select('id','credit_compay')->where('id',$opd_cart->company_id)->first();
                                            $billing = DB::table('billing_head_masters')->select('id','name')->where('id',$opd_cart->billing_head_id)->first();
                                            $service_head = DB::table('service_heads')->select('id','name')->where('id',$opd_cart->service_head_id)->first();
                                            $service_master = DB::table('service_masters')->select('id','service_name')->where('id',$opd_cart->service_master_id)->first();
                                            $doctor = DB::table('members')->select('member_code','first_name','middle_name','last_name')->where('member_code',$opd_cart->doctor_code)->first();
                                            
                                        ?>
                                        <tr class="odd gradeX">
                                            <td>{{$i++}}</td>
                                            <td>{{$company->credit_compay}}</td>
                                            <td>{{$billing->name}}</td>
                                            <td>{{$service_head->name}}</td>
                                            <td>{{$service_master->service_name}}</td>
                                            <td>Dr. {{$doctor->first_name.' '.$doctor->middle_name.' '.$doctor->last_name}}</td>
                                            <td>{{$opd_cart->qunatity}}</td>
                                            <td>{{$opd_cart->opd_service_charge}}</td>
                                            <input type="hidden" class="sum_total_amt" value="<?php $total_amt += $opd_cart->opd_service_charge;?>" >
                                            
                                            
                                            <td>
                                                <!-- <a href="javascript:void(0)"  class="btn btn-primary btn-xs update_opd_session_cart" id="update_opd_session_cart" 
                                                data-cart_id="{{$opd_cart->id}}"
                                                >
                                                    <i class="fa fa-edit"></i>
                                                </a> -->
                                                
                                                <a href="javascript:void(0)"   class="btn btn-danger btn-xs remove_opd_session_cart" id="remove_opd_session_cart" data-cart_id="{{$opd_cart->id}}">

                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        
                                        <?php } }else{?>
                                        <tr>
                                            <td colspan="11"><span>No Data Added Yet!!!</span></td>
                                        </tr>
                                        <?php }?>
                                        <tr>
                                            
                                            <td colspan="7"></td>
                                            <td>Total Amount</td>
                                            <td><input type="text" class="form-control total_cart_amt" id="total_cart_amt"  value="{{$total_amt}}"  readonly></td>
                                            <td></td>
                                        </tr>
                                    </tbody>
                                </table>
                        </div>
                        <br>
                        <div class="table-scrollable">
                            <form method="post" action="">
                                @csrf
                                <input type="hidden" class="form-control department_id" id="department_id" name="department_id" readonly>
                                <input type="hidden" name="company_id" class="company_id" id="company_id" value="">
                                <input type="hidden" name="cart_uhid" class="cart_uhid" id="cart_uhid" value="">
                                <input type="hidden" name="cart_opid" class="cart_opid" id="cart_opid" value="">
                                <input type="hidden" readonly class="form-control referred_by_master_id" id="referred_by_master_id" name="referred_by_master_id">
                                <input type="hidden" readonly class="form-control referred_by_master_code" id="referred_by_master_code" name="referred_by_master_code">
                                <table class="table-checkable order-column full-width"
                                    id="example4">
                                    <tbody id="cart_tbody">
                                        <!-- <tr>
                                            <td></td>
                                            <td></td>
                                            <td colspan="6"></td>
                                            <td>Total Amount</td>
                                            <td><input type="text" class="form-control total_cart_amt" id="total_cart_amt"  value="{{$total_amt}}"  readonly></td>
                                            <td></td>
                                        </tr> -->
                                        <!-- <tr>
                                            <td></td>
                                            <td></td>
                                            <td colspan="6"></td>
                                            <td>Discount Amount</td>
                                            <td><input type="text" class="form-control" value="0.00"   readonly></td>
                                            <td></td>
                                        </tr> -->
                                        <!-- <tr>
                                            <td></td>
                                            <td></td>
                                            <td colspan="6"></td>
                                            <td>Total Charge</td>
                                            <td><input type="text" class="form-control"  value="{{$total_amt}}"  readonly></td>
                                            <td></td>
                                        </tr> -->
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td colspan="8"></td>
                                            <td>Discount Amount</td>
                                            <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="text" class="form-control" name="discount_amt" readonly></td>
                                            
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td colspan="8"></td>
                                            <td>Total Charge</td>
                                            <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="text" class="form-control opd_total_charge" name="total_charge" readonly></td>
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td colspan="8"></td>
                                            <td>Paid Amount</td>
                                            <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="text" class="form-control opd_paid_amount" name="paid_amount" required></td>
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td colspan="8"></td>
                                            <td>Balance Amount</td>
                                            <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="text" class="form-control ipd_balance_amt" name="balance_amt" readonly></td>
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td colspan="5">
                                            Payment Mode: &nbsp;&nbsp;&nbsp;&nbsp;
                                            <input type="radio" name="payment_mode" class="cash_mode" value="Cash" id="Cash" required>  <label for="Cash">Cash </label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" name="payment_mode" class="cheque_mode" value="Cheque" id="Cheque">  <label for="Cheque">Cheque</label> &nbsp;&nbsp;&nbsp;
                                            <input type="radio" name="payment_mode" class="online_mode" value="Online" id="Online"> <label for="Online">Online</label> &nbsp;&nbsp;&nbsp;
                                                <!-- Cash <input type="radio" name="payment_mode" value="cash" checked>&nbsp;&nbsp;&nbsp;&nbsp;
                                                Cheque <input type="radio" name="payment_mode" value="Cheque">&nbsp;&nbsp;&nbsp;&nbsp;
                                                Online <input type="radio" name="payment_mode" value="Online">&nbsp;&nbsp;&nbsp;&nbsp; -->
                                            </td>
                                            
                                            <td align="right;">Remarks:</td>
                                            <td colspan="8"> <input type="text" name="remarks" required class="form-control"></td>
                                            <!-- <td>Balance Amount</td>
                                            <td><input type="text" class="form-control"   readonly></td> -->
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="12">
                                            <div class="form-group row payment_mode_cheque">
                                            <label class="col-lg-2 col-md-2 control-label">Bank Name</label>
                                            <div class="col-lg-2 col-md-2">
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
                                            <label class="col-lg-2 col-md-2 control-label">Cheque Date </label>
                                            <div class="col-lg-2 col-md-2">
                                                <input type="date" class="form-control" name="cheque_date" id="cheque_date">
                                            </div>
                                            <label class="col-lg-2 col-md-2 control-label">Check Number  </label>
                                            <div class="col-lg-2 col-md-2">
                                                <input type="text" class="form-control" name="check_number" id="check_number">
                                            </div>
                                        </div>
                                        <div class="form-group row payment_mode_online">
                                            <label class="col-lg-2 col-md-2 control-label">Payment Type</label>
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
                                            <label class="col-lg-2 col-md-2 control-label">Card_number </label>
                                            <div class="col-lg-2 col-md-2">
                                                <input type="text" class="form-control" name="online_card_number" id="online_card_number">
                                            </div>
                                            <label class="col-lg-2 col-md-2 control-label">Bank Name</label>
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
                                            <label class="col-lg-2 col-md-2 control-label">Reference No  </label>
                                            <div class="col-lg-2 col-md-2">
                                                <input type="text" class="form-control" name="online_reference_no" id="online_reference_no">
                                            </div>
                                        </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="8"></td>
                                            <td colspan="2">
                                                <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                                
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- session services close -->
            </div>
        </div>
        <!-- close charge here -->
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
                                            <input type="text" name="search_opid" placeholder="OPID" class="form-control search_opid"> 
                                        </th>
                                        <th nowrap> 
                                            <input type="text" name="search_uhid" placeholder="UHID" class="form-control search_uhid"> 
                                        </th>
                                        <th nowrap> 
                                            <input type="text" name="search_patient_name" placeholder="Patient Name " class="form-control search_patient_name">
                                        </th>
                                        <th nowrap> 
                                            <input type="text" name="search_company_name" placeholder="Company" class="form-control search_company_name"> 
                                        </th>
                                        <!-- <th nowrap>Department</th>
                                        <th nowrap> Doctor Name </th>
                                        <th nowrap>Consultation type & fee</th> -->
                                        <!-- <th>Payable Amt</th>
                                        <th>Paid Amt</th>
                                        <th>Pending Amt</th> -->
                                        <th nowrap> 
                                            <input type="text" name="search_create_at" placeholder="Addmisstion" class="form-control search_create_at">  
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
                                        <td nowrap><a href="javascript:void(0)" class="get_opd_data add_btn" data-opid="{{@$result->op_id}}">{{@$result->op_id}}</a></td>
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
        <!-- open form here -->
        
        
        <!-- close form here -->
        
    </div>
</div>
@endsection()