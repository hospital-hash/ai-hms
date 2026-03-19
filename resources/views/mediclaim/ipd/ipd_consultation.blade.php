@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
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
        <?php if(false){?>
        <div class="row btn_form">
            <div class="col-md-22">
                <div class="card">
                    <div class="card-body ">
                        <div class="row table-padding">
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="btn-group">
                                    <div class="btn_title" style="font-size:20px;"><?php echo @$page_data['page_title'];?> List</div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="btn-group pull-right">
                                    <a href="javascript:void(0)" id="addRow"
                                        class="btn btn-info btn-circle add_btn" data-add_data="Add New <?php echo @$page_data['page_title'];?>" >
                                        Add New <i class="fa fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="table-scrollable">
                            <table class="table-hover table-checkable order-column full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th>#</th>
                                        <th> Appt. no </th>
                                        <th>  IPID </th>
                                        <th> UHID </th>
                                        <th> Patient Name </th>
                                        <th> Company </th>
                                        <th>Department</th>
                                        <th> Doctor Name </th>
                                        <th>Ward</th>
                                        <th>Bed No</th>
                                        <th> Create At </th>
                                        <!-- <th> Status </th> -->
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; if(count($results)>0){foreach($results as $result){
                                        $patient = DB::table('patients')->select('patient_code','first_name','middle_name','last_name')->where('patient_code',$result->member_code)->first();
                                        $company = DB::table('tpa_masters')->select('id','credit_compay')->where('id',$result->company_id)->first();
                                        $dept = DB::table('hospital_sub_departments')->select('id','name')->where('id',$result->department_id)->first();
                                        $doctor = DB::table('members')->select('member_code','first_name','middle_name','last_name')->where('member_code',$result->doctor_id)->first();
                                        $ward = DB::table('sub_wards')->select('id','name')->where('id',$result->sub_ward_id)->first();
                                        $bed = DB::table('bed_masters')->where(['id'=>$result->bed_id])->first();
                                    ?>
                                    <tr class="odd gradeX">
                                        <td>{{@$i++}}</td>
                                        <td>{{@$result->appointment_number}}</td>
                                        <td>{{@$result->ip_id}}</td>
                                        <td>{{@$result->member_code}}</td>
                                        <td>{{@$patient->first_name.' '.@$patient->middle_name.' '.@$patient->last_name}}</td>
                                        <td>{{@$company->credit_compay}}</td>
                                        <td>{{@$dept->name}}</td>
                                        <td>{{@$doctor->first_name.' '.@$doctor->middle_name.' '.@$doctor->last_name}}</td>
                                        <td>{{@$ward->name}}</td>
                                        <td>{{@$bed->bed_number}}</td>
                                        <td>{{@$result->created_at}}</td>
                                        <form method="post" action="{{url('ipd/ipd_consultation_receipt')}}" class="submit_form">
                                        @csrf
                                        <td>
                                            <input type="hidden" name="ipid" value="{{$result->ip_id}}">
                                            <input type="hidden" name="id" value="{{$result->id}}">
                                            <button type="submit" class="btn btn-primary btn-xs">
                                                <i class="fa fa-eye"></i>
                                            </button>
                                        </td>
                                        </form>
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
        <!-- open form here -->
        
        <div class="row <?php if(@$id){echo "";}else{echo 'btn_list';}?> ">
            <?php error_reporting(0);?>
            <div class="col-md-22 col-sm-12">
                <form method="post" class="submit_form" action="<?php if(@$row){?>{{url('ipd/transaction/'.$row->appointment_number.'/update-ipd-consultation/'.$row->timestamp)}}<?php }else{ ?>{{url($page_data['store_url'])}} <?php }?>" enctype='multipart/form-data'>
                    @csrf
                    <a href="{{url('ipd/search-ipd-patients')}}" class="btn btn-info m-r-20">Search Patient</a>
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Date </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="" readonly="readonly" value="<?php echo date('d-m-Y H:i:s'); ?>">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Appt. No. <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="appt_number" readonly="readonly" id="appt_number" value="<?php echo mt_rand(00000000,9999999999);?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">UHID  <span class="required_asterisk">*</span>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control search_member_code" name="member_code"  id="search_member_code" required="required" value="<?php if($page_data['patient']->patient_code){ echo $page_data['patient']->patient_code ;}else{ ;}?>">
                                </div>
                                <?php 
                                    $start_date = date('Y-m-d').' 00:00:00'; 
                                    $end_date =  date('Y-m-d').' 23:59:59';
                                    $total_consultation = DB::table('ipd_consultations')->where('created_at','>', $start_date)->where('created_at','<', $end_date)->get();
                                    if(count($total_consultation)>0)
                                    {
                                        $opid_no = count($total_consultation)+1;
                                    }
                                    else
                                    {
                                        $opid_no = 1;
                                    }
                                ?>
                                <label class="col-lg-2 col-md-2 control-label">IPID  <span class="required_asterisk">*</span>
                                </label> 
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="ipid" readonly="readonly" id="opid" value="<?php if($row->ip_id){echo $row->ip_id;}else{ echo 'IPID/'.date('dmy').'/0'.$opid_no; } ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">First Name  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control first_name" name="first_name"  id="first_name" readonly value="{{$page_data['patient']->first_name}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Middle Name  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control middle_name" name="middle_name"   id="middle_name" readonly value="{{$page_data['patient']->middle_name}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Last Name </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control last_name" name="last_name" id="last_name" readonly  value="{{$page_data['patient']->last_name}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Guardian Name </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control guardian_name" id="guardian_name" readonly value="{{$page_data['patient']->guardian_name}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Age/ Gender</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control age" name="age" id="age" readonly value="{{$page_data['patient']->age}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Marital Status </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control marital_status" id="marital_status" readonly value="{{get_maritals_by_id($page_data['patient']->marital_id)->name}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Attendant's Name  <span class="required_asterisk">*</span> </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control attendant_name" id="attendant_name"  name="attendant_name" required value="{{$row->attendant_name}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Attendant with Patient  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control attendant_with_patient" id="attendant_with_patient" name="attendant_with_patient" value="{{$row->attendant_with_patient}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Attendant's Address  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control attendant_address" id="attendant_address" name="attendant_address" value="{{$row->attendant_address}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Attendant's Mobile  <span class="required_asterisk">*</span> </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control attendant_mobile" id="attendant_mobile" name="attendant_mobile" required value="{{$row->attendant_mobile}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Attendant's Email  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control attendant_email" id="attendant_email"  name="attendant_email" value="{{$row->attendant_email}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Address  </label>
                                <div class="col-lg-10 col-md-10">
                                    <input type="text" class="form-control local_address" name="local_address" id="local_address" readonly value="{{$page_data['patient']->local_address}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Country  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control country_name" id="country" readonly value="{{get_country_by_id($page_data['patient']->country_id)->name}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">State </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control state_name" id="state" readonly value="{{get_state_by_id($page_data['patient']->state_id)->name}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">City </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control city_name" id="city" readonly value="{{get_city_by_id($page_data['patient']->city_id)->name}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Area </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control area" id="area" name="area"  readonly value="{{get_area_with_pin_code_by_id($page_data['patient']->area)->PostOfficeName}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Pin Code  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control pin_code" id="pin_code" name="pin_code" readonly value="{{$page_data['patient']->pin_code}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Mobile 1</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control mobile" name="mobile" id="mobile" readonly  value="{{$page_data['patient']->mobile}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Mobile 2</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control mobile" name="mobile" id="mobile" readonly  value="{{$page_data['patient']->other_mobile}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Email ID </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control email" name="email" id="email" readonly value="{{$page_data['patient']->email}}">
                                </div>
                                
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Company <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="select_class company_id" id="company_id" name="company_id" required>
                                        <option value="">~~ Select Company ~~</option>
                                        <?php 
                                            $companys = DB::table('tpa_masters')->select('id','credit_compay')->where('status',1)->get();
                                            foreach($companys as $company){
                                        ?>
                                        <option value="{{$company->id}}" <?php if($row->company_id==$company->id){echo "selected";}?> >{{$company->credit_compay}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Beneficiary Name  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control ref_letter_no" id="ref_letter_no"  name="ref_letter_no" value="{{$row->ref_letter_no}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Id Card No  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control id_card_no" id="id_card_no"  name="id_card_no" value="{{$page_data['patient']->id_number}}">
                                </div>
                            </div>
                            {{-- <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label text-danger font-weight-bold">
                                    ABHA ID <span class="required_asterisk">*</span>
                                </label>
                                <div class="col-lg-4 col-md-4">
                                    <input type="text" 
                                        class="form-control abha_id border border-danger text-uppercase font-weight-bold" 
                                        id="abha_id" 
                                        name="abha_id" 
                                        placeholder="Enter ABHA ID" 
                                        required 
                                        value="{{ $row->abha_id ?? '' }}">
                                </div>
                            </div> --}}

                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Department <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="select_class department_id" id="department_id" name="department_id" required>
                                        <option value="">~~ Select Department ~~</option>
                                        <?php 
                                            $departments = DB::table('hospital_sub_departments')->select('id','name')->where('status',1)->get();
                                            foreach($departments as $department){
                                        ?>
                                        <option value="{{$department->id}}" <?php if($row->department_id==$department->id){echo "selected";}?>  >{{$department->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Doctor <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="select_class member_code" id="member_code" name="doctor_code" required>
                                        <option value="{{$row->doctor_id}}">{{($row->doctor_id) ? get_member_by_code($row->doctor_id)->first_name :'~~ Select Doctor ~~'}}</option>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Unit  </label>
                                <div class="col-lg-2 col-md-2">
                                <select class="select_class doctor_unit_id" id="doctor_unit_id" name="doctor_unit_id" readonly required>
                                        <option value="1">Unit 1</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Ward <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="select_class sub_ward_id" id="sub_ward_id" name="sub_ward_id" required>
                                        <option value="">~~ Select Ward ~~</option>
                                        <?php 
                                            $sub_wards = DB::table('sub_wards')->select('id','name')->where('status',1)->get();
                                            foreach($sub_wards as $sub_ward){
                                        ?>
                                        <option value="{{$sub_ward->id}}" <?php if($row->sub_ward_id==$sub_ward->id){echo "selected";}?>>{{$sub_ward->name}}</option>
                                        <?php }?> 
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Bed No. <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="select_class bed_id" id="bed_id" name="bed_id" required>
                                    <option value="{{$row->bed_id}}">{{($row->bed_name) ? $row->bed_name :'~~ Select Bed ~~'}}</option>
                                    </select>
                                </div>
                                <input type="hidden" readonly class="form-control" name="chargeable_tariff">
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Treating Doctor </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="select_class treating_doctor" id="treating_doctor" name="treating_doctor">
                                        <option value="">~~ Select Doctor ~~</option>
                                        <?php 
                                            $doctors = DB::table('members')->select('member_code','first_name','middle_name','last_name')->where(['status'=>1,'member_role'=>1])->get();
                                            foreach($doctors as $doctor){
                                        ?>
                                        <option value="{{$doctor->member_code}}" <?php if($row->treating_doctor_id==$doctor->member_code){echo "selected";}?>>{{$doctor->first_name.' '.$doctor->middle_name.' '.$doctor->last_name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">MLC </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="select_class mlc" id="mlc" name="mlc">
                                        <option value="True" <?php if($row->mlc=='True'){echo "selected";}?>>True</option>
                                        <option value="False" <?php if($row->mlc=='False'){echo "selected";}?>>False</option>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Remarks  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="remarks" id="remarks" value="{{$row->remarks}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Referred Type </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="select_class referral_type_id" id="referral_type_id" name="referral_type_id">
                                        <option value="">~~ Select Type ~~</option>
                                        <?php 
                                            $referral_types = DB::table('referral_types')->select('id','name')->where('status',1)->get();
                                            foreach($referral_types as $referral_type){
                                        ?>
                                        <option value="{{$referral_type->id}}" <?php if($row->referred_type_id==$referral_type->id){echo "selected";}?>>{{$referral_type->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Referred By <span class="required_asterisk referralBy">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <!-- <select class="select_class referred_by_master_id" id="referred_by_master_id" name="referred_by_master_id">
                                        <option value="">~~ Select Referred By ~~</option>
                                    </select> -->
                                    <input type="text" name="referred_by_master_name" class="form-control referred_by_master_name" autocomplete="off">
                                    <input type="hidden" name="referred_by_master_id" id="referred_by_master_id" class="form-control referred_by_master_id" required value="{{$row->referred_by_id}}">
                                    <div class="show_chief_complain">
                                        
                                    </div>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Chief Complain  </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="select_class chief_complain_id searchWithDropDown" id="chief_complain_id" name="chief_complain_id">
                                        <option value="">~~ Select One ~~</option>
                                        <?php 
                                            //$chiefs = DB::table('chief_complains')->select('id','name')->where('status',1)->get();
                                            //foreach($chiefs as $chief){
                                        ?>
                                        <!-- <option value="{{$chief->id}}" <?php if($row->chief_complain_id==$chief->id){echo "selected";}?> >{{$chief->name}}</option> -->
                                        <?php //}?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <input type="hidden" class="form-control" name="package_id">
                                <!-- <label class="col-lg-2 col-md-2 control-label">Package </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="select_class package_id" id="package_id" name="package_id">
                                        <option value="">~~ Select Package ~~</option>
                                        <?php 
                                            $packages = DB::table('mediclaim_package_heads')->select('id','name')->where('status',1)->get();
                                            foreach($packages as $package){
                                        ?>
                                        <option value="{{$package->id}}"  >{{$package->name}}</option>
                                        <?php }?>
                                    </select>
                                </div> -->
                                <label class="col-lg-2 col-md-2 control-label">Type </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="select_class patient_type" id="patient_type" name="patient_type">
                                    <option value="">~~ Select Type ~~</option>
                                        <?php 
                                            $types = DB::table('ipd_patient_types')->select('id','name')->where('status',1)->get();
                                            foreach($types as $type){
                                        ?>
                                        <option value="{{$type->id}}" <?php if($row->patient_type==$type->id){echo "selected";}?>>{{$type->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label <?php if($row->patient_type){ '';}else{ 'package_status'; }?>" for="package_status">Package Status </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="select_class <?php if($row->patient_type){ '';}else{ 'package_status'; }?>" id="package_status" name="package_status">
                                        <option value=""  disabled selected>Select One</option>
                                        <option value="Package" <?php if($row->package_status=='package'){echo "selected";}?>>Package</option>
                                        <option value="non-Package" <?php if($row->package_status=='non-Package'){echo "non-Package";}?>>Non Package</option>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">
                                    ProvisionalDiagnosis 
                                    <a href="javascript:void();" data-bs-toggle="modal" data-bs-target="#provisional_diagnosis_model">
                                        <i class="fa fa-plus plus_icon" aria-hidden="true"></i>
                                    </a>            
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="select_class provisional_diagnosis searchWithDropDown" id="provisional_diagnosis" name="provisional_diagnosis" required="required">
                                        <option value="">~~ Select One ~~</option>
                                        <?php 
                                            $diagnoses = DB::table('ipd_provisional_diagnoses')->select('id','name')->where('status',1)->get();
                                            foreach($diagnoses as $diagno){
                                        ?>
                                        <option value="{{$diagno->id}}"  <?php if($row->provisional_diagnosis==$diagno->id){echo "selected";}?>>{{$diagno->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="first_document_name">PATIENT ID <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="first_document_name" id="first_document_name" required placeholder="Document Name" value="{{$row->first_document_name}}">
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <input type="file" class="form-control first_document" id="first_document" name="first_document">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="second_document_name">Document Second</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="second_document_name" id="second_document_name" placeholder="Document Name"  value="{{$row->first_document_name}}">
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <input type="file" class="form-control second_document" id="second_document" name="second_document">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                    <div class="form-group">
                                        <div class="offset-md-3 col-md-9">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="{{url($page_data['page_url'])}}" class="btn btn-default">Back</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
    
               </form>
            </div>
        </div>
        <!-- close form here -->
        <!-- open model for Provisional Diagnosis -->
        <div class="modal fade" id="provisional_diagnosis_model" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="exampleModalLongTitle">Add New Provisional Diagnosis</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <form action="{{url('ipd/store-provisional-diagnosis')}}" method="post" id="form_sample_1" class="form-horizontal submit_form" class="submit_form">
                    @csrf
                    <div class="modal-body">
                        <div class="form-body">
                            <div class="form-group row">
                                <label class="control-label col-md-2"> Name<span class="required"> * </span>
                                </label>
                                <div class="col-md-9">
                                    <input type="text" name="name" required  class="form-control" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- close model for Provisional Diagnosis -->
    </div>
</div>
@endsection()