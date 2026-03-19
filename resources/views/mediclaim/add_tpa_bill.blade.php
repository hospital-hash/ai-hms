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
                            <label class="col-lg-2 col-md-2 control-label">DOA  </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control date_of_admission" name="date_of_admission" readonly="readonly" id="date_of_admission" readonly value="{{$page_data['ipd_patient']->created_at}}">
                            </div>
                            <label class=" col-lg-2 col-md-2 control-label">UHID  
                            </label>
                            <div class=" col-lg-2 col-md-2">
                                <input type="text" class="form-control uhid" name="member_code"  id="search_member_code" readonly required="required" value="{{$page_data['ipd_patient']->member_code}}">
                            </div>
                            <label class=" col-lg-2 col-md-2 control-label">IPID  </label>
                            <div class=" col-lg-2 col-md-2">
                                <input type="text" class="form-control ipid" name="ipid" readonly="readonly" id="ipid" readonly value="{{$page_data['ipd_patient']->ip_id}}">
                            </div>
                        </div>
                        <div class="form-group row">
                            
                            <label class=" col-lg-2 col-md-2 control-label">Patient Name  </label>
                            <div class=" col-lg-2 col-md-2">
                                <input type="text" class="form-control ipd_patient_name" name="patient_name"  id="patient_name" readonly value="{{$page_data['ipd_patient']->patient_full_name}}">
                            </div>
                            <label class=" col-lg-2 col-md-2 control-label">Guardian Name  </label>
                            <div class=" col-lg-2 col-md-2">
                                <input type="text" class="form-control ipd_guardian_name" name="ipd_guardian_name"  id="ipd_guardian_name" readonly value="">
                            </div>
                            <label class=" col-lg-2 col-md-2 control-label">Gender & Age </label>
                            <div class=" col-lg-2 col-md-2">
                                <input type="text" class="form-control gender_age" name="gender_age"  id="gender_age" readonly value="{{$page_data['ipd_patient']->age}}<?php echo ($page_data['ipd_patient']->gender==1) ? "Male": "Female"; ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class=" col-lg-2 col-md-2 control-label">Department </label>
                            <div class=" col-lg-2 col-md-2">
                                <input type="text" class="form-control ipd_depratment" id="ipd_depratment" name="ipd_depratment" readonly value="{{$page_data['ipd_patient']->department_name}}">
                            </div>
                            <label class=" col-lg-2 col-md-2 control-label">Company </label>
                            <div class=" col-lg-2 col-md-2">
                                <input type="text" class="form-control ipd_company_name" name="ipd_company_name" id="ipd_company_name" readonly value="{{$page_data['ipd_patient']->company_name}}">
                            </div>
                            <label class=" col-lg-2 col-md-2 control-label">Doctor </label>
                            <div class=" col-lg-2 col-md-2">
                                <input type="text" class="form-control doctor_name" id="doctor_name" name="doctor_name" readonly value="{{$page_data['ipd_patient']->doctor_id}}">
                            </div>
                            
                        </div>
                        <div class="form-group row">
                            <label class=" col-lg-2 col-md-2 control-label">Patient Class </label>
                            <div class=" col-lg-2 col-md-2">
                                <input type="text" class="form-control pid_patient_ward" id="pid_patient_ward" name="pid_patient_ward" readonly value="{{$page_data['ipd_patient']->sub_ward_id}}">
                            </div>
                        
                            <label class=" col-lg-2 col-md-2 control-label">Bed Number </label>
                            <div class=" col-lg-2 col-md-2">
                                <input type="text" class="form-control ipd_bed_no" id="ipd_bed_no" name="ipd_bed_no" readonly value="{{$page_data['ipd_patient']->bed_name}}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-lg-6 col-md-6">
                                <!-- <a href="javascript:void(0)" class="btn btn-info m-r-20">Charge</a> -->
                                <a href="" type="submit" class="btn btn-info m-r-20">Patient</a>
                                <a href="javascript:void(0)" class="btn btn-info m-r-20" id="service_btn">Service</a>
                                <a href="javascript:void(0)" class="btn btn-info m-r-20" id="pharmacy_btn">Pharmacy</a>
                                <!-- <a href="javascript:void(0)" class="btn btn-info m-r-20" id="surgical_package_btn" data-sessionItemDeleteUrl="{{url('ipd/ipd_delete_all_session_surgical_packages')}}">Package</a>
                                <a href="javascript:void(0)" class="btn btn-info m-r-20">Equipments</a>
                                <a href="javascript:void(0)" class="btn btn-info m-r-20">Investigation</a> -->
                            </div>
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
                                    <select name="package_id" class="form-control package_id">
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
                                    <input type="hidden" required class="form-control ipd_patient_ward_master_id" id="ipd_patient_ward_master_id" name="ipd_patient_ward_master_id" readonly value="{{$page_data['ipd_patient']->sub_ward_id}}">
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
                                    <input type="hidden" class="form-control ipd_patient_ward_master_id" id="ipd_patient_ward_master_id" name="ipd_patient_ward_master_id" readonly value="{{$page_data['ipd_patient']->sub_ward_id}}">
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
                                                    <a href="{{url('mediclaim/transaction/add-tpa-bill')}}" class="btn btn-default">Reset</a>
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
                                    <select name="surgical_package_id" id="surgical_package_id" class="form-control surgical_package_id" required>
                                        <option value="">~~ Select One ~~</option>
                                    </select>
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
                                        $ipd_mediclaim_service_session_id = Session::get('ipd_mediclaim_service_session_id');
                                        $surgical_ipd_package_carts = DB::table('ipd_tpa_pacakage_session_carts')->where(['session_code'=>$ipd_mediclaim_service_session_id])->get();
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
                                        <td><input type="text" class="form-control total_package_amount" id="total_package_amount"  value="{{$surgical_total_package_amt}}" style="width: 100px;"  readonly></td>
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
                                <input type="hidden" class="form-control ipd_patient_ward_master_id" id="ipd_patient_ward_master_id" name="ipd_patient_ward_master_id" readonly value="{{$page_data['ipd_patient']->sub_ward_id}}">
                                <table class="table table-striped table-hover full-width"
                                    id="example4">
                                    <tbody id="cart_tbody">
                                        <tr>
                                            <td colspan="8" width="80%">&nbsp;</td>
                                            <td colspan="2"  width="20%">
                                                <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                                <a href="{{url('mediclaim/transaction/add-tpa-bill')}}" class="btn btn-default">Reset</a>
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
        <div class="row">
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
                                    <select class="form-control" id="doctor_code" name="doctor_code" required>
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
                                    <input type="hidden" name="service_type" value="mediclaim">
                                    <input type="hidden" name="ipd_company_id" class="ipd_company_id" id="ipd_company_id" value="{{$page_data['ipd_patient']->company_id}}">
                                    <input type="hidden" name="ipd_cart_uhid" class="ipd_cart_uhid" id="cart_uhid" value="{{$page_data['ipd_patient']->member_code}}">
                                    <input type="hidden" name="ipd_cart_ipid" class="ipd_cart_ipid" id="cart_opid" value="{{$page_data['ipd_patient']->ip_id}}">
                                    <input type="hidden" name="referred_by_master_id" class="referred_by_master_id" id="referred_by_master_id" value="{{$page_data['ipd_patient']->referred_by_id}}">

                                    <input type="hidden" class="form-control ipd_patient_ward_master_id" id="ipd_patient_ward_master_id" name="ipd_patient_ward_master_id" value="{{$page_data['ipd_patient']->sub_ward_id}}">

                                    
                                    <input type="hidden" name="sub_ward_id" class="sub_ward_id" id="sub_ward_id" value="{{$page_data['ipd_patient']->sub_ward_id}}">
                                    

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
                                            $ipd_mediclaim_service_session_id = Session::get('ipd_mediclaim_service_session_id');
                                            $cart_qry = DB::table('ipd_service_session_carts')->where(['session_id'=>$ipd_mediclaim_service_session_id])->get();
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
                            <form method="post" action="{{url('mediclaim/transaction/store-mediclaim-service-in-tracker-cart')}}" class="submit_form">
                                @csrf
                                <input type="hidden" name="service_type" value="mediclaim">
                                <input type="hidden" name="ipd_company_id" class="ipd_company_id" id="ipd_company_id" value="{{$page_data['ipd_patient']->company_id}}">
                                <input type="hidden" name="ipd_cart_uhid" class="ipd_cart_uhid" id="cart_uhid" value="{{$page_data['ipd_patient']->member_code}}">
                                <input type="hidden" name="ipd_cart_ipid" class="ipd_cart_ipid" id="cart_opid" value="{{$page_data['ipd_patient']->ip_id}}">
                                <input type="hidden" name="referred_by_master_id" class="referred_by_master_id" id="referred_by_master_id" value="{{$page_data['ipd_patient']->referred_by_id}}">
                                <input type="hidden" class="form-control ipd_patient_ward_master_id" id="ipd_patient_ward_master_id" name="ipd_patient_ward_master_id" value="{{$page_data['ipd_patient']->sub_ward_id}}">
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
                                                <a href="{{url('mediclaim/transaction/add-tpa-bill')}}" class="btn btn-default">Reset</a>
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
        <!-- start pharmacy for ipd -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="row table-padding">
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="btn-group">
                                    <div class="btn_title" style="font-size:15px;"><?php echo @$page_data['page_title'];?> List</div>
                                </div>
                            </div>
                        </div>
                        <div class="table-scrollable">
                            <?php if($id){?>
                            <form method="post" action="{{url('pharmacy/transaction/sale/update-sale-session-cart-item/'.$id)}}">
                            <?php }else{?>
                            <form method="post" action="{{url('sale/store_grn_sale_cart')}}" id="store_grn_sale_cart">
                            <?php }?>
                                @csrf
                                <table class="table table-striped table-hover full-width">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th> Item </th>
                                            <th> Unit/ Salt </th>
                                            <th> Category </th>
                                            <th> Batch </th>
                                            <th> Exp Date </th>
                                            <th>MRP </th>
                                            <th> P-Qty </th>
                                            <th> L-Qty </th>
                                            <th> Dis% </th>
                                            <th> Dis(Rs) </th>
                                            <th> sgst</th>
                                            <th> cgst </th>
                                            <th>Tax-Amt </th>
                                            <th> Amount </th>
                                            <th>  </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="odd gradeX">
                                            <td>
                                                <input type="text" name="sale_item_name" autocomplete="off" id="sale_item_name" class=" form-control pharmacy_purchase_sale_input sale_item_name" value="{{$page_data['cart']->item_name}}" required style="width:200px;">
                                                <input type="hidden" name="item_id" value="{{$page_data['cart']->item_id}}" id="item_id" class=" form-control pharmacy_purchase_sale_input item_id">
                                            </td>
                                            <td>
                                                <input type="text" name="item_unit" value="{{$page_data['cart']->item_unit}}" id="item_unit" class="form-control  pharmacy_purchase_sale_input item_unit" readonly required style="width:35px">
                                            </td>
                                            <td>
                                                <input type="text" name="item_category" value="{{$page_data['cart']->item_category}}" id="item_category" class="form-control pharmacy_purchase_sale_input item_category" readonly style="width: 75px;">
                                            </td>
                                            <td>
                                                <input type="text" name="batch_no" value="{{$page_data['cart']->batch_no}}" id="batch_no" class="form-control pharmacy_purchase_sale_input batch_no" required style="width: 75px;"  readonly>
                                                <input type="hidden" name="batch_id" value="{{$page_data['cart']->batch_id}}" class="batch_id">
                                            </td>
                                            <td>
                                                <input type="text" name="exp_date" value="{{$page_data['cart']->exp_date}}" id="exp_date" class="form-control pharmacy_purchase_sale_input exp_date" required style="width: 100px;" readonly>
                                            </td>
                                            <td>
                                                <input type="text" name="item_mrp" style="width: 50px;" value="{{$page_data['cart']->item_mrp}}" id="item_mrp" class="form-control pharmacy_purchase_sale_input item_mrp" required readonly>
                                            </td>
                                            
                                            <td>
                                                <input type="text" name="pack_quantity" value="{{$page_data['cart']->pack_quantity}}" id="pack_quantity" class="form-control pharmacy_purchase_sale_input pack_quantity allow_only_mobile_number">
                                            </td>
                                            <td>
                                                <input type="text" name="loose_quantity" value="{{$page_data['cart']->loose_quantity}}" id="loose_quantity" class="form-control pharmacy_purchase_sale_input loose_quantity allow_only_mobile_number" required="">
                                            </td>
                                            <td>
                                                <input type="text" name="discount_percent" value="0"  id="discount_percent" readonly class="form-control pharmacy_purchase_sale_input discount_percent allow_only_mobile_number"  >
                                            </td>
                                            <td>
                                                <input type="text" name="discount_amount" value="0" id="discount_amount" class="form-control pharmacy_purchase_sale_input discount_amount allow_only_mobile_number"   readonly></td>
                                            
                                            <td>
                                                <input type="text" name="item_sgst" value="{{$page_data['cart']->item_sgst}}" id="item_sgst" class="form-control pharmacy_purchase_sale_input item_sgst allow_only_mobile_number"   readonly style="width:35px">
                                            </td>
                                            <td>
                                                <input type="text" name="item_cgst" value="{{$page_data['cart']->item_cgst}}" id="item_cgst" class="form-control pharmacy_purchase_sale_input item_cgst allow_only_mobile_number"   readonly style="width:35px">
                                            </td>
                                            <td>
                                                <input type="text" name="sale_tax_amt" id="sale_tax_amt" class="form-control pharmacy_purchase_sale_input sale_tax_amt allow_only_mobile_number" style="width: 55px;" value="{{$page_data['cart']->sale_tax_amt}}"   readonly >
                                            </td>
                                            <td>
                                                <input type="text" name="sale_item_amount" value="{{$page_data['cart']->sale_item_amount}}"  style="width: 60px;" id="sale_item_amount" class="form-control pharmacy_purchase_sale_input sale_item_amount allow_only_mobile_number"  readonly>
                                            </td>
                                            <td>
                                                <input type="hidden" name="service_type" value="mediclaim">
                                                <input type="submit" name="add_btn" id="add_btn" class="btn btn-info m-r-20" value="<?php if($id){ echo "Update";}else{echo "Add";}?>">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="col-md-12 show_items">

                                </div>
                            </form>
                        </div>
                        <br>
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url('mediclaim/transaction/store-mediclaim-pharmacy-in-tracker-cart')}}" id="store_pharmacy_sale" class="submit_form">
                                @csrf
                                <input type="hidden" name="service_type" value="mediclaim">
                                <input type="hidden" name="ipd_company_id" class="ipd_company_id" id="ipd_company_id" value="{{$page_data['ipd_patient']->company_id}}">
                                <input type="hidden" name="ipd_cart_uhid" class="ipd_cart_uhid" id="cart_uhid" value="{{$page_data['ipd_patient']->member_code}}">
                                <input type="hidden" name="ipd_cart_ipid" class="ipd_cart_ipid" id="cart_opid" value="{{$page_data['ipd_patient']->ip_id}}">
                                <input type="hidden" name="referred_by_master_id" class="referred_by_master_id" id="referred_by_master_id" value="{{$page_data['ipd_patient']->referred_by_id}}">

                                <input type="hidden" class="form-control ipd_patient_ward_master_id" id="ipd_patient_ward_master_id" name="ipd_patient_ward_master_id" value="{{$page_data['ipd_patient']->sub_ward_id}}">
                                <div class="form-group row show_sale_cart_item table-scrollable">
                                    <?php 
                                        $output = '';
                                        $sale_mediclaim_session_cart = session()->get('sale_mediclaim_session_cart');
                                        //$request->session()->get('sale_session_cart');
                                        $get_sale_session_carts = DB::table('ph_sales_session_carts')->where(['session_id'=>$sale_mediclaim_session_cart,'status'=>0])->get();
                                        if(count($get_sale_session_carts)>0)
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
                                            foreach($get_sale_session_carts as $get_sale_session_cart){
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
                                                        <!-- <a href="{{url('pharmacy/transaction/sale/edit-sale-session-cart-item/'.$get_sale_session_cart->id)}}" onclick="return confirm('want to update!')" class="btn btn-primary btn-xs">
                                                            <i class="fa fa-pencil"></i>
                                                        </a> -->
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
                                    <div class="form-group row">
                                        <label class="col-lg-10 col-md-10 control-label"> </label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="{{url('pharmacy/transaction/sale/remove-all-sale-session')}}" class="btn btn-default">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- close pharmacy for ipd -->
    </div>
</div>
@endsection()