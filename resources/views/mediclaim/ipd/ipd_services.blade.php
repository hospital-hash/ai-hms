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
                <div class="card card-box">
                    <div class="card-body " id="bar-parent10">
                        <div class="form-group row">
                            
                            <label class=" col-lg-2 col-md-2 control-label">Date  
                            </label>
                            <div class=" col-lg-2 col-md-2">
                                <input type="text" class="form-control" readonly required="required" value="<?php echo date('d-M-Y h:i:s');?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">DOA  </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control date_of_admission" name="date_of_admission" readonly="readonly" id="date_of_admission" readonly value="">
                            </div>
                            <label class=" col-lg-2 col-md-2 control-label">UHID  
                            </label>
                            <div class=" col-lg-2 col-md-2">
                                <input type="text" class="form-control uhid" name="member_code"  id="search_member_code" readonly required="required" value="">
                            </div>
                            <label class=" col-lg-2 col-md-2 control-label">IPID  </label>
                            <div class=" col-lg-2 col-md-2">
                                <input type="text" class="form-control ipid" name="ipid" readonly="readonly" id="ipid" readonly value="">
                            </div>
                        </div>
                        <div class="form-group row">
                            
                            <label class=" col-lg-2 col-md-2 control-label">Patient Name  </label>
                            <div class=" col-lg-2 col-md-2">
                                <input type="text" class="form-control ipd_patient_name" name="patient_name"  id="patient_name" readonly>
                            </div>
                            <label class=" col-lg-2 col-md-2 control-label">Guardian Name  </label>
                            <div class=" col-lg-2 col-md-2">
                                <input type="text" class="form-control ipd_guardian_name" name="ipd_guardian_name"  id="ipd_guardian_name" readonly>
                            </div>
                            <label class=" col-lg-2 col-md-2 control-label">Gender & Age </label>
                            <div class=" col-lg-2 col-md-2">
                                <input type="text" class="form-control gender_age" name="gender_age"  id="gender_age" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class=" col-lg-2 col-md-2 control-label">Department </label>
                            <div class=" col-lg-2 col-md-2">
                                <input type="text" class="form-control ipd_depratment" id="ipd_depratment" name="ipd_depratment" readonly>
                            </div>
                            <label class=" col-lg-2 col-md-2 control-label">Company </label>
                            <div class=" col-lg-2 col-md-2">
                                <input type="text" class="form-control ipd_company_name" name="ipd_company_name" id="ipd_company_name" readonly>
                            </div>
                            <label class=" col-lg-2 col-md-2 control-label">Doctor </label>
                            <div class=" col-lg-2 col-md-2">
                                <input type="text" class="form-control doctor_name" id="doctor_name" name="doctor_name" readonly>
                            </div>
                            
                        </div>
                        <div class="form-group row">
                            <label class=" col-lg-2 col-md-2 control-label">Patient Class </label>
                            <div class=" col-lg-2 col-md-2">
                                <input type="text" class="form-control pid_patient_ward" id="pid_patient_ward" name="pid_patient_ward" readonly>
                            </div>
                        
                            <label class=" col-lg-2 col-md-2 control-label">Bed Number </label>
                            <div class=" col-lg-2 col-md-2">
                                <input type="text" class="form-control ipd_bed_no" id="ipd_bed_no" name="ipd_bed_no" readonly>
                            </div>
                            <label class=" col-lg-2 col-md-2 control-label">Balance </label>
                            <div class=" col-lg-2 col-md-2">
                                <input type="text" class="form-control ipd_balance_amount" id="ipd_balance_amount" name="ipd_balance_amount" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-lg-6 col-md-6">
                                <a href="{{url('ipd/ipd-services')}}" type="submit" class="btn btn-info m-r-20">Patient</a>
                                <a href="javascript:void(0)" class="btn btn-info m-r-20" id="surgical_package_btn" data-sessionItemDeleteUrl="{{url('ipd/ipd_delete_all_session_surgical_packages')}}">Package</a>
                                <a href="#" 
                                class="btn btn-info m-r-20" data-type="current" id="ipd_manual_service">
                                Manual Service
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="table-scrollable">
                            <table class="table table-striped table-hover full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th>#</th>
                                        <!-- <th> Appt. no </th> -->
                                        <th> <input type="text" class="form-control search_ipd_uhid" name="search_ipd_uhid" placeholder="UHID"> </th>
                                        <th>   <input type="text" class="form-control search_ipd_ipid" name="search_ipd_ipid" placeholder="IPID"> </th>
                                        <th> <input type="text" class="form-control search_ipd_patient" name="search_ipd_patient" placeholder="Patient"> </th>
                                        <th> <input type="text" class="form-control search_ipd_company" name="search_ipd_company" placeholder="Company"> </th>
                                        <th><input type="text" class="form-control search_ipd_department" name="search_ipd_department" placeholder="Department"></th>
                                        <!-- <th> Doctor Name </th> -->
                                        <th><input type="text" class="form-control search_ipd_ward_name" name="search_ipd_bedno" placeholder="Ward"></th>
                                        <th><input type="text" class="form-control search_ipd_bedno" name="search_ipd_bedno" placeholder="Bed Number"></th>
                                        <th><input type="text" class="form-control search_ipd_created_at" name="search_ipd_created_at" placeholder="Date"></th>
                                    </tr>
                                </thead>
                                <tbody class="ipd_table_response_data">
                                    <?php 
                                        $i=1; if(count($results)>0){foreach($results as $result){
                                    ?>
                                    <tr class="odd gradeX" <?php if($result->update_timestamp!=''){?> style="color:red" <?php }?> >
                                        <td nowrap="nowrap">{{@$i++}}</td>
                                        <td nowrap="nowrap"><a href="javascript:void(0)" class="get_ipd_patient_data add_btn" data-uhid="{{@$result->member_code}}" data-ipid="{{$result->ip_id}}">{{@$result->member_code}}</a></td>
                                        <td nowrap="nowrap">{{@$result->ip_id}}</td>
                                        <td nowrap="nowrap">{{@$result->first_name}} {{@$result->middle_name}} {{@$result->last_name}}</td>
                                        <td nowrap="nowrap">{{@$result->company_name}}</td>
                                        <td nowrap="nowrap">{{@$result->department_name}}</td>
                                        <td nowrap="nowrap">{{@$result->name}}</td>
                                        <td nowrap="nowrap">{{@$result->bed_name}}</td>
                                        <td nowrap="nowrap">{{@substr($result->created_at,0,10)}}</td>
                                    </tr>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="11"><span>No Data Added Yet!!!</span></td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- open ipd package -->
        <div class="row package">
            <form method="post" action="{{url('ipd/store-ipd-package')}}" enctype='multipart/form-data'>
                @csrf
                <div class="col-md-12">
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <label>Package</label>
                                    <select name="package_id" class="form-control package_id searchWithDropDown">
                                        <option value="">~~ Select One ~~</option>
                                        @php
                                            $packages = get_active_record_array_results('mediclaim_define_packages');
                                        @endphp
                                        @foreach($packages as $package)
                                        <option value="{{$package->id}}">{{$package->package_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <label>Applicable date </label>
                                    <input type="text" name="package_applicable_date" id="package_applicable_date" class="form-control mdl-textfield__input" value="<?php echo date('d-m-Y',time());?>">
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <label>End date </label>
                                    <input type="text" name="package_end_date" id="package_end_date" class="form-control mdl-textfield__input" value="<?php echo date('d-m-Y',time());?>">
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <label>Discount(%) </label>
                                    <input type="text" name="package_discount" id="package_discount" class="form-control" value="0">
                                </div>
                                <div class="col-lg-1 col-md-2 col-sm-1 col-xs-1">
                                    <label><br><br></label>
                                    <input type="hidden" name="ipd_company_id" class="ipd_company_id" id="ipd_company_id" required value="">
                                    <input type="hidden" required name="ipd_cart_uhid" class="ipd_cart_uhid" id="cart_uhid" required value="">
                                    <input type="hidden" name="ipd_cart_ipid" class="ipd_cart_ipid" id="cart_opid" required value="">
                                    <input type="hidden" required class="form-control ipd_patient_ward_master_id" id="ipd_patient_ward_master_id" name="ipd_patient_ward_master_id" readonly>
                                    <a href="javascript:void(0)" class="btn btn-info m-r-20" id="add_package">Add</a>
                                </div>
                                                            
                            </div>
                        </div>
                        <hr>
                    </div>
                    <!-- session services open -->
                    <div class="card package_session_cart" >
                        <div class="card-body">
                            <div class="table-scrollable">
                                    <table class="table table-striped table-hover full-width"
                                        id="example4">
                                        <thead>
                                            <tr class="theade_tr_style">
                                                <th>#</th>
                                                <th> Applicable Date </th>
                                                <th> End Date </th>
                                                <th> Package Name </th>
                                                <th> Hospital charge </th>
                                                <th> Pharmacy charge </th>
                                                <th> Implants charge </th>
                                                <th> Package charge</th>
                                                <th> Discount(P) </th>
                                                <th> Discount(R)</th>
                                                <th> Net Package</th> 
                                                <th> Action </th>
                                            </tr>
                                        </thead>
                                        <tbody id="cart_tbody">
                                            <?php 
                                                $total_package_amt = 0;
                                                $ipd_package_session_id = Session::get('package_session_id');
                                                $ipd_package_carts = DB::table('ipd_package_session_carts')->where(['session_id'=>$ipd_package_session_id])->get();
                                                
                                                $i=1; if(count(@$ipd_package_carts)>0){
                                                foreach(@$ipd_package_carts as $ipd_package_cart){
                                                    $net_package_chrg = $ipd_package_cart->hospital_charge + $ipd_package_cart->pharmacy_charge +  $ipd_package_cart->implants_charge;
                                                    $total_package_amt += $ipd_package_cart->net_package;
                                                
                                            ?>
                                            <tr class="odd gradeX">
                                                <td>{{$i++}}</td>
                                                <td>{{$ipd_package_cart->applicable_date}}</td>
                                                <td>{{$ipd_package_cart->end_date}}</td>
                                                <td>{{$ipd_package_cart->package_name}}</td>
                                                <td>{{$ipd_package_cart->hospital_charge}}</td>
                                                <td>{{$ipd_package_cart->pharmacy_charge}}</td>
                                                <td>{{$ipd_package_cart->implants_charge}}</td>
                                                <td>{{$ipd_package_cart->package_charge}}</td>
                                                <td>{{$ipd_package_cart->discount_p}}</td>
                                                <td>{{$ipd_package_cart->discount_r}}</td>
                                                <td>{{$ipd_package_cart->net_package}}</td>
                                                <td>
                                                    <a href="javascript:void(0)"   class="btn btn-danger btn-xs remove_package" id="remove_package" data-cart_id="{{$ipd_package_cart->id}}">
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
                                                <td colspan="9"></td>
                                                <td>Total Amount</td>
                                                <td><input type="text" class="form-control total_package_amount" id="total_package_amount"  value="{{$total_package_amt}}" style="width: 100px;"  readonly></td>
                                                <td></td>                                            
                                            </tr>
                                        </tbody>
                                    </table>
                            </div>
                            <br>
                            <div class="table-scrollable">
                                <form method="post" action="{{$page_data['store_url']}}">
                                    @csrf
                                    <input type="hidden" name="ipd_company_id" class="ipd_company_id" id="ipd_company_id" value="">
                                    <input type="hidden" name="ipd_cart_uhid" class="ipd_cart_uhid" id="cart_uhid" value="">
                                    <input type="hidden" name="ipd_cart_ipid" class="ipd_cart_ipid" id="cart_opid" value="">
                                    <input type="hidden" name="referred_by_master_id" class="referred_by_master_id" id="referred_by_master_id" value="">
                                    <input type="hidden" class="form-control ipd_patient_ward_master_id" id="ipd_patient_ward_master_id" name="ipd_patient_ward_master_id" readonly>
                                    <table class="table table-striped table-hover full-width"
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
                                                <td colspan="8" width="80%">&nbsp;</td>
                                                <td colspan="2"  width="10%">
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
                </div>
            </form>
        </div>
        <div class="row surgical_package_form_details">
            <div class="col-md-12">
                <form method="get" id="add_surgical_package_in_session_cart" action="{{url('ipd/store-tpa-surgical-ipd-package')}}" enctype='multipart/form-data'>
                @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <label for="surgical_package_id">Package</label>
                                    <!-- <select name="surgical_package_id" id="surgical_package_id" class="form-control surgical_package_id" required>
                                        <option value="">~~ Select One ~~</option>
                                    </select> -->
                                    <input type="text" name="pacakge_name" class="form-control pacakge_name" required autocomplete="off">
                                    <input type="hidden" name="surgical_package_id" id="surgical_package_id" class="form-control surgical_package_id" required>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <label for="package_applicable_date">Applicable date </label>
                                    <input type="text" name="package_applicable_date" id="package_applicable_date" class="form-control mdl-textfield__input" value="<?php echo date('d-m-Y',time());?>">
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <label for="package_end_date">End date </label>
                                    <input type="text" name="package_end_date" id="package_end_date" class="form-control mdl-textfield__input" value="<?php echo date('d-m-Y',time());?>">
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <label for="surgical_package_price">Package Price </label>
                                    <input type="text" name="surgical_package_price" id="surgical_package_price" class="form-control" readonly required>
                                </div>
                                <div class="col-lg-1 col-md-2 col-sm-1 col-xs-1">
                                    <label><br><br></label>
                                    
                                    <button type="submit" href="javascript:void(0)" class="btn btn-info m-r-20">Add</button>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="show_packges">
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>
                    </div>
                </form>
                <!-- session services open -->
                <div class="card" >
                    <div class="card-body">
                        <div class="table-scrollable surgical_package_session_cart">
                            <table class="table table-striped table-hover full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th>#</th>
                                        <th> Applicable Date </th>
                                        <th> End Date </th>
                                        <th> Package Name </th>
                                        <th> Package Price </th>
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody id="cart_tbody">
                                    <?php 
                                        $surgical_total_package_amt = 0;
                                        $surgical_package_session_id = Session::get('surgical_package_session_id');
                                        $surgical_ipd_package_carts = DB::table('ipd_tpa_pacakage_session_carts')->where(['session_code'=>$surgical_package_session_id])->get();
                                        $i=1; if(count(@$surgical_ipd_package_carts)>0){
                                        foreach(@$surgical_ipd_package_carts as $surgical_ipd_package_cart){
                                            $surgical_total_package_amt += $surgical_ipd_package_cart->package_price;
                                    ?>
                                    <tr class="odd gradeX">
                                        <td>{{$i++}}</td>
                                        <td>{{$surgical_ipd_package_cart->applicable_date}}</td>
                                        <td>{{$surgical_ipd_package_cart->end_date}}</td>
                                        <td>{{$surgical_ipd_package_cart->package_name}}</td>
                                        <td>{{$surgical_ipd_package_cart->package_price}}</td>
                                        <td>
                                            <a href="javascript:void(0)"   class="btn btn-danger btn-xs remove_surgical_package_cart_item" id="remove_surgical_package_cart_item" data-cart_id="{{$surgical_ipd_package_cart->id}}" data-url="{{url('ipd/delete_ipd_surgical_session_cart_item_row')}}">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="6"><span>No Data Added Yet!!!</span></td>
                                    </tr>
                                    <?php }?>
                                    <tr>
                                        <td colspan="4"></td>
                                        <td>Total Amount</td>
                                        <td>
                                            <input type="text" class="form-control total_package_amount" id="total_package_amount"  value="{{$surgical_total_package_amt}}" style="width: 100px;"  readonly>
                                        </td>
                                    </tr>
                                   
                                </tbody>
                            </table>
                        </div>
                        <br>
                        <div class="table-scrollable">
                            <form method="post" action="{{url('ipd/store_ipd_tpa_billing_head_packages')}}">
                                @csrf
                                <input type="hidden" name="ipd_company_id" class="ipd_company_id" id="ipd_company_id" value="">
                                <input type="hidden" name="ipd_cart_uhid" class="ipd_cart_uhid" id="cart_uhid" value="">
                                <input type="hidden" name="ipd_cart_ipid" class="ipd_cart_ipid" id="cart_opid" value="">
                                <input type="hidden" name="referred_by_master_id" class="referred_by_master_id" id="referred_by_master_id" value="">
                                <input type="hidden" class="form-control ipd_patient_ward_master_id" id="ipd_patient_ward_master_id" name="ipd_patient_ward_master_id" readonly>
                                <table class="table table-striped table-hover full-width"
                                    id="example4">
                                    <tbody id="cart_tbody">
                                        <tr>
                                            <td colspan="8" width="80%">&nbsp;</td>
                                            <td colspan="2"  width="20%">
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
                
            </div>
        </div>
        <!-- close ipd package -->
        <!-- open ipd service -->
        <div class="row service_charge btn_form charge">
            <div class="col-md-12">
                <form method="post" action="" id="store_ipd_service_data_in_session" enctype='multipart/form-data'>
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
                                    <!-- <select class="form-control ipd_service_id" id="service_id" name="service_id" required>
                                        <option value="">~~ Select Service ~~</option>
                                    </select> -->
                                    <input type="text" name="service_name" class="form-control service_name" required autocomplete="off">
                                    <input type="hidden" name="service_id" id="service_id" class="form-control service_id" required>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <label>Select Doctor <span class="required_asterisk">*</span></label>
                                    <select class="form-control searchWithDropDown" id="doctor_code" name="doctor_code" required>
                                        <option value="">~~ Select Doctor ~~</option>
                                        <?php 
                                            $doctors = DB::table('members')->where(['status'=>1,'member_role'=>1])->get();
                                            foreach($doctors as $doctor){
                                        ?>
                                        <option value="{{$doctor->member_code}}"  >{{$doctor->first_name.' '.$doctor->middle_name.' '.$doctor->last_name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <div class="col-lg-1 col-md-2 col-sm-1 col-xs-1">
                                    <label> Charge</label>
                                    <input type="number" class="form-control ipd_service_charge" value="" readonly id="ipd_service_charge" name="ipd_service_charge" required>
                                    <input type="hidden" class="form-control ipd_service_charge" value="" readonly id="hdn_ipd_service_charge">
                                </div>
                                <div class="col-lg-1 col-md-2 col-sm-1 col-xs-1">
                                    <label>Quantity</label>
                                    <input type="text" class="form-control allow_only_mobile_number opd_ipd_service_qty" value="1" id="quantity" name="quantity" data-service_type="ipd" required maxlength="10">
                                </div>
                                <div class="col-lg-1 col-md-2 col-sm-1 col-xs-1">
                                    <label>Net Amt</label>
                                    <input type="number" class="form-control net_ipd_service_charge" value="" readonly id="net_ipd_service_charge" name="net_ipd_service_charge" required>
                                    <input type="hidden" class="form-control net_ipd_service_charge" value="" readonly id="hdn_net_ipd_service_charge">
                                </div>
                                <div class="col-lg-1 col-md-2 col-sm-1 col-xs-1">
                                    <label><br><br></label>
                                    <input type="hidden" name="ipd_company_id" class="ipd_company_id" id="ipd_company_id" value="">
                                    <input type="hidden" name="ipd_cart_uhid" class="ipd_cart_uhid" id="cart_uhid" value="">
                                    <input type="hidden" name="ipd_cart_ipid" class="ipd_cart_ipid" id="cart_opid" value="">
                                    <input type="hidden" class="form-control ipd_patient_ward_master_id" id="ipd_patient_ward_master_id" name="ipd_patient_ward_master_id" readonly>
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
                                <div class="col-lg-1 col-md-2 col-sm-1 col-xs-1">
                                    
                                </div>
                                                            
                            </div>
                        </div>
                        <hr>
                    </div>
                </form>
                <!-- session services open -->
                <div class="card" >
                    <div class="card-body ">
                        <div class="table-scrollable ipd_cart_list">
                                <table class="table table-striped table-hover full-width"
                                    id="example4">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th>#</th>
                                            <th> Company </th>
                                            <th> Billing Head </th>
                                            <th> Service Head </th>
                                            <th> Service </th>
                                            <th> Source </th>
                                            <th> Doctor </th>
                                            <th> Charge </th>
                                            <th> Quantity</th>
                                            <th> Net Charge </th>
                                            <!-- <th> Date & Time</th>  -->
                                            <th> Action </th>
                                        </tr>
                                    </thead>
                                    <tbody id="cart_tbody">
                                        <?php 
                                            $total_amt = 0;
                                            $ipd_service_session_id = Session::get('ipd_service_session_id');
                                            $cart_qry = DB::table('ipd_service_session_carts')->where(['session_id'=>$ipd_service_session_id])->get();
                                            if(@$cart_qry)
                                            {
                                                @$ipd_service_carts = @$cart_qry;
                                            }
                                            else
                                            {
                                                @$ipd_service_carts = array();
                                            }
                                            
                                            $i=1; if(count(@$ipd_service_carts)>0){
                                            foreach(@$ipd_service_carts as $ipd_cart_item => $ipd_service_cart){

                                            unset($ipd_service_carts[$ipd_cart_item]); 
                                            Session::put('ipd_service_carts', $ipd_service_carts);

                                            $company = DB::table('tpa_masters')->select('id','credit_compay')->where('id',$ipd_service_cart->company_id)->first();
                                            $billing = DB::table('billing_head_masters')->select('id','name')->where('id',$ipd_service_cart->billing_head_id)->first();
                                            $service_head = DB::table('service_heads')->select('id','name')->where('id',$ipd_service_cart->service_head_id)->first();
                                            $service_master = DB::table('service_masters')->select('id','service_name','source')->where('id',$ipd_service_cart->service_master_id)->first();
                                            $doctor = DB::table('members')->select('member_code','first_name','middle_name','last_name')->where('member_code',$ipd_service_cart->doctor_code)->first();
                                            
                                        ?>
                                        <tr <?php if($service_master->source=='OutSource'){?> style="color:red;" <?php } ?> >
                                            <td>{{$i++}}</td>
                                            <td>{{$company->credit_compay}}</td>
                                            <td>{{$billing->name}}</td>
                                            <td>{{$service_head->name}}</td>
                                            <td>{{$service_master->service_name}}</td>
                                            <td> {{$service_master->source}}</td>
                                            <td>Dr. {{$doctor->first_name.' '.$doctor->middle_name.' '.$doctor->last_name}}</td>
                                            <td>{{$ipd_service_cart->service_charge}}</td>
                                            <td>{{$ipd_service_cart->qunatity}}</td>
                                            <td>{{$ipd_service_cart->ipd_service_charge}}</td>
                                            <!-- <td>{{$ipd_service_cart->created_at}}</td> -->
                                            <input type="hidden" class="sum_total_amt" value="<?php $total_amt += $ipd_service_cart->ipd_service_charge;?>" >
                                            
                                            
                                            <td>
                                                <a href="javascript:void(0)"   class="btn btn-danger btn-xs remove_ipd_session_cart" id="remove_ipd_session_cart" data-cart_id="{{$ipd_service_cart->id}}">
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
                                            <td colspan="9"></td>
                                            <td>Total Amount</td>
                                            <td><input type="text" class="form-control ipd_total_cart_amt" id="ipd_total_cart_amt"  value="{{$total_amt}}" style="width: 100px;"  readonly></td>
                                            
                                        </tr>
                                    </tbody>
                                </table>
                        </div>
                        <br>
                        <div class="table-scrollable">
                            <form method="post" action="{{$page_data['store_url']}}" class="submit_form">
                                @csrf
                                <input type="hidden" name="ipd_company_id" class="ipd_company_id" id="ipd_company_id" value="">
                                <input type="hidden" name="ipd_cart_uhid" class="ipd_cart_uhid" id="cart_uhid" value="">
                                <input type="hidden" name="ipd_cart_ipid" class="ipd_cart_ipid" id="cart_opid" value="">
                                <input type="hidden" name="referred_by_master_id" class="referred_by_master_id" id="referred_by_master_id" value="">
                                <input type="hidden" class="form-control ipd_patient_ward_master_id" id="ipd_patient_ward_master_id" name="ipd_patient_ward_master_id" readonly>
                                <table class="table table-striped table-hover full-width"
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
                                            <td colspan="8" width="80%">&nbsp;</td>
                                            <td colspan="2"  width="10%">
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
            </div>
        </div>
        <!-- close ipd service -->
        <!-- start ipd services cart -->
        <div class="row service_charge show_ipd_cart_services charge">
            <div class="col-md-12">
                <div class="card" >
                    <div class="card-body ">
                        <div class="table-scrollable show_ipd_cart_services">
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end ipd services cart -->
        <!-- start ipd services -->
        <div class="row service_charge btn_form charge">
            <div class="col-md-12">
                <div class="card" >
                    <div class="card-body ">
                        <h4>IPD Services</h4>
                        <div class="table-scrollable show_ipd_services">
                            
                        </div>
                    </div>
                    
                    <div class="card-body ">
                        <h4>IPD Packages</h4>
                        <div class="table-scrollable show_ipd_packages">
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end ipd services -->
    </div>
</div>
@endsection()