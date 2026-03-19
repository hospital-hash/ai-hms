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
                <form method="post" class="submit_form" action="<?php if(@$id){?>{{url($page_data['update_url'])}}<?php }else{ ?>{{url($page_data['store_url'])}} <?php }?>" enctype='multipart/form-data'>
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">
                                    <input type="text" class="form-control mdl-textfield__input" name="from_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <a href="javascript:void(0)" class="btn btn-info m-r-20">Go</a>
                                </div>
                                <label class="col-lg-1 col-md-1 control-label">  </label>
                                <div class="col-lg-3 col-md-3">
                                    <a href="{{url($page_data['page_url'])}}" class="btn btn-info m-r-20">Patient Search</a>
                                    <a href="javascript:void(0)" id="walk_in_patient" class="btn btn-info m-r-20">Walk-in Patient</a>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label"> </label>
                                <div class="col-lg-2 col-md-2">
                                    
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Date & Time  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name=""  id="" readonly placeholder=""  value="<?php echo date('d-m-Y h:i:s',time());?> ">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">  </label>
                                <div class="col-lg-2 col-md-2">
                                    
                                </div>
                                <label class="col-lg-2 col-md-2 control-label"></label>
                                <div class="col-lg-2 col-md-2">
                                    
                                </div>
                                
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">UHID  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control search_member_code" name="member_code"  id="search_member_code" readonly required="required" value="" autocomplete="off">
                                    <div class="patient_list"></div>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">OPID  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control opid" name="opid" readonly="readonly" id="opid"readonly value="">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Receipt No </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control receipt_no"  id="receipt_no"  readonly value="<?php echo 'OP/REC/NO/'.time();?>">
                                </div>
                                
                            </div>
                            <div class="form-group row">
                                
                                <label class="col-lg-2 col-md-2 control-label">Patient Name  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control patient_name" name="patient_name"  id="patient_name" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Select Gender</label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control gender_id" id="gender_id"  disabled>
                                        <option value=""></option>
                                        <?php 
                                            $genders = DB::table('genders')->where('status',1)->get();
                                            foreach($genders as $gender){
                                        ?>
                                        <option value="{{$gender->id}}" <?php if(@$row->gender_id==$gender->id){echo 'selected';}?> >{{$gender->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Age </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control age" name="age" id="age" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Department </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control department_id" id="department" name="department" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Company </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control company_name" id="company_name" name="company_name" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Payment Mode </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control payment_mode" name="payment_mode" id="payment_mode" readonly>
                                </div>
                                
                            </div>         
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Doctor </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control doctor_name" id="doctor_name" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Outsider Doctor</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control outsider_doctor" id="outsider_doctor" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Referred Type </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control referral_type_id" id="referral_type_id" name="referral_type_id" disabled required>
                                        <option value=""></option>
                                        <?php 
                                            foreach($referral_types as $referral_type){
                                        ?>
                                        <option value="{{$referral_type->id}}">{{$referral_type->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Referred By </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control referred_by_master_id" disabled id="referred_by_master_id" name="referred_by_master_id" required>
                                        <option value=""></option>
                                        
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Chief Complain </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" readonly class="form-control chief_complain" id="chief_complain" name="chief_complain">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label"> </label>
                                <div class="col-lg-2 col-md-2">
                                    <a href="{{url($page_data['page_url'])}}" class="btn btn-info m-r-20">Patient</a>
                                    <a href="javascript:void(0);" id="packageBtn" class="btn btn-info m-r-20">Package</a>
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

                                {{-- =============================================
                                     SERVICE SEARCH FIELD - Arrow key navigation
                                     ============================================= --}}
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2" style="position:relative;">
                                    <label>Select Service</label>
                                    <input type="text" name="service_name" class="form-control service_name" required autocomplete="off">
                                    <input type="hidden" name="service_id" id="service_id" class="form-control service_id" required>
                                    {{-- Dropdown list renders here via JS --}}
                                    <ul class="service_search_dropdown" id="service_search_dropdown"></ul>
                                </div>

                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <label>Select Doctor <span class="required_asterisk">*</span></label>
                                    <select class="form-control searchWithDropDown" id="doctor_code" name="doctor_code" required>
                                        <option value="">~~ Select Doctor ~~</option>
                                        <?php 
                                            $doctors = DB::table('members')->where(['status'=>1,'member_role'=>1])->get();
                                            foreach($doctors as $doctor){
                                        ?>
                                        <option value="{{$doctor->member_code}}">{{$doctor->first_name.' '.$doctor->middle_name.' '.$doctor->last_name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                
                                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                                    <label>Quantity</label>
                                    <input type="text" class="form-control allow_only_mobile_number opd_ipd_service_qty" value="1" id="quantity" data-service_type="opd" name="quantity" required maxlength="10">
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <label>Charge</label>
                                    <input type="text" class="form-control allow_only_mobile_number opd_service_charge" value="" readonly id="opd_service_charge" name="opd_service_charge" required>
                                    <input type="hidden" class="form-control allow_only_mobile_number net_opd_service_charge" value="" readonly id="net_opd_service_charge" name="net_opd_service_charge" required>
                                    <input type="hidden" id="hidden_opd_service_charge" class="opd_service_charge">
                                    <input type="hidden" id="hidden_opd_service_net_charge" class="net_opd_service_charge">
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
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2"></div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2"></div>
                                <div class="col-lg-5 col-md-5 col-sm-5 col-xs-5">
                                    <div class="show_services"></div>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2"></div>
                                <div class="col-lg-2 col-md-2 col-sm-1 col-xs-1"></div>
                            </div>
                        </div>
                        <hr>
                    </div>
                </form>
                <!-- session services open -->
                <div class="card" >
                    <div class="card-body ">
                        <div class="table-scrollable opd_cart_list">
                                <table class="table table-striped table-hover full-width" id="example4">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th>#</th>
                                            <th colspan="2"> Billing Head </th>
                                            <th> Service Head </th>
                                            <th> Service </th>
                                            <th> Code </th>
                                            <th> Doctor </th>
                                            <th> Quantity</th>
                                            <th> Charge </th>
                                            <th width="10%"> Action </th>
                                        </tr>
                                    </thead>
                                    <tbody id="cart_tbody">
                                        <?php 
                                            $total_amt = 0;
                                            $service_total_amt = 0;
                                            $service_session_id = Session::get('service_session_id');
                                            $opd_carts = DB::table('opd_carts')->where('service_session_id',$service_session_id)->get();
                                            $i=1; if(count($opd_carts)>0){foreach($opd_carts as $opd_cart){
                                            $company = DB::table('tpa_masters')->select('id','credit_compay')->where('id',$opd_cart->company_id)->first();
                                            $billing = DB::table('billing_head_masters')->select('id','name')->where('id',$opd_cart->billing_head_id)->first();
                                            $service_head = DB::table('service_heads')->select('id','name')->where('id',$opd_cart->service_head_id)->first();
                                            $service_master = DB::table('service_masters')->select('id','service_name','source','sm_code')->where('id',$opd_cart->service_master_id)->first();
                                            $doctor = DB::table('members')->select('member_code','first_name','middle_name','last_name')->where('member_code',$opd_cart->doctor_code)->first();
                                        ?>
                                        <tr class="odd gradeX" <?php if($service_master->source=='OutSource'){?> style="color:red;" <?php } ?> >
                                            <td>{{$i++}}</td>
                                            <td colspan="2">{{$billing->name}}</td>
                                            <td>{{$service_head->name}}</td>
                                            <td>{{$service_master->service_name}} - {{$service_master->source}}</td>
                                            <td>{{$service_master->sm_code}}</td>
                                            <td>Dr. {{$doctor->first_name.' '.$doctor->middle_name.' '.$doctor->last_name}}</td>
                                            <td>{{$opd_cart->qunatity}}</td>
                                            <td>{{$opd_cart->service_charge}}</td>
                                            <input type="hidden" class="sum_total_amt" value="<?php $service_total_amt += $opd_cart->opd_service_charge;?>" >
                                            <input type="hidden" class="sum_total_amt" value="<?php $total_amt += $opd_cart->service_charge;?>" >
                                            <td width="10%">
                                                <a href="javascript:void(0)" class="btn btn-danger btn-xs remove_opd_session_cart" id="remove_opd_session_cart" data-cart_id="{{$opd_cart->id}}">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php } }else{?>
                                        <tr>
                                            <td colspan="9"><span>No Data Added Yet!!!</span></td>
                                        </tr>
                                        <?php }?>
                                        <tr>
                                            <td colspan="8"></td>
                                            <td>Total Amount</td>
                                            <td>
                                                <input type="text" class="form-control total_cart_amt" id="total_cart_amt"  value="{{$total_amt}}" style="width: 86%; float:right;"  readonly>
                                                <input type="hidden" class="form-control total_cart_service_amt" id="total_cart_service_amt"  value="{{$service_total_amt}}" style="width: 86%; float:right;"  readonly>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="8"></td>
                                            <td>Discount Amount</td>
                                            <td>
                                                <input type="text" class="form-control total_discount_amt" id="total_discount_amt"  value="{{$total_amt - $service_total_amt}}" style="width: 86%; float:right;"  readonly>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="8"></td>
                                            <td>Total Charge</td>
                                            <td>
                                                <input type="text" class="form-control opd_total_charge" name="total_charge" value="{{$service_total_amt - $discount_amt}}" readonly style="width: 86%; float: right;">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                        </div>
                        <br>
                        <div class="table-scrollable">
                            <form method="post" action="{{$page_data['store_url']}}" class="submit_form">
                                @csrf
                                <input type="hidden" name="patient_type" value="opd_patient" class="patient_type">
                                <input type="hidden" class="form-control department_id" id="department_id" name="department_id" readonly>
                                <input type="hidden" name="company_id" class="company_id" id="company_id" value="">
                                <input type="hidden" name="cart_uhid" class="cart_uhid" id="cart_uhid" value="">
                                <input type="hidden" name="cart_opid" class="cart_opid" id="cart_opid" value="">
                                <input type="hidden" class="form-control outsider_doctor" id="outsider_doctor" name="outsider_doctor" placeholder="Outside Doctor">
                                <input type="hidden"  class="form-control referred_by_master_id" id="referred_by_master_id" name="referred_by_master_id">
                                <input type="hidden"  class="form-control referred_by_master_code" id="referred_by_master_code" name="referred_by_master_code">
                                <table class="table-checkable order-column full-width" id="example4">
                                    <tbody id="cart_tbody">
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td colspan="4">&nbsp;</td>
                                            <td colspan="5">
                                            <?php 
                                                $discount_permission = DB::table('admin_discount_permissions')->where('permission_type','OPD')->first();
                                                if($discount_permission->permission=='reject'){echo '';}else{
                                            ?>
                                                <a href="javascript:void(0)" class="discount_btn opd_service_discount_btn">
                                                    Discount
                                                </a>
                                                <div class="form-group row discount_form">
                                                    Discount Type
                                                    <div class="col-lg-3 col-md-3">
                                                        <select name="opd_discount_type" class="form-control" id="opd_discount_type">
                                                            <option value=''>~~Select One ~~</option>
                                                            <option value='fixed'>Fixed</option>
                                                        </select>
                                                    </div>
                                                    Discount Amount
                                                    <div class="col-lg-3 col-md-3">
                                                        <input type="text" class="form-control" name="opd_discount_type_amt" id="opd_discount_type_amt" value="0">
                                                    </div>
                                                </div>
                                            <?php }?>
                                            </td>
                                            <td style=" float: right;"></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td colspan="1">&nbsp;</td>
                                            <td colspan="8">
                                                <div class="form-group row walkinGroup">
                                                    <div class="col-lg-3 col-md-3">
                                                        <select class="form-control department_id" id="department_id" name="walk_in_department_id">
                                                            <option value="">Select Department</option>
                                                            <?php 
                                                                $departments = DB::table('hospital_sub_departments')->select('id','name')->where('status',1)->get();
                                                                foreach($departments as $department){
                                                            ?>
                                                            <option value="{{$department->id}}"  >{{$department->name}}</option>
                                                            <?php }?>
                                                        </select>
                                                    </div>
                                                    <div class="col-lg-3 col-md-3">
                                                        <select class="select_class member_code" id="member_code" name="walk_in_doctor_code">
                                                            <option value="">Select Doctor</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </td>
                                            <td style=" float: right;">Other Discount</td>
                                            <td>
                                                <input type="text" class="form-control other_discount_amount" name="other_discount_amount" autocomplete="off" readonly style="width: 112px; float: right;" value="0">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td colspan="9"></td>
                                            <td style=" float: right;">Paid Amount</td>
                                            <td>
                                                <input type="hidden" class="form-control opd_total_charge" name="total_charge" readonly style="width: 112px; float: right;">
                                                <input type="text" class="form-control opd_paid_amount" name="paid_amount" value="0" autocomplete="off" required style="width: 112px; float: right;">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td colspan="9"></td>
                                            <td style=" float: right;">Balance Amount</td>
                                            <td>
                                                <input type="text" class="form-control ipd_balance_amt" name="balance_amt" value="0" readonly style="width: 112px; float: right;">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="10">
                                            @include('modules.paymentMode')
                                            </td>
                                            <td style=" float: left;">Remarks:</td>
                                            <td colspan="2"> <input type="text" name="remarks" class="form-control" style="width: 268px; float: right;"></td>
                                        </tr>
                                        <tr>
                                            <td colspan="12"></td>
                                            <td colspan="2" style="loat: right;">
                                                <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                                <a href="{{url($page_data['page_url'])}}" class="btn btn-default">Reset</a>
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
        <div class="row service_charge btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="table-scrollable" style="width: 100%; height: 500px;  overflow: scroll;">
                            <table class="table table-striped table-hover full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap>#</th>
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
                                            <input type="text" name="search_department_name" placeholder="Department" class="form-control search_department_name"> 
                                        </th>
                                        <th nowrap> 
                                            <input type="text" name="search_company_name" placeholder="Company" class="form-control search_company_name"> 
                                        </th>
                                        <th nowrap> 
                                            <input type="text" name="search_create_at" placeholder="Addmisstion" class="form-control search_create_at">  
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="opd_table_response_data">
                                    <?php 
                                        $i=1; if(count($results)>0){foreach($results as $result){
                                        $company = DB::table('tpa_masters')->select('id','credit_compay')->where('id',$result->company_id)->first();
                                    ?>
                                    <tr class="odd gradeX">
                                        <td nowrap>{{@$i++}}</td>
                                        <td nowrap><a href="javascript:void(0)" class="get_opd_data add_btn" data-opid="{{@$result->op_id}}" data-uhid="{{@$result->member_code}}">{{@$result->op_id}}</a></td>
                                        <td nowrap>{{@$result->member_code}}</td>
                                        <td nowrap>{{@$result->first_name.' '.@$result->middle_name.' '.@$result->last_name}}</td>
                                        <td nowrap>{{get_hospital_sub_department_by_id(@$result->department_id)->name}}</td>
                                        <td nowrap>{{@$company->credit_compay}}</td>
                                        <td nowrap>{{@$result->created_at}}</td>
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
        <!-- open package form here -->
        <div class="row package_charge">
            <div class="col-md-12">
                <form method="post" action="{{url('opd/store-opd-package-services')}}" class="submit_form">
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <label>Package Group</label>
                                    <select class="select_class" name="package_group_id" id="package_group_id">
                                        <option value="">~~Select One~~</option>
                                    </select>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <label>Package Name </label>
                                    <select class="select_class define_package_id" name="define_package_id" id="define_package_id">
                                        <option value="">~~Select One~~</option>
                                    </select>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <label>Hospi Charge</label>
                                    <input type="text" id="package_hospital_charge" class="form-control" readonly>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <label>Pharm Charge</label>
                                    <input type="text" id="package_pharmacy_charge" class="form-control" readonly>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <label>Implant Charge</label>
                                    <input type="text" id="package_implant_charge" class="form-control" readonly>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <label>Total Charge</label>
                                    <input type="text" id="package_total_charge" class="form-control" readonly>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <label>Discount %</label>
                                    <input type="text" id="package_discount_percent" name="package_discount_percent" class="form-control allow_only_mobile_number" value="0">
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <label>Discount ₹</label>
                                    <input type="text" id="package_discount_amount" name="package_discount_amount" class="form-control allow_only_mobile_number" value="0">
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                    <br>
                                    <label style="color:#007d9e;"><strong>If Your Want to apply discount, discount will go for Approval.</strong></label>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="card" >
                            <div class="card-body ">
                                <div class="table-scrollable package_service_list"></div>
                            </div>
                        </div>
                    </div>
            
                    <div class="card" >
                        <div class="card-body ">
                            <div class="table-scrollable">
                                <input type="hidden" name="patient_type" value="opd_patient" class="patient_type">
                                <input type="hidden" class="form-control department_id" id="department_id" name="department_id" readonly>
                                <input type="hidden" name="company_id" class="company_id" id="company_id" value="">
                                <input type="hidden" name="cart_uhid" class="cart_uhid" id="cart_uhid" value="">
                                <input type="hidden" name="cart_opid" class="cart_opid" id="cart_opid" value="">
                                <input type="hidden" class="form-control outsider_doctor" id="outsider_doctor" name="outsider_doctor" placeholder="Outside Doctor">
                                <input type="hidden"  class="form-control referred_by_master_id" id="referred_by_master_id" name="referred_by_master_id">
                                <input type="hidden"  class="form-control referred_by_master_code" id="referred_by_master_code" name="referred_by_master_code">
                                <table class="table-checkable order-column full-width" id="example4">
                                    <tbody id="cart_tbody">
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td colspan="9"></td>
                                            <td style=" float: right;">Paid Amount</td>
                                            <td>
                                                <input type="text" class="form-control" id="package_net_amount" name="paid_amount" value="0" autocomplete="off" required style="width: 112px; float: right;">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>&nbsp;</td>
                                            <td>&nbsp;</td>
                                            <td>&nbsp;</td>
                                            <td>&nbsp;</td>
                                            <td>&nbsp;</td>
                                            <td colspan="5">
                                            Payment Mode: &nbsp;&nbsp;&nbsp;&nbsp;
                                            <input type="radio" name="payment_mode" class="cash_mode" value="Cash" id="Cash" required>   <label for="Cash">Cash </label>&nbsp;&nbsp;&nbsp;
                                            <input type="radio" name="payment_mode" class="cheque_mode" value="Cheque" id="Cheque">  <label for="Cheque">Cheque</label> &nbsp;&nbsp;&nbsp;
                                            <input type="radio" name="payment_mode" class="online_mode" value="Online" id="Online"> <label for="Online">Online</label> &nbsp;&nbsp;&nbsp;
                                            </td>
                                            <td style=" float: right;">Remarks:</td>
                                            <td colspan="2"> <input type="text" name="remarks" class="form-control" style="width: 268px; float: right;" required></td>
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
                                            <td colspan="12"></td>
                                            <td colspan="2" style="loat: right;">
                                                <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                                <a href="{{url($page_data['page_url'])}}" class="btn btn-default">Reset</a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- close package form here -->
        
    </div>
</div>

{{-- ============================================================
     CSS - Service Search Arrow Key Dropdown
     ============================================================ --}}
<style>
/* Service search dropdown list */
.service_search_dropdown {
    display: none;
    position: absolute;
    top: 100%;
    left: 15px;
    right: 15px;
    margin: 2px 0 0 0;
    padding: 0;
    list-style: none;
    background: #fff;
    border: 1px solid #c2cad8;
    border-radius: 4px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.12);
    z-index: 9999;
    max-height: 240px;
    overflow-y: auto;
}

.service_search_dropdown li {
    padding: 8px 12px;
    cursor: pointer;
    font-size: 13px;
    color: #333;
    border-bottom: 1px solid #f0f0f0;
    line-height: 1.4;
}

.service_search_dropdown li:last-child {
    border-bottom: none;
}

/* Mouse hover */
.service_search_dropdown li:hover {
    background-color: #e8f4f8;
    color: #1a5276;
}

/* Arrow key highlight - alag color taaki mouse se distinguish ho */
.service_search_dropdown li.arrow-active {
    background-color: #2980b9;
    color: #fff;
}

.service_search_dropdown li .svc-sub {
    font-size: 11px;
    margin-top: 2px;
    opacity: 0.75;
}

.service_search_dropdown li.arrow-active .svc-sub {
    opacity: 0.9;
}
</style>

{{-- ============================================================
     JAVASCRIPT - Service Search Arrow Key Navigation
     ============================================================ --}}
<script>
$(document).ready(function () {

    // -------------------------------------------------------
    // Service Search - Arrow Key Navigation
    // -------------------------------------------------------
    var serviceArrowIdx = -1;   // currently highlighted item index
    var serviceResults  = [];   // stores last fetched result objects

    // Jab user type kare service_name field mein
    $(document).on('input', '.service_name', function () {
        serviceArrowIdx = -1;   // reset index on new input
        var $input = $(this);
        var query  = $input.val().trim();
        var $dropdown = $('#service_search_dropdown');

        if (query.length < 1) {
            $dropdown.hide().empty();
            return;
        }

        // --- APNA AJAX CALL YAHAN REPLACE KARO ---
        // Neeche ek example structure hai. Aap apne existing
        // service search AJAX ka url aur response structure use karo.
        $.ajax({
            url: "{{ url('service/search') }}",   // <-- apna route
            type: "GET",
            data: {
                q: query,
                company_id: $('.company_id').val(),
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                serviceResults = response;   // array of service objects
                renderServiceDropdown($input, response);
            },
            error: function () {
                $dropdown.hide().empty();
            }
        });
    });

    // Render dropdown list
    function renderServiceDropdown($input, data) {
        var $dropdown = $('#service_search_dropdown');
        $dropdown.empty();
        serviceArrowIdx = -1;

        if (!data || data.length === 0) {
            $dropdown.hide();
            return;
        }

        $.each(data, function (i, svc) {
            // svc.service_name, svc.id, svc.sm_code, svc.billing_head_name,
            // svc.service_head_name -- apne response ke fields use karo
            var $li = $('<li></li>');
            $li.html(
                '<div>' + svc.service_name + '</div>' +
                '<div class="svc-sub">' +
                    (svc.sm_code       ? 'Code: ' + svc.sm_code + ' &nbsp;|&nbsp; ' : '') +
                    (svc.billing_head_name  ? svc.billing_head_name : '') +
                    (svc.service_head_name  ? ' &raquo; ' + svc.service_head_name : '') +
                '</div>'
            );
            $li.attr('data-index', i);

            // Mouse click se select
            $li.on('mousedown', function (e) {
                e.preventDefault();   // blur event rok do
                selectService(svc, $input);
            });

            $dropdown.append($li);
        });

        $dropdown.show();
    }

    // Service select karo (arrow Enter ya mouse click)
    function selectService(svc, $input) {
        $input.val(svc.service_name);
        $('.service_id').val(svc.id);

        // Billing head aur service head bhi fill karo agar response mein aata hai
        if (svc.billing_head_id) {
            $('.billing_head_id').val(svc.billing_head_id);
            $('.billing_head_name').val(svc.billing_head_name);
        }
        if (svc.service_head_id) {
            $('.service_head_id').val(svc.service_head_id);
            $('.service_head_name').val(svc.service_head_name);
        }
        // Charge fill karo agar response mein hai
        if (svc.charge !== undefined) {
            $('#opd_service_charge').val(svc.charge);
            $('#net_opd_service_charge').val(svc.net_charge || svc.charge);
        }

        $('#service_search_dropdown').hide().empty();
        serviceArrowIdx = -1;
    }

    // Arrow key highlight helper
    function setServiceActive(idx) {
        var $items = $('#service_search_dropdown li');
        $items.removeClass('arrow-active');

        if (idx >= 0 && idx < $items.length) {
            var $active = $items.eq(idx);
            $active.addClass('arrow-active');

            // Scroll into view
            var $list = $('#service_search_dropdown');
            var itemTop    = $active[0].offsetTop;
            var itemBottom = itemTop + $active[0].offsetHeight;
            var listScroll = $list.scrollTop();
            var listHeight = $list.height();

            if (itemBottom > listScroll + listHeight) {
                $list.scrollTop(itemBottom - listHeight);
            } else if (itemTop < listScroll) {
                $list.scrollTop(itemTop);
            }
        }
        serviceArrowIdx = idx;
    }

    // *** KEYBOARD EVENTS ***
    $(document).on('keydown', '.service_name', function (e) {
        var $dropdown = $('#service_search_dropdown');
        var $items    = $dropdown.find('li');

        if (!$items.length) return;

        switch (e.key) {

            case 'ArrowDown':
                e.preventDefault();
                setServiceActive(Math.min(serviceArrowIdx + 1, $items.length - 1));
                break;

            case 'ArrowUp':
                e.preventDefault();
                setServiceActive(Math.max(serviceArrowIdx - 1, 0));
                break;

            case 'Enter':
                e.preventDefault();
                if (serviceArrowIdx >= 0 && serviceResults[serviceArrowIdx]) {
                    selectService(serviceResults[serviceArrowIdx], $(this));
                    // Enter ke baad next field pe focus karo (doctor dropdown)
                    $('#doctor_code').focus();
                }
                break;

            case 'Escape':
                $dropdown.hide().empty();
                serviceArrowIdx = -1;
                break;

            case 'Tab':
                if (serviceArrowIdx >= 0 && serviceResults[serviceArrowIdx]) {
                    e.preventDefault();
                    selectService(serviceResults[serviceArrowIdx], $(this));
                    // Tab ke baad doctor field pe jao
                    $('#doctor_code').focus();
                }
                break;
        }
    });

    // Bahar click karne pe dropdown band
    $(document).on('click', function (e) {
        if (!$(e.target).closest('.service_name, #service_search_dropdown').length) {
            $('#service_search_dropdown').hide();
            serviceArrowIdx = -1;
        }
    });

    // Input clear hone pe hidden field bhi clear karo
    $(document).on('input', '.service_name', function () {
        if ($(this).val() === '') {
            $('.service_id').val('');
            $('.billing_head_id').val('');
            $('.billing_head_name').val('');
            $('.service_head_id').val('');
            $('.service_head_name').val('');
            $('#opd_service_charge').val('');
        }
    });

});
</script>

@endsection